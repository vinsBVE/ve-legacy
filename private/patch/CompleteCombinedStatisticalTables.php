<?php
/*
 * This script is used to fill in table StatVisitCompany and table StatCompanyByCountry for all online companies from the beginning
 * 
 * php -q -f /home/dirind/www/devs/private/CompleteCombinedStatisticalTables.php di devs
 */
// default values :
$dateBegin = '2009-01-01';
$dateEnding=date('Y-m-d');
$CompanyIDs=false;
// retrieve params
$possibleArgs = array(
		'SITE_ID',
		'SITE_NAME',
		'dateBegin',
		'dateEnding',
		'CompanyIDs');
$nbArgs = count($argv);
$i = 0;
while ($i < $nbArgs - 1) {
    if (in_array($argv[$i], $possibleArgs)) {
        $varName = $argv[$i];
        $varValue = $argv[$i+1];
        $$varName = $varValue;
        $i++;
    }
    $i++;
}
if( !isset($SITE_ID) && !isset($SITE_NAME)){
	die("SITE_ID and SITE_NAME are required ");
}
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/time_func.php");
$dateProcessed=$dateBegin;
while($dateProcessed<=$dateEnding){
	$timeStart = microtime_float();
	$commandLine = "php -q -f /home/dirind/www/".$SITE_NAME."/private/FillCombinedStatisticalTable.cron.php SITE_ID '".$SITE_ID."' SITE_NAME '".$SITE_NAME."' date '".$dateProcessed."' CompanyIDs ".$CompanyIDs;
	$output = array();
	$err = array();
	echo "---------------------------------------------Date ".$dateProcessed." -----------------------------------------------------\n";
	echo "------------------------------------------------------------------------------------------------------------------\n";
	echo "\n";
	exec($commandLine,$output,$err);
	foreach($output as $text){
		echo $text."\n";
	}
	echo "Time needed to execute : ".round(microtime_float()- $timeStart,4)."s\n\n";
	$dateProcessed=date('Y-m-d',strtotime('+1 day', strtotime($dateProcessed)));
}
?>