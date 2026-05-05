<?php
/**
 * This is interface which will be used to  confirm if contact information is still valid or not
 * Purpose of this interface is to keep in touch with annoncers
 */
//================================================================================================================================
//									REDIRECT TO AUTHENTICATION PAGE IF THERE IS NO ACCESS RIGHT
//================================================================================================================================
include_once(Application::getPathBeginning()."/restricted/lib/LDAPAuthentication.class.php");
$objLDAPAuthentication = new LDAPAuthentication();
$objLDAPAuthentication->setRequestedURLSession();
if(!$objLDAPAuthentication->hasRightOnInterface()){
	echo $objLDAPAuthentication->redirectToAuthenticationPage();
	die();
}
//================================================================================================================================
//											PASS AUTHENTICATION --> DISPLAY INTERFACE
//================================================================================================================================
BackOffice::includeBFile('BView/Outsourcers/DisplayContactVerification.class.php');
include_once(Application::getPathBeginning()."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");
include_once(Application::getPathBeginning()."/restricted/Items/Outsourcer/ItemOutsourcerCollection.class.php");

$objOutsourcersCollection = new ItemOutsourcerCollection();
$objOutsourcer=$objOutsourcersCollection->loadOneOutsourcer( $_SESSION['LDAPUser'] );
$objAnnoncerOutsourcersCollection = new ItemAnnouncerOutsourcersCollection();
// define language
if(Application::isSetRequestParameter('language')){
	$language = Application::getRequestParameterValue('language');
}
else{
	$language = 'Fr';
	if($_SESSION['LDAPGroup'] == 'supervisors' || $_SESSION['LDAPGroup'] ==' operators'){
		$language = $objOutsourcer->getDefaultLanguage();
	}
}

$objAnnoncerOutsourcersCollection->loadDataOutsourceursRecupContactVerification($language);
$objContactVerification = new DisplayContactVerification($language,$objAnnoncerOutsourcersCollection,$objOutsourcer);
//---------------------------------------------- DISPLAY THE INTERFACE ----------------------------------------------
echo($objContactVerification);
?>