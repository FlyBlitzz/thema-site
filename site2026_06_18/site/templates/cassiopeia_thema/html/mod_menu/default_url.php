<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_menu
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Filter\OutputFilter;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

$itemParams = $item->getParams();
$itemIdFr = 1421; // ItemID annuaire français
$itemIdEn = 1422; // ItemID annuaire anglais

// Intercepteur
if ($item->link === '#mon-profil' || $item->link === '#editer-profil') {
    $user = Factory::getApplication()->getIdentity();
    
    if (!$user->guest) {
        $db = Factory::getDbo();
        
        // 1. Récupération de la fiche contact de l'utilisateur
        $query = $db->getQuery(true)
            ->select($db->quoteName(['id', 'alias', 'catid']))
            ->from($db->quoteName('#__contact_details'))
            ->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
            ->where($db->quoteName('published') . ' = 1');
        
        $db->setQuery($query);
        $monContact = $db->loadObject();

        if ($monContact) {
            
            // --- DÉBUT : Vérification du champ afficher-annuaire ---
            // On va chercher la valeur du champ personnalisé pour ce contact précis
            $queryField = $db->getQuery(true)
                ->select($db->quoteName('fv.value'))
                ->from($db->quoteName('#__fields_values', 'fv'))
                ->join('INNER', $db->quoteName('#__fields', 'f') . ' ON ' . $db->quoteName('f.id') . ' = ' . $db->quoteName('fv.field_id'))
                ->where($db->quoteName('fv.item_id') . ' = ' . (int) $monContact->id)
                ->where($db->quoteName('f.name') . ' = ' . $db->quote('afficher-annuaire'))
                ->where($db->quoteName('f.context') . ' = ' . $db->quote('com_contact.contact'));
            
            $db->setQuery($queryField);
            $fieldValue = $db->loadResult();
            
            $afficherMenu = false;
            if (!empty($fieldValue)) {
                // On sécurise la vérification pour gérer le type Radio (1) ou Checkbox (["1"])
                if ($fieldValue == '1' || $fieldValue === '"1"' || strpos((string)$fieldValue, '1') !== false || strpos((string)$fieldValue, 'Oui') !== false) {
                    $afficherMenu = true;
                }
            }
            
            // Si la case n'est pas cochée, on masque le bouton complet
            if (!$afficherMenu) {
                echo '<style>li.item-' . $item->id . ' { display: none !important; }</style>';
                return; // On arrête l'exécution ici, rien ne s'affiche
            }
            // --- FIN : Vérification du champ ---

            
            // Gestion du multilinguisme
            $langTag = Factory::getLanguage()->getTag();
            
            if ($langTag === 'en-GB') {
                $monItemId = $itemIdEn; // ID du menu Annuaire Anglais
            } else {
                $monItemId = $itemIdFr; // ID du menu Annuaire français
            }

            if ($item->link === '#mon-profil') {
                // Lien de visualisation
                $item->flink = Route::_('index.php?option=com_contact&view=contact&id=' . $monContact->id . ':' . $monContact->alias . '&catid=' . $monContact->catid . '&Itemid=' . $monItemId);
                
            } elseif ($item->link === '#editer-profil') {
                // Préparer l'URL brute de retour avec la bonne langue
                $urlRetour = 'index.php?option=com_contact&view=contact&id=' . $monContact->id . ':' . $monContact->alias . '&catid=' . $monContact->catid . '&Itemid=' . $monItemId;
                
                // Encoder en base64
                $retourEncode = base64_encode($urlRetour);
                
                // Lien d'édition
                $item->flink = Route::_('index.php?option=com_contact&view=form&layout=edit&id=' . $monContact->id . '&catid=' . $monContact->catid . '&Itemid=' . $monItemId . '&return=' . $retourEncode);
            }
        } else {
            // Si l'utilisateur connecté n'a pas de fiche contact liée, on masque le bouton
            echo '<style>li.item-' . $item->id . ' { display: none !important; }</style>';
            return;
        }
    } else {
        // Optionnel : si l'utilisateur n'est pas connecté, masquer aussi (au cas où les droits d'accès au menu seraient mal réglés)
        echo '<style>li.item-' . $item->id . ' { display: none !important; }</style>';
        return;
    }
}

$attributes = [];

if ($item->anchor_title) {
    $attributes['title'] = $item->anchor_title;
}

if ($item->anchor_css) {
    $attributes['class'] = $item->anchor_css;
}

if ($item->anchor_rel) {
    $attributes['rel'] = $item->anchor_rel;
}

$linktype = $item->title;

if ($item->menu_icon) {
    if ($itemParams->get('menu_text', 1)) {
        $linktype = '<span class="p-2 pt-0 ' . $item->menu_icon . '" aria-hidden="true"></span>' . $item->title;
    } else {
        $linktype = '<span class="p-2 pt-0 ' . $item->menu_icon . '" aria-hidden="true"></span><span class="visually-hidden">' . $item->title . '</span>';
    }
} elseif ($item->menu_image) {
    $image_attributes = [];

    if ($item->menu_image_css) {
        $image_attributes['class'] = $item->menu_image_css;
    }

    $linktype = HTMLHelper::_('image', $item->menu_image, '', $image_attributes);
    $linktype .= '<span class="image-title' . ($itemParams->get('menu_text', 1) ? '' : ' visually-hidden') . '">' . $item->title . '</span>';
}

if ($item->browserNav == 1) {
    $attributes['target'] = '_blank';
    $attributes['rel'] = 'noopener noreferrer';

    if ($item->anchor_rel == 'nofollow') {
        $attributes['rel'] .= ' nofollow';
    }
} elseif ($item->browserNav == 2) {
    $options = 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,' . $params->get('window_open');
    $attributes['onclick'] = "window.open(this.href, 'targetWindow', '" . $options . "'); return false;";
}

echo HTMLHelper::_('link', OutputFilter::ampReplace(htmlspecialchars($item->flink, ENT_COMPAT, 'UTF-8', false)), $linktype, $attributes);