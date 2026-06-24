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

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Attributes;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Config;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Media;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Query;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\State;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType\Value;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\IgnoreRuleEvaluator;

class DataType
{
    public const UNHANDLED = '__aa_data_type_unhandled__';
    private Attributes          $attributes;
    private Config              $config;
    private IgnoreRuleEvaluator $ignore_rule_evaluator;
    private Media               $media;
    private Query               $query;
    private State               $state;
    private ?DataTypeDefinition $type = null;
    private Value               $value;

    /**
     * @param string $key
     * @param object $attributes
     * @param string $article_selector
     */
    public function __construct(
        $key,
        $subkey = '',
        $attributes = null,
        $article_selector = '',
        $database_name = '',
        ?DataTypeDefinition $type = null
    )
    {
        $this->type                  = $type;
        $this->config                = new Config(
            [
                'data_key_aliases'      => [],
                'data_subkey_aliases'   => [],
                'database_column_case'  => 'underscore',
                'db_prefix'             => '',
                'default_data_key'      => '',
                'default_data_subkey'   => '',
                'default_database_key'  => '',
                'default_filter_subkey' => '',
                'ignore_group'          => '',
                'json_keys'             => [],
                'prefix'                => '',
                'value_keys'            => [],
            ],
            [$this, 'resolveSetupValue'],
            [$this, 'getResolvedDatabaseFields'],
        );
        $this->state                 = new State(
            $this->config->prepareKey($key),
            $this->config->prepareKey($key, false),
            $this->config->prepareSubKey($subkey),
            $subkey,
            $this->config->prepareFilterSubKey($subkey),
            $article_selector,
            $database_name
        );
        $this->attributes            = new Attributes($attributes, $this->getAttributeAliases());
        $this->ignore_rule_evaluator = new IgnoreRuleEvaluator;
        $this->media                 = new Media;
        $this->query                 = new Query;
        $this->value                 = new Value;

        if ($this->type)
        {
            $this->type->initialize($this);
        }
    }

    /**
     * @param string $key
     *
     * @return bool
     */
    public function attributeExists($key)
    {
        return $this->attributes->exists($key);
    }

    public function getArticleSelector()
    {
        return $this->state->getArticleSelector();
    }

    /**
     * @param string     $key
     * @param null|mixed $default
     *
     * @return null|mixed
     */
    public function getAttribute($key, $default = null)
    {
        return $this->attributes->get($key, $default);
    }

