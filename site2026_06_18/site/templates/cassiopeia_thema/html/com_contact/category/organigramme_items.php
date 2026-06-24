<?php
defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\Component\Contact\Site\Helper\RouteHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper; 
use Dompdf\Dompdf;
use Dompdf\Options;
use Joomla\CMS\Plugin\PluginHelper;

$app = Factory::getApplication();
$is_pdf = ($app->input->get('export') === 'pdf');

// Configuration (Vue Web )
$date_maj_organigramme = '2025-11-01'; 

// Définition des ItemIDs pour les profils
define('ITEMID_PROFIL_FR', 1421); // ItemID annuaire français
define('ITEMID_PROFIL_EN', 1422); // ItemID annuaire anglais

// Mettre l'id de la catégorie annuaire
$idCategorie = 235; 

$lang_tag = Factory::getLanguage()->getTag();
$is_en = ($lang_tag === 'en-GB'); 

$contactModel = Factory::getApplication()
    ->bootComponent('com_contact')
    ->getMVCFactory()
    ->createModel('Category', 'Site', ['ignore_request' => true]);
    
$contactModel->setState('category.id', $idCategorie);
$contactModel->setState('list.start', 0);
$contactModel->setState('list.limit', 1000);
$contactModel->setState('filter.published', 1);

$this->items = $contactModel->getItems();

PluginHelper::importPlugin('content');
foreach ($this->items as $item) {
    if (!isset($item->event)) {
        $item->event = new \stdClass;
    }
    Factory::getApplication()->triggerEvent('onContentPrepare', ['com_contact.category', &$item, &$this->params, 0]);
}

// Définition des libellés (Web et PDF)
$t = [
    'orga'           => Text::_('LABO_ORGA_TITLE'),
    'orga_pdf'       => 'ThéMA', 
    'orga_sub_pdf'   => 'UMR 6049 Théoriser et modéliser pour aménager',
    'dir_title'      => Text::_('LABO_ORGA_DIR_TITLE'),
    'dir'            => Text::_('LABO_ORGA_DIR'),
    'dir_f'          => Text::_('LABO_ORGA_DIR_F'),
    'dir_adj'        => Text::_('LABO_ORGA_DIR_ADJ'),
    'dir_adj_f'      => Text::_('LABO_ORGA_DIR_ADJ_F'),
    'resp_title'     => Text::_('LABO_ORGA_RESP_TITLE'),
    'resp_admin'     => Text::_('LABO_ORGA_RESP_ADMIN'),
    'resp_locaux'    => Text::_('LABO_ORGA_RESP_LOCAUX'),
    'resp_com'       => Text::_('LABO_ORGA_RESP_COM'),
    'services_title' => Text::_('LABO_ORGA_SERV_TITLE'),
    'serv_admin'     => Text::_('LABO_ORGA_SERV_ADMIN'),
    'coord'          => Text::_('LABO_ORGA_COORD'),
    'serv_gpi'       => Text::_('LABO_ORGA_SERV_GPI'),
    'serv_info'      => Text::_('LABO_ORGA_SERV_INFO'),
    'serv_data'      => Text::_('LABO_ORGA_SERV_DATA'),
    'serv_doc'       => Text::_('LABO_ORGA_SERV_DOC'),
    'axes_title'     => Text::_('LABO_ORGA_AXES_TITLE'),
    'axe_paysage'    => Text::_('LABO_ORGA_AXE_PAYSAGE'),
    'axe_urbano'     => Text::_('LABO_ORGA_AXE_URBANO'),
    'axe_territoire' => Text::_('LABO_ORGA_AXE_TERRITOIRE'),
    'emerites'       => Text::_('LABO_ORGA_EMERITES'),
    'associes'       => Text::_('LABO_ORGA_ASSOCIES'),
    'legend'         => Text::_('LABO_ORGA_LEGEND'),
    'date_web'       => Text::sprintf('LABO_ORGA_DATE', HTMLHelper::_('date', $date_maj_organigramme, 'd F Y')),
    'date_pdf'       => 'Organigramme au ' . HTMLHelper::_('date', 'now', 'd F Y'), // Automatique pour PDF
    
    // Groupes de la vue Web
    'grp_enseignants'=> Text::_('LABO_ORGA_GRP_ENSEIGNANTS'),
    'grp_doc'        => Text::_('LABO_ORGA_GRP_DOC'),
    'grp_postdoc'    => Text::_('LABO_ORGA_GRP_POSTDOC'),
    'grp_ater'       => Text::_('LABO_ORGA_GRP_ATER'),
    'grp_ing'        => Text::_('LABO_ORGA_GRP_ING'),
    'grp_autres'     => Text::_('LABO_ORGA_GRP_AUTRES'),

    // Groupes de la vue PDF
    'grp_pdf_ens'      => 'Enseignants, chercheurs',
    'grp_pdf_doc'      => 'Doctorants',
    'grp_pdf_postdoc'  => 'Post-doctorants, ATER',
    'grp_pdf_ingc'     => 'Ingénieur contractuel',
    'grp_pdf_ing'      => 'Ingénieurs, Techniciens',
    'grp_pdf_autres'   => 'Autres',
];

$url_paysage    = $is_en ? 'index.php?option=com_content&view=article&id=646&lang=en&Itemid=860' : 'index.php?option=com_content&view=article&id=553&Itemid=824&lang=fr';
$url_urbano     = $is_en ? 'index.php?option=com_content&view=article&id=645&lang=en&Itemid=864' : 'index.php?option=com_content&view=article&id=557&Itemid=828&lang=fr';
$url_territoire = $is_en ? 'index.php?option=com_content&view=article&id=644&lang=en&Itemid=865' : 'index.php?option=com_content&view=article&id=558&Itemid=829&lang=fr';

// Fonctions utilitaires
function escapeName($name) { 
    return htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); 
}

function getCleanFieldValue($field) {
    if (!isset($field) || empty($field->value)) return '';
    $val = is_array($field->value) ? implode(', ', $field->value) : $field->value;
    return html_entity_decode(strip_tags($val), ENT_QUOTES, 'UTF-8');
}

function removeAccents($str) {
    $str = html_entity_decode($str, ENT_QUOTES, 'UTF-8');
    $unwanted_array = [
        'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 
        'Ç'=>'C', 'È'=>'E', 'É'=>'E', 'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 
        'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 
        'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 
        'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 
        'ç'=>'c', 'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 
        'î'=>'i', 'ï'=>'i', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o', 
        'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ü'=>'u', 'ý'=>'y', 
        'ÿ'=>'y', '’'=>' ', '`'=>' ', "'"=>' '
    ];
    if (function_exists('iconv')) {
        $iconv_str = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
        if ($iconv_str) { $str = $iconv_str; }
    }
    $str = strtr($str, $unwanted_array);
    return trim($str);
}

