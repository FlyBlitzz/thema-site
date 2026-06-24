<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_contact
 *
 * @copyright   (C) 2020 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;

/** @var \Joomla\Component\Contact\Site\View\Form\HtmlView $this */

$isVisible = false;

// On vérifie que le contact existe bien (évite les erreurs sur une création de nouveau contact)
if (!empty($this->item->id)) {
    $db = Factory::getDbo();
    
    // On va chercher directement la valeur du champ afficher-annuaire en base de données
    $queryField = $db->getQuery(true)
        ->select($db->quoteName('fv.value'))
        ->from($db->quoteName('#__fields_values', 'fv'))
        ->join('INNER', $db->quoteName('#__fields', 'f') . ' ON ' . $db->quoteName('f.id') . ' = ' . $db->quoteName('fv.field_id'))
        ->where($db->quoteName('fv.item_id') . ' = ' . (int) $this->item->id)
        ->where($db->quoteName('f.name') . ' = ' . $db->quote('afficher-annuaire'))
        ->where($db->quoteName('f.context') . ' = ' . $db->quote('com_contact.contact'));
        
    $db->setQuery($queryField);
    $fieldValue = $db->loadResult();
    
    if (!empty($fieldValue)) {
        if ($fieldValue == '1' || $fieldValue === '"1"' || strpos((string)$fieldValue, '1') !== false || strpos((string)$fieldValue, 'Oui') !== false) {
            $isVisible = true;
        }
    }
}

// Si la fiche ne doit pas être affichée, on simule une page introuvable (404)
if (!$isVisible) {
    throw new \Exception(Text::_('JERROR_LAYOUT_PAGE_NOT_FOUND'), 404);
}

/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->getDocument()->getWebAssetManager();
$wa->useScript('keepalive')
    ->useScript('form.validate');

$this->tab_name         = 'com-contact-form';
// On masque le groupe 3 (Listes FR) de l'affichage classique
$this->ignore_fieldsets = ['details', 'item_associations', 'language', 'publishing', 'metadata', 'com_fields-3', 'fields-3'];
$this->useCoreUI        = true;

// Retirer les champs natifs inutiles
$champs_a_masquer = ['image', 'address', 'suburb', 'state', 'postcode', 'country', 'webpage', 'con_position', 'fax', 'mobile', 'sortname1', 'sortname2', 'sortname3'];
foreach ($champs_a_masquer as $champ) {
    $this->form->removeField($champ);
}

?>
<div class="edit item-page<?php echo $this->pageclass_sfx; ?>">
    <?php if ($this->params->get('show_page_heading')) : ?>
        <div class="page-header">
            <h1>
                <?php echo $this->escape($this->params->get('page_heading')); ?>
            </h1>
        </div>
    <?php endif; ?>

    <form action="<?php echo Route::_('index.php'); ?>" method="post"
        name="adminForm" id="adminForm" class="form-validate form-vertical">
        <fieldset>
            <?php echo HTMLHelper::_('uitab.startTabSet', $this->tab_name, ['active' => 'details', 'recall' => true, 'breakpoint' => 768]); ?>
            <?php echo HTMLHelper::_('uitab.addTab', $this->tab_name, 'details', empty($this->item->id) ? Text::_('COM_CONTACT_NEW_CONTACT') : Text::_('COM_CONTACT_EDIT_CONTACT')); ?>
            
            <?php echo $this->form->renderField('name'); ?>

            <?php if (is_null($this->item->id)) : ?>
                <?php echo $this->form->renderField('alias'); ?>
            <?php endif; ?>

            <?php /* Rendu automatique de tout le reste (Email, Téléphone) sans les champs qu'on a retirés plus haut */ ?>
            <?php echo $this->form->renderFieldset('details'); ?>
            <?php echo HTMLHelper::_('uitab.endTab'); ?>

            <input type="hidden" name="jform[language]" value="<?php echo $this->item->language; ?>" />

            <?php /* Ce LayoutHelper génère les autres onglets : Métadonnées, Publication ET vos Champs Personnalisés */ ?>
            <?php echo LayoutHelper::render('joomla.edit.params', $this); ?>
            <?php echo HTMLHelper::_('uitab.endTabSet'); ?>
            
            <input type="hidden" name="jform[catid]" value="<?php echo (int) $this->item->catid; ?>" />
            <input type="hidden" name="task" value=""/>
            <input type="hidden" name="return" value="<?php echo $this->return_page; ?>"/>
            <?php echo HTMLHelper::_('form.token'); ?>

            <?php
            /* * ASTUCE : On réinjecte les champs des groupes 3 et 6 sous forme "cachée" (hidden).
             * Ainsi, Joomla reçoit bien les données des champs "Requis" lors de la sauvegarde, 
             * et on ne perd pas la donnée, tout en empêchant l'utilisateur de les modifier.
             */
            $groupesCaches = ['com_fields-3', 'fields-3', 'com_fields-6', 'fields-6'];
            foreach ($groupesCaches as $nomGroupe) {
                $champs = $this->form->getFieldset($nomGroupe);
                if (!empty($champs)) {
                    foreach ($champs as $champ) {
                        $inputName = $champ->name;
                        $value = $champ->value;
                        
                        // Sécurité pour les champs à choix multiples (ex: cases à cocher)
                        if (is_array($value)) {
                            foreach ($value as $v) {
                                echo '<input type="hidden" name="' . $inputName . '[]" value="' . htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8') . '" />';
                            }
                        } else {
                            // Champ classique
                            echo '<input type="hidden" name="' . $inputName . '" value="' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '" />';
                        }
                    }
                }
            }
            ?>
        </fieldset>
        
        <div class="d-grid gap-2 d-sm-block mb-2">
            <button type="button" class="btn btn-primary" onclick="Joomla.submitbutton('contact.save')">
                <span class="icon-check" aria-hidden="true"></span>
                <?php echo Text::_('JSAVE'); ?>
            </button>
            <button type="button" class="btn btn-danger" onclick="Joomla.submitbutton('contact.cancel')">
                <span class="icon-times" aria-hidden="true"></span>
                <?php echo Text::_('JCANCEL'); ?>
            </button>
            <?php if ($this->params->get('save_history', 0) && $this->item->id) : ?>
                <?php echo $this->form->getInput('contenthistory'); ?>
            <?php endif; ?>
        </div>
    </form>
</div>