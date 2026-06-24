<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;

// Configuration
$itemid_finder_fr  = '1424'; // ItemID du menu de résultats de recherche français
$itemid_finder_en  = '1432'; // ItemID du menu de résultats de recherche anglais
$itemid_contact_fr = '1421'; // ItemID du menu de l'annuaire français
$itemid_contact_en = '1422'; // ItemID du menu de l'annuaire anglais

$app = Joomla\CMS\Factory::getApplication();
$wa = $app->getDocument()->getWebAssetManager();
$wa->registerAndUseStyle('mod_languages', 'mod_languages/template.css');

$currentUri = Uri::getInstance();
$currentParams = $currentUri->getQuery(true);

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
                        $newParams = $currentParams;
                        $newParams['lang'] = $language->sef;

                        if (isset($newParams['option']) && $newParams['option'] === 'com_finder') {
                            // La recherche
                            $newParams['Itemid'] = ($language->sef === 'en') ? $itemid_finder_en : $itemid_finder_fr;
                            if (isset($newParams['f'])) unset($newParams['f']);
                            if (isset($newParams['t'])) unset($newParams['t']);
                            if (isset($newParams['q'])) unset($newParams['q']);
                        
                        } elseif (isset($newParams['option']) && $newParams['option'] === 'com_contact' && isset($newParams['view']) && $newParams['view'] === 'contact') {
                            // Les fiches de contact de l'annuaire
                            $newParams['Itemid'] = ($language->sef === 'en') ? $itemid_contact_en : $itemid_contact_fr;
                        
                        } else {
                            // On ne fait rien. Joomla va garder l'Itemid de l'organigramme 
                        }

                        $rawUrl = 'index.php?' . http_build_query($newParams, '', '&');
                        $newUrl = Route::_($rawUrl);
                        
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