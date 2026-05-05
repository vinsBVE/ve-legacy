<?php
function getmicrotime(){
	list($usec, $sec) = explode(" ",microtime());
	return ((float)$usec + (float)$sec);
}
ini_set("max_execution_time","0");
if( FALSE === isset($SITE_ID) && TRUE === isset($argv[1]) ){
	$SITE_ID = $argv[1];
}
if( FALSE === isset($SITE_NAME) && TRUE === isset($argv[2]) ){
    $SITE_NAME = $argv[2];
}

// Définition de l'aide.
$help = <<< EOF
Usage: php VideoAddBot.php di www [8877,8878,8879]

EOF;
if (FALSE === isset($SITE_ID) || FALSE === isset($SITE_NAME)) {
    echo $help;
    die;
}

// Params facultatifs
if(TRUE === isset($argv[3])){
    $idVideo = explode(',', $argv[3]);
} else {
    $idVideo = FALSE;
}
if( FALSE === isset($ECHO) && TRUE === isset($argv[4])) {
	$ECHO = $argv[4];
} else {
    $ECHO = FALSE;
}

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");

$lock = new GestionLog();
$out = new GestionLog();
$out->init('VideoAddBot/VideoAddBot_'.date('Ymd').'.out', 'Daily', 'a+');
$err = new GestionLog();
$err->init('VideoAddBot/VideoAddBot_'.date('Ymd').'.err', 'Daily', 'a+');
$filePath = 'VideoAddBot.lock';
$fileFreq = 'Lock';

if( !file_exists($lock->generateFileFullPath($filePath, $fileFreq)) ){
	$lock->init($filePath, $fileFreq, 'w+');
	$lock->write(getmypid());
	/**********************************************************************************************************/
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
	if (FALSE !== $idVideo){
		//initialisation de la liste des videos à traiter
		$tabId = $idVideo;
	}
	else {
		//récupération de la liste d'id des video à traiter
		$tabId = traitementVideo::getListeIdATraiter();
	}


	$nbId = count($tabId);
	//log début du traitement
	if ($nbId>0){
		$out->write(date("H:i:s") . "\tDébut du traitment des ".$nbId." Video. (".round((getmicrotime()-$t0),3)." s)\n");
	}
	//traitement pour chaque video de la liste
	foreach($tabId as $id){
		$video = new traitementVideo($id, true);
		$out->write(date("H:i:s") . "\t"       );
        try {
			// On sauvegarde les metadonnées de la vo en base qui n'est pas prise en charge par ne nouveau BO produit.
			$video->toBDD();

			// Puis on lance la conversion de la VR.
            $ok = $video->saveVr(TRUE);

        } catch (Exception $e) {
            $ok = FALSE;

            // Envoi d'un mail pour signaler l'échec sur cette vidéo.
            $err->write(date("H:i:s") . "\tffmpeg a rencontré une erreur lors de l'encodage de la vidéo " . $id . ".\nElle sera retentée à la prochaine exécution.\n");
            require_once ('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to         = _SUPPORT_MAIL_;
            $subject    = 'Erreur : VideoAddBot_' . $SITE_ID . ' : Erreur ffmpeg pour la vidéo #' . $id;
            $html       = NULL;
            $text       = 'ffmpeg a rencontré une erreur lors de l\'encodage de la vidéo ' . $id . ".\nElle sera retentée à la prochaine exécution.\n";
            $moreheader = 'From:VideoAddBot@' . make_fin_url();
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
        }

		if($ok)
			$out->write("Video $id: Successfuly saved to FLV or MP4 \n");
		else
			$out->write("Video $id: Having Problem saved to FLV or MP4 \n");


		$video->saveThumbnail("00:00:10.00", false);
		flush();

	}
	if( !($nbId>0)){
		$out->write(date("H:i:s") . "\tlancement du script sans aucune video à traiter en base..."."\n");
	}
	if ($nbId>0){
		$out->write(date("H:i:s") . "\tFin du traitment des ".$nbId." Video. (".round((getmicrotime()-$t0),3)." s)\n\n");
	}

	unlink($lock->generateFileFullPath($filePath, $fileFreq));
}
else{
	$err->write(date("H:i:s") . "\tVideoAddBot deja lancé !\n");
	$r = exec("ps -hp `cat ".$lock->generateFileFullPath($filePath, $fileFreq)."` 2> /dev/null ");
	$out->write("\t Execution de ps -hp `cat ".$lock->generateFileFullPath($filePath, $fileFreq)."` 2> /dev/null ");
	$out->write("\t Retour: ".var_export($r, true));
	if( !$r ) {

        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'Erreur : VideoAddBot_' . $SITE_ID . '.lock... !!!';
        $html       = null;
        $text       = 'Il y a un fichier de lock qui contient un pid (' . exec('cat ' . $lock->generateFileFullPath($filePath, $fileFreq)) . ') qui est mort...' . "\n" . 'Je viens de supprimer le fichier ' . $lock->generateFileFullPath($filePath, $fileFreq) . "\n\n" . 'https://' . make_url_site() . '/private/tail.php?f=VideoAddBotLog/VideoAddBot_' . $SITE_ID . '_' . date('Ymd') . '.out' . "\n" . 'https://' . make_url_site() . '/private/tail.php?f=VideoAddBotLog/VideoAddBot_' . $SITE_ID . '_' . date('Ymd') . '.err' . "\n\n--\n" . date('Y-m-d H:i:s') . "\n";
        $moreheader = 'From:VideoAddBot@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
}

?>
