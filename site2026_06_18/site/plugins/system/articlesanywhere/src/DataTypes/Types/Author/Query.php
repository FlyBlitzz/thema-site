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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Author;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Query
{
    public function getJoins(DataType $group): array
    {
        return [
            DB::quoteName('#__users', 'author')
            => DB::quoteName('author.id') . ' = ' . DB::quoteName('article.created_by'),
        ];
    }

    public function getQueryKeys(DataType $group): ?array
    {
        $key = $group->getKey();

        if ($key !== 'author')
        {
            return null;
        }

        return [
            'author.name',
            'article.created-by-alias',
            'article.attribs',
        ];
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return ['author.id'];
    }
}
