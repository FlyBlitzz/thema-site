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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers;

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper as JLayout;
use Joomla\CMS\Table\Table as JTable;
use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Text;

class Content
{
    public function getArticleImageByMatch(
        DataType $group,
        array    $match
    ): mixed
    {
        $subkey     = $group->getSubkey();
        $layout     = $group->getAttribute('layout');
        $attributes = $group->getAttributesObject();
        $title      = $group->getStoredValue('title');
        $key        = $subkey ?: 'tag';

        if ($key === 'tag' && $layout)
        {
            $key = 'layout';
        }

        $data = $this->getArticleImageDataByType($match['id'], $group);

        $group->prepareImageSourceValue($data->image->src);

        return Image::getOutputByKey($key, $data->image, $attributes, $data->type, $title);
    }

    public function getArticleLayout(mixed $id, object $attributes): string
    {
        return ArticleLayout::render($id, $attributes);
    }

    public function getArticleText(
        mixed   $article_id,
        string  $key,
        object  $attributes,
        ?string $introtext,
        ?string $fulltext,
        bool    $force_content_triggers,
        bool    $increase_hits_on_text
    ): string
    {
        $cache = new RL_Cache([__METHOD__, $article_id, $key, $attributes]);

        if ($cache->exists())
        {
            return $cache->get();
        }

        $text = $this->getRawArticleText($key, $introtext, $fulltext);

        if (in_array($key, ['text', 'fulltext'], true))
        {
            $this->hit($article_id, $increase_hits_on_text);
        }

        if ($force_content_triggers)
        {
            $text = Text::triggerContentPlugins($text, $article_id);
        }

        return $cache->set($text);
    }

    public function getCreated(mixed $value, mixed $layout): mixed
    {
        return $this->getValueViaLayout('created', $value, $layout, 'joomla.content.info_block.create_date');
    }

    public function getHits(mixed $value, mixed $layout): mixed
    {
        return $this->getValueViaLayout('hits', $value, $layout);
    }

    public function getModified(mixed $value, mixed $layout): mixed
    {
        return $this->getValueViaLayout('modified', $value, $layout, 'joomla.content.info_block.modify_date');
    }

    public function getPublishUp(mixed $value, mixed $layout): mixed
    {
        return $this->getValueViaLayout('publish_up', $value, $layout, 'joomla.content.info_block.publish_date');
    }

    public function getRawArticleText(string $key, ?string $introtext, ?string $fulltext): string
    {
        $introtext = $introtext ?? '';
        $fulltext  = $fulltext ?? '';

        return match ($key)
        {
            'introtext' => $introtext,
            'fulltext'  => $fulltext,
            default     => $introtext . $fulltext,
        };
    }

    public function getValueViaLayout(
        string $key,
        mixed  $value,
        mixed  $layout,
        string $default_layout = ''
    ): mixed
    {
        if ( ! $layout)
        {
            return $value;
        }

        $default_layout = $default_layout ?: 'joomla.content.info_block.' . $key;
        $layout_id      = Layout::getId($layout, $default_layout);

        $displayData = [
            'item' => (object) [
                RL_String::toUnderscoreCase($key) => $value,
            ],
        ];

        return JLayout::render($layout_id, $displayData);
    }

    private function getArticleImageDataByType(string $type, DataType $group): object
    {
        switch ($type)
        {
            case 'full':
            case 'fulltext':
                return (object) [
                    'type'  => 'fulltext',
                    'image' => (object) [
                        'type'    => 'full_image',
                        'src'     => $group->getStoredValue('article.images.image_fulltext'),
                        'float'   => $group->getStoredValue('article.images.float_fulltext'),
                        'alt'     => $group->getStoredValue('article.images.image_fulltext_alt'),
                        'caption' => $group->getStoredValue('article.images.image_fulltext_caption'),
                    ],
                ];

            case 'intro':
            case 'introtext':
            default:
                return (object) [
                    'type'  => 'intro',
                    'image' => (object) [
                        'type'    => 'intro_image',
                        'src'     => $group->getStoredValue('article.images.image_intro'),
                        'float'   => $group->getStoredValue('article.images.float_intro'),
                        'alt'     => $group->getStoredValue('article.images.image_intro_alt'),
                        'caption' => $group->getStoredValue('article.images.image_intro_caption'),
                    ],
                ];
        }
    }

    private function hit(mixed $article_id, bool $increase_hits_on_text): void
    {
        if ( ! $increase_hits_on_text || ! Params::get()->increase_hits_on_text)
        {
            return;
        }

        $table = JTable::getInstance('Content', 'JTable');
        $table->hit($article_id);
    }
}
