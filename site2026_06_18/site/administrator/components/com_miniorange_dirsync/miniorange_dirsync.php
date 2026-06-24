<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_miniorange_dirsync
 *
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
require_once JPATH_COMPONENT . '/helpers/mo_customer_setup.php';
require_once JPATH_COMPONENT . '/helpers/dirsync_ldap_config.php';
require_once JPATH_COMPONENT . '/helpers/ldap_auth_response.php';
require_once JPATH_COMPONENT . '/helpers/mo_ldap_utility.php';
require_once JPATH_COMPONENT . '/helpers/mo_ldap_constants.php';
require_once JPATH_COMPONENT . '/views/accountsetup/tmpl/Ntlm.php';
require_once JPATH_COMPONENT . '/views/accountsetup/tmpl/DirSync.php';
require_once JPATH_COMPONENT . '/views/accountsetup/tmpl/profilesync.php';

// Access check.
if (!Factory::getUser()->authorise('core.manage', 'com_miniorange_dirsync'))
{
	throw new Exception(Text::_('JERROR_ALERTNOAUTHOR'));
}

// Include dependancies
jimport('joomla.application.component.controller');

JLoader::registerPrefix('miniorange_dirsync', JPATH_COMPONENT_ADMINISTRATOR);

// Get an instance of the controller prefixed by Joomla
$controller=BaseController::getInstance('MiniorangeDirsync');
 
// Perform the Request task
$controller->execute(Factory::getApplication()->input->get('task'));
 
// Redirect if set by the controller
$controller->redirect();