function formatNameCaps($str) {
    $parts = explode(' ', trim($str));
    if (count($parts) > 1) {
        $prenom = array_shift($parts); 
        $nom = mb_strtoupper(implode(' ', $parts), 'UTF-8'); 
        return $prenom . ' ' . $nom;
    }
    return mb_strtoupper($str, 'UTF-8');
}

function getGroup3String($contact) {
    $valeurs = '';
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $jcfield) {
            if (isset($jcfield->group_id) && $jcfield->group_id == 3) {
                $val = getCleanFieldValue($jcfield);
                $raw = isset($jcfield->rawvalue) ? (is_array($jcfield->rawvalue) ? implode(' ', $jcfield->rawvalue) : $jcfield->rawvalue) : '';
                $valeurs .= ' ' . $val . ' ' . $raw;
            }
        }
    }
    return $valeurs;
}

function getGradeString($contact) {
    $valeurs = '';
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $f) {
            if (isset($f->group_id) && $f->group_id == 3 && strpos($f->name, 'grade') !== false) {
                $val = getCleanFieldValue($f);
                $raw = isset($f->rawvalue) ? (is_array($f->rawvalue) ? implode(' ', $f->rawvalue) : $f->rawvalue) : '';
                $valeurs .= ' ' . $val . ' ' . $raw;
            }
        }
    }
    return $valeurs;
}

function getProfilLink($contact) {
    $lang = Factory::getLanguage()->getTag();
    $target_itemid = ($lang === 'en-GB') ? ITEMID_PROFIL_EN : ITEMID_PROFIL_FR; 
    
    $slug = !empty($contact->slug) ? $contact->slug : (isset($contact->id) ? $contact->id : 0);
    $catid = !empty($contact->catid) ? $contact->catid : 0;
    $language = isset($contact->language) ? $contact->language : '*';

    // Utilisation du Routeur natif de Joomla pour générer une URL propre comme dans l'annuaire
    $rawRoute = RouteHelper::getContactRoute($slug, $catid, $language);
    
    // Injection forcée de l'Itemid Annuaire
    $rawRoute .= '&Itemid=' . $target_itemid;

    return Route::_($rawRoute);
}

function renderContactNameWeb($contact, $class = '') {
    $name = escapeName($contact->name);
    $isVisible = false;
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $field) {
            if ($field->name === 'afficher-annuaire') {
                if (is_array($field->rawvalue) && in_array('1', $field->rawvalue)) { $isVisible = true; } 
                elseif ($field->rawvalue == '1' || $field->value == '1' || $field->value === 'Oui') { $isVisible = true; }
                break;
            }
        }
    }
    $classAttr = !empty($class) ? ' class="' . $class . '"' : '';
    if ($isVisible) { return '<a' . $classAttr . ' href="' . getProfilLink($contact) . '">' . $name . '</a>'; } 
    else { return '<span' . $classAttr . '>' . $name . '</span>'; }
}

function getAffiliationOnly($contact) { 
    $s_complet = removeAccents(mb_strtolower(getGroup3String($contact), 'UTF-8'));
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $f) {
            // Suppression du filtre group_id == 3 pour plus de robustesse
            if (strpos(mb_strtolower($f->name, 'UTF-8'), 'affil') !== false) {
                $val = getCleanFieldValue($f);
                if (!empty($val)) return $val;
            }
        }
    }
    if (strpos($s_complet, 'cnrs') !== false) return 'CNRS';
    if (strpos($s_complet, 'ubfc') !== false) return 'UBFC';
    if (strpos($s_complet, 'universite de franche-comte') !== false || strpos($s_complet, 'univ-fcomte') !== false) return 'UFC';
    return ''; 
}

function getStatutAbrege($contact) {
    // Masquer les acronymes pour la vue anglaise
    $lang_tag = Factory::getLanguage()->getTag();
    $app = Factory::getApplication();
    if ($lang_tag === 'en-GB' && $app->input->get('export') !== 'pdf') {
        return '';
    }
    $roles = [];
    
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $f) {
            if (strpos(mb_strtolower($f->name, 'UTF-8'), 'grade') !== false) {
                $raw = is_array($f->rawvalue) ? $f->rawvalue : [$f->rawvalue];
                foreach($raw as $v) { $roles[] = trim($v); }
            }
        }
    }

    // Acronymes prioritaires basés sur les valeurs exactes
    foreach ($roles as $role) {
        if (mb_strpos($role, "Ingénieur(e) d'études") !== false || strpos($role, "Ingénieur d'études") !== false) {
            $affil = mb_strtolower(getAffiliationOnly($contact), 'UTF-8');
            return (strpos($affil, 'cnrs') !== false) ? 'IE' : 'IGE';
        }
        if (mb_strpos($role, "Adjoint(e) administratif(ve)") !== false || strpos($role, "Adjoint administratif") !== false) return 'ADJAENES';
        if (mb_strpos($role, "Assistant(e) Ingénieur(e)") !== false || strpos($role, "Assistant Ingénieur") !== false) return 'AI';
        if (mb_strpos($role, "Ingénieur(e) de recherche") !== false || strpos($role, "Ingénieur de recherche") !== false) return 'IR';
        if (mb_strpos($role, "Technicien(ne)") !== false || strpos($role, "Technicien") !== false) return 'TECH';
        if (mb_strpos($role, "Maître(sse) de conférences") !== false) return 'MCF';
        if (mb_strpos($role, "Chargé(e) de recherche") !== false) return 'CR';
        if (mb_strpos($role, "Professeur(e) des universités") !== false) return 'PR';
        if (mb_strpos($role, "Directeur(-trice) de recherche") !== false) return 'DR';
        if (mb_strpos($role, "Professeur(e) Contractuel(le)") !== false) return 'PR Contractuel';
        if (mb_strpos($role, "Adjoint(e) Technique Recherche et Formation") !== false) return 'ADT';
    }

    // Fallback si la valeur exacte n'est pas trouvée
    $s = removeAccents(mb_strtolower(implode(' ', $roles), 'UTF-8'));
    if (empty($s)) {
        $s = removeAccents(mb_strtolower(getGradeString($contact), 'UTF-8'));
    }
    
    $s_padded = ' ' . preg_replace('/[^a-z0-9]/', ' ', $s) . ' ';

    if (strpos($s, 'emerite') !== false) {
        if (strpos($s, 'professeur') !== false) return 'PR'; 
        if (strpos($s, 'directeur') !== false || strpos($s, 'directrice') !== false) return 'DR'; 
    }
    if (strpos($s, 'professeur') !== false) return (strpos($s, 'contractuel') !== false) ? 'PR Contractuel' : 'PR';
    if (strpos($s, 'directeur') !== false && strpos($s, 'recherche') !== false) return 'DR';
    if (strpos($s, 'directrice') !== false && strpos($s, 'recherche') !== false) return 'DR';
    if (strpos($s, 'charge') !== false && strpos($s, 'recherche') !== false) return 'CR';
    if (strpos($s, 'maitre') !== false && strpos($s, 'conference') !== false) return 'MCF';
    if (strpos($s, 'maitresse') !== false && strpos($s, 'conference') !== false) return 'MCF';
    if (strpos($s, 'ingenieur') !== false && strpos($s, 'contractuel') !== false) return 'Ing. Cont.';
    if (strpos($s, 'ingenieur') !== false && strpos($s, 'recherche') !== false) return 'IR';
    
    $affil = mb_strtolower(getAffiliationOnly($contact), 'UTF-8');
    if (strpos($s, 'ingenieur') !== false && strpos($s, 'etudes') !== false) {
        return (strpos($affil, 'cnrs') !== false || strpos($s, 'cnrs') !== false) ? 'IE' : 'IGE';
    }
    
    if (strpos($s, 'assistant') !== false && strpos($s, 'ingenieur') !== false) return 'AI';
    if (strpos($s, 'technicien') !== false || strpos($s, 'technicienne') !== false) return 'TECH';
    if (strpos($s, 'adjoint') !== false && strpos($s, 'administratif') !== false) return 'ADJAENES';
    
    if (strpos($s_padded, ' pr ') !== false) return 'PR';
    if (strpos($s_padded, ' dr ') !== false) return 'DR';
    if (strpos($s_padded, ' cr ') !== false) return 'CR';
    if (strpos($s_padded, ' mcf ') !== false) return 'MCF';
    if (strpos($s_padded, ' ir ') !== false) return 'IR';
    if (strpos($s_padded, ' ie ') !== false) return 'IE';
    if (strpos($s_padded, ' ige ') !== false) return 'IGE';
    if (strpos($s_padded, ' ai ') !== false) return 'AI';
    if (strpos($s_padded, ' tech ') !== false) return 'TECH';
    if (strpos($s_padded, ' adjaenes ') !== false) return 'ADJAENES';
    
    if (strpos($s, 'ater') !== false || (strpos($s, 'temporaire') !== false && strpos($s, 'enseignement') !== false)) return 'ATER';
    if (strpos($s, 'docteur') !== false && strpos($s, 'ingenieur') !== false) return 'DI';
    if (strpos($s, 'chercheur') !== false && strpos($s, 'associe') !== false) return 'C';
    if (strpos($s_padded, ' chercheur ') !== false || strpos($s_padded, ' chercheuse ') !== false) return 'C';
    if (strpos($s, 'administrateur') !== false && strpos($s, 'systeme') !== false) return 'ASR';
    if (strpos($s, 'calcul scientifique') !== false) return 'CS';
    if (strpos($s, 'cartographe') !== false) return 'CTGM';
    if (strpos($s, 'production') !== false && strpos($s, 'analyse') !== false) return 'DIPAD';
    if (strpos($s, 'geomaticien') !== false || strpos($s, 'geomaticienne') !== false) return 'GM';
    
    return '';
}

