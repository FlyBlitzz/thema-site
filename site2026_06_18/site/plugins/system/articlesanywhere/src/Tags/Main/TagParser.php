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

use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Library\Parameters as RL_Parameters;
use RegularLabs\Library\PluginTag as RL_PluginTag;
use RegularLabs\Library\Protect as RL_Protect;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;

class TagParser
{
    private ?object $attributes       = null;
    private ?string $tag_string       = null;
    private ?array  $tag_string_parts = null;

    public function __construct(
        private array  $match_data,
        private object $params,
        private string $database_name,
        private bool   $single
    )
    {
    }

    public function getAttributes(): object
    {
        if ( ! is_null($this->attributes))
        {
            return clone $this->attributes;
        }

        $this->attributes = $this->getSetAttributes($this->getTagString());

        return clone $this->attributes;
    }

    public function getFilterGroups(): array
    {
        $parts         = $this->getTagStringParts();
        $filter_groups = [];

        foreach ($parts as $string)
        {
            $attributes      = $this->getSetAttributes($string);
            $filter_groups[] = $this->getFilterGroup($attributes);
        }

        return $filter_groups;
    }

    public function setContext(object $params, string $database_name): void
    {
        $this->params        = $params;
        $this->database_name = $database_name;
    }

    private function escapeCommas(object $object, string $key): void
    {
        if (empty($object->{$key}))
        {
            return;
        }

        if (str_contains($object->{$key}, '\\,'))
        {
            return;
        }

        $object->{$key} = str_replace(',', '\\,', $object->{$key});
    }

    private function getAttributeType($key)
    {
        $params = Params::get();

        if (isset($params->{RL_String::toUnderscoreCase($key)}))
        {
            return 'param';
        }

        return 'filter';
    }

    private function getFilterGroup(object $attributes): FilterCollection
    {
        $filters = [];

        foreach ($attributes as $key => $value)
        {
            if ($this->getAttributeType($key) != 'filter')
            {
                continue;
            }

            if (RL_RegEx::match('^[0-9]+\#', $value))
            {
                $value = (int) $value;
            }

            $filters[$key] = $value;
            unset($attributes->{$key});
        }

        $params = RL_Parameters::overrideFromObject($this->params, $attributes);

        return new FilterCollection($filters, $params, $this->match_data['tag'], $this->database_name);
    }

    private function getSetAttributes($string = ''): object
    {
        if (empty($string))
        {
            return (object) [];
        }

        $known_boolean_keys = [
            'ignore_language', 'ignore_access', 'ignore_state', 'fix_html_syntax',
        ];

        $key_aliases = [
            /* Articles */
            'article'                  => ['articles', 'items', 'item'],
            'id'                       => ['ids'],
            'alias'                    => ['aliases'],
            'title'                    => ['titles'],
            /* Settings */
            'ignore_state'             => ['ignore_published'],
            'fix_html_syntax'          => ['fix_html', 'html_fix', 'htmlfix', 'fixhtml'],
        ];

        $attributes = RL_PluginTag::getAttributesFromString(
            $string,
            'article',
            $known_boolean_keys,
            'underscore',
            [',', '+']
        );

        $attributes = RL_Object::replaceKeys($attributes, $key_aliases);


        if ($this->single)
        {
            $this->escapeCommas($attributes, 'article');
            $this->escapeCommas($attributes, 'title');
            $this->escapeCommas($attributes, 'alias');
        }

        return $attributes;
    }

    private function getTagString()
    {
        if ( ! is_null($this->tag_string))
        {
            return $this->tag_string;
        }

        $string = RL_String::html_entity_decoder($this->match_data['id']);

        $string = RL_RegEx::replace(
            '(date\(\s*\'.*?\'),(\s*\'.*?\'\s*\))',
            '\1\\,\2',
            $string
        );

        return $this->tag_string = $string;
    }

    private function getTagStringParts()
    {
        if ( ! is_null($this->tag_string_parts))
        {
            return $this->tag_string_parts;
        }

        $string = $this->getTagString();



        return $this->tag_string_parts = [$string];
    }
}
