<?php
function traitement_url($url){
	$url = strtr($url, "¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ", "SOZsozYYuAAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaaceeeeiiiionoooooouuuuyy");
	$url = str_replace("ß","ss",$url);
	$url = str_replace("&#39;","'",$url);
	$url = preg_replace("/[^a-z0-9\-]/i"," ",$url); // On garde les A-Z a-z 0-9 et le caractere "-"
	$url = str_replace(" ","-",$url);
	$url = strtolower($url);
	$url = preg_replace("/\-+/","-",$url);
	
	$pos = strrpos($url,'-');
	if ($pos === false) {
	}
	else{
		if (strrpos($url,'-') == (strlen($url)-1)){
			$url = substr($url,0,strlen($url)-1);
		}
	}
	return $url;
}
ini_set("max_execution_time","0");
reset($_POST);
$chemin_local="C:\www\dossiersalon\\";
$base_dir=$chemin_local.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."\\";
if(!is_dir($base_dir)){
	mkdir($base_dir, 0777);
}
$base_url="http://win.".$_REQUEST["SITE_LABEL"].".com/dossiersalon/";
if( $_POST["complete"] ){
	$_POST["remarque"] = $_POST["remarque_complete"];
	$_POST["contact_fiche"] = $_POST["contact_complete"];
}
else{
	$_POST["remarque"] = $_POST["remarque_simple"];
	$_POST["contact_fiche"] = $_POST["contact_simple"];
	$choix_page = array();
	for($i=0;$i<count($_POST["choix_simplifie"]);$i++){
		$tmp = explode(",",$_POST["choix_simplifie"][$i]);
		$choix_page = array_merge($choix_page,$tmp);
	}
}
$choix_lettre = array();
$todo = array();
for($i=0;$i<count($choix_page);$i++){
	if( preg_match("/([a-z_]+)[0-9]*/",$choix_page[$i],$regs) ){
		$choix_lettre[ $regs[1] ] = true;
	}
	$todo[$choix_page[$i]] = $_POST["url2pdf"][$choix_page[$i]];
}
$fin_url = "&remarque=".rawurlencode($_POST["remarque"]);
$fin_url .= "&contact_fiche=".rawurlencode($_POST["contact_fiche"]);
reset($choix_lettre);
while( list($k,$v)=each($choix_lettre)){
	$fin_url .= "&".$k."=1";
}
echo('
<html>
<head>
<style type="text/css">
body {
	font-family:verdana;
	font-size:11px;
	color:#FFFFFF;
}
</style>
</head>
<body bgcolor="'.$_REQUEST["SITE_BGCOLOR"].'">
<table width="100%" height="20" cellspacing="2" cellpadding="0" style="border:1px solid #000000">
	<tr>');
reset($todo);
while(list($k,$v)=each($todo)){
	echo "<td id='td".$k."' bgcolor='#FF0000'>&nbsp;<td>\n";
}
echo "</tr></table>\n";
echo str_repeat(" ",2000);
flush();
$Nom = $_REQUEST["NomSoc"];
$nom_dossier = str_replace(array(" ", "\\", "'"),"-",traitement_url($_REQUEST["rapport_name"])."-".$_REQUEST["SITE_LABEL"]."-".traitement_url(rawurldecode($Nom)).".pdf");
$nom_lettre = str_replace(array(" ", "\\", "'"),"-",traitement_url($_REQUEST["rapport_name"])."-".$_REQUEST["SITE_LABEL"]."-".traitement_url(rawurldecode($Nom))."_lettre.pdf");
$avec_lettre = false;
$pdf2join = array();
$id = $_REQUEST["SITE_ID"]."_".$_POST["s"]."_".$_POST["l"];
reset($todo);
$tabExtension = array("Fr"=>"fr", "En"=>"com","De"=>"de","Es"=>"es", "It"=>"it");
while(list($k,$v)=each($todo)){
	$objPDF = new COM("pinPDFLib.cPDF");
	$objPDF->PaperSize = 8;
	$objPDF->LicenseKey = "372-463-413-443-2014-PTX";
	$objPDF->Url = "http://".$_REQUEST["SITE_NAME"].".".$_REQUEST["SITE_LABEL"].".".$tabExtension[$_POST["l"]].$v.$fin_url;
	//echo "ll";
	$objPDF->OutputPath = $base_dir;
	if($k=="cb_lettre"){
		$objPDF->FileName = $nom_lettre;
		$avec_lettre = true;
	}
	else{
		$objPDF->FileName = $id."_".$k.".pdf";
		$pdf2join[] = $base_dir.$objPDF->FileName;
	}
	if($objPDF->Process()){
		echo "<script language='javascript' type='text/javascript'>document.getElementById('td".$k."').style.backgroundColor='#00FF00';</script>";
	}
	else{
		echo "<script language='javascript' type='text/javascript'>document.getElementById('td".$k."').style.backgroundColor='#FFB900';</script>";
		echo $objPDF->ErrorMessage." pour: ".$objPDF->Url."<br>";
	}
	echo str_repeat(" ",4000);
	flush();
}
if( $avec_lettre ) {
	chmod($base_dir.$nom_lettre,0666);
	echo "<a style='color:#FFFFFF' target='_blank' href='".$base_url.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$nom_lettre."'>".$nom_lettre." - (".round(filesize($base_dir.$nom_lettre)/1024)." ko)</a><br>\n";
}
if( $pdf2join ) {
	require('C:\www\fpdi\fpdi.php'); 
	$fichier_final=$base_dir.$nom_dossier;
	$pdf =& new FPDI(); 
	foreach($pdf2join as $nomPage){
		$pagecount = $pdf->setSourceFile($nomPage); 
		$tplidx = $pdf->importPage(1, '/BleedBox'); 
		$pdf->addPage(); 
		$pdf->useTemplate($tplidx, 5, 5,200);
	}
	$pdf->Output($fichier_final);
	echo "<a style='color:#FFFFFF' target='_blank' href='".$base_url.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$nom_dossier."'>".$nom_dossier." - (".round(filesize($base_dir.$nom_dossier)/1024)." ko)</a><br>\n";
}
if($pdf2join){
?>
<form id="downloadpdf_form" name="downloadpdf_form" action="DS_downloadpdf.php" target="_blank" method="post">
	<input type="hidden" name="dossier" value="<?php echo $base_url.$_REQUEST["s"]."/".$nom_dossier;?>" />
</form>
<?php 
}
?>
<script type="text/javascript">
<?php
if($pdf2join){
?>
var pdf_win_dossier_win = window.open('<?php echo $base_url.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$nom_dossier;?>','pdf_win_dossier','top=0,left=0,width=900,height=700,location=0,resizable=1');
document.getElementById('downloadpdf_form').submit();
<?php
}
?>
</script>
<?php ?>
</body>
</html>
