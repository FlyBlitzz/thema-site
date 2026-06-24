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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\RegEx as RL_RegEx;

class QueryKeys
{
    public function get(string $key): ?array
    {
        $keys = match ($key)
        {
            'article'           => [],
            'has-access'        => ['article.access'],
            'is-published'      => ['article.state', 'article.publish-up', 'article.publish-down'],
            'featured',
            'featured-up',
            'featured-down',
            'is-featured',
            'featured-ordering' => [
                'article.featured',
                'frontpage.ordering',
                'frontpage.featured-up',
                'frontpage.featured-down',
            ],
            'text'              => ['article.introtext', 'article.fulltext'],
            'url',
            'sefurl',
            'link'              => ['article.title', 'article.alias', 'article.catid', 'article.language'],
            'edit',
            'edit-url'          => [
                'article.alias',
                'article.catid',
                'article.language',
                'article.state',
                'article.created-by',
                'article.publish-up',
                'article.publish-down',
                'article.checked-out',
                'article.checked-out-time',
            ],
            'can-edit'          => ['article.state', 'article.created-by'],
            'is-checked-out'    => ['article.checked-out'],
            'readmore'          => [
                'article.title', 'article.alias', 'article.catid', 'article.language', 'article.attribs',
            ],
            'link-a',
            'link-b',
            'link-c'            => ['article.urls'],
            default             => null,
        };

        if ($keys !== null)
        {
            return $keys;
        }

        if (RL_RegEx::match('^/?(image|video|youtube|vimeo)-(count|random|[0-9]+)(-|$)', $key))
        {
            return ['article.title', 'article.introtext', 'article.fulltext'];
        }

        if (RL_RegEx::match('^image-(intro|introtext|fulltext)(-|$)', $key))
        {
            return ['article.title', 'article.images'];
        }

        if (RL_RegEx::match('^meta-', $key))
        {
            return ['article.metadata'];
        }

        return null;
    }
}
