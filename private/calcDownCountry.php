<?php
if(!$SITE_ID && $argv[1]) $SITE_ID = $argv[1];
if(!$SITE_NAME && $argv[2]) $SITE_NAME = $argv[2];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/calcDownCountry.fun.php");

$q = "select ID,Level from common.Country where Level > 0 ";
$r = mysql_load_balanced_query($q);

while($r && $d = mysql_fetch_assoc($r) ){
	$down = DownCountryPrivate($d["ID"],$d["Level"]);
	$s = '<? $tab=array('.join($down,",") .'); ?'.">\n";
	$f = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/downcountry/".$d["ID"].".inc.php";
	$fp = fopen($f,"w+");
	fputs($fp,$s);
	fclose($fp);
	@chmod($f,0666);
	@chown($f,"dirind.users");
}
?>