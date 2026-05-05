<?php
/*
 * Created on 20 mai 09
 *
 * Supprime les PDF en PDFOk=0
 * Utilise la librairie PDFList.fun.php
 * Commande : php -q -f /home/dirind/www/www/private/cleanPDFstatus0.php SITE_ID SITE_NAME
 */
 
if(!$SITE_ID) {
    $SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
    $SITE_NAME = $argv[2];
}
 
 if( !is_object( $__GLOB__) ) {
    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
 
 ini_set('MAX_EXECUTION_TIME', 0);
 
 
 include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/scripts/traitement_global/logActionAnnonceurs.inc.php';
 include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/PDFList.fun.php';
 
 
 $query= "SELECT ID FROM PDF WHERE PDFOk=0";
 $res= mysql_load_balanced_query( $query );
 
 if( !$res ) return false;
 
 $totalTime= 0;
 $nbPDF= 0;
 while( $current = mysql_fetch_array( $res ) ) {
    echo "\n<br>Deleting PDF ID=".$current['ID'].'... '; flush();
 	$start=microtime(); PDFDelete( $current['ID'] ); $stop=microtime();
    list($uSecondeA, $SecondeA) = explode(' ',$start);
    list($uSecondeB, $SecondeB) = explode(' ',$stop);
    $myTime= number_format(abs(($SecondeA - $SecondeB) + ($uSecondeA - $uSecondeB)),2);
    echo "done in ".$myTime;
    $totalTime+= $myTime;
    $nbPDF++;
 }
 
 echo "\n<br>Done : $nbPDF PDF in $totalTime sec (avg ".($totalTime / $nbPDF).")";
 
?>
