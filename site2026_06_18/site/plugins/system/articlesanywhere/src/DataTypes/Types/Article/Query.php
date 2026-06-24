<?php
/**
 * @package         Articles Anywhere
 * @version         18.0.2
 * 
 * @author          Peter van Westen <info@regularlabs.com>
 * @link            https://regularlabs.com
 * @copyright       Copyright © 2026 Regular Labs All Rights Reserved
 * @license         GNU General Public License version 2 or later
 */

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Query as DataTypeQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers\FilterWhere;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers\QueryKeys;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\CurrentArticle;

class Query
{
    private FilterWhere $filter_where;
    private QueryKeys   $query_keys;

    public function __construct()
    {
        $this->filter_where = new FilterWhere;
        $this->query_keys   = new QueryKeys;
    }

    public function getIgnoreWhereState(DataType $group): mixed
    {
        if ($group->getIgnoreStateValue())
        {
            return false;
        }

        return DB::getArticleIsPublishedFilters($this->getPrefix());
    }

    public function getJoins(DataType $group): array
    {
        $key = $group->getKey();

        return match ($key)
        {
            'featured',
            'featured-up',
            'featured-down',
            'is-featured',
            'featured-ordering' => [
                DB::quoteName('#__content_frontpage', 'frontpage')
                => DB::quoteName('frontpage.content_id') . ' = ' . DB::quoteName('article.id'),
            ],
            default             => [],
        };
    }

    public function getPreOrdering(DataType $group, mixed $values): string
    {
        return match ($group->getFilterKey())
        {
            'id'      => $this->getFieldPreOrdering($group, 'id', $values, true),
            'alias'   => $this->getFieldPreOrdering($group, 'alias', $values),
            'title'   => $this->getFieldPreOrdering($group, 'title', $values),
            'article' => $this->getArticleInputPreOrdering($group, $values),
            default   => '',
        };
    }

    public function getQueryKeys(DataType $group): ?array
    {
        return $this->query_keys->get($group->getKey());
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return ['article.id'];
    }

    public function getWhere(DataType $group, mixed $values, string $glue, DataTypeQuery $default_query): mixed
    {
        if ($group->getFilterKey() == 'featured')
        {
            return $this->filter_where->getFeaturedWhere($group, $values);
        }

        if ($group->getFilterKey() == 'published' || $group->getFilterKey() == 'is-published')
        {
            return $this->filter_where->getPublishedWhere($group, $values);
        }

        if (empty($values))
        {
            return $default_query->buildDefaultWhere($group, $values, $glue);
        }

        if ($group->getFilterKey() == 'article')
        {
            return $this->filter_where->getArticleComboWhere($group, $values, $glue);
        }

        return $default_query->buildDefaultWhere($group, $values, $glue);
    }

    private function getPrefix(): string
    {
        return 'article';
    }

    private function getArticleInputPreOrdering(DataType $group, mixed $values): string
    {
        $cases    = [];
        $position = 1;

        foreach (ValueParser::valuesToSimpleArray($values) as $value)
        {
            if ( ! $this->isSimpleIncludedValue($value))
            {
                continue;
            }

            $value = DB::removeOperator($value);

            if ($value === 'current')
            {
                $cases[] = 'WHEN ' . $group->getDatabaseKey('id') . ' = ' . (int) CurrentArticle::getId()
                    . ' THEN ' . $position++;
                continue;
            }

            if (is_numeric($value))
            {
                $cases[] = 'WHEN ' . $group->getDatabaseKey('id') . ' = ' . (int) $value
                    . ' THEN ' . $position++;
                continue;
            }

            if (strtolower($value) === $value)
            {
                $cases[] = 'WHEN ' . $group->getDatabaseKey('alias') . ' = ' . DB::quote($value)
                    . ' THEN ' . $position++;
                continue;
            }

            $cases[] = 'WHEN ' . $group->getDatabaseKey('title') . ' = ' . DB::quote($value)
                . ' THEN ' . $position++;
        }

        if (empty($cases))
        {
            return '';
        }

        return 'CASE ' . implode(' ', $cases) . ' ELSE ' . $position . ' END';
    }

    private function getFieldPreOrdering(
        DataType $group,
        string   $field,
        mixed    $values,
        bool     $numeric = false
    ): string
    {
        $orderings = [];

        foreach (ValueParser::valuesToSimpleArray($values) as $value)
        {
            if ( ! $this->isSimpleIncludedValue($value))
            {
                continue;
            }

            $value = DB::removeOperator($value);

            if ($numeric && ! is_numeric($value))
            {
                continue;
            }

            $orderings[] = $numeric ? $value : DB::quote($value);
        }

        if (empty($orderings))
        {
            return '';
        }

        return 'FIELD(' . $group->getDatabaseKey($field) . ', ' . RL_Array::implode($orderings, ', ') . ')';
    }

    private function isSimpleIncludedValue(mixed $value): bool
    {
        if ( ! is_string($value))
        {
            return false;
        }

        if (DB::isExclude($value))
        {
            return false;
        }

        if (DB::getOperator($value) !== '=')
        {
            return false;
        }

        return ! str_contains(DB::removeOperator($value), '*');
    }
}
