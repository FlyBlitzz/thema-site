<?php

/**
 * @package     Joomla.System
 * @subpackage  plg_system_miniorangeoauth
 *
 * @copyright   Copyright (C) 2005 - 2015 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Installer\Installer;
jimport( 'joomla.plugin.plugin' );


class plgSystemMiniorangedirsync extends CMSPlugin
{

	public function onAfterInitialise(): void
	{
		$get=Factory::getApplication()->input->get->getArray();
        $post=Factory::getApplication()->input->post->getArray();

        $app = Factory::getApplication();

        if (isset($post['ldap_feedback']) || isset($post['skip_feedback'])) {
            $deactivate_plugin = isset($post['deactivate_plugin']) ? $post['deactivate_plugin'] : 'Skipped';
            $query_feedback = isset($post['query_feedback']) ? $post['query_feedback'] : 'N/A';
            $feedback_email = isset($post['feedback_email']) ? $post['feedback_email'] : 'Not Provided';
           
			$db=Factory::getDbo();
			$query=$db->getQuery(true);
			$query->update('#__miniorange_dirsync_config');
			$query->set($db->quoteName('uninstall_feedback') . '=1');
			$query->where($db->quoteName('id') . '=' . 1);
			$db->setQuery($query);
			$db->execute();

            $query = $db->getQuery(true)->select('*')->from($db->quoteName('#__miniorange_dirsync_config'))->where($db->quoteName('id') . ' = 1');
            $db->setQuery($query);
            $config = $db->loadAssoc();

            $config_steps = [];

            $configuration_summary = "Configuration Summary:\n";
            if (!empty($config['ldap_server_url']) && !empty($config['service_account_dn']) && !empty($config['service_account_password'])) {
                $configuration_summary .= "✔ Step 1: LDAP Server Configuration completed.\n";
            }
            if (!empty($config['search_base']) && !empty($config['search_filter'])) {
                $configuration_summary .= "✔ Step 2: Search Base & Filter set.\n";
            }
            if (!empty($config['ldap_test_username'])) {
                $configuration_summary .= "✔ Step 3: Test Username provided.\n";
            }
            if (!empty($config['username']) && !empty($config['email'])) {
                $configuration_summary .= "✔ Step 4: Attribute Mapping configured.\n";
            }

      $data=$deactivate_plugin . ' : ' . $query_feedback ;
            $helperPath = JPATH_BASE . '/components/com_miniorange_dirsync/helpers/mo_customer_setup.php';
            if (file_exists($helperPath)) {
                require_once $helperPath;
                MoLdapCustomer::mo_ldap_submit_feedback_form($data, $feedback_email, $configuration_summary);
            }

      foreach ($post['result'] as $fbkey) {
                
				$db=Factory::getDbo();
				$query=$db->getQuery(true);
				$query->select('type');
				$query->from($db->quoteName('#__extensions'));
				$query->where($db->quoteName('extension_id')."=". $db->quote($fbkey));
				$db->setQuery($query);
				$result=$db->loadAssoc();
				
			  $identifier=$fbkey;
        $type=0;
				if($result)
          foreach ($result as $results) {
            $type=$results;
        }
				
        if ($type) {
          $cid=0;
          $installer=new Installer();
          $installer->uninstall($type, $identifier, $cid);
        }
      }
    }
	}


	
	function onExtensionBeforeUninstall($id)
    {
      $post=Factory::getApplication()->input->post->getArray();
      $tables=Factory::getDbo()->getTableList();
    
		  $db=Factory::getDbo();
		  $query=$db->getQuery(true);
		  $query->select('extension_id');
		  $query->from($db->quoteName('#__extensions'));
		  $query->where($db->quoteName('name')."=". $db->quote('COM_MINIORANGE_DIRSYNC'));
		  $db->setQuery($query);
		  $result=$db->loadAssoc();
		
		
      $tables=Factory::getDbo()->getTableList();
      $tab=0;
      foreach ($tables as $table) {
        if (strpos($table, "miniorange_dirsync_config"))
          $tab=$table;
      }

      if ($tab) {
            
			  $db=Factory::getDbo();
			  $query=$db->getQuery(true);
			  $query->select('*');
			  $query->from($db->quoteName('#__miniorange_dirsync_config'));
			  $query->where($db->quoteName('id')."=1");
			  $db->setQuery($query);
			  $fid=$db->loadAssoc();
            
        $fid=$fid['uninstall_feedback'];
        $tpostData=$post;
			
        if ($fid==0) {
          foreach ($result as $results) {	
            if ($results==$id) {
        require_once JPATH_BASE . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'com_miniorange_dirsync' . DIRECTORY_SEPARATOR . 'helpers' . DIRECTORY_SEPARATOR . 'mo_dirsync_utility.php';
        MoDirsyncUtility::mo_ldap_feedback_form($tpostData);?>

                            <?php
                            exit;
                    }
                }
            }
        }
    }
		
}

