<?php
/**
 * script generating cache file country_name.inc.php
 * This cache file contains an array with id and name of country
 *
 * to run: sudo -u www-data php -q -f /home/dirind/www/www/private/makeCountry.php ne www
 * (replace ne and www with SITE_ID and SITE_NAME)
 */

//to allows to run this script with command line
if (!isset($SITE_ID)) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include("/home/dirind/www/" . $SITE_NAME . "/scripts/CronEnvironnement.php");
}

$langues = array("Fr","En","Es","De","It");

$fp = fopen("/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/country_name.inc.php", "w+");
fputs($fp,"<?\n");

/** Spécial USA ... */
$TabUSA = array(8328,8329,8330,8331,8332);
$USAName = array("Fr" => "Etats-Unis", "En" => "United States", "De" => "Vereinigten Staaten", "Es" => "Estados Unidos", "It" => "Stati Uniti");
	for($j=0;$j<5;$j++){

		$langue = $langues[$j];

		$q = "select ID,C_$langue,RefLevelSup from common.Country";
		$r = mysql_load_balanced_query($q,"www");

		while($r && $d = mysql_fetch_array($r) ){
			fputs($fp,'$country_name_'.$langue.'["'.$d["ID"].'"] = \''.addslashes($d["C_$langue"]) . "'; \n");
			if(in_array($d["RefLevelSup"],$TabUSA))
				fputs($fp,'$country_name2_'.$langue.'["'.$d["ID"].'"] = \''.addslashes($USAName["$langue"]) . "'; \n");
		}
	}

	/*  adding country codes information to cache for GeoIP purposes
	 *
	 */

	$country_code = array();
	$q2 = "Select `CodePays`,`US-state`,`ID` from common.Country where CodePays IS NOT NULL ORDER by ID ASC";
	$r2 = mysql_load_balanced_query($q2,"www");
	while($r2 && $d2 = mysql_fetch_array($r2) ){
		$codepays = $d2["CodePays"];
		switch($d2["CodePays"]){
			case "US":
				$usstate = $d2["US-state"];
				if($usstate != '') $country_code["US"][$usstate] = $d2["ID"]; // the second dimension of the array is similar to Maxmind. [country][region]
				//fputs($fp,'$country_code["'.$d2["US-state"].'"] = \''.$d2["ID"]."'; \n"); // Note: At the moment there is in code for US All.
				break;
			case "":
				break;
			default :
				if(!isset($country_code[$codepays])){ //by default we use first country code as country ID others are ignored.
					$country_code[$codepays] = $d2["ID"];
				}
		}
	}
fputs($fp,'$country_code = '.var_export($country_code,true));
fputs($fp,"?>\n");
fclose($fp);
?>
