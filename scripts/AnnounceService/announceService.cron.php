<?php
/**
 * this file created to run as a cron-script
 * to launch actions for sending e-mails to
 * owners and close announcements
 **/
//false -> perform closing old announcements and send reactivation emails
//true  -> Perform update status of those announcement older than one year to 7(Expired)
$mode = false;
if (!isset($SITE_ID) || !$SITE_ID) {
	$SITE_ID    = $argv[1];
	$SITE_NAME  = $argv[2];
	if(isset($argv[3]) && $argv[3]=='exp'){
		$mode = true;
	}
	include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
}
require_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/Application.class.php");
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementAds.class.php');
include_once(Application::getPathBeginning().'/scripts/AnnounceService/AnnounceService.class.php');
// create an instance of AnnounceService to run cron-tasks
// to:
// - close old announcements
// - send reactivation e-mails
//
$argsList = array();
$argsList['className'] = 'AnnounceService';
$argsList['classId'] = 'AnnounceService';
$argsList['language'] = Application::getLanguage();
$announceService = Application::createObject('AnnounceService',$argsList);
if($mode){
	// update status of those announcement older than one year to 3(Closed)
	$expiredAnnouncesList = $announceService->SelectAnnounceExpiredList();
	$announceService->CloseAnnounceList($expiredAnnouncesList);
}
else{
	// close announcements
	$closeAnnouncesList = $announceService->SelectAnnounceCloseList();
	$announceService->CloseAnnounceList($closeAnnouncesList);
	// send reactivation e-mails
	$reactivatedList = array();
	$reactivateAnnouncesList = $announceService->SelectAnnounceReactivationMailList();
	foreach ($reactivateAnnouncesList as $elementId) {
		$argsList = array();
		$argsList['elementId'] = $elementId;
		$argsList['language'] = Application::getLanguage();
		$announceObj = Application::createObject('ElementAds',$argsList);
		if ($announceService->SendReactivationEmail($announceObj)) {
			$reactivatedList[$elementId] = $elementId;
		}
	}
	$announceService->UpdateEmailNotification($reactivatedList);
}
unset($announceService);
?>