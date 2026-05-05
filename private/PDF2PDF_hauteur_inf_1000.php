<?php
function getmicrotime(){
	list($usec, $sec) = explode(" ",microtime());
	return ((float)$usec + (float)$sec);
}


ini_set("max_execution_time","0");

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];


include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");


$flock = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_hauteur_inf_1000.lock";
if( !file_exists($flock) ){
	$lock = fopen($flock, "w+");
	fwrite($lock, getmypid());
	fclose($lock);
	chmod($flock,0777);

	$tab_hauteur_inf_1000 = array();
	$q = "SELECT PDFDetails.* , PDF.IDSociete FROM PDFDetails, PDF WHERE PDF.ID = PDFDetails.IDPDF AND PDF.PDFStatus != 'Deleted' ORDER BY IDPDF ASC, Page ASC";
	$r = mysql_load_balanced_query($q);
	if( $r ) {
		$nbres = mysql_num_rows($r);
		$pc = ceil($nbres/100);
		$compt = 0;
		while($r && $d = mysql_fetch_assoc($r)){
			$file = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["IDPDF"]."_".$d["Page"]."b.jpg";
			if(file_exists($file)){
				$output=array();
				exec("identify -format \"%h\" ".$file,$output,$return_var);
				if($output[0]<1000){
					$tab_hauteur_inf_1000[$d["IDSociete"]][$d["IDPDF"]] [] = $d["Page"];
					echo $file." a une hauteur de ".$output[0]." px";
				}
			}
		}

		echo "\$tab_hauteur_inf_1000 = " . var_export($tab_hauteur_inf_1000,true) . "\n";
		$serialized_tab = addslashes(serialize($tab_hauteur_inf_1000));
		echo "\$serialized_tab = ".$serialized_tab."\n";

		$fichier = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_hauteur_inf_1000.inc.php";
		$fp = fopen($fichier,"w+");
		if($fp){
			fwrite($fp,"<?\n");
			fwrite($fp,"\$tab_hauteur_inf_mil = \"".addslashes(serialize($tab_hauteur_inf_1000))."\";\n");
			fwrite($fp,"?>\n");
			fclose($fp);
		}
		chmod($fichier,0666);

		$deserialized_tab = unserialize(stripslashes($serialized_tab));
		echo "\$deserialized_tab = " . var_export($deserialized_tab,true) . "\n";

	}
	unlink($flock);
}
?>