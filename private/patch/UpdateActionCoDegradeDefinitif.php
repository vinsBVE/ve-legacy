<?php
if(!isset($SITE_ID) && isset($argv[1])) {
    $SITE_ID = $argv[1];
}
if(!isset($SITE_NAME) && isset($argv[2])) {
    $SITE_NAME = $argv[2];
}

// Définir la base à Attaquer 
switch($SITE_ID) {
    case "di" :
        $portail = "DirectIndustry";
        break;
    case "ae" :
        $portail = "ArchiExpo";
        break;
    case "ne" :
        $portail = "NauticExpo";
        break;
    case "me" :
        $portail = "MedicalExpo";
}
// Inclure l'environnement d'execution des crons
include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

// Récupérer la reference de la fiche des résultats à modifier
$requeteSelect =
    "SELECT RefFiche " .
    "FROM `" . $portail . "Donnees`.`Annonceurs` AS annonce " .
    "WHERE " . 
	"StatuCom = 'DégradéDéfinitif' " .
	"AND PublicationWeb = '-1' " .
	"AND annonce.RefFiche IN ( " .
		"SELECT actionCo.RefFiche " . 
		"FROM `" . $portail . "Donnees`.`Action co` AS actionCo " .
		"WHERE " . 
			"Titre = 'RETIRE remis en ligne automatiquement' " .
	")";

// Jouer la requete
$r = mysql_load_balanced_query($requeteSelect);
// Parser les resultats
while($r && $d=mysql_fetch_assoc($r)){
    // Mettre à jour la table "Action co"
	$qq = "UPDATE `" . $portail . "Donnees`.`Action co` SET Validation=-1 WHERE RefFiche=" . $d['RefFiche'];
	$rr = mysql_load_balanced_query($qq);
	// Mettre à jour la table "Annonceurs"
	$qq = "UPDATE `" . $portail . "Donnees`.`Annonceurs` SET AssoComFr='Chef" . mb_strtoupper($SITE_ID, PROJECT_CHARSET) . "' WHERE RefFiche=" . $d['RefFiche'];
	$rr = mysql_load_balanced_query($qq);
}
?>
