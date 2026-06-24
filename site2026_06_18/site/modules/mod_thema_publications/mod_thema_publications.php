<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseFactory;

$doc = Factory::getApplication()->getDocument();

// API URL (paramétrable)
$apiUrlParam = trim((string) $params->get('api_url', '/api/publications.php'));
$apiUrl = Uri::root(true) . '/' . ltrim($apiUrlParam, '/');

// Charger le JS du module (dans media/mod_thema_publications/js/)
$jsUrl = Uri::root(true) . '/media/mod_thema_publications/js/publications.js';
$doc->addScript($jsUrl, ['defer' => true]);

// Charger le CSS du module (dans media/mod_thema_publications/css/)
$cssUrl = Uri::root(true) . '/media/mod_thema_publications/css/publications.css';
$doc->addStyleSheet($cssUrl, ['version' => 'auto']);

// Injecter la variable globale consommée par le JS
$doc->addCustomTag('<script>window.THEMA_PUBLICATIONS_API_URL = ' . json_encode($apiUrl) . ';</script>');

$dbConfigPath = JPATH_ROOT . '/api/database.php';
$dbConfig = require $dbConfigPath;

$optionsPg = [
    'driver' => 'pgsql',
    'host' => $dbConfig['host'] ?? 'localhost',
    'database' => $dbConfig['dbname'] ?? '',
    'user' => $dbConfig['user'] ?? '',
    'password' => $dbConfig['password'] ?? '',
    'prefix' => '',
    'port' => $dbConfig['port'] ?? 5432,
];

$pgdb = (new DatabaseFactory())->getDriver('pgsql', $optionsPg);

$pgdb->setQuery("
    SELECT DISTINCT EXTRACT(YEAR FROM date_publication) AS annee
    FROM publication
    WHERE date_publication IS NOT NULL
    ORDER BY annee DESC
");
$annees = $pgdb->loadColumn();
$annees = array_map('intval', $annees);

// Afficher le layout du module
require ModuleHelper::getLayoutPath('mod_thema_publications', $params->get('layout', 'default'));