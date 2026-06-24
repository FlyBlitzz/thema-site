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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Plan as SelectionPlan;

class Planner
{
    public function buildPlan(
        object        $base_plan,
        SelectionPlan $selection_plan,
        object        $selection_result
    ): object
    {
        return Trace::measure('hydration.plan', function () use ($base_plan, $selection_plan, $selection_result) {
            $plan = (object) [
                'data_types'     => $base_plan->data_types,
                'article_ids'    => [],
                'apply_ordering' => true,
                'apply_limits'   => true,
                'use_local_db'   => $base_plan->use_local_db,
            ];

            if (empty($selection_result->matched_ids))
            {
                Trace::add('hydration.plan.values', [
                    'article_ids'     => [],
                    'apply_ordering'  => $plan->apply_ordering,
                    'apply_limits'    => $plan->apply_limits,
                    'use_local_db'    => $plan->use_local_db,
                    'selected_source' => 'none',
                ]);

                return $plan;
            }

            if ($selection_plan->is_single)
            {
                $plan->article_ids    = $selection_result->matched_ids;
                $plan->apply_ordering = true;
                $plan->apply_limits   = 1;

                Trace::add('hydration.plan.values', [
                    'article_ids'     => $plan->article_ids,
                    'apply_ordering'  => $plan->apply_ordering,
                    'apply_limits'    => $plan->apply_limits,
                    'use_local_db'    => $plan->use_local_db,
                    'selected_source' => 'matched_ids',
                ]);

                return $plan;
            }

            if ($selection_result->used_separate_ordering_query)
            {
                $plan->article_ids    = $selection_result->page_ids;
                $plan->apply_ordering = false;
                $plan->apply_limits   = false;

                Trace::add('hydration.plan.values', [
                    'article_ids'     => $plan->article_ids,
                    'apply_ordering'  => $plan->apply_ordering,
                    'apply_limits'    => $plan->apply_limits,
                    'use_local_db'    => $plan->use_local_db,
                    'selected_source' => 'page_ids',
                ]);

                return $plan;
            }

            $plan->article_ids    = $selection_result->matched_ids;
            $plan->apply_ordering = true;
            $plan->apply_limits   = true;

            Trace::add('hydration.plan.values', [
                'article_ids'     => $plan->article_ids,
                'apply_ordering'  => $plan->apply_ordering,
                'apply_limits'    => $plan->apply_limits,
                'use_local_db'    => $plan->use_local_db,
                'selected_source' => 'matched_ids',
            ]);

            return $plan;
        });
    }
}
