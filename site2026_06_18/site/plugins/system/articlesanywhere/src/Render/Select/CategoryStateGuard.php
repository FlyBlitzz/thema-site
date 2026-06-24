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

use Joomla\Database\DatabaseQuery as JDatabaseQuery;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;

class CategoryStateGuard
{
    private static ?array $unpublished_categories = null;

    public function __construct(
        private Database $database
    )
    {
    }

    public function addToQuery(JDatabaseQuery $query): void
    {
        $unpublished_categories = $this->getUnpublishedCategoryIds();

        if (empty($unpublished_categories))
        {
            return;
        }

        $query->where(DB::notIn('article.catid', $unpublished_categories));
    }

    private function getUnpublishedCategoryIds(): array
    {
        if ( ! is_null(self::$unpublished_categories))
        {
            return self::$unpublished_categories;
        }

        $query = DB::getQuery()
            ->from(DB::quoteName('#__categories', 'category'))
            ->select('category.id')
            ->join(
                'LEFT',
                DB::quoteName('#__categories', 'parent'),
                DB::quoteName('category.parent_id') . ' = ' . DB::quoteName('parent.id')
            )
            ->where(DB::is('category.extension', 'com_content'))
            ->where(DB::combine([
                DB::in('category.published', [0, -1, -2]),
                DB::in('parent.published', [0, -1, -2]),
            ], 'OR'))
            ->group('category.id');

        self::$unpublished_categories = $this->database->getResults($query, 'column', true);

        return self::$unpublished_categories;
    }
}