function getStatutAffiliation($contact) {
    $statut = getStatutAbrege($contact);
    $s_complet = removeAccents(mb_strtolower(getGroup3String($contact), 'UTF-8'));
    $aff = '';
    if (!empty($contact->jcfields)) {
        foreach ($contact->jcfields as $f) {
            // Suppression du filtre group_id == 3 pour plus de robustesse
            if (strpos(mb_strtolower($f->name, 'UTF-8'), 'affil') !== false) {
                $val = getCleanFieldValue($f);
                if (!empty($val)) { $aff = $val; break; }
            }
        }
    }
    if (empty($aff)) {
        if (strpos($s_complet, 'cnrs') !== false) $aff = 'CNRS';
        elseif (strpos($s_complet, 'ubfc') !== false) $aff = 'UBFC';
        elseif (strpos($s_complet, 'universite de franche-comte') !== false || strpos($s_complet, 'univ-fcomte') !== false) $aff = 'UFC';
    }
    if (!empty($aff) && strpos(mb_strtolower($statut, 'UTF-8'), mb_strtolower($aff, 'UTF-8')) !== false) return $statut;
    return !empty($aff) ? trim($statut . ' ' . $aff) : $statut;
}

// Tri alphabétique par sortname2
usort($this->items, function($a, $b) {
    $getNom = function($contact) {
        // Cherche dans les champs personnalisés
        if (!empty($contact->jcfields)) {
            foreach ($contact->jcfields as $f) {
                if ($f->name === 'sortname2') return removeAccents(mb_strtolower(getCleanFieldValue($f), 'UTF-8'));
            }
        }
        // Cherche dans les propriétés directes
        if (isset($contact->sortname2)) return removeAccents(mb_strtolower($contact->sortname2, 'UTF-8'));
        
        // Fallback de sécurité si sortname2 est vide
        $parts = explode(' ', trim($contact->name));
        return mb_strtolower(removeAccents(end($parts)), 'UTF-8');
    };

    return strcmp($getNom($a), $getNom($b));
});

$orga = [ 'admin_finances' => [], 'info_dev' => [], 'donnees_carto' => [], 'doc_biblio' => [], 'axe_paysage' => [], 'axe_urbano' => [], 'axe_territoire' => [], 'emerites' => [], 'associes' => [] ];
$direction = []; $direction_adjointe = []; $resp_admin = []; $resp_locaux = []; $resp_com = [];
$coord_admin = []; $coord_info = []; $coord_paysage = []; $coord_urbano = []; $coord_territoires = [];

