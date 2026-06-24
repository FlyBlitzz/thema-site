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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers;

class Condition
{
    private ConditionEvaluator $evaluator;
    private string             $operator;
    private                    $value1;
    private                    $value2;

    /**
     * @param array $match
     */
    public function __construct($condition)
    {
        $this->evaluator = new ConditionEvaluator;
        $condition       = (new ConditionParser)->parse(trim($condition));

        if (is_null($condition))
        {
            return;
        }

        $this->value1   = $condition->value1;
        $this->value2   = $condition->value2;
        $this->operator = $condition->operator;
    }

    /**
     * @return DataType[]
     */
    public function getDataTypes()
    {
        return [
            ...$this->getDataTypesFromValue($this->value1),
            ...$this->getDataTypesFromValue($this->value2),
        ];
    }

    /**
     * @param $value
     *
     * @return array
     */
    public function getDataTypesFromValue($value)
    {
        $data_types = [];

        if (is_array($value))
        {
            foreach ($value as $sub_value)
            {
                $data_types = [...$data_types, ...$this->getDataTypesFromValue($sub_value)];
            }

            return $data_types;
        }

        if ($value instanceof DataType)
        {
            $data_types[] = $value;
        }

        return $data_types;
    }

    /**
     * @return mixed
     */
    public function pass()
    {
        return $this->evaluator->pass($this->operator, $this->value1, $this->value2);
    }

    /**
     * @param         $values
     * @param Numbers $numbers
     */
    public function setValues($values, Numbers $numbers)
    {
        if (is_object($values))
        {
            $values = (array) $values;
        }

        if ( ! is_array($values))
        {
            $this->value1 = $values;

            return;
        }

        // @TODO: Get values from (grand)parent Articles and Article classes
        // So we need to inject them down the line!
        if ($this->value1 instanceof DataType)
        {
            $key = $this->value1->getKey();

            $value_values = (array) ($values[$key] ?? []);

            $this->value1->setValues($value_values, $numbers);
        }

        if ($this->value2 instanceof DataType)
        {
            $key = $this->value2->getKey();

            $value_values = (array) ($values[$key] ?? []);

            $this->value2->setValues($value_values, $numbers);
        }
    }

}
