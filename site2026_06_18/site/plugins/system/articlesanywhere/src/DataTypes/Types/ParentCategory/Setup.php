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

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category\Setup as CategorySetup;

class Setup extends CategorySetup
{
    public function getDbPrefix(): string
    {
        return 'parent-category';
    }

    public function getPrefix(): string
    {
        return 'parent-category';
    }
}
