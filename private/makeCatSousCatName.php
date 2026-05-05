<?php
if( FALSE === isset($HOSTNAME)) {
	if(is_file("/etc/hostname")){
		$tmp = file("/etc/hostname");
		$HOSTNAME = trim($tmp[0]);
	}
}
if(FALSE === isset($HOSTNAME)) {
	$HOSTNAME = trim(exec("hostname"));
}

if (FALSE === isset($HOSTNAME)) {
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = _SUPPORT_MAIL_;
    $subject    = 'DEBUG::makeProduit ! HOSTNAME non défini !!!';
    $html       = null;
    $text       = date('Y-m-d H:i:s');
    $moreheader = null;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	die("");
}

if(FALSE === isset($SITE_ID))
	$SITE_ID = $argv[1];
if(FALSE === isset($SITE_NAME))
	$SITE_NAME = $argv[2];
if(FALSE === isset($CONTEXT))
	$CONTEXT = ($argv[3]?$argv[3]:"");
include("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");

$langues = array("Fr","En","Es","De","It");
for($j=0;$j<count($langues);$j++){
    $contenu = array();
    $valide = true;

	$langue = $langues[$j];
	$lowerLangue = mb_strtolower($langue, PROJECT_CHARSET);

	/**
	 * construction du contenu du fichier de cache
	 * 1. nom des categories
	 * 2. nom de sous-cat
	 * 3. liaison cat - souscat
	 */
	$q = "select ID, Cat".$langue.", Cat".$langue."Sing from Cat";
	$r = mysql_load_balanced_query($q,"www");

	$valide = $valide && $r;
	while($r && $d = mysql_fetch_assoc($r) ){
	    $contenu[] = '$cache_cat["'.$langue.'"]["'.$d["ID"].'"] = \''.addslashes($d["Cat$langue"]) . "'; \n";
	    $contenuSing[] = '$cache_cat_sing["'.$langue.'"]["'.$d["ID"].'"] = \''.addslashes($d["Cat".$langue."Sing"]) . "'; \n";
	}

	$q = "select ID, SubCat".$langue.", SubCat".$langue."Sing from SousCat";
	$r = mysql_load_balanced_query($q,"www");
	$valide = $valide && $r;

    while($r && $d = mysql_fetch_array($r) ){
		$contenu[] = '$cache_souscat["'.$langue.'"]["'.$d["ID"].'"] = \''.addslashes($d["SubCat$langue"]) . "'; \n";
		$contenuSing[] = '$cache_souscat_sing["'.$langue.'"]["'.$d["ID"].'"] = \''.addslashes($d["SubCat".$langue."Sing"]) . "'; \n";
	}

	$q = "SELECT RefCat, RefSousCat FROM LienCatSousCat ORDER BY RefCat DESC";
	$r = mysql_load_balanced_query($q,"www");
	$valide = $valide && $r;

    while($r && $d = mysql_fetch_array($r) ){
		$contenu[] = '$cache_catsouscat["'.$langue.'"]["'.$d["RefSousCat"].'"] = \''.$d["RefCat"] . "'; \n";
	}

	/**
	 * si toutes les requetes se sont bien passées
	 * on ecrit dans le fichier de cache
	 */
	if($valide){
	        $fichier_cache = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/cat_souscat_".$lowerLangue.".inc.php";
	        $fichier_cache_sing = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/cat_souscat_sing_".$lowerLangue.".inc.php";

	    ecrireFichierCacheCat($contenu,$fichier_cache);
	    ecrireFichierCacheCat($contenuSing,$fichier_cache_sing);
	}
}


function ecrireFichierCacheCat($contenu,$fichier_cache){
    $fp = fopen($fichier_cache, "w+");
	fputs($fp,"<?\n");

    foreach($contenu as $ligne){
        fputs($fp,$ligne);
    }

	fputs($fp,"?>\n");
	fclose($fp);
	chmod($fichier_cache,0666);
}
?>
