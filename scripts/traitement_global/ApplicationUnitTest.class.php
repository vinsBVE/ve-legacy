<?php
require_once('/home/dirind/www/'.Application::getSiteName().'/scripts/traitement_global/Application.class.php');
/**
 * Application version for unit test purpose only
 */
class ApplicationUnitTest extends Application {
	/**
	 * Reset the object
	 * PLEASE DO NOT FORGET TO ADD EVERY NEW ATTRIBUTE (NOT INITIALISED BY initEnvironnement()) IN THIS METHOD !
	 */
	public static function reset(){
		//Site main global constants
		self::$siteId = NULL;;
		self::$siteName = NULL;;
		//Color global constants
		self::$isVeEnvironmentConstsInitialised = false;
		//Url global contants
		self::$isUrlConstsInitialised = false;
		//Others global constants
		self::$context = NULL;;
		self::$language = NULL;
		self::$isSearchEngine = NULL;
		self::$scriptUri = NULL;
		self::$queryString = NULL;
		self::$hostName = NULL;
		self::$debug = NULL;
		self::$requestType = NULL;
		self::$testConfig = NULL;
		self::$databaseContext = NULL;
		self::$doProcess = NULL;
		self::$visitorType = false;
		self::$showReport = false;
		self::$useHtmlCache = false;
		self::$visitsProducts = false;
		self::$script = false;
		//Linked objects
		self::$page = false;
		self::$visitor = false;
		self::$noteDebug = false;
		self::$currentUrlTool = false;
		self::$queryTest = false;
		self::resetAllCreatedObjects();
	}
}
?>