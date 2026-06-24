<?php


defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
class ProfileSync
{

public static function profilesyncui(){
	
?>
<p  class='alert alert-secondary mo_boot_mx-4 mo_boot_my-4'><b><?php echo Text::_('COM_MINIORANGE_PURCHASE_FEATURE'); ?></b></p>
	<div class="mo_boot_mx-4 mo_boot_my-4">
		<p class="mo_boot_mx-4"><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_EXPLANATION');?></p><br>
	
		<form action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=profilesync&task=profilesync.save_profile_sync');?>" method="post" name= "save_profile_sync" id="save_profile_sync">
			<div class="mo_boot_row mo_boot_mt-2 mo_boot_mx-4">
				<strong class="mo_boot_col-sm-4 mo_boot_mx-2 mo_boot_my-2" style="font-szie:15px" ><?php echo Text::_('COM_MINIORANGE_SEARCH_BASE');?>: </strong>		
				<input list="sync_search_base" name="sync_search_base" placeholder="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_SELECT_SEARCHBASE');?>" type="text" class="form-control mo_ldap_server_details mo_boot_col-sm-5 mo_boot_mx-3" value="" disabled>
                <datalist class="form-control" style="width:90%" id="sync_search_base" name="mo_ldap_setup_call_timezone" required hidden >
		
				<p class="mo_boot_col-sm-4 mo_boot_mx-2 mo_boot_my-2"><b><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_USERNAME');?></b></p>
				<input  class="mo_boot_mx-3 mo_boot_my-2 mo_boot_col-sm-5 form-control" type="text" name="adusername" value="" disabled placeholder="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_USERNAME_PLACEHOLDER');?>"  />	
				
				<p class="mo_boot_my-2 mo_boot_col-sm-4 mo_boot_mx-2"><b><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_NAME');?></b></p>
				<input  class="mo_boot_mx-3 mo_boot_my-2 mo_boot_col-sm-5 form-control" type="text" name="adname" value="" disabled placeholder="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_NAME_PLACEHOLDER');?>"  />	
				
				<p class="mo_boot_my-2 mo_boot_col-sm-4 mo_boot_mx-2"><b><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_EMAIL');?></b></p>
				<input  class="mo_boot_mx-3 mo_boot_my-2 mo_boot_col-sm-5 form-control" type="text" name="ademail" value="" disabled placeholder="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_EMAIL_PLACEHOLDER');?>"  />		
			</div>
			<div class="mo_boot_text-center mo_boot_my-4"><input type="submit"  class="mo_boot_btn mo_ldap_blue_buttons" value="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_SAVE_SYNC_ATTRIBUTES');?>" disabled /></div>
		</form>
			
		<details class="mo_ldap_details_tag">
        	<summary class="mo_ldap_summary_tag"><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_OPTIONS');?></summary>
					
			<form action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=profilesync.profile_sync'); ?>" method="post" name="profile_sync" id="profile_sync" class="mo_boot_my-4">
		    	<div class="mo_boot_mx-3 mo_boot_row mo_boot_my-2">	
					<div class="mo_boot_col-sm-7">
						<label for="mo_ldap_create_ad_user" class="mo_boot_mx-3"><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_SYNC_AD_USERS');?></label><br>
					</div>
					<div class="mo_boot_col-sm-2">
						<input type="checkbox" class="mo_ldap_sync_switch" id="mo_ldap_create_ad_user" name="mo_ldap_create_ad_user" value="off" disabled>
					</div>
				</div>

				<div class="mo_boot_mx-3 mo_boot_row mo_boot_my-2">	
					<div class="mo_boot_col-sm-7">
						<label for="mo_ldap_delete_user" class="mo_boot_mx-3"><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_DELETE_USER');?></label><br>
					</div>
					<div class="mo_boot_col-sm-2">
						<input type="checkbox" class="mo_ldap_sync_switch" id="mo_ldap_delete_user" name="mo_ldap_delete_user" value="off" disabled >
					</div>
				</div>	

				<div class="mo_boot_mx-3 mo_boot_row mo_boot_my-2">	
					<div class="mo_boot_col-sm-7">
						<label for="mo_ldap_create_ad_user" class="mo_boot_mx-3"><?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_UPDATE_USER');?> </label><br>
					</div>
					<div class="mo_boot_col-sm-2">
						<input type="checkbox"class="mo_ldap_sync_switch" id="mo_ldap_sync_on_update" name="mo_ldap_sync_on_update" value="off" disabled>
					</div>
				</div>	
				<br>
				<div class="mo_boot_text-center">		  		
					<input style="margin-left:30%; margin-right:30%; margin-top: 4%" type="submit" value="<?php echo Text::_('COM_MINIORANGE_PROFILE_SYNC_USER_PROFILE');?>" class="mo_boot_btn mo_ldap_blue_buttons" disabled>
				</div>
			</form>	
		</details>
		</div>
	
	<style>
		
	input[type="checkbox"].mo_ldap_sync_switch{
		font-size: 15px;
		-webkit-appearance: none;
		   -moz-appearance: none;
				appearance: none;
		width: 3.5em;
		height: 1.5em;
		background: #d1e1ff!important;
		border-radius: 3em;
		position: relative;
		cursor: pointer;
		outline: none;
		-webkit-transition: all .2s ease-in-out;
		transition: all .2s ease-in-out;
	  }
	  
	  input[type="checkbox"].mo_ldap_sync_switch:checked{
		background: #001b4c;
	  }
	  
	  input[type="checkbox"].mo_ldap_sync_switch:after{
		position: absolute;
		content: "";
		width: 1.5em;
		height: 1.5em;
		border-radius: 50%;
		background: #fff;
		-webkit-box-shadow: 0 0 .25em rgba(0,0,0,.3);
				box-shadow: 0 0 .25em rgba(0,0,0,.3);
		-webkit-transform: scale(.7);
				transform: scale(.7);
		left: 0;
		-webkit-transition: all .2s ease-in-out;
		transition: all .2s ease-in-out;
	  }
	  
	  input[type="checkbox"].mo_ldap_sync_switch:checked:after{
		left: calc(100% - 1.5em);
	  }
		
		</style>
	<?php
	}


}