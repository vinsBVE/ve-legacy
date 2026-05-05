<?php
/**
 * Permet d'inclure la bonne classe Fiche Société correspondant aux droits
 * On l'instancie dans la variable $fs
 */
if (!isset($page_id)) {
    trigger_error("L'appel aux classes FicheSociete Necessite le page_id d'utilisation", E_USER_ERROR);
}

if (!isset($s)) {
    trigger_error("id Societe \$s manquant", E_USER_ERROR);
}

if (!isset($w)) {
    trigger_error("id Societe \$w manquant", E_USER_ERROR);
}

$wOutSourcing = "fs!RiGhtOwtSrCing";

if(!isset($droit) || empty($droit)) {
	if ($w==$w2ai || FALSE !== mb_strpos($w, $wOutSourcing, 0, PROJECT_CHARSET)) {
		$droit = 'stag';
	} else {
		$droit = '';
	}
} elseif ($w!=$w2ai && FALSE === mb_strpos($w, $wOutSourcing, 0, PROJECT_CHARSET)) {
	//pour ne pas acceder a une interface droit = XXX sans $w2ai
	$droit = '';
}

switch (mb_strtolower($droit, PROJECT_CHARSET)) {
    case 'stag' :
        include_once(Application::getPathBeginning() . '/restricted/FicheSocieteStagiaire.class.php');
        $fs = new FicheSocieteStagiaire($s, $w, $page_id);
        break;
    case 'on' :
    	include_once(Application::getPathBeginning() . '/restricted/FicheSocieteDroitOn.class.php');
      $fs = new FicheSocieteDroitOn($s, $w, $page_id);
        break;
    case 'commercial' :
        include_once(Application::getPathBeginning() . '/restricted/FicheSocieteCommercial.class.php');
        $fs = new FicheSocieteCommercial($s, $w, $page_id);
        break;
    default :
        include_once(Application::getPathBeginning() . '/restricted/FicheSocieteClient.class.php');
        $fs = new FicheSocieteClient($s, $w, $page_id);
        break;
}

$profil = $fs->profil;
?>
