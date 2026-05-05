<?php
/**
* @theme video
* @theme Script de traitement des video marquées comme "à traiter" en base de donnée (statut = 3)
*
* @param : SITE_ID
* @param : SITE_NAME
*
*/

//pour lancement en ligne de commande (tache cron)
if(!$SITE_ID){
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    $br = "\n";
	$b = "";
	$bf = "";
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	echo "Traitement des videos".$br;
}
else{
	$br = "<br>";
	$b = "<b>";
	$bf = "</b>";
	?>
	<html>
	<head>
		<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
	</head>
	<body>
	<h2>Traitement des videos</h2>
	<?php
}

include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");

//récupération de la liste d'id des video à traiter
$tabId = traitementVideo::getListeIdATraiter();
$nbId = count($tabId);
//traitement pour chaque video de la liste
foreach($tabId as $id){
	$video = new traitementVideo($id, true);
	echo $br.$b."videoProduit id: $id".$bf.$br;
	$video->saveVr(true);
	$video->saveThumbnail("00:00:10.00", false);
	flush();
}
if ($nbId>0){
	echo $br.$b."ok".$bf.$br;
}
else{
	echo "aucune video à traiter en base...".$br;
}


if (!$SITE_ID){
?>
	</body>
<?php } ?>