    public function getAttributesObject(): object
    {
        return $this->attributes->getObject();
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    public function getContentImageOutput($match, $text)
    {
        return $this->getContentImageByMatch($match, $text);
    }

    public function getContentVideoOutput($match, $text)
    {
        return $this->getContentVideoByMatch($match, $text);
    }

    public function getDatabaseKey($key = '', $add_prefix = true, $case = 'underscore')
    {
        return $this->query->getDatabaseKey($this, $key, $add_prefix, $case);
    }

    public function getDatabaseName()
    {
        return $this->state->getDatabaseName();
    }

    public function getDefaultValue()
    {
        return $this->value->getDefaultValue($this);
    }

    public function getFallbackDatabaseKey($key = '', $add_prefix = true, $case = 'underscore')
    {
        return $this->query->getFallbackDatabaseKey($this, $key, $add_prefix, $case);
    }

    public function getField()
    {
        return $this->value->getField($this);
    }

    public function getFieldType()
    {
        return $this->value->getFieldType($this);
    }

    public function getFilterKey()
    {
        return $this->state->getFilterKey();
    }

    public function getFilterSubkey()
    {
        return $this->state->getFilterSubkey();
    }

    /**
     * @return array
     */
    public function getForeachData()
    {
        return $this->value->getForeachData($this);
    }

    /**
     * @return array [table => field]
     */
    public function getGroupBys()
    {
        return $this->query->getGroupBys($this);
    }

    public function getGroupName()
    {
        return $this->type?->getName() ?? '';
    }

    public function getIgnoreStateValue()
    {
        return $this->getIgnoreState();
    }

    public function getIgnoreWhere()
    {
        return $this->query->getIgnoreWhere($this);
    }

    /**
     * @return array [table => condition]
     */
    public function getJoins()
    {
        return $this->query->getJoins($this);
    }

    /**
     * @return array [table => condition]
     */
    public function getJoinsForFilters()
    {
        return $this->query->getJoinsForFilters($this);
    }

    public function getKey()
    {
        return $this->state->getKey();
    }

    public function getNumbers()
    {
        return $this->state->getNumbers();
    }

    public function getOriginalSubkey()
    {
        return $this->state->getOriginalSubkey();
    }

    /**
     * @return mixed
     */
    public function getOutput()
    {
        return $this->value->getOutput($this);
    }

    /**
     * @return mixed
     */
    public function getOutputRaw()
    {
        return $this->value->getOutputRaw($this);
    }

    public function getParams(): object
    {
        return $this->attributes->getParams();
    }

    public function getParentKey()
    {
        return $this->state->getParentKey();
    }

    /**
     * @param array|object|string $values
     *
     * @return string
     */
    public function getPreOrdering($values)
    {
        return $this->query->getPreOrdering($this, $values);
    }

    /**
     * @return array
     */
    public function getQueryKeys()
    {
        return $this->query->getQueryKeys($this);
    }

    public function getRequiredQueryKeys()
    {
        return $this->query->getRequiredQueryKeys($this);
    }

    public function getResolvedDatabaseFields(): array
    {
        return $this->type?->getDatabaseFields($this->getDatabaseName()) ?? [];
    }

    public function getRow()
    {
        return $this->state->getRow();
    }

    public function getRuntimeValue(string $key, $default = null)
    {
        return $this->state->getRuntimeValue($key, $default);
    }

    /**
     * @return array
     */
    public function getSelects()
    {
        return $this->query->getSelects($this);
    }

    /**
     * @param array $keys
     *
     * @return array
     */
    public function getSelectsByKeys($keys)
    {
        return $this->query->getSelectsByKeys($this, $keys);
    }

    /**
     * @return array
     */
    public function getSelectsForFilters()
    {
        return $this->query->getSelectsForFilters($this);
    }

    public function getStoredValue($key, $default = null)
    {
        return $this->value->getStoredValue($this, $key, $default);
    }

    public function getSubkey()
    {
        return $this->state->getSubkey();
    }

    public function getTag()
    {
        return $this->value->getTag($this);
    }

    public function getType(): ?DataTypeDefinition
    {
        return $this->type;
    }

    /**
     * @return mixed
     */
    public function getValue()
    {
        return $this->value->getValue($this);
    }

    /**
     * @return string
     */
    public function getValueFromJsonKey($parent_key, $child_key, $prefix = '')
    {
        return $this->value->getValueFromJsonKey($this, $parent_key, $child_key, $prefix);
    }

    /**
     * @return array
     */
    public function getValues()
    {
        return $this->state->getValues();
    }

    /**
     * @param array|object|string $values
     * @param bool                $exclude
     *
     * @return string
     */
    public function getWhere($values, $glue = 'AND')
    {
        return $this->query->getWhere($this, $values, $glue);
    }

    /**
     * @param string $key
     *
     * @return bool
     */
    public function hasAttribute($key, $false_if_empty = false)
    {
        return $this->attributes->has($key, $false_if_empty);
    }

    /**
     * @return bool
     */
    public function hasValue()
    {
        return $this->value->hasValue($this);
    }

    public function postProcessBoolean(&$output)
    {
        $this->value->postProcessBoolean($this, $output);
    }

    public function postProcessCalculations(&$output)
    {
        $this->value->postProcessCalculations($this, $output);
    }

    public function postProcessDate(&$output)
    {
        $this->value->postProcessDate($this, $output);
    }

    /**
     * @param string $output
     */
    public function postProcessOutput(&$output)
    {
        $this->value->postProcessOutput($this, $output);
    }

    public function postProcessText(&$output)
    {
        $this->value->postProcessText($this, $output);
    }

    public function prepareImageSourceValue(&$file)
    {
        $this->prepareImageSource($file);
    }

    public function removeAttribute($key)
    {
        $this->attributes->remove($key);
    }

    public function resolveSetupValue(string $method, mixed $default): mixed
    {
        return $this->callSetup($method, [], $default);
    }

    public function setArticleSelector($prefix)
    {
        $this->state->setArticleSelector($prefix);
    }

    /**
     * @param string $key
     * @param mixed  $value
     */
    public function setAttribute($key, $value)
    {
        $this->attributes->set($key, $value);
    }

    public function setAttributes(object $attributes)
    {
        $this->attributes->setObject($attributes);
    }

    public function setField($field)
    {
        if ($this->value->setField($this, $field))
        {
            return;
        }
    }

    public function setParentKey($key)
    {
        $this->state->setParentKey($key);
    }

    public function setRow($row)
    {
        $this->state->setRow((int) $row);
    }

    public function setRuntimeValue(string $key, $value): void
    {
        $this->state->setRuntimeValue($key, $value);
    }

    public function setSubkey($subkey)
    {
        $this->state->setSubkeyOriginal($subkey);
        $this->state->setSubkey($this->prepareSubKey($subkey));
        $this->state->setFilterSubkey($this->prepareFilterSubKey($subkey));
    }

    public function setTag($tag)
    {
        if ($this->value->setTag($this, $tag))
        {
            return;
        }
    }

    public function setValues($values, $numbers)
    {
        $this->state->setValues($this->value->prepareValues($this, $values));
        $this->state->setNumbers($numbers);
    }

    protected function get($key, $default = null)
    {
        return $this->value->get($this, $key, $default);
    }

    protected function getAttributeAliases()
    {
        return [
            'characters'    => ['limit'],
            'calc'          => ['calculate', 'calculation'],
            'showlabel'     => ['label', 'show_label'],
            'resize-images' => ['resize'],
        ];
    }

    protected function getContentImageByMatch($match, $text)
    {
        return $this->media->getContentImageByMatch($this, $match, $text);
    }

    protected function getContentVideoByMatch($match, $text)
    {
        return $this->media->getContentVideoByMatch($this, $match, $text);
    }

    protected function getIgnoreState()
    {
        return $this->ignore_rule_evaluator->getIgnoreByType('state', $this->config->getIgnoreGroup(), $this->getParams());
    }

    protected function prepareFilterSubKey($subkey)
    {
        return $this->config->prepareFilterSubKey($subkey);
    }

    protected function prepareImageSource(&$file)
    {
        $this->media->prepareImageSource($this, $file);
    }

    protected function prepareKey($key, $set_default = true)
    {
        return $this->config->prepareKey($key, $set_default);
    }

    protected function prepareSubKey($subkey)
    {
        return $this->config->prepareSubKey($subkey);
    }

    private function callSetup(string $method, array $arguments = [], mixed $default = null): mixed
    {
        return $this->type?->callSetup($method, $arguments, $default) ?? $default;
    }

}
