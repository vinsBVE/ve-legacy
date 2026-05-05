<?php
// Configuration newrelic par application
if (extension_loaded('newrelic')) {
  newrelic_set_appname('bo-legacy');
}

/**
 * @theme
 * script de gestion des redirection + stats + cache
 * ce script est appelé par toutes les urls du site... il s'occupe de
 *  - rediriger vers le bon script
 *  - gerer les stats
 *  - gerer le cache
 *  - rediriger les url .com.mx, .co.uk et .us
 *
 * 3. on met a plat toutes les variables recues en get, en post, en cookie... elles sont ensuite utilisées directement
 * 1. on défini toutes les varaiables php.ini nécessaires
 * 2. on determine quel script doit etre appelé ... en utilisant un tableau de correspondance entre une regexp et une clé
 * 4. on gere tous les includes "communs" a tous les scripts
 * 5. on inclue le script utile
 * 6. on gère les stats de visite et d'histo
 */
require_once '../scripts/traitement_global/Application.class.php';

// On tente de charger l'IoC de ve_ng
try{
    IOCManager::initialize();
    WebContextManagerImpl::initialize(TRUE);
}catch(Exception $e){
    //Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
    require_once Application::getPathBeginning().'/scripts/mail_multipart.fun.php';
    $to         = 'dev-error-prod@virtual-expo.com';
    $subject    = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
    $html       = null;
    $text       = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans private/TraitementGlobal.php (IOCManager et ContextManager) :\n
    	Exception reçue : ".$e->getMessage()."\n
    	StackTrace : ".$e->getTraceAsString();
    $moreheader = NULL;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}

require_once Application::getPathBeginning().'/restricted/BackOffice/BackOffice.class.php';
$NoteDebug = Application::getNoteDebug();

//CAT20081113 ticket#3015 oui je touche à $_SERVER et $_GET mais si c'est utilisé plus bas, c'est mieux je crois
//en gros je remplace (...)&amp;s=25881(...)   OU   (...)&&amp;s=25881(...)   PAR   (...)&s=25881(...) dans le REQUEST_URI
//mais aussi et si besoin les "&amp;s" en "s" dans le $_GET
if(preg_match("/.*\/(r|restricted|p|private)\/.*/", $_SERVER['REQUEST_URI'])){
	$_SERVER['REQUEST_URI'] = preg_replace('/\&{1,2}amp;/', '&', $_SERVER['REQUEST_URI']);
	foreach ($_GET as $nom_var => $val_var) {
		if(mb_strpos($nom_var, 'amp;', 0, PROJECT_CHARSET)!==false){
			$correction = preg_replace('/amp;/', '', $nom_var);
			$_GET[$correction] = $val_var;
			unset($_GET[$nom_var]);
		}
	}
	// restricted and private do not use cache at all, we must set headers before anything is stored in buffer
	// or sent to the browser. After this we dont care.
	header('Expires: '.gmdate(DateTime::RFC2822, 0));
	header('Last-Modified: '.gmdate(DateTime::RFC2822));
	header('Cache-Control: no-store, no-cache, must-revalidate');
 	header('Cache-Control: post-check=0, pre-check=0', false);
 	header('Pragma: no-cache');
}

//calcul du temps de chargement de la page
//inclus la fonction microtime_float() utilisable partout
ob_start();
include_once('../scripts/time_func.php');
$time_start = microtime_float();
$timeDebutScript = time();
// removing scripts and other tags from USER_AGENT [MDZ 2009-06-08]
include_once('../restricted/lib/LibString.class.php');
$_SERVER['HTTP_USER_AGENT'] = LibString::removeHTML($_SERVER['HTTP_USER_AGENT']);
// On met a plat toutes les variables recues en Get, Post, Cookies, Server
// Ca c'est vraiment pas cool car cela cause plein de bugs, si un jour on pouvait le virer...
foreach ($_GET as $nom_var => $val_var){
    if (in_array($nom_var, ApplicationConst::$paramToXSSSecure)) {
        $val_var = str_replace(
            array_keys(ApplicationConst::$characterXSSToEscape),
            array_values(ApplicationConst::$characterXSSToEscape),
            $val_var);
    }
	$$nom_var = $val_var;
}
foreach ($_POST as $nom_var => $val_var){
	$$nom_var = $val_var;
}
foreach ($_FILES as $nom_var => $val_var){
	$$nom_var = $val_var;
}
foreach ($_COOKIE as $nom_var => $val_var){
	$$nom_var = $val_var;
}
foreach ($_SERVER as $nom_var => $val_var){
	$$nom_var = $val_var;
}
//	on définit la langue
$lg_selon_ext = array (
		"com.mx" => "Es",
		"fr" => "Fr",
		"de" => "De",
		"it" => "It",
		"es" => "Es"
	);
