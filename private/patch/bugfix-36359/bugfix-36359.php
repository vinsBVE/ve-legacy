<?php
$help = <<< EOF
Usage: php bugfix-36359.php [SITEID]
DESCRIPTION :
[SITEID]: par exemple di
OPTIONS :
    -h             Aide contextuelle
EOF;

// Demande d'aide grâce à l'argument dédié.
if (in_array('-h', $argv) || $argc < 1) {
    echo $help;
    exit();
}

$SITE_ID = $argv[1];
$SITE_NAME = 'www';
$br = "\n";
    $b = "";
    $bf = "";
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/www/restricted/lib/LibCataloguePDF.class.php");

$sql = "SELECT distinct(IDPDF)
FROM PDFDetails d
INNER JOIN PDF p on d.IDPDF=p.ID
WHERE TextProcessed=0
AND (OCRMsg='None' OR OCRMsg='PDF_Sent' OR OCRMsg='JPG_Sent')
AND p.PDFStatus NOT IN ('Deleted', 'OK')";

$recordSets = mysql_load_balanced_query($sql);

if ($recordSets) {
    $idPdf = array();
    while($a = mysql_fetch_array($recordSets)) {
        $idPdf[] = $a['IDPDF'];
    }
    LibCataloguePDF::updateStatusATraiter($idPdf);
}
