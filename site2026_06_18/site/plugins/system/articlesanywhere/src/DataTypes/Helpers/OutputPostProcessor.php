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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Boolean as BooleanHelper;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Calculation as CalculationHelper;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Date as DateHelper;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Text as TextHelper;

class OutputPostProcessor
{
    public function process(mixed &$output, string $key, object $attributes): void
    {
        $output = TextHelper::process($output, $key, $attributes);
        $output = DateHelper::process($output, $key, $attributes);
        $output = CalculationHelper::process($output, $key, $attributes);
        $output = BooleanHelper::process($output, $key, $attributes);
    }

    public function processBoolean(mixed &$output, string $key, object $attributes): void
    {
        $output = BooleanHelper::process($output, $key, $attributes);
    }

    public function processCalculations(mixed &$output, string $key, object $attributes): void
    {
        $output = CalculationHelper::process($output, $key, $attributes);
    }

    public function processDate(mixed &$output, string $key, object $attributes): void
    {
        $output = DateHelper::process($output, $key, $attributes);
    }

    public function processText(mixed &$output, string $key, object $attributes): void
    {
        $output = TextHelper::process($output, $key, $attributes);
    }
}
