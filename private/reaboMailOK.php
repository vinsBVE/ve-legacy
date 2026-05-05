<?php   
/**
 * regarde tous les visiteurs qui ont été exclu de la mailing pour mauvaise adresse
 * et re-teste leur compte pour voir si on ne peut pas les reabonner ?
 */

if(!$SITE_ID){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$limit = $argv[3]; 
	
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}

include_once("/home/dirind/www/".$SITE_NAME."/private/checkMail.php");

$sql = "SELECT Email,ID FROM Visiteur WHERE MailingAllow = 2 ";
if($limit){
	$sql .= " LIMIT ".$limit;
}
$res = mysql_load_balanced_query($sql);

$nbKO = 0;
$nbOK = 0;
$cpt = 1;

$total = mysql_num_rows($res);

while($rows = mysql_fetch_assoc($res)){
	echo "\n".$cpt."/".$total." ######### ".$rows["Email"]." #######\n";
	$cpt++;
	$isOK = false;
	$isOK = mailCheck($rows["Email"]);
	if($isOK){
	   echo $rows["Email"]." OK finalement \n";
	   $sqlUpdate = "UPDATE Visiteur SET MailingAllow = '1' WHERE ID = ".$rows["ID"];
	   echo $sqlUpdate."\n";
	   mysql_load_balanced_query($sqlUpdate);
	   $nbOK++;
	}
	else{
		$nbKO++;
	}
}

echo "OK: ".$nbOK." KO: ".$nbKO." Total: ".$total."\n";
?>
