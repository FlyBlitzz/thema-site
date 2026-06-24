<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\CMS\Language\Text;

$user = Factory::getUser();
$url  = Route::_($this->result->route);

// Détection de la langue et dictionnaire anglais
$langTag = Factory::getApplication()->getLanguage()->getTag();
$isEnglish = (strpos($langTag, 'en') === 0);
$groupeListes = 3; 

// Dictionnaire de traduction forcée pour contourner le cache de Smart Search
$traductionsEN = [
    'Sans fonction' => 'No function',
    'Sans équipe' => 'No team',
    // Fonction
    'Chercheur' => 'Researcher',
    'Chercheuse' => 'Researcher',
    'Enseignant-chercheur' => 'Teacher-researcher',
    'Enseignante-Chercheuse' => 'Teacher-researcher',
    'Attaché temporaire d\'enseignement et de recherche' => 'Temporary Teaching and Research Staff',
    'Attachée temporaire d\'enseignement et de recherche' => 'Temporary Teaching and Research Staff',
    'Calcul scientifique' => 'Scientific computing',
    'Développeur d\'applications' => 'Application developer',
    'Géomaticien' => 'Gis specialist',
    'Géomaticienne' => 'Gis specialist',
    'Docteur Ingénieur en production et analyse des données' => 'Doctor of Engineering in Production and Data Analysis',
    'Responsable administrative' => 'Administrative manager',
    'Administrateur systèmes et réseaux / Assistant de Prévention' => 'Systems and Network Administrator / Prevention Assistant',
    'Documentaliste' => 'Librarian',
    'Gestionnaire financière' => 'Financial manager',
    'Secrétaire du laboratoire' => 'Secretary',
    'Cartographe-géomaticien' => 'Cartographer/ gis specialist',
    'Gestionnaire financier' => 'Financial manager',
    'Docteur Ingénieur' => 'PhD engineer',
    // Grade
    'Adjoint(e) administratif(ve)' => 'Administrative Assistant',
    'Assistant(e) Ingénieur(e)' => 'Assistant engineer',
    'Attaché(e) temporaire d\'enseignement et de recherche' => 'Temporary Teaching and Research Staff',
    'Chargé(e) de recherche' => 'Permanent Researcher',
    'Chercheur(-se) associé(e)' => 'Research Associate',
    'Directeur(-trice) de recherche' => 'Senior Researcher',
    'Directeur(-trice) de recherche émérite' => 'Emeritus Research Director',
    'Docteur(e)' => 'PhD',
    'Doctorant(e)' => 'PhD Student',
    'Ingénieur(e) d\'études' => 'Research Officer',
    'Ingénieur(e) de recherche' => 'Senior Research Officer',
    'Maître(sse) de conférences' => 'Lecturer',
    'Maître(sse) de conférences (HDR)' => 'Lecturer accredited to direct Research (senior lecturer)',
    'Postdoctorant(e)' => 'Post-Doctoral Researcher',
    'Professeur(e) des universités' => 'Professor',
    'Professeur(e) des universités émérite' => 'Emeritus professor',
    'Technicien(ne)' => 'Technician',
    // Statut
    'Professeur' => 'Professor',
    'Professeure' => 'Professor',
    'Attaché temporaire d\'enseignement et de recherche' => 'Temporary Teaching and Research Staff',
    'Attachée temporaire d\'enseignement et de recherche' => 'Temporary Teaching and Research Staff',
    'Directeur de recherche émérite' => 'Emeritus Research Director',
    'Directrice de recherche émérite' => 'Emeritus Research Director',
    'Directeur de recherche' => 'Senior Researcher',
    'Directrice de recherche' => 'Senior Researcher',
    'Chargé de recherche' => 'Permanent Researcher',
    'Chargée de recherche' => 'Permanent Researcher',
    'Professeur des universités émérite' => 'Emeritus professor',
    'Professeure des universités émérite' => 'Emeritus professor',
    'Professeur des universités' => 'Professor',
    'Professeure des universités' => 'Professor',
    'Maître de conférences (HDR)' => 'Lecturer accredited to direct Research (senior lecturer)',
    'Maîtresse de conférences (HDR)' => 'Lecturer accredited to direct Research (senior lecturer)',
    'Maître de conférences' => 'Lecturer',
    'Maîtresse de conférences' => 'Lecturer',
    'Doctorant' => 'PhD Student',
    'Doctorante' => 'PhD Student',
    'Postdoctorant' => 'Post-Doctoral Researcher',
    'Postdoctorante' => 'Post-Doctoral Researcher',
    'Docteur' => 'PhD',
    'Docteure' => 'PhD',
    'Chercheur associé' => 'Research Associate',
    'Chercheuse associée' => 'Research Associate',
    'Ingénieur de recherche' => 'Senior Research Officer',
    'Ingénieure de recherche' => 'Senior Research Officer',
    'Ingénieur d\'études' => 'Research Officer',
    'Ingénieure d\'études' => 'Research Officer',
    'Assistant Ingénieur' => 'Assistant engineer',
    'Assistante Ingénieure' => 'Assistant engineer',
    'Technicien' => 'Technician',
    'Technicienne' => 'Technician',
    'Adjoint administratif' => 'Administrative Assistant',
    'Adjointe administrative' => 'Administrative Assistant',
    'Architecte' => 'Architect',
    'Professeur contractuel' => 'Contract Teacher',
    'Professeure contractuelle' => 'Contract Teacher',
    // Equipe
    'Services communs' => 'Shared Departments',
    'Territoires, Acteurs, Médiations' => 'Territories, Actors, Mediations',
    'Urbanisation, Réseaux, Mobilités' => 'Urbanization, Networks, Mobility',
    'Paysage et Environnement' => 'Landscape and Environment'
];

