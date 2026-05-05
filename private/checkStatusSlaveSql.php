<?php

/**
 * verifie que la replication est bien active et qu'il y a pas eu d'erreur
 * 
 * 
 */

if(!$SITE_NAME){
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
}

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/checkStatusSlaveSql.inc.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

//on lance la commande d'analyse du statut de la replication
exec(" mysql -e \"show slave status\G\"",$retour);

$typeErr = lanceTestSqlSlave($retour);

if($typeErr != "OK"){
    $sujet = "Erreur Slave SQL de type - " .$typeErr;
    $to = "sysop@directindustry.com";
    $bcc = "technical@directindustry.com";
    $from = "test_slave_".$SITE_ID."@directindustry.com";
    
    $corps = implode("<br>\n",$retour);

    mail_htmltxt($to,$sujet,$corps,$corps,"From:".$from."\nBcc:".$bcc,"HTML");    
}
?>