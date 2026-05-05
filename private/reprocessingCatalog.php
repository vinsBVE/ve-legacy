<?php
/*
 * Testing this script on PuTTY:
 * php -d max_execution_time=0 -q -f /home/dirind/www/www/private/reprocessingCatalog.php.php di www
 */

if(!isset($argv[1]) && !isset($argv[2])){
	die("Error!");
}

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];


include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibCataloguePDF.class.php");

// Suppression des entrées vieilles de plus de 1 mois
$sqlSelectCatalogWithoutPdfdetails = "SELECT ID FROM PDF p WHERE PDFStatus = 'OK' AND 0 = (SELECT count(ID) FROM PDFDetails pd WHERE pd.IDPDF = p.ID) LIMIT 100;";
$resultSelectPdf = mysql_load_balanced_query($sqlSelectCatalogWithoutPdfdetails);
while($resultSelectPdf && list($pdfId)= mysql_fetch_array($resultSelectPdf)) {
    LibCataloguePDF::updateStatusATraiter(array($pdfId));
}
?>
