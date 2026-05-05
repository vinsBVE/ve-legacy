<?php
include_once("/home/dirind/www/".$SITE_NAME."/private/geshi/geshi.php");
$extAExclurePourAppercu = array('.tar.gz', '.bz2', '.jpeg', '.jpg', '.gif', '.pdf', '.tar', '.rar', '.swf', '.tiff', '.flv');

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if ($action=='supprimerFichier'){
	echo supprimeFichier($parametres);
}


if ($action=='visualiserFichier'){
	$r = file2string($parametres);
	$tmp = explode('.', mb_strtolower($parametres, PROJECT_CHARSET));
	$extension = array_pop($tmp);
	$avantDerniere = array_pop($tmp);
	if ($avantDerniere == 'js') $extension = $avantDerniere;
	$geshi = new GeSHi($r, 'php'); //ici le php on s'en fout: on re-set juste apres:
	$geshi->set_language($geshi->get_language_name_from_extension($extension));
	echo $geshi->parse_code();
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






function supprimeFichier($nomFichier){
	if (file_exists($nomFichier)){
		$cmd =  "rm -f '".$nomFichier."'";
		exec($cmd, $out, $err);
		if($err){
			return "Erreur '".$err."' sur ".str_replace(' ', '%20', $nomFichier)."!";
		}
		else{
			return "1";
		}

	}
	else{
		return "Erreur sur $nomFichier: FICHIER ABSENT !";
	}
}
function file2string($nomFichier){
	global $extAExclurePourAppercu;
	$regExp = '/.*(('.implode(')|(',$extAExclurePourAppercu).'))$/';
	if(preg_match($regExp,$nomFichier)){
		return "appercu indisponible pour ce type de fichier (*.".implode(', *.',$extAExclurePourAppercu).")";
	}
	else{
		if (file_exists($nomFichier)){
			$fh = fopen($nomFichier, 'r');
			$string = fread($fh, min(2048, filesize($nomFichier)));
			fclose($fh);
			return $string;
		}
		else{
			return "-1";
		}
	}
}

?>