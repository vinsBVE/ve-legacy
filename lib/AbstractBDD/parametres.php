<?php
	/**
	 * Fichier paramètre permettant de définir les paramètres génerals pour
	 * toutes les codes
	 */
	//error_reporting(E_ERROR|E_CORE_ERROR);
	//$configFile = "config.xml";
	
	//Nom du fichier log
	define("NOM_FICHIER_LOG" ,"PopFactory.log");
	
	//Utilisatuer de la base de données
	define("DB_USER" ,Application::getSiteId());
	
	//Mot de passe de l'utilateur de la base de données
	define("USER_PWD", "DchanKche");

	//$path = "C:\Program Files\EasyPHP 2.0b1\www\PopFactory\pear";
	//set_include_path(get_include_path() . PATH_SEPARATOR . $path);
	require_once Application::getPathBeginning() . '/lib/LogManager/LogManager.class.php';
?>
