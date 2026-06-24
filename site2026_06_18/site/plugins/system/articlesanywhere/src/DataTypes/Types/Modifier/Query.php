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

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Query
{
    public function getJoins(DataType $group): array
    {
        return [
            DB::quoteName('#__users', 'modifier')
            => DB::quoteName('modifier.id') . ' = ' . DB::quoteName('article.modified_by'),
        ];
    }

    public function getRequiredQueryKeys(DataType $group): array
    {
        return ['modifier.id'];
    }
}