foreach ($this->items as $item) {
    // Extraction du Prénom (sortname1) et Nom (sortname2)
    $prenom = ''; $nom = '';
    
    if (!empty($item->jcfields)) {
        foreach ($item->jcfields as $f) {
            if ($f->name === 'sortname1') $prenom = getCleanFieldValue($f);
            if ($f->name === 'sortname2') $nom = getCleanFieldValue($f);
        }
    }
    // Si ce ne sont pas des jcfields mais des propriétés natives
    if (empty($prenom) && isset($item->sortname1)) $prenom = $item->sortname1;
    if (empty($nom) && isset($item->sortname2)) $nom = $item->sortname2;

    // Construction du nom final : "Prénom NOM"
    if (!empty($prenom) || !empty($nom)) {
        $item->name = trim($prenom . ' ' . mb_strtoupper(trim($nom), 'UTF-8'));
    } else {
        // Fallback de sécurité
        $item->name = formatNameCaps($item->name);
    }

    $champs = [];
    if (!empty($item->jcfields)) { 
        foreach ($item->jcfields as $jcfield) { $champs[$jcfield->name] = $jcfield; } 
    }

    $roles_communs = [];
    if (isset($champs['pole-services-communs']) && !empty($champs['pole-services-communs']->rawvalue)) {
        $raw = $champs['pole-services-communs']->rawvalue;
        $roles_communs = is_array($raw) ? $raw : (array)$raw;
    }
    
    $site_geo = '';
    if (isset($champs['sitegeographique']) && !empty($champs['sitegeographique']->value)) { $site_geo = getCleanFieldValue($champs['sitegeographique']); } 
    elseif (isset($champs['site-geographique']) && !empty($champs['site-geographique']->value)) { $site_geo = getCleanFieldValue($champs['site-geographique']); }

    if (in_array('POLE_DIRECTEUR', $roles_communs)) $direction[] = ['contact' => $item, 'titre' => $t['dir']];
    if (in_array('POLE_DIRECTEUR_FEMININ', $roles_communs)) $direction[] = ['contact' => $item, 'titre' => $t['dir_f']];
    if (in_array('POLE_DIRECTEUR_ADJ', $roles_communs)) $direction_adjointe[] = ['contact' => $item, 'titre' => $t['dir_adj'], 'site' => $site_geo];
    if (in_array('POLE_DIRECTEUR_ADJ_FEMININ', $roles_communs)) $direction_adjointe[] = ['contact' => $item, 'titre' => $t['dir_adj_f'], 'site' => $site_geo];
    
    if (in_array('POLE_ADMIN_FORMATION', $roles_communs)) $resp_admin[] = $item;
    if (in_array('POLE_LOCAUX_PREVENTION', $roles_communs)) $resp_locaux[] = $item;
    if (in_array('POLE_COMMUNICATION', $roles_communs)) $resp_com[] = $item;
    
    if (in_array('POLE_COORD_ADMIN_FINANCIER', $roles_communs)) $coord_admin[] = $item;
    if (in_array('POLE_COORD_GPI', $roles_communs)) $coord_info[] = $item;
    if (in_array('POLE_RESP_PAYSAGE', $roles_communs)) $coord_paysage[] = $item;
    if (in_array('POLE_RESP_MVT', $roles_communs)) $coord_urbano[] = $item;
    if (in_array('POLE_RESP_IT', $roles_communs)) $coord_territoires[] = $item;

    $roles_grade = [];
    if (!empty($item->jcfields)) {
        foreach ($item->jcfields as $f) {
            if (strpos($f->name, 'grade') !== false) {
                $raw = is_array($f->rawvalue) ? $f->rawvalue : [$f->rawvalue];
                $roles_grade = array_merge($roles_grade, $raw);
            }
        }
    }

    // Transformation des rôles en une seule chaîne pour une recherche insensible à la casse
    $roles_str = implode(' ', $roles_grade);

    // Détection Émérites et Associés (Insensible à la casse)
    $is_emerite = (mb_stripos($roles_str, 'Directeur(-trice) de recherche émérite', 0, 'UTF-8') !== false || mb_stripos($roles_str, 'Professeur(e) des universités émérite', 0, 'UTF-8') !== false);
    $is_associe = (mb_stripos($roles_str, 'Chercheur(-se) associé(e)', 0, 'UTF-8') !== false);

    if ($is_emerite) { $orga['emerites'][] = $item; continue; }
    if ($is_associe) { $orga['associes'][] = $item; continue; }

    $valeurs_groupe_3 = getGroup3String($item);
    
    // Insensible à la casse pour les axes
    if (mb_stripos($valeurs_groupe_3, 'Paysage et Environnement', 0, 'UTF-8') !== false)            $orga['axe_paysage'][] = $item;
    if (mb_stripos($valeurs_groupe_3, 'Urbanisation, Réseaux, Mobilités', 0, 'UTF-8') !== false)    $orga['axe_urbano'][] = $item;
    if (mb_stripos($valeurs_groupe_3, 'Territoires, Acteurs, Médiations', 0, 'UTF-8') !== false)    $orga['axe_territoire'][] = $item;
    
    if (in_array('POLE_AF', $roles_communs)) $orga['admin_finances'][] = $item;
    if (in_array('POLE_INFO', $roles_communs)) $orga['info_dev'][] = $item;
    if (in_array('POLE_DATA', $roles_communs)) $orga['donnees_carto'][] = $item;
    if (in_array('POLE_DOCUMENTALISTE', $roles_communs)) $orga['doc_biblio'][] = $item;
}

