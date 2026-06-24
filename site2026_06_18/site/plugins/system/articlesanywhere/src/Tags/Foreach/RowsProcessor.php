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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;

class RowsProcessor
{
    public function applyLimit(array &$rows, object $attributes): void
    {
        if (isset($attributes->minimum) && count($rows) < (int) $attributes->minimum)
        {
            $rows = [];

            return;
        }

        if (empty($attributes->limit) && empty($attributes->offset))
        {
            return;
        }

        $limit  = $attributes->limit ?? null;
        $offset = $attributes->offset ?? 0;

        if (RL_RegEx::match('^(?<from>[0-9]+)-(?<to>[0-9]+)$', $limit, $match))
        {
            $limit  = $match['to'] - $match['from'] + 1;
            $offset = $match['from'] - 1;
        }

        $rows = array_slice($rows, (int) $offset, (int) $limit);

        if (isset($attributes->minimum) && count($rows) < (int) $attributes->minimum)
        {
            $rows = [];
        }
    }

    public function applyOrdering(array &$rows, object $attributes): void
    {
        if (empty($attributes->ordering))
        {
            return;
        }

        [$order, $direction] = RL_Array::toArray($attributes->ordering . ' ', ' ');
        $is_named_array = array_key_first($rows) !== 0;
        $ordered        = [];
        $count          = 10000;

        foreach ($rows as $i => $row)
        {
            $count++;
            $key = $this->getOrderingKey($i, $row, $order);

            $ordered[$key . chr(0) . $count] = [$i, $row];
        }

        ksort($ordered, SORT_NATURAL);

        if ($direction === 'DESC')
        {
            krsort($ordered, SORT_NATURAL);
        }

        $rows = [];

        foreach ($ordered as $row)
        {
            if ($is_named_array)
            {
                $rows[$row[0]] = $row[1];
                continue;
            }

            $rows[] = $row[1];
        }
    }

    public function getOrderingKey($key, $value, $order): string
    {
        $key = $this->getOrderingKeyMixed($key, $value, $order);
        $key = ! empty($key) ? $key : '000000';

        return RL_String::toString($key);
    }

    public function getOrderingKeyMixed($key, $value, $order): mixed
    {
        if ($order === 'value')
        {
            return $key;
        }

        if (is_object($value))
        {
            return $value->{$order} ?? $key;
        }

        if ( ! is_array($value))
        {
            return $value;
        }

        [$order_key, $order_subkey] = RL_Array::toArray($order . ':', ':');

        if ( ! isset($value[$order_key]))
        {
            return $key;
        }

        if (is_object($value[$order_key]))
        {
            return $value[$order_key]->{$order_subkey} ?? $value[$order_key]->value ?? $key;
        }

        return $value[$order_key];
    }
}
