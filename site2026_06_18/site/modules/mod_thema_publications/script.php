<?php
defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;

class mod_thema_publicationsInstallerScript
{
    public function postflight($type, $parent)
    {
        $src = $parent->getParent()->getPath('source');   // dossier temporaire extrait
        $apiSrc = $src . '/api';
        $apiDest = JPATH_ROOT . '/api';

        if (!Folder::exists($apiDest)) {
            Folder::create($apiDest);
        }

        // 1) Copier l'API publications.php (on écrase pour mettre à jour)
        if (File::exists($apiSrc . '/publications.php')) {
            File::copy($apiSrc . '/publications.php', $apiDest . '/publications.php');
        }

        // 2) Copier database.php seulement s'il n'existe pas déjà
        if (!File::exists($apiDest . '/database.php')) {
            if (File::exists($apiSrc . '/database.php.dist')) {
                File::copy($apiSrc . '/database.php.dist', $apiDest . '/database.php');
            }
        }
    }
}