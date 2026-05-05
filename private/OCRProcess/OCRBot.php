<?php

ini_set("max_execution_time","0");

if( !isset($SITE_ID) && $argv[1] ) $SITE_ID = $argv[1];
if( !isset($SITE_NAME) && $argv[2] ) $SITE_NAME = $argv[2];
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/OCRProcess/OCRProcess.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");

//lock, log and counterLog management
$myLock = new GestionLog();
$myLog = new GestionLog();
$myProcessCounter = new GestionLog();
$lockFile= $myLock->generateFileFullPath('PDF/OCRBot.lock', 'Lock');



/**
 * Check for already running process of PDFBot.php
 */
 $startTime= time();
if( file_exists($lockFile) ){
    $myLog->init('PDF/OCRBot_'.date('Ymd').'.out', 'Daily', 'a+');
    $myLog->write("\n\t\t\t\t(".date("H:i:s")." : OCRBot deja lancé)");
    $pid= file_get_contents( $lockFile );
    $r = PHPExec::run("ps hp $pid 2> /dev/null", $pidSearchResultArray);
    if( is_array($pidSearchResultArray) ) {
        $pidSearchResult= trim($pidSearchResultArray[0]);
    }
    if( $pidSearchResult == '' ){
        
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'Erreur : OCRBot_' . $SITE_ID . '.lock... !!!';
        $html       = null;
        $text       = 'Il y a un fichier de lock qui contient un pid (' .exec('cat ' . $lockFile) . ') qui est mort...' . "\n" . 'Je viens de supprimer le fichier ' . $lockFile . "\n\n";
        $moreheader = 'From:PDFAddBot@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
        unlink($lockFile); // delete lock file
        $myLog->write("Il y a un fichier de lock qui contient un pid ($pid) qui est mort...\nJe viens de supprimer le fichier ".$lockFile."\n\n", true);
    }
    die();
}


/**
 * Creates lock file (content = pid)
 */
 
$myLock->init('PDF/OCRBot.lock', 'Lock', 'w+');
$myLock->write(getmypid());
$myLock->close();

$myLog->init('PDF/OCRBot_'.date('Ymd').'.out', 'Daily', 'a+');
$myLog->write( "\n\n********************************  Start time : ".date( "H:i:s")."  ****************************************\n");


/**
 * Create an OCRProcess object to process all PDF
 */

$OCRProcess = new OCRProcess();
if( !$OCRProcess->init() ) {
	//log management
	$myLog->write( "OCRProcess INIT ERROR !" );
    unlink( $lockFile );
    die();
}
$myLog->write( "> OCRProcess log file : ".$OCRProcess->getLogFilePath()."\n\n" );

// Download and process successfully processed pages
$myLog->write( "*** OCRBot : downloadOCRProcessed() ***", true);
$ret= $OCRProcess->downloadOCRProcessed();
if( $ret == -1 ) {
	$myLog->write( "> ERROR in downloadOCRProcessed (".$OCRProcess->getError().")\n", true );
}
else {
	$myLog->write( "> $ret file(s) found in the success directory.\n", true );
}
$listIdPdf = $OCRProcess->extractListIdPdf($OCRProcess->getListFilesInTMP());
$ProcessCounterFile= $myProcessCounter->generateFileFullPath('PDF/OCRBot_ProcessCounter.out', 'Permanent');
$myProcessCounter->init('PDF/OCRBot_ProcessCounter.out', 'Permanent', 'w+');
$myProcessCounter->write(var_export($listIdPdf, true));

// Check for pages in error
$myLog->write( "*** OCRBot : checkErrorFiles() ***", true);
$ret= $OCRProcess->checkErrorFiles();
$myLog->write( ">".$ret." found in the error directory\n", true );

// Send jpg files for pages in error after OCR on their pdf
$myLog->write( "*** OCRBot : checkNeededImages() ***", true);
$ret= $OCRProcess->checkNeededImages();
$myLog->write( "> ".$ret." file(s) found waiting for JPG directory\n", true );

// Sends waiting OCR pages
$myLog->write( "*** OCRBot : sendWaitingPDFToOCR() ***", true);
$ret= $OCRProcess->sendWaitingPDFToOCR();
if( $ret == -1 ) $myLog->write("> Error in sendWaitingPDFToOCR\n", true);
if( $ret == 0 ) $myLog->write("> No PDF waiting for OCR processing\n", true);
else $myLog->write( "> Sent ".$ret." file(s) to OCR\n", true );

// Check PDF that need are inactives
$myLog->write( "*** OCRBot : deblocOCRFile() ***", true);
$ret= $OCRProcess->deblocOCRFile();
if( $ret == 0 ) {
	$myLog->write("> No blocked file found\n", true);
}
else
    $myLog->write( "> Found $ret OCR blocked files\n", true);

//suppression des locks
unlink( $lockFile );
//désactivation temporaire: unlink( $ProcessCounterFile );
$myLog->write( "********************************  OCRBot STOP  ****************************************\n", true);

?>
