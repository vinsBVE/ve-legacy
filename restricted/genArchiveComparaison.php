<?php
//initialisations
ini_set("max_execution_time","0");
reset($_REQUEST);
$tabExtension = array("Fr"=>"fr", "En"=>"com","De"=>"de","Es"=>"es", "It"=>"it");
$chemin_local="C:\www\archive\\";
$base_dir=$chemin_local.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."\\";
if(!is_dir($base_dir)){
	mkdir($base_dir, 0777);
}
$nomFichier = $_REQUEST["s"].".pdf";
$fichierSource=$base_dir.$nomFichier;
$fichierDest=$base_dir."TMP".$nomFichier;
$base_url="http://win.".$_REQUEST["SITE_LABEL"].".com/archive/";


//création de l'objet de génration du pdf
$objPDF = new COM("pinPDFLib.cPDF");
$objPDF->PaperSize = 8;
$objPDF->LicenseKey = "372-463-413-443-2014-PTX";
$finUrl = "s=".rawurlencode($_REQUEST["s"])."&w=".rawurlencode($_REQUEST["w"])."&droit=on";
$objPDF->Url = "http://www.".$_REQUEST["SITE_LABEL"].".".$tabExtension[$_REQUEST["l"]]."/restricted/FicheSocieteComparaison/index.php?".$finUrl;

//création du pdf
$objPDF->OutputPath = $base_dir;
if(!file_exists($fichierSource)){
	$objPDF->FileName = $nomFichier;
}
else{
   	$objPDF->FileName = "tmpFile.pdf";
   	//on met la nouvelle partie de l'archive en premier pour que ce soit plus lisible
    $pdf2join=array($base_dir.$objPDF->FileName,$fichierSource);
	copy($fichierSource,$fichierDest);
}
$objPDF->Process();

//on reduit le fichier existant a ses 9 premieres pages
//comme ca a l'arrivée on a max une dizaine de page dans l'archive
//pas la peine de tout garder c'est trop lourd a ouvrir apres
//on decoupe avec ghostscript
$pdf2join = array();
$pdf2join[] = $base_dir.$objPDF->FileName;

$cmdIdentify = "identify ".$fichierSource;
exec($cmdIdentify,$retour,$err);
$nbPageReelEx = 0;
foreach($retour as $ligne){
	if(preg_match("/".$nomFichier."/",$ligne)){
		$nbPageReelEx++;
	}
}

//on regarde le nombre de page de la nouvelle partie
$cmdIdentify = "identify ".$base_dir.$objPDF->FileName;
exec($cmdIdentify,$retour);
$nbPageReelNew = 0;
foreach($retour as $ligne){
	if(preg_match("/".$objPDF->FileName."/",$ligne)){
		$nbPageReelNew++;
	}
}

$nbPagesMax = 10;

if(($nbPageReelEx + $nbPageReelNew) <= $nbPagesMax){
	$nbPageATraiter = $nbPageReelEx;
}
else{
	$restePage = $nbPagesMax - $nbPageReelNew;
	$nbPageATraiter = $restePage;
}

if($nbPageATraiter == 0){
	$nbPageATraiter = 10;
}

$cmd = "\"C:\Program Files\gs\gs8.54\bin\gswin32.exe\" -sDEVICE=pdfwrite -q -dUseCropBox -dNOPAUSE -dBATCH -sOutputFile=".$fichierSource.".TMP -dFirstPage=1 -dLastPage=".$nbPageATraiter." ".$fichierSource;
exec($cmd,$ret);
$pdf2join[] = $fichierSource.".TMP";

//copy($fichierSource."TMP",$fichierSource);

//merge avec le fichier déja existant
if($pdf2join){
	require('C:\www\fpdi\fpdi.php');
    $pdf = new FPDI();

	foreach($pdf2join as $nomPage){
		if(file_exists($nomPage)){
			$pagecount = $pdf->setSourceFile($nomPage);
			for($i=1;$i<=$pagecount;$i++){
				$tplidx = $pdf->importPage($i, '/BleedBox');

				$pdf->addPage();
				$pdf->useTemplate($tplidx, 5, 5,200);
			}
		}
	}

	$pdf->Output($fichierDest);

    chmod($fichierDest,0666);
    copy($fichierDest,$fichierSource);
    //unlink($fichierDest);
    //unlink($base_dir.$objPDF->FileName);
}

//utilisable si on souhaite ouvrir le pdf a chaque archivage
/*if($pdf2join){ ?>
<form id='downloadpdf_form' name='downloadpdf_form' action='DS_downloadpdf.php' target='_blank' method='post'>
<input type='hidden' name='dossier' value='<?php echo $base_url.$_REQUEST["s"]."/".$nom_dossier;?>'>
</form>
<?php } ?>

<script language='javascript' type='text/javascript'>
<?php if($pdf2join){ ?>
var pdf_win_dossier_win = window.open('<?php echo $base_url.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$nom_dossier;?>','pdf_win_dossier','top=0,left=0,width=900,height=700,location=0,resizable=1');
document.getElementById('downloadpdf_form').submit();
<?php } ?>
//parent.set_submit_ok();
</script>
*/
?>
<script language='javascript' type='text/javascript'>
window.close();
</script>
<?php

function traitement_url($url){
	$url = strtr($url, "¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ", "SOZsozYYuAAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaaceeeeiiiionoooooouuuuyy");
	$url = str_replace("ß","ss",$url);
	$url = str_replace("&#39;","'",$url);
	$url = preg_replace("/[^a-z0-9\-]/i"," ",$url); // On garde les A-Z a-z 0-9 et le caractere "-"
	$url = str_replace(" ","-",$url);
	$url = mb_strtolower($url, PROJECT_CHARSET);
	$url = preg_replace("/\-+/","-",$url);

	$pos = mb_strrpos($url, '-', 0, PROJECT_CHARSET);
	if ($pos === false) {
	}
	else {
		if (mb_strrpos($url, '-', 0, PROJECT_CHARSET) == (mb_strlen($url, PROJECT_CHARSET)-1)){
			$url = mb_substr($url, 0, mb_strlen($url, PROJECT_CHARSET)-1, PROJECT_CHARSET);
		}
	}
	return $url;
}?>
