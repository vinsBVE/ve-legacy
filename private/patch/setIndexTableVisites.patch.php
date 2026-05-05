<?php

/**
 * #3286
 * Patch script for tables Visites
 * Loops through all the tables and set the index `stat_web`
 * @KCG
 */

if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}
else if(!$SITE_ID && !$SITE_NAME){
	die("Missing parameters");
}

include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');

function setIndexTableVisites($siteId){
	$err_msg = '';
	$index = '`stat_web`';
	$columns = array('`DateVisite`', '`TypeVisite`', '`Societe`');
	
	for($db=0; $db<10; $db+=1){
		for($tb=$db; $tb<10000; $tb+=10){
			$table = 'Visites_'.$siteId.'_'.$db.'.Visites_'.sprintf('%04d', $tb);
			$query = 'CREATE INDEX '.$index.' ON '.$table.'('.implode(', ', $columns).');';
			if(!mysql_load_balanced_query($query)){
				$err_msg.= mysql_error()."\n<br />";
			}
		}
	}
	return $err_msg;
}

echo "Tables Visites Index Setting processing...\n";
$msg = setIndexTableVisites($SITE_ID);
if($msg && $msg != '') {
	echo "Some mysql errors occurred while setting indexes\n";
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
	if(mail_htmltxt("technical@directindustry.com", "Mysql Errors for Indexing Table Visites", "Mysql errors:\n<br />".$msg, "From:setIndexTableVisites-Error@".make_fin_url()."\r\n")) {
		echo "An email was sent!\n";
	}	
}
echo "Process ends\n";
?>