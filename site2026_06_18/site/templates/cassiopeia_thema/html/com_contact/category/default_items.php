<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_contact
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Contact\Administrator\Helper\ContactHelper;
use Joomla\Component\Contact\Site\Helper\RouteHelper;

// On récupère la balise de la langue active ('fr-FR' ou 'en-GB')
$lang = Factory::getLanguage()->getTag();

// On attribue l'Itemid de l'Annuaire en fonction de la langue
if ($lang === 'en-GB') {
    $annuaireMenuId = 1422; // ID menu Annuaire anglais
} else {
    $annuaireMenuId = 1421; // ID menu Annuaire français
}

/** @var \Joomla\Component\Contact\Site\View\Category\HtmlView $this */
/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->getDocument()->getWebAssetManager();
$wa->useScript('com_contact.contacts-list')
    ->useScript('core');

$listOrder  = $this->escape($this->state->get('list.ordering'));
$listDirn   = $this->escape($this->state->get('list.direction'));

$filteredItems = [];
foreach ($this->items as $item) {
    $afficher = false;
    $prenom = '';
    $nom = '';

    if (!empty($item->jcfields)) {
        foreach ($item->jcfields as $field) {
            // 1. On vérifie si le contact doit être affiché
            if ($field->name === 'afficher-annuaire') {
                if (is_array($field->rawvalue) && in_array('1', $field->rawvalue)) {
                    $afficher = true;
                } elseif ($field->rawvalue == '1' || $field->value == '1' || $field->value === 'Oui') {
                    $afficher = true;
                }
            }
            
            // 2. On récupère le prénom (sortname1) et le nom (sortname2)
            if ($field->name === 'sortname1' && !empty($field->value)) {
                $val = is_array($field->value) ? implode(' ', $field->value) : $field->value;
                $prenom = html_entity_decode(strip_tags($val), ENT_QUOTES, 'UTF-8');
            }
            if ($field->name === 'sortname2' && !empty($field->value)) {
                $val = is_array($field->value) ? implode(' ', $field->value) : $field->value;
                $nom = html_entity_decode(strip_tags($val), ENT_QUOTES, 'UTF-8');
            }
        }
    }
    
    // Fallback de sécurité sur les propriétés natives (au cas où)
    if (empty($prenom) && !empty($item->sortname1)) $prenom = $item->sortname1;
    if (empty($nom) && !empty($item->sortname2)) $nom = $item->sortname2;

    // 3. Écrasement du nom natif avec notre format : Prénom NOM (en majuscules)
    if (!empty($prenom) || !empty($nom)) {
        $item->name = trim($prenom . ' ' . mb_strtoupper(trim($nom), 'UTF-8'));
    }
    
    // Si la condition d'affichage est remplie, on garde l'élément
    if ($afficher) {
        $filteredItems[] = $item;
    }
}
// On remplace les items initiaux par les items filtrés
$this->items = $filteredItems;


// Tri sans accents
if (!function_exists('removeAccentsForSort')) {
    function removeAccentsForSort($str) {
        $unwanted = ['é'=>'e', 'è'=>'e', 'ê'=>'e', 'ë'=>'e', 'à'=>'a', 'â'=>'a', 'î'=>'i', 'ï'=>'i', 'ô'=>'o', 'ù'=>'u', 'û'=>'u', 'ç'=>'c'];
        $str = strtr(mb_strtolower($str, 'UTF-8'), $unwanted);
        $str = str_replace(['’', '`', "'"], " ", $str);
        return trim($str);
    }
}

// Fonction utilitaire pour récupérer la valeur de tri (sortname2)
if (!function_exists('getSortValue')) {
    function getSortValue($item) {
        return !empty($item->sortname2) ? $item->sortname2 : '';
    }
}

// On force le tri sur les items récupérés en utilisant sortname2
usort($this->items, function($a, $b) use ($listDirn) {
    
    $nomA = removeAccentsForSort(getSortValue($a));
    $nomB = removeAccentsForSort(getSortValue($b));
    
    if (strtolower($listDirn) === 'desc') {
        return strcmp($nomB, $nomA);
    }
    return strcmp($nomA, $nomB);
});

