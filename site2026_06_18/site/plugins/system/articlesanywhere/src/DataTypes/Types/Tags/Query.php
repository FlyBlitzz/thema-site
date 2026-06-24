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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Tags;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Query as DataTypeQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class Query
{
    public function getRequiredQueryKeys(DataType $group): array
    {
        return ['article.id'];
    }

    public function getWhere(DataType $group, mixed $values, string $glue, ?DataTypeQuery $default_query = null): string
    {
        if (empty($values))
        {
            return '';
        }

        $values = ValueParser::valuesToSimpleArray($values);

        if ($this->isNoTagsFilter($values))
        {
            return $this->getNoTagsWhere();
        }

        if ($this->isHasTagsFilter($values))
        {
            return $this->getHasTagsWhere();
        }

        if (in_array('=*', $values))
        {
            return '';
        }

        [$includes, $excludes] = $this->getSubQueryTypesForWheres(
            $values,
            $glue,
            $group->getAttribute('include-child-tags'),
            $group->getDatabaseName()
        );

        $wheres = [];

        foreach ($includes as $sub_query)
        {
            $wheres[] = DB::quoteName('article.id') . ' IN (' . (string) $sub_query . ')';
        }

        foreach ($excludes as $sub_query)
        {
            $wheres[] = DB::quoteName('article.id') . ' NOT IN (' . (string) $sub_query . ')';
        }

        return DB::combine($wheres, $glue);
    }

    private function getChildIds(
        array  $parent_ids = [],
        mixed  $include_child_tags = null,
        string $database_name = '',
        int    $level = 1
    ): array
    {


        return [];
    }

    private function getIdsByValues(mixed $values, string $glue = 'OR', string $database_name = ''): array
    {
        $query = DB::getQuery()
            ->select('tag.id')
            ->from(DB::quoteName('#__tags', 'tag'))
            ->where($this->getSubQueriesWhere($values, $glue));

        $database = new Database($database_name);

        return $database->getResults($query);
    }

    private function getSubQueriesForWheres(
        mixed  $values,
        string $glue = 'OR',
        mixed  $include_child_tags = null,
        string $database_name = ''
    ): string
    {
        if (empty($values))
        {
            return '';
        }

        $tag_ids = $this->getIdsByValues($values, $glue, $database_name);


        return (string) DB::getQuery()
            ->select(DB::quoteName('map.content_item_id'))
            ->from(DB::quoteName('#__contentitem_tag_map', 'map'))
            ->join('LEFT', DB::quoteName('#__tags', 'tag')
                . ' ON ' . DB::quoteName('tag.id') . ' = ' . DB::quoteName('map.tag_id'))
            ->where(DB::is('map.type_alias', 'com_content.article'))
            ->where(DB::is('tag.id', $tag_ids));
    }

    private function getSubQueriesWhere(mixed $values, string $glue = 'OR'): string
    {
        if (in_array('=+', $values))
        {
            return '('
                . DB::quoteName('tag.id') . ' != ' . DB::quote('')
                . ' AND '
                . DB::quoteName('tag.id') . ' IS NOT NULL'
                . ')';
        }

        return DB::is(['tag.id', 'tag.title', 'tag.alias'], $values, compact('glue'));
    }

    private function getHasTagsWhere(): string
    {
        return DB::quoteName('article.id') . ' IN (' . $this->getTagMapSubQuery() . ')';
    }

    private function getNoTagsWhere(): string
    {
        return DB::quoteName('article.id') . ' NOT IN (' . $this->getTagMapSubQuery() . ')';
    }

    private function getSubQueryTypesForWheres(
        mixed  $values,
        string $glue = 'OR',
        mixed  $include_child_tags = null,
        string $database_name = ''
    ): array
    {
        if (empty($values))
        {
            return [[], []];
        }

        if ($glue === 'AND')
        {
            $includes = [];
            $excludes = [];

            foreach ($values as $value)
            {
                [
                    $value_includes, $value_excludes,
                ] = $this->getSubQueryTypesForWheres([$value], 'OR', $include_child_tags, $database_name);

                $includes = [...$includes, ...$value_includes];
                $excludes = [...$excludes, ...$value_excludes];
            }

            $includes = RL_Array::clean($includes);
            $excludes = RL_Array::clean($excludes);

            return [$includes, $excludes];
        }

        [$includes, $excludes] = DB::getIncludesExcludes($values);

        $includes = [$this->getSubQueriesForWheres($includes, $glue, $include_child_tags, $database_name)];
        $excludes = [$this->getSubQueriesForWheres($excludes, $glue, $include_child_tags, $database_name)];

        $includes = RL_Array::clean($includes);
        $excludes = RL_Array::clean($excludes);

        return [$includes, $excludes];
    }

    private function getTagMapSubQuery(): string
    {
        return (string) DB::getQuery()
            ->select(DB::quoteName('map.content_item_id'))
            ->from(DB::quoteName('#__contentitem_tag_map', 'map'))
            ->where(DB::is('map.type_alias', 'com_content.article'));
    }

    private function isNoTagsFilter(array $values): bool
    {
        if (empty($values))
        {
            return true;
        }

        foreach ($values as $value)
        {
            if ( ! is_string($value) && ! is_numeric($value))
            {
                return false;
            }

            if (DB::isExclude((string) $value))
            {
                return false;
            }

            if (DB::removeOperator((string) $value) !== '')
            {
                return false;
            }
        }

        return true;
    }

    private function isHasTagsFilter(array $values): bool
    {
        if (empty($values))
        {
            return false;
        }

        foreach ($values as $value)
        {
            if ( ! is_string($value) && ! is_numeric($value))
            {
                return false;
            }

            if ( ! DB::isExclude((string) $value))
            {
                return false;
            }

            if (DB::removeOperator((string) $value) !== '')
            {
                return false;
            }
        }

        return true;
    }
}
