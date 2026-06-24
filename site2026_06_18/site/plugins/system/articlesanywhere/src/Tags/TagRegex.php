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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags;

defined('_JEXEC') or die;

use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\PluginTag as RL_PluginTag;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;

class TagRegex
{
    public static function get(string $type = 'tag'): string
    {
        $regexes = self::getRegexes();

        return $regexes->{$type} ?? $regexes->tag;
    }

    public static function getDataSelectorsRegex(): string
    {
        $article_selector = '(?:(?<article_selector>(?:[0-9]+|previous|next|first|last|this|row))\:)?';
        $data_type        = '(?:' . RL_RegEx::quote(DataTypeFactory::getDataTypePrefixes(), 'data_type') . '\:)?';
        $data_key         = '(?<data_key>[a-z0-9-_]+?)';
        $data_subkey      = '(?:\:(?<data_subkey>[a-z0-9-_\*]+))?';

        return $article_selector
            . '(?<full_key>' . $data_type . $data_key . ')'
            . $data_subkey;
    }

    public static function getForeachDataSelectorsRegex(): string
    {
    }

    private static function getBreakTagRegex(string $type = 'break'): string
    {
    }

    private static function getDataTagRegex(): string
    {
        return self::getDataTagRegexByDataSelector(self::getDataSelectorsRegex());
    }

    private static function getDataTagRegexByDataSelector(string $data_selector): string
    {
        [$tag_start, $tag_end] = Params::getDataTagCharacters();

        $inside_tag = RL_PluginTag::getRegexInsideTag($tag_start, $tag_end);
        $spaces     = RL_PluginTag::getRegexSpaces();

        $tag_start = RL_RegEx::quote($tag_start);
        $tag_end   = RL_RegEx::quote($tag_end);

        return $tag_start . '(?<is_closing_tag>/)?'
            . $data_selector
            . '(?:' . $spaces . '(?<attributes>' . $inside_tag . '))?'
            . $tag_end;
    }

    private static function getForeachDataTagRegex(): string
    {
    }

    private static function getForeachTagRegex(): string
    {
    }

    private static function getIfStatementRegex(): string
    {
        [$tag_start, $tag_end] = Params::getTagCharacters();

        $inside_tag = RL_PluginTag::getRegexInsideTag($tag_start, $tag_end);
        $spaces     = RL_PluginTag::getRegexSpaces();

        $tag_start = RL_RegEx::quote($tag_start);
        $tag_end   = RL_RegEx::quote($tag_end);

        return $tag_start . 'if' . $spaces . $inside_tag . $tag_end
            . '.*?'
            . $tag_start . '/if' . $tag_end;
    }

    private static function getIfTagRegex(): string
    {
        [$tag_start, $tag_end] = Params::getTagCharacters();

        $inside_tag = RL_PluginTag::getRegexInsideTag($tag_start, $tag_end);
        $spaces     = RL_PluginTag::getRegexSpaces();

        $tag_start = RL_RegEx::quote($tag_start);
        $tag_end   = RL_RegEx::quote($tag_end);

        return $tag_start
            . '(?<type>if|else ?if|else)(?:' . $spaces . '(?<condition>' . $inside_tag . '))?'
            . $tag_end;
    }

    private static function getIgnoreTagRegex(): string
    {
        [$tag_start, $tag_end] = Params::getTagCharacters();

        $tag_start = RL_RegEx::quote($tag_start);
        $tag_end   = RL_RegEx::quote($tag_end);

        return $tag_start . 'ignore' . $tag_end
            . '(?<content>.*?)'
            . $tag_start . '/ignore' . $tag_end;
    }

    private static function getPluginTagRegex(): string
    {
        [$tag_start, $tag_end] = Params::getTagCharacters();

        $pre        = RL_PluginTag::getRegexSurroundingTagsPre();
        $post       = RL_PluginTag::getRegexSurroundingTagsPost();
        $inside_tag = RL_PluginTag::getRegexInsideTag($tag_start, $tag_end);
        $spaces     = RL_PluginTag::getRegexSpaces();

        $tag_start = RL_RegEx::quote($tag_start);
        $tag_end   = RL_RegEx::quote($tag_end);

        $tags   = RL_RegEx::quote(Params::getTagNames(), 'tag');
        $set_id = '(?:-[a-zA-Z0-9-_]+)?';

        return '(?<opening_tags_before_open>' . $pre . ')'
            . $tag_start . $tags . '(?<set_id>' . $set_id . ')(?:' . $spaces . '(?<id>' . $inside_tag . '))?' . $tag_end
            . '(?<closing_tags_after_open>' . $post . ')'
            . '(?<content>.*?)'
            . '('
            . $tag_start . '\2-else\3' . $tag_end
            . '(?<else>.*?)'
            . ')?'
            . '(?<opening_tags_before_close>' . $pre . ')'
            . $tag_start . '/\2\3' . $tag_end
            . '(?<closing_tags_after_close>' . $post . ')';
    }

    private static function getRegexes(): object
    {
        $cache = new RL_Cache;

        if ($cache->exists())
        {
            return $cache->get();
        }

        $regexes = (object) [
            'tag'            => self::getPluginTagRegex(),
            'datatag'        => self::getDataTagRegex(),
            'ifstatement'    => self::getIfStatementRegex(),
            'iftag'          => self::getIfTagRegex(),
            'ignoretag'      => self::getIgnoreTagRegex(),
        ];

        return $cache->set($regexes);
    }
}
