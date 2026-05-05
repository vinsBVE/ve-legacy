<?php
/**
 * THE ONLY ONE Procedural script to rebuild a ElementListRecentlyAddedProducts cache
 * 
 * parameters:
 * 	SITE_ID
 *  SITE_NAME
 *  LANGUAGE
 *  
 *  
 *  Note: 
 *   - there's no language, as it's useless (we ALWAYS rebuild for all language)
 *   - there's no company ID, rebuild a company cache must be done in another place, here is only for news
 */
// FORBID CGI
if(php_sapi_name()!='cli'){
	die('Fobidden in CGI - Please use CLI');
}

//CONTEXT PARAMS
$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
//CHECK PARAMS
$parameters = LibCache::parseAndCheckCliArguments($argv, array('language'));

$language = $parameters['language'];

error_reporting(E_ERROR);
ini_set('max_execution_time','0');

######################################## CRONLOG ###########################################
include_once(Application::getPathBeginning().'/lib/cron/CronLogger.class.php');
// log cron task details
$cronLogger = new CronLogger();
$cronLogger->log(
	array(
		'Language'	=> $language
	)
);

######################################## CREATION ###########################################
include_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');
include_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListRecentlyAdded/ElementListRecentlyAddedProducts.class.php');

LibCache::forceCacheMode();
$elementListRecentlyAddedProducts = new ElementListRecentlyAddedProducts($language);
//Grab Product IDs
$dataList = $elementListRecentlyAddedProducts->getDataList();
$productID = array_map(create_function('$array', 'return $array["productId"];'), $dataList);
LibCache::resetCacheMode();

//echo Product IDs to output
echo implode(', ', $productID);
exit(0);
?>