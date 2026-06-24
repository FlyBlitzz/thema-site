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

use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Executor as HydrationExecutor;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Pagination;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Presentation\Builder as PresentationBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\RenderContext;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Renderer;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\PaginationCalculator;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Plan as SelectionPlan;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;

class Articles
{
    /**
     * @var Article[]
     */
    private array                $articles;
    private array                $articles_values;
    private object               $attributes;
    private CurrentValueResolver $current_value_resolver;
    private DataTagCollection    $data_tags;
    private                      $database;
    /**
     * @var FilterCollection[]
     */
    private array                 $filter_groups;
    private ForeachTagCollection  $foreach_tags;
    private string                $html;
    private HydrationExecutor     $hydration_executor;
    private IfStatementCollection $if_statements;
    private int                   $limit = 1;
    /**
     * @var Numbers[]
     */
    private array          $numbers = [];
    private Numbers        $numbers_template;
    private int            $offset  = 0;
    private ?Pagination    $pagination = null;
    private object         $params;
    private ?RenderContext $render_context;
    private SelectionPlan  $selection_plan;
    private string         $tag_type;
    private int            $total   = 0;

    /**
     * Articles constructor.
     *
     * @param string             $html
     * @param FilterCollection[] $filter_groups
     * @param object|null        $attributes
     * @param string             $tag_type 'article' or 'articles'
     * @param string             $database_name
     * @param RenderContext|null $render_context
     */
    public function __construct(
        $html,
        $filter_groups,
        $attributes = null,
        $tag_type = 'article',
        $database_name = '',
        ?RenderContext $render_context = null
    )
    {
        $this->render_context = $render_context ?? RenderContext::current();
        $this->initializeContext($html, $attributes, $tag_type, $database_name);
        $this->current_value_resolver = new CurrentValueResolver($this->render_context);
        $this->filter_groups          = $filter_groups;
        $this->initializeTagProcessors($database_name);
        $this->applyRenderResult(
            $this->runRenderer($database_name)
        );
        $this->buildPresentation();
    }

    /**
     * @param int|string $count
     *
     * @return array
     */
    public function getArticleValues($count)
    {
        if ($count === 'current')
        {
            return $this->getCurrentArticleValues();
        }

        return $this->articles_values[$count - 1] ?? [];
    }

    /**
     * @return array
     */
    public function getCurrentArticleValues()
    {
        return $this->current_value_resolver->getValues(
            $this->filter_groups,
            $this->data_tags,
            $this->if_statements,
            $this->foreach_tags,
            $this->hydration_executor
        );
    }

    /**
     * @param int $count
     *
     * @return Numbers|null
     */
    public function getNumbers($count)
    {
        return $this->numbers[$count] ?? null;
    }

    /**
     * @return string
     */
    public function render()
    {
        return (new ArticleOutputRenderer)->render(
            $this->articles,
            $this->params,
            $this->attributes,
            $this->pagination ?? null
        );
    }

    private function applyCurrentFilterValues(): void
    {
        $this->current_value_resolver->applyToFilters(
            $this->filter_groups,
            $this->data_tags,
            $this->if_statements,
            $this->foreach_tags,
            $this->hydration_executor
        );
    }

    private function applyRenderResult($render_result): void
    {
        $this->selection_plan     = $render_result->selection_plan;
        $this->attributes         = $this->selection_plan->attributes;
        $this->offset             = $this->selection_plan->offset;
        $this->limit              = $this->selection_plan->limit;
        $this->hydration_executor = $render_result->hydration_executor;
        $this->total              = $render_result->total;
        $this->articles_values    = $render_result->article_values;
    }

    private function buildPresentation(): void
    {
        $this->pagination = (new PaginationCalculator)
            ->getPagination($this->selection_plan, $this->total);

        $presentation_builder = new PresentationBuilder;
        $presentation         = $presentation_builder->buildNumbers(
            $this->articles_values,
            $this->total,
            $this->limit,
            $this->offset,
            $this->pagination ?? null
        );

        $this->numbers_template = $presentation->numbers_template;
        $this->numbers          = $presentation->numbers;
        $this->articles         = $presentation_builder->buildArticles(
            $this,
            $this->data_tags,
            $this->if_statements,
            $this->foreach_tags,
            $this->html,
            $this->articles_values,
            $this->numbers_template->get('total')
        );
    }

    private function createRenderRequest(string $database_name): object
    {
        return (object) [
            'html'          => $this->html,
            'filter_groups' => $this->filter_groups,
            'attributes'    => $this->attributes,
            'tag_type'      => $this->tag_type,
            'database_name' => $database_name,
            'params'        => $this->params,
            'context'       => $this->render_context,
        ];
    }

    private function initializeContext(
        string  $html,
        ?object $attributes,
        string  $tag_type,
        string  $database_name
    ): void
    {
        if (empty($html))
        {
            [$data_tag_start, $data_tag_end] = Params::getDataTagCharacters();

            $html = $data_tag_start . 'article' . $data_tag_end;
        }

        $this->html       = $html;
        $this->attributes = $attributes ?: (object) [];
        $this->tag_type   = $tag_type;
        $this->database   = new Database($database_name);

        if (isset($this->attributes->per_page) && ! isset($this->attributes->pagination))
        {
            $this->attributes->pagination = true;
        }

        $this->params = Params::get($this->attributes);
    }

    private function initializeTagProcessors(string $database_name): void
    {
        $this->data_tags     = new DataTagCollection($this->html, $database_name);
        $this->if_statements = new IfStatementCollection($this->html, $database_name);
        $this->foreach_tags  = new ForeachTagCollection($this->html, $database_name);
    }

    private function runRenderer(string $database_name)
    {
        return (new Renderer)->run(
            $this->database,
            $this->createRenderRequest($database_name),
            $this->data_tags,
            $this->if_statements,
            $this->foreach_tags,
            function (HydrationExecutor $hydration_executor, SelectionPlan $selection_plan) {
                $this->hydration_executor = $hydration_executor;
                $this->selection_plan     = $selection_plan;
                $this->applyCurrentFilterValues();
            }
        );
    }
}
