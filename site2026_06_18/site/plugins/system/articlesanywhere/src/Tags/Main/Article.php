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

use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;

class Article
{
    private Articles              $articles;
    private int                   $count;
    private DataTagCollection     $data_tags;
    private ForeachTagCollection  $foreach_tags;
    private string                $html;
    private IfStatementCollection $if_statements;
    private int                   $total;

    /**
     * Article constructor.
     *
     * @param DataTagCollection     $data_tags
     * @param IfStatementCollection $if_statements
     * @param ForeachTagCollection  $foreach_tags
     * @param Articles              $articles
     * @param string                $html
     * @param int                   $count
     * @param int                   $total
     */
    public function __construct(
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags,
        Articles              $articles,
                              $html,
                              $count,
                              $total
    )
    {
        $this->data_tags     = $data_tags;
        $this->if_statements = $if_statements;
        $this->articles = $articles;

        $this->html  = $html;
        $this->count = $count;
        $this->total = $total;

        $this->setValues();
    }

    /**
     * @return string
     */
    public function render()
    {
        $this->if_statements->replace($this->html);
        $this->data_tags->replace($this->html);

        return $this->html;
    }

    private function setValues()
    {

        (new ArticleValueBinder)->bind(
            $this->articles,
            $this->data_tags,
            $this->if_statements,
            new ForeachTagCollection(''),
            $this->count,
            $this->total
        );
    }
}
