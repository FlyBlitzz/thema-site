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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach;

defined('_JEXEC') or die;

use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTag;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class DataTagFactory
{
    /**
     * @return DataTag[]
     */
    public function create(string $content, DataType $data_type, string $database_name): array
    {
        RL_RegEx::matchAll(TagRegex::get('foreachdatatag'), $content, $matches);

        if (empty($matches))
        {
            return [];
        }

        $key_aliases = [
            'value' => ['rawvalue'],
            'text'  => ['title'],
        ];

        $data_tags = [];

        foreach ($matches as $match)
        {
            if ($match['is_row'])
            {
                $match['data_key'] = 'row';
            }

            $data_key = RL_String::toDashCase($match['data_key']);
            $data_key = RL_Object::replaceKeys($data_key, $key_aliases);

            $match['full_key'] = $data_key;
            $match['data_key'] = $data_key;

            if (
                $data_type->getGroupName() === 'Field'
                && in_array($data_key, ['row', 'text', 'value'], true)
            )
            {
                $match['is_row']      = true;
                $match['full_key']    = $data_type->getKey();
                $match['data_key']    = $data_type->getKey();
                $match['data_subkey'] = in_array($data_key, ['text', 'value']) ? $data_key : '';

                $data_tags[] = new DataTag($match, 'Field', $database_name);
                continue;
            }

            $data_tag = new DataTag($match, '', $database_name);

            if ($data_tag->getDataType() && $data_tag->getDataType()->getGroupName() === 'Numbers')
            {
                $data_tags[] = $data_tag;
                continue;
            }

            if (
                $data_type->getGroupName() === 'Tags'
                && ! in_array($data_key, ['row', 'text', 'value'], true)
            )
            {
                $data_tags[] = new DataTag($match, 'Tag', $database_name);
                continue;
            }

            if (in_array($data_key, ['row', 'text', 'value'], true))
            {
                $data_tags[] = new DataTag($match, 'RowValue', $database_name);
                continue;
            }

            if ( ! $data_tag->getDataType())
            {
                continue;
            }

            $data_tags[] = $data_tag;
        }

        return $data_tags;
    }
}
