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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main;

defined('_JEXEC') or die;

use RegularLabs\Library\Html as RL_Html;
use RegularLabs\Library\Protect as RL_Protect;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\Database;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Helpers\ContentProtector;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\Helpers\UrlRewriter;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Protect;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class PluginTag
{
    static bool              $use_sef    = true;
    public array             $items      = [];
    public array             $match_data = [];
    private object           $attributes;
    private ContentProtector $content_protector;
    private                  $database;
    private                  $params;
    private TagParser        $tag_parser;
    private UrlRewriter      $url_rewriter;

    /**
     * @param array $match
     */
    public function __construct(array $match)
    {
        $this->match_data        = $match;
        $this->match_data['tag'] ??= Params::get()->article_tag;
        $this->tag_parser        = new TagParser(
            $this->match_data,
            Params::get(),
            '',
            $this->isSingle()
        );
        $this->attributes = $this->tag_parser->getAttributes();
        $this->content_protector = new ContentProtector;
        $this->url_rewriter      = new UrlRewriter;

        if ($this->isSingle())
        {
            $this->attributes->limit = 1;
        }

        $this->params = Params::get($this->attributes);

        $this->database = new Database($this->attributes->database ?? '');
        $this->tag_parser->setContext($this->params, $this->database->name);
    }

    public function getOriginalString()
    {
        return $this->match_data[0];
    }

    /**
     * @return string
     */
    public function render()
    {
        $html = $this->match_data['content'];

        // protect ignore tags
        RL_Protect::protectByRegex($html, TagRegex::get('ignoretag'), 'content');

        $html = $this->getArticles($html)->render();

        if ( ! empty($this->database->settings->url_domain))
        {
            $this->url_rewriter->setDomainInUrls($html, $this->database->settings->url_domain);
        }

        RL_Protect::unprotect($html);

        $opening_tags = RL_Html::removeEmptyTagPairs(
            $this->match_data['opening_tags_before_open']
            . $this->match_data['closing_tags_after_open']
        );

        $closing_tags = RL_Html::removeEmptyTagPairs(
            $this->match_data['opening_tags_before_close']
            . $this->match_data['closing_tags_after_close']
        );

        if (empty($html) || ! $this->params->fix_html_syntax)
        {
            return $opening_tags . $html . $closing_tags;
        }

        if (empty($opening_tags) || empty($closing_tags))
        {
            return $opening_tags
                . $this->fixBrokenHtmlTags($html)
                . $closing_tags;
        }

        return $this->fixBrokenHtmlTags($opening_tags . $html . $closing_tags);
    }

    protected function isSingle()
    {


        return true;
    }

    private function fixBrokenHtmlTags($string)
    {
        $string = RL_Html::fix($string);

        if ( ! $this->params->place_comments)
        {
            return $string;
        }

        return Protect::wrapInCommentTags($string);
    }

    /**
     * @return Articles
     */
    private function getArticles($html)
    {
        $filter_groups = $this->getFilterGroups();

        return new Articles(
            $html,
            $filter_groups,
            $this->attributes,
            $this->match_data['tag'],
            $this->database->name
        );
    }

    private function getFilterGroups()
    {
        return $this->tag_parser->getFilterGroups();
    }

}
