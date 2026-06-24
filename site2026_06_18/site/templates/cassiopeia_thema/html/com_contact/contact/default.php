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
use Joomla\CMS\Router\Route;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Component\Contact\Site\Helper\RouteHelper;

/** @var \Joomla\Component\Contact\Site\View\Contact\HtmlView $this */

$isVisible = false;

// On parcourt les champs personnalisés du contact actuel ($this->item)
if (!empty($this->item->jcfields)) {
    foreach ($this->item->jcfields as $field) {
        if ($field->name === 'afficher-annuaire') {
            // Vérification de sécurité (Checkbox ou Radio)
            if (is_array($field->rawvalue) && in_array('1', $field->rawvalue)) {
                $isVisible = true;
            } elseif ($field->rawvalue == '1' || $field->value == '1' || $field->value === 'Oui') {
                $isVisible = true;
            }
            break;
        }
    }
}

// Si la fiche ne doit pas être affichée, on simule une page introuvable (404)
if (!$isVisible) {
    throw new \Exception(Text::_('JERROR_LAYOUT_PAGE_NOT_FOUND'), 404);
}

$tparams = $this->item->params;
$app     = Factory::getApplication();
$user    = $app->getIdentity(); 
$db      = Factory::getDbo();

// Détection de la langue
$langTag   = Factory::getLanguage()->getTag(); 
$isEnglish = (strpos($langTag, 'en') === 0);

$canDo = ContentHelper::getActions('com_contact', 'category', $this->item->catid);
$isOwner = (!$user->get('guest') && $user->id == $this->item->user_id);
$canEdit = $canDo->get('core.edit') || ($canDo->get('core.edit.own') && $this->item->created_by === $user->id) || $isOwner;

$htag  = $tparams->get('show_page_heading') ? 'h2' : 'h1';
$htag2 = ($tparams->get('show_page_heading') && $tparams->get('show_name')) ? 'h3' : 'h2';
$icon  = $this->params->get('contact_icons') == 0;
?>

<style>
    /* Réduction de l'espace entre les paragraphes et alinéa de bloc */
    .texte-utilisateur {
        margin-left: 24px;
    }
    .texte-utilisateur p { 
        margin-bottom: 4px !important;
        line-height: 1.4;
    }
    .texte-utilisateur br {
        content: "";
        margin-bottom: 4px;
        display: block;
    }
    /* Style pour forcer la couleur de l'email généré par Joomla */
    .contact-email-custom a {
        color: #333 !important;
        text-decoration: none !important;
    }
    .contact-email-custom a:hover {
        text-decoration: underline !important;
    }
    /* Ajustement responsive : la marge négative ne s'applique qu'aux grands écrans */
    @media (min-width: 768px) {
        .com-contact__info {
            margin-top: -30px;
        }
    }
</style>

