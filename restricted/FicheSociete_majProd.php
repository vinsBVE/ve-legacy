<?php
/**
* Actualise la table ModifProduitStand en fonction des données transmises ($p $champs ([nomChamps]=>ValeurChamps) et $profil)
*	
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if(!hasOneRight($droit)){
	if( !has_right($s,$w,5) ) {
		header("Location: /");
		die("");
	}
}
if (!$tool){
	$tools = new OutilsDeModification();
}
echo $tools->majModifProduitStand($s, $p, $champs, $profil);
?>
