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

use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class ConditionEvaluator
{
    public function pass(string $operator, mixed $value1, mixed $value2): mixed
    {
        $value1 = ValueParser::getValueFromValue($value1);
        $value2 = ValueParser::getValueFromValue($value2);

        if ( ! in_array($operator, ['IN', '!IN'], true))
        {
            $value1 = RL_Array::implode($value1);
            $value2 = RL_Array::implode($value2);
        }

        if (in_array($operator, ['IN', '!IN'], true))
        {
            $value2 = RL_Array::toArray($value2);
        }

        return match ($operator)
        {
            '!='    => $this->isRegexValue($value2)
                ? ! RL_RegEx::match($this->prepareRegexValue($value2), $value1)
                : $value1 != $value2,
            '<'     => $value1 < $value2,
            '>'     => $value1 > $value2,
            '<='    => $value1 <= $value2,
            '>='    => $value1 >= $value2,
            '<=>'   => $value1 <=> $value2,
            'TRUE'  => $value1,
            'FALSE' => ! $value1,
            'IN'    => RL_Array::find($value1, $value2, false),
            '!IN'   => ! RL_Array::find($value1, $value2, false),
            default => $this->isRegexValue($value2)
                ? RL_RegEx::match($this->prepareRegexValue($value2), $value1)
                : $value1 == $value2,
        };
    }

    private function isRegexValue($string)
    {
        return str_contains($string, '*');
    }

    private function prepareRegexValue($string)
    {
        return '^' . str_replace('\*', '.*?', RL_RegEx::quote($string)) . '$';
    }
}
