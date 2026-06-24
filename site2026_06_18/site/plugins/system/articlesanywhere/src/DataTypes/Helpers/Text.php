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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\Helpers;

defined('_JEXEC') or die;

use RegularLabs\Library\Text as RL_Text;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\DataTypes\ValueParser;

class Text extends RL_Text
{
    protected static string $comment_prefix = 'Articles Anywhere';

    public static function process($string, $key, $attributes)
    {

        return parent::process($string, $key, $attributes);
    }

    protected static function limit($string, $attributes)
    {
        $attributes->add_ellipsis = $attributes->add_ellipsis ?? Params::get()->use_ellipsis;

        return parent::limit($string, $attributes);
    }

    protected static function limitHtml($string, $attributes)
    {
        $attributes->add_ellipsis = $attributes->add_ellipsis ?? Params::get()->use_ellipsis;

        return parent::limitHtml($string, $attributes);
    }
}
