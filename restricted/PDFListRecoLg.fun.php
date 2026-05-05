<?
if( ! function_exists('pdf_reco_lg') ){

	if($fp){
		fwrite($fp,"dans PDFListRecolLg.fun.php\n");
		fwrite($fp,"include_once(\"/home/dirind/www/".$SITE_NAME."/private/reco_lg.fun.php\")\n");
	}
	include_once("/home/dirind/www/".$SITE_NAME."/private/reco_lg.fun.php");

	function pdf_reco_lg($idpdf,$idsociete,$langue,$nbpages,$echantillon_nb_pages_max=10,$min_page_word=10,$sortie_fichier=false){
	
		global $SITE_ID, $SITE_NAME, $notes;
		
		//if($sortie_fichier) $fp_2 = fopen("/home/dirind/www/".$SITE_NAME."/pdf_reco_lg.txt","a+");
		//if($fp_2) fwrite($fp_2,"\n\n\n-- ".date("Ymd - H:i:s")."------------------------------------------\n");
		
		// DEBUT RECONNAISSANCE DE LANGUE !
		$echantillon_txt = "";
		$nbpage_echantillon = 0;
		for($j=1;$j<=$nbpages;$j++){
			$pdf_txt = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$idsociete."/".$idpdf."_".$j.".txt";
			//if($fp_2) fwrite($fp_2,"\$pdf_txt = $pdf_txt\n");
			if(file_exists($pdf_txt)){
				$tmp = file($pdf_txt);
				$tmp = join(" ",$tmp);
				if( str_word_count($tmp) > $min_page_word ) {
					$echantillon_txt .= " ".$tmp;
					if((++$nbpage_echantillon)>=$echantillon_nb_pages_max) break;
				}
			}
			else{
				//if($fp_2) fwrite($fp_2,"!file_exists($pdf_txt)\n");
			}
		}

		$reco_lg_log = "";
		$reco_lg_statut = "";

		$echantillon_txt = trim($echantillon_txt);
		/*
		if($fp_2) fwrite($fp_2,"\$echantillon_txt = $echantillon_txt\n");
		if($fp_2) fwrite($fp_2,"if( str_word_count(\$echantillon_txt) > (min(\$nbpage_echantillon,\$echantillon_nb_pages_max)*\$min_page_word) )\n");
		if($fp_2) fwrite($fp_2,"if( ".str_word_count($echantillon_txt)." > (min($nbpage_echantillon,$echantillon_nb_pages_max)*$min_page_word) )\n");
		if($fp_2) fwrite($fp_2,"if( ".str_word_count($echantillon_txt)." > (".min($nbpage_echantillon,$echantillon_nb_pages_max)*$min_page_word.") )\n");
		*/
		
		if( str_word_count($echantillon_txt) > (min($nbpage_echantillon,$echantillon_nb_pages_max)*$min_page_word) ){
			$lg_reco_rep = reco_lg($echantillon_txt, true);
			$lg_log = $lg_reco_rep["Log"];
			
			// je cherche la langue la mieux
			arsort($lg_log);
			reset($lg_log);
			$langues = array_keys($lg_log);

			// je recupere la langue la plus representee
			list($lmax, $nbmax) = each($lg_log);
			$ratiomax = round($nbmax*100/array_sum($lg_log),8);

			// je cherche les autres langues qui sont presque autant representee que la max 
			$langues_proches = array();
			$reste = 100;
			for($i=0;$i<count($langues);$i++){
				$ratiotest = round($lg_log[$langues[$i]]*100 / array_sum($lg_log),8);
				if( $ratiomax >= (20*1.08) )
					$ratiomin = ($reste / (5-count($langues_proches))) * 1.08;
				else
					$ratiomin = ($reste / (5-count($langues_proches))) * 0.99;

				if( $ratiotest >= $ratiomin ) {
					$langues_proches[$langues[$i]] = $ratiotest;
					$reste -= $ratiotest;
				}
				else{
					break;
				}
			}

			if( $langues_proches[$langue] ) {
				// si la langue que le gars a mis fait partie de mes langues proches, c'est ok
				$reco_lg_statut = "LangueOK";
			}
			else{
				// sinon, c'est balot
				$reco_lg_statut = "LangueNOK";
			}

			reset($langues_proches);
			while(list($al,$aratio) = each($langues_proches)){
				$reco_lg_str .= $al. " (".round($aratio)."%)<br>";
			}
		}
		else{
			$reco_lg_statut = "PasDeTexte";
			$reco_lg_str = "";
		}

		$reco_lg_log = array("stats"=>$lg_log, "str"=>$reco_lg_str);
		$reco_lg_log = var_export($reco_lg_log,true);
		// FIN RECONNAISSANCE DE LANGUE
		
		/*
		if($fp_2) fwrite($fp_2,"\$reco_lg_statut = $reco_lg_statut\n");
		if($fp_2) fwrite($fp_2,"\$reco_lg_log = ".print_r($reco_lg_log,true)."\n");
		if($fp_2) fclose($fp_2);
		*/
		
		return array($reco_lg_statut, $reco_lg_log);
	}

} // if( ! function_exists('pdf_reco_lg') )
else{
	if($fp){
		fwrite($fp,"dans PDFListRecolLg.fun.php\n");
		fwrite($fp,"function_exists('pdf_reco_lg')\n");
	}
}
?>
