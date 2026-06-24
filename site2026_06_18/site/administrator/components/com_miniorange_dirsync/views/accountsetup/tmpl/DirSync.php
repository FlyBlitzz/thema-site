<?php

defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
class DirSync
{

	
public static function dirsyncui(){
	$customer_details = MoLdapUtility::moLdapFetchData('#__miniorange_ldap_customer',array('id'=>'1'),'loadAssoc')	;

	?>
	
	<form name="f" id="mo_ldap_enable_attribute_mapping_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=dirsync.importADusers'); ?>">
	<p  class='alert alert-secondary mo_boot_mx-4 mo_boot_my-4'><b><?php echo Text::_('COM_MINIORANGE_PURCHASE_FEATURE');?></b></p>
	  	
		<p class="mo_boot_mx-4 mo_boot_py-4"><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_DETAILS'); ?></p>
	  	<p style = "padding-left:18.3em;"><input id="mo_sp_grp_save" type="submit" class="mo_boot_btn mo_ldap_blue_buttons" value="<?php echo Text::_('COM_MINIORANGE_IMPORT_USERS'); ?>" disabled/></p>
	</form>

	<?php
}

}