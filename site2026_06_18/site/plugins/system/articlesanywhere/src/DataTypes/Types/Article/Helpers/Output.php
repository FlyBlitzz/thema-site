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

use Joomla\CMS\Component\ComponentHelper as JComponentHelper;
use Joomla\CMS\HTML\HTMLHelper as JHtml;
use Joomla\CMS\Language\Text as JText;
use Joomla\CMS\Layout\LayoutHelper as JLayout;
use Joomla\CMS\Router\Route as JRoute;
use Joomla\CMS\Uri\Uri as JUri;
use Joomla\CMS\User\User as JUser;
use Joomla\CMS\Workflow\Workflow as JWorkflow;
use Joomla\Component\Content\Site\Helper\RouteHelper as JContentHelperRoute;
use RegularLabs\Library\HtmlTag as RL_HtmlTag;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Layout;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Main\PluginTag;

class Output
{
    public function buildEditLink(
        array  $article,
        object $attributes,
        bool   $can_edit,
        bool   $is_checked_out,
        string $edit_url
    ): string
    {
        if ( ! $can_edit)
        {
            return '';
        }

        $attribs['aria-describedby'] = 'editarticle-' . (int) $article['id'];
        $attribs['class']            = $attributes->class ?? null;

        $text = $attributes->text ?? null;

        if ($is_checked_out)
        {
            if ( ! $text)
            {
                $checkout_user = new JUser($article['checked_out']);
                $date          = JHtml::_('date', $article['checked_out_time']);

                $tooltip = $attributes->tooltip ?? JText::sprintf('COM_CONTENT_CHECKED_OUT_BY', $checkout_user->name) . ' <br> ' . $date;

                $text = JLayout::render(
                    'joomla.content.icons.edit_lock',
                    [
                        'article' => (object) $article,
                        'tooltip' => $tooltip,
                        'legacy'  => false,
                    ]
                );
            }

            return JHtml::_('link', '#', $text, $attribs);
        }

        if ( ! $text)
        {
            $tooltip = $attributes->tooltip
                ?? (
                $article['state'] === JWorkflow::CONDITION_UNPUBLISHED
                    ? JText::_('COM_CONTENT_EDIT_UNPUBLISHED_ARTICLE')
                    : JText::_('COM_CONTENT_EDIT_PUBLISHED_ARTICLE')
                );

            $text = JLayout::render(
                'joomla.content.icons.edit',
                [
                    'article' => (object) $article,
                    'tooltip' => $tooltip,
                    'legacy'  => false,
                ]
            );
        }

        return JHtml::_('link', $edit_url, $text, $attribs);
    }

    public function buildEditLinkStart(string $edit_url): string
    {
        return '<a href="' . $edit_url . '">';
    }

    public function buildEditUrl(array $article, bool $can_edit, bool $is_checked_out): string
    {
        if ( ! $can_edit || $is_checked_out)
        {
            return '';
        }

        $slug = $article['alias'] ? ($article['id'] . ':' . $article['alias']) : $article['id'];

        $uri = JUri::getInstance();

        $content_url = JContentHelperRoute::getArticleRoute($slug, $article['catid'], $article['language']);
        $url         = $content_url . '&task=article.edit&a_id=' . $article['id'] . '&return=' . base64_encode($uri);

        return JRoute::link('site', $url);
    }

    public function buildLinkStart(string $sef_url, string $title, object $attributes): string
    {
        $attribs = [
            'href'       => $sef_url,
            'itemprop'   => 'url',
            'aria-label' => JText::sprintf('JGLOBAL_READ_MORE_TITLE', htmlspecialchars($title, ENT_QUOTES, 'UTF-8')),
        ];

        $optionals = [
            'target', 'rel', 'id', 'class', 'style',
            'onclick', 'ondblclick',
            'onmousedown', 'onmouseup', 'onmouseover', 'onmousemove', 'onmouseout',
            'onkeypress', 'onkeydown', 'onkeyup',
            'role', 'aria-describedby', 'aria-labelledby', 'aria-hidden',
        ];

        foreach ($optionals as $optional)
        {
            if (isset($attributes->{$optional}) && $attributes->{$optional})
            {
                $attribs[$optional] = $attributes->{$optional};
            }
        }

        return '<a ' . RL_HtmlTag::flattenAttributes($attribs) . '>';
    }

