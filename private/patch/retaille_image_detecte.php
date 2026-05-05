<?PHP
/*
 * 			Detecte les photos trop petites
 *
 *
 *			php -q -f /home/dirind/www/www/private/patch/retaille_image_detecte.php ne www [g]
 */








//initialisations
////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$SITE_ID && !$SITE_NAME ) die("Aucun site spécifié ...");
if(isset($argv[1]) ) {
  include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

$repertoires_de_base = array();
if( $argv[3] ) {
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-".$argv[3]."/";
}else{
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-g/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-m2/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-m/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-p/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-pp/";
}

$infoTaille= array();
$infoTaille['g'] = 300;
$infoTaille['m'] = 300;
$infoTaille['m'] = 200;
$infoTaille['p'] = 150;
$infoTaille['pp'] = 80;





// code
////////////////////////////////////////////////////////////////////////////////////////////////////////////

foreach($repertoires_de_base as $repertoire_de_base) {
	echo "\n\n$repertoire_de_base\n-------------------------------------------------\nDetection en cours\n";
	$photos = arboToArray("$repertoire_de_base",'',"(.*)",'',false);
}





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



function arboToArray($base, $rep, $intersect = "(.*)", $ssrep='', $recursif = true, $arbo=array()) {
//parcours récursif de l'arborescence
//$base doit être de la forme /a/b/c/
//$rep doit être de la forme d/e/f/

	global 	$SITE_NAME,$SITE_ID,$infoTaille;

	if( $dir = opendir($base.$rep) ) {
		$cpt = 0;
		while( FALSE !== ($fich = readdir($dir)) ) {
			if ($fich != "." && $fich != ".." && preg_match("/" . $intersect . "/",$fich) ) {
				$chemin = "$rep$fich";
				if ( is_dir($base.$chemin) ) {
					if ($recursif) $arbo = arboToArray($base, $chemin.'/', $intersect, ($ssrep==''?$fich:$ssrep.$fich), true, $arbo);
				}else{

					if (($cpt%4)==0) {
						$cpt = 0;
						$char = "\x0D";
					}else{
						$char = ".";
					}
					$cpt++;
					echo $char; flush();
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
						echo "\n$urlPhoto ($x,$y) !!!\n";
					}
				}
			}
		}
	}
	return $arbo;
}

function getID($url){
	$morceaux = explode('/',$url);
	$nb = count($morceaux);
	if ($nb>1){
		$fichier = $morceaux[$nb-1];
		$pos = mb_strpos($fichier, 'ModifClient', 0, PROJECT_CHARSET);
		if ($pos!==false) return mb_substr($fichier, 0, $pos, PROJECT_CHARSET);
		$pos = mb_strpos($fichier, 'Modif', 0, PROJECT_CHARSET);
		if ($pos!==false) return mb_substr($fichier, 0, $pos, PROJECT_CHARSET);
		$pos = mb_strpos($fichier, '.', 0, PROJECT_CHARSET);
		if ($pos!==false) return mb_substr($fichier, 0, $pos, PROJECT_CHARSET);
	}
	return false;

}

function getSuffixe($url){
	$morceaux = explode('/',$url);
	$nb = count($morceaux);
	if ($nb>1){
		$fichier = $morceaux[$nb-1];
		$pos = mb_strpos($fichier, 'ModifClient', 0, PROJECT_CHARSET);
		if ($pos!==false) return "ModifClient";
		$pos = mb_strpos($fichier, 'Modif', 0, PROJECT_CHARSET);
		if ($pos!==false) return "Modif";
		$pos = mb_strpos($fichier, '.', 0, PROJECT_CHARSET);
		if ($pos!==false) return "";
	}
	return false;

}


function getTaille($url){
	$pos = mb_strpos($url, 'photo-pp', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'pp';
	$pos = mb_strpos($url, 'photo-p', 0, PROJECT_CHARSET);
	if ($pos!==false) return 'p';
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

	/*
	note

	Escape sequences

	Characters may be specified using a escape sequences syntax much like that used in C and Perl: "\n'' matches a newline, "\t'' a tab, etc. More generally, \xnn, where nn is a string of hexadecimal digits, matches the character whose ASCII value is nn. If you need wide (Unicode) character code, you can use '\x{nnnn}', where 'nnnn' - one or more hexadecimal digits.

	\xnn char with hex code nn
	\x{nnnn} char with hex code nnnn (one byte for plain text and two bytes for Unicode)
	\t tab (HT/TAB), same as \x09
	\n newline (NL), same as \x0a
	\r car.return (CR), same as \x0d
	\f form feed (FF), same as \x0c
	\a alarm (bell) (BEL), same as \x07
	\e escape (ESC), same as \x1b
	*/


?>
