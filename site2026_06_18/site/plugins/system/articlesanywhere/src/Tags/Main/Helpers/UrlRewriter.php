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

use Joomla\CMS\Uri\Uri as JUri;
use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;

class UrlRewriter
{
    public function setDomainInUrls(string &$string, string $domain): void
    {
        $domain = RL_String::rtrim($domain, '/');

        RL_RegEx::matchAll($this->getUrlRegex(), $string, $matches);

        foreach ($matches as $match)
        {
            $url = RL_String::ltrim($match['url'], '/');

            if (str_contains($url, '://'))
            {
                continue;
            }

            $string = str_replace(
                $match[0],
                $match['prefix'] . $domain . '/' . ltrim($match['folder'] ?? '', '/') . $url . $match['postfix'],
                $string
            );
        }
    }

    /**
     * Searches are replaced by:
     * '\1http(s)://' . [cdn] . '/\3\4'
     * \2 is used to reference the possible starting quote
     */
    private function getUrlRegex(): string
    {
        $roots   = [];
        $roots[] = str_replace([
            'http\\://', 'https\\://',
        ], '(?:https?\:)?//', RL_RegEx::quote(JUri::root()));
        $roots[] = '(?<folder>[a-z0-9-_\.]*\/)';

        if (JUri::root(1))
        {
            $roots[] = RL_RegEx::quote(JUri::root(1) . '/');
        }

        return '(?<prefix>(?:href|src)=(?<quote>["\']))'
            . '(?:' . implode('|', $roots) . '?)'
            . '(?<url>[a-z0-9-_]+.*?)'
            . '(?<postfix>\2)';
    }
}
