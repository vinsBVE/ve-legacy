<?php
BackOffice::includeBFile('BView/Outsourcers/DisplayOutsourcerStatistic.class.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Outsourcer/ItemOutsourcerCollection.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LDAPAuthentication.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibString.class.php");
//==========================================================================================================================================
//																AJAX PERFORMANCE
//==========================================================================================================================================
switch($action){
	case 'reset'	:
		$objAnnoncerOutsourcersCollection = new ItemAnnouncerOutsourcersCollection();
		// change date format from "dd-mm-yyyy" to "yyyy-mm-dd" and create session for date
		$startDate = date('Y-m-d',strtotime($startDate));
		$endDate = date('Y-m-d',strtotime($endDate));
		$_SESSION['startDate'] = $startDate;
		$_SESSION['endDate'] = $endDate;
		// retrieve new statistic
		$dataStatistic = $objAnnoncerOutsourcersCollection->loadDataOutsourcerStatistic($startDate,$endDate,$outsourcer);
		echo implode(",",$dataStatistic);
		break;
	case 'save'		:
		foreach($outsourcerHistory as $i => $detail ){
			$outsourcerHistory[$i]["FirstName"]=LibString::removeAccents(urldecode($outsourcerHistory[$i]["FirstName"]));
			$outsourcerHistory[$i]["Name"]=LibString::removeAccents(urldecode($outsourcerHistory[$i]["Name"]));
			$outsourcerHistory[$i]["ID"]=trim($outsourcerHistory[$i]["FirstName"]).'.'.trim($outsourcerHistory[$i]["Name"]);
		}
		$objAnnoncerOutsourcersCollection = new ItemAnnouncerOutsourcersCollection();
		$objOutsourcersCollection = new ItemOutsourcerCollection();
		$objDisplayOutsourcerStatistic = new DisplayOutsourcerStatistic($objAnnoncerOutsourcersCollection,$objOutsourcersCollection,$_SESSION['startDate'],$_SESSION['endDate'],false);
		// create new LDAP user account for each new outsourcer ID
		$objOutsourcersCollection->insertNewOutsourcerHistoryDetails($outsourcerHistory);
		foreach($outsourcerHistory as $i => $detail ){
			try{
				$ldapTool=new LDAPAuthentication();
				$creation=$ldapTool->addUserIntoLDAPDirectory($detail,"Outsourceurs");
			}
			catch(Exception $e){
				echo($e->getMessage());
			}
		}
		// get all the data of outsourcers
		echo ($objDisplayOutsourcerStatistic->displayBlockHistoryOnly());
		break;
	case 'update'	:
		$objOutsourcersCollection = new ItemOutsourcerCollection();
		$objOutsourcersCollection->updateExistingOutsourcerHistoryDetails($outsourcerHistory);
		foreach($outsourcerHistory as $i => $detail ){
			try{
				$ldapTool=new LDAPAuthentication();
				$creation=$ldapTool->updateOutsourcerInLDAP($detail);
			}
			catch(Exception $e){
				echo($e->getMessage());
			}
		}
		echo(count($outsourcerHistory));
		break;
	default			:
		break;
}
?>