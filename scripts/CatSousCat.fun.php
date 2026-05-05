<?php
if(! function_exists('getCatSousCatName')){

	/**
	 * @param string $langue
	 * @param bool $sing [optional]
	 */
	function load_CatSoucatName($langue, $sing = false){
		/**
		 * @todo NEWDESIGN delete global
		 */
		global $cache_cat;
		global $cache_cat_sing;
		global $cache_souscat;
		global $cache_souscat_sing;
		global $cache_catsouscat;
		if(!$langue){
			$langue = 'en';
		} else {
            // On s'assure que le param est en minuscule.
            $langue = strtolower($langue);
		}

		if($sing){
		    include_once(Application::getPathBeginning().'/data_'.Application::getSiteId().'/cat_souscat_sing_'.$langue.'.inc.php');
		}
		else{
			include_once(Application::getPathBeginning().'/data_'.Application::getSiteId().'/cat_souscat_'.$langue.'.inc.php');
		}
	}

	/**
	 * Retourne le nom de la sous cat
	 * @param object $id
	 * @param object $langue
	 * @param object $lnk [optional]
	 * @param object $sing [optional]
	 * @param object $linkParam [optional]
	 * @return string
	 */
	function getCatSousCatName($id, $langue, $lnk = false, $sing = false, $linkParam = ''){
		global $cache_cat;
		global $cache_cat_sing;
		global $cache_souscat;
		global $cache_souscat_sing;

		load_CatSoucatName($langue,$sing);
		$tab_cat=$cache_cat;
		$tab_souscat=$cache_souscat;
        $return = '';
		if($sing){
		    $tab_cat=$cache_cat_sing;
		    $tab_souscat=$cache_souscat_sing;
		}
		if(!$langue){
			$langue = 'en';
		}

        // CF. Bug #12893, on s'assure que le paramètre langue est bien formatté (En, Fr, De, Es, It).
        $langueCamelCased = ucfirst(strtolower($langue));

		if((is_numeric($id) ? intval(0 + $id) == $id : false)){
			if(isset($tab_souscat[$langueCamelCased][$id])){
                $return .= stripslashes(html_entity_decode($tab_souscat[$langueCamelCased][$id], ENT_COMPAT, PROJECT_CHARSET));
				if($lnk){
					$return .= '</a>';
				}
			}
		}
		elseif(isset($tab_cat[$langueCamelCased][$id])){
			$return = stripslashes($tab_cat[$langueCamelCased][$id]);
		}
		return $return;
	}

	/**
	 * @param int $id
	 * @param string $lg [optional]
	 * @return array
	 */
	function getCatFromSousCatFromBdd($id, $lg = 'En'){
		$result = array();
		$sql = '
			SELECT
				SubCat'.$lg.' AS SousCat,
				RefCat AS IDCat,
				Cat'.$lg.' AS Cat
			FROM
				LienCatSousCat L
				INNER JOIN SousCat SC ON SC.ID = L.RefSousCat
				INNER JOIN Cat C ON C.ID = L.RefCat
			WHERE
				L.RefSousCat = "'.$id.'";
		';
		$res = mysql_load_balanced_query($sql);
		if($res and mysql_num_rows($res) > 0){
			while($row = mysql_fetch_assoc($res)){
				$result[] = $row;
			}
		}
		else{
			$result = false;
		}
		return $result;
	}

	/**
	 * @param string $id
	 * @return string
	 */
	function getCatFromSousCat($id){
		global $cache_catsouscat;
		load_CatSoucatName('en');
		return $cache_catsouscat['En'][$id];
	}

	/**
	 * @param string $id
	 * @param string $langue
	 * @return string
	 */
	function getCatNameFromSousCat($id, $langue){
		global $cache_cat, $cache_catsouscat;

		load_CatSoucatName($langue);
		$return = $cache_cat[$langue][$cache_catsouscat[$langue][$id]];
		return $return;
	}
}
?>
