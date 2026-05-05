<?php
ob_start();
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
$titre = "RAPPORT D'ERREUR " . make_url_site($l) . " / ". date("Y-m-d H:i:s");
echo $titre . "\n" . str_repeat("=", mb_strlen($titre, PROJECT_CHARSET))."\n\n\n";

$summary = $SITE_ID." / ". make_fin_url() ."\n\n";
$summary .= "HTTP_HOST = " . Application::getServerValue('HTTP_HOST') . "\n";
$summary .= "REQUEST_URI = " . $_SERVER['REQUEST_URI'] . "\n";
$summary .= "HTTP_REFERER = " . $_SERVER['HTTP_REFERER'] . "\n";
$summary .= "script TG = " . Application::getScriptPath() . "\n";
$summary .= "cache TG = " . Application::getPage()->getLowerCacheFileName(). "\n";
$summary .= "fichier trouve cache TG = " .Application::getPage()->getUpperCacheFilePath(). "\n";

if( $_POST ) {
	echo "POST\n".str_repeat("-",30)."\n";
	print_r($_POST);
	$summary .= "POST = Oui\n";
	$summary .= var_export($_POST,true)."\n";
}
else{
	echo "PAS DE VARIABLE POST\n".str_repeat("-",30)."\n";
	$summary .= "POST = Non\n";
}
echo "\n\n";

if( $_GET ) {
	echo "GET\n".str_repeat("-",30)."\n";
	print_r($_GET);
	$summary .= "GET = Oui\n";
	$summary .= var_export($_GET,true)."\n";
}
else{
	echo "PAS DE VARIABLE GET\n".str_repeat("-",30)."\n";
	$summary .= "GET = Non\n";
}
echo "\n\n";

if( $_COOKIE ) {
	echo "COOKIE\n".str_repeat("-",30)."\n";
	print_r($_COOKIE);
	$summary .= "COOKIE = Oui\n";
	$summary .= var_export($_COOKIE,true)."\n";
}
else{
	echo "PAS DE VARIABLE COOKIE\n".str_repeat("-",30)."\n";
	$summary .= "COOKIE = Non\n";
}
echo "\n\n";

if( $__VISITEUR__->IDV ) {
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/secure_cookie.fun.php");
	$IDV_clair = is_encoded($__VISITEUR__->IDV) ? idv_decode($__VISITEUR__->IDV) : $__VISITEUR__->IDV;
	echo "IDV = ".$IDV_clair."\n";
	$summary .= "IDV(class visiteur) = ".$IDV_clair."\n";
	$q = "select * from Visiteur where ID = '".$IDV_clair."'";
	$r = mysql_load_balanced_query($q);
	if( $r && $d = mysql_fetch_assoc($r) ){
		echo "INFO CLASS VISITEUR\n".str_repeat("-",30)."\n";
		print_r($d);
		echo "\n\n";
		$summary .= "VISITEUR = Oui\n";
	}
	else{
		echo "AUCUNE INFO VISITEUR\n".str_repeat("-",30)."\n";
		$summary .= "VISITEUR = Non\n";
	}

	$IDV_clair = is_encoded($IDV) ? idv_decode($IDV) : $IDV;
	echo "IDV = ".$IDV_clair."\n";
	$summary .= "IDV(cookie) = ".$IDV_clair."\n";
	$q = "select * from Visiteur where ID = '".$IDV_clair."'";
	$r = mysql_load_balanced_query($q);
	if( $r && $d = mysql_fetch_assoc($r) ){
		echo "INFO COOKIE VISITEUR\n".str_repeat("-",30)."\n";
		print_r($d);
		echo "\n\n";
		$summary .= "VISITEUR = Oui\n";
	}
	else{
		echo "AUCUNE INFO VISITEUR\n".str_repeat("-",30)."\n";
		$summary .= "VISITEUR = Non\n";
	}

	$q = "select * from AboOnLine where Visiteur = '".$IDV_clair."'";
	$r = mysql_load_balanced_query($q);
	if( $r && $d = mysql_fetch_assoc($r) ){
		echo "INFO ABONNEMENT\n".str_repeat("-",30)."\n";
		print_r($d);
		echo "\n\n";
		$summary .= "ABONNEMENT = Oui\n";
	}
	else{
		echo "AUCUN ABONNEMENT\n";
		$summary .= "ABONNEMENT = Non\n";
	}

	$q = "select * from Histo where IDVisiteur = '".$IDV_clair."'";
	$r = mysql_load_balanced_query($q);
	if( $r && $d = mysql_fetch_assoc($r) ){
		echo "INFO HISTO\n".str_repeat("-",30)."\n";
		print_r($d);
		echo "\n\n";
		$summary .= "HISTO = Oui\n";
	}
	else{
		echo "AUCUN HISTO DANS LE MOIS COURANT\n".str_repeat("-",30)."\n";
		$summary .= "HISTO = Non\n";
	}

}
else{
	echo "PAS D'IDV\n".str_repeat("-",30)."\n";
}
echo "\n\n";

if( $_SERVER ) {
	echo "SERVER\n".str_repeat("-",30)."\n";
	print_r($_SERVER);
	$summary .= "SERVER = Oui\n";
}
else{
	echo "PAS DE VARIABLE SERVER\n".str_repeat("-",30)."\n";
	$summary .= "SERVER = Non\n";
}
echo "\n\n";

echo "\n--\n";
$summary .= "\n".date("Y-m-d H:i:s")."\n";
echo date("Y-m-d H:i:s") . "\n";

$str = ob_get_contents();
ob_end_clean();

$tmpfname = tempnam("", "LOG_".$SITE_ID."_".date("YmdHis")."_");
$str = str_replace("\n","\r\n",$str);
$fp = fopen($tmpfname, "w");
fwrite($fp, $str);
fclose($fp);

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
mail_htmltxt("technical@". make_fin_url(),"Rapport d'erreur ". make_fin_url() ." / " . date("Y-m-d H:i:s"),"",$summary,"From:error@".make_fin_url(),"TXT",array($tmpfname=>"text/plain"));

unlink($tmpfname);

?>

<html>
<head><title>Technical problem...</title></head>
<body>
<center>
<br><br>
<img src='/images_<?=$SITE_ID?>/2ai/roul-anime-b.gif' alt=''><img src='/images_<?=$SITE_ID?>/2ai/logo-di-b.gif' alt=''><br>
<img src='/images_<?=$SITE_ID?>/2ai/tgin-s-b-En.gif' alt=''><br><br><br><br>

<font face='arial,helvetica,sans-serif' size=3 color='#FF0000'>This page has encountered a technical problem.  Use the link below to return to the previous page<br><br><a href='javascript:history.back()' style='color:#FF0000'>Back</a></font>
</center>
</body>
</html>