$txtModifier = $isEnglish ? 'Edit' : 'Modifier';
$txtEmail    = $isEnglish ? 'Send an email' : 'Envoyer un e-mail';
$txtFiche    = $isEnglish ? 'View profile' : 'Voir la fiche';

// Récupération du contact et des champs
$contactId = 0;
$uri = new Uri($this->result->route);
if ($uri->getVar('option') === 'com_contact') {
    $contactId = (int) $uri->getVar('id');
}

$finalImage = 'images/users/nophoto_n.png';
$fonctionAffichee = '';
$statut = ''; 
$affiliation = ''; 
$sitegeographique = ''; 
$equipe = ''; 
$emailContact = ''; 
$canEdit = false;

if ($contactId > 0) {
    $db = Factory::getContainer()->get('DatabaseDriver');
    $query = $db->getQuery(true)->select('*')->from('#__contact_details')->where('id = ' . $contactId);
    $db->setQuery($query);
    $contact = $db->loadObject();
        
    if ($contact && !empty($contact->email_to)) {
        $emailContact = $contact->email_to;
    }

    $contactFields = FieldsHelper::getFields('com_contact.contact', $contact, true);
        
    foreach ($contactFields as $field) {
        $valeurChamp = !empty($field->rawvalue) ? $field->rawvalue : (!empty($field->value) ? $field->value : '');
        if (empty($valeurChamp)) continue;

        $fName = strtolower($field->name);
        $fTitle = strtolower($field->title);

        // Photo de profil
        if (strpos($fName, 'photo') !== false || strpos($fTitle, 'photo') !== false) {
            if (is_string($field->rawvalue) && strpos($field->rawvalue, '{') === 0) {
                $json = json_decode($field->rawvalue, true);
                if (!empty($json['imagefile'])) {
                    $finalImage = explode('#', $json['imagefile'])[0]; 
                }
            } elseif (trim($field->rawvalue) !== '') {
                $finalImage = $field->rawvalue;
            }
            continue; 
        }

        // Lecture du groupe 3
        if ($field->group_id == $groupeListes) {
            
            // Séparer les valeurs si c'est une liste à choix multiples
            $valArray = is_array($valeurChamp) ? $valeurChamp : explode(',', $valeurChamp);
            $tradArray = [];

            foreach ($valArray as $raw) {
                $raw = trim(strip_tags($raw));
                
                // Moteur de traduction
                if ($isEnglish && isset($traductionsEN[$raw])) {
                    $tradArray[] = $traductionsEN[$raw]; // Anglais
                } else {
                    $tradArray[] = Text::_($raw); // Français
                }
            }

            $rawVal = implode(', ', array_map('trim', array_map('strip_tags', $valArray)));
            $tradVal = implode(', ', $tradArray);

            if (strpos($fName, 'fonction') !== false || strpos($fTitle, 'fonction') !== false) {
                if ($rawVal !== 'FONCTION_VIDE' && $tradVal !== 'Sans fonction' && $tradVal !== 'No function') {
                    $fonctionAffichee = $tradVal;
                }
            } 
            elseif (strpos($fName, 'statut') !== false || strpos($fTitle, 'statut') !== false) {
    $statut = $tradVal;
}
            elseif (strpos($fName, 'affiliation') !== false || strpos($fTitle, 'affiliation') !== false) {
                $affiliation = $tradVal;
            } 
            elseif (strpos($fName, 'site') !== false || strpos($fTitle, 'site') !== false || strpos($fName, 'geo') !== false || strpos($fTitle, 'géographique') !== false || strpos($fTitle, 'geographique') !== false) {
                $sitegeographique = $tradVal;
            } 
            elseif (strpos($fName, 'equipe') !== false || strpos($fTitle, 'equipe') !== false || strpos($fTitle, 'équipe') !== false) {
                if ($rawVal !== 'LISTE_EQUIPE_VIDE' && $tradVal !== 'Sans équipe' && $tradVal !== 'No team') {
                    $equipe = $tradVal;
                }
            }
        }
    }

    $canDo = ContentHelper::getActions('com_contact', 'category', $contact->catid);
    $canEdit = $canDo->get('core.edit') || ($canDo->get('core.edit.own') && $contact->created_by == $user->id) || ($user->id == $contact->user_id);
    if ($canEdit) {
        $editLink = Route::_('index.php?option=com_contact&task=contact.edit&a_id=' . $contact->id);
    }
}

