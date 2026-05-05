<?php
if (!$SITE_ID && $argv[1]) {
    $SITE_ID = $argv[1];
}
if (!$SITE_NAME && $argv[2]) {
    $SITE_NAME = $argv[2];
}
if (!$IDPDF_Min && $argv[3]) {
    $IDPDF_Min = $argv[3];
}
if (!$SITE_ID && !$SITE_NAME){
	die("Faut rentrer des paramètres boudiou !!!");
}
else{
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}

global $__GLOB__;

//on selectionne les
$sql = "
	SELECT ID, IDSociete, PDFStatus, MAJ, Pages, DateCreation,DateUploadPDF,DateVerif, TIMEDIFF(DateUploadPDF,DateCreation)
	FROM PDF
	WHERE PDFStatus='OK'
	AND TIME_TO_SEC(TIMEDIFF(DateUploadPDF,DateCreation)) > 24*60*60
	AND DateUploadPDF > '2008-07-01'";
if($IDPDF_Min){
	$sql .= "
	AND ID >= ".$IDPDF_Min;
}
$sql .= "
	ORDER BY DateCreation ";
$res = mysql_load_balanced_query($sql);
if($res){
	$nb_res = mysql_num_rows($res);
	$cpt=0;
	echo "$sql \n => ".$nb_res." resultats\n";
	while($row=mysql_fetch_array($res)){

		if($__GLOB__->CONTEXT() == 'DEV' && $cpt>=5){
			break;
		}

		$cpt++;
		echo "\n\n$cpt / $nb_res\n";
		echo "\t traitement du pdf : ".$row['ID']." ( Societe = ".$row['IDSociete'].") \n";
		$pdf_destdir = "/home/dirind/www/www/pdf/repository_".$SITE_ID."/".$row['IDSociete'];

		for($page=0;$page<=$row['Pages'];$page++){
			$dest_thumb = $pdf_destdir."/".$row['ID']."_".$page.".jpg";
		}

	}
}
else{
	echo "$sql => ".mysql_error()."\n";
}
