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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select;

defined('_JEXEC') or die;

use Exception;
use RegularLabs\Library\Input as RL_Input;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Pagination;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\Plan as SelectionPlan;

class PaginationCalculator
{
    /**
     * @throws Exception
     */
    public function buildSelectionPlan(object $request): SelectionPlan
    {

        return Trace::measure('selection.pagination', function () use ($request) {
            $plan = new SelectionPlan(
                $request->filter_groups,
                clone $request->attributes,
                $request->params,
                $request->tag_type,
                $request->database_name,
                true,
                1,
                0,
                0,
                0
            );

            Trace::add('selection.pagination.values', [
                'is_single'         => true,
                'offset'            => 0,
                'limit'             => 1,
                'pagination_limit'  => 0,
                'pagination_offset' => 0,
                'query_offset'      => 0,
                'query_limit'       => 1,
            ]);

            return $plan;
        });
    }

    public function getPagination(SelectionPlan $plan, int $total): ?Pagination
    {

        return null;
    }
}
