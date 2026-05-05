<?php
if( !$SITE_ID && $argv[1] ){
	$SITE_ID=$argv[1];
}
if( !$SITE_NAME && $argv[2] ){
	$SITE_NAME=$argv[2];
}
if( !$STARTSTOP && $argv[3] ){
	$STARTSTOP=$argv[3];
}
include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
include_once "/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php";
include_once "/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php";
function __start($type,$i=""){
	global $SITE_ID,$SITE_NAME;
	$tmpLog = new GestionLog();
	$out = array();	$err = "";
	$phpExecPath = "/home/dirind/www/".$SITE_NAME."/private/";
	$cmd = "php -d max_execution_time=0 -q -f ".$phpExecPath."find_broken_links_bot.php ".$SITE_ID." ".$SITE_NAME." ".$type." ".$i." > ".$tmpLog->generateFileFullPath('find_broken_links.'.$type.'.'.$i.'.txt', 'Weekly')."  &";
	//Save into PHPExec, then run command.  Send mail for errors.
	if(PHPExec::isValidAbsolutePath($phpExecPath)){
		PHPExec::run($cmd,$out,$err);
		echo "start(".$cmd.")\n";
	}
	else{
		PHPExec::notifyValidationError();
	}
}

function __stop($pid){
	if($pid){
		$out = array();	$err = "";
		$cmd = "kill -9 ".$pid." 2> /dev/null";
		echo "stop(".$cmd.")\n";
		PHPExec::run($cmd,$out,$err);
	}
}

function stop(){
	global $SITE_ID,$SITE_NAME;
	echo " -- STOP -- \n";
	$out = array();	$err = "";
	PHPExec::run('ps ax | grep "find_broken_links_bot.php '.$SITE_ID.'" | grep -v "grep" ',$out,$err);
	if(!$err){
		for($i=0;$i<count($out);$i++){
			$tmp = explode(" ",$out[$i]);
			$pid = $tmp[0];
			__stop($pid);
		}
	}
	echo " -- FIN STOP -- \n";
}

function start(){
	echo " -- START -- \n";
	$pids = array();
	for($i=0;$i<10;$i++){
		$pids[] = __start("Societe",$i);
		$pids[] = __start("ProdDetail",$i);
        $pids[] = __start("LienSalon", $i);
        $pids[] = __start("LienAnnonce", $i);
	}
    $pids[] = __start("ImageSalon");
	$pids[] = __start("ImagePart");
	$pids[] = __start("ImageProd");
	$pids[] = __start("ImageSoc");
	$pids[] = __start("ImagePub");
	echo " -- FIN START -- \n";
}

switch($STARTSTOP){
	case "start": 	start();		break;
	case "stop":	stop();			break;
	case "restart":	stop();start();	break;
	default : echo "start/stop/restart attendus\n"; break;
}

/**
 * Ticket #3490:
 *
 *  Ajout de la détection des liens cassés dans les etiquettes.
 *  A la base on ne voulais pas le mettre dans le cron et laisser un bouton dans le script fin_broken_links_etiquette.php
 *  maios ça plaisait pas donc on le mets après la détection des liens cassés.
 */
$phpExecPath = "/home/dirind/www/".$SITE_NAME."/private/";
$cmd = "php -d max_execution_time=0 -q -f ".$phpExecPath."find_broken_links_etiquette_cron.php ".$SITE_ID." ".$SITE_NAME;
if(PHPExec::isValidAbsolutePath($phpExecPath)){
	PHPExec::run($cmd);
} else {
	PHPExec::notifyValidationError();
}

?>
