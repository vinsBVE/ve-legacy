<?php
if(!$SITE_ID && $argv[1]) $SITE_ID = $argv[1];
if(!$SITE_NAME && $argv[2]) $SITE_NAME = $argv[2];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include("/home/dirind/www/".$SITE_NAME."/private/calcUpCountry.fun.php");

$q = "select ID from common.Country";
$r = mysql_load_balanced_query($q);

while($r && $d = mysql_fetch_assoc($r) ){
	$up = UpCountryPrivate($d["ID"]);
	$s = '<? $tab=array('.join($up,",") .'); ?'.">\n";
	$f = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/upcountry/".$d["ID"].".inc.php";
	$fp = fopen($f,"w+");
	fputs($fp,$s);
	fclose($fp);
	@chmod($f,0666);
	@chown($f,"dirind.users");
}
?>