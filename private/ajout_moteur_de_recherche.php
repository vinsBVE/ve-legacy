<?php
if( !$SITE_ID && $argv[1] ){
	$SITE_ID = $argv[1];
}
if( !$SITE_NAME && $argv[2] ){
	$SITE_NAME = $argv[2];
}
if( !$id && $argv[3] ){
	$id = $argv[3];
}
if( !$signature && $argv[4] ){
	$signature = $argv[4];
}
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
echo "<pre>\n";
if( $id && $signature ) {
	$matches = array();
	preg_match('/^(.+)? - ([0-9]{1,3}(?:\.[0-9]{1,3}){1,3})?$/', rawurldecode($signature), $matches);
	$ipLong = isset($matches[2]) ? sprintf('%u', ip2long($matches[2])) : 0;
	$ua = isset($matches[1]) ? $matches[1] : '';
	$q = 'INSERT IGNORE INTO Visiteur (ID, Prenom) VALUES ('.$id.',"Moteur de recherche")';
	$query = 'INSERT IGNORE INTO VisitorInformation (IDV, VisInfIp, VisInfUserAgent) VALUES ('.$id.', '.$ipLong.', "'.addslashes($ua).'")';
	echo $q."\n".$query;
	$r = mysql_load_balanced_query($q);
	mysql_load_balanced_query($query);
	if( $r && (mysql_affected_rows()==1) ){
		$phpExecPath = "/home/dirind/www/".$SITE_NAME."/private/";
		$cmd = "php -q -f ".$phpExecPath."gen_moteurs_de_recherche.php ".$SITE_ID." ".$SITE_NAME ;
		echo $cmd . "\n";
        if(PHPExec::isValidAbsolutePath($phpExecPath)){
			PHPExec::run($cmd);
		}
		else{
			PHPExec::notifyValidationError();
		}
	}
	else{
		echo "Le moteur est deja dans la base Visiteur\n";
	}
}
else{
	echo "Pas d'id, ni de signature...\n";
}
echo "</pre>\n";
?>