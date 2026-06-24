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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Author;

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper as JLayout;
use Joomla\Registry\Registry as JRegistry;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;

class Value
{
    public function getAuthorValue(
        mixed  $layout,
        ?string $created_by_alias,
        ?string $author_name,
        ?string $article_attribs
    ): string
    {
        $created_by_alias = $created_by_alias ?? '';
        $author_name      = $author_name ?? '';
        $article_attribs  = $article_attribs ?? '';

        if ( ! $layout)
        {
            return $created_by_alias ?: $author_name;
        }

        $layout_id = Layout::getId($layout, 'joomla.content.info_block.author');

        $displayData = [
            'item'   => (object) [
                'created_by_alias' => $created_by_alias,
                'author'           => $author_name,
                'contact_link'     => '',
            ],
            'params' => new JRegistry($article_attribs),
        ];

        return JLayout::render($layout_id, $displayData);
    }

    public function getValue(DataType $group): mixed
    {
        $key = $group->getKey();

        if ($key === 'password')
        {
            return '***';
        }

        if ($key === 'author')
        {
            return $this->getAuthorValue(
                $group->getAttribute('layout', false),
                $group->getStoredValue('created-by-alias'),
                $group->getStoredValue('author.name'),
                $group->getStoredValue('article.attribs')
            );
        }

        return $group->getDefaultValue();
    }
}
