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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\CurrentArticle;

class FilterWhere
{
    public function getArticleComboWhere(DataType $group, mixed $values, string $glue = 'OR'): string
    {
        $type_values = [
            'id'    => [],
            'alias' => [],
            'title' => [],
        ];

        $values = ValueParser::valuesToSimpleArray($values);

        foreach ($values as $value)
        {
            $no_operator = DB::removeOperator($value);
            $exclude     = DB::isExclude($value);

            if ($exclude)
            {
                $glue = 'AND';
            }

            if ($no_operator === 'current')
            {
                $type_values['id'][] = ($exclude ? '!' : '') . CurrentArticle::getId();
                continue;
            }

            if (is_numeric($no_operator))
            {
                $type_values['id'][] = $value;
            }

            if (strtolower($no_operator) === $no_operator)
            {
                $type_values['alias'][] = $value;
            }

            $type_values['title'][] = $value;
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

        return DB::combine($wheres, $glue);
    }

    public function getFeaturedWhere(DataType $group, mixed $values): string
    {
        $value = RL_Array::implode(ValueParser::valuesToSimpleArray($values));

        $nowDate  = DB::getNowDate();
        $nullDate = DB::getNullDate();

        $wheres = [];

        if ($value != '=1')
        {
            $wheres[] = DB::is($group->getDatabaseKey('featured'), '!=1');
            $wheres[] = DB::combine([
                DB::quoteName('frontpage.featured_up') . ' IS NOT NULL',
                DB::quoteName('frontpage.featured_up') . ' > ' . DB::quote($nowDate),
            ], 'AND');
            $wheres[] = DB::combine([
                DB::quoteName('frontpage.featured_down') . ' IS NOT NULL',
                DB::quoteName('frontpage.featured_down') . ' != ' . DB::quote($nullDate),
                DB::quoteName('frontpage.featured_down') . ' <= ' . DB::quote($nowDate),
            ], 'AND');

            return DB::combine($wheres, 'OR');
        }

        $wheres[] = DB::is($group->getDatabaseKey('featured'), 1);
        $wheres[] = DB::combine([
            DB::quoteName('frontpage.featured_up') . ' IS NULL',
            DB::quoteName('frontpage.featured_up') . ' <= ' . DB::quote($nowDate),
        ], 'OR');
        $wheres[] = DB::combine([
            DB::quoteName('frontpage.featured_down') . ' IS NULL',
            DB::quoteName('frontpage.featured_down') . ' = ' . DB::quote($nullDate),
            DB::quoteName('frontpage.featured_down') . ' > ' . DB::quote($nowDate),
        ], 'OR');

        return DB::combine($wheres, 'AND');
    }

    public function getPublishedWhere(DataType $group, mixed $values): string
    {
        $value = RL_Array::implode(ValueParser::valuesToSimpleArray($values));

        $nowDate  = DB::getNowDate();
        $nullDate = DB::getNullDate();

        $wheres = [];

        if ($value != '=1')
        {
            $wheres[] = DB::is($group->getDatabaseKey('state'), '!=1');
            $wheres[] = DB::combine([
                DB::quoteName($group->getDatabaseKey('publish_up')) . ' IS NOT NULL',
                DB::quoteName($group->getDatabaseKey('publish_up')) . ' > ' . DB::quote($nowDate),
            ], 'AND');
            $wheres[] = DB::combine([
                DB::quoteName($group->getDatabaseKey('publish_down')) . ' IS NOT NULL',
                DB::quoteName($group->getDatabaseKey('publish_down')) . ' != ' . DB::quote($nullDate),
                DB::quoteName($group->getDatabaseKey('publish_down')) . ' <= ' . DB::quote($nowDate),
            ], 'AND');

            return DB::combine($wheres, 'OR');
        }

        $wheres[] = DB::is($group->getDatabaseKey('state'), 1);
        $wheres[] = DB::combine([
            DB::quoteName($group->getDatabaseKey('publish_up')) . ' IS NULL',
            DB::quoteName($group->getDatabaseKey('publish_up')) . ' <= ' . DB::quote($nowDate),
        ], 'OR');
        $wheres[] = DB::combine([
            DB::quoteName($group->getDatabaseKey('publish_down')) . ' IS NULL',
            DB::quoteName($group->getDatabaseKey('publish_down')) . ' = ' . DB::quote($nullDate),
            DB::quoteName($group->getDatabaseKey('publish_down')) . ' > ' . DB::quote($nowDate),
        ], 'OR');

        return DB::combine($wheres, 'AND');
    }
}
