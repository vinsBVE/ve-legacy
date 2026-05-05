<?php
/**
 * Actualise la table ModifSocieteStand en fonction des données transmises via
 * l'url
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}

if (!$tool){
	$tools = new OutilsDeModification();
}
/**
 * divide data to be saved into database
 * var $socFields		:	data to be saved into table Societe
 * var $modifSocFields	:	data to be saved into table ModifSocieteStand
 */
$socFields = array();
$modifSocFields = array();

include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");

foreach($champs as $fields => $value){
	$modifSocFields[$fields] = $champs[$fields];
}


/**
 * call to function that manages input data to appropriate table in database
 */
echo $tools->majModifSocieteStand($s, $modifSocFields, $profil);
if($socFields){
	foreach($socFields as $field => $value){
		$tools->majSociete($s,$field,$value);
	}
}

?>
