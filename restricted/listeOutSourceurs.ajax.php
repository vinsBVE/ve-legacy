<?php
/**
 * Script appelé en AJAX par la fonction javascript enregistreOutsourceur() (listeOutSourceurs.js)
 */
if ($idOutsourceur=='aucun'){
   	$req = "DELETE FROM AssoAnnonceursSignatureVE WHERE idAnnonceurs=".$refFiche.";";
   	$res = mysql_load_balanced_query($req);
   	if($res) echo '#FFFFFF';
}
else{
   	$req = "REPLACE INTO AssoAnnonceursSignatureVE (idAnnonceurs, IdSignatureVE) VALUES (".$refFiche.", '".$idOutsourceur."');";
   	$res = mysql_load_balanced_query($req);
    $message  ='===================='.date('Y/m/d H:i:s') .'============================'."\n";
    $message .=' Modif AssoAnnonceursSignatureVE ajax'."\n";
    $message .=' Pour la fiche : '.$refFiche. ' et outsourceur '.$idOutsourceur."\n";
    $message .= 'USER : '.$_COOKIE['USER']. "\n";
    $message .= 'VE_USER : '.$_COOKIE['VE_USER']. "\n";
    $message .= 'AGENT : '.$_SERVER['HTTP_USER_AGENT']."\n";;
    $message .= 'IP :'. $_SERVER['SERVER_ADDR']."\n";
    $message .= 'URI : '.$_SERVER['HTTP_HOST']."\n";
    $message .='========================================================================'."\n";
    logMessage($message);
   	if($res) echo '#008000';
}

function logMessage( $message ) {
		    $logFilepath = '/home/dirind/www/logs/';
		    $logFilepath .= Application::getSiteId();
		    $logFilepath .= '/www/listeOutsourceur.log';

		    $logMessage = $message . "\n";

		    if(file_exists($logFilepath)){
		        $mode = 'a';
		    }
		    else{
		        $mode = 'w';
		    }
		    $lf = fopen($logFilepath, $mode);
		    fwrite($lf, $logMessage);
		    fclose($lf);
}
?>