$l = "En";
if($_SERVER["HTTP_HOST"]) {
	preg_match("/\.([a-zA-Z]*)(:[0-9]*)?$/",$_SERVER["HTTP_HOST"],$token);
	$l =isset($lg_selon_ext[$token[1]])?$lg_selon_ext[$token[1]]:'En';
}
// On défini les variables d'environnement
include_once('../scripts/VirtualExpoEnvironnement.class.php');
$objEnv = new VirtualExpoEnvironnement($_SERVER['HTTP_HOST']);
$tab_env = $objEnv->GetEnvironnement();
foreach ($tab_env as $nom_var => $val_var){
	$$nom_var = $val_var;
}

// configuration php
include_once(Application::getPathBeginning().'/scripts/traitement_global/config_php.php');
include_once(Application::getPathBeginning().'/private/patch/Note.class.php');
include_once(Application::getPathBeginning().'/scripts/ObjetGlobal.php');
include_once(Application::getPathBeginning().'/scripts/Translator.php');
include_once(Application::getPathBeginning().'/scripts/traitement_motcle.inc.php');
if( isset($produits_visites) ){
	$produits_visites_temp = explode(',',$produits_visites);
	$produits_visites = $produits_visites_temp;
	$__GLOB__->AddNewVar("produits_visites",$produits_visites);
}
// Création de l'objet UrlTool
include_once(Application::getPathBeginning().'/scripts/UrlTool.class.php');
$objUrl = Application::createObject("UrlTool",'UrlTool_TG',array());
$objUrl->replace_url();
// on gere les include communs a tous les scripts, les moyens de faire des verifs avant sinon
include_once(Application::getPathBeginning().'/scripts/load_balancer.php');
include_once(Application::getPathBeginning().'/scripts/Country.fun.php');
include_once(Application::getPathBeginning().'/scripts/UpCountry.fun.php');
include_once(Application::getPathBeginning().'/scripts/DownCountry.fun.php');
include_once(Application::getPathBeginning().'/scripts/CatSousCat.fun.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/logActionAnnonceurs.inc.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/ClientScriptManager.class.php');
include_once(Application::getPathBeginning().'/scripts/Permissions/Permissions.class.php');
include_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');

// Fatal Error handler
if( $CONTEXT !== 'DEV' ) {
	include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/ShutdownHandler.class.php');
	include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorObserver.class.php');
	ShutdownHandler::getInstance()	->start()
									->attach(new FatalErrorObserver());
}

// Si on a le my_cookies... on rend l'url propre... et avant on pose les bons cookies
// OCL.20070418 my_cookies est une sérialisation au format JSON des cookies de l'utilisateur
// faite en javascript dans /script/change_langue.js
if(isset($_GET["my_cookies"])){
	include_once (Application::getPathBeginning().'/scripts/HTTPStatus.fun.php');
	// On récupère le string brut contenant l'info des cookies
	$cookieInfo = stripslashes(rawurldecode($_GET["my_cookies"]));
	// On décode l'objet contenu dans le string
	$cookieObject = json_decode($cookieInfo);
	// On teste qu'on a bien recu un string json et que le
	// décodage c'est bien passé.
	// todo: remplacer le test avec instanceof quand passage à php5
	// (is_a() deprecated). Si le test n'est pas bon, on zappe les set_cookie
	if (is_a($cookieObject, 'StdClass')) {
		// Qu'on ait un objet ou un array, on peut faire une itération dessus.
		// On remets tous les cookies en cours pour le nouveau domaine
		foreach ($cookieObject as $key=>$val){
			if($key == "l") {
				$val = $lv;
			}
			LibCookies::_SetCookie($key,$val,time()+31536000,"/");
		}
	}
	// OCL.20070416: On redirige sur la page qui vient d'être appellée et pas
	// sur / car my_cookies est aussi utilisé par le centre de presse virtuel
	//HTTPStatus( 301, "/");
	HTTPStatus(301, $_SERVER['SCRIPT_URL']);
}
$objUrl->init();
$script = $objUrl->getScript();
$url = $objUrl->getRequestUrl();
$traitement = true;
if($script===false){
    $script = $url;
    $traitement = false;
}
//on essaie de créer un visiteur probablement que c'est mieux
//LLE 2007/03/23 a remettre avant contexte si probleme lors de la création des idv
// @popmodif OCL 02/04/2007 Nettoyage des cookies. Date d'une époque ou certains scripts
// re-écrivaient les cookies avec des variables reçues en $_GET.
$NotCook = array('s','kw','type','typeRech');
foreach( $NotCook  as $val_cook ) {
	if( isset($_COOKIE[$val_cook]) ) {
		unset($_COOKIE[$val_cook]);
		LibCookies::_SetCookie( $val_cook , 'null' , 0 );
		if( isset( $_POST[$val_cook]) || isset($_GET[$val_cook]) ) {
			$_REQUEST[$val_cook] = $_POST[$val_cook] ? $_POST[$val_cook] : $_GET[$val_cook];
		}else {
			unset( $_REQUEST[$val_cook] );
		}
	}
}
Application::getNoteDebug()->Comment('<a style="cursor: pointer;" onclick="affichage(&#39;ContexteInfoDebug&#39;); return false;">__ <b>TG/contexte.php</b> __</a><div id="ContexteInfoDebug" style="display:none; margin-left: 8px;">',false,'TG_contexte');
Application::getNoteDebug()->ServerID();
preg_match_all("/\//",$script,$tok);
$nbSlash = count($tok[0]);
if(preg_match("/\/scripts/",$script) || $nbSlash == 1){
    $CONTEXTE_BDD = "WWW";
}
else{
    $CONTEXTE_BDD = "ADMIN";
}
$__GLOB__->AddNewVar("CONTEXTE_BDD",$CONTEXTE_BDD);
$__GLOB__->AddNewVar("ERREUR_EXECUTION_SCRIPT", array('CONTEXTE_BDD' => $CONTEXTE_BDD));

