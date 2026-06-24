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

use Joomla\CMS\Language\Text as JText;
use RegularLabs\Library\Document as RL_Document;
use RegularLabs\Library\Protect as RL_Protect;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Area;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Protect;

class Replace
{
    static $message = '';

    /**
     * @param string $string
     * @param string $area
     *
     * @return string
     */
    public static function render(
        &$string,
        $area = 'article',
        $context = '',
        $article = null
    ): string
    {
        return RenderContext::run(function () use (&$string, $area, $context, $article) {
            if ( ! is_string($string) || $string === '')
            {
                return $string;
            }

            if ( ! RL_String::contains($string, Params::getTags(true)))
            {
                return $string;
            }

            $params = Params::get();

            self::$message = '';


            // allow in component?
            if (RL_Protect::isRestrictedComponent($params->disabled_components ?? [], $area))
            {

                self::$message = JText::_('AA_OUTPUT_REMOVED_NOT_ENABLED');
            }

            Protect::_($string);

            switch ($area)
            {
                case 'article':
                    $replace = self::prepareStringForArticles($string, $context);
                    break;

                case 'component':
                    $replace = self::prepareStringForComponent($string);
                    break;

                default:
                case 'body':
                    $replace = self::prepareStringForBody($string);
                    break;
            }

            if ($replace)
            {
                $strip_html = $area === 'head' && $params->strip_html_in_head;
                (new TagReplacer)->process($string, $strip_html, self::$message);
            }

            RL_Protect::unprotect($string);

            return $string;
        });
    }

    private static function prepareStringForArticles(&$string, $context = '')
    {
        $params = Params::get();

        if (str_starts_with($context, 'com_search.'))
        {
            $limit = explode('.', $context, 2);
            $limit = (int) array_pop($limit);

            $string_check = substr($string, 0, $limit);

            if ( ! RL_String::contains($string_check, Params::getTags(true)))
            {
                return false;
            }
        }


        return true;
    }

    private static function prepareStringForBody(&$string)
    {

        return true;
    }

    private static function prepareStringForComponent(&$string)
    {

        if (RL_Document::isFeed())
        {
            $s      = '(<item[^>]*>)';
            $string = RL_RegEx::replace($s, '\1<!-- START: AA_COMPONENT -->', $string);
            $string = str_replace('</item>', '<!-- END: AA_COMPONENT --></item>', $string);
        }

        if ( ! str_contains($string, '<!-- START: AA_COMPONENT -->'))
        {
            Area::tag($string, 'component');
        }

        return false;
    }
}
