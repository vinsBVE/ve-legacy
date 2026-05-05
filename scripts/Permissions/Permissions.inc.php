<?php


/**
	Tableau des permissions fonctions des statutCom
	    "3" = "Abonné"

	    "1" = "Essai"
	    "12" = "EssaiPayant"

	    "15" = "Dégradé IVP"
	    "16" = "Dégradé Définitif IVP"

	    "4" = "Dégradé N"
	    "9" = "Dégradé Définitif N"


	 Règles de nommage:
	 	Prefixe:
	 		Afficher 	= SHOW
	 		Ajouter		= ADD
*/



$AssoOld2New = array(
	'0'	 =>	'9',	// Offline = Dégradé Définitif N
	'2'	 =>	'1',	// Relance = Essai
	'5'	 =>	'9',	// Abandon = Dégradé Définitif N
	'6'	 =>	'4',	// NonRéabo= Dégradé N
	'7'	 =>	'4',	// NonPaiem= Dégradé N
	'8'	 =>	'9',	// Retiré  = Dégradé Définitif N
	'11' =>	'12',	// EssaiDemo = EssaiPayant
	'13' => '1',	// AbonnéBranding = Essai
	'14' => '16'	// EssaiDefinitif = Dégradé Définitif IVP
);

$AffichageOrder = array(
	'SHOW_PRODUCT',
	'SHOW_NEW_PRODUCT',

	'SHOW_IDP_LINK',
	'SHOW_IDP_TEXT',
	'SHOW_TRAD',

	'SHOW_PDF',
	'SHOW_VIDEO',
	'SHOW_CAD',
	'SHOW_SALON',

	'SHOW_BTN_DEMANDE_TEL_LINK',
	'SHOW_BTN_DEMANDE_TEL_FORM',

	'SHOW_BTN_DEMANDE_OU_LINK',
	'SHOW_BTN_DEMANDE_OU_FORM',

	'SHOW_BTN_DEMANDE_DOC_LINK',
	'SHOW_BTN_DEMANDE_DOC_FORM',

	'SHOW_BTN_DEMANDE_DEVIS_LINK',
	'SHOW_BTN_DEMANDE_DEVIS_FORM',

	'SHOW_BTN_DEMANDE_RDV_LINK',
	'SHOW_BTN_DEMANDE_RDV_FORM'

);

