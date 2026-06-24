<?php
/**
* Community Builder (TM) cbgroupjivevideo French (France) language file Frontend
* @version $Id:$
* @copyright (C) 2004-2018 www.joomlapolis.com / Lightning MultiCom SA - and its licensors, all rights reserved
* @license http://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU/GPL version 2
*/

/**
* WARNING:
* Do not make changes to this file as it will be over-written when you upgrade CB.
* To localize you need to create your own CB language plugin and make changes there.
*/

defined('CBLIB') or die();

return	array(
// 10 language strings from file cbgroupjivevideo/cbgroupjivevideo.xml
'INPUT_NUMBER_OF_VIDEOS_EACH_INDIVIDUAL_USER_IS_LIM_c86242'	=>	'Entrez le nombre de vidéos que chaque utilisateur peut créer par groupe. si vide permet un nombre illimité de vidéos. Les modérateurs et les propriétaires du groupe sont exempté de cette configuration.  ',
'ENABLE_OR_DISABLE_USAGE_OF_CAPTCHA_ON_GROUP_VIDEOS_6066cb'	=>	'Active ou désactive l\'utilisation du captcha sur les vidéos de groupe. Requière que la dernière version de "CB AntiSpam" soit installé et publié. Les modérateurs sont exempté de cette configuration.',
'PUBLISH_OF_NEW_VIDEO_026206'	=>	'Publier une nouvelle vidéo',
'NEW_VIDEO_REQUIRES_APPROVAL_a484cb'	=>	'La nouvelle vidéo doit être approuvée',
'ENABLE_OR_DISABLE_USAGE_OF_PAGING_5b27ec'	=>	'Activer ou désactiver l\'utilisation de la pagination.',
'INPUT_PAGE_LIMIT_PAGE_LIMIT_DETERMINES_HOW_MANY_RO_61ece3'	=>	'Marges de la page. Les marges de la page déterminent le nombre de lignes affichées par page. Si la recherche est désactivé, les marges peuvent toujours être utilisées pour limiter le nombre de lignes affichées.',
'ENABLE_OR_DISABLE_USAGE_OF_SEARCH_ON_ROWS_cf0975'	=>	'Activer ou désactiver l\'utilisation de la recherche sur les lignes.',
'SELECT_THE_ROW_ORDERING_30243c'	=>	'Sélectionnez l\'ordre des lignes.',
'DATE_ASC_a5871f'	=>	'Date ascendante',
'DATE_DESC_bcfc6d'	=>	'Date descendante',
// 28 language strings from file cbgroupjivevideo/component.cbgroupjivevideo.php
'GROUP_DOES_NOT_EXIST_df7d25'	=>	'Le groupe ne doit pas exister.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_PUBLISH__0b0480'	=>	'Vous ne disposez pas des autorisations suffisantes pour publier une vidéo dans ce groupe.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_EDIT_THI_08c995'	=>	'Vous ne disposez pas des autorisations suffisantes pour editer cette vidéo.',
'SELECT_PUBLISH_STATE_OF_THIS_VIDEO_UNPUBLISHED_VID_3eabcd'	=>	'Sélectionner le statut de publication de cette vidéo. Les vidéos non publié ne sont pas visible du publique.',
'OPTIONALLY_INPUT_A_VIDEO_TITLE_TO_DISPLAY_INSTEAD__f25147'	=>	'Entrez éventuellement un titre vidéo à afficher à la place de l\'URL.',
'INPUT_THE_URL_TO_THE_VIDEO_TO_PUBLISH_4a8a28'	=>	'Entrez l\'URL de la vidéo à publier.',
'GROUP_VIDEO_LIMITS_EXT'	=>	'Votre URL doit être de type [ext].',
'OPTIONALLY_INPUT_A_VIDEO_CAPTION_be178a'	=>	'Entrez éventuellement une légende vidéo.',
'INPUT_THE_VIDEO_OWNER_ID_VIDEO_OWNER_DETERMINES_TH_008f4c'	=>	'Entrez l\'identifiant du propriétaire de la vidéo. Le propriétaire de la vidéo détermine le créateur de la vidéo spécifiée comme ID utilisateur',
'GROUP_VIDEO_FAILED_TO_SAVE'	=>	'Echec sauvegarde de la vidéo ! Erreur: [error]',
'GROUP_VIDEO_DATE_FORMAT'	=>	'M j, Y',
'NEW_GROUP_VIDEO_28e07a'	=>	'Nouvelle vidéo du groupe',
'USER_HAS_PUBLISHED_THE_VIDEO_VIDEO_IN_THE_GROUP_GR_bf41d0'	=>	'[user] a publié la vidéo [video] dans le groupe [group] !',
'NEW_GROUP_VIDEO_AWAITING_APPROVAL_9740f3'	=>	'Nouvelle vidéo de groupe en attente d\'approbation',
'USER_HAS_PUBLISHED_THE_VIDEO_VIDEO_IN_THE_GROUP_GR_a94089'	=>	'[user] a publié la vidéo [video] dans le groupe [group] et est en attente d\'approbation !',
'VIDEO_PUBLISHED_SUCCESSFULLY_AND_AWAITING_APPROVAL_d7c1b5'	=>	'La vidéo a été publié avec succès et est en attente d\'approbation !',
'VIDEO_PUBLISHED_SUCCESSFULLY_9c46a0'	=>	'Vidéo publié avec succès !',
'VIDEO_SAVED_SUCCESSFULLY_d725ea'	=>	'Vidéo sauvegardé avec succès !',
'YOUR_VIDEO_IS_AWAITING_APPROVAL_3c3526'	=>	'Votre vidéo est en attente d\'approbation.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_PUBLISH__08c91a'	=>	'Vous ne disposez pas des autorisations suffisantes pour publier ou dé-publier cette vidéo.',
'VIDEO_DOES_NOT_EXIST_695b98'	=>	'La vidéo n\'existe pas.',
'GROUP_VIDEO_STATE_FAILED_TO_SAVE'	=>	'Echec sauvegarde du statut de la vidéo. Erreur : [error]',
'VIDEO_PUBLISH_REQUEST_ACCEPTED_f4e6ff'	=>	'La demande de publication de lavidéo a été accepté.',
'YOUR_VIDEO_VIDEO_PUBLISH_REQUEST_IN_THE_GROUP_GROU_c3891f'	=>	'Votre demande de publication de votre vidéo [video] dans le groupe [group] a été accepté !',
'VIDEO_STATE_SAVED_SUCCESSFULLY_df7038'	=>	'Le statut de la vidéo sauvegardé avec succès !',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_DELETE_T_8e03ba'	=>	'Vous ne disposez pas des autorisations suffisantes pour supprimer cette vidéo.',
'GROUP_VIDEO_FAILED_TO_DELETE'	=>	'Echec suppression de la vidéo. Erreur : [error]',
'VIDEO_DELETED_SUCCESSFULLY_08a3fa'	=>	'Vidéo supprimé avec succès !',
// 6 language strings from file cbgroupjivevideo/library/Table/VideoTable.php
'OWNER_NOT_SPECIFIED_4e1454'	=>	'Propriétaire non précisé !',
'URL_NOT_SPECIFIED_2ccd94'	=>	'URL non spécifié !',
'GROUP_NOT_SPECIFIED_70267b'	=>	'Groupe non précisé !',
'GROUP_DOES_NOT_EXIST_adf2fd'	=>	'Le groupe n\'existe pas !',
'GROUP_VIDEO_INVALID_URL'	=>	'URL invalide. Veuillez vous assurer que l\'URL existe !',
'GROUP_VIDEO_INVALID_EXT'	=>	'Extension url [ext] invalide. Lié seulement [exts], s\'il vous plait !',
// 3 language strings from file cbgroupjivevideo/library/Trigger/AdminTrigger.php
'VIDEOS_554cfa'	=>	'Vidéos',
'ADD_NEW_VIDEO_TO_GROUP_4d5188'	=>	'Ajouté une nouvelle vidéo au group',
'CONFIGURATION_254f64'	=>	'Configuration',
// 6 language strings from file cbgroupjivevideo/library/Trigger/VideoTrigger.php
'DISABLE_bcfacc'	=>	'Désactivé',
'ENABLE_2faec1'	=>	'Activé',
'ENABLE_WITH_APPROVAL_575b45'	=>	'Activer avec approbation',
'OPTIONALLY_ENABLE_OR_DISABLE_USAGE_OF_VIDEOS_GROUP_0ca36a'	=>	'Activer ou désactiver éventuellement l\'utilisation des vidéos. Le groupe de propriétaire et le groupe admisnistrateur sont exempté de cette configuration et peuvent toujours partager des vidéos. Notez que les vidéos existante seront toujours accessible.',
'DONT_NOTIFY_3ea23f'	=>	'Ne pas notifier',
'SEARCH_VIDEOS_e5b832'	=>	'Recherche de vidéos...',
// 9 language strings from file cbgroupjivevideo/templates/default/activity.php
'VIDEO_AWAITING_APPROVAL_IN_YOUR_GROUP'	=>	'La vidéo [video] est en attente d\'approbation dans votre groupe [group]',
'VIDEO_AWAITING_APPROVAL_IN_GROUP'	=>	'La vidéo [video] est en attente d\'approbation dans le groupe [group]',
'VIDEO_APPROVED_IN_YOUR_GROUP'	=>	'La vidéo [vidéo] a été approuvé dans votre groupe [group]',
'VIDEO_APPROVED_IN_GROUP'	=>	'La vidéo [vidéo] a été approuvé dans le groupe [group]',
'SHARED_VIDEO_IN_YOUR_GROUP'	=>	'a partagé la vidéo [video] dans votre groupe [group]',
'SHARED_VIDEO_IN_GROUP'	=>	'a partagé la vidéo [video] dans le groupe [group]',
'SHARED_A_VIDEO_7b8dc7'	=>	'a partagé une vidéo',
'SHARED_A_VIDEO_IN_YOUR_GROUP'	=>	'a partagé une vidéo dans votre groupe [group]',
'SHARED_A_VIDEO_IN_GROUP'	=>	'a partagé une vidéo dans le groupe [group]',
// 6 language strings from file cbgroupjivevideo/templates/default/video_edit.php
'EDIT_VIDEO_5b2cbf'	=>	'Editer vidéo',
'NEW_VIDEO_458670'	=>	'Nouvelle vidéo',
'VIDEO_34e2d1'	=>	'Vidéo',
'CAPTION_272ba7'	=>	'Légende',
'UPDATE_VIDEO_3e00c1'	=>	'Mise à jour vidéo',
'PUBLISH_VIDEO_dc049f'	=>	'Publier vidéo',
// 7 language strings from file cbgroupjivevideo/templates/default/videos.php
'GROUP_VIDEOS_COUNT'	=>	'%%COUNT%% Vidéo|%%COUNT%% Vidéos',
'AWAITING_APPROVAL_af6558'	=>	'En attente d\'approbation',
'APPROVE_6f7351'	=>	'Approuver',
'ARE_YOU_SURE_YOU_WANT_TO_UNPUBLISH_THIS_VIDEO_b49259'	=>	'Etes-vous sûr de vouloir dé-publier cette vidéo ?',
'ARE_YOU_SURE_YOU_WANT_TO_DELETE_THIS_VIDEO_406194'	=>	'Etes-vous sûr de vouloir supprimer cette vidéo ?',
'NO_GROUP_VIDEO_SEARCH_RESULTS_FOUND_53386f'	=>	'Aucun résultat trouvé dans les vidéos de groupes.',
'THIS_GROUP_CURRENTLY_HAS_NO_VIDEOS_8547fe'	=>	'Ce groupe n\'a actuellement aucune vidéo.',
);
