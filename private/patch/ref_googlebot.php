<?php

error_reporting(E_ALL ^ E_NOTICE);
if(!$SITE_ID && $argv[1]){
    $SITE_ID = $argv[1];
}
else{
    die("Pas assez d'arguments, impossible de recuperer le SITE_ID\n");
}
if(!$SITE_NAME && $argv[2]){
    $SITE_NAME = $argv[2];
}
else{
    die("Pas assez d'arguments, impossible de recuperer le SITE_NAME\n");
}

include_once "/home/dirind/www/devve/scripts/CronEnvironnement.php";
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");

$date_lancement = "Lancement du script (".date("Y/m/d - H:i:s").")";

$logFile = "/home/dirind/www/devve/data_".$SITE_ID."/idv_googlebot_out.log";
$fp_out = fopen($logFile,"w");

fwrite($fp_out, $date_lancement);

//Requete sur table robots (a peu près 50 000)
$sql_robots = "SELECT DISTINCT IDV FROM Robots WHERE 1";
$res_robots = mysql_load_balanced_query($sql_robots);

$total_suppr = 0;

for($i=0;$i<10000;$i++){
	$tableVisite= LibTableVisite::getNomTableVisite($i, $SITE_ID);
	
	while ($dataRobots = mysql_fetch_assoc($res_robots) ) {
		$q = "DELETE FROM ".$tableVisite." WHERE Visiteur = '".$dataRobots['IDV']."'; ";
		$r = mysql_load_balanced_query($q);
		$total_suppr += mysql_affected_rows();
	}
	mysql_data_seek($res_robots, 0);
}

$date_fin =  "\n\nSCRIPT OK (".date("Y/m/d - H:i:s")."\nNbre de suppressions total : ".$total_suppr;
fwrite($fp_out, $date_fin); 
fclose($fp_out);
