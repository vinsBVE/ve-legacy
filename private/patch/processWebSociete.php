<?php
/**
 *
 * @version $Id$
 * @copyright 2011
 */
if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
$subSqlStmt = "SELECT ID,Email,Societe FROM Visiteur Where WebSociete='' AND Societe <>'' AND Email <>'';";
$resultSql = mysql_load_balanced_query($subSqlStmt);
$total=mysql_num_rows($resultSql);
$i=1;
while($resultSql && $row = mysql_fetch_assoc($resultSql)){
	$websociete=processWebSociete($row["Email"],$row["Societe"]);
	echo($i."/".$total." - Process ID ".$row["ID"]." ".$row["Email"]." for company ".$row["Societe"]." and find this website : ".$websociete."\n");
	if(!empty($websociete)){
		$mysql="UPDATE Visiteur SET WebSociete='".$websociete."' WHERE ID='".$row["ID"]."';";
		mysql_load_balanced_query($mysql);
	}
	$i++;
}
function processWebSociete($email,$societe){
	$sql='';
	$val = stripslashes($email);
	$webSiteUrl = array();
	$rawCompanyName = trim(stripslashes($societe));
	$companyNameWithAndWithoutAccents = mb_strtolower(
		LibString::removeAccents($rawCompanyName, true, true).' '.
		LibString::removeAccents($rawCompanyName, false, true).' '.
		LibString::removeAccents($rawCompanyName, true, false).' '.
		LibString::removeAccents($rawCompanyName, false, false).' '.
		$rawCompanyName
        , PROJECT_CHARSET
	);
	$companyNameWithAndWithoutAccents = array_unique(explode(' ', $companyNameWithAndWithoutAccents));
	$treatedCompanyName = implode(' ', $companyNameWithAndWithoutAccents);
	$matches = array();
	preg_match('/[^@]+@([^\.]+)((?:\.[a-z]+)+)/', mb_strtolower($val, PROJECT_CHARSET), $matches);
	$domain = $matches[1];
	$ext = $matches[2];
	if(stristr($domain,$treatedCompanyName)){
		$webSiteUrl[] = $domain;
	}
	else{
		$explodedDomain = explode('-', $domain);
		foreach($explodedDomain as $subDomain) {
			if (mb_strlen($subDomain, PROJECT_CHARSET) && mb_strlen($treatedCompanyName, PROJECT_CHARSET)) {
				if ((mb_strpos($subDomain, $treatedCompanyName, 0, PROJECT_CHARSET) !== false) || (mb_strpos($treatedCompanyName, $subDomain, 0, PROJECT_CHARSET) !== false)) {
					$webSiteUrl[] = $subDomain;
				}
			}
		}
	}
	if(count($webSiteUrl)) {
		$sql .= "http://www.".implode('-', $webSiteUrl).$ext;
	}
	else{
		$sql .="";
	}
	return $sql;
}
?>