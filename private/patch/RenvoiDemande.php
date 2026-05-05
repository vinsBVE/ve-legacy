<?php
/**
 * renvoi les demandes entre le $du et le $au
 * en cas de probleme dans le format d'envoi des mails
 * on en retraite pas la demande qui est correcte en base on ne fait que renvoyer le mail
 * pour qu'il puisse etre traité
 */

if($argv[1] && !$SITE_ID){ // on est en tache cron
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];    
    $du = $argv[3];
    $au = $argv[4];
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
    include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
}
if(!$du || !$au){
    die("Il faut preciser la periode");
}
$sql = "SELECT ID FROM Demande WHERE DateDemande BETWEEN '".$du."' AND '".$au."'";
echo "SQL: ".$sql."<br>";
$res = mysql_load_balanced_query($sql);
$nb = mysql_num_rows($res);
while($rows = mysql_fetch_assoc($res)){
    echo "ID: ".$rows["ID"]."<br>";
    $phpExecPath = "/home/dirind/www/".$SITE_NAME."/restricted/";
    $cmd = "php -q -f ".$phpExecPath."ResendMail.php ".$SITE_ID." ".$SITE_NAME." ".$rows["ID"]." ";
	if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($rows["ID"])){
		PHPExec::run($cmd);
	}
	else{
		PHPExec::notifyValidationError();
	}
    $i++;
    echo "$i/$nb<br>"; 
    flush();   
}
?>
