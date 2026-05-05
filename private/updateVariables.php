<?php
if (FALSE === isset($SITE_ID) && $argv[1]) {
    $SITE_ID = $argv[1];
}

if (FALSE === isset($SITE_NAME) && $argv[2]) {
    $SITE_NAME = $argv[2];
}

include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

$sql = "SELECT SUM(Valeur) as total FROM Variables WHERE Cle IN('NbPdf_It','NbPdf_Es','NbPdf_Fr','NbPdf_De','NbPdf_En')";
$res = mysql_load_balanced_query($sql);
$rows = mysql_fetch_assoc($res);

$sqlUpdate = "REPLACE INTO Variables SET Cle = 'NbPDF_Total', Valeur = '".$rows["total"]."'";
$res = mysql_load_balanced_query($sqlUpdate);

$sql = "SELECT SUM(Valeur) as total FROM Variables WHERE Cle IN('NbAboNewsletter_It','NbAboNewsletter_Es','NbAboNewsletter_Fr','NbAboNewsletter_De','NbAboNewsletter_En')";
$res = mysql_load_balanced_query($sql);
$rows = mysql_fetch_assoc($res);

$sqlUpdate = "REPLACE INTO Variables SET Cle = 'NbAboNewsletter_Total', Valeur = '".$rows["total"]."'";
$res = mysql_load_balanced_query($sqlUpdate);

?>