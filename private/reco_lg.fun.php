<?
if(!$SITE_ID && !$SITE_NAME){
	if($argv[1] && $argv[2]) {
		$SITE_ID = $argv[1];
		$SITE_NAME = $argv[2];
	}
	else{
	    global $__GLOB__;
		$SITE_ID = $__GLOB__->SITE_ID();
		$SITE_NAME = $__GLOB__->SITE_NAME();
	}
}

$lm_file["Fr"] = file("/home/dirind/www/".$SITE_NAME."/private/reco_lg/french.lm");
$lm_file["En"] = file("/home/dirind/www/".$SITE_NAME."/private/reco_lg/english.lm");
$lm_file["Es"] = file("/home/dirind/www/".$SITE_NAME."/private/reco_lg/spanish.lm");
$lm_file["De"] = file("/home/dirind/www/".$SITE_NAME."/private/reco_lg/german.lm");
$lm_file["It"] = file("/home/dirind/www/".$SITE_NAME."/private/reco_lg/italian.lm");

$notes = array();
while(list($lg,$lm) = each($lm_file)){
	for($i=0;$i<count($lm);$i++){
		$lm[$i] = trim($lm[$i]);
		if( $lm[$i] ) {
			list($morcal, $valeur) = preg_split("/[\s]+/",$lm[$i]);
			$cle = str_replace("_"," ",$morcal);
			$notes[$lg][$cle] = $valeur;
		}
	}
}

/**
 * Fonction de reconnaissance de langue
 */
function reco_lg($texte,$fulllog=false) {
    global $notes;
    $resultat = array();
	reset($notes);
	while(list($lg,$notes_lg) = each($notes)){
		while( list($bout,$note) = each($notes_lg)){
			$nb = substr_count($texte, $bout);
			$resultat[$lg] += ($nb /* * $note*/);
		}
	}
	asort($resultat);
	end($resultat);
	if($fulllog){
		return array("l"=>key($resultat), "Log"=>$resultat);	
	}
	else{
		return key($resultat);	
	}
}

?>
