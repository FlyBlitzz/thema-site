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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field;

defined('_JEXEC') or die;

use Joomla\Registry\Registry as JRegistry;
use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Query as DataTypeQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\ValuesObject;

class Query
{
    public function getDatabaseKey(
        DataType $group,
        string   $key = '',
        bool     $add_prefix = true,
        string   $case = 'underscore'
    ): string
    {
        $key = $key ?: $group->getKey();

        if ($case === 'underscore')
        {
            $case = 'dash';
        }

        return $this->getDatabaseValueKey($key, $case) . '.value';
    }

    public function getJoins(DataType $group): array
    {
        return [];
    }

    public function getJoinsForFilters(DataType $group): array
    {
        $key           = $group->getKey();
        $database_name = $group->getDatabaseName();
        $all_fields    = $this->getFieldNames($database_name);

        $field_name = $key;

        if ( ! in_array($field_name, $all_fields, true))
        {
            $field_name = RL_String::toUnderscoreCase($field_name);
        }

        $field = $this->getDatabaseFieldKey($key);
        $value = $this->getDatabaseValueKey($key);

        return [
            DB::quoteName('#__fields', $field)
            => DB::quoteName($field . '.name') . ' = ' . DB::quote($field_name)
                . ' AND ' . DB::is($field . '.state', 1)
                . ' AND ' . DB::quoteName($field . '.context') . ' = ' . DB::quote('com_content.article'),
            DB::quoteName('#__fields_values', $value)
            => DB::quoteName($value . '.field_id') . ' = ' . DB::quoteName($field . '.id')
                . ' AND ' . DB::quoteName($value . '.item_id') . ' = article.id',
        ];
    }

    public function getPossiblePlainKeys(string $database_name = ''): array
    {
        return $this->getFieldNames($database_name);
    }

    public function getQueryKeys(DataType $group): array
    {
        return [
            'field-' . $group->getKey(),
        ];
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return [
            'article.id',
            'article.catid',
            'article.language',
        ];
    }

    public function getSelects(DataType $group): array
    {
        return $group->getSelectsByKeys($this->getRequiredQueryKeys($group));
    }

    public function getWhere(DataType $group, mixed $values, string $glue, DataTypeQuery $default_query): mixed
    {
        if ( ! in_array($group->getKey(), $this->getFieldNames($group->getDatabaseName()), true))
        {
            return '';
        }

        if ($group->getFilterSubkey() !== 'text')
        {
            return $default_query->buildDefaultWhere($group, $values, $glue);
        }

        $field = $this->getFieldFromDatabase($group->getKey(), $group->getDatabaseName());

        if (empty($field))
        {
            return '';
        }

        return $this->buildWhere($group->getKey(), $field, $values, $glue, $group->getDatabaseName());
    }

    private function buildWhere(
        string $key,
        object $field,
        mixed  $values,
        string $glue,
        string $database_name = ''
    ): string
    {
        $is_date     = $field->type === 'calendar';
        $ignore_time = $is_date && ! $field->fieldparams->get('showtime', 1);

        $database      = new Database($database_name);
        $positives     = [];
        $negatives     = [];
        $has_positives = false;
        $has_negatives = false;

        foreach ($values as $value)
        {
            $value_glue = (string) $glue;

            if ($value instanceof ValuesObject)
            {
                $value_glue = $value->getGlue();
                $value      = $value->getValues();
            }

            if ( ! is_string($value) && ! is_array($value))
            {
                continue;
            }

            if (is_string($value))
            {
                $value = [$value];
            }

            $value = array_filter($value);

            if (empty($value))
            {
                continue;
            }

            if (count($value) == 1 && $value[0] == '=')
            {
                $value = ['!*'];
            }

            $operator    = DB::getOperator($value);
            $is_negative = in_array($operator, ['!=', '<>'], true);

            if ($is_negative)
            {
                $value = DB::removeOperator($value);
            }

            $query = DB::getQuery()
                ->select('value.item_id')
                ->from(DB::quoteName('#__fields_values', 'value'))
                ->join('INNER', DB::quoteName('#__fields', 'field') . ' ON ' . DB::quoteName('field.id') . ' = ' . DB::quoteName('value.field_id'))
                ->where(DB::is('field.name', $key))
                ->where(DB::is('field.state', 1))
                ->where(DB::is('field.context', 'com_content.article'));

            $wheres = [];

            foreach ($value as $sub_value)
            {
                if ($ignore_time && str_contains($sub_value, '-'))
                {
                    $wheres[] = DB::is('DATE(value.value)', $sub_value, [], false);
                    continue;
                }

                $wheres[] = DB::is('value.value', $sub_value);
            }

            $query->where(DB::combine($wheres, $value_glue));

            $article_ids = $database->getResults($query);

            if ($is_negative)
            {
                $negatives     = $glue == 'AND'
                    ? array_diff($negatives, $article_ids)
                    : [...$negatives, ...$article_ids];
                $has_negatives = true;
                continue;
            }

            $positives     = $glue == 'AND'
                ? array_diff($positives, $article_ids)
                : [...$positives, ...$article_ids];
            $has_positives = true;
        }

        $wheres = [];

        if ($has_negatives)
        {
            $wheres[] = DB::notIn('article.id', array_unique($negatives));
        }

        if ($has_positives)
        {
            $wheres[] = DB::in('article.id', array_unique($positives));
        }

        if (empty($wheres))
        {
            return DB::in('article.id', []);
        }

        return DB::combine($wheres, 'AND');
    }

    private function getDatabaseFieldKey(string $key, string $case = 'dash'): string
    {
        return 'field-' . RL_String::toCase($key, $case);
    }

    private function getDatabaseValueKey(string $key, string $case = 'dash'): string
    {
        return 'field_value-' . RL_String::toCase($key, $case);
    }

    private function getFieldFromDatabase(string $name, string $database_name = ''): object
    {
        $cache = new RL_Cache([__METHOD__, $database_name, $name]);

        if ($cache->exists())
        {
            return $cache->get();
        }

        $database = new Database($database_name);

        $query = DB::getQuery()
            ->select('*')
            ->from(DB::quoteName('#__fields', 'field'))
            ->where('field.context = ' . DB::quote('com_content.article'))
            ->where(DB::is('field.name', $name));

        $field = $database->getResults($query, 'object');

        if (empty($field))
        {
            return $cache->set($field);
        }

        $field->params      = new JRegistry($field->params);
        $field->fieldparams = new JRegistry($field->fieldparams);

        return $cache->set($field);
    }

    private function getFieldNames(string $database_name = ''): array
    {
        $cache = new RL_Cache([__METHOD__, $database_name]);

        if ($cache->exists())
        {
            return $cache->get();
        }

        $database = new Database($database_name);

        $query = DB::getQuery()
            ->select('field.name')
            ->from(DB::quoteName('#__fields', 'field'))
            ->where('field.context = ' . DB::quote('com_content.article'));

        return $cache->set($database->getResults($query));
    }
}
