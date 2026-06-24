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

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTag;

class RowBinder
{
    public function bind(DataType $main_data_type, DataTag $data_tag, $id, $row, ?Numbers $numbers): void
    {
        if ($data_tag->getDataType()->getGroupName() === 'Numbers')
        {
            $data_tag->setValues([], $numbers);

            return;
        }

        if (
            $main_data_type->getGroupName() === 'Field'
            && $data_tag->getDataType()->getGroupName() === 'Field'
        )
        {
            $this->bindField($main_data_type, $data_tag, $id, $row);

            return;
        }

        if ($main_data_type->getGroupName() === 'Tags')
        {
            $this->bindTags($data_tag, $row);

            return;
        }

        $data_tag->setValues([
            'value' => $id,
            'text'  => $row,
        ], null);
    }

    private function bindField(DataType $main_data_type, DataTag $data_tag, $id, $row): void
    {
        $main_field = clone $main_data_type;
        $main_field = $main_field->getField();

        if ($main_field->type === 'subform')
        {
            $this->bindFieldSubform($data_tag, $row, $main_field);

            return;
        }

        if (in_array($main_field->type, ['checkboxes', 'radio'], true))
        {
            $main_field->rawvalue = RL_Array::toArray($main_field->rawvalue);
        }

        $main_field->value    = is_array($main_field->rawvalue) ? [$id] : $row;
        $main_field->rawvalue = is_array($main_field->rawvalue) ? [$id] : $id;

        $data_tag->getDataType()->setField($main_field);
    }

    private function bindFieldSubform(DataTag $data_tag, $row, $main_field): void
    {
        if ( ! empty($data_tag->getMatchData()['is_row']))
        {
            $single_row = (object) [];

            foreach ($row as $subfield)
            {
                $single_row->{$subfield->name} = $subfield->rawvalue;
            }

            if ($main_field->fieldparams->get('repeat'))
            {
                $single_row = (object) ['row0' => $single_row];
            }

            $main_field->value    = json_encode($single_row);
            $main_field->rawvalue = json_encode($single_row);

            $data_tag->getDataType()->setField($main_field);

            return;
        }

        $tag_key = $data_tag->getDataType()->getKey();

        if ( ! isset($row[$tag_key]))
        {
            return;
        }

        $field        = $row[$tag_key];
        $field->value = $field->rawvalue;

        $data_tag->getDataType()->setField($field);
    }

    private function bindTags(DataTag $data_tag, $row): void
    {
        if ($data_tag->getDataType()->getGroupName() === 'RowValue')
        {
            $data_tag->setValues([
                'value' => $row->id ?? '',
                'text'  => $row->text ?? ($row->title ?? ''),
            ], null);

            return;
        }

        $values = RL_Array::addPrefixToKeys($row, 'tag.');

        $data_tag->setValues($values, null);
        $data_tag->getDataType()->setTag($row);
    }
}
