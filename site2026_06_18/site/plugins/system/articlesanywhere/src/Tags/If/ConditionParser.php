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

use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class ConditionParser
{
    public function getOperator($operator): string
    {
        return match ($operator)
        {
            '<='        => '<=',
            '&lt;='     => '<=',
            '>='        => '>=',
            '&gt;='     => '>=',
            '<=>'       => '<=>',
            '&lt;=&gt;' => '<=>',
            '==='       => '==',
            '!=='       => '!=',
            '='         => '==',
            'NOT IN'    => '!IN',
            default     => strtoupper($operator),
        };
    }

    public function parse($condition): ?object
    {
        if (empty($condition))
        {
            return null;
        }

        $operators = [
            '!===', '!==', '!=',
            '<=>', '&lt;=&gt;',
            '>=', '&gt;=',
            '<=', '&lt;=',
            '>', '&gt;',
            '<', '&lt;',
            '===', '==', '=',
        ];

        $spaced_operators = [
            '!IN', 'NOT IN',
            'IN',
        ];

        RL_RegEx::match(
            '^(?<value1>.*?)\s*' . RL_RegEx::quote($operators, 'operator') . '\s*(?<value2>.*?)$',
            $condition,
            $match
        );

        if ( ! empty($match))
        {
            return $this->getConditionPartsObject(
                $match['value1'],
                $match['value2'] ?? '',
                $match['operator'] ?? ''
            );
        }

        RL_RegEx::match(
            '^(?<value1>.*?)\s+' . RL_RegEx::quote($spaced_operators, 'operator') . '\s+(?<value2>.*?)$',
            $condition,
            $match
        );

        if ( ! empty($match))
        {
            return $this->getConditionPartsObject(
                $match['value1'],
                $match['value2'] ?? '',
                $match['operator'] ?? ''
            );
        }

        return $this->getConditionPartsObject($condition);
    }

    private function getConditionPartsObject($value1, $value2 = null, $operator = ''): object
    {
        $operator = $this->getOperator($operator);

        if (empty($operator))
        {
            $negative = $value1[0] === '!';
            $value1   = RL_String::ltrim($value1, '!');

            $operator = $negative ? 'FALSE' : 'TRUE';
        }

        $value1 = $this->getConditionValue($value1);
        $value2 = $this->getConditionValue($value2);

        if ($value1 === '[:current:]' && $value2 instanceof DataType)
        {
            $value1 = RL_Object::clone($value2);
            $value1->setArticleSelector('this');
        }

        if ($value2 === '[:current:]' && $value1 instanceof DataType)
        {
            $value2 = RL_Object::clone($value1);
            $value2->setArticleSelector('this');
        }

        return (object) compact('value1', 'value2', 'operator');
    }

    private function getConditionValue($value): mixed
    {
        if ($value === 'row')
        {
            return DataTypeFactory::getDataType('count', [], 'Numbers') ?: ValueParser::getValue($value);
        }

        return ValueParser::getValue($value);
    }
}
