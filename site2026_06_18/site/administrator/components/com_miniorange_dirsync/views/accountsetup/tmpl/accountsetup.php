<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_miniorange_dirsync
 *
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted Access');

Use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Version;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
$document = Factory::getApplication()->getDocument();

// JS Files
$document->addScript(Uri::base() . 'components/com_miniorange_dirsync/assets/js/jquery.1.11.0.min.js');
$document->addScript(Uri::base() . 'components/com_miniorange_dirsync/assets/js/bootstrap.min.js');
$document->addScript(Uri::base() . 'components/com_miniorange_dirsync/assets/js/bootstrap-tour-standalone.min.js');
$document->addScript(Uri::base() . 'components/com_miniorange_dirsync/assets/js/utilityjs.js');

// CSS Files
$document->addStyleSheet(Uri::base() . 'components/com_miniorange_dirsync/assets/css/bootstrap-tour-standalone.css');
// Font Awesome 5+ for modern icons - compatible with Joomla 3 and 4
$document->addStyleSheet('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
$document->addStyleSheet(Uri::base() . 'components/com_miniorange_dirsync/assets/css/miniorange_boot.css');

// Included Logger Helper
require_once JPATH_ADMINISTRATOR . '/components/com_miniorange_dirsync/helpers/MoLdapLogger.php';

// JSON File Path
$jsonFile = Uri::base() . 'components/com_miniorange_dirsync/assets/json/tabs.json';

$context = stream_context_create([
"ssl" => [
  "verify_peer" => false,
  "verify_peer_name" => false,
]
]);

$tabsJsonString = file_get_contents($jsonFile, false, $context);

if ($tabsJsonString === false) {
    Factory::getApplication()->enqueueMessage('Failed to load JSON file.', 'warning');
    $tabs = [];
} else {
    $tabs = json_decode($tabsJsonString, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
      Factory::getApplication()->enqueueMessage('Failed to decode JSON: ' . json_last_error_msg(), 'warning');
      $tabs = [];
    }
}

if(MoLdapUtility::mo_ldap_is_extension_installed('curl')==0){ ?>
    <div class="mo_boot_alert mo_boot_alert-warning mo_boot_border mo_boot_border-3 mo_boot_border-primary mo_boot_bg-light mo_boot_p-3 mo_boot_rounded mo_boot_mb-3" style="border-color: #007bff !important; background-color: #f8f9fa !important;">
        <p class="mo_ldap_highlight mo_boot_mb-0"><?php echo Text::_('COM_MINIORANGE_WARNING');?>: <a href="http://php.net/manual/en/curl.installation.php" target="_blank"><?php echo Text::_('COM_MINIORANGE_CURL_EXTENSION');?></a> <?php echo Text::_('COM_MINIORANGE_CURL_EXTENSION_DISABLED');?></p>
    </div>
    <?php
}
if(MoLdapUtility::mo_ldap_is_extension_installed('ldap')==0){?>
    <div class="mo_boot_alert mo_boot_alert-warning mo_boot_border mo_boot_border-3 mo_boot_border-primary mo_boot_bg-light mo_boot_p-3 mo_boot_rounded mo_boot_mb-3" style="border-color: #007bff !important; background-color: #f8f9fa !important;">
        <p class="mo_ldap_highlight mo_boot_mb-0"><?php echo Text::_('COM_MINIORANGE_WARNING');?>: <a href="http://php.net/manual/en/ldap.installation.php" target="_blank"><?php echo Text::_('COM_MINIORANGE_LDAP_EXTENSION');?></a> <?php echo Text::_('COM_MINIORANGE_LDAP_EXTENSION_DISABLED');?></p>
    </div>
    <?php
}

$isSystemEnabled = PluginHelper::isEnabled('system','miniorangedirsync');
if(!$isSystemEnabled)
{?>
    <div id="system-message-container">
        <div class="alert alert-error">
            <h4 class="alert-heading"><?php echo Text::_('COM_MINIORANGE_WARNING');?></h4>
            <div class="alert-message">
                <?php echo Text::_('COM_MINIORANGE_ACTIVATE_SYSTEM_EXTENSION');?>
            </div>
            </h4>
        </div>
    </div>
<?php }

$dirsync_active_tab = 'ldapconfiguration';
$get = Factory::getApplication()->input->get->getArray();
if(isset($get['tab-panel']) && !empty($get['tab-panel'])){
    $dirsync_active_tab = $get['tab-panel'];
}

function getDirectoryDetails(){
	return(MoLdapUtility::moLdapFetchData('#__miniorange_dirsync_config',array('id'=>'1'),'loadAssoc'));
}

function getCustomerDetails() {
	return(MoLdapUtility::moLdapFetchData('#__miniorange_ldap_customer',array('id'=>'1'),'loadAssoc'));
}

$j_version = new Version;
$jcms_version = $j_version->getShortVersion();

if($jcms_version <= 4)
    $document->addStyleSheet(Uri::base() .'components/com_miniorange_dirsync/assets/css/miniorange_license3.css');
else
    $document->addStyleSheet(Uri::base() .'components/com_miniorange_dirsync/assets/css/miniorange_license.css');
?>

    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>

    <div class="mo_boot_row mo_boot_p-1">
        <div class="mo_boot_col-sm-12 mo_boot_d-flex mo_boot_justify-content-end mo_boot_align-items-center mo_boot_gap-2">

            <a class="mo_boot_btn mo_boot_px-4 mo_boot_py-1 mo_boot_btn-primary" href="index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=mo_ldap_trial_demo&query_type=trial"><i class="fa fa-envelope mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_TRIAL');?></a>
            

            <button type="button" 
                    onclick="window.location.href='index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=mo_ldap_trial_demo&query_type=configuration'" 
                    class="mo_boot_btn mo_boot_px-4 mo_boot_py-1 mo_boot_btn-warning">
                <i class="fas fa-headset"></i>
                <?php echo Text::_('COM_MINIORANGE_SUPPORT');?>
            </button>
        </div>
    </div>

<div class="container-fluid mo_boot_m-0 mo_boot_p-0">
    <div class="mo_boot_row">
        <?php foreach ($tabs as $key => $tab): ?>
            <a id="<?php echo $tab['id']; ?>"
            class="mo_boot_col mo_ldap_nav-tab <?php echo $dirsync_active_tab == $key ? 'mo_nav_tab_active' : ''; ?>"
            href="<?php echo $tab['href']; ?>"
            onclick="mo_ldap_add_css_tab('#<?php echo $tab['id']; ?>');"
            data-toggle="tab">
            <span><i class="fa fa-solid <?php echo $tab['icon']; ?>"></i></span>
            <span class="tab-label"><?php echo Text::_($tab['text']); ?></span>
            <?php if ($key === 'ntlmsso' || $key === 'addons'): ?>
                <img class="crown_img_small mo_boot_ml-1" src="<?php echo Uri::base();?>/components/com_miniorange_dirsync/assets/images/crown.webp" style="width: 16px; height: 16px;">
            <?php endif; ?>
            </a>
        <?php endforeach; ?>


    </div>
</div>
    <div class="tab-content">
        <div id="ldapconfiguration" class="tab-pane <?php echo $dirsync_active_tab == 'ldapconfiguration' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12">
                    <?php moLdapConfiguration();?>
                </div>
            </div>
        </div>

        <div id="signinsettings" class="tab-pane <?php echo $dirsync_active_tab == 'signinsettings' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php moLdapLoginSettings();?>
                </div>
            </div>
        </div>

        <div id="attributerolemapping" class="tab-pane <?php echo $dirsync_active_tab == 'attributerolemapping' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php moLdapAttributeMapping();?>
                </div>
            </div>
        </div>

        <div id="ntlmsso" class="tab-pane <?php echo $dirsync_active_tab == 'ntlmsso' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-12">
                    <?php moLdapNtlmSso();?>
                </div>
            </div>
        </div>

        <div id="addons" class="tab-pane <?php echo $dirsync_active_tab == 'addons' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12">
                    <?php moLdapProvisioning();?>
                </div>
            </div>
        </div>

        <div id="mo_ldap_trial_demo" class="tab-pane <?php echo $dirsync_active_tab == 'mo_ldap_trial_demo' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php moLdapSupportTab();?>
                </div>
            </div>
        </div>

        <div id="licensing" class="tab-pane <?php echo $dirsync_active_tab == 'licensing' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php moLdapLicensingPlan();?>
                </div>
            </div>
        </div>

        <div id="loggers" class="tab-pane <?php echo $dirsync_active_tab == 'moLoggers' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php moLoggers();?>
                </div>
            </div>
        </div>

        <div id="exportConfiguration" class="tab-pane <?php echo $dirsync_active_tab == 'exportConfiguration' ? 'active' : ''; ?>">
            <div class="mo_boot_row">
                <div class="mo_boot_col-sm-12" >
                    <?php exportConfiguration();?>
                </div>
            </div>
        </div>
    </div>
<?php


function moLdapConfiguration()
{
    $moLdapServerConfig = new MoLdapConstants;
    $ldap_type = "";
    $ldap_port = "";
    $ldapServerUrl = "";
    $searchBase = "";
    $serviceAccountDn = "";
    $serviceAccountPassword = "";
    $serverType = $moLdapServerConfig->getServerType();
    $ignoreLdaps = "";
    $enableTls = "";
    $searchFilter = "";
    $testUsername = "";
    $isTestServer =false;
    $ActiveDirectoryAttributes = $moLdapServerConfig->getActiveDirectoryAttributes();
    if(!empty($moLdapServerConfig->getServerURL()))
    {
        $ldapServerUrl          = $moLdapServerConfig->getServerURL();
        $serviceAccountDn       = $moLdapServerConfig->getBindDN();
        $serviceAccountPassword = $moLdapServerConfig->getBindDNPassword();
        $searchBase 	  = $moLdapServerConfig->getSearchBase();
        $searchFilter 			  = $moLdapServerConfig->getSearchFilter();
        $serverType 			  = $moLdapServerConfig->getServerType();
        $ignoreLdaps             = $moLdapServerConfig->getIgnoreCertificateState();
        $enableTls 				= $moLdapServerConfig->getEnableTls();
        $testUsername 			= $moLdapServerConfig->getTestUsername();

        $ldap_type = strtok($ldapServerUrl, '://');
        $ldap_port = substr($ldapServerUrl, strrpos($ldapServerUrl, ':' )+1);
        $ldapServerUrlSub = substr($ldapServerUrl, strrpos($ldapServerUrl, '://' )+3);
        $ldapServerUrl =strtok($ldapServerUrlSub, ':');
        $isTestServer = (strpos($ldapServerUrl, 'ldap.forumsys.com') !== false);

    }

    if(empty($ldap_port))
    {
        $ldap_port = "389";
    }
    ?>
<div class="container-fluid mo_boot_m-0 mo_boot_p-0">
    <div id="mo_ldap_server_config" class="mo_boot_row mo_ldap_tab_theme">
        <div id="mo_ldap_server_config" class="mo_boot_col-sm-12">
            <div class="mo_boot_row" id="mo_ldap_server_configuration">
                <div class="mo_boot_col-sm-12 mo_boot_row mo_boot_py-4">
                    <div class="mo_boot_col-sm-8">
                        <h3 class="mo_ldap_heading"><?php echo Text::_('COM_MINIORANGE_LDAP_CONFIGURATION');?></h3>
                        

                    </div>

                    <div class="mo_boot_col-sm-4">
                        <form id="mo_ldap_export_form" name="mo_ldap_export_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapExport'); ?>">
                        </form>
                    </div>
                </div>



                <div class="mo_boot_col-sm-11 mo_boot_mx-4">
                    <details id="mo_ldap_configuration_step1" class="mo_ldap_details_tag"  <?php if($ldapServerUrl) echo '';else echo 'open'?>>
                        <summary class="mo_ldap_summary_tag d-flex justify-content-between align-items-center">
                            <span><?php echo Text::_('COM_MINIORANGE_LDAP_STEP');?> 1 : <?php echo Text::_('COM_MINIORANGE_LDAP_CONNECTION');?></span>
                            <div class="mo_boot_d-flex mo_boot_justify-content-end mo_boot_gap-1">
                                <button type="button" class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm mo_boot_px-2 mo_boot_py-1"
                                        onclick="window.open('https://plugins.miniorange.com/joomla-ldap-configuration', '_blank')">
                                    <?php echo Text::_('COM_MINIORANGE_SETUP_GUIDE'); ?>
                                </button>
                                <button type="button" class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm mo_boot_px-2 mo_boot_py-1"
                                        onclick="window.open('https://www.youtube.com/watch?v=OjpZMRleRn0', '_blank')">
                                    <i class="fa fa-play-circle mo_boot_me-1"></i>
                                    <?php echo Text::_('COM_MINIORANGE_VIDEO_SETUP_GUIDE'); ?>
                                </button>
                            </div>
                        </summary>
                        <form id="mo_ldap_config_form" name="mo_ldap_config_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapSaveConfig'); ?>">
                            <input type="hidden" id="ldap_configuration_action" name="ldap_configuration_action" value="saveconfig">
                            <div class="mo_boot_row mo_boot_mt-4 mo_boot_my-2 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3"><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SERVER');?>:<span class="mo_ldap_highlight">*</span></div>
                                <div id="mo_ldap_directory_servers" class="mo_boot_col-sm-8 mo_boot_my-1" >
                                    <select  name="mo_ldap_directory_server_type" id="mo_ldap_directory_server_type" class="mo-form-control mo-form-control-select mo_boot_col-6" required>
                                        <option value=""><?php echo Text::_('COM_MINIORANGE_SELECT_AD');?></option>
                                        <option value="msad" <?php if(isset($serverType) && $serverType == 'msad') {echo "selected";} ?>><?php echo Text::_('COM_MINIORANGE_MICROSOFT_AD');?></option>
                                        <option value="openldap" <?php if( isset($serverType) && $serverType == 'openldap') {echo "selected";} ?>><?php echo Text::_('COM_MINIORANGE_OPENLDAP');?></option>
                                        <option value="freeipa" <?php if( isset($serverType) && $serverType == 'freeipa') {echo "selected";} ?>><?php echo Text::_('COM_MINIORANGE_FREEIPA');?></option>
                                        <option value="jumpcloud" <?php if( isset($serverType) && $serverType == 'jumpcloud') {echo "selected";} ?>><?php echo Text::_('COM_MINIORANGE_JUMPCLOUD');?></option>
                                        <option value="other" <?php if( isset($serverType) && $serverType == 'other') {echo "selected";} ?>><?php echo Text::_('COM_MINIORANGE_OTHER');?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="mo_boot_row mo_boot_mt-2 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3" id="ldapserverurl">
                                    <?php echo Text::_('COM_MINIORANGE_LDAP_SERVER_URL');?>:<span class="mo_ldap_highlight">*</span>
                                </div>
                                <div class="mo_boot_col-sm-2">
                                    <select class="mo-form-control mo-form-control-select" id="mo_ldap_type" name="mo_ldap_type"  type="text">
                                        <option value="ldap" <?php if($ldap_type == 'ldap')echo 'selected'; ?>><?php echo Text::_('COM_MINIORANGE_LDAP');?></option>
                                        <option value="ldaps" <?php if($ldap_type == 'ldaps')echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_LDAPS');?></option>
                                    </select>
                                </div>

                                <div class="mo_boot_col-sm-4">
                                    <input class="mo-form-control"  id="mo_ldap_server_url" name="mo_ldap_server_url" type="text" placeholder ="<?php echo Text::_('COM_MINIORANGE_LDAP_SERVER_URL_PLACEHOLDER');?>" value='<?php echo  $ldapServerUrl;?>' required>
                                </div>

                                <div class="mo_boot_col-sm-2">
                                    <input class="mo-form-control" id="mo_ldap_port" name="mo_ldap_port" type="text" placeholder ="<?php echo Text::_('COM_MINIORANGE_PORT_NO_PLACEHOLDER');?>" value='<?php echo  $ldap_port;?>'>
                                </div>
                                <div class="mo_boot_col-sm-8 mo_boot_offset-3 text-muted">
                                    <description><?php echo Text::_('COM_MINIORANGE_LDAP_SERVER_URL_MESSAGE');?></description>
                                </div>
                            </div>

                            <div class="mo_boot_row mo_boot_mt-2 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3 mo_boot_my-2 mo_boot_offset-3">
                                    <?php echo Text::_('COM_MINIORANGE_IGNORE_LDAPS');?>:
                                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                                        <sup>
                                            <img class="crown_img_small mo_boot_ml-2" src="<?php echo Uri::base();?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                                        </sup>
                                    </a>
                                </div>
                                <div class="mo_boot_col-sm-1">
                                    <label class="mo_ldap_dir_search_switch mo_boot_my-2" id="">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input" name="mo_ignore_ldaps" <?php if($ignoreLdaps=='on') echo "checked"; ?>>
                                        </div>
                                        <span id="" class="mo_ldap_dir_search_slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="mo_boot_row mo_boot_mt-2 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3 mo_boot_my-2 mo_boot_offset-3">
                                    <?php echo Text::_('COM_MINIORANGE_CONNECTION_VIA_TLS');?>:
                                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                                        <sup>
                                            <img class="crown_img_small mo_boot_ml-2" src="<?php echo Uri::base();?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                                        </sup>
                                    </a>
                                </div>
                                <div class="mo_boot_col-sm-1">
                                    <label class="mo_ldap_dir_search_switch mo_boot_my-2" id="">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input" name="mo_enable_tls" <?php if($enableTls=='on') echo "checked"; ?>>
                                        </div>
                                        <span id="" class="mo_ldap_dir_search_slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="mo_boot_row mo_boot_offset-1">
                                <div class="mo_boot_col-sm-6 mo_boot_offset-3">
                                    <p class="text-muted"><em><?php echo Text::_('COM_MINIORANGE_CONNECTION_VIA_TLS_DESCRIPTION');?></em></p>
                                </div>
                            </div>

                            <div class="mo_boot_row">
                                <div class="mo_boot_col-sm-9 mo_boot_offset-sm-3">
                                    <input hidden type="button" class="col_sm-4 mo_boot_btn mo_ldap_blue_buttons" value="<?php echo Text::_('COM_MINIORANGE_CONTACT_LDAP_SERVER');?>" onclick="mo_ldap_ping_ldap_server();"/>
                                </div>
                            </div>

                            <div class="mo_boot_row mo_boot_mt-3 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3" id="mo_ldap_server_account_dn">
                                    <?php echo Text::_('COM_MINIORANGE_SERVICE_ACCOUNT_DN');?>:<span class="mo_ldap_highlight">*</span>
                                </div>

                                <div class="mo_boot_col-sm-8">
                                    <input class="mo-form-control" id="service_account_dn" name="service_account_dn" placeholder="<?php echo Text::_('COM_MINIORANGE_SERVICE_ACCOUNT_DN_PLACEHOLDER');?>" type="text"  value='<?php echo $serviceAccountDn;?>' required>
                                    <p class="text-muted">
                                        <em><?php echo Text::_('COM_MINIORANGE_SERVICE_ACCOUNT_DETAILS');?></em>
                                    </p>
                                </div>
                            </div>

                            <div class="mo_boot_row mo_boot_mt-2 mo_boot_offset-1">
                                <div class="mo_boot_col-sm-3" id="mo_ldap_server_account_dnpwd">
                                    <?php echo Text::_('COM_MINIORANGE_SERVICE_ACCOUNT_PASSWORD');?>:<span class="mo_ldap_highlight">*</span>
                                </div>

                                <div class="mo_boot_col-sm-8">
                                    <input class="mo-form-control" id="service_account_password" name="service_account_password" placeholder="<?php echo Text::_('COM_MINIORANGE_SERVICE_ACCOUNT_PASSWORD_PLACEHOLDER');?>" type="password"  value='<?php echo $serviceAccountPassword;?>' required>
                                </div>
                            </div>
                            <div class="mo_boot_row mo_boot_my-3 text-center">
                                <div class="mo_boot_col-sm-12">
                                    <input type="submit" value="<?php echo Text::_('COM_MINIORANGE_TEST_CONFIGURATION');?>" class="mo_boot_btn mo_boot_btn-primary mo_boot_m-3">
                                    <br>
                                </div>
                            </div>
                        </form>
                    </details>
                </div>
            </div>
        </div>
        <div class="mo_boot_col-sm-11 mo_boot_mx-4 mo_boot_my-4" id="mo_ldap_attribute_mapping" >
            <details id="mo_ldap_configuration_step2" class="mo_ldap_details_tag" <?php if(!empty($searchBase) && !empty($searchFilter)) echo '';else if(!$ldapServerUrl)echo ''; else echo 'open'?> >
                <summary class="mo_ldap_summary_tag"><?php echo Text::_('COM_MINIORANGE_LDAP_STEP');?> 2 : <?php echo Text::_('COM_MINIORANGE_LDAP_MAPPING_CONFIGURATION');?></summary>

                <form id="ldap_mapping_config_form" name="ldap_mapping_config_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapSaveUserMappingConfig'); ?>">
                    <div class="mo_boot_row mo_boot_offset-1 mo_boot_my-2">
                        <div class="mo_boot_col-sm-3" id="ldapsearchbase">
                            <?php echo Text::_('COM_MINIORANGE_SEARCH_BASE');?>:<span class="mo_ldap_highlight">*</span>
                        </div>
                        <div class="mo_boot_col-sm-5">
                            <input class="mo-form-control" id="search_base" name="search_base" placeholder="<?php echo Text::_('COM_MINIORANGE_SEARCH_BASE_PLACEHOLDER');?>" type="text" value='<?php echo $searchBase;?>'>
                        </div>
                        <div class="mo_boot_col-sm-3 mo_boot_my-1 mo_ldap_cursor-type text-center">
                            <div id="searchbases" class="mo_ldap_possible_search_bases" onclick="mo_ldap_possible_search_bases()">
                                <i class="fa fa-search"></i>
                                <span class="searchbase-text"><?php echo Text::_('COM_MINIORANGE_LDAP_SELECT_SEARCH_BASE');?></span>
                            </div>
                        </div>

                        <div class="mo_boot_offset-3 mo_boot_col-sm-8 text-muted"><em class='mo_boot_my-4 mo_ldap_description'><?php echo Text::_('COM_MINIORANGE_MULTIPLE_SEARCH_BASE_DETAILS1');?> <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();"><?php echo Text::_('COM_MINIORANGE_PREMIUM');?></a>
                                <?php echo Text::_('COM_MINIORANGE_MULTIPLE_SEARCH_BASE_DETAILS2');?></em>
                        </div>
                    </div>

                    <div class="mo_boot_row mo_boot_mt-2 mo_boot_my-4 mo_boot_offset-1">
                        <div class="mo_boot_col-sm-3" id="mo_ldap_username_attribute">
                            <?php echo Text::_('COM_MINIORANGE_USERNAME_ATTRIBUTE');?>:<span class="mo_ldap_highlight">*</span>
                        </div>
                        <div class="mo_boot_col-sm-5">
                            <select class="mo-form-control mo-form-control-select" id="search_filter" name="search_filter"  type="text" required>
                                <option value="" disabled><?php echo Text::_('COM_MINIORANGE_SELECT_USERNAME_ATTRIBUTE');?></option>
                                <option value="sAMAccountName" <?php if($searchFilter == 'sAMAccountName')echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_SAMACCOUNTNAME');?></option>
                                <option value="userPrincipalName" <?php if($searchFilter == 'userPrincipalName')echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_USERPRINCIPALNAME');?></option>
                                <option value="mail" <?php if($searchFilter == 'mail')echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_MAIL');?></option>
                                <option value="cn" <?php if($searchFilter == 'cn') echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_CN');?></option>
                                <option value="gidnumber" <?php if($searchFilter == 'gidnumber') echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_GIDNUMBER');?></option>
                                <option value="uidNumber" <?php if($searchFilter == 'uidNumber') echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_UIDNUMBER');?></option>
                                <option value="uid" <?php if($searchFilter == 'uid') echo 'selected'; ?> ><?php echo Text::_('COM_MINIORANGE_UID');?></option>
                            </select>
                        </div>

                        <div class="mo_boot_col-sm-8 mo_boot_offset-3 text-muted"><em><span class="mo_ldap_description" ><?php echo Text::_('COM_MINIORANGE_SEARCH_FILTER_DETAILS');?>
                                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();"><?php echo Text::_('COM_MINIORANGE_PREMIUM');?></a></span></em>
                        </div>
                    </div>

                    <div class="mo_boot_row mo_boot_mt-2">
                        <div class="mo_boot_col-sm-12 mo_boot_my-2 text-center">
                            <input type="submit" value="<?php echo Text::_('COM_MINIORANGE_SAVE_USER_MAPPING');?>" class="mo_boot_btn mo_boot_btn-primary mo_boot_m-3">
                            <br><br>
                        </div>
                    </div>
                </form>
            </details>
        </div>

        <div class="mo_boot_col-sm-11 mo_boot_mx-4" id="mo_ldap_test_authentication">
            <details id="mo_ldap_configuration_step3" class="mo_ldap_details_tag"  <?php if(!$searchFilter) echo '';else if(!$ldapServerUrl)echo ''; else echo 'open'?>>
                <summary class="mo_ldap_summary_tag"><?php echo Text::_('COM_MINIORANGE_LDAP_STEP');?> 3 : <?php echo Text::_('COM_MINIORANGE_LDAP_TEST_AUTHENTICATION');?></summary>
                <form id="mo_ldap_mapping_testauth_form" name="mo_ldap_mapping_testauth_form" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.testConfigurations'); ?>">

                    <div class="mo_boot_row mo_boot_mt-2" id="mo_ldap_test_configuration">
                        <div class="mo_boot_col-sm-10 mo_boot_offset-1">
                            <!-- Display an informational message for Test Authentication -->
                            <div class="alert alert-info text-center mx-auto mo_boot_p-2 mo_boot_rounded">
                                <span class="icon-info-circle" aria-hidden="true"></span>
                                <span class="visually-hidden">Info </span>
                                <em><?php echo Text::_('COM_MINIORANGE_LDAP_TEST_NOTE'); ?></em>
                            </div>
                            <div class="mo_boot_row mo_boot_my-2">
                                <div class="mo_boot_col-sm-3">
                                    <?php echo Text::_('COM_MINIORANGE_TEST_USERNAME');?>:<span class="mo_ldap_highlight">*</span>
                                </div>

                                <div class="mo_boot_col-sm-5">
                                    <input class="mo-form-control" id="test_username" name="test_username"  type="text" placeholder="<?php echo Text::_('COM_MINIORANGE_TEST_AUTHENTICATION_USERNAME');?>"  value="<?php echo $testUsername;?>" required>
                                </div>
                            </div>
                            <div class="mo_boot_row mo_boot_mt-2">
                                <div class="mo_boot_col-sm-3">
                                    <?php echo Text::_('COM_MINIORANGE_TEST_PASSWORD');?>:<span class="mo_ldap_highlight">*</span>
                                </div>
                                <div class="mo_boot_col-sm-5">
                                    <input class="mo-form-control" id="test_password" name="test_password"  type="password" placeholder= "<?php echo Text::_('COM_MINIORANGE_TEST_AUTHENTICATION_PASSWORD');?>" required>
                                </div>
                                <?php if ($isTestServer): ?>
                                    <div class="mo_boot_col-sm-4 mt-2">
                                        <span style="font-size: 0.85rem; color: #888;">
                                            <?php echo Text::_('COM_MINIORANGE_TEST_DUMMY_PASSWORD'); ?>: <code>password</code>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mo_boot_row mo_boot_my-2 text-center">
                                <div class="mo_boot_col-sm-12 mo_boot_my-2">
                                    <input type="submit" value="<?php echo Text::_('COM_MINIORANGE_TEST_CONNECTION_AND_SAVE');?>" class="mo_boot_btn mo_boot_btn-primary mo_boot_m-3">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </details>
        </div>
        
        <!-- Configuration Management Buttons -->
        <div class="mo_boot_row mo_boot_mt-4 mo_boot_mb-3 mo_boot_ms-2">
            <div class="mo_boot_col-sm-12 mo_boot_text-center">
                <div class="mo_boot_d-flex mo_boot_justify-content-center mo_boot_align-items-center mo_boot_gap-3">
                    <!-- Import/Export Button -->
                    <button type="button" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2 mo_boot_d-inline-flex mo_boot_align-items-center" onclick="window.location.href='index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=exportConfiguration'">
                        <span class="icon-download mo_boot_me-2"></span> <?php echo Text::_('COM_MINIORANGE_IMPORT_EXPORT');?>
                    </button>

                    <!-- Reset Configuration Button -->
                    <form id="resetLdapSettings" name="resetLdapSettings" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.resetLdapSettings'); ?>">
                        <button type="submit" class="mo_boot_btn mo_boot_btn-danger mo_boot_px-4 mo_boot_py-2 mo_boot_d-inline-flex mo_boot_align-items-center">
                            <span class="icon-trash mo_boot_me-2"></span> <?php echo Text::_('COM_MINIORANGE_RESET_CONFIGURATION_SETTINGS');?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php
}

function moLdapLoginSettings()
{
    $moLdapServerConfig = new MoLdapConstants;
    $enableLdap =	$moLdapServerConfig->getEnableLdap();
    $searchFilter = $moLdapServerConfig->getSearchFilter();
    $mo_ldap_configuration = MoLdapUtility::mo_ldap_get_details('#__miniorange_dirsync_config');
	$mo_ldap_username_attribute = isset($mo_ldap_configuration['username'])? $mo_ldap_configuration['username']:"";
	$mo_enable_ldap = isset($mo_ldap_configuration['ldap_login'])? $mo_ldap_configuration['ldap_login']:"";
    $mo_redirect_url = isset($mo_ldap_configuration['redirect_url']) ? $mo_ldap_configuration['redirect_url'] : "";

    $groups = MoLdapUtility::mo_ldap_get_joomla_groups();
    $selected_groups = isset($mo_ldap_configuration['selected_groups']) ? explode(',', $mo_ldap_configuration['selected_groups']) : array_column($groups, 0);
    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <h3 class="mo_ldap_heading">
                    <?php echo Text::_('COM_MINIORANGE_LDAP_LOGIN_SETTINGS'); ?>
                </h3>
            </div>

            <!-- Single LDAP Login Settings Card -->
            <div class="mo_boot_col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <form name="mo_ldap_signin_form" id="mo_ldap_enable_both_login_form" method="post"
                              action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapSavelogin'); ?>">

                            <!-- 1. Login Settings Configuration -->
                            <div class="mb-4">
                                <div class="mo_boot_row g-3">
                                    <div class="mo_boot_col-md-12">
                                        <div class="form-check form-switch">
                                            <input type="checkbox"
                                                   class="form-check-input" <?php if (!$searchFilter) {
                                                echo 'disabled';
                                            } ?> name="mo_ldap_login"
                                                   value="ch" <?php if ($enableLdap == 'ch') echo "checked"; ?>
                                                   id="enable_ldap_login">
                                            <label class="form-check-label fw-bold" for="enable_ldap_login">
                                                <?php echo Text::_('COM_MINIORANGE_ENABLE_LOGIN_DETAILS1'); ?>
                                            </label>
                                        </div>
                                        <div class="alert alert-info mt-2">
                                            <i class="fas fa-info-circle mo_boot_me-2"></i>
                                            <?php echo Text::_('COM_MINIOARNGE_ENABLE_LOGIN_DETAILS_INFO'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- 2. Login Restriction Based on User's Joomla Group -->
                            <div class="mb-4">
                                <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                    <i class="fas fa-users mo_boot_me-2"></i>
                                    <?php echo Text::_('COM_MINIORANGE_LOGIN_RESTRICTION_BASED_ON_GROUPS'); ?>
                                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                                        <sup>
                                            <img class="crown_img_small mo_boot_ml-2"
                                                 src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                                        </sup>
                                    </a>
                                </h6>
                                <div class="mo_boot_alert mo_boot_alert-info">
                                    <span class="icon-info-circle" aria-hidden="true"></span>
                                    <span class="visually-hidden">Info</span>
                                    <?php echo Text::_('COM_MINIORANGE_GROUP_SELECTION_DESCRIPTION'); ?>
                                </div>

                                <div id="group-tree" class="mo_boot_row mo_ldap_disabled_input">
                                    <?php foreach ($groups as $group) {
                                        if ($group[0] != '8') { ?>
                                            <div class="mo_boot_col-sm-3 group-item mb-2">
                                                <div class="form-check form-switch">
                                                    <input type="checkbox" class="form-check-input"
                                                           name="selected_groups[]" value="<?php echo $group[0]; ?>"
                                                           id="group_<?php echo $group[0]; ?>" checked disabled/>
                                                    <label for="group_<?php echo $group[0]; ?>"
                                                           class="form-check-label"> <?php echo $group[4]; ?> </label>
                                                </div>
                                            </div>
                                        <?php }
                                    } ?>
                                </div>
                            </div>
                            <!-- 3. Redirect URL Configuration -->
                            <div class="mb-4">
                                <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                    <i class="fas fa-link mo_boot_me-2"></i>
                                    <?php echo Text::_('COM_MINIORANGE_REDIRECT_URL_CONFIGURATION'); ?>
                                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                                        <sup>
                                            <img class="crown_img_small mo_boot_ml-2"
                                                 src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                                        </sup>
                                    </a>
                                </h6>
                                <div>
                                    <span class="icon-info-circle" aria-hidden="true"></span>
                                    <span class="visually-hidden">Info</span>
                                    <?php echo Text::_('COM_MINIORANGE_REDIRECT_URL_DESCRIPTION'); ?>
                                </div>
                                <br>
                                <div class="mo_boot_row g-3">
                                    <div class="mo_boot_col-md-6 d-flex align-items-center mb-3">
                                        <label for="mo_ldap_redirect_url" class="form-label fw-bold mo_boot_me-2 mb-0"
                                               style="min-width: 180px;">
                                            <?php echo Text::_('COM_MINIORANGE_REDIRECT_URL'); ?>
                                        </label>
                                        <input type="text" id="mo_ldap_redirect_url" name="mo_ldap_redirect_url"
                                               class="form-control mo_ldap_disabled_input"
                                               placeholder="<?php echo Text::_('COM_MINIORANGE_REDIRECT_URL_PLACEHOLDER'); ?>"
                                               value="<?php echo htmlspecialchars($mo_redirect_url); ?>" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Save Settings Button -->
                            <div class="text-center mt-4">
                                <button type="submit" <?php if (!$searchFilter) {
                                    echo 'disabled';
                                } ?> class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2">
                                    <i class="fas fa-save mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_SAVE_SIGN_IN_SETTINGS'); ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function moLdapAttributeMapping(){

    $moLdapServerConfig = new MoLdapConstants;
    $username = $moLdapServerConfig->getUsernameAttribute();
    $email = $moLdapServerConfig->getEmailAttribute();
    $name = $moLdapServerConfig->getNameAttribute();
    $searchFilter = $moLdapServerConfig->getSearchFilter();
    $ProfileAttributesList = array("address1","address2","city","region","country","postal_code","phone","website","favoritebook","aboutme","dob");
    $ActiveDirectoryAttributes = $moLdapServerConfig->getActiveDirectoryAttributes();
    $ActiveDirectoryUserAttributes = $moLdapServerConfig->getTestConfigDetails();
    $UserName = $moLdapServerConfig->getTestConfigUsername();
    ?>
    <div class="container-fluid mo_boot_m-0 mo_boot_p-0">
        <div id="mo_ldap_server_config_wrapper" class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12">
                <div class="mo_boot_row" id="mo_ldap_server_configuration">
                    <div class="mo_boot_col-sm-12 mo_boot_row mo_boot_py-4">
                        <h3 class="mo_ldap_heading mo_boot_col-sm-5">
                            <?php echo Text::_('COM_MINIORANGE_ATTRIBUTE_AND_GROUP_MAPPING'); ?>
                        </h3>
                </div>

                    <!-- Main Content and Sidebar Layout -->
                    <div class="mo_boot_col-sm-12">
                    <div class="mo_boot_row">
                            <!-- Main Content Area -->
                            <div class="mo_boot_col-sm-8">
                                <div class="card">
                                    <div class="card-body">
                                        <!-- 1. Test Attribute Mapping Section -->
                                        <div class="mb-4">
                                            <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                                <i class="fas fa-search mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_TEST_ATTRIBUTE_MAPPING'); ?>
                                            </h6>
                                            <div class="mo_boot_row g-3">
                                                <div class="mo_boot_col-md-12">
                                                    <p class="text-muted">
                                                        <?php echo Text::_('COM_MINIORANGE_TEST_ATTRIBUTE_MAPPING_DESCRIPTION'); ?>
                                                    </p>
                        </div>
                    </div>

                                            <div class="mo_boot_row g-3">
                                                <div class="mo_boot_col-md-3">
                                                    <label for="test_username_attr" class="form-label fw-bold">
                                                        <?php echo Text::_('COM_MINIORANGE_USERNAME'); ?>: <span
                                                                class="text-danger">*</span>
                                                    </label>
                        </div>
                                                <div class="mo_boot_col-md-8">
                                                      <input class="form-control mo_boot_py-3" id="test_username_attr"
                                                         name="test_username_attr"
                                                           type="text"
                                                           placeholder="<?php echo Text::_('COM_MINIORANGE_CHECK_ATTRIBUTES_RECEIVING_PLACEHOLDER'); ?>"
                                                           required>
                        </div>
                                                <div class="mo_boot_col-md-3">
                                                    <button type="button" <?php if (!$searchFilter) {
                                                        echo 'disabled';
                                                    } ?> class="mo_boot_btn mo_boot_btn-primary"
                                                            style="padding: 0.375rem 0.75rem;"
                                                            onclick="mo_ldap_test_configuration();">
                                                        <?php echo Text::_('COM_MINIORANGE_CHECK_ATTRIBUTES_RECEIVING'); ?>
                                                    </button>
                    </div>
                        </div>
                    </div>
                                        <hr class="my-4">
                                        <!-- 2. Basic Attribute Mapping Section -->
                                        <div class="mb-4">
                                            <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                                <i class="fas fa-user mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_BASIC_ATTRIBUTE_MAPPING'); ?>
                                            </h6>
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_BASIC_ATTRIBUTES_NOTE'); ?>
                </div>

                                            <form name="mo_ldap_attribute_mapping_form" method="post"
                                                  action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapAttributeMapping'); ?>">
                                                <div class="mo_boot_row g-3">
                                                    <div class="mo_boot_col-md-3">
                                                        <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_JOOMLA_ATTRIBUTE'); ?></label>
                            </div>
                                                    <div class="mo_boot_col-md-6">
                                                        <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_ACTIVE_DIRECTORY_ATTRIBUTE'); ?></label>
                        </div>
                            </div>

                                                <!-- Username Mapping -->
                                                <div class="mo_boot_row g-3 mb-3">
                                                    <div class="mo_boot_col-md-3">
                                                        <label class="form-label"><?php echo Text::_('COM_MINIORANGE_USERNAME'); ?></label>
                            </div>
                                                    <div class="mo_boot_col-md-6">
                                                        <select name="username" id="username" class="form-select"
                                                                required>
                                                            <option value=""
                                                                    disabled><?php echo Text::_('COM_MINIORANGE_SELECT_USERNAME'); ?></option>
                                                            <option value="samaccountname" <?php if ($username == 'samaccountname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SAMACCOUNTNAME'); ?></option>
                                                            <option value="cn" <?php if ($username == 'cn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_CN'); ?></option>
                                                            <option value="sn" <?php if ($username == 'sn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SN'); ?></option>
                                                            <option value="uid" <?php if ($username == 'uid') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UID'); ?></option>
                                                            <option value="userprincipalname" <?php if ($username == 'userprincipalname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_USERPRINCIPALNAME'); ?></option>
                                                            <option value="mail" <?php if ($username == 'mail') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_MAIL'); ?></option>
                                                            <option value="gidnumber" <?php if ($username == 'gidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_GIDNUMBER'); ?></option>
                                                            <option value="uidnumber" <?php if ($username == 'uidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UIDNUMBER'); ?></option>
                                                        </select>
                        </div>
                            </div>

                                                <!-- Email Mapping -->
                                                <div class="mo_boot_row g-3 mb-3">
                                                    <div class="mo_boot_col-md-3">
                                                        <label class="form-label"><?php echo Text::_('COM_MINIORANGE_EMAIL'); ?></label>
                                                    </div>
                                                    <div class="mo_boot_col-md-6">
                                                        <select name="email" id="email" class="form-select"
                                                                required>
                                                            <option value=""
                                                                    disabled><?php echo Text::_('COM_MINIORANGE_SELECT_EMAIL'); ?></option>
                                                            <option value="samaccountname" <?php if ($email == 'samaccountname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SAMACCOUNTNAME'); ?></option>
                                                            <option value="cn" <?php if ($email == 'cn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_CN'); ?></option>
                                                            <option value="sn" <?php if ($email == 'sn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SN'); ?></option>
                                                            <option value="uid" <?php if ($email == 'uid') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UID'); ?></option>
                                                            <option value="userprincipalname" <?php if ($email == 'userprincipalname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_USERPRINCIPALNAME'); ?></option>
                                                            <option value="mail" <?php if ($email == 'mail') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_MAIL'); ?></option>
                                                            <option value="gidnumber" <?php if ($email == 'gidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_GIDNUMBER'); ?></option>
                                                            <option value="uidnumber" <?php if ($email == 'uidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UIDNUMBER'); ?></option>
                                    </select>
                            </div>
                        </div>

                                                <!-- Name Mapping -->
                                                <div class="mo_boot_row g-3 mb-3">
                                                    <div class="mo_boot_col-md-3">
                                                        <label class="form-label"><?php echo Text::_('COM_MINIORANGE_NAME'); ?></label>
                            </div>
                                                    <div class="mo_boot_col-md-6">
                                                        <select name="name_attr" id="name_attr" class="form-select"
                                                                required>
                                                            <option value=""
                                                                    disabled><?php echo Text::_('COM_MINIORANGE_SELECT_NAME'); ?></option>
                                                            <option value="samaccountname" <?php if ($name == 'samaccountname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SAMACCOUNTNAME'); ?></option>
                                                            <option value="cn" <?php if ($name == 'cn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_CN'); ?></option>
                                                            <option value="sn" <?php if ($name == 'sn') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_SN'); ?></option>
                                                            <option value="uid" <?php if ($name == 'uid') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UID'); ?></option>
                                                            <option value="userprincipalname" <?php if ($name == 'userprincipalname') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_USERPRINCIPALNAME'); ?></option>
                                                            <option value="mail" <?php if ($name == 'mail') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_MAIL'); ?></option>
                                                            <option value="gidnumber" <?php if ($name == 'gidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_GIDNUMBER'); ?></option>
                                                            <option value="uidnumber" <?php if ($name == 'uidnumber') {
                                                                echo "selected";
                                                            } ?>><?php echo Text::_('COM_MINIORANGE_UIDNUMBER'); ?></option>
                                    </select>
                            </div>
                        </div>

                                                <div style="text-align: center; margin-top: 1rem;">
                                                    <button type="submit" <?php if (!$searchFilter) {
                                                        echo 'disabled';
                                                    } ?> class="mo_boot_btn mo_boot_btn-primary">
                                                        <i class="fas fa-save mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_SAVE_ATTRIBUTE_MAPPING'); ?>
                                                    </button>
                            </div>
                                            </form>
                            </div>

                                        <hr class="my-4">

                                        <!-- 3. Premium Features Section -->
                                        <div class="mb-4">
                                            <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                                <i class="fas fa-crown mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_PREMIUM_MAPPING_FEATURES'); ?>
                                            </h6>

                                            <div class="alert alert-warning">
                                                <i class="fas fa-crown mo_boot_me-2"></i>
                                                <strong><?php echo Text::_('COM_MINIORANGE_PREMIUM_FEATURES_NOTE'); ?></strong>
                                                <?php echo Text::_('COM_MINIORANGE_UPGRADE_TO_ACCESS_PREMIUM_MAPPING'); ?>
                        </div>

                                            <!-- User Profile Attributes Mapping -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mo_ldap_sub_heading mb-0 fs-4">
                                                        <i class="fas fa-user-plus mo_boot_me-2"></i>
                                                        <?php echo Text::_('COM_MINIORANGE_ADD_JOOMLA_USER_PROFILE_ATTRIBUTES'); ?>
                                                    </h6>
                            </div>
                                                <div class="card-body">
                                                    <p class="text-muted small mb-3">
                                                        <?php echo Text::_('COM_MINIORANGE_USER_PROFILE_ATTRIBUTE_NOTE'); ?>
                                                    </p>

                                                    <div class="mo_boot_row g-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_JOOMLA_ATTRIBUTE'); ?></label>
                        </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_ACTIVE_DIRECTORY_ATTRIBUTE'); ?></label>
                        </div>
                                </div>

                                                    <!-- Address1 Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_ADDRESS1'); ?></label>
                                                        </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>streetAddress</option>
                                                                <option>postalAddress</option>
                                                                <option>homePostalAddress</option>
                                    </select>
                                </div>
                            </div>

                                                    <!-- City Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_CITY'); ?></label>
                        </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>l</option>
                                                                <option>localityName</option>
                                                            </select>
                    </div>
                        </div>

                                                    <!-- Phone Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_PHONE'); ?></label>
                                </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>telephoneNumber</option>
                                                                <option>mobile</option>
                                                                <option>homePhone</option>
                                    </select>
                                </div>
                            </div>

                                                    <div class="text-center mt-3">
                                                        <button type="button" disabled
                                                                class="mo_boot_btn mo_boot_btn-danger mo_boot_btn-sm">
                                                            <i class="fas fa-plus mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_ADD_MORE_PROFILE_ATTRIBUTES'); ?>
                                                        </button>
                        </div>
                    </div>
                </div>

                                            <!-- User Field Attributes Mapping -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mo_ldap_sub_heading mb-0 fs-4">
                                                        <i class="fas fa-list mo_boot_me-2"></i>
                                                        <?php echo Text::_('COM_MINIORANGE_ADD_JOOMLA_USER_FIELD_ATTRIBUTES'); ?>
                                                    </h6>
            </div>
                                                <div class="card-body">
                                                    <p class="text-muted small mb-3">
                                                        <?php echo Text::_('COM_MINIORANGE_USER_FIELD_ATTRIBUTE_NOTE'); ?>
                                                    </p>

                                                    <div class="mo_boot_row g-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_JOOMLA_USER_FIELD'); ?></label>
                </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_ACTIVE_DIRECTORY_ATTRIBUTE'); ?></label>
                </div>
                </div>

                                                    <!-- Department Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_DEPARTMENT'); ?></label>
                </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>department</option>
                                                                <option>division</option>
                                                                <option>company</option>
                                                            </select>
                </div>
                                                    </div>

                                                    <!-- Job Title Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_JOB_TITLE'); ?></label>
                                                        </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>title</option>
                                                                <option>jobTitle</option>
                                                                <option>businessCategory</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Manager Mapping -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-3">
                                                            <label class="form-label"><?php echo Text::_('COM_MINIORANGE_MANAGER'); ?></label>
                                    </div>
                                                        <div class="mo_boot_col-md-6">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_ATTRIBUTE'); ?></option>
                                                                <option>manager</option>
                                                                <option>supervisor</option>
                                                            </select>
                        </div>
            </div>

                                                    <div class="text-center mt-3">
                                                        <button type="button" disabled
                                                                class="mo_boot_btn mo_boot_btn-danger mo_boot_btn-sm">
                                                            <i class="fas fa-plus mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_ADD_MORE_FIELD_ATTRIBUTES'); ?>
                                                        </button>
        </div>
    </div>
                                            </div>
                                        </div>

                                        <hr class="my-4">

                                        <!-- 4. Group Mapping Section -->
                                        <div class="mb-4">
                                            <h6 class="mo_ldap_heading mb-3 fs-4">
                                                <i class="fas fa-users mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_GROUP_MAPPING'); ?>
                                            </h6>
                                            
                                            <?php
                                                // Get Group Mapping variables
    $moLdapServerConfig = new MoLdapConstants;
    $mapping_value_default = $moLdapServerConfig->getMappingValueDefault();
    $enable_role_mapping = $moLdapServerConfig->getEnableRoleMapping();
    $groups = MoLdapUtility::mo_ldap_get_joomla_groups();
                                            ?>

                                            <form action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapSaveRolemapping'); ?>"
                                                  method="post" name="adminForm">
                                                <div class="mo_boot_row g-3 mb-3">
                                                    <div class="mo_boot_col-md-12">
                    <div class="form-check form-switch">
                                                            <input id="enable_role_mapping" class="form-check-input"
                                                                   type="checkbox"
                                                                   name="enable_role_mapping"
                                                                   value="1" <?php if ($enable_role_mapping == 1) echo "checked"; ?>>
                                                            <label class="form-check-label fw-bold"
                                                                   for="enable_role_mapping">
                                                                <?php echo Text::_('COM_MINIORANGE_ENABLE_GROUP_MAPPING'); ?>
                                                            </label>
                    </div>
                </div>
                                                    <div class="mo_boot_col-md-12">
                    <div class="form-check form-switch">
                                                            <input type="checkbox"
                                                                   class="form-check-input mo_ldap_disabled_input"
                                                                   name="disable_update_existing_users_role"
                                                                   value="1" disabled>
                                                            <label class="form-check-label"
                                                                   for="disable_update_existing_users_role">
                                                                <?php echo Text::_('COM_MINIORANGE_NO_UPDATE_EXISTING_USER'); ?>
                                                            </label>
                                                            <a href="#" class="mo_ldap_premium"
                                                               onclick="mo_ldap_upgrade();">
                                                                <sup><img class="crown_img_small mo_boot_ml-2"
                                                                          src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp"></sup>
                                                            </a>
                    </div>
                </div>
                                                    <div class="mo_boot_col-md-12">
                    <div class="form-check form-switch">
                                                            <input type="checkbox"
                                                                   class="form-check-input mo_ldap_disabled_input"
                                                                   name="map_super_users" value="1" disabled>
                                                            <label class="form-check-label" for="map_super_users">
                                                                <?php echo Text::_('COM_MINIORANGE_MAP_SUPER_USERS'); ?>
                                                            </label>
                                                            <a href="#" class="mo_ldap_premium"
                                                               onclick="mo_ldap_upgrade();">
                                                                <sup><img class="crown_img_small mo_boot_ml-2"
                                                                          src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp"></sup>
                                                            </a>
                    </div>
                </div>
                        </div>

                                                <div class="mo_boot_row g-3 mb-3">
                                                    <div class="mo_boot_col-md-4">
                                                        <label for="default_group_mapping"
                                                               class="form-label fw-bold">
                                                            <?php echo Text::_('COM_MINIORANGE_SELECT_DEFAULT_GROUPS'); ?>
                                                        </label>
                                                    </div>
                                                    <div class="mo_boot_col-md-6">
                                                        <select class="form-select" name="mapping_value_default"
                                                                id="default_group_mapping">
                                <?php
                                foreach ($groups as $group) {
                                    if (!in_array($group[4], ['Super Users'])) {
                                                                        if ($mapping_value_default == $group[0]) echo '<option selected="selected" value="' . $group[0] . '">' . $group[4] . '</option>'; else
                                                                            echo '<option value="' . $group[0] . '">' . $group[4] . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                                                <div class="text-center mt-3">
                                                    <button type="submit" class="mo_boot_btn mo_boot_btn-primary">
                                                        <i class="fas fa-save mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_SAVE_GROUP_MAPPING'); ?>
                                                    </button>
                                                </div>
                                            </form>
                </div>

                                        <hr class="my-4">

                                        <!-- 5. Custom Group Mapping Section -->
                                        <div class="mb-4">
                                            <h6 class="mo_ldap_sub_heading mb-3 fs-4">
                                                <i class="fas fa-users-cog mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_CUSTOM_GROUP_MAPPING'); ?>
                                                <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                                                    <sup>
                                                        <img class="crown_img_small mo_boot_ml-2"
                                                             src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                                                    </sup>
                                                </a>
                                            </h6>

                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle mo_boot_me-2"></i>
                                                <?php echo Text::_('COM_MINIORANGE_GROUP_MAPPING_NOTE'); ?>
                    </div>

                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mo_boot_row g-3">
                                                        <div class="mo_boot_col-md-4">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_LDAP_GROUP'); ?></label>
                </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_JOOMLA_GROUP'); ?></label>
                                                        </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <label class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_ACTION'); ?></label>
                                                        </div>
                                                    </div>

                                                    <!-- Sample Group Mappings -->
                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-4">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_LDAP_GROUP'); ?></option>
                                                                <option>
                                                                    CN=Administrators,CN=Builtin,DC=example,DC=com
                                                                </option>
                                                                <option>CN=Users,CN=Builtin,DC=example,DC=com
                                                                </option>
                                                                <option>CN=Power
                                                                    Users,CN=Builtin,DC=example,DC=com
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_JOOMLA_GROUP'); ?></option>
                                                                <?php foreach ($groups as $group): ?>
                                                                    <?php if (!in_array($group[4], ['Super Users'])): ?>
                                                                        <option value="<?php echo $group[0]; ?>"><?php echo $group[4]; ?></option>
                                                                    <?php endif; ?>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <button type="button" disabled
                                                                    class="mo_boot_btn mo_boot_btn-outline-danger mo_boot_btn-sm">
                                                                <i class="fas fa-trash mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_REMOVE_GROUP_MAPPING'); ?>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="mo_boot_row g-3 mb-3">
                                                        <div class="mo_boot_col-md-4">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_LDAP_GROUP'); ?></option>
                                                                <option>CN=Managers,OU=Groups,DC=example,DC=com
                                                                </option>
                                                                <option>CN=Developers,OU=Groups,DC=example,DC=com
                                                                </option>
                                                                <option>CN=Support,OU=Groups,DC=example,DC=com
                                                                </option>
                                                            </select>
                </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <select class="form-select mo_ldap_disabled_input"
                                                                    disabled>
                                                                <option><?php echo Text::_('COM_MINIORANGE_SELECT_JOOMLA_GROUP'); ?></option>
                                                                <?php foreach ($groups as $group): ?>
                                                                    <?php if (!in_array($group[4], ['Super Users'])): ?>
                                                                        <option value="<?php echo $group[0]; ?>"><?php echo $group[4]; ?></option>
                                                                    <?php endif; ?>
                                                                <?php endforeach; ?>
                                                            </select>
                        </div>
                                                        <div class="mo_boot_col-md-4">
                                                            <button type="button" disabled
                                                                    class="mo_boot_btn mo_boot_btn-outline-danger mo_boot_btn-sm">
                                                                <i class="fas fa-trash mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_REMOVE_GROUP_MAPPING'); ?>
                                                            </button>
                        </div>
                    </div>

                                                    <div class="text-center mt-3">
                                                        <button type="button" disabled
                                                                class="mo_boot_btn mo_boot_btn-outline-warning mo_boot_btn-sm">
                                                            <i class="fas fa-plus mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_ADD_GROUP_MAPPING'); ?>
                                                        </button>
                        </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Details Sidebar -->
                            <div class="mo_boot_col-sm-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0 fs-4">
                                            <i class="fas fa-user-circle mo_boot_me-2"></i>
                                            <?php echo Text::_('COM_MINIORANGE_USER_DETAILS'); ?>
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php if ($UserName == "JOHN DOE"): ?>
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle mo_boot_me-2"></i>
                                                <?php echo Text::_("COM_MINIORANGE_LDAP_GET_USER_DETAILS_1") . '<strong><em>' . Text::_("COM_MINIORANGE_LDAP_GET_USER_DETAILS_2") . '</em></strong>'; ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="mb-3">
                                            <strong><?php echo Text::_('COM_MINIORANGE_LDAP_USERNAME'); ?>:</strong>
                                            <span class="text-primary"><?php echo htmlspecialchars($UserName); ?></span>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead>
                                                <tr>
                                                    <th><?php echo Text::_('COM_MINIORANGE_ATTRIBUTE_NAME'); ?></th>
                                                    <th><?php echo Text::_('COM_MINIORANGE_ATTRIBUTE_VALUE'); ?></th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                <?php
                                                    error_reporting(E_ERROR | E_PARSE);
                                                    foreach ($ActiveDirectoryUserAttributes as $mo_ldap_attribute => $mo_ldap_key):
                                                        if ($mo_ldap_attribute != 'memberOf'):
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?php echo $mo_ldap_attribute; ?></strong>
                                                                </td>
                                                                <td><?php print_r($mo_ldap_key) ?></td>
                                                            </tr>
                                                        <?php
                                                        else:
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?php echo $mo_ldap_attribute; ?></strong>
                                                                </td>
                                                                <td>
                                                                    <?php if ($mo_ldap_key != "not available") foreach ($mo_ldap_key as $mo_ldap_keyname => $mo_ldap_keyvalue): ?>
                                                                        <div class="mb-1">
                                                                            <strong><?php echo $mo_ldap_keyname; ?>
                                                                                :</strong> <?php echo $mo_ldap_keyvalue; ?>
                        </div>
                                                                    <?php endforeach; ?>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                        endif;
                                                    endforeach;
                                                ?>
                                                </tbody>
                                            </table>
                    </div>
                </div>
                        </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
* Renders the NTLM SSO configuration section.
*/
function moLdapNtlmSso()
{
    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <h3 class="mo_ldap_heading">
                    <?php echo Text::_('COM_MINIORANGE_NTLM_SSO_TITLE'); ?>
                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                        <sup>
                            <img class="crown_img_small mo_boot_ml-2"
                                 src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                        </sup>
                    </a>
                </h3>
            </div>

            <!-- NTLM SSO Feature Card -->
            <div class="mo_boot_col-sm-12">
                <div class="card">

                    <div class="card-body">
                        <div class="mo_boot_row align-items-center">
                            <div class="mo_boot_col-sm-8">
                                <p>
                                    <?php echo Text::_('COM_MINIORANGE_NTLM_SSO_DETAILED_DESCRIPTION'); ?>
                                </p>
                                <ul class="list-unstyled">
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_NTLM_SSO_AUTOLOGIN'); ?>
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_NTLM_SSO_REMOTE_LOGIN'); ?>
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_NTLM_SSO_IWA_GUIDE'); ?>
                                    </li>
                                </ul>
                            </div>
                            <div class="mo_boot_col-sm-4 text-center">
                                <img src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/ADD-ON/auto-login.png"
                                     alt="NTLM SSO Illustration" class="img-fluid"
                                     style="max-width: 320px; margin-top: 12px;">
                            </div>
                        </div>

                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between flex-wrap w-100"
                                 style="min-height: 38px;">
                                <h6 class="mo_ldap_sub_heading mb-0 pb-1 fs-4">
                                    <?php echo Text::_('COM_MINIORANGE_NTLM_SSO_CONFIGURATION'); ?>
                                </h6>

                                <div class="d-flex gap-2 ms-auto">
                                    <button type="button"
                                            onclick="window.open('https://plugins.miniorange.com/joomla-ntlm-sso-for-apache-on-windows', '_blank')"
                                            class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm">
                                        <?php echo Text::_('COM_MINIORANGE_NTLM_WHAT_IS_GUIDE')?>
                                    </button>
                                    <button type="button"
                                            onclick="window.open('https://developers.miniorange.com/docs/joomla_ldap/ntlm-authentication', '_blank')"
                                            class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm">
                                        <?php echo Text::_('COM_MINIORANGE_SETUP_GUIDE'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>


                        <form>
                            <div class="mo_boot_row g-3 mb-4">
                                <div class="mo_boot_col-md-12">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input mo_ldap_disabled_input"
                                               id="enable_ntlm_kerberos" name="enable_ntlm_kerberos" disabled>
                                        <label class="form-check-label fw-bold" for="enable_ntlm_kerberos">
                                            <?php echo Text::_('COM_MINIORANGE_ENABLE_NTLM_KERBEROS_LOGIN'); ?>
                                        </label>
                                    </div>
                                    <div class="alert alert-warning mt-2">
                                        <i class="fas fa-exclamation-triangle mo_boot_me-2"></i>
                                        <strong><?php echo Text::_('COM_MINIORANGE_NTLM_SSO_NOTE'); ?></strong>
                                    </div>
                                </div>

                                <div class="mo_boot_col-md-6">
                                    <label for="ntlm_server_variable" class="form-label fw-bold">
                                        <?php echo Text::_('COM_MINIORANGE_NTLM_SERVER_VARIABLE'); ?>
                                    </label>
                                    <input type="text" class="form-control mo_ldap_disabled_input"
                                           id="ntlm_server_variable"
                                           name="ntlm_server_variable" value="REMOTE_USER" disabled>
                                    <small class="form-text text-muted">
                                        <?php echo Text::_('COM_MINIORANGE_NTLM_SERVER_VARIABLE_DESC'); ?>
                                    </small>
                                </div>

                                <div class="mo_boot_col-md-6">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" class="form-check-input mo_ldap_disabled_input"
                                               id="strip_domain" name="strip_domain" disabled>
                                        <label class="form-check-label" for="strip_domain">
                                            <?php echo Text::_('COM_MINIORANGE_NTLM_STRIP_DOMAIN'); ?>
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        <?php echo Text::_('COM_MINIORANGE_NTLM_STRIP_DOMAIN_DESC'); ?>
                                    </small>
                                </div>

                                <div class="mo_boot_col-12 text-center mt-4">
                                    <button type="submit" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2" disabled>
                                        <i class="fas fa-save mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_SAVE_NTLM_SETTINGS'); ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upgrade Notice -->
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <div class="alert alert-warning text-center">
                    <h5>
                        <i class="fas fa-crown mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_UPGRADE_TO_ACCESS_NTLM'); ?>
                    </h5>
                    <p class="mb-3"><?php echo Text::_('COM_MINIORANGE_NTLM_UPGRADE_MESSAGE'); ?></p>
                    <button type="button"
                            onclick="window.open('https://portal.miniorange.com/initializePayment?requestOrigin=joomla_ldap_premium_plan', '_blank')"
                            class="mo_boot_btn mo_boot_btn-warning">
                        <i class="fas fa-arrow-up mo_boot_me-2"></i>
                        <?php echo Text::_('COM_MINIORANGE_UPGRADE_NOW'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function moLdapLicensingPlan(){

    $useremail = MoLdapUtility::moLdapFetchData('#__miniorange_ldap_customer',array('id'=>'1'),'loadAssoc')	;
    if (isset($useremail)) $user_email = $useremail['email'];
    else $user_email = "xyz";
    $circle_icon = '
        <svg class="min-w-[8px] min-h-[8px]" width="8" height="8" viewBox="0 0 18 18" fill="none">
            <circle id="a89fc99c6ce659f06983e2283c1865f1" cx="9" cy="9" r="7" stroke="rgb(99 102 241)" stroke-width="4"></circle>
        </svg>
    ';
    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <div id="mo_ldap_liciensing_table_wrapper">
                    <h2 class="mo_ldap_heading" id="mo_ldap_target_license"><?php echo Text::_('COM_MINIORANGE_FEATURE_COMPARISON');?></h2>
                </div>
                <br>

                <div id="mo_ldap_pricing_page" class="mo_ldap_pricing_page mo_boot_my-2">
                    <div class="mo_ldap_pricing_snippet_grid">
                        <div class="mo_ldap_pricing_card" >
                            <h5><?php echo Text::_('COM_MINIORANGE_FEATURE_COMPARISION_FREE_PLAN');?></h5>
                            <h1>$0</h1>
                            <ul class="mo_boot_mt-mo-4 grow" >
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC2');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC3');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC4');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC7');?></span></li>
                            </ul>
                            <a class="mo-button primary" target="_blank" href="https://extensions.joomla.org/extension/access-a-security/ldap-integration-with-active-directory-and-openldap-ntlm-kerberos-login/"><?php echo Text::_('COM_MINIORANGE_LDAP_CURRENT_PLAN');?></a>
                        </div>

                        <div class="mo_ldap_pricing_card">
                            <h5><?php echo Text::_('COM_MINIORANGE_FEATURE_COMPARISION_BASIC_PLAN');?></h5>
                            <div class="mo-price-container">
                                <p><?php echo Text::_('COM_MINIORANGE_LDAP_PER_YEAR');?></p>
                                <h1>$149<span class="mo_ldap_price_heading"><i><?php echo Text::_('COM_MINIORANGE_LDAP_INSTANCE');?></i></span></h1>
                            </div>
                            <p class="font-weight-bold"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_USERS');?></p>
                            <ul class="mo_boot_mt-mo-4 grow" >
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_BASIC_PLAN_DESC1');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_BASIC_PLAN_DESC2');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_BASIC_PLAN_DESC3');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC5');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_FREE_PLAN_DESC6');?></span></li>
                            </ul>
                            <a class="mo-button primary" target="_blank" href="https://portal.miniorange.com/initializepayment?requestOrigin=joomla_ldap_basic_plan"><?php echo Text::_('COM_MINIORANGE_LDAP_UPGRADE_NOW');?></a>
                        </div>

                        <div class="mo_ldap_pricing_card premium">
                            <h5><?php echo Text::_('COM_MINIORANGE_FEATURE_COMPARISION_PREMIUM_PLAN');?></h5>
                            <div class="mo-price-container">
                                <p><?php echo Text::_('COM_MINIORANGE_LDAP_PER_YEAR');?></p>
                                <h1 class="text-white">$449<span class="mo_ldap_price_heading"><i><?php echo Text::_('COM_MINIORANGE_LDAP_INSTANCE');?></i></span></h1>
                            </div>
                            <p class="font-weight-bold"><?php echo Text::_('COM_MINIORANGE_LDAP_BASIC_PLAN_USERS');?></p>
                            <ul class="mo_boot_mt-mo-4 grow" >
                                <li class="mo_ldap_feature_snippet">
                                    <span class="mo_ldap_premium_content">
                                        <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 6C3 4.8 8.33333 2.83333 11 2C12 2 19 5 19 6C19 11 18 15 11 18C2 14.5 3 7.5 3 6Z" fill="white" stroke="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.21 2.98146C11.4396 2.65466 10.5604 2.65466 9.79005 2.98146L5.20871 4.92506C4.12255 5.38585 3.43422 6.40399 3.5005 7.49026C3.66198 10.1364 4.14481 11.9666 5.06269 13.4607C5.98172 14.9566 7.37667 16.1811 9.49324 17.5489C10.402 18.1362 11.6003 18.137 12.5065 17.5499C14.6269 16.1764 16.0112 14.9404 16.9216 13.4422C17.8318 11.9446 18.3072 10.1206 18.4831 7.50512C18.5566 6.41041 17.8665 5.38122 16.7731 4.91735L12.21 2.98146ZM9.2316 1.78208C10.3574 1.30446 11.6426 1.30445 12.7684 1.78208L17.3316 3.71797C18.9069 4.38631 19.9686 5.90183 19.8552 7.58915C19.6724 10.3092 19.1695 12.359 18.111 14.1008C17.0528 15.8422 15.4781 17.2112 13.2786 18.636C11.9048 19.5259 10.0953 19.523 8.72239 18.6358C6.53236 17.2205 4.94531 15.8642 3.87659 14.1246C2.80671 12.3831 2.29602 10.3228 2.12783 7.56658C2.02547 5.88909 3.08612 4.38926 4.65027 3.72568L9.2316 1.78208Z" fill="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.2027 7.38112C14.4885 7.61979 14.5174 8.03438 14.2674 8.30714L11.6366 11.177C11.0713 11.7937 10.0976 11.8763 9.42728 11.3644L7.82052 10.1374C7.52403 9.91103 7.47596 9.49806 7.71315 9.21504C7.95035 8.93203 8.38299 8.88614 8.67948 9.11255L10.2862 10.3395C10.382 10.4127 10.5211 10.4009 10.6019 10.3128L13.2326 7.44286C13.4826 7.17009 13.917 7.14246 14.2027 7.38112Z" fill="black"/>
                                        </svg>
                                    </span>
                                    <span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_PREMIUM_PLAN_DESC1');?></span>
                                </li>
                                <li class="mo_ldap_feature_snippet">  <span class="mo_ldap_premium_content" >
                                        <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 6C3 4.8 8.33333 2.83333 11 2C12 2 19 5 19 6C19 11 18 15 11 18C2 14.5 3 7.5 3 6Z" fill="white" stroke="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.21 2.98146C11.4396 2.65466 10.5604 2.65466 9.79005 2.98146L5.20871 4.92506C4.12255 5.38585 3.43422 6.40399 3.5005 7.49026C3.66198 10.1364 4.14481 11.9666 5.06269 13.4607C5.98172 14.9566 7.37667 16.1811 9.49324 17.5489C10.402 18.1362 11.6003 18.137 12.5065 17.5499C14.6269 16.1764 16.0112 14.9404 16.9216 13.4422C17.8318 11.9446 18.3072 10.1206 18.4831 7.50512C18.5566 6.41041 17.8665 5.38122 16.7731 4.91735L12.21 2.98146ZM9.2316 1.78208C10.3574 1.30446 11.6426 1.30445 12.7684 1.78208L17.3316 3.71797C18.9069 4.38631 19.9686 5.90183 19.8552 7.58915C19.6724 10.3092 19.1695 12.359 18.111 14.1008C17.0528 15.8422 15.4781 17.2112 13.2786 18.636C11.9048 19.5259 10.0953 19.523 8.72239 18.6358C6.53236 17.2205 4.94531 15.8642 3.87659 14.1246C2.80671 12.3831 2.29602 10.3228 2.12783 7.56658C2.02547 5.88909 3.08612 4.38926 4.65027 3.72568L9.2316 1.78208Z" fill="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.2027 7.38112C14.4885 7.61979 14.5174 8.03438 14.2674 8.30714L11.6366 11.177C11.0713 11.7937 10.0976 11.8763 9.42728 11.3644L7.82052 10.1374C7.52403 9.91103 7.47596 9.49806 7.71315 9.21504C7.95035 8.93203 8.38299 8.88614 8.67948 9.11255L10.2862 10.3395C10.382 10.4127 10.5211 10.4009 10.6019 10.3128L13.2326 7.44286C13.4826 7.17009 13.917 7.14246 14.2027 7.38112Z" fill="black"/>
                                        </svg>
                                    </span></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_PREMIUM_PLAN_DESC2');?></span></li>
                                <li class="mo_ldap_feature_snippet">  <span class="mo_ldap_premium_content">
                                        <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 6C3 4.8 8.33333 2.83333 11 2C12 2 19 5 19 6C19 11 18 15 11 18C2 14.5 3 7.5 3 6Z" fill="white" stroke="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.21 2.98146C11.4396 2.65466 10.5604 2.65466 9.79005 2.98146L5.20871 4.92506C4.12255 5.38585 3.43422 6.40399 3.5005 7.49026C3.66198 10.1364 4.14481 11.9666 5.06269 13.4607C5.98172 14.9566 7.37667 16.1811 9.49324 17.5489C10.402 18.1362 11.6003 18.137 12.5065 17.5499C14.6269 16.1764 16.0112 14.9404 16.9216 13.4422C17.8318 11.9446 18.3072 10.1206 18.4831 7.50512C18.5566 6.41041 17.8665 5.38122 16.7731 4.91735L12.21 2.98146ZM9.2316 1.78208C10.3574 1.30446 11.6426 1.30445 12.7684 1.78208L17.3316 3.71797C18.9069 4.38631 19.9686 5.90183 19.8552 7.58915C19.6724 10.3092 19.1695 12.359 18.111 14.1008C17.0528 15.8422 15.4781 17.2112 13.2786 18.636C11.9048 19.5259 10.0953 19.523 8.72239 18.6358C6.53236 17.2205 4.94531 15.8642 3.87659 14.1246C2.80671 12.3831 2.29602 10.3228 2.12783 7.56658C2.02547 5.88909 3.08612 4.38926 4.65027 3.72568L9.2316 1.78208Z" fill="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.2027 7.38112C14.4885 7.61979 14.5174 8.03438 14.2674 8.30714L11.6366 11.177C11.0713 11.7937 10.0976 11.8763 9.42728 11.3644L7.82052 10.1374C7.52403 9.91103 7.47596 9.49806 7.71315 9.21504C7.95035 8.93203 8.38299 8.88614 8.67948 9.11255L10.2862 10.3395C10.382 10.4127 10.5211 10.4009 10.6019 10.3128L13.2326 7.44286C13.4826 7.17009 13.917 7.14246 14.2027 7.38112Z" fill="black"/>
                                        </svg>
                                    </span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_PREMIUM_PLAN_DESC3');?></span></li>
                                <li class="mo_ldap_feature_snippet">  <span class="mo_ldap_premium_content" >
                                        <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 6C3 4.8 8.33333 2.83333 11 2C12 2 19 5 19 6C19 11 18 15 11 18C2 14.5 3 7.5 3 6Z" fill="white" stroke="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.21 2.98146C11.4396 2.65466 10.5604 2.65466 9.79005 2.98146L5.20871 4.92506C4.12255 5.38585 3.43422 6.40399 3.5005 7.49026C3.66198 10.1364 4.14481 11.9666 5.06269 13.4607C5.98172 14.9566 7.37667 16.1811 9.49324 17.5489C10.402 18.1362 11.6003 18.137 12.5065 17.5499C14.6269 16.1764 16.0112 14.9404 16.9216 13.4422C17.8318 11.9446 18.3072 10.1206 18.4831 7.50512C18.5566 6.41041 17.8665 5.38122 16.7731 4.91735L12.21 2.98146ZM9.2316 1.78208C10.3574 1.30446 11.6426 1.30445 12.7684 1.78208L17.3316 3.71797C18.9069 4.38631 19.9686 5.90183 19.8552 7.58915C19.6724 10.3092 19.1695 12.359 18.111 14.1008C17.0528 15.8422 15.4781 17.2112 13.2786 18.636C11.9048 19.5259 10.0953 19.523 8.72239 18.6358C6.53236 17.2205 4.94531 15.8642 3.87659 14.1246C2.80671 12.3831 2.29602 10.3228 2.12783 7.56658C2.02547 5.88909 3.08612 4.38926 4.65027 3.72568L9.2316 1.78208Z" fill="white"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.2027 7.38112C14.4885 7.61979 14.5174 8.03438 14.2674 8.30714L11.6366 11.177C11.0713 11.7937 10.0976 11.8763 9.42728 11.3644L7.82052 10.1374C7.52403 9.91103 7.47596 9.49806 7.71315 9.21504C7.95035 8.93203 8.38299 8.88614 8.67948 9.11255L10.2862 10.3395C10.382 10.4127 10.5211 10.4009 10.6019 10.3128L13.2326 7.44286C13.4826 7.17009 13.917 7.14246 14.2027 7.38112Z" fill="black"/>
                                        </svg>
                                    </span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_PREMIUM_PLAN_DESC4');?></span></li>
                            </ul>
                            <a class="mo-button premium" target="_blank" href="https://portal.miniorange.com/initializePayment?requestOrigin=joomla_ldap_premium_plan"><?php echo Text::_('COM_MINIORANGE_LDAP_UPGRADE_NOW');?></a>
                        </div>

                        <div class="mo_ldap_pricing_card">
                            <h5><?php echo Text::_('COM_MINIORANGE_FEATURE_COMPARISION_ENTERPRISE_PLAN');?></h5>
                            <div class="mo-price-container">
                                <p><?php echo Text::_('COM_MINIORANGE_LDAP_PER_YEAR');?></p>
                                <h1>$649<span class="mo_ldap_price_heading"><i><?php echo Text::_('COM_MINIORANGE_LDAP_INSTANCE');?></i></span></h1>
                            </div>
                            <p class="font-weight-bold"><?php echo Text::_('COM_MINIORANGE_LDAP_PREMIUM_PLAN_USERS');?></p>
                            <ul class="mo_boot_mt-mo-4 grow">
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC1');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC2');?></span></li>
                                <li class="mo_ldap_feature_snippet"><span><?php echo $circle_icon;?></span><span class="mo_ldap_price_content"><?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC3');?></span>
                                    <ul>
                                        <li class="mo_boot_mx-4 mo_ldap_price_content"><span class="mo_ldap_premium_content">-</span> <?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC4');?></li>
                                        <li class="mo_boot_mx-4 mo_ldap_price_content"><span class="mo_ldap_premium_content mo_ldap_price_content">-</span><?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC5');?></li>
                                        <li class="mo_boot_mx-4 mo_ldap_price_content"><span class="mo_ldap_premium_content mo_ldap_price_content">-</span><?php echo Text::_('COM_MINIORANGE_LDAP_EXCLUSIVE_PLAN_DESC6');?></li>
                                    </ul>
                                </li>
                            </ul>
                            <a class="mo-button primary" target="_blank" href="https://portal.miniorange.com/initializePayment?requestOrigin=joomla_ldap_enterprise_plan"><?php echo Text::_('COM_MINIORANGE_LDAP_UPGRADE_NOW');?></a>
                        </div>
                    </div>
                </div>

                <div class="mo_boot_my-4">
                    <h2 class="mo_ldap_sub_heading mo_boot_my-4 mo_boot_mx-4"><?php echo Text::_('COM_MINIORANGE_UPGRADE_TO_PREMIUM');?></h2>
                    <section id="mo_ldap_section-steps" >
                        <div class="mo_boot_col-sm-12 mo_boot_row ">
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step" class="pl-4">
                                <div class="pt-1"><strong>1</strong></div>
                                <p><?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP1');?></p>
                            </div>
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step">
                                <div class="pt-1"><strong>4</strong></div>
                                <p><?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP4');?></p>
                            </div>
                        </div>

                        <div class="mo_boot_col-sm-12 mo_boot_row">
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step" class="pl-4">
                                <div class="pt-1"><strong>2</strong></div>
                                <p> <?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP2');?></p>
                            </div>
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step">
                                <div class="pt-1"><strong>5</strong></div>
                                <p><?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP5');?> </p>
                            </div>
                        </div>

                        <div class="mo_boot_col-sm-12 mo_boot_row ">
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step" class="pl-4">
                                <div class="pt-1"><strong>3</strong></div>
                                <p><?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP3');?></p>
                            </div>
                            <div class="mo_boot_col-sm-6 mo_ldap_works-step">
                                <div class="pt-1"><strong>6</strong></div>
                                <p><?php echo Text::_('COM_MINIORANGE_UPGRADE_STEP6');?></p>
                            </div>
                        </div>
                    </section>
                </div>

                <h2 class="mo_ldap_sub_heading mo_boot_mx-4 mo_boot_my-2"><?php echo Text::_('COM_MINIORANGE_LDAP_FAQ');?></h2>
                <div class="mo_boot_mx-4">
                    <div class="mo_boot_row">
                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ1');?></h3>
                            <div class="mo_ldap_faq_body">
                                <p><?php echo Text::_('COM_MINIORANGE_FAQ1_DETAILS');?></p>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>

                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ2');?></h3>
                            <div class="mo_ldap_faq_body">
                                <p><?php echo Text::_('COM_MINIORANGE_FAQ2_DETAILS');?></p>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>
                    </div>
                    <div class="mo_boot_row">
                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ3');?></h3>
                            <div class="mo_ldap_faq_body">
                                <p><?php echo Text::_('COM_MINIORANGE_FAQ3_DETAILS');?></p>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>

                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ4');?></h3>
                            <div class="mo_ldap_faq_body">
                                <p><?php echo Text::_('COM_MINIORANGE_FAQ4_DETAILS');?></p>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>
                    </div>
                    <div class="mo_boot_row">
                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ5');?></h3>
                            <div class="mo_ldap_faq_body">
                                <p><?php echo Text::_('COM_MINIORANGE_FAQ5_DETAILS');?></p>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>
                        <div class="mo_boot_col-sm-6">
                            <h3 class="mo_ldap_faq_page"><?php echo Text::_('COM_MINIORANGE_FAQ6');?></h3>
                            <div class="mo_ldap_faq_body">
                                <?php echo Text::_('COM_MINIORANGE_REFUND_POLICY');?>
                            </div>
                            <hr class="mo_ldap_hr_line">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function moLoggers(): void
{
    $moLdapServerConfig = new MoLdapConstants;
    $enable_Loggers = $moLdapServerConfig->getEnableLoggers();
    $list = MoLdapLogger::getAllLogs();

// Pagination Logic
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
    $total_logs = count($list);
    $total_pages = ceil($total_logs / $limit);
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $current_page = max(1, min($total_pages, $current_page));
    $start_index = ($current_page - 1) * $limit;

// Slice the logs for the current page
    $paginated_logs = array_slice($list, $start_index, $limit);
    
    // Calculate statistics
    $error_count = 0;
    $warning_count = 0;
    $info_count = 0;
    foreach ($list as $log) {
        $level = strtolower($log->log_level);
        switch ($level) {
            case 'error':
            case 'err':
                $error_count++;
                break;
            case 'warning':
            case 'warn':
                $warning_count++;
                break;
            case 'info':
                $info_count++;
                break;
        }
    }
    ?>
    <div class="container-fluid mo_boot_m-0 mo_boot_p-0">
        <div id="mo_ldap_server_config_wrapper" class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12">
                <div class="mo_boot_row" id="mo_ldap_server_configuration">
                    <div class="mo_boot_col-sm-12 mo_boot_row mo_boot_py-4">
                        <h3 class="mo_ldap_heading mo_boot_col-sm-5">
                            <?php echo Text::_('COM_MINIORANGE_LOGGER_TITLE'); ?>
                        </h3>
                        
                        <!-- Logger Control Section -->
                        <div class="mo_boot_col-sm-12 mo_boot_mt-3 mo_boot_mb-4">
                            <div class="mo_boot_row align-items-start">
                                <div class="mo_boot_col-sm-11">
                                    <h6 class="mb-2">
                                        <?php echo Text::_('COM_MINIORANGE_ENABLE_LOGGERS'); ?>
                                    </h6>
                                    <p class="text-muted mb-0 small">
                                        <?php echo Text::_('COM_MINIOARNGE_ENABLE_LOGGER_DETAILS_INFO'); ?>
                            </p>
                        </div>
                                <div class="mo_boot_col-sm-1">
                                    <form method="post" action="index.php?option=com_miniorange_dirsync&task=accountsetup.toggleLogger" id="logger-toggle-form">
                                        <div class="form-check form-switch d-flex align-items-center">
                                <input type="checkbox"
                                                   class="form-check-input me-1"
                                       id="mo_ldap_logger_toggle"
                                                   name="mo_ldap_logger_toggle"
                                                   value="1"
                                                <?php if ($enable_Loggers == 1) echo 'checked'; ?>
                                                   onchange="this.form.submit()">
                                            <label class="form-check-label fw-bold small" for="mo_ldap_logger_toggle">
                                                <?php echo $enable_Loggers ? 'Enabled' : 'Disabled'; ?>
                                            </label>
                                        </div>
                                        <?php echo JHtml::_('form.token'); ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!$enable_Loggers): ?>
                            <!-- Logger Disabled Warning -->
                            <div class="mo_boot_col-sm-12">
                                <div class="mo_boot_alert mo_boot_alert-warning w-100" role="alert">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-exclamation-triangle text-warning me-3 fs-4 mt-1"></i>
                                        <div>
                                            <h6 class="alert-heading mb-1"><?php echo Text::_('COM_MINIORANGE_LOGGER_DISABLED_TITLE'); ?></h6>
                                            <p class="mb-0"><?php echo Text::_('COM_MINIORANGE_LOGGER_DISABLED_MESSAGE'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Logs Management Section -->
                            <div class="mo_boot_col-sm-12">
                                <div class="mo_boot_row">
                                    <div class="mo_boot_col-sm-12">
                                        <!-- All Controls in One Line -->
                                        <div class="mo_boot_row align-items-end mo_boot_mb-4">
                                            <!-- Pagination Limit -->
                                            <div class="mo_boot_col-sm-2">
                                                <label for="limit" class="form-label fw-bold small mb-1">
                                                    <i class="fas fa-list-ol me-1"></i>
                                                    <?php echo Text::_('COM_MINIORANGE_DIRSYNC_SELECT_LOGGERS_PER_PAGE'); ?>
                                                </label>
                                                <select class="mo-form-control form-control-sm" name="limit" id="limit" onchange="updateLoggerLimit()">
                                                    <option value="10" <?php echo ($limit == 10) ? 'selected' : ''; ?>>10</option>
                                                    <option value="25" <?php echo ($limit == 25) ? 'selected' : ''; ?>>25</option>
                                                    <option value="50" <?php echo ($limit == 50) ? 'selected' : ''; ?>>50</option>
                                                    <option value="100" <?php echo ($limit == 100) ? 'selected' : ''; ?>>100</option>
                                                    <option value="all" <?php echo ($limit == 'all') ? 'selected' : ''; ?>>All</option>
                                        </select>
                                            </div>
                                            
                                            <!-- Search -->
                                            <div class="mo_boot_col-sm-4">
                                                <label for="search" class="form-label fw-bold small mb-1">
                                                    <i class="fas fa-search me-1"></i>
                                                    <?php echo Text::_('COM_MINIORANGE_DIRSYNC_SEARCH'); ?>
                                                </label>
                                                <input type="text"
                                                       id="search"
                                                       class="mo-form-control form-control-sm"
                                                       placeholder="Search logs..."
                                                       onkeyup="filterLoggerEntries()">
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="mo_boot_col-sm-6">
                                                <div class="d-flex gap-2 justify-content-end">
                                                    <form method="post" action="index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.resetLogs" class="d-inline">
                                                        <button type="submit" class="mo_boot_btn mo_boot_btn-danger mo_boot_btn-sm">
                                                            <i class="fas fa-trash-alt me-1"></i>
                                                    <?php echo Text::_('COM_MINIORANGE_LOGGER_RESET_BUTTON'); ?>
                                                </button>
                                                <?php echo JHtml::_('form.token'); ?>
                                            </form>

                                                    <a href="index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=moLoggers" class="mo_boot_btn mo_boot_btn-primary mo_boot_btn-sm">
                                                        <i class="fas fa-sync-alt me-1"></i>
                                                <?php echo Text::_('COM_MINIORANGE_LOGGER_REFRESH_BUTTON'); ?>
                                            </a>

                                                    <a href="index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.downloadLogs" class="mo_boot_btn mo_boot_btn-success mo_boot_btn-sm">
                                                        <i class="fas fa-download me-1"></i>
                                                <?php echo Text::_('COM_MINIORANGE_LOGGER_DOWNLOAD_BUTTON'); ?>
                                            </a>
                                        </div>
                                    </div>
                                        </div>

                                    <!-- Logs Table -->
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped border">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" style="width: 15%;">
                                                            <i class="fas fa-calendar-alt me-1"></i>
                                                            <?php echo Text::_('COM_MINIORANGE_LOGGER_DATE'); ?>
                                                        </th>
                                                        <th class="text-center" style="width: 10%;">
                                                            <i class="fas fa-layer-group me-1"></i>
                                                            <?php echo Text::_('COM_MINIORANGE_LOGGER_LEVEL'); ?>
                                                        </th>
                                                        <th class="text-center" style="width: 15%;">
                                                            <i class="fas fa-hashtag me-1"></i>
                                                            <?php echo Text::_('COM_MINIORANGE_LOGGER_CODE'); ?>
                                                        </th>
                                                        <th class="text-center" style="width: 60%;">
                                                            <i class="fas fa-comment-alt me-1"></i>
                                                            <?php echo Text::_('COM_MINIORANGE_LOGGER_MESSAGE'); ?>
                                                        </th>
                                            </tr>
                                            </thead>
                                                <tbody id="logger_results">
                                            <?php if (empty($paginated_logs)): ?>
                                                <tr>
                                                            <td colspan="4" class="text-center mo_boot_py-5">
                                                                <div class="text-muted">
                                                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                                                    <h6><?php echo Text::_('COM_MINIORANGE_LOGGER_NO_LOGS'); ?></h6>
                                                                    <p class="small">No activity logs found. Logs will appear here once authentication events occur.</p>
                                                                </div>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($paginated_logs as $log): ?>
                                                    <?php
                                                    $logData = json_decode($log->message, true);
                                                    $issue = $logData['issue'] ?? '-';
                                                    $logCode = $logData['code'] ?? '-';
                                                    $logLevel = strtolower(htmlspecialchars($log->log_level));
                                                    
                                                    // Badge class logic for Joomla 3 compatibility
                                                    switch ($logLevel) {
                                                        case 'info':
                                                            $badgeClass = 'badge bg-success';
                                                            break;
                                                        case 'warn':
                                                            $badgeClass = 'badge bg-warning text-dark';
                                                            break;
                                                        case 'err':
                                                        case 'error':
                                                            $badgeClass = 'badge bg-danger';
                                                            break;
                                                        default:
                                                            $badgeClass = 'badge bg-secondary';
                                                            break;
                                                    }
                                                    
                                                    // Icon class logic for Joomla 3 compatibility
                                                    switch ($logLevel) {
                                                        case 'info':
                                                            $iconClass = 'fas fa-info-circle text-success';
                                                            break;
                                                        case 'warn':
                                                            $iconClass = 'fas fa-exclamation-triangle text-warning';
                                                            break;
                                                        case 'err':
                                                        case 'error':
                                                            $iconClass = 'fas fa-times-circle text-danger';
                                                            break;
                                                        default:
                                                            $iconClass = 'fas fa-circle text-secondary';
                                                            break;
                                                    }
                                                    ?>
                                                    <tr>
                                                                <td class="text-center align-middle">
                                                                    <div class="d-flex flex-column align-items-center">
                                                                        <i class="far fa-clock text-muted mb-1"></i>
                                                                        <small class="text-muted">
                                                                            <?php echo date('M j, Y', strtotime($log->timestamp)); ?>
                                                                        </small>
                                                                        <small class="text-muted">
                                                                            <?php echo date('g:i A', strtotime($log->timestamp)); ?>
                                                                        </small>
                                                                    </div>
                                                        </td>
                                                                <td class="text-center align-middle">
                                                                    <span class="<?php echo $badgeClass; ?> fs-6">
                                                                        <i class="<?php echo $iconClass; ?> me-1"></i>
                                                                        <?php echo strtoupper(htmlspecialchars($log->log_level)); ?>
                                                </span>
                                                        </td>
                                                                <td class="text-center align-middle">
                                                                    <code class="bg-light mo_boot_px-2 mo_boot_py-1 rounded text-primary fw-bold">
                                                            <?php echo htmlspecialchars($logCode); ?>
                                                                    </code>
                                                        </td>
                                                                <td class="align-middle">
                                                                    <div class="d-flex align-items-start">
                                                                        <i class="fas fa-chevron-right text-muted mo_boot_me-2 mt-1"></i>
                                                                        <div class="flex-grow-1">
                                                            <?php echo nl2br(htmlspecialchars($issue)); ?>
                                                                        </div>
                                                                    </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                        
                                        <!-- Pagination -->
                                        <?php if ($total_pages > 1): ?>
                                            <div class="d-flex justify-content-center mt-4">
                                                <nav aria-label="Logs pagination">
                                                    <ul class="pagination pagination-sm">
                                        <?php if ($current_page > 1): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=moLoggers&page=' . ($current_page - 1)); ?>">
                                                                    <i class="fas fa-chevron-left"></i>
                                            </a>
                                                            </li>
                                        <?php endif; ?>
                                        
                                        <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                                                            <li class="page-item <?php echo ($page == $current_page) ? 'active' : ''; ?>">
                                                                <a class="page-link" href="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=moLoggers&page=' . $page); ?>">
                                                <?php echo $page; ?>
                                            </a>
                                                            </li>
                                        <?php endfor; ?>
                                        
                                        <?php if ($current_page < $total_pages): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&tab-panel=moLoggers&page=' . ($current_page + 1)); ?>">
                                                                    <i class="fas fa-chevron-right"></i>
                                            </a>
                                                            </li>
                                        <?php endif; ?>
                                                    </ul>
                                                </nav>
                                    </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" id="logger_list_data" value='<?php echo htmlspecialchars(json_encode($list), ENT_QUOTES, 'UTF-8'); ?>'>
    <?php

}


function moLdapProvisioning()
{
    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <h3 class="mo_ldap_heading">
                    <?php echo Text::_('COM_MINIORANGE_LDAP_PROVISIONING_FEATURES'); ?>
                    <a href="#" class="mo_ldap_premium" onclick="mo_ldap_upgrade();">
                        <sup>
                            <img class="crown_img_small"
                                 src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/crown.webp">
                        </sup>
                    </a>
                </h3>
            </div>

            <!-- Import User Feature -->
            <div class="mo_boot_col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center w-100" style="min-height: 38px;">
                            <h6 class="mo_ldap_sub_heading mb-0">
                                <i class="fas fa-user-plus mo_boot_me-2"></i>
                                <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_FEATURE'); ?>
                            </h6>

                            <div class="ms-auto">
                                <button type="button"
                                        class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm"
                                        style="text-decoration: none;"
                                        onclick="window.open('https://developers.miniorange.com/docs/joomla_ldap/import-export-users', '_blank')">
                                    <?php echo Text::_('COM_MINIORANGE_SETUP_GUIDE'); ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="mo_boot_row align-items-center">
                            <div class="mo_boot_col-sm-8">
                                <p>
                                    <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_DESCRIPTION'); ?>
                                </p>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="text-success">&#10003;</span> <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_FEATURE_1'); ?>
                                    </li>
                                    <li>
                                        <span class="text-success">&#10003;</span> <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_FEATURE_2'); ?>
                                    </li>
                                    <li>
                                        <span class="text-success">&#10003;</span> <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_FEATURE_4'); ?>
                                    </li>
                                </ul>
                            </div>
                            <div class="mo_boot_col-sm-4 text-center">
                                <img src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/ADD-ON/import-users.png"
                                     alt="Import Users Illustration" class="img-fluid"
                                     style="max-width: 320px; margin-top: 12px;">
                            </div>
                        </div>

                        <h5 class="mo_ldap_sub_heading mt-4 mb-3" style="padding-bottom:4px;">
                            <?php echo Text::_('COM_MINIORANGE_IMPORT_USER_CONFIGURATION'); ?>
                        </h5>
                        <form class="mo_boot_row g-3 mb-4">
                            <div class="mo_boot_col-md-3 d-flex align-items-center">
                                <label for="importScope"
                                       class="form-label mb-0 fw-normal w-100"><?php echo Text::_('COM_MINIORANGE_IMPORT_SCOPE'); ?>
                                    :</label>
                            </div>
                            <div class="mo_boot_col-md-9">
                                <select class="form-select" id="importScope" disabled>
                                    <option><?php echo Text::_('COM_MINIORANGE_SELECT_IMPORT_SCOPE'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_ALL_USERS'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_SPECIFIC_OU'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_SPECIFIC_GROUP'); ?></option>
                                </select>
                            </div>
                            <div class="mo_boot_col-md-3 d-flex align-items-center">
                                <label for="importFrequency"
                                       class="form-label mb-0 fw-normal w-100"><?php echo Text::_('COM_MINIORANGE_IMPORT_FREQUENCY'); ?>
                                    :</label>
                            </div>
                            <div class="mo_boot_col-md-9">
                                <select class="form-select" id="importFrequency" disabled>
                                    <option><?php echo Text::_('COM_MINIORANGE_SELECT_FREQUENCY'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_DAILY'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_WEEKLY'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_MONTHLY'); ?></option>
                                </select>
                            </div>
                            <div class="mo_boot_col-md-3 d-flex align-items-center">
                                <label for="defaultUserGroup"
                                       class="form-label mb-0 fw-normal w-100"><?php echo Text::_('COM_MINIORANGE_DEFAULT_USER_GROUP'); ?>
                                    :</label>
                            </div>
                            <div class="mo_boot_col-md-9">
                                <select class="form-select" id="defaultUserGroup" disabled>
                                    <option><?php echo Text::_('COM_MINIORANGE_SELECT_DEFAULT_GROUP'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_REGISTERED'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_AUTHOR'); ?></option>
                                    <option><?php echo Text::_('COM_MINIORANGE_EDITOR'); ?></option>
                                </select>
                            </div>
                            <div class="mo_boot_col-12 text-center mt-4">
                                <button type="button" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2" disabled>
                                    <i class="fas fa-download mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_START_IMPORT'); ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Directory Sync Feature -->
            <div class="mo_boot_col-sm-12 mo_boot_my-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mo_ldap_sub_heading">
                            <i class="fas fa-sync-alt mo_boot_me-2"></i>
                            <?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_FEATURE'); ?>
                        </h4>
                        <button type="button"
                                class="mo_boot_btn mo_boot_btn-secondary mo_boot_btn-sm ms-auto"
                                style="text-decoration: none;"
                                onclick="window.open('https://developers.miniorange.com/docs/joomla_ldap/import-export-users', '_blank')">
                            <?php echo Text::_('COM_MINIORANGE_SETUP_GUIDE'); ?>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="mo_boot_row">
                            <div class="mo_boot_col-sm-8">
                                <p class="text-muted">
                                    <?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_DESCRIPTION'); ?>
                                </p>
                                <ul class="list-unstyled">
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_FEATURE_1'); ?>
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_FEATURE_2'); ?>
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_FEATURE_3'); ?>
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_DIRECTORY_SYNC_FEATURE_4'); ?>
                                    </li>
                                </ul>
                            </div>
                            <div class="mo_boot_col-sm-4 text-center">
                                <img src="<?php echo Uri::base(); ?>/components/com_miniorange_dirsync/assets/images/ADD-ON/user-sync.png"
                                     alt="Directory Sync" class="img-fluid"
                                     style="max-width: 320px;  margin-top: 12px;">
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="createUsersOnLdap" checked disabled>
                            <label class="form-check-label fw-bold" for="createUsersOnLdap">
                                <?php echo Text::_('COM_MINIORANGE_CREATE_USERS_ON_LDAP'); ?>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label for="ldapUserBaseDn"
                                   class="form-label fw-bold"><?php echo Text::_('COM_MINIORANGE_LDAP_ATTRIBUTE_FOR_USER_BASE_DN'); ?>
                                <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ldapUserBaseDn" placeholder="cn" disabled>
                            <small class="form-text text-muted">
                                <?php echo Text::_('COM_MINIORANGE_LDAP_ATTRIBUTE_FOR_USER_BASE_DN_DESC'); ?>
                            </small>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="createUserOnLdap" disabled>
                            <label class="form-check-label" for="updateUserInfoOnLdap">
                                <?php echo Text::_('COM_MINIORANGE_CREATE_USER_ON_LDAP'); ?>
                            </label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="updateUserInfoOnLdap" disabled>
                            <label class="form-check-label" for="updateUserInfoOnLdap">
                                <?php echo Text::_('COM_MINIORANGE_UPDATE_USER_INFO_ON_LDAP'); ?>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="updateUserPasswordOnLdap" disabled>
                            <label class="form-check-label" for="updateUserPasswordOnLdap">
                                <?php echo Text::_('COM_MINIORANGE_UPDATE_USER_PASSWORD_ON_LDAP'); ?>
                            </label>
                        </div>
                        <div class="mb-4 ms-4">
                            <small class="text-muted"><b><?php echo Text::_('COM_MINIORANGE_LDAPS_NOTE'); ?></b></small>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="button" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2" disabled>
                                <?php echo Text::_('COM_MINIORANGE_SAVE_CONFIGURATION'); ?>
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upgrade Notice -->
            <div class="mo_boot_col-sm-12">
                <div class="alert alert-warning text-center">
                    <h5>
                        <i class="fas fa-crown mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_UPGRADE_TO_ACCESS_FEATURES'); ?>
                    </h5>
                    <p class="mb-3"><?php echo Text::_('COM_MINIORANGE_PROVISIONING_FEATURES_UPGRADE_MESSAGE'); ?></p>
                    <button type="button"
                            onclick="window.open('https://portal.miniorange.com/initializePayment?requestOrigin=joomla_ldap_enterprise_plan', '_blank')"
                            class="mo_boot_btn mo_boot_btn-warning">
                        <i class="fas fa-arrow-up mo_boot_me-2"></i>
                        <?php echo Text::_('COM_MINIORANGE_UPGRADE_NOW'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php
}


function moLdapSupportTab(){
    global $license_tab_link;

    $current_user = Factory::getUser();
    $customer_details = MoLdapUtility::moLdapFetchData('#__miniorange_ldap_customer',array('id'=>'1'),'loadAssoc')	;
    $configuration = MoLdapUtility::moLdapFetchData('#__miniorange_dirsync_config',array('id'=>'1'),'loadAssoc');
    $admin_email = isset($customer_details['email']) ? $customer_details['email'] : '';
    if ($admin_email == '') $admin_email = $current_user->email;
    $admin_phone = $customer_details['admin_phone'];
    $strJsonFileContents = file_get_contents(__DIR__.'/../../../assets/json/timezones.json');
    $timezoneJsonArray = json_decode($strJsonFileContents, true);
    $get = Factory::getApplication()->input->get->getArray();

    $type_of_query = isset($get['query_type']) ? $get['query_type'] : "";
    $search_filter = $configuration['search_filter'];

    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_mt-4">
                <h3 class="mo_ldap_heading"><?php echo Text::_('COM_MINIORANGE_SUPPORT_FEATURES');?></h3>
            </div>
            <div class="mo_boot_col-sm-12 mo_boot_mt-2">
                <form id="mo_ldap_contact_us" name="mo_ldap_contact_us" method="post" action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&view=accountsetup&task=accountsetup.moLdapContactUs');?>">
                    <div class="mo_boot_col-sm-12 mo_boot_mt-2">
                        <div class="mo_boot_row mo_boot_mt-2">
                            <div class="mo_boot_col-sm-3 mo_boot_offset-1">
                                <?php echo Text::_('COM_MINIORANGE_EMAIL');?><span class="mo_ldap_color_red">*</span>
                            </div>
                            <div class="mo_boot_col-sm-6">
                                <input type="email" class="mo-form-control" id="mo_ldap_query_email" name="mo_ldap_query_email" value="<?php echo $admin_email; ?>" placeholder="<?php echo Text::_('COM_MINIORANGE_SUPPORT_EMAIL');?>" required />
                            </div>
                        </div>
                        <div class="mo_boot_row mo_boot_mt-2">
                            <div class="mo_boot_col-sm-3 mo_boot_offset-1"> <?php echo Text::_('COM_MINIORANGE_PHONE_NUMBER');?></div>
                            <div class="mo_boot_col-sm-6">
                                <input type="tel" pattern="[\+]\d{11,14}|[\+]\d{1,4}([\s]{0,1})(\d{0}|\d{9,10})" class="mo-form-control" name="mo_ldap_query_phone" id="mo_ldap_query_phone" value="<?php echo $admin_phone; ?>" placeholder="<?php echo Text::_('COM_MINIORANGE_SUPPORT_PHONE');?>"/>
                            </div>
                        </div>

                        <div class="mo_boot_row mo_boot_mt-2">
                            <div class="mo_boot_col-sm-3 mo_boot_offset-1">
                                <?php echo Text::_('COM_MINIORANGE_ISSUE');?>:<span class="mo_ldap_highlight">*</span>
                            </div>
                            <div class="mo_boot_col-sm-6">
                                <select class="mo-form-control mo-form-control-select" name="mo_ldap_setup_call_issue" required>
                                    <option value="" disabled><?php echo Text::_('COM_MINIORANGE_SELECT_ISSUE_TYPE');?></option>
                                    <option id="mo_ldap_sso_setup_issue" <?php if($type_of_query == 'setup_issue') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_SSO_SETUP_ISSUE');?></option>
                                    <option id="mo_ldap_configuration_issues" <?php if($type_of_query == 'configuration') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_CONFIGURATION_ISSUES');?></option>
                                    <option id="mo_ldap_use_case_discussion" <?php if($type_of_query == 'user_case') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_USECASE_DISCUSSION');?></option>
                                    <option id="mo_ldap_trial_request" <?php if($type_of_query == 'trial') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_TRIAL_REQUEST');?></option>
                                    <option id="mo_ldap_contact_us" <?php if($type_of_query == 'contact_us') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_CONTACT_US');?></option>
                                    <option id="mo_ldap_get_quote" <?php if($type_of_query == 'get_quote') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_GET_QUOTE');?></option>
                                    <option id="mo_ldap_other_issue" <?php if($type_of_query == 'other') echo 'selected';?>><?php echo Text::_('COM_MINIORANGE_OTHER');?></option>
                                </select>
                            </div>
                        </div>
                        <div class="mo_boot_row mo_boot_mt-2">
                            <div class="mo_boot_col-sm-3 mo_boot_offset-1"><?php echo Text::_('COM_MINIORANGE_QUERY');?>:<span class="mo_ldap_color_red">*</span></div>
                            <div class="mo_boot_col-sm-6">
                                <textarea id="mo_ldap_query" class = "mo_boot_px-3 mo-form-control mo_ldap_height" name="mo_ldap_query"  placeholder="<?php echo Text::_('COM_MINIORANGE_SUPPORT_QUERY');?>" required></textarea>
                            </div>
                        </div>
                        <div class="mo_boot_row mo_boot_mt-2">
                            <div class="mo_boot_col-sm-3 mo_boot_offset-1"></div>
                            <div class="mo_boot_col-sm-6">
                                <div class="form-check form-switch">
                                    <input id="mo_ldap_query_withconfig" class="form-check-input"  type="checkbox" name="mo_ldap_query_withconfig" value="1" > <?php echo Text::_('COM_MINIORANGE_SEND_CONFIGURATION');?>
                                </div>
                            </div>
                        </div>
                        <div class="mo_boot_row mo_boot_my-4 text-center">
                            <div class="mo_boot_col-sm-12">
                                <button type="submit" class="mo_boot_btn mo_ldap_blue_buttons mo_ldap_bg_blue text-white">
                                    <?php echo Text::_('COM_MINIORANGE_SUBMIT_QUERY'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}

function exportConfiguration(){
    ?>
    <div class="mo_boot_container-fluid mo_boot_m-0 mo_boot_p-0">
        <div class="mo_boot_row mo_ldap_tab_theme">
            <div class="mo_boot_col-sm-12 mo_boot_mt-4">
                <h3 class="mo_export_heading pt-4"><?php echo Text::_('COM_MINIORANGE_EXPORT_CONFIGURATION'); ?></h3>
                <p>
                    <?php echo Text::_('COM_MINIORANGE_EXPORT_CONFIGURATION_TEXT'); ?>
                </p>
                <form action="<?php echo Route::_('index.php?option=com_miniorange_dirsync&task=accountsetup.exportConfiguration'); ?>" method="post">
                    <button type="submit" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2 mo_boot_d-inline-flex mo_boot_align-items-center">
                        <i class="fas fa-download mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_EXPORT_CONFIG'); ?>
                    </button>
                </form>
                <?php echo HTMLHelper::_('form.token'); ?>
                <hr>
                <h3 class="mo_export_heading pt-4"><?php echo Text::_('COM_MINIORANGE_IMPORT_CONFIGURATION'); ?></h3>
                <p><strong><?php echo Text::_('COM_MINIORANGE_IMPORT_CONFIGURATION_TEXT');?> </strong><a href="#" class="mo_ldap_premium"  onclick="mo_ldap_upgrade();"><sup><img class="crown_img_small mo_boot_ml-2" src="<?php echo Uri::base();?>/components/com_miniorange_dirsync/assets/images/crown.webp"></sup></a><p>
                <input type="file" id="fileInput" name="file" accept=".json" style="display: none;">
                <button type="button" class="mo_boot_btn mo_export_blue_buttons mo_export_white_color mb-4" onclick="document.getElementById('fileInput').click();" disabled>
                    <i class="fas fa-upload mo_boot_me-2"></i><?php echo Text::_('COM_MINIORANGE_SELECT_FILE'); ?>
                </button>
                <span class="file-name mo_boot_me-3" id="fileName"></span>
                <button type="submit" class="mo_boot_btn mo_boot_btn-primary mo_boot_px-4 mo_boot_py-2 mo_boot_d-inline-flex mo_boot_align-items-center" disabled><?php echo Text::_('COM_MINIORANGE_IMPORT_CONFIG'); ?></button>
            </div>
        </div>
    </div>
    <?php
}