<?php

/**
 * configuration de la couche d'abstraction BDD
 * @addtotheme : abstractBDD
 * genere le fichier de config xdml utile a la couche d'abstraction
 * a lancer apres toute modif dans le fichier genereConfig.inc.php
 * sinon les modifications ne seront pas prises en compte
 *
 * lancement : php -q -f /home/dirind/www/www/lib/AbstractBDD/genereConfig.php di www
 *
 * Attention le repertoire de destination de création des fichiers est un lien symbolique,
 * il pointe TOUJOURS vers la prod.
 * Ajouter un 3eme para pour pointer vers le dossier Daily de vos environement de dev.
 * 3eme param DEBUG (pour faire classique)
 */

//pour lancement en ligne de commande (tache cron)
$DEBUG = false;
if(!isset($SITE_ID) || !$SITE_ID){
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];

    if(isset($argv[3]) && ($argv[3] == 'DEBUG')) {
    	$DEBUG = true;
    	include_once '/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php';
    }

    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

include_once "/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/genereConfig.inc.php";
include_once "/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/genereConfigFile.class.php";
include_once "/home/dirind/www/".$SITE_NAME."/restricted/libFun.inc.php";

$debut = time();

$objGenereConf = new genereConfigFile();

//affecte le fichier XML
$fileXML = "/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/configBase_".$SITE_ID;
if($DEBUG) {
	$log = new GestionLog();
	$fileXML = dirname($log->generateFileFullPath('GenereCinfig/none.txt', 'Daily'));
}

/* @var $fileManager FileManager */
$fileManager = Application::getIocComponent("FileManager");
if (FALSE === $fileManager->isDir($fileXML)) {
    $fileManager->mkdir($fileXML, FileRightsEnum::FOLDER_MODE);
    $fileManager->chown($fileXML, FileRightsEnum::USER_NAME);
    $fileManager->chgrp($fileXML, FileRightsEnum::USER_GROUP);
}

$objGenereConf->setFileConf($fileXML);

//affecte le tableua de configuration
$objGenereConf->setTableauConfig($tabConfig);


//genere le fichier de conficguration
$retour = $objGenereConf->genereConfig();

$fin = time();

$duree = $fin - $debut;
$dureeMin = ceil($duree / 60);
if($dureeMin < 1){
    $dureeMin = 1;
}

//on supprime les vieux fichiers
// désactivé temporairement pour voir si le fait qu'il y ait des fichiers non générés a un rapport avec cette commande.
//$retourFind = findOldFile($dureeMin,$fileXML."/",true);

if(empty($retour)){
	echo "configuration réussie";
}
else{
    echo $message = "une erreur s'est produite lors de la generation de la configuration de la couche d'abstraction
Ecriture échouée pour ".implode(', ', array_keys($retour));

            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to         = _SUPPORT_MAIL_;
            $subject    = 'Certain fichiers n\'ont pas été créés';
            $html       = null;
            $txt        = $message;
            $moreheader = 'To: ' . _SUPPORT_MAIL_ . "\r\n" . 'From: genereConfig <' . _SUPPORT_MAIL_ . '>';
            $format     = 'TXT';
            mail_htmltxt($to, $sujet, $html, $txt, $moreheader, $format);
}

?>
