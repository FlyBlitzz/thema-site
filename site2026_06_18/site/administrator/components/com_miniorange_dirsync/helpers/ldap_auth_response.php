

<?php
defined('_JEXEC') or die('Restricted Access');
/**
 * @package     Joomla.Administrator
 * @subpackage  com_miniorange_dirsync
 *
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
class Mo_Ldap_Auth_Response{

	public $status;

	public $statusMessage;

	public $userDn;

	public $attributeList;

	public $profileAttributesList;

	public function __construct(){
		//Empty constructor
	}

}

?>