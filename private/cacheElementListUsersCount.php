<?php

if(!$SITE_ID) {
	$SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
	$SITE_NAME = $argv[2];
}
$lg=false;
if($argv[3]) {
	$lg = $argv[3];
}

if( $argv[1] && $argv[2] ) {
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

require_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');
/**
 * Refreshes cache files
 * @param string $lgtest the language of the cache file to be refreshed
 */
function doCache($lgtest){

	/**
	 ** To refresh the cache for ElementListExhibitorsCountGroupedByContinent
	 */
	echo "##### CacheElementListExhibitorsCountGroupedByContinent in ".$lgtest." (".time().") ####\n";
	include_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListUsersCount/ElementListExhibitorsCountGroupedByContinent.class.php');
	LibCache::rebuildElementCache('ElementListExhibitorsCountGroupedByContinent',array("siteId"=>$SITE_ID, "language"=>$lgtest));

    /**
     ** End of refreshing cache
     */
    echo "=== FIN on ".$lgtest." ===\n";
}

if($lg){
	//if the language is specified
	echo "<!-- CacheElementListUsersCount in specific language : \$lg = $lg -->\n";
	doCache($lg);
}
else {
	//refreshes the cache files of all languages
	foreach (Application::getAllLanguage() as $lg_all){
		doCache($lg_all);
	}
}

?>