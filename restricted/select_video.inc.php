<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

function supprimerFichierVideo($video){
	global $SITE_ID, $SITE_NAME;
	//determination d'un nom libre:
	$cpt='';
	$urlBase = "/home/dirind/www/".$SITE_NAME."/video_".$SITE_ID."/";
	if(file_exists($urlBase."video-vo/$video.deleted")){
		$cpt=2;
		while(file_exists($urlBase."video-vo/$video.deleted.$cpt")) $cpt++;
	}
	$cpt = ($cpt=='') ? ('') : ('.'.$cpt);
	$cmd = "mv ".$urlBase."video-vo/".$video." ".$urlBase."video-vo/$video.deleted".$cpt;
	if(PHPExec::isValidAbsolutePath($urlBase)){
		PHPExec::run($cmd);
	}
	else{
		PHPExec::notifyValidationError();
	}
}

function getAutresExtensions($id, $ext){
	global $SITE_ID;
	$cmd = "ls ../video_$SITE_ID/video-vo/$id.*";
	//Save into PHPExec, then run command.  Send mail for errors.
	if(PHPExec::isValidID($id)){
		PHPExec::run($cmd, $out);
	}
	else{
		PHPExec::notifyValidationError();
	}
	$ret = array();
	foreach($out as $o) {
		if (mb_strpos($o, 'deleted', 0, PROJECT_CHARSET) !== true) {
			$extemp = getExt($o);
			if ($extemp!=$ext) $ret[] = $extemp;
		}
	}
	return $ret;
}

function getExt($url){
	$tmp = explode('.',$url);
	return array_pop($tmp);
}

function humanReadableFileSize($o){
	$base = array('Go'=>(1024*1024*1024), 'Mo'=>(1024*1024),'Ko'=>1024, 'octets'=>1);
	foreach($base as $lib=>$nb){
		if ($o>$nb) return round($o/$nb).$lib;
	}
	return "0 $lib";
}
?>