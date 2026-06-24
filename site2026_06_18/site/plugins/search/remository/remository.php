<?php

/**
 * Remository Searchbot - Extend the standard Mambo search function to include Remository files
 * @version 3.50
 * @package Remository Searchbot
 * @copyright (C) 2009 Black Sheep Research
 * @license GNU GPL version 2
 * */
// Note executable code also exists after class definition
// Check to ensure this file is not invoked directly

defined('_JEXEC') OR die('Direct Access to this location is not allowed.');

use BlackSheepResearch\InterfaceLayer;

if (file_exists(JPATH_LIBRARIES . '/BlackSheepResearch/activate.php')) {
    require_once JPATH_LIBRARIES . '/BlackSheepResearch/activate.php';
    $interface = InterfaceLayer::getInstance();
} else {
    return;
}

$remositoryPluginSetup = function() {
    $pathparts = explode('/', rtrim(str_replace('\\', '/', __DIR__), '/'));
    $app = ucfirst(array_pop($pathparts));
    $type = ucfirst(array_pop($pathparts));

    return array($app, $type);
};

list($remositoryplgapp, $remositoryplgtype) = $remositoryPluginSetup();

$remositoryplgnamespace = 'BlackSheepResearch\Component\Remository\Site\Plugins';

if (!class_exists("$remositoryplgnamespace\\parent$remositoryplgtype$remositoryplgapp")) {
    return;
}

eval("class plg$remositoryplgtype$remositoryplgapp extends $remositoryplgnamespace\\parent$remositoryplgtype$remositoryplgapp {}");
