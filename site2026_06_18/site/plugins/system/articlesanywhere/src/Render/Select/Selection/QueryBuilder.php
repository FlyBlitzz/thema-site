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

    public function buildPageIdsQuery(array $ids): JDatabaseQuery|array
    {
        return $this->query_assembler->buildQuery(
            [DB::quoteName('article.id', 'article.id')],
            [DB::is('article.id', $ids, ['handle_wildcards' => false])],
            $this->query_assembler->getOrderingJoins(),
            [],
            true,
            true
        );
    }

    public function buildSelectionQuery(
        object $group,
        array  $ids = [],
        bool   $apply_limits = false
    ): JDatabaseQuery|array
    {
        $wheres = $group->wheres;

        if ( ! empty($ids))
        {
            $wheres = [
                DB::is('article.id', $ids, ['handle_wildcards' => false]),
                ...$wheres,
            ];
        }

        $query = $this->query_assembler->buildQuery(
            [DB::quoteName('article.id', 'article.id')],
            $wheres,
            $group->joins,
            $group->group_bys,
            false,
            $apply_limits
        );

        if ( ! empty($group->pre_orderings))
        {
            $query->order($group->pre_orderings);
        }

        return $query;
    }

    public function shouldUseSeparateLimitOrderingQuery(int $nr_of_results): bool
    {
        return $this->query_assembler->shouldUseSeparateLimitOrderingQuery($nr_of_results);
    }
}
