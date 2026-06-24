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

use RegularLabs\Library\ObjectHelper as RL_Object;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;

class Attributes
{
    private object $attributes;
    private object $params;

    public function __construct(mixed $attributes = null, array $aliases = [])
    {
        if (is_array($attributes))
        {
            $attributes = (object) $attributes;
        }

        $this->attributes = $attributes ?: (object) [];
        $this->attributes = RL_Object::changeKeyCase($this->attributes, 'underscore');
        $this->params     = Params::get($this->attributes);
        $this->attributes = RL_Object::replaceKeys($this->attributes, $aliases);
    }

    public function exists(string $key): bool
    {
        return isset($this->attributes->{$key});
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $key = RL_String::toUnderscoreCase($key);

        return $this->attributes->{$key} ?? $default;
    }

    public function getObject(): object
    {
        return $this->attributes;
    }

    public function getParams(): object
    {
        return $this->params;
    }

    public function has(string $key, bool $false_if_empty = false): bool
    {
        $key = RL_String::toUnderscoreCase($key);

        return $false_if_empty
            ? ! empty($this->attributes->{$key})
            : isset($this->attributes->{$key});
    }

    public function remove(string $key): void
    {
        unset($this->attributes->{$key});
    }

    public function set(string $key, mixed $value): void
    {
        $key = RL_String::toUnderscoreCase($key);

        $this->attributes->{$key} = $value;
    }

    public function setObject(object $attributes): void
    {
        $this->attributes = $attributes;
    }
}
