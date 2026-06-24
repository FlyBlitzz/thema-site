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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Setup
{
    public function getDataKeyAliases(): array
    {
        return [
            'name'           => 'title',
            'image-category' => 'image',
            'ordering'       => 'lft',
        ];
    }

    public function getDatabaseKey(
        DataType $group,
        string   $key = '',
        bool     $add_prefix = true,
        string   $case = 'underscore'
    ): ?string
    {
        if (($key ?: $group->getKey()) !== 'category')
        {
            return null;
        }

        return $group->getFallbackDatabaseKey('title', $add_prefix, $case);
    }

    public function getDbPrefix(): string
    {
        return 'category';
    }

    public function getDefaultDataKey(): string
    {
        return 'category';
    }

    public function getExtraFields(): array
    {
        return [
            'has-access', 'is-published',
            'url', 'sefurl', 'link', '/link', 'readmore',
            'image', 'image-url',
        ];
    }

    public function getIgnoreGroup(): string
    {
        return 'categories';
    }

    public function getJsonKeys(): array
    {
        return [
            'params'   => [
                'category_layout',
                'image',
                'workflow_id',
            ],
            'metadata' => [
                'author',
                'robots',
            ],
        ];
    }

    public function getMainTable(): string
    {
        return 'categories';
    }

    public function getPrefix(): string
    {
        return 'category';
    }
}
