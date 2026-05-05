<?php
$tabLangue = array("De","En","Es","Fr","It");
if(!$SITE_ID){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}
$pdfmin = 0;
if($argv[3] == 'pdfmin'){
	if($argv[4])
		$pdfmin = $argv[4];
}
if($argv[5] == 'langue'){
	if($argv[6])
		$langue = $argv[6];
}
include_once("/home/dirind/www/".$SITE_NAME."/scripts/header_global.inc.php");
ini_set("max_execution_time","0");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head></head>
<body>
<?php
$q = "SELECT PDFDetails.IDPDF, PDFDetails.Page, PDF.PDFOk, PDF.Langue FROM PDFDetails INNER JOIN PDF ON PDFDetails.IDPDF = PDF.ID WHERE PDFDetails.Indexation='OCR' AND PDF.PDFOk IN (1,7,77) AND PDFDetails.MAJ > '2008-12-31 23:59:59'";
if($pdfmin){
	$q .= " AND PDF.ID >= '".$pdfmin."'";
}
if($langue){
	$q .= " AND PDF.Langue = '".$langue."'";
}
$q .= " ORDER BY IDPDF asc, Page asc";
$r = mysql_load_balanced_query($q);
if($r){
	$nb_page = mysql_num_rows($r);
	$count=0;
	global $__GLOB__;
	while(list($idpdf,$page,$pdfok,$pdflangue) = mysql_fetch_row($r)){
		include("/home/dirind/www/".$SITE_NAME."/scripts/ObjetGlobal.php");
		$doCaches = false;
		$idpage = $idpdf."_".$page;
		echo date("Y/m/d - H:i:s")." => ".($count++)."/".$nb_page."\n";
		if(in_array($pdflangue,$tabLangue)){
		    $sousRep = LibPath::getSousRepWithId($idpage);
			$fileCache = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/ElementPagePDF/".$pdflangue."/".$sousRep."/".$idpage.".inc.php";
			if(file_exists($fileCache)){
				$o = new ElementPagePDF($idpage,$pdflangue);
				if(!empty($o->TexteHabille)){
					$doCaches = true;
					unlink($fileCache);
				}
			}
			else{
				$doCaches = true;
			}
			if($doCaches){
				echo "new ElementPagePDF($idpage,$pdflangue) \n";
				$objPagePDF = new ElementPagePDF($idpage,$pdflangue);
				$objPagePDF->_destructeur();
				unset($objPagePDF);
			}
		}
		else{
			echo "langue inconnue => pas de cache pour $idpage \n";
		}
	}
}
?>
</body>
</html>