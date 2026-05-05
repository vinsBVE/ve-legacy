<?php
/**
 * file: LogManager.conf.php
 * Fichier de configuration de notre class LogManager
 * 	- Les emails en cas de souci
 * 	- le repertoire du fichier de log
 *
 * Auteur:
 *	 Ordano Christophe aka (nosoucy) version 1.0 (05/08/2004)
 *
 * Note OCL 13.03.2008: Les paramètres de ce fichier ne sont utilisés que
 * s'il n'y a pas de fichier de configuration XML. Voir le fichier ../etc/LogManager.xml
 */

/**
 * Paramètres emails
 */

/* pour utilisation en ligne de commande */
//if(!$_SERVER["ENVIRONNEMENT_PATH"])
//	$_SERVER["ENVIRONNEMENT_PATH"] = dirName( __FILE__ ) . "/../../..";
//
//if(!$_SERVER["ENVIRONNEMENT"]) {
//	$tab = explode("/", $_SERVER["ENVIRONNEMENT_PATH"]);
//	$_SERVER["ENVIRONNEMENT"] = $tab[3];
//	if($_SERVER["ENVIRONNEMENT"] == "lib") {
//		$_SERVER["ENVIRONNEMENT"] = "prod";
//	}
//}
/* ------------------------------------- */

/**
* 1. Cherche a analyser le fichier XML
* 2. si pas de fichier XML utilise les variables définies dans ce script pour la configuration
*/
// $path = "C:\Program Files\EasyPHP 2.0b1\www\PopFactory\pear";
//set_include_path(get_include_path() . PATH_SEPARATOR . $path);
$_SERVER["ENVIRONNEMENT_PATH"] = "/home/dirind/www/".Application::getSiteName()."/lib/LogManager";
$_SERVER["ENVIRONNEMENT"] = Application::getSiteName();

// Recherche d'un fichier de configuration xml existant
if(!is_null(Application::getSiteId())){
    if ( isset($_SERVER["ENVIRONNEMENT_PATH"])  ) {
      $xmlFile = $_SERVER["ENVIRONNEMENT_PATH"]  . "/etc/LogManager_".Application::getSiteId().".xml";
    }
    else{
      $xmlFile = dirName( __FILE__ ) . "/../../../etc/LogManager_".Application::getSiteId().".xml";
    }
    $root = simplexml_load_file($xmlFile);
}


// On ne charge les settings par défaut que si on n'a pas trouvé
// de fichier de configuration xml valide.
if ( FALSE === $root || is_null(Application::getSiteId())) {
    /**
    * Titre du mail envoyé
    */
    $GLOBALS['TITRE_MAIL'] 			      = "ALERTES LOG MANAGER - ".Application::getSiteId();

    /**
    * From du mail envoyé
    */
    $GLOBALS['FROM']       			      = "logManager@".make_fin_url();

    /**
    * definit les adresses mail a qui envoyer les messages de log selon le niveau
    * possibilité d'envoyer un mail d'un niveau à plusieurs contacts
    */
    $GLOBALS['lOGMANAGER_DEFAULT_EMAILS'] = array
    (
        "LOG"   => array
        (
                "0" => "technical-debug@directindustry.com"
        ),
        // @popmodif OCL 16.11.2007 Utilisation du niveau debug
        // pour loguer des retours de google sur url 410 dans traitement global.
        "DEBUG"   => array
        (
                "0" => "technical-debug@directindustry.com",
        ),
        "WARNING" => array
        (
                "0" => "technical-debug@directindustry.com"
        ),
        "ERROR" => array
        (
                "0" => "technical-debug@directindustry.com"
        ),
        "FATAL" => array
        (
                "0" => "technical-debug@directindustry.com"
        ),
        "SELF_REDIRECT" => array
        (
                "0" => "technical-debug@directindustry.com"
        )
    );

    /**
    * délai d'envoi des mails selon le niveau
    * exprim en minutes
    */
    $GLOBALS['lOGMANAGER_DELAY2SEND_EMAILS'] = array
    (
        "LOG"		=> 720,
        "DEBUG"		=> 100,
        "WARNING"	=> 10,
        "ERROR"		=> 5,
        "FATAL"		=> 1,
        "SELF_REDIRECT" => 10
    );

    /**
     *  l'url pour notre fichier de log qui contiendra tout
     */
    $GLOBALS['LOGMANAGER_LOG_DIR'] = Application::getLogPath()."/LogManager/log/commun";
    $GLOBALS['LOGMANAGER_LOGDELAY_DIR'] = Application::getLogPath()."/LogManager/delay/commun";
    $GLOBALS['LOGMANAGER_NBMSG_ZIP'] = 100;
}
else
{
    $GLOBALS['TITRE_MAIL'] = $root->www->titre_mail[0] . " - " . Application::getSiteId();
    $GLOBALS['FROM']       = $root->www->from[0];

    $destinataire_email    = array();
    foreach ($root->www->destinataire_email->children() as $key => $value){
      if(is_array($value)) {
        $destinataire_email[$key] = $value;
      }
      else {
        $destinataire_email[$key] = array($value);
      }
    }
    $GLOBALS['lOGMANAGER_DEFAULT_EMAILS'] = $destinataire_email;

    $delay2send_email = array();
    if($root->www->delay2send_email->count() > 0) {
        foreach ($root->www->delay2send_email->children() as $key => $value)
        {
            $delay2send_email[$key] = ($value < 1 ? 1 : $value);
        }
    }
    $GLOBALS['lOGMANAGER_DELAY2SEND_EMAILS'] = $delay2send_email;

    $GLOBALS['LOGMANAGER_LOG_DIR']        = $root->www->log_dir[0];

    $delayDir = isset($root->www->logdelay_dir[0]) ? $root->www->logdelay_dir[0] : "/tmp" ;
    $GLOBALS['LOGMANAGER_LOGDELAY_DIR']   = $delayDir;

    $nbMsgZIP = isset($root->www->nbmsg_zip[0]) ? $root->www->nbmsg_zip[0] : 100;
    $GLOBALS['LOGMANAGER_NBMSG_ZIP'] = $nbMsgZIP;
}

/**
 * Paramètres du mail d'envoi
 */
$GLOBALS['LOGO']              = "https://".make_url_site("En","IMG")."/images_".Application::getSiteId()."/2ai/logo-about.gif";
$GLOBALS['CONTENT_TYPE_LOGO'] = "image/gif";
$GLOBALS['MAIL_HTML']    	  = '
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="content-type" content="text/html;charset=utf-8">
        <title>Mail log</title>
    </head>
    <body bgcolor="#ffffff">
        <p><img src="https://'.make_url_site("En","IMG").'/images_'.Application::getSiteId().'/2ai/logo-about.gif" alt="" border="0"></p>
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td>
                    §§messageHtml§§
                </td>
            </tr>
            <tr>
                <td>
                    <hr size="1">
                </td>
            </tr>
            <tr>
                <td>
                    <span class="mention">LogManager - "Laissez vous consommer par l\'information"</span>
                </td>
            </tr>
        </table>
    </body>
</html>';
?>
