<?php
/**
 * Fichier responsable de la génération de toutes les variables
 * javascript globale utilisables dans le reste des scripts.
 *
 * Utilise la classe headGlobalJsVarsManager qui est définie dans le fichier lui même.
 *
 */

/* TestZ
var_dump(Translate(1141,$l));
die('testZ');
*/

// On donne le bon header à apache
header('content-type: text/javascript');

// On inclue la classe à utiliser. Il y a un if define dans la fichier donc
// on fait un include (plus rapide que include_once.
include ('/home/dirind/www/' . $SITE_NAME . '/scripts/headGlobalJsVarsManager.class.php');

// On instancie le manager
$GVjsManager = new headGlobalJsVarsManager(HeadGlobalJsVars_NOHTMLEMBED);

// ******************* //
// Ajout des variables //
// ******************* //

// Domaine sur lequel on se trouve (utilisé par cookies.fun.js)
$GVjsManager->addTextVar('myDomain', LibCookies::cherche_domaine());

// Url de base pour la recherche des produits
$GVjsManager->addTextVar('searchBaseUrlProduit', 'https://' . make_url_site($l));

// Url de base pour la recherche des pdf
if ($__GLOB__->CONTEXT() == 'DEV') {
	$pdfStartUrl = $__GLOB__->SITE_NAME().'.pdf';
} else {
	$pdfStartUrl = 'pdf';
}
$GVjsManager->addTextVar('searchBaseUrlPdf', 'https//' . $pdfStartUrl . '.' . make_fin_url($l));
unset($pdfStartUrl);

// Url de base pour la recherche des video
$GVjsManager->addTextVar('searchBaseUrlVideo', 'https://' . make_url_site($l));

// Langue
$GVjsManager->addTextVar('l', $__GLOB__->GetVar('l'));

// Localisation
$GVjsManager->addNumericVar('c', $__GLOB__->GetVar('c'));

// site id
$GVjsManager->addTextVar('SITE_ID', $__GLOB__->SITE_ID());

// Caractères ok pour la recherche (utilisé par UrlRecherche.js/header_recherche.js)
if ($__GLOB__->GetVar('l') == "De") {
	$CharNo = '¥µÀÁÂÃÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕØÙÚÛÝàáâãåæçèéêëìíîïðñòóôõøùúûýÿ';
	$CharOk = 'SOZsozYYuAAAAAACEEEEIIIIDNOOOOOUUUYaaaaaaceeeeiiiionooooouuuyy';
} else {
	$CharNo = '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ';
	$CharOk = 'SOZsozYYuAAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaaceeeeiiiionoooooouuuuyy';
}
$GVjsManager->addTextVar('CharNo', $CharNo);
$GVjsManager->addTextVar('CharOk', $CharOk);
unset($CharNo, $CharOk);

// Articles (mot creux en fonction de la langue)
// On récupère le dico 1141 qui contient les articles,
// on ajoute un espace à chaque article,
$tabArticles = explode("|",Translate(1141,$l));
$tabArticles = array_slice($tabArticles, 1, count($tabArticles) - 2);
array_walk($tabArticles, array($GVjsManager, 'addSpaces'));
$GVjsManager->addTextVar('article', $tabArticles);
unset($tabArticles);

// Images de fond pour le formulaire de recherche
$bckgrndImgSearch = 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/barre-rech.gif';
$GVjsManager->addTextVar('searchBarBackground', $bckgrndImgSearch);
unset($bckgrndImgSearch);

// Titre du formulaire de recherche
$GVjsManager->addTextVar('searchBarTitle', Translate(675));

// Text boutonOK du formulaire de recherche
$GVjsManager->addTextVar('searchBarButtonText', Translate(816));

// Icone de la liste des catégories dans le barre de recherche
$listIcon = 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/icone-liste.gif';
$GVjsManager->addTextVar('listIcon', $listIcon);
unset($listIcon);

// Texte "liste des catégories"
$GVjsManager->addTextVar('categoryListText', Translate(593));

// Texte "liste des catégories"
$GVjsManager->addTextVar('ProductText', Translate(78));		// Texte "liste des catégories"
$GVjsManager->addTextVar('ExposantsText', Translate(808));		// Texte "liste des catégories"
$GVjsManager->addTextVar('CataloguesText', Translate(758));		// Texte "liste des catégories"
$GVjsManager->addTextVar('NewsText', Translate(403));			// Texte "liste des catégories"
$GVjsManager->addTextVar('VideoText', Translate(1344));// Texte "Vidéos"

// Image de loading pour les zoom image lightBox
$GVjsManager->addTextVar('lightBoxloadingImage', 'https://' . make_url_site($l,"img") . '/images_' . $__GLOB__->SITE_ID() . '/2ai/wait.gif');

// Titre du lien pour fermer les zoom image lightBox
$GVjsManager->addTextVar('lightBoxCloseLinkTitle', Translate(437));

// Texte du lien pour fermer les zoome image lightBox
$GVjsManager->addTextVar('lightBoxCloseLinkText', "https://".make_url_site($l,'img')."/images_".$__GLOB__->SITE_ID()."/2ai/close-Tr-".$l.".gif");//avant : Translate(998)

$GVjsManager->addTextVar('defaultImgDir', "https://".make_url_site($l,'img')."/images_".$__GLOB__->SITE_ID()."/");

// Texte de marquage des traductions automatiques.
$GVjsManager->addTextVar('tradAutoMarkerText', '<div style="padding:4px;text-align:center;font-weight:bold;color:black;">'.Translate(1113).'</div>');

// Texte du lien pour voir la tracution
$GVjsManager->addTextVar('viewTradLinkText', Translate(1092));

// Variable indiquant si la section video est accessible (ie si plus de 500 videos sur le site)
$listeNavArgs = array($l);
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php');
$objNav = Application::createObject("ElementHeaderCountItem",$listeNavArgs);
// La valeur est formatée, il faut la remettre en int :
$video_available=  preg_replace( "/([ ,\.])/", '', $objNav->countItem['productVideo'] );
$GVjsManager->addTextVar( 'video_available', $video_available );


// **************************** //
// Fin de l'ajout des variables //
// **************************** //

// On écrit le résultat
$out = $GVjsManager->render(HeadGlobalJsVars_RETURNVALUE);
echo $out;

?>