$Permissions = array (
	'3' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => true,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 50,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => true,

		'CAN_SEND_MAIL'=> true,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>true,
		'CAN_VISITOR_POST_VE_DEMANDE'=>true,
		'CAN_SEND_DEMANDE_RECAP'=>true,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>true,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>true,

		'CAN_MANAGE_SALON'=>true,

		'MODIF_BTN_DEMANDE_TEL'=>true,
		'MODIF_BTN_DEMANDE_OU'=>true,
		'MODIF_BTN_DEMANDE_DOC'=>true,
		'MODIF_BTN_DEMANDE_DEVIS'=>true,
		'MODIF_BTN_DEMANDE_RDV'=>true,


		'CAN_EXPORT_STATS'=>true,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> true,
        'CAN_ADD_EXHIBITION'=>true,

        'IS_DEGRADE'=>false,

		'SHOW_LINK_IN_HREF'=>true

	),
	'1' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => true,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 25,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => true,

		'CAN_SEND_MAIL'=> true,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>true,
		'CAN_VISITOR_POST_VE_DEMANDE'=>true,
		'CAN_SEND_DEMANDE_RECAP'=>true,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>true,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>true,

		'CAN_MANAGE_SALON'=>true,

		'MODIF_BTN_DEMANDE_TEL'=>true,
		'MODIF_BTN_DEMANDE_OU'=>true,
		'MODIF_BTN_DEMANDE_DOC'=>true,
		'MODIF_BTN_DEMANDE_DEVIS'=>true,
		'MODIF_BTN_DEMANDE_RDV'=>true,


		'CAN_EXPORT_STATS'=>true,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> true,
        'CAN_ADD_EXHIBITION'=>true,

        'IS_DEGRADE'=>false,

		'SHOW_LINK_IN_HREF'=>true

	),
	'12' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => true,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 25,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => true,

		'CAN_SEND_MAIL'=> true,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>true,
		'CAN_VISITOR_POST_VE_DEMANDE'=>true,
		'CAN_SEND_DEMANDE_RECAP'=>true,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>true,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>true,

		'CAN_MANAGE_SALON'=>true,

		'MODIF_BTN_DEMANDE_TEL'=>true,
		'MODIF_BTN_DEMANDE_OU'=>true,
		'MODIF_BTN_DEMANDE_DOC'=>true,
		'MODIF_BTN_DEMANDE_DEVIS'=>true,
		'MODIF_BTN_DEMANDE_RDV'=>true,


		'CAN_EXPORT_STATS'=>true,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> true,
        'CAN_ADD_EXHIBITION'=>true,

        'IS_DEGRADE'=>false,

		'SHOW_LINK_IN_HREF'=>true


	),
	'15' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => false,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 10,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => false,

		'CAN_SEND_MAIL'=> true,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>true,
		'CAN_VISITOR_POST_VE_DEMANDE'=>false,
		'CAN_SEND_DEMANDE_RECAP'=>false,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>false,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>false,
		'CAN_MANAGE_SALON'=>false,

		'MODIF_BTN_DEMANDE_TEL'=>false,
		'MODIF_BTN_DEMANDE_OU'=>false,
		'MODIF_BTN_DEMANDE_DOC'=>false,
		'MODIF_BTN_DEMANDE_DEVIS'=>false,
		'MODIF_BTN_DEMANDE_RDV'=>false,

		'CAN_EXPORT_STATS'=>false,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> false,
        'CAN_ADD_EXHIBITION'=>false,

        'IS_DEGRADE'=>true,

		'SHOW_LINK_IN_HREF'=>false


	),
	'16' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => false,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 7,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => false,

		'CAN_SEND_MAIL'=> false,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>false,
		'CAN_VISITOR_POST_VE_DEMANDE'=>false,
		'CAN_SEND_DEMANDE_RECAP'=>false,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>false,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>false,
		'CAN_MANAGE_SALON'=>false,

		'MODIF_BTN_DEMANDE_TEL'=>false,
		'MODIF_BTN_DEMANDE_OU'=>false,
		'MODIF_BTN_DEMANDE_DOC'=>false,
		'MODIF_BTN_DEMANDE_DEVIS'=>false,
		'MODIF_BTN_DEMANDE_RDV'=>false,

		'CAN_EXPORT_STATS'=>false,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> false,
        'CAN_ADD_EXHIBITION'=>false,

        'IS_DEGRADE'=>true,

		'SHOW_LINK_IN_HREF'=>false

	),
	'4' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => false,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 5,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => false,

		'CAN_SEND_MAIL'=> true,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>false,
		'CAN_VISITOR_POST_VE_DEMANDE'=>false,
		'CAN_SEND_DEMANDE_RECAP'=>false,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>false,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>false,
		'CAN_MANAGE_SALON'=>false,

		'MODIF_BTN_DEMANDE_TEL'=>false,
		'MODIF_BTN_DEMANDE_OU'=>false,
		'MODIF_BTN_DEMANDE_DOC'=>false,
		'MODIF_BTN_DEMANDE_DEVIS'=>false,
		'MODIF_BTN_DEMANDE_RDV'=>false,

		'CAN_EXPORT_STATS'=>false,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> false,
        'CAN_ADD_EXHIBITION'=>false,

        'IS_DEGRADE'=>true,

		'SHOW_LINK_IN_HREF'=>false


	),
	'9' => array (
		'SHOW_PRODUCT' => true,
		'SHOW_NEW_PRODUCT' => false,
		'LIMIT_NB_PRODUCT' => false,
		'COEFF_RESULT_TAB' => 0,
		'PRODUCT_WITHOUT_INFORMATION' => false,
		'SHOW_PDF' => true,
		'HIDE_PDF_ONGLET'=>false,
		'SHOW_VIDEO' => true,
		'SHOW_CAD' => true,
		'SHOW_SALON' => true,
		'SHOW_IDP_LINK' => true,
		'SHOW_IDP_TEXT' => true,
		'SHOW_TRAD' => true,
		'SHOW_REQUEST_INFOS' => false,

		'CAN_SEND_MAIL'=> false,
		'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>false,
		'CAN_VISITOR_POST_VE_DEMANDE'=>false,
		'CAN_SEND_DEMANDE_RECAP'=>false,
		'SHOW_BTN_DEMANDE_TEL'=>true,
		'SHOW_BTN_DEMANDE_OU'=>true,
		'SHOW_BTN_DEMANDE_DOC'=>false,
		'SHOW_BTN_DEMANDE_RDV'=>false,

		'SHOW_BTN_DEMANDE_DEVIS'=>false,
		'CAN_MANAGE_SALON'=>false,

		'MODIF_BTN_DEMANDE_TEL'=>false,
		'MODIF_BTN_DEMANDE_OU'=>false,
		'MODIF_BTN_DEMANDE_DOC'=>false,
		'MODIF_BTN_DEMANDE_DEVIS'=>false,
		'MODIF_BTN_DEMANDE_RDV'=>false,

		'CAN_EXPORT_STATS'=>false,
		'SHOW_STATS_DETAILS'=>true,

		'CAN_UPDATE_BACK_OFFICE'=> false,
        'CAN_ADD_EXHIBITION'=>false,

        'IS_DEGRADE'=>true,

		'SHOW_LINK_IN_HREF'=>false
	)
);

