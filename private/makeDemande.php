<?php
	if($argv[1] && $argv[2]) {
		$SITE_ID = $argv[1];
		$SITE_NAME = $argv[2];
	}

	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");

	$langues = array("Fr","En","Es","De","It");

	for($j=0;$j<5;$j++){

		$langue = $langues[$j];

		$fichier_cache = "/home/dirind/www/".$SITE_NAME."/scripts/Demande".$langue.".inc.php";
		$fp = fopen($fichier_cache,"w");
		fwrite($fp,'<?' . "\n");

		$queryPays = "select ID, C_$langue as Nom from common.Country where Level = 0 Order by Nom";
		$resultPays = mysql_load_balanced_cache_query($queryPays,"www");

		$liste_deroulante_pays = '<select name="pays" size="1" style="font-size: x-small; font-family: Arial " width="50%">'."\n";
		$liste_deroulante_pays .= '<option value="-1" selected>........</option>'."\n";
		while(list($IDPays,$Pays) = mysql_fetch_array($resultPays)){
			$liste_deroulante_pays .= "<option value='$IDPays'>$Pays&nbsp;</option>\n";
		}
		$liste_deroulante_pays .= '</select>'."\n";

		$liste_deroulante_service = "<select size='1' name='service'>\n";
		$liste_deroulante_service .= '<option selected value="-1">...</option>'."\n";
		for($i=321;$i<=330;$i++){
		    //plus d'etudiant
		    if($i != 326){
    			$liste_deroulante_service .= '<option value="'.$i.'"> '.Translate($i,$langue).'</option>'."\n";
		    }
		}
		$liste_deroulante_service .= '</select>'."\n";


		$liste_deroulante_fonction = "<select size='1' name='fonction'>\n";
		$liste_deroulante_fonction .= '<option selected value="-1">...</option>'."\n";
		for($i=332;$i<=335;$i++){
			$liste_deroulante_fonction .= '<option value="'.$i.'"> '.Translate($i,$langue).'</option>'."\n";
		}
		$liste_deroulante_fonction .= '</select>'."\n";

		$liste_deroulante_nbsalaries = "<select size='1' name='nbsalaries'>\n";
		$liste_deroulante_nbsalaries .= '<option selected value="-1">...</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="1 - 19">1 - 19</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="20 - 49">20 - 49</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="50 - 99">50 - 99</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="100 - 199">100 - 199</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="200 - 499">200 - 499</option>'."\n";
		$liste_deroulante_nbsalaries .= '<option value="500 -> +">500 -> +</option>'."\n";
		$liste_deroulante_nbsalaries .= '</select>'."\n";

		$liste_deroulante_secteur = "<select size='1' name='secteur'>\n";
		$liste_deroulante_secteur .= '<option selected value="-1">...</option>'."\n";
		$liste_deroulante_secteur .= '<option value="337"> '.Translate(337,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="338"> '.Translate(338,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="339"> '.Translate(339,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="340"> '.Translate(340,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="342"> '.Translate(342,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="343"> '.Translate(343,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="344"> '.Translate(344,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="345"> '.Translate(345,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="346"> '.Translate(346,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="347"> '.Translate(347,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="497"> '.Translate(497,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="348"> '.Translate(348,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="520"> '.Translate(520,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="349"> '.Translate(349,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '<option value="331"> '.Translate(331,$langue).'</option>'."\n";
		$liste_deroulante_secteur .= '</select>'."\n";

		fwrite($fp,'$liste_deroulante_pays = "' . rawurlencode($liste_deroulante_pays) . "\"; \n");
		fwrite($fp,'$liste_deroulante_service = "' . rawurlencode($liste_deroulante_service) . "\"; \n");
		fwrite($fp,'$liste_deroulante_fonction = "' . rawurlencode($liste_deroulante_fonction) . "\"; \n");
		fwrite($fp,'$liste_deroulante_nbsalaries = "' . rawurlencode($liste_deroulante_nbsalaries) . "\"; \n");
		fwrite($fp,'$liste_deroulante_secteur = "' . rawurlencode($liste_deroulante_secteur) . "\"; \n");

		fwrite($fp,'?>' . "\n");
		fclose($fp);
	}
?>