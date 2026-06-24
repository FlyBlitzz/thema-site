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

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;

class ArticleValueBinder
{
    public function bind(
        Articles              $articles,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        int                   $count,
        int                   $total
    ): void
    {
        /* @var DataType[] $data_types */
        $data_types = [
            ...$if_statements->getDataTypes(),
            ...$data_tags->getDataTypes(),
        ];

        foreach ($data_types as $data_type)
        {
            $article_count = $this->getCountFromArticleSelector(
                $data_type->getArticleSelector(),
                $count,
                $total
            );

            if (is_null($article_count))
            {
                continue;
            }

            $values  = $articles->getArticleValues($article_count);
            $numbers = $articles->getNumbers($article_count);

            $data_type->setValues($values, $numbers);
        }

        $current_data_tags = $data_tags->getCurrentDataTags();

        if (empty($current_data_tags))
        {
            return;
        }

        $values = $articles->getCurrentArticleValues();

        foreach ($current_data_tags as $data_tag)
        {
            $data_tag->setValues($values, null);
        }
    }

    private function getCountFromArticleSelector(
        mixed $article_selector,
        int   $count,
        int   $total
    ): int|string|null
    {
        if (empty($article_selector))
        {
            return $count;
        }

        if (is_numeric($article_selector))
        {
            return $article_selector;
        }

        return match ($article_selector)
        {
            'previous' => $count - 1,
            'next'     => $count + 1,
            'first'    => 1,
            'last'     => $total,
            'this'     => 'current',
            'row'      => $count,
            default    => null,
        };
    }
}