$PermissionsDescription = array(
	'SHOW_PRODUCT' => 'Affichage des produits',
	'SHOW_NEW_PRODUCT' => 'Affichage des nouveaux produits sur la page d\'accueil',
	'LIMIT_NB_PRODUCT'=>'Utilisé à la fois pour déterminer si un statutCom a un nombre limité de produit et pour récupérer le cas échéant cette limite',
	'SHOW_PDF' => 'Affichage des PDF',
	'COEFF_RESULT_TAB' => 'Coefficient liées au StatutCom et utilisés dans la pondération des résultats de recherche',
	'PRODUCT_WITHOUT_INFORMATION'=> 'Détermine si le produit sera placé dans les résultats prioritaire',
	'HIDE_PDF_ONGLET'=>'Cf le ticket #1617, pour les anciennes société "dégradé", on cache l\'onglet PDF mais on laisse l\'accès pour Google via un petit lien discret en bas de page',
	'SHOW_VIDEO' => 'Affichage des vidéos',
	'SHOW_CAD' => 'Affichage des liens CAD',
	'SHOW_SALON' => 'Affichage des participations aux salons',
	'SHOW_IDP_LINK' => 'Affichage des IDP Liens',
	'SHOW_IDP_TEXT' => 'Affichage des IDP Texte',
	'SHOW_TRAD' => 'Afficher les traductions automatiques',
	'SHOW_REQUEST_INFOS' => 'Affichage des infos visiteur (si false: on remplace les caractères par des "X")',
	'CAN_SEND_MAIL'=> 'Envoiyer des mail de relance, d\'infos, etc',
	'CAN_VISITOR_POST_VE_DEMANDE'=>'
			A true:
				Cette variable permet au visiteur de faire une demande "VE" (avec le formulaire)
				ou d\'être redirigé sur le site de l\'annonceur (si le lien est fourni)
			A false:
				Si un lien demande est fourni, le visiteur devra s\'authentifier, puis il sera redirigé sur le site de l\'annonceur',
	'CAN_SEND_DEMANDE_RECAP'=>'A true: Prévenir la société qu\'elle a recu une demande, sinon, on n\'enregistre même pas dans la table des demandes lorsqu\'un visiteur en fait une.',
	'SHOW_BTN_DEMANDE_TEL'=>'Affichage du bouton de demande de contact',
	'SHOW_BTN_DEMANDE_OU'=>'Affichage du bouton de demande "Ou acheter"',
	'SHOW_BTN_DEMANDE_DOC'=>'Affichage du bouton de demande de documentation',
	'SHOW_BTN_DEMANDE_RDV'=>'Affichage du bouton de demande de rendez-vous (salons)',

	'SHOW_BTN_DEMANDE_DEVIS'=>'Affichage du bouton de demande de devis',
	'CAN_MANAGE_SALON'=>'Possibilité d\'acceder a l\'interface de gestion des salons (backoffice)',

	'MODIF_BTN_DEMANDE_TEL'=>'Modification du bouton de demande de contact',
	'MODIF_BTN_DEMANDE_OU'=>'Modification du bouton de demande "Ou acheter"',
	'MODIF_BTN_DEMANDE_DOC'=>'Modification du bouton de demande de documentation',
	'MODIF_BTN_DEMANDE_DEVIS'=>'Modification du bouton de demande de devis',
	'MODIF_BTN_DEMANDE_RDV'=>'Modification du bouton de demande de rendez-vous (salons)',

	'CAN_SEND_DETAILLED_COMPARAISON_MAIL'=>'Dans l\'interface d\'envoi de mail post-fiche de comparaison,
			on n\'envoi pas le mail de détails des problèmes a l\'annonceur,
			juste le mail direct (/restricted/FicheSociete_ActionModif.php)',
	'CAN_EXPORT_STATS'=>'Authorise l\'annonceur a exporter ces statistiques sous un format csv, xls, ...',
	'SHOW_STATS_DETAILS'=>'Authorise l\'annonceur a voir les détails de ses statistiques',
	'CAN_UPDATE_BACK_OFFICE'=> 'L\'annonceur a acces a son back office',
    'CAN_ADD_EXHIBITION'=> 'L\'annonceur peut ajouter des salons',
    'IS_DEGRADE'=>'L\'annonceur est dégradé',
	'SHOW_LINK_IN_HREF' => 'Display link on href or encrypted link on rel'
);


