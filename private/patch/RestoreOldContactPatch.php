<?php
/**
 *
 *Issue #2908 Outsourcing contact interface - small changes on status
 *For New Contact, restore old contact and shift to NewContactDetail
 *
 */

ini_set('MAX_EXECUTION_TIME', 0);

if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];	
}

else if(!$SITE_ID && !$SITE_NAME){
	die("Missing parameters");
}

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Announcer/ItemAnnouncer.class.php");

if($SITE_ID=="di") $SITE_LABEL="DirectIndustry";
if($SITE_ID=="ne") $SITE_LABEL="NauticExpo";
if($SITE_ID=="ae") $SITE_LABEL="ArchiExpo";
if($SITE_ID=="me") $SITE_LABEL="MedicalExpo";


		$sql = "SELECT
						A.RefFiche
				FROM
				 		" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs as A
				 WHERE
				 		A.StatutsDappel='NewContact'
				";
		
		
		$res = mysql_load_balanced_query($sql);
		if($res===false) {
			throw new Exception("MYSQL Error: ".mysql_error()." - Query: ".$sql);
		}
		
		while( $row = mysql_fetch_assoc($res) ){
			$objAnnonceurs=ItemAnnouncer::retrieveAnnouncer($row['RefFiche']);
			$restorableDatas=$objAnnonceurs->getOldContactDetail();
		    $restorableDatas=unserialize(urldecode($restorableDatas));
		    $newContacts = array();
		    $newContacts['MrMme4'] = $objAnnonceurs->getMainContactGender();
		    $newContacts['Prenom4'] = $objAnnonceurs->getMainContactFirstName();
		    $newContacts['Nom4'] = $objAnnonceurs->getMainContactLastName();
		    $newContacts['Fontion4'] = $objAnnonceurs->getMainContactPosition();
		    $newContacts['Telephone4'] = $objAnnonceurs->getMainContactPhone();
		    $newContacts['Email'] = $objAnnonceurs->getMainContactEmail();
			$restorableDatas['NewContactDetail'] = serialize($newContacts) ;
			$objAnnonceurs->setMultiFields($restorableDatas);
			$objAnnonceurs->save();
		}
		


?>
