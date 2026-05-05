<?php
/**
* ATTENTION : CE SCRIPT ATTEND LA VARIABLE $script EN ENTREE
*/
require_once(Application::getPathBeginning().'/restricted/BackOffice/BackOffice.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibSession.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/BackOfficeInterface.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/ShutdownHandler.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorObserver.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/SessionWriterObserver.class.php');

$mySession = new LibSession();
session_set_save_handler(
	array (& $mySession,'open'),
	array (& $mySession,'close'),
	array (& $mySession,'read'),
	array (& $mySession,'write'),
	array (& $mySession,'destroy'),
	array (& $mySession,'gc')
);
if( BackOffice::isDEV() ){
	ShutdownHandler::getInstance()	->start()
									->attach(new SessionWriterObserver());
}
else{
	ShutdownHandler::getInstance()	->start()
									->attach(new SessionWriterObserver())
									->attach(new FatalErrorObserver());
}
session_start();
$url = Application::getPathBeginning().$script;
//on regarde si le script demandé est présent
if(file_exists($url)){
	if(Application::getPage()->getClientScriptManager()->enabled){

		//création de l'objet BackOfficeInterface
		//un objet BackOfficeInterface est identifié par DEUX CHOSES: le chemin du script ET hypothétiquement de certain param (ex: $droit pour la FicSoc)
		$parametre = BackOfficeInterface::determineParam($script, $_REQUEST);
		$objInterface = new BackOfficeInterface($script, $parametre);
		$objInterface->loadHeader();


		//le fichier est présent: on récupere dans $htmlBody la sortie html qu'il génere
		ob_start();
		include($url);
		$htmlBody = ob_get_clean();

		if($objInterface->hasHTMLOutput()){

			//sortie HTML
			$out = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
	<html>
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">
			'.Application::getPage()->getClientScriptManager()->renderCssFiles().'
			'.Application::getPage()->getClientScriptManager()->renderStyles().'
			'.Application::getPage()->getClientScriptManager()->renderScriptFiles().'
			'.Application::getPage()->getClientScriptManager()->renderHeadVars().'
			'.Application::getPage()->getClientScriptManager()->renderHeadComplement().'
		</head>

		<body style="padding:0px; margin:0px;">
			'.Application::getPage()->getClientScriptManager()->renderStartEvals().'
			'.(!Url::ipExterne() ? $objInterface : '').'
			'.$htmlBody.'
			'.Application::getPage()->getClientScriptManager()->renderEndEvals().'
		</body>
	</html>';
			$out = preg_replace('/\t/', '  ', $out);
		}
		else{
			$out = $htmlBody;
		}
		echo $out;
	}
	else{
		include($url);
	}
}
else{
	header("Location: https://".make_url_site());
}
?>
