<?php
/**
 * Ce script récupére sur le serveur aposition une liste de graphe interessants
 * pour les afficher sur une interface du site
**/

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];

$thisDir = dirname(__FILE__);
require_once($thisDir . '/FtpGraphAposition.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');
$objLog = new GestionLog();

$base_dir="/home/dirind/www/".$SITE_NAME."/graph_aposition/";
$dest_graph=$base_dir."today/";
$dest_sav=$base_dir."hier";
$dest_sav2=$base_dir."hier2";

//nettoi le rep d'hier
exec("rm -rf ".$dest_sav);
rename($dest_graph,$dest_sav);
mkdir($dest_graph,0755);
$base_distant_dir="/out/graphs/";

$liste_dir=array($SITE_ID.".com",$SITE_ID.".fr",$SITE_ID.".es",$SITE_ID.".de",$SITE_ID.".it", mb_strtoupper($SITE_ID, PROJECT_CHARSET));

$objFtp = new FtpGraphAposition($dest_graph,$distant_dir);

//connexion
$objFtp->connect();

foreach ($liste_dir as $new_dir){
    $objFtp->change_dir($base_distant_dir.$new_dir);
    // download des fichiers
    $objFtp->download("crawl unique 15jours-Google-200-par-categories.png", $new_dir . "/");
    $objFtp->download("crawl unique 15jours-Google-200-par-domaines.png", $new_dir . "/");
    $objFtp->download("crawl-Google-200-par-categories.png", $new_dir . "/");
    $objFtp->download("crawl unique 15jours-Google-3xx-par-categories.png", $new_dir . "/");
    $objFtp->download("crawl unique 15jours-Google-3xx-par-domaines.png", $new_dir . "/");
    $objFtp->download("crawl unique 15jours-Google-4xx-par-categories.png", $new_dir . "/");
    $objFtp->download("crawl unique 15jours-Google-4xx-par-domaines.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-200-par-categories.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-200-par-domaines.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-3xx-par-categories.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-3xx-par-domaines.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-4xx-par-categories.png", $new_dir . "/");
    $objFtp->download("pages-actives-15j-Google-4xx-par-domaines.png", $new_dir . "/");
    $objFtp->download("visite-Google-200-par-categories.png", $new_dir . "/");
    $objFtp->download("visite-Google-200-par-domaines.png", $new_dir . "/");
    $objFtp->download("visite-Google-3xx-par-categories.png", $new_dir . "/");
    $objFtp->download("visite-Google-3xx-par-domaines.png", $new_dir . "/");
    $objFtp->download("visite-Google-4xx-par-categories.png", $new_dir . "/");
    $objFtp->download("visite-Google-4xx-par-domaines.png", $new_dir . "/");
}

if($SITE_ID=="di"){
    $dateToday=date("Y-m-d");

    $sous_rep = "aposition";
    $frequency = "Monthly";

    //recuperation du fichier sbx-analog-details.txt qu'on met dans le repertoire de log Monthly
    $file = "sbx-analog-details.txt";
    $logFile = $objLog->generateFileFullPath($sous_rep."/".$file,$frequency);
    $base_dir_txt = $objLog->getRootDirectoryPath()."/".$frequency."/".$sous_rep."/";

    $objFtp->setLocalDir($base_dir_txt);
    $objFtp->change_dir("/out/");

    $objFtp->download($file);
    rename($base_dir_txt."sbx-analog-details.txt",$base_dir_txt."sbx-analog-details-".$dateToday.".txt");

    $file = "sbx-analog-details-31days.txt";
    $logFile = $objLog->generateFileFullPath($sous_rep."/".$file,$frequency);
    $base_dir_txt = $objLog->getRootDirectoryPath()."/".$frequency."/".$sous_rep."/";
    $objFtp->download($file);
    rename($base_dir_txt."sbx-analog-details-31days.txt",$base_dir_txt."sbx-analog-details-31days-".$dateToday.".txt");
}

// fermeture de la connexion
$objFtp->close_connection();

echo "Fin du script ftp_recup_graphe.php<br/>\n";
?>
