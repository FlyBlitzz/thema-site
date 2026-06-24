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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection;

defined('_JEXEC') or die;

class Plan
{
    public function __construct(
        public array  $filter_groups,
        public object $attributes,
        public object $params,
        public string $tag_type,
        public string $database_name,
        public bool   $is_single = false,
        public int    $limit = 1,
        public int    $offset = 0,
        public int    $pagination_limit = 0,
        public int    $pagination_offset = 0,
        public array  $selection_requirements = []
    )
    {
    }

    public function getQueryLimit(): int
    {


        return 1;
    }

    public function getQueryOffset(): int
    {


        return 0;
    }
}
