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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Tags;

defined('_JEXEC') or die;

class Setup
{
    public function getDbPrefix(): string
    {
        return 'tags';
    }

    public function getDefaultDataKey(): string
    {
        return 'layout';
    }

    public function getPrefix(): string
    {
        return 'tags';
    }
}
