<?php

if(!$SITE_ID) {
	$SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
	$SITE_NAME = $argv[2];
}
$lg2=false;
if($argv[3]) {
	$lg2 = $argv[3];
}

if( $argv[1] && $argv[2] ) {
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
/*
include_once(Application::getPathBeginning().'/lib/cron/CronLogger.class.php');

// log cron task details
$cronLogger = new CronLogger();
$cronLogger->log(
	array(
		'Language' => $lg2
	)
);
*/

require_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');
function doCache($lgtest){

	/**
	 ** To refresh the cache for ElementListMainExhibitorsGroupedByUniverse
	 */
	echo "##### CacheElementListMainExhibitorsGroupedByUniverse in ".$lgtest." (".time().") ####\n";
	include_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListMainExhibitorsGroupedByUniverse.class.php');
	LibCache::rebuildElementCache('ElementListMainExhibitorsGroupedByUniverse',array('language'=>$lgtest));

    echo "=== FIN on ".$lgtest." ===\n";
}

if($lg2){
	//if the language is specified
	echo "<!-- CacheElementListMainExhibitorsGroupedByUniverse in specific language : \$lg2 = $lg2 -->\n";
	doCache($lg2);
}
else {
	foreach (Application::getAllLanguage() as $lg_cours)
		doCache($lg_cours);
}

?>