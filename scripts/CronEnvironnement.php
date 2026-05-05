<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");

// On initialise l'IOC.
IOCManager::initialize();
// On initialise le contexte batch.
BatchContextManagerImpl::initialize();

if(!Application::setSiteName($SITE_NAME)){
	echo 'Invalid SITE_NAME parameter';
}
if(!Application::setSiteId($SITE_ID)){
	echo 'Invalid SITE_ID parameter';
}

require_once(Application::getPathBeginning().'/restricted/BackOffice/BackOffice.class.php');

if(!isset($SITE_LABEL)){
	switch($SITE_ID){
		case 'di' : $SITE_LABEL = 'DirectIndustry'; break;
		case 'ne' : $SITE_LABEL = 'NauticExpo'; break;
		case 'me' : $SITE_LABEL = 'MedicalExpo'; break;
		case 'ae' : $SITE_LABEL = 'ArchiExpo'; break;
		case 'ag' : $SITE_LABEL = 'AgriExpo'; break;
		case 'ar' : $SITE_LABEL = 'AeroExpo'; break;
	}
}
Application::setIsCron(true);     //set $isCron true
include_once(Application::getPathBeginning().'/scripts/Translator.php');
include_once(Application::getPathBeginning().'/scripts/cookies.fun.php');
//Gestion des variables d'environnement avant l'insertion du load_balancer
//car on a besoin de la variable CONTEXT pour savoir quel serveur de base de données on doit solliciter
include_once(Application::getPathBeginning().'/scripts/VirtualExpoEnvironnement.class.php');
$objEnv = new VirtualExpoEnvironnement($SITE_NAME.'.'.make_fin_url());
$tab_env = $objEnv->GetEnvironnement();
foreach($tab_env as $nom_var => $val_var){
	$$nom_var = $val_var;
}
include_once(Application::getPathBeginning().'/scripts/load_balancer.php');
include_once(Application::getPathBeginning().'/scripts/UpCountry.fun.php');
include_once(Application::getPathBeginning().'/scripts/Country.fun.php');
include_once(Application::getPathBeginning().'/scripts/DownCountry.fun.php');
include_once(Application::getPathBeginning().'/scripts/traitement_motcle.inc.php');
include_once(Application::getPathBeginning().'/scripts/CatSousCat.fun.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/ClientScriptManager.class.php');
include_once(Application::getPathBeginning().'/scripts/Permissions/Permissions.class.php');
include_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');
include_once(Application::getPathBeginning().'/private/patch/Note.class.php');
BatchContextManagerImpl::initialize();
$DEBUG = Application::getDebug();
$NoteDebug = Application::getNoteDebug();
$NoteDebug->Affiche = $DEBUG ? true : false;
$NoteDebug->DirectActif(false);
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/ShutdownHandler.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorObserver.class.php');
ShutdownHandler::getInstance()	->start()
								->attach(new FatalErrorObserver());

/**
 * [SLA, le 18/07/201]
 * Ajout de l'inclusion de la configuration CRON pour la newsletter, visant à définir un serveur de
 * mail particulier pour l'envoi de la news.
 */
include_once(Application::getPathBeginning().'/scripts/newsletter_env.php');
// [-SLA]

include_once(Application::getPathBeginning().'/restricted/GlobalVar.class.php');
$tabGlobal = array(
	'SITE_ID'	 =>$SITE_ID,
	'SITE_NAME'	 =>$SITE_NAME,
	'SITE_LABEL' =>$SITE_LABEL,
	'DEBUG'		 =>$DEBUG,
	'CONTEXT'	 =>$CONTEXT
);
$__GLOB__ = new GlobalVar($tabGlobal);
if(isset($NoteDebug)){
	$__GLOB__->NoteDebug =& $NoteDebug;
}
if($argv){
	$nbArgs = count($argv);
	for($i = 2; $i < $nbArgs; $i++){
		$match = array();
		if(preg_match("/^([^=]+)=([^=]+)$/i",$argv[$i],$match)){
			$nomvar = $match[1];
			$valvar = $match[2];
			$$nomvar = $valvar;
			$__GLOB__->NoteDebug->Comment("$$nomvar = $valvar");
			$__GLOB__->SetVar($nomvar,$valvar);
		}
	}
}
$__GLOB__->getCSM();
if(isset($DirectActif)){
	$__GLOB__->NoteDebug->DirectActif($DirectActif);
}
if(isset($Affiche)){
	$__GLOB__->NoteDebug->Affiche = $Affiche;
}
?>
