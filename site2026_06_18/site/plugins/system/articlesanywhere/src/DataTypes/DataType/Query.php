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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

defined('_JEXEC') or die;

use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\IgnoreRuleEvaluator;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\QueryKeyResolver;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\SelectBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\WhereBuilder;

class Query
{
    private IgnoreRuleEvaluator $ignore_rule_evaluator;
    private QueryKeyResolver    $query_key_resolver;
    private SelectBuilder       $select_builder;
    private WhereBuilder        $where_builder;

    public function __construct()
    {
        $this->ignore_rule_evaluator = new IgnoreRuleEvaluator;
        $this->query_key_resolver    = new QueryKeyResolver;
        $this->select_builder        = new SelectBuilder;
        $this->where_builder         = new WhereBuilder;
    }

    public function buildDefaultWhere(DataType $group, mixed $values, string $glue = 'AND'): string
    {
        return $this->where_builder->build($this->getDatabaseKey($group), $values, $glue);
    }

    public function getDatabaseKey(DataType $group, $key = '', $add_prefix = true, $case = 'underscore')
    {
        $database_key = $group->getType()?->callSetup(
            'getDatabaseKey',
            [$group, $key ?: $group->getKey(), $add_prefix, $case],
            DataType::UNHANDLED
        ) ?? DataType::UNHANDLED;

        if ($database_key !== DataType::UNHANDLED && $database_key !== null)
        {
            return $database_key;
        }

        $database_key = $group->getType()?->callQuery(
            'getDatabaseKey',
            [$group, $key ?: $group->getKey(), $add_prefix, $case],
            DataType::UNHANDLED
        ) ?? DataType::UNHANDLED;

        if ($database_key !== DataType::UNHANDLED && $database_key !== null)
        {
            return $database_key;
        }

        return $this->getFallbackDatabaseKey($group, $key, $add_prefix, $case);
    }

    public function getFallbackDatabaseKey(DataType $group, $key = '', $add_prefix = true, $case = 'underscore')
    {
        $key = $key ?: $group->getKey();

        if ($key === $group->getConfig()->getPrefix() && $group->getConfig()->getDefaultDatabaseKey())
        {
            $key = $group->getConfig()->getDefaultDatabaseKey();
        }

        $key = RL_String::toCase($key, $case);

        if ( ! $add_prefix)
        {
            return $key;
        }

        return $group->getConfig()->getDbPrefix() . '.' . $key;
    }

    public function getGroupBys(DataType $group): array
    {
        return $group->getType()?->callQuery('getGroupBys', [$group], []) ?? [];
    }

    public function getIgnoreWhere(DataType $group)
    {
        $wheres = [];

        $where_state = $this->getIgnoreWhereState($group);

        if ($where_state)
        {
            $wheres[] = $where_state;
        }

        $where_access = $this->ignore_rule_evaluator->getIgnoreWhereAccess(
            $group->getConfig()->getPrefix(),
            $group->getConfig()->getIgnoreGroup(),
            $group->getParams()
        );

        if ($where_access)
        {
            $wheres[] = $where_access;
        }

        $where_language = $this->ignore_rule_evaluator->getIgnoreWhereLanguage(
            $group->getConfig()->getPrefix(),
            $group->getConfig()->getIgnoreGroup(),
            $group->getParams()
        );

        if ($where_language)
        {
            $wheres[] = $where_language;
        }

        return DB::combine($wheres, 'AND');
    }

    public function getJoins(DataType $group): array
    {
        return $group->getType()?->callQuery('getJoins', [$group], []) ?? [];
    }

    public function getJoinsForFilters(DataType $group): array
    {
        $joins = $group->getType()?->callQuery('getJoinsForFilters', [$group], null);

        if ($joins !== null)
        {
            return $joins;
        }

        return $this->getJoins($group);
    }

    public function getPreOrdering(DataType $group, $values): string
    {
        return $group->getType()?->callQuery('getPreOrdering', [$group, $values], '') ?? '';
    }

    public function getQueryKeys(DataType $group): array
    {
        $query_keys = $group->getType()?->callQuery('getQueryKeys', [$group], null);

        if ($query_keys !== null)
        {
            return $query_keys;
        }

        return $this->query_key_resolver->resolve(
            $group,
            $group->getConfig()->getJsonKeys(),
            $group->getConfig()->getDatabaseFields(),
            $group->getConfig()->getPrefix()
        );
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return $group->getType()?->callQuery('getRequiredQueryKeys', [$group], []) ?? [];
    }

    public function getSelects(DataType $group): array
    {
        $selects = $group->getType()?->callQuery(
            'getSelects',
            [$group],
            DataType::UNHANDLED
        );

        if ($selects !== DataType::UNHANDLED)
        {
            return $selects;
        }

        return $this->getSelectsByKeys($group, $this->getAllQueryKeys($group));
    }

    public function getSelectsByKeys(DataType $group, array $keys): array
    {
        return $this->select_builder->build(
            $keys,
            $group->getConfig()->getPrefix(),
            $group->getConfig()->getDatabaseColumnCase()
        );
    }

    public function getSelectsForFilters(DataType $group): array
    {
        return $group->getType()?->callQuery('getSelectsForFilters', [$group], []) ?? [];
    }

    public function getWhere(DataType $group, $values, $glue = 'AND')
    {
        $where = $group->getType()?->callQuery(
            'getWhere',
            [
                $group,
                $values,
                $glue,
                $this,
            ],
            DataType::UNHANDLED
        );

        if ($where !== DataType::UNHANDLED)
        {
            return $where;
        }

        return $this->where_builder->build($this->getDatabaseKey($group), $values, $glue);
    }

    private function getAllQueryKeys(DataType $group): array
    {
        return [...$this->getRequiredQueryKeys($group), ...$this->getQueryKeys($group)];
    }

    private function getIgnoreWhereState(DataType $group): mixed
    {
        $where = $group->getType()?->callQuery('getIgnoreWhereState', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($where !== DataType::UNHANDLED)
        {
            return $where;
        }

        return $this->ignore_rule_evaluator->getIgnoreWhereState(
            $group->getConfig()->getPrefix(),
            $group->getConfig()->getIgnoreGroup(),
            $group->getParams()
        );
    }
}
