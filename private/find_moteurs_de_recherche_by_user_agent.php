<?php
ini_set("max_execution_time","0");
if(!$SITE_ID && $argv[1]) $SITE_ID = $argv[1];
if(!$SITE_NAME && $argv[2]) $SITE_NAME = $argv[2];

echo "<pre>\n";

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$q = 'SELECT
	VI.VisInfUserAgent
FROM
	VisitorInformation VI
INNER JOIN Visiteur V ON V.ID = VI.IDV
WHERE
	V.Prenom = "Moteur de recherche"
ORDER BY
	VI.VisInfUserAgent';
$r = mysql_load_balanced_query($q);
$bots = array();
$total = mysql_num_rows($r);
$i=0;
while($r && $sign = mysql_fetch_assoc($r)){
	$userAgent = $sign['VisInfUserAgent'];
	if (mb_strlen($userAgent, PROJECT_CHARSET) > 0) {
		if(isset($bots[$userAgent])) $bots[$userAgent]++;
		else $bots[$userAgent] = 1;
	}
	echo (++$i)."/".$total."\n";
	flush();
}

var_export($bots);

echo "count(bots)=".count($bots)."\n";

$avail_bots = array();
reset($bots);
while(list($k,$v)=each($bots)){
	if( stristr($k,"bot") ||
		stristr($k,"spider") ||
		stristr($k,"crawl")||
		stristr($k,"httrack")||
		stristr($k,"ocelli")||
		stristr($k,"scooter")||
		stristr($k,"www.walhello.com")||
		stristr($k,"B+O+T")||
		stristr($k,"ia_archiver")||
		stristr($k,"IlTrovatore-Setaccio")||
		stristr($k,"jobo.html")||
		stristr($k,"libwww-perl")||
		stristr($k,"Microsoft Data Access Internet Publishing Provider Protocol Discovery")||
		stristr($k,"Microsoft URL Control")||
		stristr($k,"Ask Jeeves/Teoma")||
		stristr($k,"AvantGo")||
		stristr($k,"HTTPClient")||
		stristr($k,"ZyBorg")||
		stristr($k,"Slurp")||
		stristr($k,"MSProxy")||
		stristr($k,"Offline Explorer")||
		stristr($k,"Scrubby")||
		stristr($k,"Wget")||
		stristr($k,"Xenu")||
		stristr($k,"Web Downloader")||
		stristr($k,"Robozilla")||
		stristr($k,"NetResearchServer")||
		stristr($k,"NetAnts")||
		stristr($k,"Netcraft Web Server Survey")||
		stristr($k,"LinkWalker")||
		stristr($k,"ASPseek")||
		stristr($k,"Dual Proxy")||
		stristr($k,"WebCopier")||
		stristr($k,"WebStripper")||
		stristr($k,"Zeus")
	) $avail_bots[$k] = 1;
	else $rejeted_bots[$k] = 1;
}

echo "count(avail_bots)=".count($avail_bots)."\n";
var_export($avail_bots);

echo "count(rejeted_bots)=".count($rejeted_bots)."\n";
var_export($rejeted_bots);

flush();

$q = "select IDV, Signature from Cookie ";
$r = mysql_load_balanced_query($q);
$total = mysql_num_rows($r);
$i=0;
$cpt=0;
$visiteurs = array();
while($r && list($idv,$sign) = mysql_fetch_row($r)){
	$matches = array();
	if(preg_match('/^(.+) - ([0-9]{1,3}(?:\.[0-9]{1,3}){1,3})?$/', rawurldecode($sign), $matches)){
		if( isset($matches[1]) && $avail_bots[$matches[1]] ){
			$ipLong = isset($matches[2]) ? sprintf('%u', ip2long($matches[2])) : 0;
			$ua = $matches[1];

			$qq = 'INSERT IGNORE INTO Visiteur (ID, Prenom) VALUES ('.$idv.',"Moteur de recherche")';
			$query = 'INSERT IGNORE INTO VisitorInformation (IDV, VisInfIp, VisInfUserAgent) VALUES ('.$id.', '.$ipLong.', "'.addslashes($ua).'")';
			echo $q."\n".$query;
			$rr = mysql_load_balanced_query($qq);
			mysql_load_balanced_query($query);
			if($rr && mysql_affected_rows()==1){
				$visiteurs[$idv] = $sign;
				$cpt++;
			}
		}
		echo (++$i)."/".$total." - ".$cpt."\n";
		flush();
	}
}

var_export($visiteurs);

echo "</pre>\n";

?>