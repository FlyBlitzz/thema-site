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
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class QueryKeyResolver
{
    public function resolve(
        DataType $group,
        array    $json_keys,
        array    $database_fields,
        string   $prefix
    ): array
    {
        $key = $group->getKey();

        if ($key[0] === '/')
        {
            return [];
        }

        foreach ($json_keys as $json_column => $column_keys)
        {
            if ( ! in_array($key, $column_keys, true)
                && ! in_array(RL_String::toUnderscoreCase($key), $column_keys, true)
            )
            {
                continue;
            }

            return [$prefix . '.' . $json_column];
        }

        $database_key = $group->getDatabaseKey($key, false);

        if (
            in_array($database_key, $database_fields, true)
            || in_array(RL_String::toCamelCase($database_key), $database_fields, true)
        )
        {
            return [$group->getDatabaseKey($key, true)];
        }

        return [];
    }
}
