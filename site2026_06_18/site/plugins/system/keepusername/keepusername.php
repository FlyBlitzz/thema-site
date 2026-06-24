<?php
defined('_JEXEC') or die;

jimport('joomla.plugin.plugin');
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

class PlgSystemCbProfileUrl extends JPlugin
{
    public function onAfterRoute()
    {
        $app = Factory::getApplication();
        $input = $app->input;

        // Vérifiez si nous sommes sur le site public
        if (!$app->isSite()) {
            return;
        }

        // Récupère l'URL actuelle
        $uri = Uri::getInstance();
        $segments = explode('/', trim($uri->getPath(), '/'));

        // Vérifie si on est sur une page Community Builder avec "page_personnelle"
        if (isset($segments[1]) && $segments[0] == 'en' && $segments[1] == 'page_personnelle') {
            // Vérifie si un nom d'utilisateur est manquant dans l'URL
            if (empty($segments[2])) {
                // Récupère l'utilisateur connecté (si disponible)
                $user = Factory::getUser();
                if (!$user->guest) {
                    // Reconstruit l'URL avec le nom d'utilisateur
                    $username = $user->username;
                    $newUrl = '/en/page_personnelle/' . $username;
                    $app->redirect($newUrl);
                }
            }
        }
    }
}

