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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes;

defined('_JEXEC') or die;

use Joomla\CMS\Date\Date as JDate;
use Joomla\CMS\Factory as JFactory;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\ValuesObject;

class ValueParser
{
    public static function calculate($value, string $calculation)
    {
        $array = RL_Array::applyMethodToValues([$value, $calculation]);

        if (is_array($value))
        {
            return $array;
        }

        if ( ! is_numeric($value) || RL_String::strlen($calculation) < 2)
        {
            return $value;
        }

        $modifier = $calculation[0];
        $value2   = (int) RL_String::substr($calculation, 1);

        return match ($modifier)
        {
            '+'     => $value + $value2,
            '-'     => $value - $value2,
            '/'     => $value / $value2,
            '*'     => $value * $value2,
            '%'     => $value % $value2,
            default => $value,
        };
    }

    public static function getDateObject($string, bool $apply_offset = true, string $format = '')
    {
        $operator = DB::getOperator($string);
        $value    = DB::removeOperator($string);

        $value = self::placeholderToDate($value, $apply_offset, $format);

        if ($value instanceof ValuesObject)
        {
            return $value;
        }

        if ( ! self::isDate($value) || self::isFullDateString($value))
        {
            return $operator . $value;
        }

        [$from, $to] = self::getFromAndToDates($value, $apply_offset, $format);

        if ( ! $to)
        {
            return $operator . $from;
        }

        return match ($operator)
        {
            '<'       => '<' . $from,
            '>'       => '>=' . $to,
            '<='      => '<' . $to,
            '>='      => '>=' . $from,
            '!', '!=' => new ValuesObject(['<' . $from, '>=' . $to], 'AND'),
            default   => new ValuesObject(['>=' . $from, '<' . $to], 'AND'),
        };
    }

    public static function getRangeObject($string)
    {
        $operator = DB::getOperator($string);
        $string   = DB::removeOperator($string);

        $range = self::isRange($string);

        if ( ! $range)
        {
            return $operator . $string;
        }

        return new ValuesObject([
            '>=' . $range['from'],
            '<=' . $range['to'],
        ], 'AND');
    }

    public static function getValue($key, array $attributes = [])
    {
        if (is_null($key) || strtoupper($key) === 'NULL')
        {
            return null;
        }

        if (strtoupper($key) === 'CURRENT')
        {
            return '[:current:]';
        }

        if (strtoupper($key) === 'TRUE')
        {
            return true;
        }

        if (strtoupper($key) === 'FALSE')
        {
            return false;
        }

        if (is_numeric($key))
        {
            return $key + 0;
        }

        if (RL_RegEx::match('^(?<quotes>[\'"])(?<value>.*?)(?P=quotes)$', $key, $match))
        {
            return $match['value'];
        }

        if (RL_RegEx::match('^\[(?<value>.*?)\]$', $key, $match))
        {
            $parts = RL_Array::toArray($match['value']);

            foreach ($parts as &$part)
            {
                $part = self::getValue($part);
            }

            return $parts;
        }

        $date = self::placeholderToDate($key);

        if (is_string($date) && $date !== $key)
        {
            return $date;
        }

        return DataTypeFactory::getDataType($key, $attributes) ?: null;
    }

    public static function getValueFromValue($value)
    {
        if (is_array($value))
        {
            foreach ($value as &$sub_value)
            {
                $sub_value = self::getValueFromValue($sub_value);
            }

            return $value;
        }

        if ( ! ($value instanceof DataType))
        {
            return $value;
        }

        if ($value->getGroupName() === 'Tags')
        {
            return self::getTagValues($value);
        }

        if ($value->getOriginalSubkey())
        {
            return $value->getOutput();
        }

        return $value->getOutputRaw();
    }

    public static function isRange($string)
    {
        if ( ! str_starts_with($string, 'range('))
        {
            return false;
        }

        if ( ! RL_RegEx::match('^range\(\s*(?<from>[0-9]+)\s*,\s*(?<to>[0-9]+)\s*\)$', $string, $match))
        {
            return false;
        }

        return $match;
    }

