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
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Date;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class Filter
{
    /* @var DataType */
    private        $data_type;
    private string $database_name;
    private string $glue = 'OR';
    private        $key;
    /* @var Value[] */
    private array $values = [];

    /**
     * @param string   $key
     * @param string   $values
     * @param DataType $data_type
     */
    public function __construct($key, $values, $data_type, $database_name = '')
    {
        $this->data_type     = $data_type;
        $this->key           = $key;
        $this->database_name = $database_name;

        $this->setValuesAndGlue($values);
    }

    public function getDataType()
    {
        return $this->data_type;
    }

    public function getGlue()
    {
        return $this->glue;
    }

    public function getKey()
    {
        return $this->key;
    }

    /**
     * @return array
     */
    public function getValueTypes()
    {
        $data_types = [];

        foreach ($this->values as $value)
        {
            $data_type = $value->getDataType();

            if ( ! $data_type)
            {
                continue;
            }

            $data_types[] = $data_type;
        }

        return $data_types;
    }

    public function getValues()
    {
        $values = [];

        foreach ($this->values as $value)
        {
            $values[] = $value->get();
        }

        return $values;
    }

    private function setValues($values)
    {
        $key = $this->key;

        if ( ! str_contains($key, ':'))
        {
            $key .= ':id';
        }

        foreach ($values as $value)
        {
            if ($value === 'current')
            {
                $value = 'this:' . $key;
            }

            if ($value === '!current')
            {
                $value = '!this:' . $key;
            }

            $this->values[] = new Value($value, $this->data_type, $this->database_name);
        }
    }

    private function setValuesAndGlue($values)
    {
        if (is_numeric($values))
        {
            $this->setValues([$values]);

            return;
        }

        if (ValueParser::isRange($values))
        {
            $this->setValues([$values]);

            return;
        }

        $clean_value = DB::removeOperator($values);
        $date_value  = ValueParser::placeholderToDate($clean_value);
        $is_date     = ($date_value instanceof ValuesObject) || Date::valueIsDate($date_value);

        if ($values !== '+' && ! $is_date)
        {
            $values = str_replace(
                ['\\,', '\\+'],
                ['[:COMMA:]', '[:PLUS:]'],
                $values
            );

            $values = str_replace(
                [',', '+'],
                [' || ', ' && '],
                $values
            );

            $values = str_replace(
                ['[:COMMA:]', '[:PLUS:]'],
                [',', '+'],
                $values
            );
        }

        // no AND separator (&&) found. So handle everything as OR's
        if ( ! str_contains($values, ' && '))
        {
            $values = RL_Array::toArray($values, ' || ');

            if (empty($values))
            {
                $values = [''];
            }

            $this->setValues($values);

            return;
        }

        // AND separator (&&) found. So handle everything as AND's
        $this->glue = 'AND';

        $values = str_replace(' || ', ' && ', $values);
        $values = RL_Array::toArray($values, ' && ');

        $this->setValues($values);
    }
}
