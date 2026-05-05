<?php
/*
 * Créé le 5 mai. 08 par jeff 
 * C'est un script dont l'objectif est d'être appelé via ajax. Pour la sécurité,
 * on vérifie quand même que la société est bien authentifiée. Il va permettre
 * de changer l'état d'un visiteur ( panel d'admin sur l'affichage des demandes
 * )
 * @param $_GET["s"] Id de la société
 * @param $_GET["w"] mot de passe
 * @param $_GET["IDVis"] Id du visiteur
 * @param $_GET["Exclusion"] Nouveau mode exclusion (-1 = exclure ; 9
 * =blacklister)
 * @return "0"=> echec - "1"=>réussite
 */
require("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
require("/home/dirind/www/".$SITE_NAME."/restricted/visiteurPrivate.class.php");
if(!isset($_GET["s"])||!isset($_GET["w"]) || !isset($_GET["IDVis"]) || !isset($_GET["Exclusion"])){
	// Manque un param => pas bon => 0 = suppression échouée
	die("0");	
}
if( !has_right($_GET["s"],$_GET["w"],4) ) {
	// pass et société ne correspondent pas => pas bon => 0 = suppression échouée
	die("0");
}
// on commence à pas être trop mauvais
$monvisiteur=new visiteurPrivate(array());
// on l'initialise pour faire d'éventuelles verif
$monvisiteur->initFromBD($_GET["IDVis"]);
$monvisiteur->setExclusion($_GET["Exclusion"]);
if($monvisiteur->appliqueExclusion()){
	die("1");
}
else{
	// Echec de l'exclusion
	die("0");
}
?>
