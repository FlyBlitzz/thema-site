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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Setup
{
    public function getDataSubkeyAliases(): array
    {
        return [
            'values'    => 'value',
            'raw'       => 'value',
            'rawvalue'  => 'value',
            'rawvalues' => 'value',
            'texts'     => 'text',
        ];
    }

    public function getDbPrefix(): string
    {
        return 'field';
    }

    public function getDefaultDataSubkey(): string
    {
        return 'layout';
    }

    public function getDefaultFilterSubkey(): string
    {
        return 'text';
    }

    public function getMainTable(): string
    {
        return 'fields';
    }

    public function getPrefix(): string
    {
        return 'field';
    }

    public function initialize(DataType $group): void
    {
        $group->setAttribute('is_custom_field', true);
    }
}
