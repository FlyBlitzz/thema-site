<?php
/**
* Accordian FrontPage Core - Joomla Module
* Version			: 3.0
* Created by		: RBO Team::RumahBelanja.com - AppsNity Project::AppsNity.Com
* Created on		: December 2008 (Joomla 1.5.x) - December 2010 (Joomla 1.6.x) - December 2011 (Joomla 1.7.x)
* Updated on		: Oct 1st, 2014 (Only for Joomla 3.x.x)
* Package			: Joomla 3.x.x
* License			: http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
*/


// no direct access
defined('_JEXEC') or die('Restricted access');

// Include the syndicate functions only once
require_once __DIR__ . '/helper.php';

$document 		= JFactory::getDocument();
$baseurl 		= JURI::base();
$modulefield	= ''.JURI::base(true).'/modules/mod_accordian_frontpage_core/';

//Get this module id
$nummod_afc		= $module->id;
$num_afc		= 'mod'.$nummod_afc;

//Get Params
$separator_author 	= $params->get( 'title_author', ' | ' ) ;
$collapse_config	= $params->get( 'collapse_config','alias') ;
$collapse_tag		= $params->get( 'collapse_tag','collapse') ;
$in_collapse		= $params->get( 'in_collapse', 0 );
$count				= $params->get( 'count', 5 );
$hit_count			= $count;

$background_group	= $params->get( 'background_group','transparent');
$background_heading	= $params->get( 'background_heading','transparent');
$background_inner	= $params->get( 'background_inner','transparent');

$border_color_group	= $params->get( 'border_color_group','#e5e5e5');
$border_color_inner	= $params->get( 'border_color_inner','#e5e5e5');

$text_align			= $params->get( 'text_align','left');
$text_shadow		= $params->get( 'text_shadow','#ddd');

$text_title_size	= $params->get( 'text_title_size','110%');
$text_title_color	= $params->get( 'text_title_color','');

$introtext_size		= $params->get( 'introtext_size','100%');
$introtext_color	= $params->get( 'introtext_color','');

$border_heading="";
$text_titlecolor="";
$introtextcolor="";

if ($background_heading!="transparent") :
	$border_heading	= 'border-radius:0;';
endif;

if ($text_title_color):
	$text_titlecolor='color:'.$text_title_color;
endif;

if ($introtext_color):
	$introtextcolor='color:'.$introtext_color.';';
endif;

$document->addStylesheet($modulefield.'css/style.css');

$cssinline = '
	.afc.'.$num_afc.' .accordion-group {
		background:'.$background_group.';
		border-color:'.$border_color_group.'!important;
		'.$border_heading.'
	}

	.afc.'.$num_afc.' .accordion-heading{
		background:'.$background_heading.';
		text-align:'.$text_align.';
		text-shadow:0 1px '.$text_shadow.';
		'.$border_heading.'
	}

	.afc.'.$num_afc.' .accordion-heading a.accordion-toggle{
		font-size:'.$text_title_size.';
		'.$text_titlecolor.'
	}

	.afc.'.$num_afc.' .accordion-inner {
		background: '.$background_inner.';
		border-color:'.$border_color_inner.'!important;
		'.$introtextcolor.'
		font-size:'.$introtext_size.';
	}
	
';

$document->addStyleDeclaration($cssinline, 'text/css');	

$list = modAccordianFpCoreHelper::getList($params);
$moduleclass_sfx = htmlspecialchars($params->get('moduleclass_sfx'));

require JModuleHelper::getLayoutPath('mod_accordian_frontpage_core', $params->get('layout', 'default'));