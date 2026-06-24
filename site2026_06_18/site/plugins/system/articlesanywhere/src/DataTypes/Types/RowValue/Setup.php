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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\RowValue;

defined('_JEXEC') or die;

class Setup
{
    public function getDataKeyAliases(): array
    {
        return [
            'row' => 'text',
        ];
    }

    public function getDbPrefix(): string
    {
        return 'row';
    }

    public function getDefaultDataKey(): string
    {
        return 'text';
    }

    public function getPossiblePlainKeys(array $database_fields = []): array
    {
        return ['row', 'value', 'text'];
    }

    public function getPrefix(): string
    {
        return '';
    }

    public function getValueKeys(): array
    {
        return ['value', 'text'];
    }
}
