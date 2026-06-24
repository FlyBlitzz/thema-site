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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataTypeFactory;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\CurrentArticle;

class FilterCollection
{
    private        $database_name;
    private array  $filters = [];
    private        $params;
    private string $tag_type;

    /**
     * @param array  $filter_data
     * @param array  $params
     * @param string $tag_type 'article' or 'articles'
     * @param string $database_name
     */
    public function __construct(
        $filter_data,
        $params = [],
        $tag_type = 'articles',
        $database_name = ''
    )
    {
        $this->params        = $params;
        $this->tag_type      = $tag_type;
        $this->database_name = $database_name;

        if (empty($filter_data) && $this->isSingle())
        {
            $filter_data = [
                'id' => CurrentArticle::getId(),
            ];
        }

        $this->setFilters($filter_data);
    }

    /**
     * @return Filter[]
     */
    public function get()
    {
        return $this->filters;
    }

    /**
     * @return array
     */
    public function getValueTypes()
    {
        $data_types = [];

        foreach ($this->filters as $filter)
        {
            $data_types = [...$data_types, ...$filter->getValueTypes()];
        }

        return $data_types;
    }

    protected function isSingle()
    {


        return true;
    }

    private function removeUnsupportedFilterKeys(&$data)
    {
        $data = array_intersect_key(
            (array) $data,
            [
                'article' => '',
                'title'   => '',
                'alias'   => '',
                'id'      => '',
            ]
        );
    }

    private function setFilters($data)
    {
        if (empty($data))
        {
            return;
        }

        $this->removeUnsupportedFilterKeys($data);

        foreach ($data as $key => $data_value)
        {
            $data_type = DataTypeFactory::getDataType($key, $this->params, '', $this->database_name);

            if ( ! $data_type)
            {
                continue;
            }

            $this->filters[] = new Filter($key, $data_value, $data_type, $this->database_name);
        }
    }
}
