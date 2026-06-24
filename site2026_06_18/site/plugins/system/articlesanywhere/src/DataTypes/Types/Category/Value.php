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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category;

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper as JLayout;
use Joomla\CMS\Router\Route as JRoute;
use Joomla\Component\Content\Site\Helper\RouteHelper as JContentHelperRoute;
use Joomla\Registry\Registry as JRegistry;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;

class Value
{
    public function getCategoryImageByMatch(
        DataType $group,
        array    $match
    ): mixed
    {
        $subkey     = $group->getSubkey();
        $layout     = $group->getAttribute('layout');
        $attributes = $group->getAttributesObject();
        $type       = $subkey ?: $match['type'] ?? 'tag';

        if ($type === 'tag' && $layout)
        {
            $type = 'layout';
        }

        $image_data = (object) [
            'type' => 'full_image',
            'src'  => $group->getStoredValue('category.params.image'),
            'alt'  => $group->getStoredValue('category.params.image_alt'),
        ];

        return Image::getOutputByKey($type, $image_data, $attributes, 'category', $group->getStoredValue('title'));
    }

    public function getLink(string $sef_url): string
    {
        return '<a href="' . $sef_url . '">';
    }

    public function getSefUrl(string $url): string
    {
        return JRoute::link('site', $url, true);
    }

    public function getUrl(mixed $id, mixed $language): string
    {
        return JContentHelperRoute::getCategoryRoute($id, $language);
    }

    public function getValue(
        DataType $group,
        string   $group_key = 'category',
        string   $value_prefix = 'category'
    ): mixed
    {
        switch ($group->getKey())
        {
            case $group_key:
                return $this->getValueCategory(
                    $group->getAttribute('layout', false),
                    $group->getStoredValue($value_prefix . '.title', ''),
                    $group->getStoredValue($value_prefix . '.id'),
                    $group->getStoredValue($value_prefix . '.language'),
                    $group->getStoredValue('article.attribs')
                );

            case 'has-access':
                return $this->hasAccess($group->getStoredValue('access'));

            case 'is-published':
                return $this->isPublished($group->getStoredValue('state'));

            case 'link':
                return $this->getLink($this->getSefUrl($this->getUrl(
                    $group->getStoredValue('id'),
                    $group->getStoredValue('language')
                )));

            case 'sefurl':
                return $this->getSefUrl($this->getUrl(
                    $group->getStoredValue('id'),
                    $group->getStoredValue('language')
                ));

            case 'url':
                return $this->getUrl(
                    $group->getStoredValue('id'),
                    $group->getStoredValue('language')
                );

            case '/link':
                return '</a>';

            default:
                break;
        }

        if (RL_RegEx::match('^image-(?<id>(random|[0-9]+))(?:-(?<type>.*?))?$', $group->getKey(), $match))
        {
            return $group->getContentImageOutput($match, $group->getStoredValue('description'));
        }

        if (RL_RegEx::match('^image(?:-(?<type>.*?))?$', $group->getKey(), $match))
        {
            return $this->getCategoryImageByMatch($group, $match);
        }

        return DataType::UNHANDLED;
    }

    public function getValueCategory(
        mixed   $layout,
        string  $title,
        mixed   $id,
        mixed   $language,
        ?string $article_attribs
    ): string
    {
        if ( ! $layout)
        {
            return $title;
        }

        $layout_id = Layout::getId($layout, 'joomla.content.info_block.category');

        $displayData = [
            'item'   => (object) [
                'category_title'    => $title,
                'catid'             => $id,
                'category_language' => $language,
            ],
            'params' => new JRegistry($article_attribs),
        ];

        return JLayout::render($layout_id, $displayData);
    }

    public function hasAccess(mixed $access): bool
    {
        return in_array($access, Params::getAuthorisedViewLevels());
    }

    public function isPublished(mixed $state): bool
    {
        return $state == 1;
    }
}
