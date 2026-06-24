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

use Joomla\CMS\Factory as JFactory;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;

class IgnoreRuleEvaluator
{
    public function getIgnoreByType(string $type, string $ignore_group, object $params): bool
    {
        if (empty($ignore_group))
        {
            return true;
        }

        $ignore_type_group = $ignore_group === 'articles'
            ? 'ignore_' . $type
            : 'ignore_' . $type . '_' . $ignore_group;

        if ( ! isset($params->{$ignore_type_group}))
        {
            return true;
        }

        return $params->{$ignore_type_group} == 1;
    }

    public function getIgnoreWhere(
        string $prefix,
        string $ignore_group,
        object $params
    ): string
    {
        $wheres = [];

        $where_state = $this->getIgnoreWhereState($prefix, $ignore_group, $params);

        if ($where_state)
        {
            $wheres[] = $where_state;
        }

        $where_access = $this->getIgnoreWhereAccess($prefix, $ignore_group, $params);

        if ($where_access)
        {
            $wheres[] = $where_access;
        }

        $where_language = $this->getIgnoreWhereLanguage($prefix, $ignore_group, $params);

        if ($where_language)
        {
            $wheres[] = $where_language;
        }

        return DB::combine($wheres, 'AND');
    }

    public function getIgnoreWhereAccess(string $prefix, string $ignore_group, object $params): string|false
    {
        if ($this->getIgnoreByType('access', $ignore_group, $params))
        {
            return false;
        }

        return DB::in($prefix . '.access', Params::getAuthorisedViewLevels());
    }

    public function getIgnoreWhereLanguage(string $prefix, string $ignore_group, object $params): string|false
    {
        if ($this->getIgnoreByType('language', $ignore_group, $params))
        {
            return false;
        }

        return DB::in($prefix . '.language', [
            JFactory::getApplication()->getLanguage()->getTag(), '*',
        ]);
    }

    public function getIgnoreWhereState(string $prefix, string $ignore_group, object $params): string|false
    {
        if ($this->getIgnoreByType('state', $ignore_group, $params))
        {
            return false;
        }

        return DB::is($prefix . '.published', 1);
    }
}
