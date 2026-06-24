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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\RenderContext;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Executor as SelectionExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Plan as SelectionPlan;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\RequirementBuilder as SelectionRequirementBuilder;

class ArticleSelector
{
    public function __construct(
        private SelectionRequirementBuilder $selection_requirement_builder,
        private SelectionExecutor           $selection_executor,
        private ?RenderContext              $render_context = null
    )
    {
    }

    public function select(SelectionPlan $plan): object
    {
        return Trace::measure('selection.plan', function () use ($plan) {
            $selection_requirements = $plan->selection_requirements ?: $this->getSelectionRequirements($plan);
            $cache_key              = $this->getCacheKey($plan, $selection_requirements);

            if ($this->render_context)
            {
                $cached_result = $this->render_context->getSelectionResult($cache_key);

                if ( ! is_null($cached_result))
                {
                    Trace::add('selection.cache', [
                        'hit'      => true,
                        'tag_type' => $plan->tag_type,
                    ]);

                    return $cached_result;
                }
            }

            Trace::add('selection.cache', [
                'hit'      => false,
                'tag_type' => $plan->tag_type,
            ]);

            Trace::add('selection.plan.values', [
                'tag_type'           => $plan->tag_type,
                'filter_group_count' => count($selection_requirements),
                'minimum'            => $plan->attributes->minimum ?? null,
            ]);

            if ($plan->is_single)
            {
                $ids = $this->selection_executor->getArticleIdsBySelectionRequirements(
                    $selection_requirements[0] ?? (object) [
                    'main_group'      => (object) [
                        'wheres'        => [],
                        'joins'         => [],
                        'group_bys'     => [],
                        'pre_orderings' => [],
                    ],
                    'separate_groups' => [],
                ]
                );

                Trace::add('selection.match_ids', [
                    'matched_ids' => $ids,
                    'total'       => count($ids),
                ]);

                return $this->storeSelectionResult($cache_key, (object) [
                    'matched_ids'                  => $ids,
                    'total'                        => count($ids),
                    'page_ids'                     => $ids,
                    'used_separate_ordering_query' => false,
                ]);
            }

            $ids = [];

            foreach ($selection_requirements as $requirements)
            {
                $ids_by_filters = $this->selection_executor->getArticleIdsBySelectionRequirements($requirements);
                $ids            = [...$ids, ...$ids_by_filters];
            }

            $ids = array_values(array_unique($ids));

            if (isset($plan->attributes->minimum) && count($ids) < (int) $plan->attributes->minimum)
            {
                $ids = [];
            }

            $result = (object) [
                'matched_ids'                  => $ids,
                'total'                        => count($ids),
                'page_ids'                     => [],
                'used_separate_ordering_query' => false,
            ];

            if (empty($ids))
            {
                Trace::add('selection.match_ids', [
                    'matched_ids' => [],
                    'total'       => 0,
                ]);

                return $this->storeSelectionResult($cache_key, $result);
            }

            $result->used_separate_ordering_query = $this->selection_executor->shouldUseSeparateLimitOrderingQuery(count($ids));

            Trace::add('selection.match_ids', [
                'matched_ids'                 => $result->matched_ids,
                'total'                       => $result->total,
                'uses_separate_ordering_pass' => $result->used_separate_ordering_query,
            ]);

            if ($result->used_separate_ordering_query)
            {
                $result->page_ids = $this->selection_executor->getPageIds($result->matched_ids);

                Trace::add('selection.page_ids', [
                    'page_ids' => $result->page_ids,
                ]);
            }

            return $this->storeSelectionResult($cache_key, $result);
        });
    }

    private function getCacheKey(SelectionPlan $plan, array $selection_requirements): string
    {
        $normalized_requirements = [];

        foreach ($selection_requirements as $requirements)
        {
            $normalized_separate = [];

            foreach ($requirements->separate_groups as $group)
            {
                $normalized_separate[] = $this->normalizeQueryGroup($group);
            }

            $normalized_requirements[] = [
                'main'     => $this->normalizeQueryGroup($requirements->main_group),
                'separate' => $normalized_separate,
            ];
        }

        return md5(serialize([
            'database_name'          => $plan->database_name,
            'tag_type'               => $plan->tag_type,
            'is_single'              => $plan->is_single,
            'limit'                  => $plan->limit,
            'offset'                 => $plan->offset,
            'pagination_limit'       => $plan->pagination_limit,
            'pagination_offset'      => $plan->pagination_offset,
            'query_limit'            => $plan->getQueryLimit(),
            'query_offset'           => $plan->getQueryOffset(),
            'minimum'                => $plan->attributes->minimum ?? null,
            'ordering'               => $plan->params->ordering ?? null,
            'ordering_direction'     => $plan->params->ordering_direction ?? null,
            'selection_requirements' => $normalized_requirements,
        ]));
    }

    private function getSelectionRequirements(SelectionPlan $plan): array
    {
        $requirements = [];

        foreach ($plan->filter_groups as $filters)
        {
            $requirements[] = $this->selection_requirement_builder->build($filters->get() ?? []);
        }

        return $requirements;
    }

    private function normalizeQueryGroup(object $group): array
    {
        return [
            'wheres'        => array_values($group->wheres),
            'joins'         => array_values($group->joins),
            'group_bys'     => array_values($group->group_bys),
            'pre_orderings' => array_values($group->pre_orderings),
        ];
    }

    private function storeSelectionResult(string $cache_key, object $result): object
    {
        if ( ! $this->render_context)
        {
            return $result;
        }

        return $this->render_context->setSelectionResult($cache_key, $result);
    }
}
