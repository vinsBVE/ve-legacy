<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
header("Content-Type: image/jpeg");
$f = strtotime("now -1 month");
$img = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/2ai/stat/".$type.date("Ym",$f).".png";
if( !file_exists($img) ){
	$phpExecPath = "/home/dirind/www/$SITE_NAME/scripts/";
	if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidLanguage($l)){
	    if(strstr($type,'nb_vis')){
	    	PHPExec::run("php -q -f ".$phpExecPath."gen_stat_png.php $SITE_ID $SITE_NAME $l 'nb_vis'");
	    }
	    if(strstr($type,'repart_serv')){
	    	PHPExec::run("php -q -f ".$phpExecPath."gen_stat_png.php $SITE_ID $SITE_NAME $l 'repart_serv'");
	    }
	    if(strstr($type,'repart_geo')){
	        PHPExec::run("php -q -f ".$phpExecPath."gen_stat_png.php $SITE_ID $SITE_NAME $l 'repart_geo'");
	    }
	}
	else{
		PHPExec::notifyValidationError();
	}
}
readfile($img);
die("");
?>