// EvalComp et Contexte,
include_once (Application::getPathBeginning().'/scripts/traitement_global/contexte.php');

//on capture toutes les sorties faites dans traitement global
//pour s'assurer qu'il n'y a pas d'erreur (autre que fatal parce que ca de toute facon on
//peut pas traiter
$retourTraitementGlobal = ob_get_clean();
//si on a voulu faire une sortie jusque la de toute facon c'est qu'il y a un souci
if (mb_strlen($retourTraitementGlobal, PROJECT_CHARSET)>0) {
    $machine = exec("hostname");
    $tabErreur = array("TraitementGlobal"=>array(
                        "SCRIPT_URI" => $_SERVER["SCRIPT_URI"],
                        "SERVEUR" => $_SERVER["SERVER_ADDR"]. " - " . $machine,
                        "TYPE_ERREUR"=>$retourTraitementGlobal));
    $__GLOB__->AddArrayValue("ERREUR_EXECUTION_SCRIPT",$tabErreur);
    //ce mecanisme devrait etre dans un monde parfait au niveau de cache.php pour que le
	//script de traitement inclu puisse signalre aussi des erreurs
	//seulement ca demande d'encapsluer l'include du script par un ob_start...
	//et ca visuellement ca rlaenti l'affichage
	//donc pour le moment on ne teste que les erreurs sur les couches hautes du systeme
    include_once(Application::getPathBeginning().'/lib/LogManager/LogManager.class.php');
	$monLogger = new LogManager();
	$monLogger->setLogMsgBrut(true);
	$nomFichierLogManager = "/home/dirind/www/logs/ErreurScript.log";
	$le_niveau_de_log = "ERROR";
	$nbErr = 0;
	$message='';
	//construction du corps du mail
	$message= '';
	foreach($__GLOB__->GetVar("ERREUR_EXECUTION_SCRIPT") as $scriptErreur => $infosErreur){
        if($scriptErreur){
            $message .= "SCRIPT AYANT SIGNALE L'ERREUR = ".$scriptErreur."\n<br>";
            if(isset($infosErreur["SCRIPT_URI"], $infosErreur["SERVEUR"], $infosErreur["TYPE_ERREUR"])) {
                $message .= "SCRIPT_URI = ".$infosErreur["SCRIPT_URI"]."\n<br>";
                $message .= "SERVEUR = ".$infosErreur["SERVEUR"]."\n<br>";
                $message .= "TYPE_ERREUR = ".$infosErreur["TYPE_ERREUR"]."\n<br>";
            }
		    $nbErr++;
	    }
    }
    if($nbErr>0){
        //on envoi un statut 503 pour les moteurs de recherche
        //et on laisse afficher la page quand meme
        //selon l'erreur la page est quand meme visible
        //le plus important etant que google / les robots ne la crawle pas
	    $objUrl->logRedirect(503);
	    //gestion du log
        $monLogger->log($message."\n", $le_niveau_de_log, $nomFichierLogManager);
    }
}
/**
 * on récupère le cache qui concerne la page ET on regarde si le fichier de cache existe
 * => s'il existe on affiche son contenu sans autre traitement
 * => sinon on appelle le script concerné et on capture la sortie pour stocker en cache
 */
$ferme_body_html = false;
if($traitement){
    if(!$NoFooter){
        $__GLOB__->getCSM()->registerEndEval('hide wait js', 'hide_waitsearch();');
    }
}
require Application::getPathBeginning().'/scripts/traitement_global/backoffice.php';
die();
?>
