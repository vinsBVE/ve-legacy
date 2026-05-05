<?php
/**
* Script qui vérifie que toutes les entrées de la table ImageInfos corresponde bien à des images existantes sur le filer
* utilisation:
php -q -f /home/dirind/www/www/private/patch/verifieImageInfos.php <SITE_ID> <SITE_NAME> [type]
php -q -f /home/dirind/www/www/private/patch/verifieImageInfos.php di www
php -q -f /home/dirind/www/www/private/patch/verifieImageInfos.php di www photo (pour vérifier uniquement l'intégrité des photos)
*/
if(!isset($argv[1]) || !isset($argv[2])) die('Script appellé en ligne de commande uniquement');
$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
$type = isset($argv[3]) ? $argv[3] : false;

ini_set("max_execution_time",0);

include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
echoes('>>>');
echoes('>>> '.date('Y-m-d H:i:s').' debut du script '.$argv[0]);
echoes('>>>');
$query_select="SELECT * FROM `ImageInfos` ".($type ? "WHERE type LIKE '".$type."%' " : '')."ORDER BY type asc";
echoes("$query_select");
$res=mysql_load_balanced_query($query_select);
$tabUrlSansFichier = array();

while($row=mysql_fetch_assoc($res)){

	//détermination de l'url de l'image
	$repSupp = ($row['type']=='vignette' || $row['type']=='pub') ? $row['langue'].'/' : ''; 
	$url = '/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/'.$row['type'].'/'.$repSupp.$row['filename'];
	//vérification de son existance
	if(!is_file($url)){
		$query_delete="
			DELETE FROM `ImageInfos` 
			WHERE type='".$row['type']."' 
			  AND langue='".$row['langue']."' 
			  AND filename='".$row['filename']."'
			  AND RefElement='".$row['RefElement']."'";
		echoes($query_delete);
		mysql_load_balanced_query($query_delete);
	}
}

echoes('<<<');
echoes('<<< '.date('Y-m-d H:i:s').' Script terminé');
echoes('<<<');
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


function echoes($txt){
	echo "\n".str_replace(array("\r", "\n", "\t"), '', trim($txt)); flush();
}
?>			
