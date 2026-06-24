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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

defined('_JEXEC') or die;

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\OutputPostProcessor;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\ValueAccessor;

class Value
{
    private OutputPostProcessor $output_post_processor;
    private ValueAccessor       $value_accessor;

    public function __construct()
    {
        $this->output_post_processor = new OutputPostProcessor;
        $this->value_accessor        = new ValueAccessor;
    }

    public function get(DataType $group, $key, $default = null)
    {
        return $this->value_accessor->get($group->getValues(), $key, $group->getConfig()->getPrefix(), $default);
    }

    public function getDefaultValue(DataType $group)
    {
        return $this->value_accessor->getDatabaseValue(
            $group->getValues(),
            $group->getDatabaseKey($group->getKey()),
            $group->getKey()
        );
    }

    public function getField(DataType $group)
    {
        $field = $group->getType()?->callValue('getField', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($field !== DataType::UNHANDLED)
        {
            return $field;
        }

        return null;
    }

    public function getFieldType(DataType $group)
    {
        $field_type = $group->getType()?->callValue('getFieldType', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($field_type !== DataType::UNHANDLED)
        {
            return $field_type;
        }

        return null;
    }

    public function getForeachData(DataType $group): array
    {
        $rows = $group->getType()?->callValue('getForeachData', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($rows !== DataType::UNHANDLED)
        {
            return $rows;
        }

        return RL_Array::toArray($this->getOutputRaw($group));
    }

    public function getOutput(DataType $group)
    {
        $value = $this->getValue($group);

        $this->postProcessOutput($group, $value);

        return $value;
    }

    public function getOutputRaw(DataType $group)
    {
        $value = $group->getType()?->callValue('getOutputRaw', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($value !== DataType::UNHANDLED)
        {
            return $value;
        }

        return $this->getValue($group);
    }

    public function getStoredValue(DataType $group, $key, $default = null)
    {
        return $this->get($group, $key, $default);
    }

    public function getTag(DataType $group)
    {
        $tag = $group->getType()?->callValue('getTag', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($tag !== DataType::UNHANDLED)
        {
            return $tag;
        }

        return null;
    }

    public function getValue(DataType $group)
    {
        $value = $group->getType()?->callValue('getValue', [$group], DataType::UNHANDLED) ?? DataType::UNHANDLED;

        if ($value !== DataType::UNHANDLED)
        {
            return $value;
        }

        return $this->getDefaultValue($group);
    }

    public function getValueFromJsonKey(DataType $group, $parent_key, $child_key, $prefix = '')
    {
        return $this->value_accessor->getJsonValue(
            $group->getValues(),
            $parent_key,
            $child_key,
            $prefix ?: $group->getConfig()->getPrefix()
        );
    }

    public function hasValue(DataType $group): bool
    {
        return $this->value_accessor->hasDatabaseValue(
            $group->getValues(),
            $group->getDatabaseKey($group->getKey()),
            $group->getKey()
        );
    }

    public function postProcessBoolean(DataType $group, &$output): void
    {
        $this->output_post_processor->processBoolean($output, $group->getKey(), $group->getAttributesObject());
    }

    public function postProcessCalculations(DataType $group, &$output): void
    {
        $this->output_post_processor->processCalculations($output, $group->getKey(), $group->getAttributesObject());
    }

    public function postProcessDate(DataType $group, &$output): void
    {
        $this->output_post_processor->processDate($output, $group->getKey(), $group->getAttributesObject());
    }

    public function postProcessOutput(DataType $group, &$output): void
    {
        $this->output_post_processor->process($output, $group->getKey(), $group->getAttributesObject());
    }

    public function postProcessText(DataType $group, &$output): void
    {
        $this->output_post_processor->processText($output, $group->getKey(), $group->getAttributesObject());
    }

    public function prepareValues(DataType $group, $values): array
    {
        $values = $this->value_accessor->prepareValues(
            $values,
            $group->getConfig()->getValueKeys(),
            [...$group->getRequiredQueryKeys(), ...$group->getQueryKeys()]
        );

        $this->value_accessor->convertJsonValues(
            $values,
            $group->getConfig()->getJsonKeys(),
            $group->getConfig()->getPrefix()
        );

        return $values;
    }

    public function setField(DataType $group, $field): bool
    {
        return (bool) ($group->getType()?->callValue('setField', [$group, $field], false) ?? false);
    }

    public function setTag(DataType $group, $tag): bool
    {
        return (bool) ($group->getType()?->callValue('setTag', [$group, $tag], false) ?? false);
    }
}
