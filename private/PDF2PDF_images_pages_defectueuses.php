<?php

function getmicrotime(){
	list($usec, $sec) = explode(" ",microtime());
	return ((float)$usec + (float)$sec);
}

ini_set("max_execution_time","0");

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$type && $argv[3] ) $type = $argv[3];		//type=pages_blanches ou type=hauteur_inf_1000

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/TraitementPDF.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");

$lock = new GestionLog();
if( !file_exists($lock->generateFileFullPath('PDF/pdf_repare_'.$type.'.lock', 'Lock')) ){
	$lock->init('PDF/pdf_repare_'.$type.'.lock', 'Lock', 'w+');
	$lock->write(getmypid());

	$fichier = "/home/dirind/www/www/pdf/repository_".$SITE_ID."/pdf_".$type.".inc.php";
	if(file_exists($fichier)){

		include_once($fichier);
		if($type=="pages_blanches"){
			$tab_pdf = unserialize(stripslashes($tab_page_blanche));
		}
		elseif($type=="hauteur_inf_1000"){
			$tab_pdf = unserialize(stripslashes($tab_hauteur_inf_mil));
		}

		echo "PDF 2 PDF Images Pages Defectueuses\n";
		var_export($tab_pdf, true);
		echo "\n";
		if(is_array($tab_pdf)){
			$nb_societes = count($tab_pdf);
			$count_societes = 1;
			echo " $nb_societes societes ont des catalogues defectueux \n";
			if(count($tab_pdf)>0){
				foreach($tab_pdf as $IDSociete => $tab) {
					$nb_catalogues = count($tab);
					$count_catalogues = 1;
					echo "\n\t traitement des catalogues de la societe ".$IDSociete." : ".$nb_catalogues." catalogues pour cette société  >> $count_societes/$nb_societes\n";
					$pdf_vodir = "/home/dirind/www/common/pdf/vo_".$SITE_ID."/".$IDSociete;
					$pdf_destdir = "/home/dirind/www/common/pdf/repository_".$SITE_ID."/".$IDSociete;

					if( !file_exists($pdf_destdir) || !is_dir($pdf_destdir) ) {
						echo "mkdir($pdf_destdir,0777)\n";
						mkdir($pdf_destdir,0777);
						@chmod($pdf_destdir,0777);
						@chown($pdf_destdir,"dirind");
						@chgrp($pdf_destdir,"users");
					}

					$date = date("YmdHis");

					$traitement_pdf = new TraitementPDF($IDPdf);
					$traitement_pdf->init();
					foreach( $tab as $IDPdf => $liste_page)	{

						$nb_pages = count($liste_page);
						$count_pages = 1;
						echo "\n\t\t traitement des pages du catalogue ".$IDPdf." : ".$nb_pages." pages pour ce catalogue  >> $count_catalogues/$nb_catalogues\n";
						$nb_error = 0;
						if(file_exists($pdf_vodir."/".$IDPdf.".pdf")){
							//1ere passe
							foreach( $liste_page as $i ){
								$decoupe_page = $traitement_pdf->decoupe_page($i);
								$error1 = $traitement_pdf->creer_image($i);
								$error2 = $traitement_pdf->creer_miniature($i);

								if($error1 && $error2){
									echo "\t\t\t page $i traitée avec succés >> $count_pages/$nb_pages\n";
								}
								else{
									echo "\t\t\t page $i/$nb_pages en erreur : code_erreur = #$error  >> $count_pages/$nb_pages\n";
									$nb_error++;
								}

								$count_pages++;
							}//foreach( $liste_page as $i )

							//2eme passe
							if($nb_error>0){
								$count_pages = 1;
								echo "2eme passe :  \n";
								$file_converted = $traitement_pdf->convert_pdf();
								if( $file_converted ) {
									//chmod($pdf_vodir."/".$IDPdf."_tmp.pdf", 0666);
									$page_en_erreur2 = array();
									foreach( $liste_page as $i ){
										$decoupe_page = $traitement_pdf->decoupe_page($i,true);
										$error1 = $traitement_pdf->creer_image($i);
										$error2 = $traitement_pdf->creer_miniature($i);

										if($error1 && $error2){
											echo "\t\t\t page $i traitée avec succés >> $count_pages/$nb_pages\n";
										}
										else{
											echo "\t\t\t page $i/$nb_pages en erreur : code_erreur = #$error  >> $count_pages/$nb_pages\n";
											$nb_error++;
										}
										$count_pages++;
									}
								}

								@unlink($pdf_vodir."/".$d["ID"]."_tmp.pdf");
							}//if($nb_error>0)
						}
						else{
							echo "\t\tCatalogue inexistant \n";
						}
						$count_catalogues++;
					}	//foreach( $tab as $IDPdf => $liste_page)	{
					$count_societes++;
				} // foreach($tab_pdf as $IDSociete => $tab)
			}
		}
		echo "\tOK\n";
		flush();
		@unlink($fichier);
	}
	else{
		echo "Pas de fichier ".$fichier."\n";flush();
	}

	unlink($lock->getFileFullPath());
}

?>
