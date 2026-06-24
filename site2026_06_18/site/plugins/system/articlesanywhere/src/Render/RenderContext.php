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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render;

defined('_JEXEC') or die;

class RenderContext
{
    private static array $stack                  = [];
    private array        $current_article_values = [];
    private array        $render_results         = [];
    private array        $selection_results      = [];

    public static function current(): ?self
    {
        return self::$stack[count(self::$stack) - 1] ?? null;
    }

    public static function run(callable $callback): mixed
    {
        $is_root = empty(self::$stack);

        if ($is_root)
        {
            self::$stack[] = new self;
        }

        try
        {
            return $callback(self::current());
        }
        finally
        {
            if ($is_root)
            {
                array_pop(self::$stack);
            }
        }
    }

    public function getCurrentArticleValues(string $key): ?array
    {
        return $this->current_article_values[$key] ?? null;
    }

    public function setCurrentArticleValues(string $key, array $values): array
    {
        return $this->current_article_values[$key] = $values;
    }

    public function getRenderResult(string $key): ?array
    {
        return $this->render_results[$key] ?? null;
    }

    public function getSelectionResult(string $key): ?object
    {
        if ( ! isset($this->selection_results[$key]))
        {
            return null;
        }

        $result = $this->selection_results[$key];

        return (object) [
            'matched_ids'                  => $result->matched_ids,
            'total'                        => $result->total,
            'page_ids'                     => $result->page_ids,
            'used_separate_ordering_query' => $result->used_separate_ordering_query,
        ];
    }

    public function setRenderResult(string $key, array $result): array
    {
        return $this->render_results[$key] = [
            'article_values' => $result['article_values'],
            'total'          => $result['total'],
        ];
    }

    public function setSelectionResult(string $key, object $result): object
    {
        $this->selection_results[$key] = (object) [
            'matched_ids'                  => $result->matched_ids,
            'total'                        => $result->total,
            'page_ids'                     => $result->page_ids,
            'used_separate_ordering_query' => $result->used_separate_ordering_query,
        ];

        return $result;
    }
}
