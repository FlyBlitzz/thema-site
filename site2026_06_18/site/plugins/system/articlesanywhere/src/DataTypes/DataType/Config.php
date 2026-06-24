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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

defined('_JEXEC') or die;

use RegularLabs\Library\StringHelper as RL_String;

class Config
{
    public function __construct(
        private array $defaults,
        private       $setup_resolver,
        private       $database_fields_resolver,
    )
    {
    }

    public function getDataKeyAliases(): array
    {
        return $this->setup('getDataKeyAliases', $this->defaults['data_key_aliases']);
    }

    public function getDataSubkeyAliases(): array
    {
        return $this->setup('getDataSubkeyAliases', $this->defaults['data_subkey_aliases']);
    }

    public function getDatabaseColumnCase(): string
    {
        return $this->setup('getDatabaseColumnCase', $this->defaults['database_column_case']);
    }

    public function getDatabaseFields(): array
    {
        return ($this->database_fields_resolver)();
    }

    public function getDbPrefix(): string
    {
        return $this->setup('getDbPrefix', $this->defaults['db_prefix']);
    }

    public function getDefaultDataKey(): string
    {
        return $this->setup('getDefaultDataKey', $this->defaults['default_data_key']);
    }

    public function getDefaultDataSubkey(): string
    {
        return $this->setup('getDefaultDataSubkey', $this->defaults['default_data_subkey']);
    }

    public function getDefaultDatabaseKey(): string
    {
        return $this->setup('getDefaultDatabaseKey', $this->defaults['default_database_key'] ?: $this->defaults['default_data_key']);
    }

    public function getDefaultFilterSubkey(): string
    {
        return $this->setup('getDefaultFilterSubkey', $this->defaults['default_filter_subkey']);
    }

    public function getIgnoreGroup(): string
    {
        return $this->setup('getIgnoreGroup', $this->defaults['ignore_group']);
    }

    public function getJsonKeys(): array
    {
        return $this->setup('getJsonKeys', $this->defaults['json_keys']);
    }

    public function getPrefix(): string
    {
        return $this->setup('getPrefix', $this->defaults['prefix']);
    }

    public function getValueKeys(): array
    {
        return $this->setup('getValueKeys', $this->defaults['value_keys']);
    }

    public function prepareFilterSubKey($subkey): string
    {
        return $this->prepareSubKey($subkey ?: $this->getDefaultFilterSubkey());
    }

    public function prepareKey($key, bool $set_default = true)
    {
        if (isset($this->getDataKeyAliases()[$key]))
        {
            $key = $this->getDataKeyAliases()[$key];
        }

        if ($this->getPrefix())
        {
            $key = RL_String::removePrefix($key, $this->getPrefix() . '-');
        }

        if ($set_default && $this->getDefaultDataKey() && $key === $this->getPrefix())
        {
            $key = $this->getDefaultDataKey();
        }

        if (isset($this->getDataKeyAliases()[$key]))
        {
            $key = $this->getDataKeyAliases()[$key];
        }

        return $key;
    }

    public function prepareSubKey($subkey)
    {
        if (isset($this->getDataSubkeyAliases()[$subkey]))
        {
            $subkey = $this->getDataSubkeyAliases()[$subkey];
        }

        return $subkey ?: $this->getDefaultDataSubkey();
    }

    private function setup(string $method, mixed $default): mixed
    {
        return ($this->setup_resolver)($method, $default);
    }
}