    public function buildReadMore(array $item, object $attributes, string $url): string
    {
        $config = JComponentHelper::getParams('com_content');
        $config->set('access-view', true);

        if (isset($attributes->text))
        {
            $item['alternative_readmore'] = str_replace('%title%', $item['title'], $attributes->text);

            if ( ! isset($attributes->{'add-title'}))
            {
                $attributes->{'add-title'} = false;
            }
        }

        $add_title = $attributes->{'add-title'} ?? Params::get()->add_readmore_title;
        $config->set('show_readmore_title', $add_title);

        $layout = $attributes->layout ?? true;

        if ( ! $layout || isset($attributes->class))
        {
            $text    = $this->buildReadMoreText((object) $item, $config);
            $attribs = [
                'class'      => $attributes->class ?? null,
                'itemprop'   => 'url',
                'aria-label' => JText::sprintf('JGLOBAL_READ_MORE_TITLE', htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8')),
            ];

            return JHtml::_('link', $url, $text, $attribs);
        }

        $layout_id = Layout::getId($attributes->layout ?? true, 'joomla.content.readmore');

        return JLayout::render(
            $layout_id,
            [
                'item'   => (object) $item,
                'params' => $config,
                'link'   => $url,
            ]
        );
    }

    public function buildSefUrl(string $url): string
    {
        if ( ! PluginTag::$use_sef)
        {
            return $url;
        }

        return JRoute::link('site', $url, true);
    }

    public function buildUrl(array $article): string
    {
        $slug = $article['alias'] ? ($article['id'] . ':' . $article['alias']) : $article['id'];

        return JContentHelperRoute::getArticleRoute($slug, $article['catid'], $article['language']);
    }

    public function buildUrlsLink(string $link, string $label = '', int|string|null $target = null): string
    {
        $label = $label ?: $link;
        $text  = htmlspecialchars($label, ENT_COMPAT, 'UTF-8');

        switch ($target)
        {
            case 1:
                return JHtml::_('link', $link, $text, [
                    'target' => '_blank',
                    'rel'    => 'nofollow noopener noreferrer',
                ]);

            case 2:
                return JHtml::_('link', $link, $text, [
                    'target'  => '_blank',
                    'onclick' => 'window.open('
                        . 'this.href,'
                        . "'targetWindow',"
                        . "'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=600'"
                        . ');'
                        . 'return false;',
                ]);

            case 3:
                return JHtml::_('link', $link, $text, [
                        'rel'         => 'noopener noreferrer',
                        'data-toggle' => 'modal',
                        'data-target' => '#linkModal',
                    ])
                    . JHtml::_(
                        'bootstrap.renderModal',
                        'linkModal',
                        [
                            'url'        => $link,
                            'title'      => $label,
                            'height'     => '100%',
                            'width'      => '100%',
                            'modalWidth' => '500',
                            'bodyHeight' => '500',
                            'footer'     => '<button type="button" class="btn btn-secondary" data-dismiss="modal" aria-hidden="true">'
                                . JText::_('JLIB_HTML_BEHAVIOR_CLOSE') . '</button>',
                        ]
                    );

            default:
                return JHtml::_('link', $link, $text, [
                    'rel' => 'nofollow',
                ]);
        }
    }

    private function buildReadMoreText(object $item, object $config): string
    {
        $title = JHtml::_('string.truncate', $item->title, $config->get('readmore_limit'));

        if ($item->alternative_readmore)
        {
            $text = $item->alternative_readmore;

            if ($config->get('show_readmore_title'))
            {
                $text = ' ' . $title;
            }

            return $text;
        }

        if ( ! $config->get('show_readmore_title'))
        {
            return JText::_('JGLOBAL_READ_MORE');
        }

        return JText::sprintf('JGLOBAL_READ_MORE_TITLE', $title);
    }
}
