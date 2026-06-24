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

use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Library\StringHelper as RL_String;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Image;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers\Content;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers\Output;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Article\Helpers\State;

class Value
{
    private Content $content;
    private Output  $output;
    private State   $state;

    public function __construct()
    {
        $this->content = new Content;
        $this->output  = new Output;
        $this->state   = new State;
    }

    public function getValue(DataType $group): mixed
    {
        switch ($group->getKey())
        {
            case 'article':
                return $this->content->getArticleLayout($group->getStoredValue('id'), $group->getAttributesObject());

            case 'created':
                return $this->content->getCreated(
                    $group->getStoredValue('article.created'),
                    $group->getAttribute('layout', false)
                );

            case 'modified':
                return $this->content->getModified(
                    $group->getStoredValue('article.modified'),
                    $group->getAttribute('layout', false)
                );

            case 'publish-up':
                return $this->content->getPublishUp(
                    $group->getStoredValue('article.publish_up'),
                    $group->getAttribute('layout', false)
                );

            case 'hits':
                return $this->content->getHits(
                    $group->getStoredValue('article.hits'),
                    $group->getAttribute('layout', false)
                );

            case 'has-access':
                return $this->state->hasAccess($group->getStoredValue('access'));

            case 'is-published':
                return $this->state->isPublished(
                    $group->getStoredValue('state'),
                    $group->getStoredValue('publish-up'),
                    $group->getStoredValue('publish-down')
                );

            case 'featured':
            case 'is-featured':
                return $this->state->isFeatured(
                    $group->getStoredValue('featured'),
                    $group->getStoredValue('frontpage.featured-up'),
                    $group->getStoredValue('frontpage.featured-down')
                );

            case 'featured-ordering':
                return $group->getStoredValue('frontpage.ordering', '');

            case 'featured-up':
            case 'featured-down':
                return $group->getStoredValue('frontpage.' . $group->getKey(), '');

            case 'text':
            case 'introtext':
            case 'fulltext':
                return $this->content->getArticleText(
                    $group->getStoredValue('id'),
                    $group->getKey(),
                    $group->getAttributesObject(),
                    $group->getStoredValue('introtext'),
                    $group->getStoredValue('fulltext'),
                    $group->getAttribute('force-content-triggers', Params::get()->force_content_triggers),
                    true
                );

            case 'link':
                return $this->output->buildLinkStart(
                    $this->output->buildSefUrl($this->output->buildUrl($this->getArticleRouteData($group))),
                    $group->getStoredValue('title', ''),
                    $group->getAttributesObject()
                );

            case 'sefurl':
                return $this->output->buildSefUrl($this->output->buildUrl($this->getArticleRouteData($group)));

            case 'edit':
                return $this->output->buildEditLink(
                    [
                        'id'               => $group->getStoredValue('id'),
                        'state'            => $group->getStoredValue('state'),
                        'checked_out'      => $group->getStoredValue('checked-out'),
                        'checked_out_time' => $group->getStoredValue('checked-out-time'),
                        'publish_up'       => $group->getStoredValue('publish-up'),
                        'publish_down'     => $group->getStoredValue('publish-down'),
                    ],
                    $group->getAttributesObject(),
                    $this->canEdit($group),
                    $this->state->isCheckedOut($group->getStoredValue('checked-out')),
                    $this->getEditUrl($group)
                );

            case 'edit-link':
                return $this->output->buildEditLinkStart($this->getEditUrl($group));

            case 'edit-url':
                return $this->getEditUrl($group);

            case 'can-edit':
                return $this->canEdit($group);

            case 'is-checked-out':
                return $this->state->isCheckedOut($group->getStoredValue('checked-out'));

            case 'url':
                return $this->output->buildUrl($this->getArticleRouteData($group));

            case 'readmore':
                return $this->output->buildReadMore(
                    [
                        'title'                => $group->getStoredValue('title', ''),
                        'alternative_readmore' => $group->getStoredValue('attribs.alternative_readmore'),
                    ],
                    $group->getAttributesObject(),
                    $this->output->buildSefUrl($this->output->buildUrl($this->getArticleRouteData($group)))
                );

            case '/link':
            case '/edit-link':
                return '</a>';

            case 'link-a':
            case 'link-b':
            case 'link-c':
                return $this->createUrlsLinkByKey($group);

            case 'meta-robots':
            case 'meta-author':
            case 'meta-rights':
                return $group->getStoredValue('metadata.' . RL_String::substr($group->getKey(), 5));

            default:
                break;
        }

        if (RL_RegEx::match('^image-(?<id>intro|introtext|full|fulltext)$', $group->getKey(), $match))
        {
            return $this->content->getArticleImageByMatch($group, $match);
        }

        if ($group->getKey() == 'image-count')
        {
            return Image::getImageCountFromText($this->getArticleTextValue($group));
        }

        if (RL_RegEx::match('^image-(?<id>random|[0-9]+)$', $group->getKey(), $match))
        {
            return $group->getContentImageOutput($match, $this->getArticleTextValue($group));
        }

        if (RL_RegEx::match('^(?<closing>/?)(?<platform>video|youtube|vimeo)-(?<id>count|random|[0-9]+)$', $group->getKey(), $match))
        {
            return $group->getContentVideoOutput($match, $this->getArticleTextValue($group));
        }

        return DataType::UNHANDLED;
    }

    private function canEdit(DataType $group): bool
    {
        return $this->state->canEdit([
            'id'         => $group->getStoredValue('id'),
            'state'      => $group->getStoredValue('state'),
            'created-by' => $group->getStoredValue('created-by'),
        ]);
    }

    private function createUrlsLinkByKey(DataType $group): string
    {
        $id = $group->getKey() === 'link-c'
            ? 'c'
            : ($group->getKey() === 'link-b' ? 'b' : 'a');

        $link = $group->getValueFromJsonKey('urls', 'url' . $id);

        if ( ! $link)
        {
            return '';
        }

        return $this->output->buildUrlsLink(
            $link,
            $group->getValueFromJsonKey('urls', 'url' . $id . 'text'),
            $group->getValueFromJsonKey('urls', 'url' . $id . 'target')
        );
    }

    private function getArticleRouteData(DataType $group): array
    {
        return [
            'id'       => $group->getStoredValue('id'),
            'alias'    => $group->getStoredValue('alias'),
            'catid'    => $group->getStoredValue('catid'),
            'language' => $group->getStoredValue('language'),
        ];
    }

    private function getArticleTextValue(DataType $group): string
    {
        return $this->content->getArticleText(
            $group->getStoredValue('id'),
            'text',
            $group->getAttributesObject(),
            $group->getStoredValue('introtext'),
            $group->getStoredValue('fulltext'),
            $group->getAttribute('force-content-triggers', Params::get()->force_content_triggers),
            true
        );
    }

    private function getEditUrl(DataType $group): string
    {
        return $this->output->buildEditUrl(
            $this->getArticleRouteData($group),
            $this->canEdit($group),
            $this->state->isCheckedOut($group->getStoredValue('checked-out'))
        );
    }
}