// Vue PDF
if ($is_pdf) {
    $t['date_pdf'] = 'Organigramme au ' . HTMLHelper::_('date', 'now', 'd F Y');
    function groupContactsByStatut_PDF($contacts, $t) {
        $grouped = [];
        foreach ($contacts as $contact) {
            $roles = [];
            if (!empty($contact->jcfields)) {
                foreach ($contact->jcfields as $f) {
                    if (strpos($f->name, 'grade') !== false) {
                        $raw = is_array($f->rawvalue) ? $f->rawvalue : [$f->rawvalue];
                        foreach($raw as $v) { $roles[] = trim($v); }
                    }
                }
            }

            // On met tous les rôles de la personne en minuscules pour comparer facilement
            $roles_lower = array_map(function($v) { return mb_strtolower(trim($v), 'UTF-8'); }, $roles);

            // On définit nos listes de référence en minuscules
            $ens_list = ['directeur(-trice) de recherche', 'chargé(e) de recherche', 'professeur(e) des universités', 'maître(sse) de conférences (hdr)', 'maître(sse) de conférences', 'docteur(e)', 'professeur(e) contractuel(le)'];
            $ing_list = ['ingénieur(e) de recherche', "ingénieur(e) d'études", 'assistant(e) ingénieur(e)', 'technicien(ne)', 'adjoint(e) administratif(ve)'];

            if (in_array('postdoctorant(e)', $roles_lower)) {
                $cat = $t['grp_pdf_postdoc'];
            } elseif (in_array("attaché(e) temporaire d'enseignement et de recherche", $roles_lower)) {
                $cat = $t['grp_pdf_postdoc'];
            } elseif (in_array('doctorant(e)', $roles_lower)) {
                $cat = $t['grp_pdf_doc'];
            } elseif (array_intersect($ens_list, $roles_lower)) {
                $cat = $t['grp_pdf_ens'];
            } elseif (array_intersect($ing_list, $roles_lower)) {
                $cat = $t['grp_pdf_ing'];
            } else {
                $cat = $t['grp_pdf_autres'];
            }
            $grouped[$cat][] = $contact;
        }
        $ordre = [$t['grp_pdf_ens'], $t['grp_pdf_doc'], $t['grp_pdf_ingc'], $t['grp_pdf_postdoc'], $t['grp_pdf_ing'], $t['grp_pdf_autres']];
        $sorted = [];
        foreach ($ordre as $cat_name) { if (isset($grouped[$cat_name])) { $sorted[$cat_name] = $grouped[$cat_name]; } }
        return $sorted;
    }
    $emerites_pdf = []; foreach ($orga['emerites'] as $c) { $emerites_pdf[] = escapeName($c->name) . ' (' . getStatutAffiliation($c) . ')'; }
    $associes_pdf = []; foreach ($orga['associes'] as $c) { $associes_pdf[] = escapeName($c->name); }
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            @page { margin: 25px 30px 10px 30px; }
            body { font-family: Helvetica, Arial, sans-serif; font-size: 9.6px; color: #000; line-height: 1.25; }
            table.inner-table { width: 100%; border-collapse: collapse; border-spacing: 0; }
            table.columns-table { width: 100%; border-collapse: separate; border-spacing: 4px; margin-top: -2px;}
            td { vertical-align: top; }
            a { color: #000; text-decoration: none; }
            .theme-bg { background-color: #668295; color: #fff; } 
            .emerites-bg { background-color: #4f81bd; color: #fff; } 
            .header-title { font-size: 38px; font-weight: bold; margin-bottom: 2px; }
            .header-subtitle { font-size: 17px; margin-bottom: 20px; }
            .logos-text { text-align: right; font-size: 15px; line-height: 1.3; margin-top: 0px; }
            .bar-full { border-radius: 6px; text-align: center; padding: 5px; font-size: 15px; font-weight: bold; margin-bottom: 5px; }
            .bar-footer { border-radius: 6px; font-size: 10px; overflow: hidden; }
            .outer-wrap { border: 1px solid #668295; border-radius: 6px; padding: 3px; margin-bottom: 8px; }
            td.column-td { border: 1px solid #668295; border-radius: 5px; padding: 0; }
            .column-header { text-align: center; padding: 5px; font-size: 13px; font-weight: bold; border-radius: 4px 4px 0 0; }
            .column-header-axe { text-align: left; padding: 4.5px 6px; border-radius: 4px 4px 0 0; font-size: 14px; }
            .column-content { padding: 4px 6px; }
            .axe-title { font-size: 14px; font-weight: bold; margin-bottom: 2px; }
            .axe-coord { font-size: 10px; font-weight: normal; }
            .cat-title { font-weight: bold; font-size: 10.5px; margin-top: 8px; margin-bottom: 3px; }
            .person-row td { padding-bottom: 1.2px; }
            .statut { text-align: right; white-space: nowrap; padding-left: 4px; font-size: 9px; color: #444; }
        </style>
    </head>
    <body>
        <table class="inner-table" style="margin-bottom: 0px;">
            <tr>
                <td style="width: 55%;">
                    <div class="header-title"><?php echo $t['orga_pdf']; ?></div>
                    <div class="header-subtitle"><?php echo $t['orga_sub_pdf']; ?></div>
                </td>
                <td style="width: 45%;" class="logos-text">
                    CNRS<br>
                    Université Marie & Louis Pasteur (UMLP)<br>
                    Université Bourgogne Europe (UBE)
                </td>
            </tr>
        </table>
        <div style="font-size: 13px; margin-bottom: 4px;">
            <strong>Directeur :</strong> <?php foreach ($direction as $dir) echo escapeName($dir['contact']->name) . ' '; ?>
        </div>
        <table class="inner-table" style="margin-bottom: 6px;">
            <tr>
                <td style="width: 35%;">
                    <div style="font-weight: bold; font-size: 13.5px; margin-bottom: 5px;">Directeurs adjoints</div>
                    <?php foreach ($direction_adjointe as $dir_adj): ?>
                        <div style="padding-left: 10px; margin-bottom: 3px; font-size: 12px;">
                            • <?php echo !empty($dir_adj['site']) ? 'Site de ' . escapeName($dir_adj['site']) . ' : ' : ''; ?><?php echo escapeName($dir_adj['contact']->name); ?>
                        </div>
                    <?php endforeach; ?>
                </td>
                <td style="width: 65%;">
                    <div style="font-weight: bold; font-size: 13.5px; margin-bottom: 5px;">Responsabilités</div>
                    <table class="inner-table" style="font-size: 12px;">
                        <?php if(!empty($resp_admin)): ?>
                            <tr><td style="width: 8px; vertical-align: top;">•</td><td style="padding-bottom: 2px;">Administration et formation : <?php $r_names = []; foreach($resp_admin as $r) $r_names[] = escapeName($r->name); echo implode(', ', $r_names); ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($resp_locaux)): ?>
                            <tr><td style="width: 8px; vertical-align: top;">•</td><td style="padding-bottom: 2px;">Locaux, prévention, CSSI : <?php $r_names = []; foreach($resp_locaux as $r) $r_names[] = escapeName($r->name); echo implode(', ', $r_names); ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($resp_com)): ?>
                            <tr><td style="width: 8px; vertical-align: top;">•</td><td style="padding-bottom: 2px;">Communication : <?php $r_names = []; foreach($resp_com as $r) $r_names[] = escapeName($r->name); echo implode(', ', $r_names); ?></td></tr>
                        <?php endif; ?>
                    </table>
                </td>
            </tr>
        </table>
        <div style="text-align: right; font-size: 13px; font-weight: bold; margin-bottom: 6px;"><i><?php echo $t['date_pdf']; ?></i></div>
        <div class="bar-full theme-bg">Services communs</div>
        <div class="outer-wrap">
            <table class="columns-table">
                <tr>
                    <td class="column-td" style="width: 28%;">
                        <div class="column-header theme-bg">Administratif et financier</div>
                        <div class="column-content" style="padding-bottom: 4px;">
                            <?php foreach($coord_admin as $ca): ?>
                                <div style="font-size: 9px; margin-bottom: 6px; white-space: nowrap;">Coord. <?php echo escapeName($ca->name); ?></div>
                            <?php endforeach; ?>
                            <table class="inner-table">
                                <?php foreach ($orga['admin_finances'] as $c) : ?>
                                    <tr class="person-row">
                                        <td style="white-space: nowrap; padding-right: 5px;"><?php echo escapeName($c->name); ?></td>
                                        <td class="statut" style="white-space: nowrap;"><?php echo getStatutAffiliation($c); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </td>
                    <td class="column-td" style="width: 72%;">
                        <div class="column-header theme-bg">Gestion et production de l'information</div>
                        <div class="column-content" style="padding-bottom: 4px;">
                            <?php foreach($coord_info as $ci): ?>
                                <div style="text-align: center; font-size: 9px; margin-bottom: 8px;">Coordinateur : <?php echo escapeName($ci->name); ?></div>
                            <?php endforeach; ?>
                            <table class="inner-table" style="width: 100%;">
                                <tr>
                                    <td style="width: 32%; padding-right: 15px; vertical-align: top;">
                                        <div style="font-size: 9px; font-weight:bold; margin-bottom:4px; line-height: 1.1;">Informatique : administration et développement</div>
                                        <table class="inner-table">
                                            <?php foreach ($orga['info_dev'] as $c) : ?>
                                                <tr class="person-row">
                                                    <td style="white-space: nowrap; padding-right: 5px;"><?php echo escapeName($c->name); ?></td>
                                                    <td class="statut" style="white-space: nowrap;"><?php echo getStatutAffiliation($c); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </td>
                                    <td style="width: 37%; padding-right: 15px; vertical-align: top;">
                                        <div style="font-size: 9px; font-weight:bold; margin-bottom:4px; line-height: 1.1;">Acquisition et gestion de données, cartographie</div>
                                        <table class="inner-table">
                                            <?php foreach ($orga['donnees_carto'] as $c) : ?>
                                                <tr class="person-row">
                                                    <td style="white-space: nowrap; padding-right: 5px;"><?php echo escapeName($c->name); ?></td>
                                                    <td class="statut" style="white-space: nowrap;"><?php echo getStatutAffiliation($c); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </td>
                                    <td style="width: 31%; vertical-align: top;">
                                        <div style="font-size: 9px; font-weight:bold; margin-bottom:4px; line-height: 1.1;">Documentation et bibliographie</div>
                                        <table class="inner-table">
                                            <?php foreach ($orga['doc_biblio'] as $c) : ?>
                                                <tr class="person-row">
                                                    <td style="white-space: nowrap; padding-right: 5px;"><?php echo escapeName($c->name); ?></td>
                                                    <td class="statut" style="white-space: nowrap;"><?php echo getStatutAffiliation($c); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="bar-full theme-bg">Axes de recherche</div>
        <div class="outer-wrap">
            <table class="columns-table" style="margin-bottom: 6px;">
                <tr>
                    <?php 
                    $axes = [
                        ['titre' => 'Paysage et Environnement', 'data' => $orga['axe_paysage'], 'coord' => $coord_paysage],
                        ['titre' => 'Urbanisation, Réseaux, Mobilités', 'data' => $orga['axe_urbano'], 'coord' => $coord_urbano],
                        ['titre' => 'Territoires, Acteurs, Médiations', 'data' => $orga['axe_territoire'], 'coord' => $coord_territoires]
                    ];
                    foreach ($axes as $axe): 
                    ?>
                    <td class="column-td" style="width: 33.33%;">
                        <div class="column-header-axe theme-bg">
                            <div class="axe-title"><?php echo $axe['titre']; ?></div>
                            <?php foreach($axe['coord'] as $coord): ?>
                                <div class="axe-coord"><?php echo escapeName($coord->name); ?>, <?php echo getStatutAffiliation($coord); ?></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="column-content" style="padding-bottom: 15px;">
                            <table class="inner-table">
                                <?php 
                                $grp = groupContactsByStatut_PDF($axe['data'], $t);
                                foreach ($grp as $titre => $contacts) : 
                                    echo '<tr><td colspan="2"><div class="cat-title">' . $titre . '</div></td></tr>';
                                    foreach ($contacts as $c) : ?>
                                        <tr class="person-row">
                                            <td style="white-space: nowrap; padding-right: 5px;"><?php echo escapeName($c->name); ?></td>
                                            <td class="statut">
                                                <?php echo (in_array($titre, [$t['grp_pdf_doc'], $t['grp_pdf_postdoc'], $t['grp_pdf_ingc']])) ? getAffiliationOnly($c) : getStatutAffiliation($c); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; 
                                endforeach; ?>
                            </table>
                        </div>
                    </td>
                    <?php endforeach; ?>
                </tr>
            </table>
            <div style="padding: 0 2px;">
                <?php if (!empty($emerites_pdf)): ?>
                    <div class="bar-footer emerites-bg" style="height: 38px; display: table; width: 100%; margin-bottom: 4px;">
                        <div style="display: table-cell; vertical-align: middle; padding: 4px 6px;">
                            <strong>ÉMÉRITES :</strong> <?php echo implode(', ', $emerites_pdf); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($associes_pdf)): ?>
                    <div class="bar-footer theme-bg" style="height: 38px; display: table; width: 100%; margin-bottom: 2px;">
                        <div style="display: table-cell; vertical-align: middle; padding: 4px 6px;">
                            <strong>Chercheurs associés :</strong> <?php echo implode(', ', $associes_pdf); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div style="text-align: right; margin-top: 6px; font-size: 7.5px; color: #333;">
                    CR : Chargé de recherche, DR : Directeur de recherche, MCF : Maître de conférences, PR : Professeur des universités
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    $pdf_html = ob_get_clean();
    require_once JPATH_ROOT . '/libraries/dompdf/autoload.inc.php';
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true); 
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($pdf_html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    while (ob_get_level()) { ob_end_clean(); }
    $dompdf->stream("Organigramme_TheMA.pdf", array("Attachment" => true));
    exit;

} else {
// VUE WEB

    function groupContactsByStatut_Web($contacts, $t) {
        $grouped = [];
        foreach ($contacts as $contact) {
            $roles = [];
            if (!empty($contact->jcfields)) {
                foreach ($contact->jcfields as $f) {
                    if (strpos($f->name, 'grade') !== false) {
                        $raw = is_array($f->rawvalue) ? $f->rawvalue : [$f->rawvalue];
                        foreach($raw as $v) { $roles[] = trim($v); }
                    }
                }
            }

            // On met tous les rôles en minuscules
            $roles_lower = array_map(function($v) { return mb_strtolower(trim($v), 'UTF-8'); }, $roles);

            $ens_list = ['directeur(-trice) de recherche', 'chargé(e) de recherche', 'professeur(e) des universités', 'maître(sse) de conférences (hdr)', 'maître(sse) de conférences', 'docteur(e)', 'professeur(e) contractuel(le)'];
            $ing_list = ['ingénieur(e) de recherche', "ingénieur(e) d'études", 'assistant(e) ingénieur(e)', 'technicien(ne)', 'adjoint(e) administratif(ve)'];

            if (in_array('postdoctorant(e)', $roles_lower)) {
                $cat = $t['grp_postdoc'];
            } elseif (in_array("attaché(e) temporaire d'enseignement et de recherche", $roles_lower)) {
                $cat = $t['grp_ater'];
            } elseif (in_array('doctorant(e)', $roles_lower)) {
                $cat = $t['grp_doc'];
            } elseif (array_intersect($ens_list, $roles_lower)) {
                $cat = $t['grp_enseignants'];
            } elseif (array_intersect($ing_list, $roles_lower)) {
                $cat = $t['grp_ing'];
            } else {
                $cat = $t['grp_autres'];
            }
            $grouped[$cat][] = $contact;
        }
        $ordre = [$t['grp_enseignants'], $t['grp_doc'], $t['grp_postdoc'], $t['grp_ater'], $t['grp_ing'], $t['grp_autres']];
        $sorted = [];
        foreach ($ordre as $cat_name) { if (isset($grouped[$cat_name])) { $sorted[$cat_name] = $grouped[$cat_name]; } }
        return $sorted;
    }

    $emerites_web = []; foreach ($orga['emerites'] as $c) { $emerites_web[] = renderContactNameWeb($c, 'link-on-green') . ' (' . getStatutAffiliation($c) . ')'; }
    $associes_web = []; foreach ($orga['associes'] as $c) { $associes_web[] = renderContactNameWeb($c, 'link-on-green'); }
    ?>
    <div class="com-content-article__body">
        <style>
            .contact-category > h1 { display: none !important; }
            body .com-content-article__body a.link-on-green,
            body .com-content-article__body span.link-on-green,
            body .com-content-article__body .footer_vert a.link-on-green,
            body .com-content-article__body .footer_vert span.link-on-green { 
                color: #ffffff !important; text-decoration: none !important; transition: color 0.2s ease-in-out; white-space: normal !important; display: inline !important;
            }
            body .com-content-article__body a.link-on-green:hover,
            body .com-content-article__body .footer_vert a.link-on-green:hover { color: #000000 !important; text-decoration: underline !important; }
            .coord-box { text-align: center !important; width: 100%; margin-top: 0; padding-bottom: 10px; font-weight: normal; }
            @media (max-width: 992px) {
                .orga-table, .orga-table tbody, .orga-table thead, .orga-table tr, .orga-table th, .orga-table td { display: block !important; width: 100% !important; box-sizing: border-box; }
                td.orga-col { margin-bottom: 25px !important; padding-left: 0 !important; padding-right: 0 !important; }
                table.inner-data, table.inner-data tbody, table.inner-data tr { display: table !important; }
                table.inner-data td { display: table-cell !important; padding: 2px 5px !important; margin-bottom: 0 !important; }
                table.inner-data td:last-child { width: 1% !important; white-space: nowrap !important; }
                .banner { width: 100% !important; height: auto !important; }
            }
            .btn-pdf-custom, .btn-pdf-custom:hover { background-color: #4caf50 !important; border-color: #4caf50 !important; color: #ffffff !important; }
            table.inner-data span { font-size: 16px !important; }
            
           
.titre_page {
    position: absolute !important;
    top: auto !important;
    bottom: 0 !important;
    left: 0 !important;
    margin: 0 !important;
}
.titre_page h1 {
    margin: 0 !important; 
}
img.banner {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    margin: 0 !important;
}


        </style>

        <div style="position: relative; line-height: 0; font-size: 0;">
            <img src="<?php echo Uri::root(true); ?>/images/structure/bandeaux_haut_de_page/Bandeaux2025/bandeauOrganigramme2025.png" alt="" class="banner" width="1134" height="403" loading="lazy" decoding="async">
            <div class="titre_page" style="line-height: normal; font-size: medium;"><h1><?php echo $t['orga']; ?></h1></div>
        </div>
        <p>&nbsp;</p>

        <table class="orga-table" style="width: 100%; table-layout: fixed; border: none !important; margin-bottom: 30px;">
            <tbody>
                <tr>
                    <td class="orga-col" style="width: 50%; vertical-align: top; padding: 0 15px 0 0; border: none !important;">
                        <h2 style="margin-top: 0; padding-bottom: 10px; font-size: 17px;"><?php echo $t['dir_title']; ?></h2>
                        <?php foreach ($direction as $dir): ?>
                            <p style="margin-bottom: 8px;"><strong><?php echo $dir['titre']; ?> :</strong> <?php echo renderContactNameWeb($dir['contact']); ?></p>
                        <?php endforeach; ?>
                        <?php foreach ($direction_adjointe as $dir_adj): ?>
                            <p style="margin-bottom: 8px;"><strong><?php echo $dir_adj['titre']; ?> :</strong> <?php echo renderContactNameWeb($dir_adj['contact']); ?></p>
                        <?php endforeach; ?>
                    </td>
                    <td class="orga-col" style="width: 50%; vertical-align: top; padding: 0; border: none !important;">
                        <h2 style="margin-top: 0; padding-bottom: 10px; font-size: 17px;"><?php echo $t['resp_title']; ?></h2>
                        <?php foreach ($resp_admin as $resp): ?>
                            <p style="margin-bottom: 8px;"><strong><?php echo $t['resp_admin']; ?> :</strong> <?php echo renderContactNameWeb($resp); ?></p>
                        <?php endforeach; ?>
                        <?php foreach ($resp_locaux as $resp): ?>
                            <p style="margin-bottom: 8px;"><strong><?php echo $t['resp_locaux']; ?> :</strong> <?php echo renderContactNameWeb($resp); ?></p>
                        <?php endforeach; ?>
                        <?php foreach ($resp_com as $resp): ?>
                            <p style="margin-bottom: 0;"><strong><?php echo $t['resp_com']; ?> :</strong> <?php echo renderContactNameWeb($resp); ?></p>
                        <?php endforeach; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="orga-table" style="width: 100%; table-layout: fixed;">
            <thead><tr><th colspan="2"><h2><?php echo $t['services_title']; ?></h2></th></tr></thead>
            <tbody>
                <tr>
                    <td colspan="2" style="padding: 0; border: none;">
                        <table class="orga-table" style="width: 100%; table-layout: fixed; border-spacing: 0;">
                            <tbody>
                                <tr>
                                    <td class="orga-col block-container" style="width: 35%; vertical-align: top; padding: 0;">
                                        <div style="background-color: #4caf50; padding: 12px 5px; text-align: center; color: #ffffff; font-weight: bold; font-size: 1.15em; margin-bottom: 10px;"><?php echo $t['serv_admin']; ?></div>
                                        <div style="padding: 0 5px;">
                                            <?php foreach($coord_admin as $ca): ?>
                                                <div class="coord-box" style="margin-bottom:15px;"><?php echo $t['coord']; ?> : <?php echo renderContactNameWeb($ca); ?></div>
                                            <?php endforeach; ?>
                                            <table class="inner-data" style="width: 100%;">
                                                <tbody>
                                                    <?php foreach ($orga['admin_finances'] as $c) : ?>
                                                        <tr>
                                                            <td style="width: auto; padding-right: 5px; vertical-align: top;"><p style="margin: 0; padding-bottom: 3px; line-height: 1.2; word-break: break-word;"><?php echo renderContactNameWeb($c); ?></p></td>
                                                            <td style="width: 1%; white-space: nowrap; vertical-align: top; text-align: right;"><span style="color: #999999; display: block; line-height: 1.2;"><?php echo getStatutAffiliation($c); ?></span></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                    <td class="orga-col block-container" style="width: 65%; vertical-align: top; padding: 0;">
                                        <div style="background-color: #4caf50; padding: 12px 5px; text-align: center; color: #ffffff; font-weight: bold; font-size: 1.15em; margin-bottom: 10px;"><?php echo $t['serv_gpi']; ?></div>
                                        <div style="padding: 0 5px;">
                                            <?php foreach($coord_info as $ci): ?>
                                                <div class="coord-box" style="margin-bottom:15px;"><?php echo $t['coord']; ?> : <?php echo renderContactNameWeb($ci); ?></div>
                                            <?php endforeach; ?>
                                            <table style="width: 100%; table-layout: fixed; border-collapse: collapse; border: none !important;">
                                                <tbody>
                                                    <tr>
                                                        <?php 
                                                        $poles = [ $t['serv_info'] => $orga['info_dev'], $t['serv_data'] => $orga['donnees_carto'], $t['serv_doc'] => $orga['doc_biblio'] ];
                                                        foreach ($poles as $titre => $items): ?>
                                                        <td class="orga-col block-container-sans-tour" style="width: 33.33%; vertical-align: top; padding: 0 5px; border: none !important;">
                                                            <div style="font-weight: bold; text-align: center; margin-bottom: 15px; line-height: 1.2; font-size: 1.05em; color: #333333;"><?php echo $titre; ?></div>
                                                            <table class="inner-data" style="width: 100%; border: none !important;">
                                                                <tbody>
                                                                    <?php foreach ($items as $c) : ?>
                                                                        <tr>
    <td colspan="2" style="padding: 2px 5px 3px 5px; border: none !important;">
        
        <div style="display: flex; justify-content: space-between; align-items: baseline; width: 100%;">
            
            <div style="white-space: nowrap; font-size: 16px">
                <?php echo renderContactNameWeb($c); ?>
            </div>
            
            <div style="white-space: nowrap; color: #999999; font-size: 16px !important; text-align: right; margin-left: 10px;">
                <?php echo (in_array($titre, [$t['grp_doc'], $t['grp_postdoc'], $t['grp_ater']])) ? getAffiliationOnly($c) : getStatutAffiliation($c); ?>
            </div>
            
        </div>
        
    </td>
</tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

        <p>&nbsp;</p>

        <table class="orga-table" style="width: 100%; table-layout: fixed;">
            <thead><tr><th colspan="3"><h2><?php echo $t['axes_title']; ?></h2></th></tr></thead>
            <tbody>
                <tr>
                    <td colspan="3" style="padding: 0; border: none;">
                        <table class="orga-table" style="width: 100%; table-layout: fixed;">
                            <tbody>
                                <tr>
                                    <?php 
                                    $axes = [
                                        ['titre' => $t['axe_paysage'], 'url' => $url_paysage, 'data' => $orga['axe_paysage'], 'coord' => $coord_paysage],
                                        ['titre' => $t['axe_urbano'], 'url' => $url_urbano, 'data' => $orga['axe_urbano'], 'coord' => $coord_urbano],
                                        ['titre' => $t['axe_territoire'], 'url' => $url_territoire, 'data' => $orga['axe_territoire'], 'coord' => $coord_territoires]
                                    ];
                                    foreach ($axes as $axe): ?>
                                    <td class="orga-col block-container" style="vertical-align: top; width: 33.33%; padding: 0;">
                                        <div style="background-color: #4caf50; padding: 12px 5px; text-align: center; margin-bottom: 10px; width: 100%; box-sizing: border-box;">
                                            <div style="font-weight: bold; font-size: 1.15em; margin-bottom: 4px;"><a class="link-on-green" href="<?php echo Route::_($axe['url']); ?>"><?php echo $axe['titre']; ?></a></div>
                                            <?php foreach($axe['coord'] as $coord): ?>
                                                <div style="font-size: 0.9em; font-weight: normal;"><?php echo renderContactNameWeb($coord, 'link-on-green'); ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                        <table class="inner-data" style="width: 100%;">
                                            <tbody>
                                                <?php 
                                                $grp = groupContactsByStatut_Web($axe['data'], $t);
                                                $isFirst = true;
                                                foreach ($grp as $titre => $contacts) : 
                                                    echo '<tr><td colspan="2" style="padding-left: 5px; padding-top: ' . (!$isFirst ? '15px' : '0') . ' !important;"><div style="font-weight: bold !important; color: #333333; margin-bottom: 5px;">' . $titre . '</div></td></tr>';
                                                    $isFirst = false;
                                                    foreach ($contacts as $c) : ?>
                                                        <tr>
    <td colspan="2" style="padding: 2px 5px 3px 5px; border: none !important;">
        
        <div style="display: flex; justify-content: space-between; align-items: baseline; width: 100%;">
            
            <div style="white-space: nowrap; font-size: 16px">
                <?php echo renderContactNameWeb($c); ?>
            </div>
            
            <div style="white-space: nowrap; color: #999999; font-size: 16px !important; text-align: right; margin-left: 10px;">
                <?php echo (in_array($titre, [$t['grp_doc'], $t['grp_postdoc'], $t['grp_ater']])) ? getAffiliationOnly($c) : getStatutAffiliation($c); ?>
            </div>
            
        </div>
        
    </td>
</tr>
                                                    <?php endforeach; 
                                                endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <?php if (!empty($emerites_web) || !empty($associes_web)): ?>
                <tr class="footer_vert">
                    <td colspan="3" style="text-align: center !important; padding: 15px !important; white-space: normal !important; border: none !important; background-color: #4caf50;">
                        <div style="display: block; width: 100%; box-sizing: border-box; white-space: normal !important; overflow-wrap: break-word !important; color: #ffffff;">
                            <?php if (!empty($emerites_web)): ?>
                            <div style="margin-bottom: 5px;"><span style="font-weight: normal;"><?php echo $t['emerites']; ?> : </span><?php echo implode(', ', $emerites_web); ?>.</div>
                            <?php endif; ?>
                            <?php if (!empty($associes_web)): ?>
                            <div><span style="font-weight: normal;"><?php echo $t['associes']; ?> : </span><?php echo implode(', ', $associes_web); ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                <tr class="footer_blanc">
    <td colspan="3" style="padding: 15px !important; background-color: transparent !important; border: none !important;">
        <?php if (!$is_en): ?>
            <div style="text-align: center !important; margin-bottom: 10px; color: #495057;"><?php echo $t['legend']; ?></div>
        <?php endif; ?>
        <div style="text-align: right !important; color: #495057; font-weight: normal;"><?php echo $t['date_web']; ?></div>
    </td>
</tr>
            </tbody>
        </table>
        <?php
$user = Factory::getUser();
// On vérifie que l'utilisateur est connecté ET que nous ne sommes PAS sur la version anglaise
if (!$user->guest && !$is_en) {
    $currentUri = Uri::getInstance();
    $currentUri->setVar('export', 'pdf');
    $pdf_url = $currentUri->toString();
    ?>
    <div style="margin-top: 20px; text-align: center;">
        <a href="<?php echo htmlspecialchars($pdf_url, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-pdf-custom" target="_blank">Générer l'organigramme en PDF</a>
    </div>
    <?php
}
?>
    </div>
<?php
}
?>