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

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\ValuesObject;

class WhereBuilder
{
    public function build(string $database_key, mixed $values, string $glue = 'AND'): string
    {
        if (empty($values))
        {
            return '('
                . DB::quoteName($database_key) . ' = ' . DB::quote('')
                . ' OR '
                . DB::quoteName($database_key) . ' IS  NULL'
                . ')';
        }

        if (is_object($values))
        {
            return $this->buildFromObject($database_key, $values, $glue);
        }

        if (is_array($values))
        {
            return $this->buildFromArray($database_key, $values, $glue);
        }

        if ($values === '=+')
        {
            return '('
                . DB::quoteName($database_key) . ' != ' . DB::quote('')
                . ' AND '
                . DB::quoteName($database_key) . ' IS NOT NULL'
                . ')';
        }

        return DB::is($database_key, $values, compact('glue'));
    }

    private function buildFromArray(string $database_key, array $values, string $glue = 'OR'): string
    {
        $positives     = [];
        $negatives     = [];
        $has_positives = false;
        $has_negatives = false;

        foreach ($values as $value)
        {
            $value_glue = $glue;

            if ($value instanceof ValuesObject)
            {
                $value_glue = $value->getGlue();
                $value      = $value->getValues();
            }

            $operator    = DB::getOperator($value);
            $is_negative = in_array($operator, ['!=', '<>'], true);

            if ($is_negative)
            {
                $negatives[]   = $this->build($database_key, $value, $value_glue);
                $has_negatives = true;
                continue;
            }

            $positives[]   = $this->build($database_key, $value, $value_glue);
            $has_positives = true;
        }

        $wheres = [];

        if ($has_negatives)
        {
            $wheres[] = DB::combine($negatives, $glue == 'AND' ? 'OR' : 'AND');
        }

        if ($has_positives)
        {
            $wheres[] = DB::combine($positives, $glue);
        }

        if (empty($wheres))
        {
            return DB::in('article.id', []);
        }

        return DB::combine($wheres, 'AND');
    }

    private function buildFromObject(string $database_key, ValuesObject $values, string $glue = 'OR'): string
    {
        $glue   = $values->getGlue();
        $values = $values->getValues();

        return $this->buildFromArray($database_key, $values, $glue);
    }
}
