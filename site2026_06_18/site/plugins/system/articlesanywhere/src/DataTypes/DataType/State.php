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

class State
{
    private string $article_selector = '';
    private string $database_name    = '';
    private mixed  $filter_key;
    private mixed  $filter_subkey;
    private mixed  $key;
    private mixed  $numbers;
    private mixed  $parent_key       = null;
    private int    $row              = 0;
    private array  $runtime          = [];
    private mixed  $subkey;
    private mixed  $subkey_original;
    private array  $values           = [];

    public function __construct(
        mixed  $key,
        mixed  $filter_key,
        mixed  $subkey,
        mixed  $subkey_original,
        mixed  $filter_subkey,
        string $article_selector = '',
        string $database_name = ''
    )
    {
        $this->key              = $key;
        $this->filter_key       = $filter_key;
        $this->subkey           = $subkey;
        $this->subkey_original  = $subkey_original;
        $this->filter_subkey    = $filter_subkey;
        $this->article_selector = $article_selector;
        $this->database_name    = $database_name;
    }

    public function getArticleSelector(): string
    {
        return $this->article_selector;
    }

    public function setArticleSelector(string $article_selector): void
    {
        $this->article_selector = $article_selector;
    }

    public function getDatabaseName(): string
    {
        return $this->database_name;
    }

    public function getFilterKey(): mixed
    {
        return $this->filter_key;
    }

    public function getFilterSubkey(): mixed
    {
        return $this->filter_subkey;
    }

    public function setFilterSubkey(mixed $filter_subkey): void
    {
        $this->filter_subkey = $filter_subkey;
    }

    public function getKey(): mixed
    {
        return $this->key;
    }

    public function getNumbers(): mixed
    {
        return $this->numbers;
    }

    public function setNumbers(mixed $numbers): void
    {
        $this->numbers = $numbers;
    }

    public function getOriginalSubkey(): mixed
    {
        return $this->subkey_original;
    }

    public function getParentKey(): mixed
    {
        return $this->parent_key;
    }

    public function setParentKey(mixed $parent_key): void
    {
        $this->parent_key = $parent_key;
    }

    public function getRow(): int
    {
        return $this->row;
    }

    public function setRow(int $row): void
    {
        $this->row = $row;
    }

    public function getRuntimeValue(string $key, mixed $default = null): mixed
    {
        return $this->runtime[$key] ?? $default;
    }

    public function getSubkey(): mixed
    {
        return $this->subkey;
    }

    public function setSubkey(mixed $subkey): void
    {
        $this->subkey = $subkey;
    }

    public function getValues(): array
    {
        return $this->values;
    }

    public function setValues(array $values): void
    {
        $this->values = $values;
    }

    public function setRuntimeValue(string $key, mixed $value): void
    {
        $this->runtime[$key] = $value;
    }

    public function setSubkeyOriginal(mixed $subkey_original): void
    {
        $this->subkey_original = $subkey_original;
    }
}
