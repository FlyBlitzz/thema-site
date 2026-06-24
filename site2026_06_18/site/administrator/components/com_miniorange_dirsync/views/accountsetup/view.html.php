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
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView;
/**
 * Account Setup View
 *
 * @since  0.0.1
 */
class miniorangedirsyncViewAccountSetup extends HtmlView
{
	function display($tpl=null)
	{
		// Get data from the model
		$this->lists=$this->get('List');
		//$this->pagination=$this->get('Pagination');			

		// Check for errors.
		if (count($errors=$this->get('Errors')))
		{
			Factory::getApplication()->enqueueMessage(500, implode('<br />', $errors));

			return false;
		}
		$this->setLayout('accountsetup');
		// Set the toolbar
		$this->addToolBar();

		// Display the template
		parent::display($tpl);
	}

	/**
	 * Add the page title and toolbar.
	 *
	 * @return  void
	 *
	 * @since   1.6
	 */
	protected function addToolBar()
	{
		
		ToolBarHelper::title(Text::_('COM_MINIORANGE_DIRSYNC_PLUGIN_TITLE') , 'mo_ldap_logo mo_ldap_logo');
		
	}


}