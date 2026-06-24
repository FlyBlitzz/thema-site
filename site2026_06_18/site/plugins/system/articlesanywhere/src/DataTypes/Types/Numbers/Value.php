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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Numbers;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers as MainNumbers;

class Value
{
    public function getValue(DataType $group): mixed
    {
        $numbers = $group->getNumbers();

        if ( ! ($numbers instanceof MainNumbers))
        {
            return '';
        }

        return $numbers->get($group->getKey());
    }
}
