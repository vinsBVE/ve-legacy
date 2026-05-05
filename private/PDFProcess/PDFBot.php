<?php
ini_set("max_execution_time","0");
define( 'PDFBOT_PDF_LIMIT', 5 );

clearstatcache();

if( !isset($SITE_ID) && $argv[1] ) $SITE_ID = $argv[1];
if( !isset($SITE_NAME) && $argv[2] ) $SITE_NAME = $argv[2];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/PDFProcess/PDFProcess_Catalogue.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibCataloguePDF.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibString.class.php");


//lock, log and counterLog management
$myLock = new GestionLog();
$myLog = new GestionLog();
$myProcessCounter = new GestionLog();
$lockFile= $myLock->generateFileFullPath('PDF/PDFBot.lock', 'Lock');
$ttlProcess = 30; // in minutes

/**
 * Check for already running process of PDFBot.php
 */

$startTime= time();
if( file_exists($lockFile) ){

    PHPExec::run('ls -t /home/dirind/www/logs/'.$SITE_ID.'/'.$SITE_NAME.'/'.PDFPROCESS_LOG_FREQUENCY.'/PDFProcess/PDFProcess*', $out);
    $lastLogName = '';
    $mtime = 0;
    $now = 0;
    if(isset($out[0])){
        $lastLogName = $out[0];
        $mtime = filemtime($lastLogName);
        $now = time();
    }

    $myLog->init('PDF/PDFBot_'.date('Ymd').'.out', 'Daily', 'a+');
    $myLog->write("\n\t\t\t\t(".date("H:i:s")." : PDFBot deja lancé)");
    $pid= file_get_contents( $lockFile );
    $r = PHPExec::run("ps hp $pid 2> /dev/null", $pidSearchResultArray);
    $pidSearchResult = false;
    if(is_array($pidSearchResultArray)) {
        $pidSearchResult = trim($pidSearchResultArray[0]);
    }
    if($pidSearchResult==''){
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'Erreur : PDFBot_' . $SITE_ID . '.lock... !!!';
        $html       = null;
        $text       = 'Il y a un fichier de lock qui contient un pid (' .exec('cat ' . $lockFile) . ') qui est mort...' . "\n" . 'Je viens de supprimer le fichier ' . $lockFile . "\n\n";
        $moreheader = 'From:PDFAddBot@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
        unlink($lockFile); // delete lock file
        $myLog->write("Il y a un fichier de lock qui contient un pid ($pid) qui est mort...\nJe viens de supprimer le fichier ".$lockFile."\n\n", true);
    }
    else{
        $nbSeconds = intval($now-$mtime);
        if($pid && $nbSeconds>60*$ttlProcess){
            PHPExec::run("kill -9 $pid");
        }
    }
    die();
}

/**
 * Creates lock file (content = pid)
 */
$myLock->init('PDF/PDFBot.lock', 'Lock', 'w+');
$myLock->write(getmypid());
$myLock->close();

$myLog->init('PDF/PDFBot_'.date('Ymd').'.out', 'Daily', 'a+');
$myLog->write( "\n\n********************************  Start time : ".date( "H:i:s")."  ****************************************\n");

/**
 * Check for PDF  awating process
 */
$query= "
	SELECT ID, IDSociete, Langue, NumberOfProcessLaunch
	FROM PDF
	WHERE PDFStatus='AwaitingProcess'
	ORDER BY rand() 
	LIMIT 0,".PDFBOT_PDF_LIMIT;
$res= mysql_load_balanced_query( $query );
if( !$res ) {
    $myLog->write( "PDFBot QUERY ERROR : $query ... ABORDING.", true );
    unlink($lockFile); // delete lock file
    die();
}
$myLog->write( "> List of PDF : \nIDPDF   / IDSociete / Langue\n", true );
$listPDF= array();
while( $curPDF= mysql_fetch_assoc( $res ) ) {

    $pdf_vo_name = LibCataloguePDF::getVO($curPDF['ID'], $curPDF['IDSociete']);
    if(!file_exists($pdf_vo_name)) {
	echo "Le fichier $pdf_vo_name n'existe pas";
        continue;
    }

    $listPDF[]= array( 	'IDPDF' => $curPDF['ID'],
						'IDSoc' => $curPDF['IDSociete'],
						'Langue' => $curPDF['Langue'],
						'NumberOfProcessLaunch' => $curPDF['NumberOfProcessLaunch']
    );
    $myLog->write( '- '.$curPDF['ID'].' / '.$curPDF['IDSociete'].' / '.$curPDF['Langue']."\n" );
}
if( count( $listPDF ) == 0 ) {
    $myLog->write( "No awaiting process PDF found. QUITING", true );
    unlink($lockFile); // delete lock file
    die();
}


/**
 * Create a PDFProcess object to process all PDF
 */
//log management
$ProcessCounterFile= $myProcessCounter->generateFileFullPath('PDF/PDFBot_ProcessCounter.out', 'Permanent');
$myProcessCounter->init('PDF/PDFBot_ProcessCounter.out', 'Permanent', 'w+');
$counterData['liste'] = $listPDF;
$counterData['launchDate'] = date('Y/m/d H:i:s');
foreach($counterData['liste'] as $idPDF=>$pdfData){
    $filename = LibCataloguePDF::getVO($pdfData['IDPDF'], $pdfData['IDSoc']);
    if(file_exists($filename)) {
        $counterData['liste'][$idPDF]['fileName'] = $filename;
        $counterData['liste'][$idPDF]['fileSize'] = filesize($filename);
    }
}
$myProcessCounter->write(var_export($counterData, true));
$myLog->write("PDFProcess created", true );

/**
 * Double PDFBot processus running bug fix try :
 */
$r = PHPExec::run("ps aux | grep 'PDFBot.php' | grep '" . $SITE_ID . "' | grep -v grep | grep -v sh 2> /dev/null", $doubleProcessSearchResultArray);
if( is_array( $doubleProcessSearchResultArray ) && count( $doubleProcessSearchResultArray ) > 1 ) {
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = _SUPPORT_MAIL_;
    $subject    = 'PDFBot_' . $SITE_ID . ' : double processus';
    $html       = null;
    $text       = 'J\'ai trouvé 2 processus PDFBot lancés en meme temps : ' . "\n" . implode( "\n- ", $doubleProcessSearchResultArray);
    $moreheader = null;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}


//create PDFProcess_Catalogue
$PDFProcess = new PDFProcess_Catalogue();
if( !$PDFProcess->init() ) {
    $myLog->write( "PDFProcess init ERROR : ".$PDFProcess->getError()."... ABORDING\n", true);
    unlink($lockFile); // delete lock file
    die();
}
$myLog->write( "> PDFProcess log file : ".$PDFProcess->getLogFilePath()."\n\n", true );
// *** PROCESSING ***
$PDFProcess->process( $listPDF );

$myLog->write( "\n\n********************************  Ending time : ".date( "H:i:s")."  ****************************************\n\n");
//lock and processingPDFCounter deleting
@unlink( $lockFile );
@unlink( $ProcessCounterFile );
die();
?>
