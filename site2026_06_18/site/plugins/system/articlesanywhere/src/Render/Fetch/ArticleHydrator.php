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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Fetch\Hydration\Executor as HydrationExecutor;

class ArticleHydrator
{
    public function __construct(
        private HydrationExecutor $hydration_executor
    )
    {
    }

    public function hydrate(object $plan, object $selection_result): array
    {
        return Trace::measure('hydration.rows', function () use ($plan, $selection_result) {
            $article_ids = $selection_result->page_ids ?: $plan->article_ids;

            if (empty($article_ids))
            {
                return [];
            }

            $rows = $this->hydration_executor->getValuesByArticleIds(
                $article_ids,
                $plan->data_types,
                $plan->apply_ordering,
                $plan->apply_limits,
                $plan->use_local_db
            );

            if (empty($selection_result->page_ids))
            {
                $selection_result->page_ids = [];

                foreach ($rows as $row)
                {
                    $selection_result->page_ids[] = (int) ($row['article.id'] ?? 0);
                }
            }

            Trace::add('hydration.rows.values', [
                'row_count' => count($rows),
                'page_ids'  => $selection_result->page_ids,
            ]);

            return $rows;
        });
    }
}