<div class="com-contact contact">
    <?php if ($tparams->get('show_page_heading')) : ?>
        <h1><?php echo $this->escape($tparams->get('page_heading')); ?></h1>
    <?php endif; ?>

    <?php if ($this->item->name && $tparams->get('show_name')) : ?>
        <div class="page-header">
            <<?php echo $htag; ?>>
                <?php if ($this->item->published == 0) : ?>
                    <span class="badge bg-warning text-light"><?php echo Text::_('JUNPUBLISHED'); ?></span>
                <?php endif; ?>
                <span class="contact-name"><?php echo $this->item->name; ?></span>
            </<?php echo $htag; ?>>
        </div>
    <?php endif; ?>

    <?php if ($canEdit) : ?>
        <div class="icons" style="height: 0; margin: 0; padding: 0;">
            <div class="float-end">
                <?php echo HTMLHelper::_('contacticon.edit', $this->item, $tparams); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php $show_contact_category = $tparams->get('show_contact_category'); ?>
    <?php if ($show_contact_category === 'show_no_link') : ?>
        <<?php echo $htag2; ?>>
            <span class="contact-category"><?php echo $this->item->category_title; ?></span>
        </<?php echo $htag2; ?>>
    <?php elseif ($show_contact_category === 'show_with_link') : ?>
        <?php $contactLink = RouteHelper::getCategoryRoute($this->item->catid, $this->item->language); ?>
        <<?php echo $htag2; ?>>
            <span class="contact-category">
                <a href="<?php echo $contactLink; ?>"><?php echo $this->escape($this->item->category_title); ?></a>
            </span>
        </<?php echo $htag2; ?>>
    <?php endif; ?>

    <?php echo $this->item->event->afterDisplayTitle; ?>

    <?php if ($tparams->get('show_tags', 1) && !empty($this->item->tags->itemTags)) : ?>
        <div class="com-contact__tags">
            <?php $this->item->tagLayout = new FileLayout('joomla.content.tags'); ?>
            <?php echo $this->item->tagLayout->render($this->item->tags->itemTags); ?>
        </div>
    <?php endif; ?>

    <?php echo $this->item->event->beforeDisplayContent; ?>

    <?php if ($this->params->get('show_info', 1)) : ?>
        <div class="com-contact__container mt-0">
            
            <?php 
            if ($tparams->get('show_image')) : 
                $finalImage = 'images/users/nophoto_n.png'; 
                
                if (!empty($this->item->jcfields)) {
                    foreach ($this->item->jcfields as $field) {
                        if (($field->name === 'photo-profil' || $field->id == 16) && !empty($field->rawvalue)) {
                            $raw = $field->rawvalue;
                            
                            if (is_string($raw) && strpos($raw, '{') === 0) {
                                $json = json_decode($raw, true);
                                if (!empty($json['imagefile'])) {
                                    $finalImage = explode('#', $json['imagefile'])[0]; 
                                }
                            } elseif (trim($raw) !== '') {
                                $finalImage = $raw;
                            }
                            break;
                        }
                    }
                }
            ?>
                <div class="com-contact__thumbnail thumbnail float-end ms-4 mb-3">
                    <img src="<?php echo htmlspecialchars($finalImage, ENT_QUOTES, 'UTF-8'); ?>" 
                         alt="<?php echo htmlspecialchars($this->item->name, ENT_QUOTES, 'UTF-8'); ?>" 
                         style="width: 210px; height: 210px; object-fit: cover; border: 1px solid #ccc; padding: 4px; background-color: #fff;">
                </div>
            <?php endif; ?>

            <div class="com-contact__info" style="position: relative; z-index: 5;">
                <?php 
                // Récupération du Statut
                $groupeListes = 3; 
                $groupeListesChamps = [];
                
                if (!empty($this->item->jcfields)) {
                    foreach ($this->item->jcfields as $field) {
                        if ($field->group_id == $groupeListes) {
                            $groupeListesChamps[] = $field;
                        }
                    }
                }
                
                $statut = '';
                // On cible [1] pour le statut au lieu de [0] pour la fonction
                if (isset($groupeListesChamps[1]) && !empty(trim($groupeListesChamps[1]->value))) {
                    $rawStatut = trim($groupeListesChamps[1]->value);
                    if ($rawStatut !== 'FONCTION_VIDE' && $rawStatut !== 'Pas_de_fonction') {
                        $statut = Text::_($rawStatut);
                    }
                }
                ?>
                
                <?php /* Affichage du Statut */ ?>
                <?php if ($statut) : ?>
                    <div class="mb-1" style="font-size: 16px; color: #333;">
                        <?php echo $statut; ?>
                    </div>
                <?php endif; ?>
                
                <?php /* Affichage des numéros de téléphone */ ?>
                <?php 
                $phones = [];
                if (!empty($this->item->telephone)) {
                    $phones[] = $this->item->telephone;
                }
                if (!empty($this->item->mobile)) {
                    $phones[] = $this->item->mobile;
                }
                
                if (!empty($phones)) : ?>
                    <div class="mb-1" style="font-size: 1.05rem; color: #333;">
                        <?php echo implode(' / ', $phones); ?>
                    </div>
                <?php endif; ?>

                <?php /* Affichage de l'email */ ?>
                <?php if (!empty($this->item->email_to)) : ?>
                    <div class="mb-3 contact-email-custom" style="font-size: 1.05rem;">
                        <?php echo $this->item->email_to; ?>
                    </div>
                <?php endif; ?>

                <?php 
                $location = [];
                if (!empty($this->item->suburb)) $location[] = $this->item->suburb;
                if (!empty($this->item->state)) $location[] = $this->item->state;
                if (!empty($this->item->country)) $location[] = $this->item->country;
                if (!empty($location)) : ?>
                    <div class="mb-3" style="font-size: 1.05rem; color: #333;">
                        <?php echo implode(', ', $location); ?>
                    </div>
                <?php endif; ?>

                <?php if ($tparams->get('allow_vcard')) : ?>
                    <div class="mt-3">
                        <?php echo Text::_('COM_CONTACT_DOWNLOAD_INFORMATION_AS'); ?>
                        <a href="<?php echo Route::_('index.php?option=com_contact&view=contact&catid=' . $this->item->catslug . '&id=' . $this->item->slug . '&format=vcf'); ?>">
                        <?php echo Text::_('COM_CONTACT_VCARD'); ?></a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="clearfix"></div>
        </div>
    <?php endif; ?>
    <?php echo $this->item->event->afterDisplayContent; ?>
