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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;

class SelectBuilder
{
    public function build(array $keys, string $prefix, string $database_column_case): array
    {
        $selects = [];

        foreach ($keys as $select => $alias)
        {
            if (is_numeric($select))
            {
                [$table, $column] = explode('.', $alias, 2);
                $case   = $table === $prefix ? $database_column_case : 'underscore';
                $select = $table . '.' . RL_String::toCase($column, $case);
            }

            $selects[] = DB::quoteName($select, $alias);
        }

        return array_unique($selects);
    }
}
