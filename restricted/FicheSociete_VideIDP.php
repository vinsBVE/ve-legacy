<?php
/**
 * 
 * Vide l'idp texte du produit sélectionné dans la langue choisie
 * 
 * @param $idprod = id du produit a modifier
 */
if ( empty($s) ) {
    echo "0";
    die();
}

global $__GLOB__;
require_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/FicheSocieteComparaison/Produit.class.php");

$prod = new Produit();
$res = $prod->videIdp($s, $_REQUEST);

if($res)
	echo "1";
else 	
	echo "0";

?>
