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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data;

defined('_JEXEC') or die;

use RegularLabs\Library\PluginTag as RL_PluginTag;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;

class DataTag
{
    /* @var DataType */
    private $data_type;
    private $match;

    /**
     * @param array  $match
     * @param string $match
     */
    public function __construct($match, $data_type = '', $database_name = '')
    {
        $this->match = $match;

        $data_key = RL_String::toDashCase($match['data_key']);

        if ( ! empty($match['is_closing_tag']))
        {
            $data_key = '/' . $data_key;
        }

        $selectors = (object) [
            'article_selector' => $match['article_selector'] ?? '',
            'full_key'         => RL_String::toDashCase($match['full_key']),
            'data_type'        => $match['data_type'] ?? '',
            'data_key'         => $data_key,
            'data_subkey'      => $match['data_subkey'] ?? '',
        ];

        if ($selectors->data_type !== 'input')
        {
            $selectors->data_subkey = RL_String::toDashCase($selectors->data_subkey);
        }

        $attributes = RL_PluginTag::getAttributesFromString(
            $match['attributes'] ?? '',
            'articles',
            [],
            'underscore'
        );

        $this->data_type = DataTypeFactory::getDataType(
            $selectors,
            $attributes,
            $data_type,
            $database_name
        );
    }

    public function getDataType()
    {
        return $this->data_type;
    }

    public function setDataType($data_type)
    {
        $this->data_type = $data_type;
    }

    public function getMatchData()
    {
        return $this->match;
    }

    public function getOutput()
    {
        if ( ! ($this->data_type instanceof DataType))
        {
            return '';
        }

        $output = $this->data_type->getOutput();

        return $output;
    }

    public function replace(&$html, $replace_once = true)
    {
        if ( ! str_contains($html, $this->match[0]))
        {
            return;
        }

        $output = $this->getOutput();

        if ($replace_once)
        {
            $html = RL_String::replaceOnce($this->match[0], $output, $html);

            return;
        }

        $html = str_replace($this->match[0], $output, $html);
    }

    public function replaceInAttributes($tags)
    {
        if (empty($this->match['attributes']))
        {
            return;
        }

        $orig_attributes = $this->match['attributes'];
        $new_attributes  = $this->match['attributes'];

        foreach ($tags as $tag)
        {
            $tag->replace($new_attributes);
        }

        if ($orig_attributes === $new_attributes)
        {
            return;
        }

        $attributes = RL_PluginTag::getAttributesFromString(
            $new_attributes,
            'articles',
            [],
            'underscore'
        );

        $this->data_type->setAttributes($attributes);

        $this->match['attributes'] = $new_attributes;
        $this->match[0]            = str_replace($orig_attributes, $new_attributes, $this->match[0]);
    }

    public function setParentKey($key)
    {
        $this->data_type->setParentKey($key);
    }

    public function setRow($row)
    {
        $this->data_type->setRow($row);
    }

    public function setValues($values, $numbers)
    {
        $this->data_type->setValues($values, $numbers);
    }
}
