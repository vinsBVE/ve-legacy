<?php
/**
 * reprend tous les PDF et les traite vi pdf2xml
 * on ne prend que ceux qui n'ont pas de balise html dans leur version texte 
 * pour les autres c'est bon
 */
$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
$IDPDF = $argv[3];
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/TransfoPDF.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");  
include_once("/home/dirind/www/".$SITE_NAME."/scripts/ElementPagePDF.class.php");
$nb_ok = 0;
$nb_erreur = 0;
//on recupere toutes les pages de PDF
$sql = "SELECT PDFDetails.Page, PDFDetails.IDPDF, PDF.IDSociete,PDF.Langue FROM PDFDetails INNER JOIN PDF ON PDF.ID = PDFDetails.IDPDF WHERE PDF.Langue = 'Fr' ";
if ($IDPDF) {
	$sql .= " and PDFDetails.IDPDF='".$IDPDF."'";
}
$res = mysql_load_balanced_query($sql);
$nb_total = mysql_num_rows($res);
$i=1;
while($rows = mysql_fetch_assoc($res)){    
    echo "\n".date("Y-m-d H:i:s") . " Soc " . $rows["IDSociete"] . " -> " . $i." / ".$nb_total;
    $i++;
    $pdf_vodir = "/home/dirind/www/".$SITE_NAME."/pdf/vo_".$SITE_ID."/".$rows["IDSociete"];
    $pdf_destdir = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$rows["IDSociete"];
    $dest_txt = $pdf_destdir."/".$rows["IDPDF"]."_".$rows["Page"].".txt";
	//on regarde si y a pas deja du html
	$fpTmp = fopen($dest_txt,"r");
	$continu = true;
	$deja_html = false;
	while(!feof($fpTmp) && $continu){
	    $ligne = fgets($fpTmp,1024);
	    if(preg_match("/\<.*\>/",$ligne)){
	        $continu = false;
	        $deja_html = true;
	    }
	}
	fclose($fpTmp);
	if(!$deja_html){
	    $transfoPDF=new TransfoPDF($pdf_vodir."/".$rows["IDPDF"].".pdf",$rows["Page"]);
		$transfoPDF->setFichierTXT($dest_txt);
        $transfoPDF->lanceTransfo();
        $transfoPDF->getXML();
	    $txt = "";
	    if(!empty($transfoPDF->xmlContent)){
	        $sortie_err=false;
	        $transfoPDF->xmlToTab($rows["Page"]);
	        $transfoPDF->getCorresFontsizeBalise();
	        $txt=$transfoPDF->getTxt();
	        //$txtBrut=$transfoPDF->getTxtBrut();
	        $fp = fopen($transfoPDF->fichierTXT,"w+");
			if($fp && $txt != "</>"){
			    fwrite($fp,$txt);
				fclose($fp);
				//echo " -> Tout s'est bien passé le PDF ".$rows["IDPDF"]." / Page ".$rows["Page"]." est maintenant habillé en HTML \n";
				$nb_ok++;
				//on fait le cache
				$idpage = $rows["IDPDF"]."_".$rows["Page"];
				$objPagePDF = new ElementPagePDF($idpage,$rows["Langue"]);
		                $objPagePDF->MakeCache();
		        //echo "on refait le cache\n";        
			}
	    }
	    else{
	        //echo " l'analse du PDF ".$rows["IDPDF"]." / Page ".$rows["Page"]." a echouée \n";
	        $nb_erreur++;
	    }
	}
	else{
	    //echo " -> Le PDF ".$rows["IDPDF"]." / Page ".$rows["Page"]." etait deja habille en html \n";
	    $nb_ok++;
	}
}
echo "\nTotal : ".$nb_ok." OK / ".($nb_ok + $nb_erreur)." Pages de PDF => ".$nb_erreur." echecs ";
?>
