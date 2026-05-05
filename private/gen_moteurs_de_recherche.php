<?php
/**
 * @addtotheme detectionMoteurRecherche Detection des moteurs de recherche
 * Script pour la génération des fichiers cache pour la détection
 * des moteurs de recherche. Une fois que tous les moteurs de recherche
 * ont été tagués avec le Prenom 'Moteur de recherche' dans la table Visiteur,
 * on récupère leur log (signature) et leur IDV. Les entrées sont ensuite classées
 * dans un array en fonction d'un clef correspondant au 3 derniers caractère du log.
 *
 * string $clef = 3derniersCharsDuLog
 * array(string $clef => array(int $idv => string $log)).
 *
 * Lors du remplissage de cette array, on procède à un dédoublonage: si plusieurs
 * identifiant existent pour le même log dans la table visiteur, seul le plus
 * petit sera retenu.
 *
 * Une fois que l'array est créé, on écrit sur le disque pour chacune des clefs
 * une sérialisation JSON de l'array qu'elle contient.
 *
 * @see AbstractVisiteur::checkSearchEngine()
 *
 */

// Récupération des variables d'environnement depuis les paramètres
// de la ligne de commande si elle n'existent pas.
if(!$SITE_ID && $argv[1]) {
    $SITE_ID = $argv[1];
}
if(!$SITE_NAME && $argv[2]) {
    $SITE_NAME = $argv[2];
}

// Si il nous manque des paramètres, on sort tout de suite avec un message d'erreur.
if (!$SITE_ID || !$SITE_NAME) {
    $errorMessage = "Paramètre SITE_ID et/ou SITE_NAME manquant.\n";
    $errorMessage .= "Utilisation: php -q " . __FILE__ . " <SITE_ID> <SITE_NAME>\n";
	die($errorMessage);
}

// Inclusion tout en un de l'environnemetn cron
include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

// On récupère tous les ID et Logs des moteurs de recherche en classant par ID croissant.
// @popmodif OCL 28.07.2007
// On ne prend que les Logs qui finissent par une adresse IP pour ne pas prendre ce qui
// ne contiennent que le userAgent et qui doivent aller dans le fichier userAgentOnly.json
$enginesQueryString = 'SELECT
	V.ID,
	VI.VisInfIp,
	VI.VisInfUserAgent
FROM
	Visiteur AS V, VisitorInformation AS VI
WHERE
	V.Prenom = "Moteur de recherche"
	AND VI.IDV = V.ID
	AND VI.VisInfIp > 0
ORDER BY
	V.ID';
$enginesResult = mysql_load_balanced_query($enginesQueryString);

// S'il y a une erreur de BDD, on sort
if (!$enginesResult) {
	$errorMessage = "Erreur de base de données\n";
	$errorMessage .= "Requête: " . $enginesQueryString . "\n";
	$errorMessage .= "Erreur mysql: " . mysql_error() . "\n";
	die($errorMessage);
}
// Initialisation du tableau pour la répartition des logs des moteurs
$logBalancedTree = array();

// On remplit le tableau avec les donneés de la base
// en supprimant les doublons éventuels
while (list($idv, $ip, $ua) = mysql_fetch_row($enginesResult)) {
	$ip = long2ip($ip);
    // On récupère la clef pour la répartition
    $key = mb_substr($ip, -3, NULL, PROJECT_CHARSET);
    // Si l'élément correspondant à la clef n'existe pas
    // on l'initialise (pour ne pas se chopper une erreur
    // quand on fait in_array au test suivant)
    if (!isset($logBalancedTree[$key])) {
    	$logBalancedTree[$key] = array();
    }
    // Si le log n'est pas déjà là, on le rajoute.
    if (!in_array($log, $logBalancedTree[$key])) {
    	$logBalancedTree[$key][$idv] = $ua.' - '.$ip;
    }
}

// Répertoire dans lequel on écrit les fichier cache pour les moteurs
$engineChacheDir = "/home/dirind/www/" . $SITE_NAME . "/data_" . $SITE_ID;
$engineChacheDir .= "/moteurs_de_recherche_" . $SITE_ID . "/";

// Si le répertoire n'existe pas, on le cré avec les bons droits.
if (!is_dir($engineChacheDir)) {
    mkdir($engineChacheDir);
    chmod($engineChacheDir,0777);
}
// Si le répertoire existe, on le vide avant de regénérer les fichiers.
// Si la suppression ne fonctionne pas, on imprime une erreur.
// @popmodif OCL 28.08.2007 On ne vide que les fichiers correspondant aux signatures
// en laissant en place le fichier correspondant aux userAgents.
else {
    $directoryHandle = opendir($engineChacheDir);
    while (($fileName = readdir($directoryHandle)) !== false) {
    	if (!in_array($fileName, array('.', '..', 'userAgentOnly.json'))) {
    	    $fullFileName = $engineChacheDir . $fileName;
    		if (!unlink($fullFileName)) {
    		  echo "Erreur en supprimant " . $fullFileName;
    		}
    	}
    }
    closedir($directoryHandle);
}

// On remet le tables de répartition des logs à 0.
reset($logBalancedTree);

// On construit les fichiers répartis dans le répertoire de cache
while (list($key, $logEntries) = each($logBalancedTree)) {
    $cachefile = $engineChacheDir . $key . ".json";
    $filePointer = fopen($cachefile,"w+");
    fwrite($filePointer, json_encode($logEntries));
    fclose($filePointer);
    chmod($cachefile, 0666);
}





// generate userAgentOnly file
$enginesQueryString = 'SELECT
	V.ID,
	VI.VisInfUserAgent
FROM
	Visiteur AS V, VisitorInformation AS VI
WHERE
	V.Prenom = "Moteur de recherche"
	AND V.Nom = "userAgentOnly"
	AND VI.IDV = V.ID
	AND VI.VisInfIp > 0
ORDER BY
	V.ID';
$enginesResult = mysql_load_balanced_query($enginesQueryString);
$dataLog = array();
while (list($idv, $ua) = mysql_fetch_row($enginesResult)) {
 	if(!isset($dataLog[$idv])){
	$dataLog[$idv] =$ua;
 	}

}

$cachefile =  $engineChacheDir ."userAgentOnly.json";
$filePointer = fopen($cachefile,"w+");
    fwrite($filePointer, json_encode($dataLog));
    fclose($filePointer);
    chmod($cachefile, 0666);



?>
