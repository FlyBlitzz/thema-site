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

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\ArticleHydrator;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Executor as HydrationExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Planner as HydrationPlanner;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\QueryBuilder as HydrationQueryBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\ArticleSelector;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\CategoryStateGuard;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\PaginationCalculator;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Executor as SelectionExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\QueryBuilder as SelectionQueryBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\RequirementBuilder as SelectionRequirementBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\OrderingCollection;

class Renderer
{
    public function run(
        Database              $database,
        object                $request,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        ?callable             $before_select = null
    ): object
    {
        return Trace::measure('render.pipeline', function () use (
            $database,
            $request,
            $data_tags,
            $if_statements,
            $foreach_tags,
            $before_select
        ) {
            $collector      = new RequirementCollector;
            $hydration_plan = $this->collectHydrationPlan(
                $collector,
                $request,
                $data_tags,
                $if_statements,
                $foreach_tags
            );
            $orderings = null;

            $selection_plan = $this->buildSelectionPlan($request);
            [
                $selection_requirement_builder,
                $selection_executor,
                $hydration_executor,
            ] = $this->createExecutors(
                $database,
                $selection_plan,
                $hydration_plan,
                $orderings
            );

            if ($before_select)
            {
                $before_select($hydration_executor, $selection_plan, $hydration_plan);
            }

            $selection_plan->selection_requirements = $this->collectSelectionRequirements(
                $collector,
                $request,
                $selection_requirement_builder
            );

            $cached_result = $this->getCachedResult(
                $request->context,
                $selection_plan,
                $hydration_plan
            );

            if ( ! is_null($cached_result))
            {
                Trace::add('render.cache', ['hit' => true, 'tag_type' => $request->tag_type]);

                return (object) [
                    'selection_plan'     => $selection_plan,
                    'hydration_executor' => $hydration_executor,
                    'article_values'     => $cached_result['article_values'],
                    'total'              => $cached_result['total'],
                ];
            }

            Trace::add('render.cache', ['hit' => false, 'tag_type' => $request->tag_type]);

            $selection_result = $this->selectArticles(
                $selection_requirement_builder,
                $selection_executor,
                $selection_plan,
                $request
            );
            $article_values   = $this->hydrateArticles(
                $hydration_executor,
                $hydration_plan,
                $selection_plan,
                $selection_result
            );

            $result = (object) [
                'selection_plan'     => $selection_plan,
                'hydration_executor' => $hydration_executor,
                'article_values'     => $article_values,
                'total'              => $selection_result->total,
            ];

            $this->storeCachedResult(
                $request->context,
                $selection_plan,
                $hydration_plan,
                $article_values,
                $selection_result->total
            );

            return $result;
        });
    }

    private function buildSelectionPlan(object $request)
    {
        return (new PaginationCalculator)->buildSelectionPlan($request);
    }

    private function collectHydrationPlan(
        RequirementCollector  $collector,
        object                $request,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags
    )
    {
        return $collector->collectHydrationPlan(
            $request,
            $data_tags,
            $if_statements,
            $foreach_tags
        );
    }

    private function collectSelectionRequirements(
        RequirementCollector        $collector,
        object                      $request,
        SelectionRequirementBuilder $selection_requirement_builder
    )
    {
        return $collector->collectSelectionRequirements(
            $request,
            $selection_requirement_builder
        );
    }

    private function createExecutors(
        Database           $database,
                           $selection_plan,
                           $hydration_plan,
        ?OrderingCollection $orderings
    ): array
    {
        $selection_requirement_builder = new SelectionRequirementBuilder(
            $selection_plan->attributes,
            $database->name
        );
        $query_assembler               = new QueryAssembler(
            $hydration_plan->data_types,
            $selection_plan,
            $orderings
        );
        $selection_query_builder       = new SelectionQueryBuilder($query_assembler);
        $hydration_query_builder       = new HydrationQueryBuilder($query_assembler);
        $category_state_guard          = new CategoryStateGuard($database);
        $selection_executor            = new SelectionExecutor(
            $database,
            $selection_query_builder,
            $category_state_guard
        );
        $hydration_executor            = new HydrationExecutor(
            $database,
            $hydration_query_builder
        );

        return [
            $selection_requirement_builder,
            $selection_executor,
            $hydration_executor,
        ];
    }

    private function getCachedResult(
        ?RenderContext $context,
                       $selection_plan,
                       $hydration_plan
    ): ?array
    {
        if ( ! $context)
        {
            return null;
        }

        return $context->getRenderResult(
            $this->getRenderCacheKey($selection_plan, $hydration_plan)
        );
    }

    private function getRenderCacheKey($selection_plan, $hydration_plan): string
    {
        $normalized_selection_requirements = [];

        foreach ($selection_plan->selection_requirements as $requirements)
        {
            $normalized_separate_groups = [];

            foreach ($requirements->separate_groups as $group)
            {
                $normalized_separate_groups[] = $this->normalizeQueryGroup($group);
            }

            $normalized_selection_requirements[] = [
                'main'     => $this->normalizeQueryGroup($requirements->main_group),
                'separate' => $normalized_separate_groups,
            ];
        }

        $normalized_data_types = [];

        foreach ($hydration_plan->data_types as $data_type)
        {
            $normalized_data_types[] = [
                'group'    => $data_type->getGroupName(),
                'key'      => $data_type->getKey(),
                'subkey'   => $data_type->getSubkey(),
                'database' => $data_type->getDatabaseName(),
                'required' => $data_type->getRequiredQueryKeys(),
                'query'    => $data_type->getQueryKeys(),
            ];
        }

        return md5(serialize([
            'database_name'          => $selection_plan->database_name,
            'tag_type'               => $selection_plan->tag_type,
            'is_single'              => $selection_plan->is_single,
            'limit'                  => $selection_plan->limit,
            'offset'                 => $selection_plan->offset,
            'pagination_limit'       => $selection_plan->pagination_limit,
            'pagination_offset'      => $selection_plan->pagination_offset,
            'query_limit'            => $selection_plan->getQueryLimit(),
            'query_offset'           => $selection_plan->getQueryOffset(),
            'minimum'                => $selection_plan->attributes->minimum ?? null,
            'ordering'               => $selection_plan->params->ordering ?? null,
            'ordering_direction'     => $selection_plan->params->ordering_direction ?? null,
            'selection_requirements' => $normalized_selection_requirements,
            'data_types'             => $normalized_data_types,
        ]));
    }

    private function hydrateArticles(
        HydrationExecutor $hydration_executor,
                          $hydration_plan,
                          $selection_plan,
                          $selection_result
    ): array
    {
        $resolved_plan = (new HydrationPlanner)->buildPlan(
            $hydration_plan,
            $selection_plan,
            $selection_result
        );

        return (new ArticleHydrator($hydration_executor))
            ->hydrate($resolved_plan, $selection_result);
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

    private function selectArticles(
        SelectionRequirementBuilder $selection_requirement_builder,
        SelectionExecutor           $selection_executor,
                                    $selection_plan,
        object                      $request
    )
    {
        $selector = new ArticleSelector(
            $selection_requirement_builder,
            $selection_executor,
            $request->context
        );

        return $selector->select($selection_plan);
    }

    private function storeCachedResult(
        ?RenderContext $context,
                       $selection_plan,
                       $hydration_plan,
        array          $article_values,
        int            $total
    ): void
    {
        if ( ! $context)
        {
            return;
        }

        $context->setRenderResult(
            $this->getRenderCacheKey($selection_plan, $hydration_plan),
            [
                'article_values' => $article_values,
                'total'          => $total,
            ]
        );
    }
}
