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

use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers as MainNumbers;

class Setup
{
    public function getDbPrefix(): string
    {
        return 'numbers';
    }

    public function getPossiblePlainKeys(array $database_fields = []): array
    {
        return [
            ...array_keys(MainNumbers::getDefaultNumbers()),
            ...array_keys(MainNumbers::getAliases()),
        ];
    }

    public function getPossibleRegexKeys(string $prefix = ''): array
    {
        return [
            '^every-[0-9]+',
            '^is-[0-9]+-of-[0-9]+',
        ];
    }

    public function getPrefix(): string
    {
        return '';
    }
}
