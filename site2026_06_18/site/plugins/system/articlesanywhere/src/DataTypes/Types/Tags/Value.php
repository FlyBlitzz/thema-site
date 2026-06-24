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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Tags;

defined('_JEXEC') or die;

use Joomla\CMS\Helper\TagsHelper as JTagsHelper;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\Input as RL_Input;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\DataType;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers\Tags as TagsHelper;

class Value
{
    public function getForeachData(DataType $group): array
    {
        $tags = $this->getTagsItems($group);

        foreach ($tags as $tag)
        {
            $tag->text = $tag->title;
        }

        return $tags;
    }

    public function getOutputRaw(DataType $group): array
    {
        return $this->getTitles($group);
    }

    public function getValue(DataType $group): string
    {
        $tags = $this->getTagsItems($group);

        if (empty($tags))
        {
            return '';
        }

        $layout    = $group->getAttribute('layout', true);
        $use_links = $group->getAttribute('links', true);

        if ( ! $use_links || $group->getAttribute('separator'))
        {
            $layout = false;
        }

        if (
            RL_Input::getCmd('option') === 'com_finder'
            && RL_Input::getCmd('format') === 'json'
        )
        {
            $layout    = false;
            $use_links = false;
        }

        if ( ! $layout)
        {
            $separator = $group->getAttribute('separator', ', ');

            return TagsHelper::getOutput($tags, $separator, $group->getAttribute('last-separator'), $use_links);
        }

        return TagsHelper::getOutputViaLayout($tags, $group->getAttribute('layout'));
    }

    private function applyOrdering(array &$tags, DataType $group): void
    {
        $tags = RL_Array::toArray($tags ?? []);

        if (empty($tags))
        {
            return;
        }

        $ordering = $group->getAttributesObject()->ordering ?? 'title';

        [$ordering, $direction] = explode(' ', $ordering . ' ASC');

        if ($ordering == 'random')
        {
            shuffle($tags);

            return;
        }

        if ($ordering == 'ordering')
        {
            $ordering = 'lft';
        }

        if ( ! isset($tags[0]->{$ordering}))
        {
            return;
        }

        $ordered = [];

        foreach ($tags as $tag)
        {
            $order_id = $tag->{$ordering};

            if (is_numeric($order_id))
            {
                $order_id = str_pad($order_id, 10, '0', STR_PAD_LEFT);
            }

            $order_id .= '.' . $tag->id;

            $ordered[$order_id] = $tag;
        }

        $direction === 'DESC'
            ? krsort($ordered)
            : ksort($ordered);

        $tags = $ordered;
    }

    private function getTagsItems(DataType $group): array
    {
        $tags_helper = new JTagsHelper;
        $tags_helper->getItemTags('com_content.article', $group->getStoredValue('article.id'));

        $tags = $tags_helper->itemTags ?? [];

        $this->applyOrdering($tags, $group);

        return $tags;
    }

    private function getTitles(DataType $group): array
    {
        return TagsHelper::getTagTitles($this->getTagsItems($group));
    }
}
