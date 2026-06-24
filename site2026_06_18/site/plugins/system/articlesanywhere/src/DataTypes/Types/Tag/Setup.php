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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Tag;

defined('_JEXEC') or die;

class Setup
{
    public function getDataKeyAliases(): array
    {
        return [
            'text'  => 'title',
            'value' => 'alias',
            'row'   => 'layout',
        ];
    }

    public function getDbPrefix(): string
    {
        return 'tag';
    }

    public function getDefaultDataKey(): string
    {
        return 'layout';
    }

    public function getExtraFields(): array
    {
        return [
            'has-access', 'is-published',
            'url', 'sefurl', 'link', '/link',
        ];
    }

    public function getIgnoreGroup(): string
    {
        return 'tags';
    }

    public function getJsonKeys(): array
    {
        return [
            'images'   => $this->getImageFields(),
            'urls'     => $this->getUrlFields(),
            'params'   => $this->getParamFields(),
            'metadata' => $this->getMetadataFields(),
        ];
    }

    public function getPrefix(): string
    {
        return 'tag';
    }

    public function getValueKeys(): array
    {
        return ['*'];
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
        ];
    }

    private function getParamFields(): array
    {
        return [
            'tag_layout',
            'tag_link_class',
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
