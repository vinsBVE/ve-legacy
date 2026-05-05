<?php
if($argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

//$delai_inactivite = 43200; //3600*12 = 12h
$delai_inactivite = 259200; //72h

// ici on nettoie la table Cookie apres $delai_inactivite minutes d'inactivité...
$q = "delete from Cookie where ( unix_timestamp(now()) - unix_timestamp(MAJ) ) > " . $delai_inactivite . " ";
$r = mysql_load_balanced_query($q,"www");

?>
