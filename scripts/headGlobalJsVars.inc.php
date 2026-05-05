<?php
/**
 * Fichier responsable de la génération de toutes les variables
 * javascript globale utilisables dans le reste des scripts.
 *
 */
global $l;
// ******************* //
// Ajout des variables //
// ******************* //
/*********************
 * VARIABLE TRADUCTION
 *********************/
$__GLOB__->getCSM()->registerHeadVar('Trad_146', Translate(146,$l));
$__GLOB__->getCSM()->registerHeadVar('Trad_1060', Translate(1060,$l));
$__GLOB__->getCSM()->registerHeadVar('Trad_50', Translate(50,$l));
$__GLOB__->getCSM()->registerHeadVar('Trad_1004', Translate(1004,$l));


$liens_lng = array();
	$lien_lng["En"] = array('url'=>"https://".make_url_site("En"), 'alt'=>Translate(146,'En'));
	$lien_lng["De"] = array('url'=>"https://".make_url_site("De"), 'alt'=>Translate(146,'De'));
	$lien_lng["Fr"] = array('url'=>"https://".make_url_site("Fr"), 'alt'=>Translate(146,'Fr'));
	$lien_lng["Es"] = array('url'=>"https://".make_url_site("Es"), 'alt'=>Translate(146,'Es'));
	$lien_lng["It"] = array('url'=>"https://".make_url_site("It"), 'alt'=>Translate(146,'It'));
$__GLOB__->getCSM()->registerHeadVar('LangUrls', $lien_lng);

/*********************
 * VARIABLE GLOBALES
 *********************/
// Domaine sur lequel on se trouve (utilisé par cookies.fun.js)
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_myDomain', LibCookies::cherche_domaine());

// Stocker le message d'erreur correspondant à une erreur avec la taille du produit non fournit
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_missingProductLength', Translate(2153));

// Stocker le message d'erreur correspondant à une erreur avec la taille du produit pas réglementaire
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_lengthOutOfRange', Translate(1693));


// Sous-Domaine sur lequel on se trouve
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_subDomain', Application::getUrlBeginning());

// Url de changement de pays
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_lien_loc', "https://".make_url_site($l)."/?loc=1".$lc);


// Url de base pour la recherche des produits
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBaseUrlProduit', 'https://' . make_url_site($l));

$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_uncompleteProduct', Translate(2065, $l));

// Url de base pour la recherche des produits
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBaseUrlVideo', 'https://' . make_url_site($l,'video'));

// Url de base des images
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_BaseUrlImage', 'https://' . make_url_site($l, 'img').'/images_'.$__GLOB__->SITE_ID());

$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_CONTEXT', $__GLOB__->CONTEXT());

$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_pcg_group', '');


// Url de base pour la recherche des pdf
if ($__GLOB__->CONTEXT() == 'DEV') {
	$pdfStartUrl = $__GLOB__->SITE_NAME().'.pdf';
} else {
	$pdfStartUrl = 'pdf';
}
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBaseUrlPdf', 'https://' . $pdfStartUrl . '.' . make_fin_url($l));
unset($pdfStartUrl);

// Langue
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_l', $__GLOB__->GetVar('l'));

// Localisation
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_c', (int)$__GLOB__->GetVar('c'));
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_countryName_notState', getCountryNameNotState($__GLOB__->GetVar('c'), $__GLOB__->GetVar('l')));


// site id/name
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_SITE_ID', $__GLOB__->SITE_ID());
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_SITE_NAME', $__GLOB__->SITE_NAME());
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_SITE_LABEL', $__GLOB__->SITE_LABEL());

// Caractères ok pour la recherche (utilisé par UrlRecherche.js/header_recherche.js)
if ($__GLOB__->GetVar('l') == "De") {
    $CharNo = '¥µÀÁÂÃÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕØÙÚÛÝàáâãåæçèéêëìíîïðñòóôõøùúûýÿ';
    $CharOk = 'SOZsozYYuAAAAAACEEEEIIIIDNOOOOOUUUYaaaaaaceeeeiiiionooooouuuyy';
} else {
    $CharNo = '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ';
    $CharOk = 'SOZsozYYuAAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaaceeeeiiiionoooooouuuuyy';
}

$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_CharNo', $CharNo);
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_CharOk', $CharOk);
unset($CharNo, $CharOk);

// Articles (mot creux en fonction de la langue)
// On récupère le dico 1141 qui contient les articles,
// on ajoute un espace à chaque article,
$tabArticles = explode("|",Translate(1141,$l));
$tabArticles = array_slice($tabArticles, 1, count($tabArticles) - 2);
foreach($tabArticles as $k=>$v){
	$tabArticles[$k]=' '.$v.' ';
}
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_article', $tabArticles);
unset($tabArticles);

// Images de fond pour le formulaire de recherche
$bckgrndImgSearch = 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/barre-rech.gif';
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBarBackground', $bckgrndImgSearch);
unset($bckgrndImgSearch);

// Titre du formulaire de recherche
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBarTitle', Translate(675));

// Text boutonOK du formulaire de recherche
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_searchBarButtonText', Translate(816));

// Icone de la liste des catégories dans le barre de recherche
$listIcon = 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/icone-liste.gif';
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_listIcon', $listIcon);
unset($listIcon);

// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_categoryListText', Translate(593));

// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_ProductText', Translate(78));				// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_ExposantsText', Translate(808));			// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_CataloguesText', Translate(758));			// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_NewsText', Translate(403));				// Texte "liste des catégories"
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_VideoText', Translate(1344));				// Texte "Vidéos"


// Variable indiquant si la section video est accessible (ie si plus de 500 videos sur le site)
$listeNavArgs = array($l);

include_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php');
$objNav = Application::createObject("ElementHeaderCountItem",$listeNavArgs);
// La valeur est formatée, il faut la remettre en int :
$video_available=  preg_replace( "/([ ,\.])/", '', $objNav->countItem['productVideo'] );
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_video_available', $video_available );


// Image de loading pour les zoom image lightBox
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_lightBoxloadingImage', 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/wait.gif');

// Titre du lien pour fermer les zoom image lightBox
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_lightBoxCloseLinkTitle', Translate(437));

// Texte du lien pour fermer les zoome image lightBox
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_lightBoxCloseLinkText', "https://".make_url_site($l,'img')."/images_".$__GLOB__->SITE_ID()."/2ai/close-Tr-".$l.".gif");//avant : Translate(998)

$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_defaultImgDir', "https://".make_url_site($l,'img')."/images_".$__GLOB__->SITE_ID()."/");

// Texte de marquage des traductions automatiques.
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_tradAutoMarkerText', '<div style="padding:4px;text-align:center;font-weight:bold;color:black;">'.Translate(1113).'</div>');

// Texte du lien pour voir la tracution
$__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_viewTradLinkText', Translate(1092));

//Les couleurs
$__GLOB__->getCSM()->registerHeadVar('SITE_FGCOLOR', $SITE_FGCOLOR);
// **************************** //
// Fin de l'ajout des variables //
// **************************** //

?>
