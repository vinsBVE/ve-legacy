<?php
if(!$SITE_ID && $argv[1]){
	$SITE_ID=$argv[1];
	if(!$SITE_NAME && $argv[2]){
		$SITE_NAME=$argv[2];
		include "/home/dirind/www/" . $SITE_NAME . "/scripts/CronEnvironnement.php";
	}
}

include_once Application::getPathBeginning() . '/restricted/alerteChrono.class.php';
$chronoFS = new alerteChrono('chrono FicheSociete (droit="' . $droit . '")');
$delaiAlerte = '30.0';
$chronoFS->marque('DEBUT DE FicheSociete.php');

include_once Application::getPathBeginning() . '/restricted/productBackOffice.php';

// Alerte sur les fiches societe trop longues à se charger.
$chronoFS->marque('FIN DE FicheSociete.php');
$chronoFS->alerteSiSuperieurA($delaiAlerte, 'la fiche de la societe ' . $s . ' est trop longue a se charger');
if ($_GET['chrono'] && $fs->chrono) {
	echo '
		<div style="background-color:#FFFFFF;margin:50px;padding-bottom:200px;">
			' . $fs->chrono->toString() . '
		</div>';
}
?>
