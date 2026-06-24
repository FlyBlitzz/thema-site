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

use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;

class Executor
{
    public function __construct(
        private Database     $database,
        private QueryBuilder $query_builder
    )
    {
    }

    public function getValuesByArticleId(
        int  $id,
             $data_types = null,
        bool $use_local_db = false
    ): array
    {
        $values = $this->getValuesByArticleIds(
            [$id],
            $data_types,
            false,
            1,
            $use_local_db
        );

        return $values[0] ?? [];
    }

    public function getValuesByArticleIds(
        array $ids,
              $data_types = null,
        bool  $apply_ordering = true,
              $apply_limits = true,
        bool  $use_local_db = false
    ): array
    {
        if ( ! $use_local_db && count($ids) === 1)
        {
            $cached_row = $this->getCachedRow((int) $ids[0], $data_types);

            if ( ! is_null($cached_row))
            {
                return [$cached_row];
            }
        }

        $query = $this->query_builder->buildHydrationQuery(
            $ids,
            $data_types,
            $apply_ordering,
            $apply_limits
        );

        $database = $use_local_db ? new Database : $this->database;

        Trace::add('hydration.query', [
            'query'          => $query,
            'apply_ordering' => $apply_ordering,
            'apply_limits'   => $apply_limits,
            'use_local_db'   => $use_local_db,
        ]);

        $rows = $database->getResults($query, 'assocList', true);

        if ( ! $use_local_db)
        {
            $this->storeCachedRows($rows);
        }

        return $rows;
    }

    private function getCachedRow(int $article_id, mixed $data_types = null): ?array
    {
        $row = $this->getRowCache($article_id)->get();

        if (is_null($row))
        {
            return null;
        }

        foreach ($this->getRequestedAliases($data_types) as $alias)
        {
            if ( ! array_key_exists($alias, $row))
            {
                return null;
            }
        }

        return $row;
    }

    private function getRequestedAliases(mixed $data_types = null): array
    {
        if (empty($data_types))
        {
            return [];
        }

        $aliases = ['article.id'];

        foreach ($data_types as $data_type)
        {
            foreach ($data_type->getSelects() as $select)
            {
                if (preg_match('/\s+AS\s+(.+)$/i', (string) $select, $match))
                {
                    $aliases[] = trim($match[1], " \t\n\r\0\x0B`'\"");
                    continue;
                }

                $aliases[] = trim((string) $select, " \t\n\r\0\x0B`'\"");
            }
        }

        return array_values(array_unique($aliases));
    }

    private function getRowCache(int $article_id): RL_Cache
    {
        return new RL_Cache([
            __CLASS__,
            $this->database->name ?: 'default',
            $article_id,
        ]);
    }

    private function storeCachedRows(array $rows): void
    {
        if (empty($rows))
        {
            return;
        }

        foreach ($rows as $row)
        {
            $article_id = (int) ($row['article.id'] ?? 0);

            if ( ! $article_id)
            {
                continue;
            }

            $cache  = $this->getRowCache($article_id);
            $cached = $cache->get() ?? [];

            $cache->set([
                ...$cached,
                ...$row,
            ]);
        }
    }
}
