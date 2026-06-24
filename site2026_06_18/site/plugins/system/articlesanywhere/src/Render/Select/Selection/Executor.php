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

use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\CategoryStateGuard;

class Executor
{
    public function __construct(
        private Database           $database,
        private QueryBuilder       $query_builder,
        private CategoryStateGuard $category_state_guard
    )
    {
    }

    public function getArticleIdsBySelectionRequirements(object $requirements): array
    {
        $main     = $requirements->main_group;
        $separate = $requirements->separate_groups;

        if (in_array('FALSE', $main->wheres, true))
        {
            return [];
        }

        $query = $this->query_builder->buildSelectionQuery($main);
        $this->category_state_guard->addToQuery($query);

        Trace::add('selection.match_ids.query', ['query' => $query]);
        $ids = $this->database->getResults($query, 'column', true);

        if (empty($ids))
        {
            return [];
        }

        foreach ($separate as $group)
        {
            $group_with_main_ordering = (object) [
                'wheres'        => $group->wheres,
                'joins'         => $group->joins,
                'group_bys'     => $group->group_bys,
                'pre_orderings' => $main->pre_orderings,
            ];

            $query = $this->query_builder->buildSelectionQuery($group_with_main_ordering, $ids);

            Trace::add('selection.match_ids.query', ['query' => $query]);
            $ids = $this->database->getResults($query, 'column', true);

            if (empty($ids))
            {
                return [];
            }
        }

        return array_unique($ids);
    }

    public function getPageIds(array $ids): array
    {
        $query = $this->query_builder->buildPageIdsQuery($ids);

        $this->category_state_guard->addToQuery($query);
        Trace::add('selection.page_ids.query', ['query' => $query]);

        return $this->database->getResults($query, 'column', true);
    }

    public function shouldUseSeparateLimitOrderingQuery(int $nr_of_results): bool
    {
        return $this->query_builder->shouldUseSeparateLimitOrderingQuery($nr_of_results);
    }
}
