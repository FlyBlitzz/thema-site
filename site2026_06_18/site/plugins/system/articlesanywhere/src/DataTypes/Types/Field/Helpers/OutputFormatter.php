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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text as JText;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;

class OutputFormatter
{
    public function formatImage(object $field, object $attributes, string $subkey, ?string $key = null)
    {
        $field_data = $field->rawvalue;

        if (is_string($field_data) && ($field_data[0] ?? '') !== '{')
        {
            $field_data = '{"imagefile":"' . $field_data . '"}';
        }

        if (is_string($field_data))
        {
            $field_data = json_decode($field_data);
        }

        $field_data = (object) $field_data;

        $image_data = (object) [
            'src'   => $field_data->imagefile ?? '',
            'alt'   => $field_data->alt_text ?? '',
            'class' => $field->fieldparams->get('image_class'),
        ];

        return Image::getOutputByKey($key ?? $subkey, $image_data, $attributes, 'custom_fields');
    }

    public function formatOther(object $field, string $subkey): string
    {
        $key_underscore = RL_String::toUnderscoreCase($subkey);

        if ( ! isset($field->{$key_underscore}))
        {
            return '';
        }

        $value = $field->{$key_underscore};

        if (is_object($value) || is_array($value))
        {
            return '';
        }

        if ($key_underscore === 'label')
        {
            return JText::_($value);
        }

        return $value;
    }

    public function formatUsingSeparator(mixed $texts, string $separator, ?string $last_separator = null)
    {
        if ( ! is_array($texts))
        {
            return $texts;
        }

        return RL_Array::implode($texts, $separator, $last_separator);
    }

    public function formatValuesFromList(object $field, object $plugin): array
    {
        $field_value = (array) $field->value;
        $options     = $plugin->getOptionsFromField($field);

        $values = [];

        foreach ($options as $value => $name)
        {
            if (in_array((string) $value, $field_value, true))
            {
                $values[$value] = JText::_($name);
            }
        }

        return $values;
    }

    public function formatValuesFromSubform(object $field): array
    {
        $row_values = $field->value;

        if ( ! is_array($row_values))
        {
            $row_values = (array) json_decode($row_values);
        }

        if (empty($row_values))
        {
            return [];
        }

        if ($field->fieldparams->get('repeat'))
        {
            $row_values = array_shift($row_values);
        }

        $values = [];

        foreach ($row_values as $value)
        {
            $values[] = RL_Array::implode($value, ',');
        }

        return $values;
    }
}