</div>

<?php /** Présentation personnalisée */ ?>
<?php if (isset($this->item)) : ?>
    <div class="presentation-personnalisee" style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 30px;">
        
        <?php
        // Affichage des champs du groupe 1 (FR) ou 2 (EN)
        if (!empty($this->item->jcfields)) :
            
            // Basculer l'ID du groupe de texte selon la langue du site
            $groupeCible = $isEnglish ? 2 : 1; 

            foreach ($this->item->jcfields as $field) {
                // Vérifier que le champ appartient au bon groupe et qu'il n'est pas vide
                if ($field->group_id == $groupeCible && !empty(trim($field->value))) {
                    echo '<h3 style="font-size: 22px; font-weight: bold; color: #222; margin-top: 30px; margin-bottom: 15px;">' . $this->escape(Text::_($field->title)) . '</h3>';
                    echo '<div class="texte-utilisateur" style="text-align: justify; color: #333; font-size: 17px;">' . nl2br(trim($field->value)) . '</div>';
                }
            }
        endif;
        ?>

        <?php
        /**
         * Boutons HAL
         */
        $idHal = '';
        $afficherCv = false;

        if (!empty($this->item->jcfields)) {
            foreach ($this->item->jcfields as $field) {
                // Récupération de l'ID HAL (Champ 17)
                if ($field->id == 17 && !empty(trim($field->rawvalue))) {
                    $idHal = trim(strip_tags($field->rawvalue));
                }

                // Vérification de la Checkbox (Champ 18)
                if ($field->id == 18) {
                    // Si la case est cochée, rawvalue contiendra une valeur.
                    // S'assurer qu'elle n'est pas vide et différente de 0
                    if (!empty($field->rawvalue) && $field->rawvalue != '0') {
                        $afficherCv = true; 
                    }
                }
            }
        }

        if (!empty($idHal)) : 
            $idHal_formate = urlencode($idHal);
            ?>
            <div style="margin-top: 40px; margin-bottom: 20px; display: flex; gap: 15px; flex-wrap: wrap;">
                <?php 
                    $url_hal = "https://hal.science/THEMA/search/index/?structId_i=1229432+OR+812&q=authIdHal_s%3A%22" . $idHal_formate . "%22";
                    $txtBoutonPub = $isEnglish ? 'View my publications' : 'Consulter mes publications';
                ?>
                <a href="<?php echo htmlspecialchars($url_hal, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hal-custom">
                    <?php echo $txtBoutonPub; ?>
                </a>
                
                <?php /* On affiche le bouton CV uniquement si $afficherCv est true (donc case 18 cochée) */ ?>
                <?php if ($afficherCv) : 
                    $url_cv = "https://cv.hal.science/" . $idHal_formate;
                    $txtBoutonCv = $isEnglish ? 'View my resume' : 'Voir mon CV';
                ?>
                    <a href="<?php echo htmlspecialchars($url_cv, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hal-custom">
                        <?php echo $txtBoutonCv; ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div> 
<?php endif; ?>