    public static function placeholderToDate($value, bool $apply_offset = true, string $format = 'Y-m-d H:i:s')
    {
        if (in_array($value, ['NOW', 'now()', 'JFactory::getDate()'], true))
        {
            if ( ! $apply_offset)
            {
                return date($format, strtotime('now'));
            }

            $date = new JDate('now', JFactory::getApplication()->get('offset', 'UTC'));

            return $date->format($format);
        }

        if (str_contains($value, ' to '))
        {
            $range    = explode(' to ', $value, 2);
            $range[0] = RL_RegEx::replace('^from ', '', $range[0]);

            $from = self::placeholderToDate($range[0], $apply_offset) ?: $range[0];
            $to   = self::placeholderToDate($range[1], $apply_offset) ?: $range[1];

            if ( ! $from || ! $to || ! self::isDate($from) || ! self::isDate($to))
            {
                return $value;
            }

            [$from_start, $from_end] = self::getFromAndToDates($from);
            [$to_start, $to_end] = self::getFromAndToDates($to);

            return new ValuesObject([
                '>=' . $from_start,
                '<=' . (($to_end ?: $to_start) ?: $from_end),
            ], 'AND');
        }

        $regex = '^date\(\s*'
            . '(?:\'(?<datetime>.*?)\')?'
            . '(?:\\\\?,\s*\'(?<format>.*?)\')?'
            . '\s*\)$';

        if ( ! RL_RegEx::match($regex, $value, $match))
        {
            return $value;
        }

        $datetime = ($match['datetime'] ?? null) ?: 'now';
        $format   = $match['format'] ?? $format ?: '';

        if (empty($format))
        {
            $time   = date('His', strtotime($datetime));
            $format = (int) $time ? 'Y-m-d H:i:s' : 'Y-m-d';
        }

        if ( ! $apply_offset)
        {
            return date($format, strtotime($datetime));
        }

        $date = new JDate($datetime, JFactory::getApplication()->get('offset', 'UTC'));

        return $date->format($format);
    }

    public static function valuesToSimpleArray($values): array
    {
        $array = [];

        foreach ($values as $value)
        {
            if ($value instanceof ValuesObject)
            {
                $value = $value->getValues();
            }

            if (is_array($value))
            {
                $array = [...$array, ...$value];
                continue;
            }

            $array[] = $value;
        }

        return $array;
    }

    private static function getFromAndToDates($string, bool $apply_offset = true, string $format = ''): array
    {
        if ( ! self::isDate($string) || self::isFullDateString($string))
        {
            return [$string, ''];
        }

        [$interval, $format_from_string] = self::getIntervalAndFormatFromDate($string);

        $format = $format ?: $format_from_string;
        $date   = new JDate($string, $apply_offset ? JFactory::getApplication()->get('offset', 'UTC') : null);

        $from = $date->format($format);
        $to   = $interval ? $date->modify('1' . $interval)->format($format) : '';

        return [$from, $to];
    }

    private static function getIntervalAndFormatFromDate($value): array
    {
        if ( ! RL_RegEx::match(
            '^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}(?<hours> [0-9]{1,2}(?<minutes>:[0-9]{1,2}(?<seconds>\:[0-9]{1,2})?)?)?$',
            $value,
            $datetime_parts
        ))
        {
            return [false, 'Y-m-d H:i:s'];
        }

        return match (true)
        {
            isset($datetime_parts['seconds']) => ['seconds', 'Y-m-d H:i:s'],
            isset($datetime_parts['minutes']) => ['minutes', 'Y-m-d H:i:00'],
            isset($datetime_parts['hours'])   => ['hours', 'Y-m-d H:00:00'],
            default                           => ['days', 'Y-m-d H:00:00'],
        };
    }

    private static function getTagValues(DataType $value): array
    {
        $tags = RL_Array::toArray($value->getForeachData());

        if (empty($tags))
        {
            return [];
        }

        $aliases = [];
        $titles  = [];

        foreach ($tags as $tag)
        {
            if ( ! is_object($tag))
            {
                continue;
            }

            if (isset($tag->alias))
            {
                $aliases[] = $tag->alias;
            }

            if (isset($tag->title))
            {
                $titles[] = $tag->title;
            }
        }

        return [...$aliases, ...$titles];
    }

    private static function isDate($string): bool
    {
        return (
            str_contains($string, '-')
            && ! RL_RegEx::match('^[a-z]', $string)
            && RL_RegEx::match('^[0-9]{4}-[0-9]{2}-[0-9]{2}', $string)
            && strtotime($string)
        );
    }

    private static function isFullDateString($string): bool
    {
        return RL_RegEx::match('^[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}:[0-9]{2}', $string);
    }
}
