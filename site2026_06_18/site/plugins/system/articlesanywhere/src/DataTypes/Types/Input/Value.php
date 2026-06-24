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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Input;

defined('_JEXEC') or die;

use RegularLabs\Library\Input as RL_Input;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Value
{
    public function getValue(DataType $group): mixed
    {
        return RL_Input::getString($group->getKey(), $group->getSubkey());
    }
}
