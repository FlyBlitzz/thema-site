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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Types\Field\Helpers;

defined('_JEXEC') or die;

use DateTimeZone;
use Joomla\CMS\Factory as JFactory;
use RegularLabs\Library\ArrayHelper as RL_Array;
use RegularLabs\Library\RegEx;
use RegularLabs\Library\User as RL_User;

class FieldData
{
    public function getArticleObject(mixed $id, mixed $catid, mixed $language): object
    {
        return (object) [
            'id'       => $id,
            'catid'    => $catid,
            'language' => $language,
        ];
    }

    public function getField(
        mixed   $field,
        string  $key,
        ?string $parent_key,
        object  $article_object,
        int     $row
    ): mixed
    {

        return $field;
    }

    public function getFieldType(string $key): mixed
    {

        return null;
    }

    public function getPreparedField(string $key, object $article_object): mixed
    {

        return null;
    }
}
