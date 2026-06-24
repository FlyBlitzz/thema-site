<?php
/**
* Community Builder (TM) cbgroupjivephoto French (France) language file Frontend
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
// 20 language strings from file cbgroupjivephoto/cbgroupjivephoto.xml
'INPUT_NUMBER_OF_PHOTOS_EACH_INDIVIDUAL_USER_IS_LIM_11b810'	=>	'Entrez le nombre de photos que chaque utlisateur est limité à créer par groupe. Si vide permet un nombre illimité de photos. Les modérateur et les propriétaires de groupe sont exempté de cette configuration.',
'ENABLE_OR_DISABLE_USAGE_OF_CAPTCHA_ON_GROUP_PHOTOS_0ea9f4'	=>	'Activer ou désactiver l\'usage du captcha dans les photos de groupe. Requière que la dernière version de "CB AntiSpam" soit installé et publié. Les modérateurs sont exempté de cette configuration.',
'CHOOSE_IF_IMAGES_UPLOADED_SHOULD_ALWAYS_BE_RESAMPL_b7b0e2'	=>	'Choisissez si les images téléchargées doivent toujours être ré-échantillonnés. Le ré-échantillonnage ajoute une sécurité supplémentaire, mais les animations ne seront conservées que si vous utilisez ImageMagick.',
'INPUT_THE_MAXIMUM_HEIGHT_IN_PIXELS_THAT_THE_IMAGE__e0ce78'	=>	'Entrez de la hauteur maximale en pixels de redimensionnement de l\'image.',
'INPUT_THE_MAXIMUM_WIDTH_IN_PIXELS_THAT_THE_IMAGE_W_75174f'	=>	'Entrez de la largeur maximale en pixels de redimensionnement de l\'image.',
'INPUT_THE_MAXIMUM_THUMBNAIL_HEIGHT_IN_PIXELS_THAT__9d2b57'	=>	'Entrez de la hauteur maximale en pixels de redimensionnement de la vignette.',
'INPUT_THE_MAXIMUM_THUMBNAIL_WIDTH_IN_PIXELS_THAT_T_d159f4'	=>	'Entrez de la largeur maximale en pixels de redimensionnement de la vignette.',
'CHOOSE_IF_IMAGES_UPLOADED_SHOULD_MAINTAIN_THEIR_AS_d23fff'	=>	'Indique si les images téléchargés doivent conserver leur ratio lors d\'un redimensionnement. Si \'non\', l\'image sera toujours redimensionnée selon la hauteur et la largeur maximum spécifiées. Si \'oui\', le ratio sera maintenu dans la mesure du possible au plus près de la hauteur et la largeur maximum spécifiées.  Si \'oui\' et \'rognage\', l\'image sera toujours redimensionnée selon la hauteur et la largeur maximum spécifiées en maintenant le ratio et rognera ce qui dépasse ; ceci est pratique pour maintenir des images carrées.',
'INPUT_THE_MINIMUM_IMAGE_FILE_SIZE_IN_KBS_30eae6'	=>	'Entrez la taille du fichier d\'image minimum en KBS.',
'INPUT_THE_MAXIMUM_IMAGE_FILE_SIZE_IN_KBS_SET_TO_0__f73680'	=>	'Entrez la taille du fichier d\'image maximale en KBS. Mettre à 0 pour aucune limite.',
'UPLOAD_OF_NEW_PHOTO_1831ae'	=>	'Téléchargement d\'une nouvelle photo',
'NEW_PHOTO_REQUIRES_APPROVAL_d212d4'	=>	'Une nouvelle photo nécessite une approbation',
'ENABLE_OR_DISABLE_USAGE_OF_PAGING_5b27ec'	=>	'Activer ou désactiver l\'utilisation de la pagination.',
'INPUT_PAGE_LIMIT_PAGE_LIMIT_DETERMINES_HOW_MANY_RO_61ece3'	=>	'Marges de la page. Les marges de la page déterminent le nombre de lignes affichées par page. Si la recherche est désactivé, les marges peuvent toujours être utilisées pour limiter le nombre de lignes affichées.',
'ENABLE_OR_DISABLE_USAGE_OF_SEARCH_ON_ROWS_cf0975'	=>	'Activer ou désactiver l\'utilisation de la recherche sur les lignes.',
'SELECT_THE_ROW_ORDERING_30243c'	=>	'Sélectionnez l\'ordre des lignes.',
'DATE_ASC_a5871f'	=>	'Date ascendente',
'DATE_DESC_bcfc6d'	=>	'Date descendante',
'FILENAME_ASC_44f721'	=>	'Nom de fichier ascendant',
'FILENAME_DESC_13d728'	=>	'Nom de fichier descendant',
// 30 language strings from file cbgroupjivephoto/component.cbgroupjivephoto.php
'GROUP_DOES_NOT_EXIST_df7d25'	=>	'Le groupe ne doit pas exister.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_UPLOAD_A_c06972'	=>	'Vous ne disposez pas des autorisations suffisantes pour télécharger une photo dans ce groupe.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_EDIT_THI_6eccd3'	=>	'Vous ne disposez pas des autorisations suffisantes pour éditer cette photo.',
'SELECT_PUBLISH_STATE_OF_THIS_PHOTO_UNPUBLISHED_PHO_75ff3b'	=>	'Sélectionnez l\'état de publication de cette photo. Les photos non publiées ne seront pas visibles par le public.',
'OPTIONALLY_INPUT_A_PHOTO_TITLE_TO_DISPLAY_INSTEAD__323e09'	=>	'Entrez éventuellement un titre de photo à afficher à la place du nom de fichier.',
'SELECT_THE_PHOTO_TO_UPLOAD_8e29df'	=>	'Sélectionnez la photo à télécharger.',
'GROUP_PHOTO_LIMITS_EXT'	=>	'Votre photo doit être de type [ext].',
'GROUP_PHOTO_LIMITS_MIN'	=>	'Votre photo doit dépasser [size].',
'GROUP_PHOTO_LIMITS_MAX'	=>	'Votre photo ne doit pas dépasser [size].',
'OPTIONALLY_INPUT_A_PHOTO_DESCRIPTION_d4c183'	=>	'Entrez éventuellement une description de photo.',
'INPUT_THE_PHOTO_OWNER_ID_PHOTO_OWNER_DETERMINES_TH_eb7b03'	=>	'Entrez l\'ID du propriétaire de la photo. Le propriétaire de la photo détermine le créateur de la photo spécifié par ID Utilisateur.',
'GROUP_PHOTO_FAILED_TO_SAVE'	=>	'Echec sauvegarde de la photo ! Erreur : [error]',
'GROUP_PHOTO_DATE_FORMAT'	=>	'M j, Y',
'NEW_GROUP_PHOTO_9ba416'	=>	'Nouvel photo de groupe',
'USER_HAS_UPLOADED_THE_PHOTO_PHOTO_IN_THE_GROUP_GRO_429420'	=>	'[user] a télécharger la photo [photo] dans le groupe [group]!',
'NEW_GROUP_PHOTO_AWAITING_APPROVAL_221466'	=>	'Nouvelle photo de groupe en attente d\'approbation',
'USER_HAS_UPLOADED_THE_PHOTO_PHOTO_IN_THE_GROUP_GRO_e90ac6'	=>	'[user] a télécharger la photo [photo] dans le groupe [group] et est en attente d\'approbation !',
'PHOTO_UPLOADED_SUCCESSFULLY_AND_AWAITING_APPROVAL_492ec3'	=>	'Photo téléchargée avec succès et en attente d\'approbation!',
'PHOTO_UPLOADED_SUCCESSFULLY_0b02f3'	=>	'Photo télécharger avec succès !',
'PHOTO_SAVED_SUCCESSFULLY_726f86'	=>	'Photo sauvegardé avec succès !',
'YOUR_PHOTO_IS_AWAITING_APPROVAL_d5f199'	=>	'Votre photo est en attente d\'approbation.',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_PUBLISH__dce5c6'	=>	'Vous ne disposez pas des autorisations suffisantes pour publier ou dé-publier cette photo.',
'PHOTO_DOES_NOT_EXIST_cd6623'	=>	'La photo n\'existe pas.',
'GROUP_PHOTO_STATE_FAILED_TO_SAVE'	=>	'Echec sauvegarde statut de la photo. Erreur: [error]',
'PHOTO_UPLOAD_REQUEST_ACCEPTED_bf6572'	=>	'Demande de téléchargement de photo acceptée',
'YOUR_PHOTO_PHOTO_UPLOAD_REQUEST_IN_THE_GROUP_GROUP_9728ad'	=>	'Votre demande de téléchargement de la photo [photo] dans le groupe [group] a été acceptée !',
'PHOTO_STATE_SAVED_SUCCESSFULLY_2f8a03'	=>	'Staut de la photo sauvegardé avec succès !',
'YOU_DO_NOT_HAVE_SUFFICIENT_PERMISSIONS_TO_DELETE_T_8777b2'	=>	'Vous ne disposez pas des autorisations suffisantes pour supprimer cette photo.',
'GROUP_PHOTO_FAILED_TO_DELETE'	=>	'Echec supression de la photo. Erreur : [error]',
'PHOTO_DELETED_SUCCESSFULLY_a9f27f'	=>	'Photo supprimé avec succès !',
// 7 language strings from file cbgroupjivephoto/library/Table/PhotoTable.php
'OWNER_NOT_SPECIFIED_4e1454'	=>	'Propriétaire non précisé !',
'GROUP_NOT_SPECIFIED_70267b'	=>	'Groupe non précisé !',
'GROUP_DOES_NOT_EXIST_adf2fd'	=>	'Le groupe n\'existe pas !',
'GROUP_PHOTO_UPLOAD_INVALID_EXT'	=>	'Extension [ext] de la photo invalide. Télécharger uniquement des [exts], s\'il vous plait !',
'GROUP_PHOTO_UPLOAD_TOO_SMALL'	=>	'La phot est trop petite, la taille minimum est {size] !',
'GROUP_PHOTO_UPLOAD_TOO_LARGE'	=>	'La taille de la photo excède le maximum de [size] !',
'PHOTO_NOT_SPECIFIED_dd1bfc'	=>	'Photo non spécifié !',
// 3 language strings from file cbgroupjivephoto/library/Trigger/AdminTrigger.php
'PHOTOS_5daaf2'	=>	'Photos',
'ADD_NEW_PHOTO_TO_GROUP_2df00d'	=>	'Ajouter une nouvelle photo au groupe.',
'CONFIGURATION_254f64'	=>	'Configuration',
// 6 language strings from file cbgroupjivephoto/library/Trigger/PhotoTrigger.php
'DISABLE_bcfacc'	=>	'Désactivé',
'ENABLE_2faec1'	=>	'Activé',
'ENABLE_WITH_APPROVAL_575b45'	=>	'Activer avec approbation',
'OPTIONALLY_ENABLE_OR_DISABLE_USAGE_OF_PHOTOS_GROUP_44b054'	=>	'Activez ou désactivez éventuellement l\'utilisation des photos. Les propriétaires et les administrateurs de groupe sont exemptés de cette configuration et peuvent toujours télécharger des photos. Notez que les photos existantes seront toujours accessibles.',
'DONT_NOTIFY_3ea23f'	=>	'Ne pas notifier',
'SEARCH_PHOTOS_e11345'	=>	'Recherche photos...',
// 10 language strings from file cbgroupjivephoto/templates/default/activity.php
'PHOTO_AWAITING_APPROVAL_IN_YOUR_GROUP'	=>	'La photo [photo] est en attente d\'approbation dans votre groupe [groupe]',
'PHOTO_AWAITING_APPROVAL_IN_GROUP'	=>	'La photo [photo] est en attente d\'approbation dans le groupe [groupe]',
'PHOTO_APPROVED_IN_YOUR_GROUP'	=>	'la photo [photo] a été approuvé dans votre groupe [group]',
'PHOTO_APPROVED_IN_GROUP'	=>	'la photo [photo] a été approuvé dans le groupe [group]',
'SHARED_PHOTO_IN_YOUR_GROUP'	=>	'a partagé la photo [photo] dans votre groupe [group]',
'SHARED_PHOTO_IN_GROUP'	=>	'a partagé la photo [photo] dans le groupe [group]',
'SHARED_A_PHOTO_6b8210'	=>	'a partagé la photo',
'SHARED_A_PHOTO_IN_YOUR_GROUP'	=>	'a partagé la photo dans votre groupe [group]',
'SHARED_A_PHOTO_IN_GROUP'	=>	'a partagé la photo dans le groupe [group]',
'ORIGINAL_0a52da'	=>	'Original',
// 6 language strings from file cbgroupjivephoto/templates/default/photo_edit.php
'EDIT_PHOTO_68ffc9'	=>	'Editer la photo',
'NEW_PHOTO_50a153'	=>	'Nouvelle photo',
'PHOTO_c03d53'	=>	'Photo',
'DESCRIPTION_b5a7ad'	=>	'Description',
'UPDATE_PHOTO_89bc50'	=>	'Mise à jour photo',
'UPLOAD_PHOTO_05e477'	=>	'Télécharger la photo',
// 7 language strings from file cbgroupjivephoto/templates/default/photos.php
'GROUP_PHOTOS_COUNT'	=>	'%%COUNT%% Photo|%%COUNT%% Photos',
'AWAITING_APPROVAL_af6558'	=>	'En attente d\'approbation',
'APPROVE_6f7351'	=>	'Approuver',
'ARE_YOU_SURE_YOU_WANT_TO_UNPUBLISH_THIS_PHOTO_31f072'	=>	'Etes-vous sûr de vouloir dé-publier cette photo ?',
'ARE_YOU_SURE_YOU_WANT_TO_DELETE_THIS_PHOTO_4d3e2d'	=>	'Etes-vous sûr de vouloir supprimer cette photo ?',
'NO_GROUP_PHOTO_SEARCH_RESULTS_FOUND_64adc0'	=>	'Aucun résultat trouvé dans le recherche de photo du groupe.',
'THIS_GROUP_CURRENTLY_HAS_NO_PHOTOS_8939ef'	=>	'Ce groupe n\'a actuellement aucune photos.',
);
