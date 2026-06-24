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

use Joomla\CMS\Workflow\Workflow as JWorkflow;
use RegularLabs\Library\User as RL_User;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Database\DB;

class State
{
    public function canEdit(array $article): bool
    {
        if ( ! in_array($article['state'], [
            JWorkflow::CONDITION_UNPUBLISHED, JWorkflow::CONDITION_PUBLISHED,
        ]))
        {
            return false;
        }

        if (RL_User::isGuest())
        {
            return false;
        }

        $user_id = RL_User::getId();

        if (empty($user_id))
        {
            return false;
        }

        $asset = 'com_content.article.' . $article['id'];

        if (RL_User::authorise('core.edit', $asset))
        {
            return true;
        }

        if ( ! RL_User::authorise('core.edit.own', $asset))
        {
            return false;
        }

        return $user_id == $article['created-by'];
    }

    public function hasAccess(mixed $access): bool
    {
        return in_array($access, Params::getAuthorisedViewLevels());
    }

    public function isCheckedOut(mixed $checked_out): bool
    {
        return $checked_out && $checked_out != RL_User::getId();
    }

    public function isFeatured(mixed $featured, mixed $publish_up, mixed $publish_down): bool
    {
        if ($featured != 1)
        {
            return false;
        }

        $now_date  = DB::getNowDate();
        $null_date = DB::getNullDate();

        return $publish_up <= $now_date
            && (
                empty($publish_down)
                || $publish_down == $null_date
                || $publish_down >= $now_date
            );
    }

    public function isPublished(mixed $state, mixed $publish_up, mixed $publish_down): bool
    {
        if ($state != 1)
        {
            return false;
        }

        $now_date  = DB::getNowDate();
        $null_date = DB::getNullDate();

        return $publish_up <= $now_date
            && (
                empty($publish_down)
                || $publish_down == $null_date
                || $publish_down >= $now_date
            );
    }
}
