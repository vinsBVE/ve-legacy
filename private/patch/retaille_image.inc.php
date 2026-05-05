<?php
////////////////////////////////////////////////////////////////////////////////////////////////////////////
//fonctions
////////////////////////////////////////////////////////////////////////////////////////////////////////////

function getWidth($url){
//retourne

	if (file_exists($url)){
		$cmd = "/usr/bin/convert $url JPG: | identify -format '%wx%h' - 2> /dev/null";
		$output = array();
		$regs = array();
		exec($cmd,$output,$err);
		if( !$err ) {
			if( preg_match("/([0-9]+)x([0-9]+)/",$output[0],$regs) ){
				return $regs[1];
			}
		}
	}
	return false;
}

function getHeight($url){
//retourne

	if (file_exists($url)){
		$cmd = "/usr/bin/convert $url JPG: | identify -format '%wx%h' - 2> /dev/null";
		$output = array();
		$regs = array();
		exec($cmd,$output,$err);
		if( !$err ) {
			if( preg_match("/([0-9]+)x([0-9]+)/",$output[0],$regs) ){
				return $regs[2];
			}
		}
	}
	return false;
}



function chercheEtRetaille($base, $rep, $intersect = "(.*)", $ssrep='', $recursif = true, $arbo=array()) {
//parcours récursif de l'arborescence
//$base doit être de la forme /a/b/c/
//$rep doit être de la forme d/e/f/

	global 	$SITE_NAME,$SITE_ID,$infoTaille;

	if( $dir = opendir($base.$rep) ) {

		while( FALSE !== ($fich = readdir($dir)) ) {

			if ($fich != "." && $fich != ".." && preg_match("/" . $intersect . "/",$fich) ) {

				$chemin = "$rep$fich";

				if ( is_dir($base.$chemin) ) {

					if ($recursif) $arbo = chercheEtRetaille($base, $chemin.'/', $intersect, ($ssrep==''?$fich:$ssrep.$fich), true, $arbo);
				}else{

					$dateModif = filemtime($base.$chemin);
					$taille = filesize($base.$chemin);
					$arbo[] = array('urlBase'=>$base,
									'urlRel'=>$rep,
									'nom'=>$fich,
									'date'=>$dateModif,
									'taille'=>$taille);

					$urlPhoto = $base.$chemin;

					$x = getWidth($urlPhoto);
					$y = getHeight($urlPhoto);
					$gppp = getTaille($urlPhoto);

					if ($x<$infoTaille[$gppp] && $y<$infoTaille[$gppp]){

						echo "\n Retaille ->$urlPhoto ($x,$y)";
						//récuperation de l'id, du sufixe et vérification du format ( id[Suffixe]
						$idSuff = getIdSuffixe($urlPhoto);
						retaille($idSuff['ID'],$idSuff['Suffixe']);
						$GLOBALS['CorpsMailImages'] .= "$urlPhoto ($x,$y)";
						$GLOBALS['CorpsMailCompteur']++;

					}
				}
			}
		}
	}
	return $arbo;
}



function getIdSuffixe($url){

	$morceaux = explode('/',$url);
	$nb = count($morceaux);
	if ($nb>1){
		$fichier = $morceaux[$nb-1];
		$pos = mb_strpos($fichier, 'ModifClient', 0, PROJECT_CHARSET);

		if ($pos!==false) return array('ID' => mb_substr($fichier, 0, $pos, PROJECT_CHARSET), 'Suffixe'=>"ModifClient");

		$pos = mb_strpos($fichier, 'Modif', 0, PROJECT_CHARSET);

		if ($pos!==false) return array('ID' => mb_substr($fichier, 0, $pos, PROJECT_CHARSET), 'Suffixe'=>"Modif");

		$pos = mb_strpos($fichier, '.', 0, PROJECT_CHARSET);

		if ($pos!==false) return array('ID' => mb_substr($fichier, 0, $pos, PROJECT_CHARSET), 'Suffixe'=>"");

	}
	return false;
}


function getTaille($url){
	$pos = mb_strpos($url, 'photo-pp', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'pp';
	$pos = mb_strpos($url, 'photo-p', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'p';
	$pos = mb_strpos($url, 'photo-m2', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'm2';
	$pos = mb_strpos($url, 'photo-m', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'm';
	$pos = mb_strpos($url, 'photo-g', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'g';
	return false;
}


function getExtensionVo($idP){
//retourne l'extension du fichier image situé dans VO. renvoi false si pas de fichier ou si plusieurs extension

		global 	$SITE_NAME,$SITE_ID;

		$rep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo/";

		$rst = "";
		$output = array();
		$err = "";
		$cmd = " ls $rep$idP.*";

		exec($cmd,$output,$err);

		if( !$err ) {
			$lst = explode(" ",$output[0]);
		}
		//si il y a au moins un fichier
		if ($lst){
			//si il y a un unique fichier
			if (count($lst)==1) {
				$ext = explode(".",$lst[0]);
				//si ce fichier a une extension
				if (count($ext)>1) {
					//retourne l'extension
					return $ext[count($ext)-1];
				}
			}else{
				$rst = -1;
				//echo "Retaille -> ATTENTION ->produit $idP$suffixe:  plusieurs vo correspondantes\n";
			}
		}else{
			$rst = -2;
			//echo "Retaille -> ATTENTION ->produit $idP$suffixe:  pas de vo \n";
		}
		return $rst;

}

function choisi_VO_ou_G($idP,$suffixe){
//Retourne 'vo' si la vo et la g sont la même image a des tailles différentes,
//Retourne 'g' si il y a une différence de proportion
//Retourne -1 si problème avec la vo
//Retourne -2 si problème avec la g

	global 	$SITE_NAME,$SITE_ID;

	$racine = "/home/dirind/www/$SITE_NAME/images_$SITE_ID";
	$r1 = getRapport("$racine/photo-vo/$idP$suffixe.".getExtensionVo($idP));
	$r2 = getRapport("$racine/photo-g/$idP$suffixe.jpg");
	if (($r1<0) && ($r2<0)){ //pas ou trop d'image vo ou g alors on fait une erreur
		return '-1';
	}elseif ($r1<0){ //pas ou trop d'image vo alors on utilise la g
		return 'g';
	}elseif ($r2<0){ //pas ou trop d'image g alors on utilise la vo
		return 'vo';
	}else{
		$r = ($r1/$r2);
		$marge = 0.01;

		// si il y a une différence de rapport
		if  ( $r<(1+$marge) && $r>(1-$marge) ){
			return 'vo';
		}else{
			return 'g';
		}
	}
}


function getRapport($url){
//retourne width / height de l'image à l'url passée en parametre

	$rapport = '-1';
	if (file_exists($url)){
		$cmd = "/usr/bin/convert $url JPG: | identify -format '%wx%h' - 2> /dev/null";
		$output = array();
		$err;
		$regs = array();
		exec($cmd,$output,$err);
		if( !$err ) {
			if( preg_match("/([0-9]+)x([0-9]+)/",$output[0],$regs) ){
				$w = $regs[1];
				$h = $regs[2];
				$rapport = ($w/$h);
			}
		}
	}
	return $rapport;
}

?>
