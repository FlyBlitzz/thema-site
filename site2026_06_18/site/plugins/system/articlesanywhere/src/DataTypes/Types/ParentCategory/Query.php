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

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Category\Query as CategoryQuery;

class Query extends CategoryQuery
{
    public function getJoins(DataType $group): array
    {
        return [
            ...parent::getJoins($group),
            DB::quoteName('#__categories', 'parent-category') =>
                DB::quoteName('parent-category.id') . ' = ' . DB::quoteName('category.parent_id'),
        ];
    }

    public function getQueryKeys(DataType $group): ?array
    {
        $query_keys = parent::getQueryKeys($group);

        if ($query_keys === null)
        {
            return null;
        }

        $mapped_keys = [];

        foreach ($query_keys as $key)
        {
            $mapped_keys[] = str_replace('category.', 'parent-category.', $key);
        }

        return $mapped_keys;
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        $mapped_keys = [];

        foreach (parent::getRequiredQueryKeys($group) as $key)
        {
            $mapped_keys[] = str_replace('category.', 'parent-category.', $key);
        }

        return $mapped_keys;
    }
}
