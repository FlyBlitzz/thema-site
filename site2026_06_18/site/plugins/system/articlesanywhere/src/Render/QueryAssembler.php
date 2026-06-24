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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseQuery as JDatabaseQuery;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Plan as SelectionPlan;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\OrderingCollection;

class QueryAssembler
{
    public function __construct(
        private array               $select_data_types,
        private SelectionPlan       $selection_plan,
        private ?OrderingCollection $orderings = null
    )
    {
    }

    public function buildQuery(
        array $selects,
        array $wheres = [],
        array $joins = [],
        array $group_bys = [],
        bool  $apply_ordering = true,
        bool  $apply_limits = true
    ): JDatabaseQuery|array
    {

        $selects   = RL_Array::clean($selects);
        $wheres    = RL_Array::clean($wheres);
        $joins     = RL_Array::clean($joins);
        $group_bys = RL_Array::clean($group_bys);

        if (empty($selects))
        {
            return [];
        }

        $query = DB::getQuery()
            ->from(DB::quoteName('#__content', 'article'))
            ->select($selects);

        if ( ! empty($wheres))
        {
            $query->where($wheres);
        }

        foreach ($joins as $table => $condition)
        {
            $query->join('LEFT', $table, $condition);
        }


        $offset = 0;
        $limit  = 1;

        $query->setLimit($limit, $offset);

        return $query;
    }

    public function getOrderingJoins(): array
    {

        return [];
    }

    public function getOrderingSelects(): array
    {

        return [];
    }

    public function getQueryLimit(): int
    {
        $limit = $this->selection_plan->getQueryLimit();

        if ($this->selection_plan->getQueryOffset() > 0 && $limit === 0)
        {
            $limit = 9999;
        }

        return $limit;
    }

    public function getQueryOffset(): int
    {
        return $this->selection_plan->getQueryOffset();
    }

    public function getValueJoins($data_types = null): array
    {
        $data_types ??= $this->select_data_types;

        $joins = [];

        foreach ($data_types as $data_type)
        {
            $joins = [...$joins, ...$data_type->getJoins()];
        }

        return $joins;
    }

    public function getValueSelects($data_types = null): array
    {
        $data_types ??= $this->select_data_types;

        $selects = [];

        foreach ($data_types as $data_type)
        {
            $selects = [...$selects, ...$data_type->getSelects()];
        }

        return $selects;
    }

    public function shouldUseSeparateLimitOrderingQuery(int $nr_of_results): bool
    {
        if ($nr_of_results > $this->selection_plan->limit)
        {
            return true;
        }

        return $this->hasExoticOrderings();
    }

    private function hasExoticOrderings(): bool
    {

        return false;
    }
}
