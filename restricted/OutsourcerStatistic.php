<?php
//================================================================================================================================
//									REDIRECT TO AUTHENTICATION PAGE IF THERE IS NO ACCESS RIGHT
//================================================================================================================================
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LDAPAuthentication.class.php");
$objLDAPAuthentication = new LDAPAuthentication();
$objLDAPAuthentication->setRequestedURLSession();
if(!isset($_SESSION['auth'.$_SESSION['LastLoginPage']])){
	echo $objLDAPAuthentication->redirectToAuthenticationPage();
	die();
}
//================================================================================================================================
//											PASS AUTHENTICATION --> DISPLAY INTERFACE
//================================================================================================================================
BackOffice::includeBFile('BView/Outsourcers/DisplayOutsourcerStatistic.class.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Outsourcer/ItemOutsourcerCollection.class.php");
//--------------------------------------- CREATE INSTANCE OBJECT OF CLASSES NEEDED --------------------------------------
$objAnnoncerOutsourcersCollection = new ItemAnnouncerOutsourcersCollection();
$objOutsourcersCollection = new ItemOutsourcerCollection();
/*
 * Start Date will be date of Monday of current week
 * End Date will be date of today
 */
/*$startDate = $_SESSION['startDate'];
if(!isset($_SESSION['startDate'])){*/
	$startDate = date( "Y-m-d",strtotime("previous monday") );
	if( date("w") ==  '1' ){
		$startDate = date("Y-m-d");
	}
/*}
$endDate = $_SESSION['endDate'];
if(!isset($_SESSION['endDate'])){*/
	$endDate = date("Y-m-d");
/*}*/
$objDisplayOutsourcerStatistic = new DisplayOutsourcerStatistic($objAnnoncerOutsourcersCollection,$objOutsourcersCollection,$startDate,$endDate);
//--------------------------------------------------- DATA COLLECTION ---------------------------------------------------
echo($objDisplayOutsourcerStatistic);
?>