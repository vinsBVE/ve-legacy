<?php
//php -q -f /home/dirind/www/devo/private/patch/newCrawler.php di devo

if(!isset($argv[1])){
	die("Enter SiteID");
}else{
	$SITE_ID = $argv[1];
}
if(!isset($argv[2])){
	die("Enter siteName");
}else{
	$SITE_NAME = $argv[2];
}
 include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
$sql = 'SELECT * FROM Cookie c WHERE c.Signature LIKE \'%wooz%\' ORDER BY c.IDV DESC LIMIT 1';
$res = mysql_load_balanced_query($sql);
if(!$res || mysql_num_rows($res)<1)
	die("No Results Found".mysql_error());
$row = mysql_fetch_assoc($res);
$IDV = $row['IDV'];
$UserAgent = $row['Signature'];
$array = explode("-",$UserAgent);
$IP = str_replace(" ","",$array[2]);
$sql = 'INSERT INTO Visiteur SET
		ID = '.$IDV.',
		Log_save = "'.$UserAgent.'",
		Prenom = "moteur de recherche"';
$res = mysql_load_balanced_query($sql);
if(!$res)
	die("Cannot Insert INTO Visiteur Table".mysql_error());
$sql = 'INSERT INTO VisitorInformation SET
		IDV = '.$IDV.',
		VisInfIp = "'.$IP.'", 
		VisInfUserAgent = "'.$UserAgent.'"';
$res = mysql_load_balanced_query($sql);
if(!$res)
	die("Cannot Insert INTO Visitor Information Table".mysql_error());
echo "Success Entry\n";

