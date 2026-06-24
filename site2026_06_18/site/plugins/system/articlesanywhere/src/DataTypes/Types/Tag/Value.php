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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Tag;

defined('_JEXEC') or die;

use Joomla\CMS\Router\Route as JRoute;
use Joomla\Component\Tags\Site\Helper\RouteHelper as JTagsHelperRoute;
use RegularLabs\Library\Input as RL_Input;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Tags as TagsHelper;

class Value
{
    public function getTag(DataType $group): mixed
    {
        return $group->getRuntimeValue('tag');
    }

    public function getValue(DataType $group): mixed
    {
        switch ($group->getKey())
        {
            case 'has-access':
                return $this->hasAccess($group);

            case 'is-published':
                return $this->isPublished($group);

            case 'link':
                return $this->getLink($group);

            case 'sefurl':
                return $this->getSefUrl($group);

            case 'url':
                return $this->getUrl($group);

            case '/link':
                return '</a>';

            default:
                break;
        }

        if (RL_RegEx::match('^image-(?<id>teaser|intro|introtext|full|fulltext)$', $group->getKey(), $match))
        {
            return $this->getImageByMatch($group, $match);
        }

        if ($group->hasValue())
        {
            return $group->getDefaultValue();
        }

        $use_links = $group->getAttribute('links', true);

        if (
            RL_Input::getCmd('option') === 'com_finder'
            && RL_Input::getCmd('format') === 'json'
        )
        {
            $use_links = false;
        }

        $tag = $this->getTag($group);

        if ( ! $tag)
        {
            return '';
        }

        return TagsHelper::getOutput([$tag], '', null, $use_links);
    }

    public function setTag(DataType $group, mixed $tag): bool
    {
        $group->setRuntimeValue('tag', $tag);

        return true;
    }

    private function getImageByMatch(DataType $group, array $match): mixed
    {
        $key = $group->getSubkey() ?: 'tag';

        if ($key === 'tag' && $group->getAttribute('layout'))
        {
            $key = 'layout';
        }

        switch ($match['id'])
        {
            case 'full':
            case 'fulltext':
                $type       = 'fulltext';
                $image_data = (object) [
                    'type'    => 'full_image',
                    'src'     => $group->getStoredValue('tag.images.image_fulltext'),
                    'float'   => $group->getStoredValue('tag.images.float_fulltext'),
                    'alt'     => $group->getStoredValue('tag.images.image_fulltext_alt'),
                    'caption' => $group->getStoredValue('tag.images.image_fulltext_caption'),
                ];
                break;

            case 'intro':
            case 'introtext':
            case 'teaser':
            default:
                $type       = 'intro';
                $image_data = (object) [
                    'type'    => 'intro_image',
                    'src'     => $group->getStoredValue('tag.images.image_intro'),
                    'float'   => $group->getStoredValue('tag.images.float_intro'),
                    'alt'     => $group->getStoredValue('tag.images.image_intro_alt'),
                    'caption' => $group->getStoredValue('tag.images.image_intro_caption'),
                ];
                break;
        }

        return Image::getOutputByKey($key, $image_data, $group->getAttributesObject(), $type);
    }

    private function getLink(DataType $group): string
    {
        return '<a href="' . $this->getSefUrl($group) . '">';
    }

    private function getSefUrl(DataType $group): string
    {
        return JRoute::link('site', $this->getUrl($group), true);
    }

    private function getUrl(DataType $group): string
    {
        return JTagsHelperRoute::getTagRoute($group->getStoredValue('id'));
    }

    private function hasAccess(DataType $group): bool
    {
        return in_array($group->getStoredValue('access'), Params::getAuthorisedViewLevels());
    }

    private function isPublished(DataType $group): bool
    {
        return (int) $group->getStoredValue('published') === 1;
    }
}
