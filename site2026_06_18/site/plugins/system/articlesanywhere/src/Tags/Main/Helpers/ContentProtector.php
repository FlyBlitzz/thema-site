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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\Protect as RL_Protect;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class ContentProtector
{
    public function protectCustomHtmlForArticlesField(string &$string): void
    {
        RL_RegEx::matchAll('(?<prefix>\[[a-z-_ ][^\]]*custom[_-]html=")(?<content>.*?)(?<suffix>")', $string, $matches);

        if (empty($matches))
        {
            return;
        }

        foreach ($matches as $match)
        {
            $replacement = $match['prefix'] . RL_Protect::protectString($match['content']) . $match['suffix'];

            $string = str_replace($match[0], $replacement, $string);
        }
    }

    public function protectNestedTags(string &$string): void
    {
        $regex = TagRegex::get();

        RL_RegEx::matchAll($regex, $string, $matches);

        if (empty($matches))
        {
            return;
        }

        foreach ($matches as $match)
        {
            $replacement = str_replace($match['content'], RL_Protect::protectString($match['content']), $match[0]);

            $string = str_replace($match[0], $replacement, $string);
        }
    }
}
