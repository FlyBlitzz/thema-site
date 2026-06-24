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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\FieldGroup;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text as JText;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers\Fields as FieldsHelper;

class Value
{
    public function getOutputRaw(DataType $group): mixed
    {
        $fields = $this->getFieldsByGroup($group, $group->getKey(), false);

        if (empty($fields))
        {
            return '';
        }

        $values = [];

        foreach ($fields as $field)
        {
            $values[] = RL_Array::implode($field->rawvalue, ',');
        }

        return RL_Array::implode($values, ',');
    }

    public function getValue(DataType $group): mixed
    {
        if (
            in_array($group->getAttribute('output'), ['value', 'values', 'raw'], true)
            || in_array($group->getSubkey(), ['value', 'values', 'raw'], true)
        )
        {
            return $this->getOutputRaw($group);
        }

        $fields = $this->getFieldsByGroup($group, $group->getKey());

        if (empty($fields))
        {
            return '';
        }

        $field_group    = FieldsHelper::getGroup($group->getKey());
        $key_underscore = RL_String::toUnderscoreCase($group->getSubkey());

        if (
            ! isset($field_group->{$key_underscore})
            || is_object($field_group->{$key_underscore})
            || is_array($field_group->{$key_underscore})
        )
        {
            return $this->getOutputLayout($group, $fields);
        }

        $value = $field_group->{$key_underscore};

        if (in_array($key_underscore, ['title', 'description']))
        {
            return JText::_($value);
        }

        return $value;
    }

    private function getArticleObject(DataType $group): object
    {
        return (object) [
            'id'       => $group->getStoredValue('article.id'),
            'catid'    => $group->getStoredValue('article.catid'),
            'language' => $group->getStoredValue('article.language'),
        ];
    }

    private function getFieldsByGroup(DataType $group, string $id = '', bool $prepare_values = true)
    {
        return FieldsHelper::getFieldsByGroup($id, $this->getArticleObject($group), $prepare_values);
    }

    private function getOutputLayout(DataType $group, array $fields): string
    {
        $layout_id = Layout::getId($group->getAttribute('layout'), 'render', 'fields');

        return Layout::render(
            $layout_id,
            [
                'fields'  => $fields,
                'context' => 'com_content.article',
                'item'    => $this->getArticleObject($group),
            ],
            ['component' => 'com_fields', 'client' => 0]
        );
    }
}
