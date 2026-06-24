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

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class Value
{
    /* @var DataType */
    private $data_type;
    private $database_name;
    /* @var DataType */
    private $key_data_type;
    private $value;

    /**
     * @param string   $value
     * @param DataType $key_data_type
     */
    public function __construct($value, $key_data_type, $database_name = '')
    {
        $this->value         = $value;
        $this->key_data_type = $key_data_type;
        $this->database_name = $database_name;

        $this->setDataType();
    }

    /**
     * @return ValuesObject
     */
    public function get()
    {
        if ($this->data_type)
        {
            return $this->getByDataType();
        }

        $value = ValueParser::getRangeObject($this->value);

        if ($value instanceof ValuesObject)
        {
            return $value;
        }

        $format   = '';
        $is_field = $this->key_data_type->getGroupName() === 'Field';

        if ($is_field)
        {
            $field = $this->key_data_type->getFieldType();

            if ( ! empty($field) && $field->type == 'calendar')
            {
                $format = ($field->fieldparams->showtime ?? 1) ? 'Y-m-d H:i:s' : 'Y-m-d';

                if (preg_match('#date\([\'"][a-z]#i', $this->value))
                {
                    $format = 'Y-m-d';
                }
            }
        }

        $value = ValueParser::getDateObject($this->value, ! $is_field, $format);

        if ($value instanceof ValuesObject)
        {
            return $value;
        }

        $operator = DB::getOperator($value);
        $value    = DB::removeOperator($value);

        if (in_array($operator, ['<=', '<', '<>'], true) && $value !== 'NULL')
        {
            return new ValuesObject(
                [
                    $operator . $value,
                    'NULL',
                ], 'OR'
            );
        }

        return new ValuesObject($operator . $value, 'OR');
    }

    public function getDataType()
    {
        return $this->data_type;
    }

    public function setDataType()
    {
        if ( ! str_contains($this->value, ':'))
        {
            return;
        }

        [$prefix] = RL_Array::toArray($this->value, ':');

        $no_operator = DB::removeOperator($prefix);

        if ( ! in_array($no_operator, ['this', 'input', 'user'], true))
        {
            return;
        }

        $this->data_type = DataTypeFactory::getDataType($this->value, [], '', $this->database_name);
    }

    private function getByDataType()
    {
        $operator = DB::getOperator($this->value);
        $value    = $this->getDataTypeValue($operator);

        if (is_array($value) && empty($value) && in_array($operator, ['!=', '<>'], true))
        {
            return new ValuesObject($operator);
        }

        if ( ! is_string($value) && ! is_numeric($value))
        {
            return new ValuesObject($value);
        }

        if (is_numeric($value) || empty($value))
        {
            return new ValuesObject($operator . $value);
        }

        $value = ValueParser::getDateObject($operator . $value, false, 'Y-m-d');

        if ($value instanceof ValuesObject)
        {
            return $value;
        }

        return new ValuesObject($value);
    }

    private function getDataTypeValue(string $operator): mixed
    {
        $value = $this->data_type->getOutputRaw();

        if ( ! is_array($value) || empty($value))
        {
            return $value;
        }

        if ( ! in_array($operator, ['!=', '<>'], true))
        {
            $value[0] = $operator . $value[0];

            return $value;
        }

        foreach ($value as $index => $item)
        {
            $value[$index] = $operator . $item;
        }

        return $value;
    }
}