?>
<div class="com-contact-category__items">
    <form action="<?php echo htmlspecialchars(Uri::getInstance()->toString()); ?>" method="post" name="adminForm" id="adminForm">
        <?php if ($this->params->get('filter_field')) : ?>
            <div class="com-contact-category__filter btn-group">
                <label class="filter-search-lbl visually-hidden" for="filter-search">
                    <?php echo Text::_('COM_CONTACT_FILTER_SEARCH_DESC'); ?>
                </label>
                <input
                    type="text"
                    name="filter-search"
                    id="filter-search"
                    value="<?php echo $this->escape($this->state->get('list.filter')); ?>"
                    class="inputbox" onchange="document.adminForm.submit();"
                    placeholder="<?php echo Text::_('COM_CONTACT_FILTER_SEARCH_DESC'); ?>"
                >
                <button type="submit" name="filter_submit" class="btn btn-primary"><?php echo Text::_('JGLOBAL_FILTER_BUTTON'); ?></button>
                <button type="reset" name="filter-clear-button" class="btn btn-secondary"><?php echo Text::_('JSEARCH_FILTER_CLEAR'); ?></button>
            </div>
        <?php endif; ?>

        <?php if ($this->params->get('show_pagination_limit')) : ?>
            <div class="com-contact-category__pagination btn-group float-end">
                <label for="limit" class="visually-hidden">
                    <?php echo Text::_('JGLOBAL_DISPLAY_NUM'); ?>
                </label>
                <?php echo $this->pagination->getLimitBox(); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($this->items)) : ?>
            <?php if ($this->params->get('show_no_contacts', 1)) : ?>
                <div class="alert alert-info">
                    <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
                    <?php echo Text::_('COM_CONTACT_NO_CONTACTS'); ?>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <table class="com-content-category__table category table table-striped table-bordered table-hover" id="contactList">
                <caption class="visually-hidden">
                    <?php echo Text::_('COM_CONTACT_TABLE_CAPTION'); ?>,
                </caption>
                <thead<?php echo $this->params->get('show_headings', '1') ? '' : ' class="visually-hidden"'; ?>>
                    <tr>
                        <th scope="col" id="categorylist_header_title">
                            <?php echo HTMLHelper::_('grid.sort', 'COM_CONTACT_FIELD_NAME_LABEL', 'a.name', $listDirn, $listOrder, null, 'asc', '', 'adminForm'); ?>
                        </th>
                        <th scope="col">
                            <?php echo Text::_('COM_CONTACT_CONTACT_DETAILS'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $cleaner = function($html) {
                        if (empty($html)) return $html;
                        $html = preg_replace('/<li[^>]*>(?:(?!<\/li>).)*?(Sans (?:équipe|&eacute;quipe|fonction)|Pas_de_fonction|No function|No team|None)(?:(?!<\/li>).)*?<\/li>/isu', '', $html);
                        $html = preg_replace('/<dd[^>]*>(?:(?!<\/dd>).)*?(Sans (?:équipe|&eacute;quipe|fonction)|Pas_de_fonction|No function|No team|None)(?:(?!<\/dd>).)*?<\/dd>/isu', '', $html);
                        return $html;
                    };
                    ?>
                    <?php foreach ($this->items as $i => $item) : ?>
                        <?php if ($this->items[$i]->published == 0) : ?>
                            <tr class="system-unpublished cat-list-row<?php echo $i % 2; ?>">
                        <?php else : ?>
                            <tr class="cat-list-row<?php echo $i % 2; ?>" >
                        <?php endif; ?>
                        
                        <th scope="row" class="list-title">
                            <?php 
                            $rawRoute = RouteHelper::getContactRoute($item->slug, $item->catid, $item->language);
                            $contactLink = Route::_($rawRoute);
                            ?>
                            <a href="<?php echo $contactLink; ?>">
                                <?php if ($this->params->get('show_image_heading')) : ?>
                                    <?php 
                                    $defaultImage = 'images/users/nophoto_n.png';
                                    $finalImage = $defaultImage;
                                    
                                    if (!empty($item->jcfields)) {
                                        foreach ($item->jcfields as $field) {
                
                                            if ($field->name === 'photo-profil' && !empty($field->rawvalue)) {
                                                $raw = $field->rawvalue;
                                                  
                                                if (is_string($raw) && strpos($raw, '{') === 0) {
                                                    $json = json_decode($raw, true);
                                                    if (!empty($json['imagefile'])) {
                                                        $finalImage = explode('#', $json['imagefile'])[0]; 
                                                    }
                                                } 
                                                elseif (trim($raw) !== '') {
                                                    $finalImage = $raw;
                                                }
                                                
                                                break;
                                            }
                                        }
                                    }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($finalImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php endif; ?>
                                <?php echo $this->escape($item->name); ?>
                            </a>
                            
                            <?php if ($item->published == 0) : ?>
                                <div><span class="list-published badge bg-warning text-light"><?php echo Text::_('JUNPUBLISHED'); ?></span></div>
                            <?php endif; ?>
                            <?php if ($item->publish_up && strtotime($item->publish_up) > strtotime(Factory::getDate())) : ?>
                                <div><span class="list-published badge bg-warning text-light"><?php echo Text::_('JNOTPUBLISHEDYET'); ?></span></div>
                            <?php endif; ?>
                            <?php if (!is_null($item->publish_down) && strtotime($item->publish_down) < strtotime(Factory::getDate())) : ?>
                                <div><span class="list-published badge bg-warning text-light"><?php echo Text::_('JEXPIRED'); ?></span></div>
                            <?php endif; ?>
                            <?php if ($item->published == -2) : ?>
                                <div><span class="badge bg-warning text-light"><?php echo Text::_('JTRASHED'); ?></span></div>
                            <?php endif; ?>

                            <?php 
                            if (!empty($item->jcfields)) : 
                                $groupe3 = [];
                                foreach ($item->jcfields as $field) {
                                    if ($field->group_id == 3) {
                                        $groupe3[] = $field;
                                    }
                                }
                                
                                if (!empty($groupe3)) : 
                            ?>
                                <div class="contact-fields-custom mt-1 fw-normal text-start" style="font-size: 16px;">
                                    
                                    <?php /* Fonction (Masquée si = "Pas_de_fonction") */ ?>
                                    <?php if (isset($groupe3[0]) && !empty($groupe3[0]->value) && $groupe3[0]->value !== 'Pas_de_fonction') : ?>
                                        <div class="fw-bold text-dark mb-1" style="font-size: 16px;">
                                            <?php echo $groupe3[0]->value; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php /* Statut - Affiliation Site */ ?>
                                    <?php 
                                    $ligne2 = '';
                                    $elementsLigne2 = [];
                                    if (isset($groupe3[1]) && !empty($groupe3[1]->value)) $elementsLigne2[] = $groupe3[1]->value;
                                    if (isset($groupe3[2]) && !empty($groupe3[2]->value)) $elementsLigne2[] = $groupe3[2]->value;
                                    
                                    if (!empty($elementsLigne2)) $ligne2 = implode(' - ', $elementsLigne2);
                                    
                                    if (isset($groupe3[3]) && !empty($groupe3[3]->value)) {
                                        $ligne2 .= (!empty($ligne2) ? ' &nbsp;&nbsp;' : '') . $groupe3[3]->value;
                                    }
                                    ?>
                                    <?php if (!empty($ligne2)) : ?>
                                        <div class="mb-1">
                                            <?php echo $ligne2; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php /* Equipe */ ?>
                                    <?php if (isset($groupe3[4]) && !empty($groupe3[4]->value)) : ?>
                                        <div class="mb-1">
                                            <?php echo $groupe3[4]->value; ?>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            <?php 
                                endif;
                            endif; 
                            ?>
                            <?php echo $cleaner($item->event->afterDisplayTitle); ?>
                        </th>

                        <td>
                            <?php echo $cleaner($item->event->beforeDisplayContent); ?>

                            <?php if ($this->params->get('show_telephone_headings') && !empty($item->telephone)) : ?>
                                <?php echo Text::sprintf('COM_CONTACT_TELEPHONE_NUMBER', $item->telephone); ?><br>
                            <?php endif; ?>

                            <?php if ($this->params->get('show_mobile_headings') && !empty($item->mobile)) : ?>
                                <?php echo Text::sprintf('COM_CONTACT_MOBILE_NUMBER', $item->mobile); ?><br>
                            <?php endif; ?>

                            <?php if ($this->params->get('show_fax_headings') && !empty($item->fax)) : ?>
                                <?php echo Text::sprintf('COM_CONTACT_FAX_NUMBER', $item->fax); ?><br>
                            <?php endif; ?>

                            <?php if ($this->params->get('show_email_headings') && !empty($item->email_to)) : ?>
                                <?php echo $item->email_to; ?><br>
                            <?php endif; ?>

                            <?php echo $cleaner($item->event->afterDisplayContent); ?>
                        </td>

                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if ($this->params->get('show_pagination', 2)) : ?>
            <div class="com-contact-category__pagination w-100">
                <?php if ($this->params->def('show_pagination_results', 1)) : ?>
                    <p class="com-contact-category__counter counter float-end pt-3 pe-2">
                        <?php echo $this->pagination->getPagesCounter(); ?>
                    </p>
                <?php endif; ?>

                <?php echo $this->pagination->getPagesLinks(); ?>
            </div>
        <?php endif; ?>
        <div>
            <input type="hidden" name="filter_order" value="<?php echo $this->escape($this->state->get('list.ordering')); ?>">
            <input type="hidden" name="filter_order_Dir" value="<?php echo $this->escape($this->state->get('list.direction')); ?>">
        </div>
    </form>
</div>