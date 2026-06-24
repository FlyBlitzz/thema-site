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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category;

defined('_JEXEC') or die;

use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Query as DataTypeQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class Query
{
    public function getGroupBys(DataType $group): array
    {
        $one_per_category = (bool) $group->getAttribute('one-per-category');

        if ( ! $one_per_category)
        {
            return [];
        }

        return [
            'article' => 'catid',
        ];
    }

    public function getJoins(DataType $group): array
    {
        return [
            DB::quoteName('#__categories', 'category')
            => DB::quoteName('category.id') . ' = ' . DB::quoteName('article.catid'),
        ];
    }

    public function getQueryKeys(DataType $group): ?array
    {
        $key        = $group->getKey();
        $has_layout = $group->hasAttribute('layout');

        switch ($key)
        {
            case 'category':
                return $has_layout
                    ? [
                        'category.title',
                        'category.id',
                        'category.language',
                        'article.attribs',
                    ]
                    : ['category.title'];

            case 'is-published':
                return [
                    'category.published',
                ];

            case 'url':
            case 'sefurl':
            case 'link':
                return [
                    'category.alias',
                ];

            default:
                break;
        }

        if (RL_RegEx::match('^image-(random|[0-9]+)(-|$)', $key))
        {
            return [
                'category.title',
                'category.description',
            ];
        }

        if (RL_RegEx::match('^image(-|$)', $key))
        {
            return [
                'category.title',
                'category.params',
            ];
        }

        return null;
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return ['category.id'];
    }

    public function getWhere(DataType $group, mixed $values, string $glue, DataTypeQuery $default_query): mixed
    {
        if (empty($values))
        {
            return $default_query->buildDefaultWhere($group, $values, $glue);
        }

        return match ($group->getFilterKey())
        {
            'category'             => $this->buildComboWhere(
                $group,
                $values,
                $glue,
                $group->getAttribute('include-child-categories'),
                $group->getDatabaseName()
            ),
            'id', 'alias', 'title' => $this->buildSearchWhere(
                $group,
                $values,
                $glue,
                $group->getAttribute('include-child-categories'),
                $group->getDatabaseName()
            ),
            default                => $default_query->buildDefaultWhere($group, $values, $glue),
        };
    }

    private function buildComboWhere(
        DataType $group,
        mixed    $values,
        string   $glue = 'OR',
        mixed    $include_child_categories = null,
        string   $database_name = ''
    ): mixed
    {
        $type_values = [
            'id'    => [],
            'alias' => [],
            'title' => [],
        ];

        $values = ValueParser::valuesToSimpleArray($values);

        foreach ($values as $value)
        {
            $negative = ($value[0] ?? '') === '!';

            $no_operator = DB::removeOperator($value);

            if (is_numeric($no_operator))
            {
                $type_values['id'][] = $value;
            }

            if (strtolower($no_operator) === $no_operator)
            {
                $type_values['alias'][] = $value;
            }

            $type_values['title'][] = $value;

            if ($negative)
            {
                $glue = 'AND';
            }
        }

        $wheres = [];

        if ( ! empty($type_values['id']))
        {
            $wheres[] = DB::is($group->getDatabaseKey('id'), $type_values['id'], [
                'handle_wildcards' => false, 'glue' => $glue,
            ]);
        }

        if ( ! empty($type_values['alias']))
        {
            $wheres[] = DB::is($group->getDatabaseKey('alias'), $type_values['alias'], [
                'glue' => $glue, 'quote' => true,
            ]);
        }

        if ( ! empty($type_values['title']))
        {
            $wheres[] = DB::is($group->getDatabaseKey('title'), $type_values['title'], [
                'glue' => $glue, 'quote' => true,
            ]);
        }

        $wheres = DB::combine($wheres, $glue);

        if (empty($include_child_categories))
        {
            return $wheres;
        }



        return $wheres;
    }

    private function buildSearchWhere(
        DataType $group,
        mixed    $values,
        string   $glue = 'OR',
        mixed    $include_child_categories = null,
        string   $database_name = ''
    ): mixed
    {
        $values = ValueParser::valuesToSimpleArray($values);

        $where = DB::is($group->getDatabaseKey(''), $values, compact('glue'));

        if (empty($include_child_categories))
        {
            return $where;
        }



        return $where;
    }

    private function getChildIds(
        array  $parent_ids = [],
        mixed  $include_child_categories = null,
        string $database_name = '',
        int    $level = 1
    ): array
    {


        return [];
    }

    private function getIdsByWhere(mixed $where, string $database_name = ''): array
    {
        $query = DB::getQuery()
            ->select('category.id')
            ->from(DB::quoteName('#__categories', 'category'))
            ->where($where);

        $database = new Database($database_name);

        return $database->getResults($query);
    }

    private function getWhereWithChildren(
        mixed  $where,
        mixed  $include_child_categories = null,
        string $database_name = ''
    ): mixed
    {


        return $where;
    }
}
