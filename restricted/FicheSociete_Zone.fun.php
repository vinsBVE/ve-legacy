<?php

include_once("/home/dirind/www/".$SITE_NAME."/restricted/TraitementZoneGeo.class.php");

/** MDZ-2009-08-17
 * parseZones() reads $text and returns an array of IN and OUT countries
 * @param $text, in and out countries, example: IN:ID1§§IN:ID2§§OUT:ID3§§IN:ID4
 * @return array of IN and OUT countries
 */
function parseZones($text){
	$zones = array("IN" => array(), "OUT" => array());
	$text_zones = preg_split("/§§/",$text);
	foreach( $text_zones as $zone ){
		list($status,$id) = preg_split("/:/",$zone);
		if( is_numeric($id) && !in_array($id,$zones[$status]) ){
			$zones[$status][] = $id;
		}
	}
	return $zones;
}

/** MDZ-2009-08-17
 * listInCountries() returns an array with all the countries accessible according to $zones
 * @param $zones, array of IN and OUT countries
 * @return array of zone IDs
 */
function listCountriesIN($zones){
	global $SITE_ID,$SITE_NAME;
	$tab_in = array();
	foreach( $zones["IN"] as $zone ){
		$tab_in_tmp = DownCountry($zone);
		//array_shift($tab_in_tmp); // exlude container, we only want countries
		$tab_in = array_merge($tab_in,$tab_in_tmp);
	}
	$tab_out = array();
	foreach( $zones["OUT"] as $zone ){
		if( $tab = DownCountry($zone) ){
			$tab_out = array_merge($tab_out,$tab);
		}
		if( $tab = UpCountry($zone) ){
			$tab_out = array_merge($tab_out,$tab);
		}
	}

	return (array_unique(array_diff($tab_in,$tab_out)));
}
/*
*
* @theme : recupere le level d'un pays
*
* @param : $id_pays = id du pays dont on veut le level
*
* @return $level = level du pays
*
*/
function getLevel($id_pays){
	$sql = "SELECT Level FROM common.Country WHERE ID = '".$id_pays."'";
	$res = mysql_load_balanced_cache_query($sql);
	list($level) = mysql_fetch_array($res);

	return $level;
}

?>
