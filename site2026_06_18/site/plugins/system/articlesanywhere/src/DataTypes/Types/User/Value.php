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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\User;

defined('_JEXEC') or die;

use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Library\User as RL_User;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Value
{
    public function getValue(DataType $group): mixed
    {
        $key = $group->getKey();

        if ($key === 'password')
        {
            return '***';
        }

        $camelcase_key = RL_String::toCamelCase($key);

        return RL_User::getValue($key, null, RL_User::getValue($camelcase_key));
    }
}
