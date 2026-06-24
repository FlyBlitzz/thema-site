<?php
/**
 * @copyright	Copyright (c) 2020 TemplatePlazza. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */


defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

/* adding additional javascript and css loads to the  backend */

class JFormFieldMiniFrontpage extends FormField {
protected $type = 'minifrontpage';
protected function getInput() {
    $doc = Factory::getApplication()->getDocument();
    $doc->addStyleSheet(Uri::root() .'/modules/mod_minifrontpage/admin/assets/css/admin.min.css');
    return null;
    }
}
?>