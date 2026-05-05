<?php
/**
 * create all cache folders needed on server initialization
 */

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];

$tabLanguages = array("Fr", "En", "De", "Es", "It");

$folderListWithSubDirectory = array(
    "HabilleTexteRevival",
    "CacheHTML",
    "HTML",
	"MostConsultedCatalog",
	"ElementCompany",
	"ElementProduct",
	"ElementCatalog",
	"ElementCatalogPage",
	"ElementListCompanyProduct",
	"ElementListGeoAreaByCompany",
	"CategoryProducts",
	"CategoryVideoProducts",
	"ElementCategoryProduct",
	"ElementCategoryVideoProducts",
	"ElementListCategoryProducts",
	"ElementListUniversesProducts",
	"ElementListUniversesVideos",
	"ElementListRecentlyAddedProducts",
	"ElementHeaderCountItem",
	"ElementListCompanies",
	"ElementListMainExhibitorsGroupedByUniverse",
	"ElementListExhibitorsCountGroupedByContinent"
);


$cacheFolder = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID;

foreach($folderListWithSubDirectory as $dirName){

	//create subfolder foreach language
    foreach($tabLanguages as $language){
        $folderTmp = $dirName."/".$language;
        $isCreatedTmp = createFolder($folderTmp,$cacheFolder,0777);
        if($isCreatedTmp){
        	echo "Creating : ".$folderTmp." => OK\n";
        }
        else{
        	echo "Creating : ".$folderTmp." => KO!!\n";
        }
    }
}


/**
 * Function to create a folder
 * if folder name contains / we create each subdirectory
 *
 * @param string $folderName
 * @param string $basedir
 * @param string $mode
 *
 * @return boolean
 */
function createFolder($folderName,$basedir,$mode){

	$isCreated = true;
	$folderNameTmp = $basedir;

	if(preg_match("/\//",$folderName)){
		$listFolders = preg_split("/\//",$folderName);
	}
	else{
		$listFolders = array($folderName);
	}

	foreach($listFolders as $partOfFolder){
        $folderNameTmp .= "/".$partOfFolder;

        if(!is_dir($folderNameTmp)){ //is folder existing yet or not?
            $isCreatedTmp = mkdir($folderNameTmp);
            if($isCreatedTmp){
        	   chmod($folderNameTmp,$mode);
            }

            $isCreated = $isCreated && $isCreatedTmp;
        }
	}

	return $isCreated;
}

?>