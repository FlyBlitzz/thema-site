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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseQuery as JDatabaseQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\QueryAssembler;

class QueryBuilder
{
    public function __construct(
        private QueryAssembler $query_assembler
    )
    {
    }

    public function buildHydrationQuery(
        array    $ids,
                 $data_types = null,
        bool     $apply_ordering = true,
        bool|int $apply_limits = true
    ): JDatabaseQuery|array
    {
        $query = $this->query_assembler->buildQuery(
            [
                DB::quoteName('article.id', 'article.id'),
                ...$this->query_assembler->getValueSelects($data_types),
            ],
            [DB::is('article.id', $ids, ['handle_wildcards' => false])],
            $this->query_assembler->getValueJoins($data_types),
            [],
            $apply_ordering,
            $apply_limits !== 1 ? $apply_limits : false
        );

        if (empty($query->order) && count($ids) > 1)
        {
            $query->order('FIELD(article.id,' . implode(',', $ids) . ')');
        }

        if ($apply_limits === 1)
        {
            $query->setLimit(1, 0);
        }

        return $query;
    }
}
