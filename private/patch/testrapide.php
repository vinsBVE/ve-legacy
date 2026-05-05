<?php
/*
 * Créé le 29 avr. 2009 par jeff
 *
 */
if (!$SITE_NAME) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

include_once("/home/dirind/www/".$SITE_NAME."/lib/SQLClass/SQLTable.class.php");
 // Ticket #3666 Point n°2 : on fait une rotation pour éviter de bloquer la table le temps de l'optimize
try{
	$objSQLTable=new SQLTable("Visibilite",$SITE_ID);
	$objSQLTable->doMaintenance();
	unset($objSQLTable);
	echo("bingo");
}
catch (Exception $e) {
    echo 'Exception : '.$e->getMessage();
}
?>
