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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Presentation;

defined('_JEXEC') or die;

use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\CurrentArticle;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Pagination;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Article;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Articles;

class Builder
{
    /**
     * @return Article[]
     */
    public function buildArticles(
        Articles              $articles_context,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        string                $html,
        array                 $article_values,
        int                   $total
    ): array
    {
        $articles = [];

        foreach ($article_values as $i => $values)
        {
            $count = $i + 1;

            $articles[] = new Article(
                RL_Object::clone($data_tags),
                RL_Object::clone($if_statements),
                RL_Object::clone($foreach_tags),
                $articles_context,
                $html,
                $count,
                $total
            );
        }

        return $articles;
    }

    public function buildNumbers(
        array       $article_values,
        int         $total,
        int         $limit,
        int         $offset,
        ?Pagination $pagination = null
    ): object
    {
        $total_results       = count($article_values);
        $total_no_limits     = $total;
        $total_no_pagination = min($limit, $total - $offset);

        $numbers_template = new Numbers(
            $total_results,
            $total_no_limits,
            $total_no_pagination,
            $limit,
            $offset
        );

        $numbers    = [];
        $current_id = CurrentArticle::getId();

        foreach ($article_values as $i => $values)
        {
            $count = $i + 1;

            $numbers[$count] = RL_Object::clone($numbers_template);
        }

        return (object) [
            'numbers_template' => $numbers_template,
            'numbers'          => $numbers,
        ];
    }
}
