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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;

class ValueAccessor
{
    public function convertJsonValues(array &$values, array $json_keys, string $prefix): void
    {
        if (empty($json_keys))
        {
            return;
        }

        foreach ($json_keys as $column_key => $value_keys)
        {
            if ( ! isset($values[$prefix . '.' . $column_key]))
            {
                continue;
            }

            $value = $values[$prefix . '.' . $column_key];

            if (empty($value) || ! is_string($value) || $value[0] !== '{')
            {
                continue;
            }

            $values[$prefix . '.' . $column_key] = json_decode($value);
        }
    }

    public function get(array $values, string $key, string $prefix, mixed $default = null): mixed
    {
        $parts = RL_Array::toArray($key, '.');

        if (count($parts) === 1)
        {
            [$key] = $parts;

            return $values[$prefix . '.' . $key] ?? $default;
        }

        if (count($parts) === 3)
        {
            [$prefix, $parent, $key] = $parts;

            return $values[$prefix . '.' . $parent]->{$key} ?? $default;
        }

        [$prefix, $key] = $parts;

        if (
            isset($values[$prefix . '.' . $key])
            && $values[$prefix . '.' . $key] !== ''
        )
        {
            return $values[$prefix . '.' . $key];
        }

        [$parent, $key] = $parts;

        if (
            isset($values[$prefix . '.' . $parent]->{$key})
            && $values[$prefix . '.' . $parent]->{$key} !== ''
        )
        {
            return $values[$prefix . '.' . $parent]->{$key};
        }

        return $default;
    }

    public function getDatabaseValue(array $values, string $database_key, string $key): mixed
    {
        if (isset($values[$database_key]))
        {
            return $values[$database_key];
        }

        foreach ($values as $value)
        {
            if (is_array($value) && isset($value[$key]))
            {
                return $value[$key];
            }

            if (is_object($value) && isset($value->{$key}))
            {
                return $value->{$key};
            }
        }

        return '';
    }

    public function getJsonValue(array $values, string $parent_key, string $child_key, string $prefix): string
    {
        $parent_key = $prefix . '.' . $parent_key;

        if ( ! isset($values[$parent_key]))
        {
            return '';
        }

        if (is_array($values[$parent_key]) && isset($values[$parent_key][$child_key]))
        {
            return $values[$parent_key][$child_key];
        }

        if (is_object($values[$parent_key]) && isset($values[$parent_key]->{$child_key}))
        {
            return $values[$parent_key]->{$child_key};
        }

        return '';
    }

    public function hasDatabaseValue(array $values, string $database_key, string $key): bool
    {
        if (isset($values[$database_key]))
        {
            return true;
        }

        foreach ($values as $value)
        {
            if (is_array($value) && isset($value[$key]))
            {
                return true;
            }

            if (is_object($value) && isset($value->{$key}))
            {
                return true;
            }
        }

        return false;
    }

    public function prepareValues(
        array $values,
        array $possible_value_keys,
        array $all_query_keys
    ): array
    {
        if ( ! in_array('*', $possible_value_keys))
        {
            $possible_value_keys = [...$possible_value_keys, ...$all_query_keys];
            $possible_value_keys = RL_Array::unique($possible_value_keys);
            $values              = array_intersect_key($values, array_flip($possible_value_keys));
        }

        $values['value']    = $values['value'] ?? '';
        $values['rawvalue'] = $values['rawvalue'] ?? '';

        return $values;
    }
}
