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

use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;

class DataTypeDefinition
{
    private string  $name;
    private ?object $query;
    private ?object $setup;
    private ?object $value;

    public function __construct(string $name, ?object $setup = null, ?object $query = null, ?object $value = null)
    {
        $this->name  = $name;
        $this->setup = $setup;
        $this->query = $query;
        $this->value = $value;
    }

    public function callQuery(string $method, array $arguments = [], mixed $default = null): mixed
    {
        if ( ! $this->query || ! method_exists($this->query, $method))
        {
            return $default;
        }

        return $this->query->{$method}(...$arguments);
    }

    public function callSetup(string $method, array $arguments = [], mixed $default = null): mixed
    {
        if ( ! $this->setup || ! method_exists($this->setup, $method))
        {
            return $default;
        }

        return $this->setup->{$method}(...$arguments);
    }

    public function callValue(string $method, array $arguments = [], mixed $default = null): mixed
    {
        if ( ! $this->value || ! method_exists($this->value, $method))
        {
            return $default;
        }

        return $this->value->{$method}(...$arguments);
    }

    public function getDatabaseFields(string $database_name = ''): array
    {
        $cache = (new RL_Cache([__METHOD__, $this->name, $database_name]))->useFiles();

        if ($cache->exists())
        {
            return $cache->get();
        }

        $main_table = $this->callSetup('getMainTable', [], '');

        if ( ! $main_table)
        {
            return [];
        }

        $table_fields = array_keys(DB::getDatabase()->getTableColumns('#__' . $main_table));
        $value_fields = array_diff($table_fields, array_keys($this->callSetup('getJsonKeys', [], [])));

        return $cache->set($value_fields);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPossibleKeys(string $database_name = ''): object
    {
        $cache = new RL_Cache([__METHOD__, $this->name, $database_name]);

        if ($cache->exists())
        {
            return $cache->get();
        }

        $database_fields = $this->getDatabaseFields($database_name);
        $prefix          = (string) $this->callSetup('getPrefix', [], '');
        $plain           = [];

        if ($this->query && method_exists($this->query, 'getPossiblePlainKeys'))
        {
            $plain = $this->query->getPossiblePlainKeys($database_name);
        }
        elseif ($this->setup && method_exists($this->setup, 'getPossiblePlainKeys'))
        {
            $plain = $this->setup->getPossiblePlainKeys($database_fields);
        }
        elseif ($this->setup && method_exists($this->setup, 'getFields'))
        {
            $plain = $this->setup->getFields($database_fields);
        }

        $plain = RL_String::toDashCase($plain);
        $plain = [...$plain, ...array_keys($this->callSetup('getDataKeyAliases', [], []))];

        if ($prefix && $this->callSetup('getDefaultDataKey', [], ''))
        {
            $plain[] = $prefix;
        }

        $plain = array_unique($plain);
        $regex = $this->setup && method_exists($this->setup, 'getPossibleRegexKeys')
            ? $this->setup->getPossibleRegexKeys($prefix)
            : ($prefix ? ['^' . $prefix . ':'] : []);

        return $cache->set((object) compact('plain', 'regex'));
    }

    public function initialize(DataType $group): void
    {
        $this->callSetup('initialize', [$group]);
    }
}
