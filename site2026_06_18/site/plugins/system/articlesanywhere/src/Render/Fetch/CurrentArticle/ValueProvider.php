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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\CurrentArticle;

defined('_JEXEC') or die;

use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Executor as HydrationExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\RenderContext;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\FilterCollection;

class ValueProvider
{
    /**
     * @param FilterCollection[] $filter_groups
     */
    public function getValues(
        int                   $article_id,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        array                 $filter_groups,
        HydrationExecutor     $hydration_executor,
        ?RenderContext        $render_context = null
    ): array
    {
        if ( ! $article_id)
        {
            return [];
        }

        $plan = $this->buildPlan(
            $article_id,
            $data_tags,
            $if_statements,
            $foreach_tags,
            $filter_groups
        );

        $cache_key = $this->getCacheKey($article_id, $plan);

        if ($render_context)
        {
            $values = $render_context->getCurrentArticleValues($cache_key);

            if ( ! is_null($values))
            {
                return $values;
            }
        }

        $cache = new RL_Cache([
            __METHOD__,
            $cache_key,
        ]);

        if ($cache->exists())
        {
            $values = $cache->get();

            return $render_context
                ? $render_context->setCurrentArticleValues($cache_key, $values)
                : $values;
        }

        $values = $this->hydrate($plan, $hydration_executor) ?? [];

        $cache->set($values);

        return $render_context
            ? $render_context->setCurrentArticleValues($cache_key, $values)
            : $values;
    }

    /**
     * @param FilterCollection[] $filter_groups
     */
    private function buildPlan(
        int                   $article_id,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        array                 $filter_groups
    ): object
    {
        return Trace::measure('current_article.plan', function () use (
            $article_id,
            $data_tags,
            $if_statements,
            $foreach_tags,
            $filter_groups
        ) {
            $data_tag_groups     = $data_tags->getCurrentDataTypes();
            $if_statement_groups = $if_statements->getDataTypes();

            $data_types = [...$data_tag_groups, ...$if_statement_groups];


            foreach ($filter_groups as $filters)
            {
                $data_types = [...$data_types, ...$filters->getValueTypes()];
            }

            $plan = (object) [
                'data_types'     => $data_types,
                'article_ids'    => $article_id ? [$article_id] : [],
                'apply_ordering' => false,
                'apply_limits'   => 1,
                'use_local_db'   => true,
            ];

            $filter_value_groups = 0;

            foreach ($filter_groups as $filters)
            {
                $filter_value_groups += count($filters->getValueTypes());
            }

            Trace::add('current_article.plan.values', [
                'article_id'            => $article_id,
                'data_tag_groups'       => count($data_tag_groups),
                'if_statement_groups'   => count($if_statement_groups),
                'filter_value_groups'   => $filter_value_groups,
                'hydration_group_count' => count($data_types),
                'use_local_db'          => $plan->use_local_db,
            ]);

            return $plan;
        });
    }

    private function getCacheKey(int $article_id, object $plan): string
    {
        $data_types = [];

        foreach ($plan->data_types as $data_type)
        {
            $data_types[] = [
                'group'    => $data_type->getGroupName(),
                'key'      => $data_type->getKey(),
                'subkey'   => $data_type->getSubkey(),
                'database' => $data_type->getDatabaseName(),
                'required' => $data_type->getRequiredQueryKeys(),
                'query'    => $data_type->getQueryKeys(),
            ];
        }

        $signature = [
            'article_id'     => $article_id,
            'use_local_db'   => $plan->use_local_db,
            'apply_ordering' => $plan->apply_ordering,
            'apply_limits'   => $plan->apply_limits,
            'data_types'     => $data_types,
        ];

        return md5(serialize($signature));
    }

    private function hydrate(object $plan, HydrationExecutor $hydration_executor): array
    {
        return Trace::measure('current_article.hydration', function () use ($plan, $hydration_executor) {
            $article_id = (int) ($plan->article_ids[0] ?? 0);

            if ( ! $article_id)
            {
                return [];
            }

            $values = $hydration_executor->getValuesByArticleId(
                $article_id,
                $plan->data_types,
                $plan->use_local_db
            );

            Trace::add('current_article.hydration.values', [
                'article_id' => $article_id,
                'has_values' => ! empty($values),
            ]);

            return $values ?? [];
        });
    }
}
