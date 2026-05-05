<?php
/**
 * Script chargé d'afficher la liste des stands modifiés
 */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/logActionAnnonceurs.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");

authenticate_ve_user();

if( empty($_REQUEST['page']) ) {
    $page = 1;
}
else{
    $page = $_REQUEST['page'];
}
require_once("ListeModifStand.class.php");
$assoCat = isset($_REQUEST['assoCat']) ? $_REQUEST['assoCat'] : null;
$assoCom = isset($_REQUEST['assoCom']) ? $_REQUEST['assoCom'] : null;
$liste = new ListeModifStand($page,'all', $assoCat, $assoCom);
$liste->setUrl("https://".make_url_site()."/restricted/FicheSocieteComparaison/liste_modification.php");
echo $liste->getHtml();
?>
