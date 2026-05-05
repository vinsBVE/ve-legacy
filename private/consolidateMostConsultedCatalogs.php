<?php
/*
 * Testing this script on PuTTY:
 * php -d max_execution_time=0 -q -f /home/dirind/www/www/private/consolidateMostConsultedCatalogs.php di devu
 */

if(!isset($argv[1]) && !isset($argv[2])){
	die("Error!");
}

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
$today = new DateTime();

if (isset($argv[3])) {
    $traitementDay = new DateTime($argv[3]);
} else {
    $traitementDay = new DateTime('-1 month');
}
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");

// Initialisation du log d'erreur
$err = new GestionLog();
$err->init('consolidateMostConsultedCatalogs_'.date('Ymd').'.err', 'Daily', 'a+');

// Suppression des entrées vieilles de plus de 1 mois
$sqlDeleteMostConsultedCatalog = 'DELETE FROM MostConsultedCatalog WHERE insertDate ="' . $traitementDay->format('Y-m-d') . '";';
$resultDeleteMostConsultedCatalog = mysql_load_balanced_query($sqlDeleteMostConsultedCatalog);

if(!$resultDeleteMostConsultedCatalog) {
    $err->write(date("Y/m/d H:i:s")." Erreur requete des entrées vieilles de plus de 1 mois : ".$sqlDeleteMostConsultedCatalog." \n");
}

$languages = array("It","En","Fr","Es","De");

foreach($languages as $lang){
	$sqlSelectPdf = "
        SELECT PDF.ID as pdfID, count(vp.id) as nbVisit, vpvc.companyId as companyID
        FROM ViewedPage vp
        INNER JOIN ViewedPage_ViewedContent vpvc on vp.id = vpvc.pageId
        INNER JOIN ViewedContent vc on vpvc.contentId = vc.id
        INNER JOIN PDF on PDF.ID = vc.elementId
        WHERE PDF.PDFStatus = 'OK'
            AND PDF.Langue = '" . $lang. "'
            AND vc.elementTypeId = 5
            AND vp.viewDate >  '" . $today->format('Y-m-d 00:00:00') ."' and vp.viewDate < '" . $today->format('Y-m-d 23:59:59') . "'
            AND vpvc.companyId = PDF.IDSociete
        GROUP BY PDF.ID
        ORDER BY nbVisit DESC
        LIMIT 100;

	";

	$resultSelectPdf = mysql_load_balanced_query($sqlSelectPdf);

	if(!$resultSelectPdf) {
		$err->write(date("Y/m/d H:i:s")." Erreur requete selection de pdf : ".$sqlSelectPdf." \n");
	}

	while($resultSelectPdf && list($pdfId,$nbVisit,$companyId)= mysql_fetch_array($resultSelectPdf)){
		$sqlInsertMostConsultedCatalog = '
            INSERT INTO MostConsultedCatalog
            SET
                pdfID = "' . $pdfId . '",
                companyID = "' . $companyId . '",
                nbVisit = "' . $nbVisit . '",
                langue = "' . $lang . '",
                insertDate = "' . $today->format('Y-m-d') . '";';

		$resultInsertMostConsultedCatalog = mysql_load_balanced_query($sqlInsertMostConsultedCatalog);
		if(!$resultInsertMostConsultedCatalog) {
		    $err->write(date("Y/m/d H:i:s")." Erreur requete insertion MostConsultedCatalog : ".$sqlInsertMostConsultedCatalog." \n");
		}
        unset($resultInsertMostConsultedCatalog);
	}
    unset($resultSelectPdf);
}

$err->close();
?>
