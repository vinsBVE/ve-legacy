<?php
/*
 * Created on 20 sept 10
 *
 * Command : php -q -f /home/dirind/www/www/private/patch/cleanVisitorsPays.php SITE_ID SITE_NAME
 */

if(!$SITE_ID) {
    $SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
    $SITE_NAME = $argv[2];
}

 if( !is_object( $__GLOB__) ) {
    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

ini_set('MAX_EXECUTION_TIME', 0);

echo "Starts: ". Date('M d, Y h:i:s A')."\n";

$query= "SELECT Langue, Localisation, Pays, ID FROM Visiteur WHERE Localisation IS NOT NULL AND Localisation!=0 order by ID desc";
$res= mysql_load_balanced_query( $query );
if( !$res ) return false;

$countries = getCountries();
while( $current = mysql_fetch_assoc( $res ) ) {
	$Langue = $current['Langue'];

	$cInfo = $countries[$current['Localisation']];
	$countryName = isset($cInfo[$Langue])? $cInfo[$Langue] : "";

	if($current['Pays']!=$countryName) {
		$sqlUpdate = "UPDATE `Visiteur` SET `Pays` = '". mysql_real_escape_string($countryName)."' WHERE `ID` = '".$current['ID']."'; ";
		$resUpdate = mysql_load_balanced_query($sqlUpdate);
		if($resUpdate) {
			echo $current['ID']."\tupdated FROM ".$current['Pays']." TO ".$countryName."\n";
		}
	}
}

echo "Ends: ". Date('M d, Y h:i:s A')."\n";

function getCountries() {
	$query= "SELECT * FROM common.Country";
	$res = mysql_load_balanced_query( $query );
	if( !$res ) return false;

	$countries = array();
	while( $country = mysql_fetch_assoc( $res ) ) {
		$ID = $country['ID'];
		$countries[$ID]['Fr'] = $country['C_Fr'];
		$countries[$ID]['En'] = $country['C_En'];
		$countries[$ID]['De'] = $country['C_De'];
		$countries[$ID]['Es'] = $country['C_Es'];
		$countries[$ID]['It'] = $country['C_It'];
	}
	return $countries;
}
?>
