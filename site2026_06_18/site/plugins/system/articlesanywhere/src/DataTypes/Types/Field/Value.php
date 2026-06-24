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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\File as RL_File;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers\FieldData;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers\FieldRenderer;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers\OutputFormatter;

class Value
{
    private FieldData       $field_data_scope;
    private FieldRenderer   $field_renderer;
    private OutputFormatter $output_formatter;

    public function __construct()
    {
        $this->field_data_scope = new FieldData;
        $this->output_formatter = new OutputFormatter;
        $this->field_renderer   = new FieldRenderer(
            $this->field_data_scope,
            $this->output_formatter
        );
    }

    public function getField(DataType $group): mixed
    {
        return $this->getFieldObject($group);
    }

    public function getFieldType(DataType $group): mixed
    {
        return $this->field_data_scope->getFieldType($group->getKey());
    }

    public function getForeachData(DataType $group): mixed
    {
        $field = $this->getFieldObject($group);

        if (empty($field))
        {
            return [];
        }

        if ($field->type === 'subform')
        {
            $field = $this->field_renderer->getPreparedField($group, $this->getArticleObject($group));

            return RL_Array::toArray($field->subform_rows ?? []);
        }

        if ( ! empty($field->rawvalue) && is_string($field->rawvalue) && $field->rawvalue[0] === '{')
        {
            return json_decode($field->rawvalue, true);
        }

        return RL_Array::toArray($this->getOutputValues($group, $field));
    }

    public function getOutputRaw(DataType $group): mixed
    {
        $field = $this->getFieldObject($group);

        if (empty($field))
        {
            return $group->getValues()['rawvalue'] ?? '';
        }

        if ($field->type === 'subform')
        {
            return $this->getOutputValuesFromSubform($field);
        }

        if ($this->isImage($group, $field))
        {
            return $this->getOutputImage($group, $field, 'url');
        }

        return $field->rawvalue;
    }

    public function getValue(DataType $group): mixed
    {
        $field = $this->getFieldObject($group);

        if (empty($field))
        {
            $values = $group->getValues();

            return $values[$group->getSubkey()] ?? $values['value'] ?? '';
        }

        $this->setSubkeyByField($group, $field);

        return match ($group->getSubkey())
        {
            'value'  => $this->getValueAsRawOutput($group, $field),
            'text'   => $this->getOutputText($group, $field),
            'layout' => $this->getOutputLayout($group, $field),
            default  => $this->getOutputOther($group, $field),
        };
    }

    public function setField(DataType $group, mixed $field): bool
    {
        $group->setRuntimeValue('field', $field);
        $group->setRuntimeValue('field_loaded', true);

        return true;
    }

    private function getArticleObject(DataType $group): object
    {
        return $this->field_data_scope->getArticleObject(
            $group->getStoredValue('article.id'),
            $group->getStoredValue('article.catid'),
            $group->getStoredValue('article.language')
        );
    }

    private function getFieldObject(DataType $group): mixed
    {
        if ($group->getRuntimeValue('field_loaded', false))
        {
            return $group->getRuntimeValue('field');
        }

        $field = $this->field_data_scope->getField(
            $group->getRuntimeValue('field'),
            $group->getKey(),
            $group->getParentKey(),
            $this->getArticleObject($group),
            (int) $group->getRow()
        );

        $group->setRuntimeValue('field', $field);
        $group->setRuntimeValue('field_loaded', true);

        return $field;
    }

    private function getOutputImage(DataType $group, object $field, ?string $key = null): mixed
    {
        return $this->output_formatter->formatImage($field, $group->getAttributesObject(), $group->getSubkey(), $key);
    }

    private function getOutputLayout(DataType $group, object $field): mixed
    {
        return $this->field_renderer->getOutputLayout(
            $group,
            $field,
            $this->getArticleObject($group)
        );
    }

    private function getOutputOther(DataType $group, object $field): mixed
    {
        if ($this->isImage($group, $field))
        {
            return $this->getOutputImage($group, $field);
        }

        return $this->output_formatter->formatOther($field, $group->getSubkey());
    }

    private function getOutputText(DataType $group, object $field): mixed
    {
        return $this->getOutputUsingSeparator(
            $group,
            $field,
            $group->getAttribute('separator', ', '),
            $group->getAttribute('last-separator')
        );
    }

    private function getOutputUsingSeparator(
        DataType $group,
        object   $field,
        string   $separator,
        ?string  $last_separator = null
    ): mixed
    {
        return $this->output_formatter->formatUsingSeparator(
            $this->getOutputValues($group, $field),
            $separator,
            $last_separator
        );
    }

    private function getOutputValues(DataType $group, object $field): mixed
    {
        return $this->field_renderer->getOutputValues(
            $group,
            $field,
            $this->getArticleObject($group)
        );
    }

    private function getOutputValuesFromSubform(object $field): array
    {
        return $this->output_formatter->formatValuesFromSubform($field);
    }

    private function getValueAsRawOutput(DataType $group, object $field): mixed
    {
        $raw_value     = $this->getOutputRaw($group);
        $has_separator = $group->getAttribute('separator');

        if (is_array($raw_value) || is_array($field->value) || $has_separator)
        {
            return RL_Array::implode(
                $this->getOutputRaw($group),
                $group->getAttribute('separator', ','),
                $group->getAttribute('last-separator')
            );
        }

        return $raw_value;
    }

    private function isImage(DataType $group, object $field): bool
    {
        if ($field->type !== 'media')
        {
            return false;
        }

        if (
            in_array($group->getSubkey(), [
                'tag',
                'width',
                'height',
                'src',
                'url',
                'alt',
                'thumb',
                'thumb-url',
            ], true)
        )
        {
            return true;
        }

        if (isset($group->getAttributesObject()->width))
        {
            return true;
        }

        if (is_array($field->rawvalue))
        {
            return true;
        }

        if ( ! is_string($field->rawvalue))
        {
            return false;
        }

        if (str_contains($field->rawvalue, 'imagefile'))
        {
            return true;
        }

        return RL_File::isImage($field->rawvalue, 'images/');
    }

    private function setSubkeyByField(DataType $group, object $field): void
    {
        if ($group->getSubkey() !== 'layout')
        {
            return;
        }

        $has_layout = $group->getAttribute('layout', ! $this->isImage($group, $field));

        if ($has_layout)
        {
            $group->setSubkey('layout');

            return;
        }

        if ( ! $this->isImage($group, $field))
        {
            $group->setSubkey('text');

            return;
        }

        $params     = Params::get();
        $attributes = $group->getAttributesObject();

        if (empty($attributes->resize) && $params->resize_images == 1)
        {
            $group->setSubkey('tag');

            return;
        }

        if (
            ! empty($attributes->width)
            || ! empty($attributes->height)
            || ! empty($attributes->class)
            || ! empty($attributes->style)
            || isset($attributes->resize)
        )
        {
            $group->setSubkey('tag');
        }
    }
}
