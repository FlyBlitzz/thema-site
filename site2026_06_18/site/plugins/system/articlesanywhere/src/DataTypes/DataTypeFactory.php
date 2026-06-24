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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes;

defined('_JEXEC') or die;

use Joomla\Filesystem\Folder as JFolder;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class DataTypeFactory
{
    private static array  $data_type_definitions = [];
    private static array  $plain_keys_to_types   = [];
    private static array  $regex_keys_to_types   = [];
    private static ?array $type_names            = null;
    private static ?array $type_prefixes         = null;

    public static function getDataType(
        $selectors,
        $attributes = [],
        string $data_type = '',
        string $database_name = ''
    ): DataType|false
    {
        if (is_string($selectors))
        {
            $selectors = self::getSelectors($selectors);
        }

        if (empty($selectors) || ! isset($selectors->full_key))
        {
            return false;
        }

        $class = $data_type ?: self::getClassName($selectors->full_key, $database_name);

        if ( ! $class)
        {
            return false;
        }

        $data_subkey = $selectors->data_subkey ?? '';

        if ($class != 'Input')
        {
            $data_subkey = RL_String::toDashCase($data_subkey);
        }

        $type = self::getDataTypeDefinition($class);

        if ( ! $type)
        {
            return false;
        }

        return new DataType(
            RL_String::toDashCase($selectors->data_key),
            $data_subkey,
            $attributes,
            $selectors->article_selector ?? '',
            $database_name,
            $type
        );
    }

    public static function getDataTypeNames(): array
    {
        if ( ! is_null(self::$type_names))
        {
            return self::$type_names;
        }

        $path = dirname(__DIR__) . '/DataTypes/Types';
        $dirs = JFolder::folders($path);

        $type_names = [];

        foreach ($dirs as $dir)
        {
            if ( ! is_file($path . '/' . $dir . '/Setup.php'))
            {
                continue;
            }

            $type_names[] = $dir;
        }


        return self::$type_names = [
            'Article',
            'Category',
            'ParentCategory',
            'Author',
            'Modifier',
            'User',
        ];
    }

    public static function getDataTypePrefixes(): array
    {
        if ( ! is_null(self::$type_prefixes))
        {
            return self::$type_prefixes;
        }

        $prefixes = [];

        foreach (self::getDataTypeNames() as $class_name)
        {
            $type = self::getDataTypeDefinition($class_name);

            if ( ! $type)
            {
                continue;
            }

            $prefix = $type->callSetup('getPrefix', [], '');

            $prefixes[] = $prefix;
            $prefixes[] = RL_String::toUnderscoreCase($prefix);
        }

        return self::$type_prefixes = array_values(array_filter(array_unique($prefixes)));
    }

    private static function addPossiblePlainKeysToCache(array $keys, string $class_name): void
    {
        if (empty($keys))
        {
            return;
        }

        self::$plain_keys_to_types = [
            ...array_fill_keys($keys, $class_name),
            ...self::$plain_keys_to_types,
        ];
    }

    private static function addPossibleRegexKeysToCache(array $keys, string $class_name): void
    {
        if (empty($keys))
        {
            return;
        }

        self::$regex_keys_to_types = [
            ...array_fill_keys($keys, $class_name),
            ...self::$regex_keys_to_types,
        ];
    }

    private static function findClassName(string $key): string|false
    {
        if (isset(self::$plain_keys_to_types[$key]))
        {
            return self::$plain_keys_to_types[$key];
        }

        foreach (self::$regex_keys_to_types as $regex => $class_name)
        {
            if (RL_RegEx::match($regex, $key))
            {
                self::addPossiblePlainKeysToCache([$key], $class_name);

                return $class_name;
            }
        }

        return false;
    }

    private static function getClassName(string $key, string $database_name = ''): string|false
    {
        $key   = RL_String::toDashCase($key);
        $class = self::findClassName($key);

        if ($class)
        {
            return $class;
        }

        foreach (self::getDataTypeNames() as $class_name)
        {
            $type = self::getDataTypeDefinition($class_name);

            if ( ! $type)
            {
                continue;
            }

            $possible_keys = $type->getPossibleKeys($database_name);

            self::addPossiblePlainKeysToCache($possible_keys->plain, $class_name);
            self::addPossibleRegexKeysToCache($possible_keys->regex, $class_name);

            $class = self::findClassName($key);

            if ($class)
            {
                return $class;
            }
        }

        return false;
    }

    private static function getDataTypeDefinition(string $type): ?DataTypeDefinition
    {
        if ( ! self::isAllowedType($type))
        {
            return null;
        }

        if (array_key_exists($type, self::$data_type_definitions))
        {
            return self::$data_type_definitions[$type];
        }

        $namespace = 'RegularLabs\\Plugin\\System\\ArticlesAnywhere\\DataTypes\\Types\\' . $type . '\\';
        $setup     = self::getTypeComponent($namespace . 'Setup');
        $query     = self::getTypeComponent($namespace . 'Query');
        $value     = self::getTypeComponent($namespace . 'Value');

        if ( ! $setup && ! $query && ! $value)
        {
            return self::$data_type_definitions[$type] = null;
        }

        return self::$data_type_definitions[$type] = new DataTypeDefinition($type, $setup, $query, $value);
    }

    private static function isAllowedType(string $type): bool
    {

        if ( ! in_array($type, self::getDataTypeNames(), true))
        {
            return false;
        }

        return true;
    }

    private static function getSelectors(string $string): object
    {
        RL_RegEx::match('^[\!<>]?=*' . TagRegex::getDataSelectorsRegex() . '$', $string, $selectors);

        return (object) $selectors ?: [];
    }

    private static function getTypeComponent(string $class): ?object
    {
        if ( ! class_exists($class))
        {
            return null;
        }

        return new $class;
    }
}
