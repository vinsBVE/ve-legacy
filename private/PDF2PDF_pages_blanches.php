<?php
function getmicrotime(){
	list($usec, $sec) = explode(" ",microtime());
	return ((float)$usec + (float)$sec);
}


ini_set("max_execution_time","0");

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$IdPDF && $argv[3] ) $IdPDF = $argv[3];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/TraitementPDF.class.php");
//include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
//include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");


//$flock = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_pages_blanches.lock";
$flock = "/home/dirind/www/common/pdf/repository_".$SITE_ID."/pdf_pages_blanches.lock";
if( !file_exists($flock) ){
	$lock = fopen($flock, "w+");
	fwrite($lock, getmypid());
	fclose($lock);
	chmod($flock,0777);

	$tab_page_blanche = array();
	$q = "SELECT PDFDetails.* , PDF.IDSociete FROM PDFDetails, PDF WHERE PDF.ID = PDFDetails.IDPDF AND (PDF.PDFStatus = 'OK') ";
	if($IdPDF){
		$q .= " AND PDF.ID = ".$IdPDF;
	}
	$q .= " ORDER BY IDPDF ASC, Page ASC";
	$r = mysql_load_balanced_query($q);
	if( $r ) {
		while($r && $d = mysql_fetch_assoc($r)){
			//$file = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"].".jpg";
			$file = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"].".jpg";
			if(!file_exists($file)){
				$tab_page_blanche[$d["IDSociete"]][$d["IDPDF"]][] = $d["Page"];
			}
			else{
				$file = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"].".jpg";
				$poids_vignette = filesize($file);
				echo "poids de $file = $poids_vignette\n";
				$file_pdf = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"].".pdf";
				$poids_pdf = filesize($file_pdf);
				echo "poids de $file_pdf = $poids_pdf\n";
				if( $poids_vignette < 200 && $poids_pdf > 4000 ){
					$tab_page_blanche[$d["IDSociete"]][$d["IDPDF"]][] = $d["Page"];
				}
				else{
					$file = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"]."b.jpg";
					if(!file_exists($file)){
						$tab_page_blanche[$d["IDSociete"]][$d["IDPDF"]][] = $d["Page"];
					}
				}
			}
		}
	}
	//$fichier = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_pages_blanches.inc.php";
	$fichier = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_pages_blanches.inc.php";
	$fp = fopen($fichier,"w+");
	if($fp){
		fwrite($fp,"<?\n");
		fwrite($fp,"\$tab_page_blanche = \"".addslashes(serialize($tab_page_blanche))."\";\n");
		fwrite($fp,"?>\n");
		fclose($fp);
	}
	chmod($fichierCache,0666);


	include_once($fichier);
	$deserialized_tab = unserialize(stripslashes($tab_page_blanche));
	echo "\$deserialized_tab = " . var_export($deserialized_tab,true) . "\n";

	unlink($flock);
}
else{
	echo $flock." existe deja!";
}
?>