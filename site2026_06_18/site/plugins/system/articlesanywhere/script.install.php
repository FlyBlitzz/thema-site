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

defined('_JEXEC') or die;

use Joomla\Filesystem\File as JFile;
use Joomla\Filesystem\Folder as JFolder;

class PlgSystemArticlesAnywhereInstallerScript
{
    public function postflight($install_type, $adapter)
    {
        if ( ! in_array($install_type, ['install', 'update']))
        {
            return true;
        }

        self::deleteJoomla3Files();
        self::deleteLegacyRefactorFiles();

        return true;
    }

    private static function delete($files = [])
    {
        foreach ($files as $file)
        {
            if (is_dir($file))
            {
                JFolder::delete($file);
            }

            if (is_file($file))
            {
                JFile::delete($file);
            }
        }
    }

    private static function deleteJoomla3Files()
    {
        self::delete(
            [
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Collection',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Components',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Output',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/PluginTags',

                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/article_model.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/article_view.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/Pagination.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/ValueHelper.php',

                JPATH_SITE . '/plugins/system/articlesanywhere/src/Area.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Clean.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Config.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/CurrentArticle.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/CurrentItem.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/DataTags.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/DataTagsK2.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helper.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Items.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Factory.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Numbers.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Params.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Plugin.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Protect.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Text.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/config.yaml',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/registeredurlparams.xml',

                JPATH_SITE . '/plugins/system/articlesanywhere/vendor',
            ]
        );
    }

    private static function deleteLegacyRefactorFiles()
    {
        self::delete(
            [
                JPATH_SITE . '/plugins/system/articlesanywhere/src/DataGroups',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/DataTags',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Filters',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/ForeachTags',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/IfStatements',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Numbers',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Orderings',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Pagination',

                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/Area.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/CurrentArticle.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/Data.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/DB.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Helpers/Protect.php',

                JPATH_SITE . '/plugins/system/articlesanywhere/src/Article.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Articles.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/Database.php',
                JPATH_SITE . '/plugins/system/articlesanywhere/src/PluginTag.php',
            ]
        );
    }
}
