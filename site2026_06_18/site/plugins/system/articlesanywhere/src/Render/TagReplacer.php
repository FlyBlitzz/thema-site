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

use RegularLabs\Library\Html as RL_Html;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\PluginTag;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Protect;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class TagReplacer
{
    public function process(string &$full_string, bool $strip_html = false, string $message = ''): void
    {
        [$start_tags, $end_tags] = Params::getTags();

        [$pre_string, $string, $post_string] = RL_Html::getContentContainingSearches(
            $full_string,
            $start_tags,
            $end_tags
        );

        $tags = $this->getPluginTags($string);

        if (empty($tags))
        {
            return;
        }

        $break     = 0;
        $max_loops = 10;

        while (
            $break++ < $max_loops
            && ! empty($tags)
        )
        {
            $this->replaceTagsInString($string, $tags, $strip_html, $message);

            $tags = $this->getPluginTags($string);
        }

        $full_string = $pre_string . $string . $post_string;
    }

    /**
     * @return PluginTag[]
     */
    private function getPluginTags(string $string): array
    {
        RL_RegEx::matchAll(TagRegex::get(), $string, $matches);

        if (empty($matches))
        {
            return [];
        }

        $tags = [];

        foreach ($matches as $match)
        {
            $tags[] = new PluginTag($match);
        }

        return $tags;
    }

    /**
     * @param PluginTag[] $tags
     */
    private function replaceTagsInString(
        string &$string,
        array  $tags,
        bool   $strip_html = false,
        string $message = ''
    ): void
    {
        foreach ($tags as $tag)
        {
            $output = $message ? Protect::getMessageCommentTag($message) : $tag->render();

            if ($strip_html)
            {
                $output = RL_Html::removeHtmlTags($output, true);
            }

            $string = RL_String::replaceOnce($tag->getOriginalString(), $output, $string);
        }
    }
}
