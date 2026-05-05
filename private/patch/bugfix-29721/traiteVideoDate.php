<?php
/**
* @theme video
* @theme Script de traitement des video marquées comme "à traiter" en base de donnée (statut = 3)
*
* @param : SITE_ID
* @param : SITE_NAME
*
*/

$help = <<< EOF
Usage: php traiteVideoDate.php [SITEID] [DATEINF] [DATESUP] [LIMIT]
DESCRIPTION :
[SITEID]: par exemple di
[DATEINF]: date au format timestamp
[DATESUP]: date au format timestamp
[LIMIT]: Nombre maximum de video à traiter
OPTIONS :
    -h             Aide contextuelle
EOF;

// Demande d'aide grâce à l'argument dédié.
if (in_array('-h', $argv) || $argc < 1) {
    echo $help;
    exit();
}


    $SITE_ID = $argv[1];
    $SITE_NAME = 'www';
    $DATEINF = $argv[2];
    $DATESUP = $argv[3];
    $LIMIT = $argv[4];
    $br = "\n";
	$b = "";
	$bf = "";
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	echo "Traitement des videos".$br;


include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");

//récupération de la liste d'id des video à traiter
$resultat = array();
$sql = "SELECT id, extVO
        FROM videoProduit
        WHERE UNIX_TIMESTAMP(dateMaj) > $DATEINF "
            . "AND UNIX_TIMESTAMP(dateMaj) < $DATESUP"
        . " LIMIT $LIMIT;";

$rep = mysql_load_balanced_query($sql);

while ($lig = mysql_fetch_assoc($rep)) {
    if ($ext) {
        $resultat[$lig['id']] = $lig['extVO'];
    } else {
        $resultat[] = $lig['id'];
    }
}
$tabId = $resultat;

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

?>
