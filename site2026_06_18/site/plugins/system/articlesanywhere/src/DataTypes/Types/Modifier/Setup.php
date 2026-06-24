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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Modifier;

defined('_JEXEC') or die;

class Setup
{
    public function getDatabaseColumnCase(): string
    {
        return 'camel';
    }

    public function getDbPrefix(): string
    {
        return 'modifier';
    }

    public function getDefaultDataKey(): string
    {
        return 'name';
    }

    public function getJsonKeys(): array
    {
        return [
            'params' => [
                'admin_style',
                'admin_language',
                'language',
                'editor',
                'timezone',
                'a11y_mono',
                'a11y_contrast',
                'a11y_highlight',
                'a11y_font',
            ],
        ];
    }

    public function getMainTable(): string
    {
        return 'users';
    }

    public function getPrefix(): string
    {
        return 'modifier';
    }
}
