<?php

if(!$SITE_ID){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

if(!$langue && $argv[3]){
	$langue=$argv[3];
}

if(!$ID_PDF && $argv[4]){
	$ID_PDF=$argv[4];
}
else{
	$ID_PDF=0;
}

ini_set("max_execution_time","0");

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/ObjetGlobal.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/header_global.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");
/*
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
*/

$ecriture_fichier=0;

$lock = new GestionLog();
$log = new GestionLog();
$log->init('detecter_pdf_no_jpg.log', 'Monthly', 'a');

if( !file_exists($lock->generateFileFullPath('detecter_pdf_no_jpg.lock', 'Lock'))){
	$lock->init('detecter_pdf_no_jpg.lock', 'Lock', 'w+');
	$lock->write(getmypid());
	chmod($lock->getFileFullPath(),0777);

	if(!$langue){

		$Langues = array("De","En","Es","Fr","It");
		$Liste_PDF_no_JPG = array();
		foreach($Langues as $langue){

			$cmd_ls = "ls  /home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/VisuelPDFPage/".$langue;
			if($ID_PDF)
				$cmd_ls .= "/ElementPagePDF_".$ID_PDF."*";

			echo "\t".$cmd_ls."\n";
			if($ecriture_fichier)
				$log->write("\t".$cmd_ls."\n");

			if($ID_PDF>0){
				$go = false;
			}
			else{
				$go=true;
			}

			$out = array(); $err = "";
			exec($cmd_ls,$out,$err);
			if(!$err){
				for($i=0;$i<count($out);$i++){
					if(preg_match("/ElementPagePDF_([0-9]+)_([0-9]+)\.html/",$out[$i],$regs)){

						$pdf_id		= $regs[1];
						$pdf_page	= $regs[2];

						if($ID_PDF>0){
							if($pdf_id==$ID_PDF){
								$go = true;
							}
						}

						if($go){

							if($pdf_page>0){
								$id_pagePDF = $pdf_id."_".$pdf_page;

								echo "\t\t traitement de /".$langue."/ElementPagePDF_$id_pagePDF.html\n";
								if($ecriture_fichier)
									$log->write("\t\t traitement de /".$langue."/ElementPagePDF_$id_pagePDF.html\n");

								$tabArgs = array($id_pagePDF,$langue);
								$listeArgs = array("NOM"=>"ElementPagePDF","ID"=>$id_pagePDF,"LG"=>$langue,"ARGS"=>$tabArgs);
								//$objVisuel = $__GLOB__->createObject("VisuelPDFPage","ElementPagePDF_".$id_pagePDF,$listeArgs);
								$objVisuel = new VisuelPDFPage($listeArgs);
								if (mb_substr($objVisuel->innerHTML, 0, 7, PROJECT_CHARSET) == "<table>"){
									$Liste_PDF_no_JPG[$langue][] = $id_pagePDF;
									$q = "update PDF set MAJ=MAJ, PDFStatus='AwaitingProcess' where ID = '$pdf_id' and PDFStatus in ('OK', 'AwaitingProcess')";
									$r = mysql_load_balanced_query($q);
								}

							}
							else{
								unlink("/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/VisuelPDFPage/".$langue."/ElementPagePDF_".$pdf_id."_".$pdf_page.".html");
							}

						}

					}
					else{
						echo "\t\t".$out[$i]." ne match pas ElementPagePDF_([09]+)_([09]+).html\n";
						if($ecriture_fichier)
							$log->write("\t\t".$out[$i]." ne match pas ElementPagePDF_([09]+)_([09]+).html\n");
					}
				}
			}
		}
	}
	else{

		$cmd_ls = "ls  /home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/VisuelPDFPage/".$langue;

		echo "\t".$cmd_ls."\n";
		if($ecriture_fichier)
			$log->write("\t".$cmd_ls."\n");
		if($ID_PDF>0){
			$go = false;
		}
		else{
			$go=true;
		}

		$out = array(); $err = "";
		exec($cmd_ls,$out,$err);
		if(!$err){
			for($i=0;$i<count($out);$i++){
				if(preg_match("/ElementPagePDF_([0-9]+)_([0-9]+)\.html/",$out[$i],$regs)){

					$pdf_id		= $regs[1];
					$pdf_page	= $regs[2];

					//if(strcmp($pdf_id,$ID_PDF)>=0){
					if($ID_PDF>0){
						if($pdf_id==$ID_PDF){
							$go = true;
						}
					}

					if($go){
						if($pdf_page>0){
							$id_pagePDF = $pdf_id."_".$pdf_page;

							echo "\t\t traitement de /".$langue."/ElementPagePDF_$id_pagePDF.html\n";
							if($ecriture_fichier)
								$log->write("\t\t traitement de /".$langue."/ElementPagePDF_$id_pagePDF.html\n");

							$tabArgs = array($id_pagePDF,$langue);
							$listeArgs = array("NOM"=>"ElementPagePDF","ID"=>$id_pagePDF,"LG"=>$langue,"ARGS"=>$tabArgs);
							//$objVisuel = $__GLOB__->createObject("VisuelPDFPage","ElementPagePDF_".$id_pagePDF,$listeArgs);
							$objVisuel = new VisuelPDFPage($listeArgs);
							if (mb_substr($objVisuel->innerHTML, 0, 7, PROJECT_CHARSET) == "<table>"){
								$Liste_PDF_no_JPG[$langue][] = $id_pagePDF;
								$q = "update PDF set MAJ=MAJ, PDFStatus='AwaitingProcess' where ID = '$pdf_id' and PDFStatus in ('OK', 'AwaitingProcess')";
								$r = mysql_load_balanced_query($q);
							}

						}
						else{
							unlink("/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/VisuelPDFPage/".$langue."/ElementPagePDF_".$pdf_id."_".$pdf_page.".html");
						}

					}

				}
				else{
					echo "\t\t".$out[$i]." ne match pas ElementPagePDF_([09]+)_([09]+).html\n";
					if($ecriture_fichier)
						$log->write("\t\t".$out[$i]." ne match pas ElementPagePDF_([09]+)_([09]+).html\n");
				}
			}
		}

	}

	echo "PDFs avec un \"Cache No JPG\" : \n";
	var_export($Liste_PDF_no_JPG);
	unlink($lock->getFileFullPath());

	if($ecriture_fichier)
		$log->write("PDFs avec un \"Cache No JPG\" : \n" . var_export($Liste_PDF_no_JPG, true));
	if($ecriture_fichier)
		chmod($log->getFileFullPath(),0777);

}

?>