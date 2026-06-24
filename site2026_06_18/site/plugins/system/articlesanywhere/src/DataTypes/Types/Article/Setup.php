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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;

class Setup
{
    public function getDataKeyAliases(): array
    {
        return [
            'author-alias' => 'created-by-alias',
        ];
    }

    public function getDatabaseKey(
        DataType $group,
        string   $key = '',
        bool     $add_prefix = true,
        string   $case = 'underscore'
    ): ?string
    {
        $key = $key ?: $group->getKey();

        return match ($key)
        {
            'featured-up'       => $group->getFallbackDatabaseKey('frontpage.featured-up', false, $case),
            'featured-down'     => $group->getFallbackDatabaseKey('frontpage.featured-down', false, $case),
            'featured-ordering' => $group->getFallbackDatabaseKey('frontpage.ordering', false, $case),
            default             => null,
        };
    }

    public function getDbPrefix(): string
    {
        return 'article';
    }

    public function getDefaultDataKey(): string
    {
        return 'article';
    }

    public function getExtraFields(): array
    {
        return [
            'text',
            'has-access', 'is-published',
            'is-featured', 'featured-up', 'featured-down', 'featured-ordering',
            'url', 'sefurl', 'link', '/link', 'readmore',
            'edit', 'edit-url', 'edit-link', '/edit-link', 'can-edit', 'is-checked-out',
            'link-a', 'link-b', 'link-c',
            'meta-robots', 'meta-author', 'meta-rights',
        ];
    }

    public function getFields(array $database_fields): array
    {
        return [
            ...$database_fields,
            ...$this->getExtraFields(),
            ...$this->getAttribFields(),
            ...$this->getImageFields(),
            ...$this->getUrlFields(),
        ];
    }

    public function getIgnoreGroup(): string
    {
        return 'articles';
    }

    public function getJsonKeys(): array
    {
        return [
            'images'   => $this->getImageFields(),
            'urls'     => $this->getUrlFields(),
            'attribs'  => $this->getAttribFields(),
            'metadata' => $this->getMetadataFields(),
        ];
    }

    public function getMainTable(): string
    {
        return 'content';
    }

    public function getPossiblePlainKeys(array $database_fields = []): array
    {
        return $this->getFields($database_fields);
    }

    public function getPossibleRegexKeys(string $prefix = ''): array
    {
        return [
            '^' . $prefix . ':',
            '^image-(?:intro|introtext|fulltext|count|random|[0-9]+)$',
            '^/?(?:video|youtube|vimeo)-(?:count|random|[0-9]+)$',
        ];
    }

    public function getPrefix(): string
    {
        return 'article';
    }

    private function getAttribFields(): array
    {
        return [
            'article_layout',
            'show_title',
            'link_titles',
            'show_tags',
            'show_intro',
            'info_statement_position',
            'info_statement_show_title',
            'show_category',
            'link_category',
            'show_parent_category',
            'link_parent_category',
            'show_author',
            'link_author',
            'show_create_date',
            'show_modify_date',
            'show_publish_date',
            'show_item_navigation',
            'show_vote',
            'show_hits',
            'show_noauth',
            'urls_position',
            'alternative_readmore',
            'article_page_title',
            'show_publishing_options',
            'show_article_options',
            'show_urls_images_backend',
            'show_urls_images_frontend',
        ];
    }

    private function getImageFields(): array
    {
        return [
            'image_intro',
            'float_intro',
            'image_intro_alt',
            'image_intro_caption',
            'image_fulltext',
            'float_fulltext',
            'image_fulltext_alt',
            'image_fulltext_caption',
        ];
    }

    private function getMetadataFields(): array
    {
        return [
            'robots',
            'author',
            'rights',
        ];
    }

    private function getUrlFields(): array
    {
        return [
            'urla',
            'urlatext',
            'targeta',
            'urlb',
            'urlbtext',
            'targetb',
            'urlc',
            'urlctext',
            'targetc',
        ];
    }
}
