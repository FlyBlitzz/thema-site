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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Filter;

class RequirementBuilder
{
    public function __construct(
        private object $attributes,
        private string $database_name
    )
    {
    }

    /**
     * @param Filter[] $filters
     */
    public function build(array $filters): object
    {
        $separate = [];
        $main     = (object) [
            'wheres'        => [],
            'joins'         => [],
            'group_bys'     => [],
            'pre_orderings' => [],
        ];

        $data_type     = DataTypeFactory::getDataType('id', $this->attributes, 'Article', $this->database_name);
        $ignores_where = $data_type->getIgnoreWhere();

        if ( ! empty($ignores_where))
        {
            $main->wheres[] = $ignores_where;
        }

        foreach ($filters as $filter)
        {
            $wheres        = $this->getFilterWheres([$filter]);
            $joins         = $this->getFilterJoins([$filter]);
            $pre_orderings = $this->getFilterPreOrdering([$filter]);
            $group_bys = [];

            if ($this->hasComplexFilters($wheres))
            {
                $separate[] = (object) [
                    'wheres'        => $wheres,
                    'joins'         => $joins,
                    'group_bys'     => $group_bys,
                    'pre_orderings' => [],
                ];
                continue;
            }

            $main->wheres        = [...$main->wheres, ...$wheres];
            $main->joins         = [...$main->joins, ...$joins];
            $main->group_bys     = [...$main->group_bys, ...$group_bys];
            $main->pre_orderings = [...$main->pre_orderings, ...$pre_orderings];
        }

        return (object) [
            'main_group'      => $main,
            'separate_groups' => $separate,
        ];
    }

    /**
     * @param Filter[] $filters
     */
    private function getFilterJoins(array $filters): array
    {
        $joins = [];

        foreach ($filters as $filter)
        {
            $joins = [...$joins, ...$filter->getDataType()->getJoinsForFilters()];
        }

        return $joins;
    }

    /**
     * @param Filter[] $filters
     */
    private function getFilterPreOrdering(array $filters): array
    {
        $orderings = [];

        foreach ($filters as $filter)
        {
            $ordering = $filter->getDataType()->getPreOrdering($filter->getValues());

            if (empty($ordering))
            {
                continue;
            }

            $orderings[] = $ordering;
        }

        return RL_Array::clean($orderings);
    }

    /**
     * @param Filter[] $filters
     */
    private function getFilterWheres(array $filters): array
    {
        $wheres = [];

        foreach ($filters as $filter)
        {
            $where = $filter->getDataType()->getWhere($filter->getValues(), $filter->getGlue());

            if (empty($where))
            {
                continue;
            }

            $wheres[] = $where;

            if ($filter->getDataType()->getGroupName() === 'Article')
            {
                continue;
            }

            $ignores_where = $filter->getDataType()->getIgnoreWhere();

            if (empty($ignores_where))
            {
                continue;
            }

            $wheres[] = $ignores_where;
        }

        return RL_Array::clean($wheres);
    }

    /**
     * @param Filter[] $filters
     */
    private function getGroupBys(array $filters): array
    {
    }

    private function hasComplexFilters(array $wheres): bool
    {
        foreach ($wheres as $where)
        {
            if (
                str_contains($where, ' <')
                || str_contains($where, ' >')
                || str_contains($where, 'LIKE')
            )
            {
                return true;
            }
        }

        return false;
    }
}