$Labels = array (
	'3' => 'Abonné',
	'1' => 'Essai',
	'12' => 'EssaiPayant',
	'15' => 'Dégradé IVP',
	'16' => 'Dégradé Définitif IVP',
	'4' => 'Dégradé N',
	'9' => 'Dégradé Définitif N',

	'-3' => 'Abonné',
	'-1' => '---',
	'-12' => 'EssaiPayant',
	'-15' => 'Dégradé IVP',
	'-16' => 'Dégradé Définitif IVP',
	'-4' => 'Dégradé N',
	'-9' => 'Dégradé Définitif N',

	// LES VIEUX
	'0' => 'Offline',
	'2' => 'Relance',
	'5' => 'Abandon',
	'6' => 'NonReabo',
	'7' => 'NonPaiem',
	'8' => 'Retiré',
	'11' => 'EssaiDemo',
	'12' => 'EssaiPayant',
	'13' => 'AbonneBranding',
	'14' => 'EssaiDefinitif'

);

//tableau des couleurs associées aux statutcom pour fiche societe
$Colors = array(
	'0' => '#FF0000',
	'1' => '#0300FF',
	'2' => '#3F5DE1',
	'3' => '#CF5763',
	'4' => '#9D9EA2',
	'5' => '#C0C0C0',
	'6' => '#C0C0C0',
	'7' => '#C0C0C0',
	'8' => '#C0C0C0',
	'9' => '#C0C0C0',
	'15' => '#C0C0C0',
	'16' => '#C0C0C0',
	'11' => '#0300FF',
	'12' => '#0300FF',
	'13' => '#CF5763',
	'14' => '#0300FF',

	'-1' => '#006162',
	'-2' => '#3F5DE1',
	'-3' => '#CF5763',
	'-4' => '#9D9EA2',
	'-5' => '#C0C0C0',
	'-6' => '#C0C0C0',
	'-7' => '#C0C0C0',
	'-8' => '#C0C0C0',
	'-9' => '#C0C0C0',
	'-15' => '#C0C0C0',
	'-16' => '#C0C0C0',
	'-11' => '#0300FF',
	'-12' => '#0300FF',
	'-13' => '#CF5763',
	'-14' => '#0300FF'
);

$regexpHideText = "/[^ ,-\.:@\/\n]/";

?>
