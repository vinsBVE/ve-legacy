<?php
/**
 * ftp transfert for apache log files
 * files path : /var/log/apache2/access.log.xxxxxxx and bot_xx.log
 *
 * Il filtre les lignes concernants DirectIndustry.com dans access.log.xxxxxxx,
 * les lignes concernant google dans bot_xx.log, les stocks dans de nouveau
 * fichiers, les upload sur le serveur de A-position et les effaces.
 * Il prefix les fichiers sources du hostname du serveur les compresses
 * et ne conserve que les 7 derniere archives.
 * 
 * UPDATE: On ne filtre plus rien, les logs sont envoyés tel quels.
 * 
 * Le fichier access_log avec le timestamp le plus récent, et celui qui n'est
 * pas tagger avec un timestamp ne sont pas traités.
 *
 * pour test php -q -f ./ftp_log_aposition.php di devf 1
 * 
 * appele en ligne de commande : php -q -f /home/dirind/www/www/private/ftp_log_aposition.php di www > /path/to/log_file.log 2> /path/to/err_file.err
 */

// Je veux voir TOUTES les erreurs
error_reporting(E_ALL);

// On ne tourne que en ligne de commande
if (!is_resource(STDOUT)) {
    die('Script has to be run using command line only' . "\n");
}

// On doit avoir 2 arguments: site_id et site_name
if (!isset($argv[1]) OR !isset($argv[2])) {
    die('Parameters are missing => ' . __FILE__ . ' <SITE_ID> <SITE_NAME>' . "\n");
}

// Script run properly
echo "Begining of ftp_log_aposition.php\n";

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
// 3rd parameter to avoid ftp transfert
$testRun = false;
if (isset($argv[3])) {
    $testRun = $argv[3];
}

// include files 
require_once('/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php');
require_once('/home/dirind/www/' . $SITE_NAME . '/private/FtpApacheLog.class.php');

// config file for log files analyze
$logAnalyzerConfigFile = '/home/dirind/www/' . $SITE_NAME . '/private/FtpApacheLog_ConfigAnalyzer.xml';

// If in test environement use test folder and no ftp transfert and no file delete
$src_dir = null;
if ($testRun) {
    echo "\t => Script test: no ftp transfert .\n";
	$src_dir = '/home/dirind/www/devf/aLogs/';
}

// Create an instance of FtpLogApache
$objFtp = new FtpApacheLog($SITE_ID, $src_dir);

// select only files needed
$access_tab = $objFtp->getAccessLog(); //visitors logs
$google_tab = $objFtp->getBotLog(); //bots logs
var_dump($access_tab);
var_dump($google_tab);

// Copy files to upload
$filtered_access = $objFtp->copy($access_tab);
$filtered_google = $objFtp->copy($google_tab);
var_dump($filtered_access);
var_dump($filtered_google);

// rename files
$objFtp->renameAll($filtered_access,"access");
$objFtp->renameAll($filtered_google,"bot");
var_dump($filtered_access);
var_dump($filtered_google);

// files analyze with alarm launcher
$objFtp->setLogAnalyzerConfigFile($logAnalyzerConfigFile);
$objFtp->analyze($filtered_access);
$objFtp->analyze($filtered_google);

//compress files
$objFtp->gzip($filtered_access);
$objFtp->gzip($filtered_google);

// files upload
if (!$testRun) {

    // Ticket #3373
    // transfert also on stats.popfactory.fr server
    echo "\nConnection on stats.popfactory.fr for logs transfert\n";
    $objFtp->setFtpServer('stats.popfactory.fr');
    switch($SITE_ID) {
    	case 'ae': $ftp_user_name = 'archiexpo'; break;
    	case 'di': $ftp_user_name = 'directindustry'; break;
    	case 'ne': $ftp_user_name = 'nauticexpo'; break;
    	case 'me': $ftp_user_name = 'medicalexpo'; break;
    	case 'ag': $ftp_user_name = 'agriexpo'; break;
    	case 'ar': $ftp_user_name = 'aeroexpo'; break;
    }
    
    $objFtp->setFtpUserName($ftp_user_name);
    $objFtp->setFtpUserPass('Nediae!AcceSS');
    $objFtp->setDestAccessLog('logsApache/'); 

    // files upload
    if($objFtp->connect()) {
	    $objFtp->upload($filtered_access);
	    $objFtp->upload($filtered_google);
	    if($objFtp->close_connection()) {
	        echo "\nconnection closed\n";
	    }
	    else {
	        echo "\npb pour fermer la connexion\n";
	    }
    }
}

//delete compressed files
$objFtp->rm($filtered_access);
$objFtp->rm($filtered_google);

// compression des fichiers log source et nettoyage sauf en test
if (!$testRun) {
    $objFtp->gzip($access_tab);
    $objFtp->gzip($google_tab);

    // delete files older than 7 days in the folder
    $nbMin=60*24*7;
    $cmdSupp='find /var/log/apache2 -type f -mmin +'.$nbMin.' -exec rm -f {} \;';
    exec($cmdSupp);
}

//on supprime les enregsitrement trop vieux dans AlarmApacheResponseTooSmall, AlarmApacheStatus301OnNews,AlarmApacheStatus301OnPdf
//on ne garde que 2 mois d'historique pour eviter d'avoir des tables trop grosses
//comme les dates sont enregistrées sous forme de varchar on fait un traitement "manuel"
$tabTableToClean = array(
    "AlarmApacheResponseTooSmall",
    "AlarmApacheStatus301OnNews",
    "AlarmApacheStatus301OnPdf"
);

foreach($tabTableToClean as $nomTable){
    $sqlNettoieAlarm = "SELECT ID,DATE FROM ".$nomTable.";";
    $resNettoieAlarm = mysql_load_balanced_query($sqlNettoieAlarm);
    while($rowsNettoieAlarm = mysql_fetch_assoc($resNettoieAlarm)){
		$date=date("Y-m-d",strtotime($rowsNettoieAlarm["DATE"]));
		$dateJour = date("Y-m-d",strtotime("-2 month"));
		if($date< $dateJour){
			$sqlDelete = "DELETE FROM ".$nomTable." WHERE ID = ".$rowsNettoieAlarm["ID"];
			$resDelete = mysql_load_balanced_query($sqlDelete);
		}
	}
}
echo "End of ftp_log_aposition.php\n";
?>
