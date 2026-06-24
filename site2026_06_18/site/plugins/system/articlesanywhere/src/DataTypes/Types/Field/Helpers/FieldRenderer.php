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

use Joomla\CMS\Factory as JFactory;
use Joomla\CMS\Language\Text as JText;
use Joomla\CMS\Plugin\PluginHelper as JPluginHelper;
use Joomla\Component\Fields\Administrator\Plugin\FieldsListPlugin as JFieldsListPlugin;
use Joomla\Registry\Registry as JRegistry;
use RegularLabs\Library\Parameters as RL_Parameters;
use RegularLabs\Library\Protect as RL_Protect;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Date;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class FieldRenderer
{
    public function __construct(
        private FieldData       $field_data,
        private OutputFormatter $output_formatter
    )
    {
    }

    public function getOutputLayout(DataType $group, object $field, object $article_object): mixed
    {
        if ($field->type === 'calendar' && $group->getAttribute('format'))
        {
            return Date::toString($field->rawvalue, $group->getAttributesObject(), true);
        }

        if ($field->type === 'media')
        {
            if (is_array($field->rawvalue))
            {
                $field->value = $field->rawvalue = json_encode($field->rawvalue);
            }

            if (is_string($field->value) && ($field->value[0] ?? '') !== '{')
            {
                $field->value = '{"imagefile":"' . $field->value . '"}';
            }

            $this->setMediaFieldAltText($field);
        }

        $field = $this->prepareFieldObject(
            $group,
            $field,
            $group->getAttributesObject(),
            $article_object,
            $this->getParamKeys()
        );

        $layout    = $group->getAttributesObject()->layout ?? true;
        $layout_id = Layout::getId($layout, ! empty($field->layout) ? $field->layout : 'render', 'field');

        $displayData = [
            'field' => $field,
            'item'  => $article_object,
        ];

        $output = Layout::render(
            $layout_id,
            $displayData,
            ['component' => 'com_fields', 'client' => 0]
        );

        return trim($output);
    }

    public function getOutputValues(DataType $group, object $field, object $article_object): mixed
    {
        if ($field->type === 'subform')
        {
            return $this->output_formatter->formatValuesFromSubform($field);
        }

        $plugin = JFactory::getApplication()->bootPlugin($field->type, 'fields');

        if ($plugin instanceof JFieldsListPlugin)
        {
            return $this->output_formatter->formatValuesFromList($field, $plugin);
        }

        $this->prepareField($group, $field, $article_object);

        return $field->value ?? '';
    }

    public function getPreparedField(DataType $group, object $article_object): mixed
    {
        return $this->field_data->getPreparedField($group->getKey(), $article_object);
    }

    private function getFieldValue(object $field, DataType $group, ?object $item = null): mixed
    {
        $app = JFactory::getApplication();

        JPluginHelper::importPlugin('fields');

        $options = $field->fieldparams->get('options');

        if ( ! empty($group->getAttribute('calc')) && ! empty($options))
        {
            foreach ($options as &$option)
            {
                $option->name = ValueParser::calculate($option->name, $group->getAttribute('calc'));
            }

            $field->fieldparams->set('options', $options);
        }

        $app->triggerEvent('onCustomFieldsBeforePrepareField', [
            'com_content.article', $item, &$field,
        ]);

        if ( ! empty($group->getAttribute('calc')) && empty($options))
        {
            $field->value = ValueParser::calculate($field->value, $group->getAttribute('calc'));
        }

        if ($group->attributeExists('separator') && ! $field->fieldparams->exists('separator'))
        {
            $value = $this->output_formatter->formatUsingSeparator(
                $this->getOutputValues($group, $field, $item),
                $group->getAttribute('separator'),
                $group->getAttribute('last-separator')
            );

            $app->triggerEvent('onCustomFieldsAfterPrepareField', [
                'com_content.article', $item, $field, &$value,
            ]);

            return $value;
        }

        $value = $app->triggerEvent('onCustomFieldsPrepareField', [
            'com_content.article', $item, &$field,
        ]);

        if (is_array($value))
        {
            $value = array_filter($value);
            $value = implode(' ', $value);
        }

        $app->triggerEvent('onCustomFieldsAfterPrepareField', [
            'com_content.article', $item, $field, &$value,
        ]);

        return $value;
    }

    private function getParamKeys(): array
    {
        return [
            'hint',
            'class',
            'label_class',
            'show_on',
            'render_class',
            'showlabel',
            'label_render_class',
            'display',
            'prefix',
            'suffix',
            'layout',
            'display_readonly',
        ];
    }

    private function prepareField(DataType $group, object &$field, object $article_object): void
    {
        $field = $this->prepareFieldObject(
            $group,
            $field,
            $group->getAttributesObject(),
            $article_object,
            $this->getParamKeys()
        );
    }

    private function prepareFieldObject(
        DataType $group,
        object   $field,
        object   $attributes,
        object   $article,
        array    $param_keys
    ): object
    {
        $original_showlabel = $field->params->get('showlabel');

        $field->fieldparams = new JRegistry(RL_Parameters::getObjectFromData(
            $field->fieldparams,
            JPATH_PLUGINS . '/fields/' . $field->type . '/params/' . $field->type . '.xml'
        ));

        $field->params->set('showlabel', false);

        if (isset($attributes->label) && ! isset($attributes->showlabel))
        {
            $attributes->showlabel = true;
        }

        foreach ($attributes as $key => $value)
        {
            if ($key === 'layout' && ! $field->fieldparams->exists('layout'))
            {
                continue;
            }

            if ($key === 'showlabel' && $value === 'inherit')
            {
                $field->params->set('showlabel', $original_showlabel);
                continue;
            }

            if ($key === 'custom_html')
            {
                if ( ! $field->fieldparams->exists('custom_html'))
                {
                    continue;
                }

                if ($field->fieldparams->exists('layout'))
                {
                    $field->fieldparams->set('layout', 'custom_html');
                }

                RL_Protect::unprotect($value);
                $value = RL_String::html_entity_decoder($value);

                $field->fieldparams->set('custom_html', $value);
                continue;
            }

            if ($key === 'separator')
            {
                if ( ! $field->fieldparams->exists('separator'))
                {
                    continue;
                }

                if ($field->fieldparams->exists('use_separator'))
                {
                    $field->fieldparams->set('use_separator', true);
                }

                $field->fieldparams->set('separator', $value);
                continue;
            }

            if ($key === 'last_separator')
            {
                if ( ! $field->fieldparams->exists('last_separator'))
                {
                    continue;
                }

                if ($field->fieldparams->exists('use_separator'))
                {
                    $field->fieldparams->set('use_separator', true);
                }

                if ($field->fieldparams->exists('use_last_separator'))
                {
                    $field->fieldparams->set('use_last_separator', true);
                }

                $field->fieldparams->set('last_separator', $value);
                continue;
            }

            if (isset($field->{$key}))
            {
                $field->{$key} = $value;
            }

            if (in_array($key, $param_keys, true))
            {
                $field->params->set($key, $value);
                continue;
            }

            $field->fieldparams->set($key, $value);
        }

        $field->value = $this->getFieldValue($field, $group, $article);

        return $field;
    }

    private function setMediaFieldAltText(object $field): void
    {
        $raw_value = is_string($field->value) ? $field->value : '';

        $value = $raw_value === '' ? null : json_decode($raw_value);
        $value = empty($value) ? (object) [] : $value;

        if ( ! empty($value->alt_text))
        {
            return;
        }

        $image_data = $raw_value === '' ? (object) [] : json_decode($raw_value);
        $image_data = empty($image_data) ? (object) [] : $image_data;
        Image::setAltAndTitle('custom_fields', $image_data, JText::_($field->label));

        if (empty($image_data->alt))
        {
            return;
        }

        $value->alt_text = $image_data->alt;

        $field->value = json_encode($value);
    }
}
