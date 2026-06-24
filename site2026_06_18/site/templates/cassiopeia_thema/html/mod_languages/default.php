<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;

// Configuration
$itemid_search_fr  = '1424'; // ItemID du menu résultats de recherche de l'annuaire en français
$itemid_search_en  = '1432'; // ItemID du menu résultats de recherche de l'annuaire en anglais
$itemid_contact_fr = '1421'; // ItemID du menu de l'annuaire en français
$itemid_contact_en = '1422'; // ItemID du menu de l'annuaire en anglais

$app = Joomla\CMS\Factory::getApplication();
$wa = $app->getDocument()->getWebAssetManager();
$wa->registerAndUseStyle('mod_languages', 'mod_languages/template.css');

// Détections
$isSearchPage  = ($app->input->getCmd('option') === 'com_finder' && $app->input->getCmd('view') === 'search');
$isContactPage = ($app->input->getCmd('option') === 'com_contact' && $app->input->getCmd('view') === 'contact');

?>
<div class="mod-languages">
    <p class="visually-hidden" id="language_picker_des_<?php echo $module->id; ?>">
        <?php echo Text::_('MOD_LANGUAGES_DESC'); ?>
    </p>

    <?php if ($params->get('dropdown', 0)) : ?>
        <?php HTMLHelper::_('bootstrap.dropdown', '.dropdown-toggle'); ?>
        <div class="mod-languages__select btn-group">
            <button id="language_btn_<?php echo $module->id; ?>" type="button" data-bs-toggle="dropdown" 
                    class="btn btn-secondary dropdown-toggle" aria-haspopup="listbox" 
                    aria-labelledby="language_picker_des_<?php echo $module->id; ?> language_btn_<?php echo $module->id; ?>" 
                    aria-expanded="false">
                <?php foreach ($list as $language) : ?>
                    <?php if ($language->active) : ?>
                        <?php if ($params->get('dropdownimage', 1) && ($language->image)) : ?>
                            <?php echo HTMLHelper::_('image', 'mod_languages/' . $language->image . '.gif', '', null, true); ?>
                        <?php endif; ?>
                        <?php echo $params->get('full_name', 1) ? $language->title_native : strtoupper($language->sef); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </button>

            <ul aria-labelledby="language_picker_des_<?php echo $module->id; ?>" class="lang-block dropdown-menu">
                <?php foreach ($list as $language) : ?>
                    <?php
                        if ($isSearchPage) {
                            // Redirection depuis la recherche
                            $searchQuery = $app->input->getString('q', ''); // On récupère le mot clé recherché
                            
                            if ($language->sef === 'en') {
                                $targetItemid = $itemid_search_en; // L'ID du menu anglais
                                $targetLang = 'en';
                            } else {
                                $targetItemid = $itemid_search_fr; // L'ID du menu français
                                $targetLang = 'fr';
                            }

                            $rawUrl = 'index.php?option=com_finder&view=search&Itemid=' . $targetItemid . '&lang=' . $targetLang;
                            if (!empty($searchQuery)) {
                                $rawUrl .= '&q=' . urlencode($searchQuery);
                            }
                            $newUrl = Route::_($rawUrl);

                        } elseif ($isContactPage) {
                            // URL pour les fiches de contact (Annuaire)
                            $contactId    = $app->input->getString('id');
                            $contactCatId = $app->input->getString('catid');

                            if ($language->sef === 'en') {
                                $targetItemid = $itemid_contact_en; // L'ID du menu contact anglais
                                $targetLang = 'en';
                            } else {
                                $targetItemid = $itemid_contact_fr; // L'ID du menu contact français
                                $targetLang = 'fr';
                            }

                            $rawUrl = 'index.php?option=com_contact&view=contact&id=' . $contactId;
                            if ($contactCatId) {
                                $rawUrl .= '&catid=' . $contactCatId;
                            }
                            $rawUrl .= '&Itemid=' . $targetItemid . '&lang=' . $targetLang;

                            $newUrl = Route::_($rawUrl);
                            
                        } else {
                            // Le reste du site
                            $newUrl = $language->link;
                        }

                        $lbl = 'aria-label="' . $language->title_native . '"';
                    ?>
                    <li>
                        <a <?php echo $lbl; ?> href="<?php echo htmlspecialchars($newUrl, ENT_COMPAT, 'UTF-8'); ?>">
                            <?php if ($params->get('dropdownimage', 1) && ($language->image)) : ?>
                                <?php echo HTMLHelper::_('image', 'mod_languages/' . $language->image . '.gif', '', null, true); ?>
                            <?php endif; ?>
                            <?php echo $params->get('full_name', 1) ? $language->title_native : strtoupper($language->sef); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>