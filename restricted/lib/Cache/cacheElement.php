<?php
/**
 * THE ONLY ONE Procedural script to rebuild cache
 *
 * NOTE :
 * - parameters must be written in order, based on parameter order on class constructor
 * - output depends on what value each class will return
 *
 * HOW TO RUN :
 * php -q -f /home/dirind/www/devs/restricted/lib/Cache/cacheElement.php ne devs className=ElementProduct productId=190900 language=En
 */

	// FORBID CGI
	if(php_sapi_name()!='cli'){
		die('Forbidden in CGI - Please use CLI');
	}

	//CONTEXT PARAMS
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
	include_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');
	include_once(Application::getPathBeginning().'/restricted/lib/LibPath.class.php');

	error_reporting(E_ERROR);
	ini_set('max_execution_time','0');

# =======================================================  PREPARATION  =======================================================

	// GET ELEMENT CLASS NAME
	$commonArgv = array_slice($argv, 1, 3);
	$className = mb_substr($commonArgv[2], (mb_strpos($commonArgv[2], '=', 0, PROJECT_CHARSET)+1), NULL, PROJECT_CHARSET);

	// GET ELEMENT PATH & CONSTRUCTOR
	$elementDetail = LibPath::getElementClassPathAndConstructor($className);

	// GET MANDATORY ARGV
	$mainArgv = array_slice($argv, 4);

# ========================================================  VALIDATION  =======================================================
	//CHECK PARAMS
	$parameters = LibCache::parseAndCheckCliArguments($mainArgv, $elementDetail['constructor']);

# ===========================================================  LOG  ===========================================================
	// LOG CRON TASK DETAIL
	include_once(Application::getPathBeginning().'/lib/cron/CronLogger.class.php');
	$cronLogger = new CronLogger();
	$cronLogger->log($parameters);

# ==================================================  REBUILD CACHE PROCESS  ==================================================

	include_once(Application::getPathBeginning().$elementDetail['path']);

	LibCache::forceCacheMode();
	$toEval = '$objElement = new '.$className."(".implode(", ", array_values($parameters)).");";
//	echo "\n$toEval\n";
	eval($toEval);
	$output = serialize($objElement->getCachingReturnValue());
	LibCache::resetCacheMode();

	echo $output;
	exit(0);

?>