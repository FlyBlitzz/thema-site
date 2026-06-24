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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\ParentCategory;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category\Value as CategoryValue;

class Value extends CategoryValue
{
    public function getValue(
        DataType $group,
        string   $group_key = 'parent-category',
        string   $value_prefix = 'parent-category'
    ): mixed
    {
        return parent::getValue($group, $group_key, $value_prefix);
    }
}
