<?php
/**
 * Created on : November 10, 2010
 * ~ BW ~
 * 
 * php -q -f  /home/dirind/www/devs/private/patch/ResetVisitorInformationDetectBy.php di devs
 * ALTER TABLE `VisitorInformation` ADD COLUMN `DetectBy` ENUM('-','UA','IP','UA_IP') NOT NULL DEFAULT '-' AFTER `VisInfUserAgent`
 */

if( !isset($argv[1]) && !isset($argv[2]) ){
	die("Missing Parameters!!");
}
else{
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	
	function UpdateDetectBy($whereClause, $detectValue){
		$visitorIDs = array();
		$sql = "
				SELECT
					ID
				FROM
					Visiteur
				WHERE
					LOWER(Prenom) = 'moteur de recherche'
					".$whereClause."
				ORDER BY
					NULL;";
		echo $sql."\n";
		$res = mysql_load_balanced_query($sql);
		if($res){
			echo "\t\t\t\tTotal selected: ".mysql_num_rows($res)." visitors";
			while($row = mysql_fetch_assoc($res)){
				$visitorIDs[] = $row['ID'];
			}
			
			if(!empty($visitorIDs)){
				echo "\n\n\t\t\t\tUpdating...\n";
				$sql = "
					UPDATE
						VisitorInformation
					SET
						DetectBy = '".$detectValue."'
					WHERE
						IDV IN (".implode(', ', $visitorIDs).");";
				$res = mysql_load_balanced_query($sql);
				echo "\t\t\t\tTotal updated: ".mysql_affected_rows()." visitors\n";
				unset($visitorIDs);
			}
		}
	}
	
	echo "\nUpdate visitors detected by : UserAgent\n";
	UpdateDetectBy("AND Nom = 'userAgentOnly'", "UA");
	echo "\nUpdate visitors detected by : UserAgent + IP\n";
	UpdateDetectBy("AND (Nom != 'userAgentOnly' OR ISNULL(Nom))", "UA_IP");
}
?>