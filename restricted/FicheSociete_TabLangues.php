<?php
/**
 *
 * @theme : Fiche Societe
 * @theme : création du tableau des langues
 *
 */
include_once(Application::getPathBeginning().'/scripts/cookies.fun.php');

if(!isset($force_langue) OR !$force_langue){
	$host = $_SERVER['HTTP_HOST'];
	preg_match("/.+\.(.+)$/",$host,$tok);
	$langue_choisie = Application::getLanguage();
	if(!$traitement && $SITE_NAME=="www") {
		LibCookies::_Setcookie("l",$langue_choisie,time()+31536000,"/");
	}
}

$langue_choisie = ucfirst(strtolower($langue_choisie));
$tab_langues = array("En","De","Fr","Es","It");
$tab_langues_full = array("En","De","Fr","Es","It", "Zh", "Pt", "Ru", "Ja");
if (!empty($langue_choisie)){
    unset($tab_langues[array_search($langue_choisie, $tab_langues)]);
    array_unshift($tab_langues, $langue_choisie);
    unset($tab_langues_full[array_search($langue_choisie, $tab_langues_full)]);
    array_unshift($tab_langues_full, $langue_choisie);
}
?>
