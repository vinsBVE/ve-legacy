<?php 
/* MDZ-2009-07-14
 * Script migrating information from Pub to AdvertisingLocation SQL TABLE
 * RELATED FILES -> reg search: CibleAff|CibleClic_
 * USAGE: php -q -f /home/dirind/www/devp/private/AdvertisingLocation.migration.php di devp
*/

if( !$SITE_ID && $argv[1] && $argv[2] ){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');	
	$hop = "\n";
}
else{
	$hop = '<br>';
}
include_once("/home/dirind/www/".$SITE_NAME."/private/AdvertisingLocation.fun.php");
$rows = mysql_load_balanced_query("
	SELECT ID, CibleAff, CibleClic_En, CibleClic_Fr, CibleClic_Es, CibleClic_It, CibleClic_De
	FROM Pub
") or die(mysql_error());
$inserted = 0;	// inserted
$scanned = 0;	// scanned DEBUG
$total = mysql_num_rows($rows)*5;
$languages = array("En","Fr","Es","It","De"); 
mysql_load_balanced_query('DELETE FROM AdvertisingLocation;');
echo 'Scanning '.$total.' items ('.($total/5).' rows from table Pub)...'.$hop;
while( $row = mysql_fetch_assoc($rows) ){
	foreach( $languages as $language ){ 
		if( updatePubAdvertisingLocation($row['ID'],$language,$row['CibleAff'],$row['CibleClic_'.$language]) ){
			$inserted++;
		}
		else{
			echo 'Ignored '.$row['ID'].'/'.$language.$hop;
		}
		$scanned++;
	}
}
echo 'Inserted: '.round($inserted/$total*100,2).'%, Scanned '.round($scanned/$total*100,2).'%'.$hop;
mysql_load_balanced_query(" 
	ALTER TABLE `Pub` 
	CHANGE `CibleAff` `DEPRECATED_CibleAff` VARCHAR( 100 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL ,
	CHANGE `CibleClic_En` `DEPRECATED_CibleClic_En` VARCHAR( 255 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL ,
	CHANGE `CibleClic_Fr` `DEPRECATED_CibleClic_Fr` VARCHAR( 255 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL ,
	CHANGE `CibleClic_Es` `DEPRECATED_CibleClic_Es` VARCHAR( 255 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL ,
	CHANGE `CibleClic_It` `DEPRECATED_CibleClic_It` VARCHAR( 255 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL ,
	CHANGE `CibleClic_De` `DEPRECATED_CibleClic_De` VARCHAR( 255 ) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL;
");
?>