<?php

$testForApc2Remove12345 = true;

if(!function_exists('UpCountry')){

    /**
     * Retourne un array avec les identifiants des zones géographiques qui incluent celle passée en paramètre
     * @param int $c Identifiant de la zone géographique
     * @return array Identifiant des zones géographiques qui incluent $c
     */
	function UpCountry($c){
        $objectCache = Application::getObjectCache();

		if(!$c){
			$c = '8318';
		}

        $cacheKey = 'UpCountry-' . $c;
        $tab = $objectCache->getObject($cacheKey);
        if (NULL !== $tab) {
            return $tab;
        }
        //on autorise les moteurs de recherche de tout voir => on considere qu'ils sont a l'international
        //tous les pays sont sous lui
        if($c == 9999){
            include('/home/dirind/www/www/data_'.Application::getSiteId().'/downcountry/8318.inc.php');
        }
        else{
            include('/home/dirind/www/www/data_'.Application::getSiteId().'/upcountry/'.$c.'.inc.php');
        }

        $objectCache->setObject($cacheKey, $tab);

		return $tab;
	}

	/**
	 * @param string $dir
	 * @param string $file
	 * @param int $c
	 * @param object $forcetmp [optional]
	 * @return string
	 */
	function getCacheFilename($dir, $file, $c, $forcetmp = ''){
		$cacheFilename = '';
		$ListePaysVisiteur = UpCountry($c);
		//pas de cache mot-cle à partir de di6...
		if(Application::getHostName() != "di5" && $forcetmp){
			$prefix = '/tmp/cache_'.Application::getSiteId().'/';
		}
		else{
			$prefix = Application::getPathBeginning().'/cache_'.Application::getSiteId().'/';
		}

        $nbPays = count($ListePaysVisiteur);
		for($i = 0; $i < $nbPays; $i++){
			$filename = $prefix.$dir.$ListePaysVisiteur[$i].'/'.$file.'.inc.php';
			if(is_file($filename)){
				$cacheFilename = $filename;
			}
		}
		return $cacheFilename;
	}
}
?>
