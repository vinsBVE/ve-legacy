<?php

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];

if( $argv[1] && $argv[2] ) {
  include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

include_once("/home/dirind/www/".$SITE_NAME."/private/checkMail.php");

$sql = "SELECT ID,Email FROM Visiteur WHERE MailingAllow < 0 OR MailingAllow = '2'";
$res = mysql_load_balanced_query($sql);
while ($rows = mysql_fetch_assoc($res)){
	
	$email = $rows["Email"];
	$resultat = mailCheck($email);
	if($resultat){
		echo "l'adresse ".$email." a été notée comme incorrecte mais il faut la reevaluer !!\n";
		$sqlUpdate = "UPDATE Visiteur SET MailingAllow = '1' WHERE ID = '".$rows["ID"]."'";
		$resUpdate = mysql_load_balanced_query($sqlUpdate);
		if($resUpdate){
			echo "Visiteur Mis a Jour!\n ";
		}
	}
	echo "\n";
}

?>
