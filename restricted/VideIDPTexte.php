<?php
/**
 * 
 * @theme Vide l'idp texte dui produit sélectionnée dans la langue choisie
 * 
 * @param $idprod = id du produit a modifier
 * @param $lg = langue choisie
 * @param $droit
 * 
 */

include_once("../scripts/header_global.inc.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/FicheSociete_DroitDI.php");

$extensions = array("");
foreach ($extensions as $extension){
	$sql = "UPDATE Produit".$extension." SET IDPTexte".$lg." = '' WHERE ID ='".$idprod."'";
	if(preg_match("/Modif/",$extension)){
		$res = mysql_load_balanced_cache_query($sql);
	}
	else {
		$res = mysql_load_balanced_ALL_query($sql);
	}
}


if($res){
	echo "1";
}
else{
	echo "0";
}
?>
