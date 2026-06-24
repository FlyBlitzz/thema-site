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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Render\CurrentArticle;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\CurrentArticle\ValueProvider;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Executor as HydrationExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\RenderContext;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;

class CurrentValueResolver
{
    private mixed $current_article_values = null;

    public function __construct(
        private ?RenderContext $render_context = null
    )
    {
    }

    public function applyToFilters(
        array                 $filter_groups,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        HydrationExecutor     $hydration_executor
    ): void
    {
        if ( ! $this->requiresCurrentValues($filter_groups))
        {
            return;
        }

        $this->applyCurrentValues(
            $filter_groups,
            $this->getValues(
                $filter_groups,
                $data_tags,
                $if_statements,
                $foreach_tags,
                $hydration_executor
            )
        );
    }

    public function getValues(
        array                 $filter_groups,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        HydrationExecutor     $hydration_executor
    ): array
    {
        $article_id = CurrentArticle::getId();

        if ( ! is_null($this->current_article_values))
        {
            return $this->current_article_values;
        }

        if ( ! $article_id)
        {
            $this->current_article_values = [];

            return $this->current_article_values;
        }

        $provider = new ValueProvider;
        $values   = $provider->getValues(
            $article_id,
            $data_tags,
            $if_statements,
            $foreach_tags,
            $filter_groups,
            $hydration_executor,
            $this->render_context
        );

        $this->current_article_values = $values ?? [];

        return $this->current_article_values;
    }

    /**
     * @param FilterCollection[] $filter_groups
     */
    private function applyCurrentValues(array $filter_groups, array $values): void
    {
        foreach ($filter_groups as $filters)
        {
            foreach ($filters->getValueTypes() as $data_type)
            {
                $data_type->setValues($values, null);
            }
        }
    }

    /**
     * @param FilterCollection[] $filter_groups
     */
    private function requiresCurrentValues(array $filter_groups): bool
    {
        foreach ($filter_groups as $filters)
        {
            if (empty($filters->getValueTypes()))
            {
                continue;
            }

            return true;
        }

        return false;
    }
}