// Ligne infos
$ligneInfos = implode(' - ', array_filter([$statut, $affiliation]));
if (!empty($ligneInfos) && !empty($sitegeographique)) {
    $ligneInfos .= '  ' . $sitegeographique;
} elseif (empty($ligneInfos)) {
    $ligneInfos = $sitegeographique;
}

$lienEnveloppe = !empty($emailContact) ? 'mailto:' . $emailContact : $url;
$titreEnveloppe = !empty($emailContact) ? $txtEmail : $txtFiche;
?>

<li style="position: relative; display: block; background-color: #f5f5f5; border: 1px solid #ddd; border-radius: 6px; border-left: 5px solid #2aa34b; padding: 15px 70px 15px 120px; margin-bottom: 15px; min-height: 120px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); list-style: none; box-sizing: border-box;">
    
    <img src="<?php echo htmlspecialchars($finalImage, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="position: absolute; left: 15px; top: 15px; width: 90px; height: 90px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; background-color: #fff;">

    <div style="margin-bottom: 5px;">
        <a href="<?php echo $url; ?>" style="font-size: 18px; font-weight: bold; color: #2aa34b; text-decoration: none;">
            <?php echo $this->escape($this->result->title); ?>
        </a>
    </div>

    <div style="font-size: 15px; color: #333; line-height: 1.4;">
        
        <?php if (!empty($fonctionAffichee)): ?>
            <div style="font-weight: bold; margin-bottom: 6px;"><?php echo $fonctionAffichee; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($ligneInfos)): ?>
            <div style="display: block; margin-bottom: 6px;"><?php echo $ligneInfos; ?></div>
        <?php endif; ?>

        <?php if (!empty($equipe)): ?>
            <div style="display: block; margin-top: 6px;"><?php echo $equipe; ?></div>
        <?php endif; ?>
        
        <?php if ($canEdit): ?>
            <div style="display: block; margin-top: 6px;">
                <a href="<?php echo $editLink; ?>" style="color: #2aa34b; text-decoration: none; font-size: 13px;">
                    <span class="icon-edit"></span> <?php echo $txtModifier; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <a href="<?php echo $lienEnveloppe; ?>" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; background: linear-gradient(to bottom, #ffffff, #e6e6e6); border: 1px solid #bbb; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-decoration: none;" title="<?php echo $titreEnveloppe; ?>">
        <span style="font-family: 'Font Awesome 6 Free', sans-serif; font-weight: 400; font-size: 18px; color: #555;">&#xf0e0;</span>
    </a>
</li>