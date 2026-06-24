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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If;

defined('_JEXEC') or die;

use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class TagCollection
{
    /**
     * @var Tag[]
     */
    private array $tags = [];

    /**
     * @param string $string
     */
    public function __construct($string, $include_rows = false)
    {
        $this->setTags($string, $include_rows);
    }

    /**
     * @return Tag[]
     */
    public function getTags()
    {
        return $this->tags;
    }

    /**
     * @param string $string
     */
    private function setTags($string, $include_rows = false)
    {
        $regex = TagRegex::get('iftag');

        RL_RegEx::matchAll($regex, $string, $matches);

        if (empty($matches))
        {
            return;
        }

        foreach ($matches as $i => $match)
        {
            $has_row = RL_RegEx::match('(^|[^a-z0-9_-])row(?::|\b)', $match['condition'] ?? '');

            if (
                ($include_rows && ! $has_row)
                || ( ! $include_rows && $has_row)
            )
            {
                continue;
            }

            $end_tag = $matches[$i + 1][0] ?? (Params::getTagCharacters()[0] . '/if' . Params::getTagCharacters()[1]);

            $startpos = RL_String::strpos($string, $match[0]) + RL_String::strlen($match[0]);
            $endpos   = RL_String::strpos($string, $end_tag, $startpos) - $startpos;

            $match['content'] = RL_String::substr($string, $startpos, $endpos);

            $this->tags[] = new Tag($match);
        }
    }
}
