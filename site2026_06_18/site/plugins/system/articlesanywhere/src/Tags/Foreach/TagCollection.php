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

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach;

defined('_JEXEC') or die;

use RegularLabs\Library\RegEx as RL_RegEx;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Output\Numbers;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\TagRegex;

class TagCollection
{
    private $database_name;
    /**
     * @var IfStatementCollection
     */
    private $if_statements;
    /**
     * @var Tag[]
     */
    private array $tags = [];

    /**
     * @param string $string
     */
    public function __construct($string, $database_name = '')
    {
    }

    /**
     * @return array
     */
    public function getDataTypes()
    {
    }

    /**
     * @return Tag[]
     */
    public function getTags()
    {
    }

    /**
     * @param $html
     */
    public function replace(&$html)
    {
    }

    /**
     * @param array   $values
     * @param Numbers $numbers
     */
    public function setValues($values, Numbers $numbers)
    {
    }

    /**
     * @param string $string
     */
    private function setTags($string)
    {
    }
}
