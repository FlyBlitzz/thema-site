<?php

defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
class Ntlm
{

	public static function ntlmfun(){
		$customer_details = MoLdapUtility::moLdapFetchData('#__miniorange_ldap_customer',array('id'=>'1'),'loadAssoc')	;
	?>
	
	<form name="f" id="mo_ldap_enable_attribute_mapping_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=ntlm.ntlmlogin'); ?>">
		<p  class='alert alert-secondary mo_boot_mx-4 mo_boot_my-4'><b><?php echo Text::_('COM_MINIORANGE_PURCHASE_FEATURE'); ?></b></p>

        	<div class="mo_boot_mx-4">
				<input type="checkbox" id="enable_ntlm_login" name ="enable_ntlm_login" value="1" disabled > 
				<span class="mo_boot_mx-2 mo_boot_px-1"><?php echo Text::_('COM_MINIORANGE_ENABLE_NTLM_SSO');?></span>
				<br>
				<p class="mo_boot_mx-4 mo_boot_px-1"><?php echo Text::_('COM_MINIORANGE_NTLM_LOGIN'); ?></p>
			</div><br>

			
			<div class="mo_boot_row mo_boot_mt-2 mo_boot_mx-4">
					<div class="mo_boot_col-sm-12 mo_boot_my-4">
						<u><p><strong><?php echo Text::_('COM_MINIORANGE_NTLM_DISABLE_NTLM_LOGIN');?></strong></p></u>
					</div>
					<div class="mo_boot_col-sm-3">
						<strong><?php echo Text::_('COM_MINIORANGE_NTLM_DISABLE_NTLM_LOGIN_USERNAME');?><strong class="mo_ldap_highlight">*</strong></strong>
					</div>
					<div class="mo_boot_col-sm-8">
						<input type="text" id="disallow_ntlm_login" name="disallow_ntlm_login" class="form-control mo_ldap_server_details" value="" placeholder="<?php echo Text::_('COM_MINIORANGE_NTLM_DISABLE_NTLM_LOGIN_PLACEHOLDER');?>" disabled>
						<?php echo Text::_('COM_MINIORANGE_NTLM_DISABLE_NTLM_LOGIN_DETAILS');?>
					</div>
				</div>
		
	</form>

<?php

}

}