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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Config;

defined('_JEXEC') or die;

use Joomla\CMS\Factory as JFactory;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Library\Parameters as RL_Parameters;
use RegularLabs\Library\PluginTag as RL_PluginTag;
use RegularLabs\Library\User as RL_User;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class Params
{
    public static function get(?object $overrides = null): object
    {
        $cache = new RL_Cache(__METHOD__);

        if ($cache->exists())
        {
            return RL_Parameters::overrideFromObject(
                $cache->get(),
                RL_Object::changeKeyCase($overrides, 'underscore')
            );
        }

        $params = RL_Parameters::getPlugin('articlesanywhere');

        $params->article_tag = RL_PluginTag::clean($params->article_tag);

        [$params->tag_character_data_start, $params->tag_character_data_end]
            = RL_Array::toArray($params->tag_characters_data, '.');

        [$params->tag_character_start, $params->tag_character_end]
            = RL_Array::toArray($params->tag_characters, '.');

        $params->offset           = 0;
        $params->one_per_category = false;

        $cache->set($params);

        return RL_Parameters::overrideFromObject($params, $overrides);
    }

    public static function getAlignment(): string
    {
        $params = self::get();


        if ( ! $params->alignment)
        {
            $params->alignment = JFactory::getApplication()->getLanguage()->isRTL() ? 'right' : 'left';
        }

        return 'align_' . $params->alignment;
    }

    public static function getAuthorisedViewLevels()
    {
        $cache = new RL_Cache;

        if ($cache->exists())
        {
            return $cache->get();
        }

        $view_levels = RL_User::get()->getAuthorisedViewLevels();
        $view_levels = array_unique($view_levels);

        if (empty($view_levels))
        {
            $view_levels = [0];
        }

        return $cache->set($view_levels);
    }

    public static function getDataSelectorsRegex(): string
    {
        return TagRegex::getDataSelectorsRegex();
    }

    public static function getDataTagCharacters(): array
    {
        $params = self::get();

        return [$params->tag_character_data_start, $params->tag_character_data_end];
    }

    public static function getDatabase($name)
    {
    }

    public static function getForeachDataSelectorsRegex(): string
    {
        return TagRegex::getForeachDataSelectorsRegex();
    }

    public static function getIfEndTag(): string
    {
        [$tag_start, $tag_end] = self::getTagCharacters();

        return $tag_start . '/if' . $tag_end;
    }

    public static function getPositioning()
    {


        return 'top';
    }

    public static function getRegex($type = 'tag'): string
    {
        return TagRegex::get($type);
    }

    public static function getTagCharacters(): array
    {
        $params = self::get();

        return [$params->tag_character_start, $params->tag_character_end];
    }

    public static function getTagNames(): array
    {
        $params = self::get();

        return [
            $params->article_tag,
        ];
    }

    public static function getTags($only_start_tags = false): array
    {
        $params = self::get();

        [$tag_start, $tag_end] = self::getTagCharacters();

        $tags = [
            [
                $tag_start . $params->article_tag,
            ],
            [
                $tag_start . '/' . $params->article_tag . $tag_end,
            ],
        ];

        return $only_start_tags ? $tags[0] : $tags;
    }
}
