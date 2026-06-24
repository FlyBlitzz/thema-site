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

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Pagination;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class ArticleOutputRenderer
{
    /**
     * @param Article[] $articles
     */
    public function render(array $articles, object $params, object $attributes, ?Pagination $pagination = null): string
    {

        $article = reset($articles);
        return !empty($article) ? $article->render() : '';
    }

    private function renderPagination(?Pagination $pagination, string $position): string
    {
    }
}
