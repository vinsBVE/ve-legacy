<?php
/**
 * header a inclure dans tous les scripts pour la declaration de l'objet GlobalVar contenant les variables globales utiles
 *
 */
if(!$SITE_NAME) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}
if( !isset($__GLOB__) ) {
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/ObjetGlobal.php");
}
/**
 * tableau listant les visuel appliqués aux différents Element
 */
$tabVisuel["ElementProduit"] = array("VisuelTableauResultat","VisuelListPhotoRevival","VisuelListPhotoRevivalNoLien","VisuelDetailInfoRevival");
$tabVisuel["ElementCommPress"] = array("VisuelCommPress");
$tabVisuel["ElementSponsor"] = array("VisuelSponsor");
$tabVisuel["ElementSociete"] = array("VisuelListeSociete","VisuelListeSocietePdf");
$tabVisuel["ElementPagePDF"] = array("VisuelPDFPage");
$tabVisuel["ElementKWRef"] = array("VisuelListeSociete");
$__GLOB__->AddNewVar("AssoVisuelElem",$tabVisuel);

?>
