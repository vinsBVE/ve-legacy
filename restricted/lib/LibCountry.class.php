<?php

class LibCountry {

    private function __construct() {}

	/**
	 * Retourne le code HTML d'un select présentant tous les pays
	 * @param array $selectAttributes la liste des attributs de la balise select (array('name' => 'pop', 'id' => 36706))
	 * @param int $selectedIdCountry [optional] Id du pays a selectionner par défaut (mondial si non fourni)
	 * @param bool $onlyPaysSelectable [optional]
	 * @param array $countryIdsToFilter [optional]
	 * @param array $countryLevel [optional] default is 0 (country names only)
	 * @return string
	 */
	public static function getHtmlSelectCountry($selectAttributes, $selectedIdCountry = 8318, $onlyPaysSelectable = false, $countryIdsToFilter = false, $countryLevel = 0, $showWorldWide = false, $showContinents = false, $worldWideText=false){
		$selectedIdCountry= (int)$selectedIdCountry;
		// Récupère la liste des pays
		if(is_array($countryIdsToFilter) && count($countryIdsToFilter) > 0){
			$allCountryIds = array();
			require_once(Application::getPathBeginning().'/scripts/UpCountry.fun.php');
			foreach($countryIdsToFilter as $countryId){
				$allCountryIds[$countryId] = $countryId;
				$upperCountries = UpCountry($countryId);
				foreach($upperCountries as $upperCountryId){
					$allCountryIds[$upperCountryId] = $upperCountryId;
				}
			}
			$countryIdsToFilter = $allCountryIds;
		}
		//@todo cache
		$listPays = self::getCountryList($countryIdsToFilter, $countryLevel);


		$strSelect = '<select';
		foreach($selectAttributes as $attributeName => $attributeValue){
			$strSelect .= ' '.$attributeName.'="'.$attributeValue.'"';
		}
		$strSelect .= '>';
	if($showWorldWide){
		$worldwide = self::getCountryList('8318',false);
		$text = ($worldWideText?$worldWideText:$worldwide['Text']);
		$wwValue = ($onlyPaysSelectable?'-1':'8318');
		$strSelect .= '<option title="8318" value="'.$wwValue.'">'.$worldWideText.'</option>';
	}
	if($showContinents){
		$continentsHtml = self::getHtmlSelectContinentList($countryIdsToFilter,$selectedIdCountry);
		if($continentsHtml){ // getHtmlSelectContinentList returns false on no match
			$strSelect .= '<optgroup label="---------------">';
		$strSelect .= $continentsHtml;
		$strSelect .= '</optgroup><optgroup label="---------------"></optgroup>';

		}

	}
		if($countryLevel == 0){
			foreach($listPays as $entry){
				//to be able to press a letter and select the country by its first letter
				$trimmedText = str_replace("&nbsp;", "", self::_tabPaysToOption($entry, $selectedIdCountry) );
				$strSelect .= '
					'.$trimmedText;
			}
		}
		else{
			$strSelect .= '
				'.self::_tabPaysToOption($listPays, $selectedIdCountry, $onlyPaysSelectable);
		}
		$strSelect .= '</select>';
		return $strSelect;
	}

	/**
	 * @param array $pays
	 * @param int $selectedIdCountry
	 * @param bool $onlyPaysSelectable [optional]
	 * @return string
	 */
	private static function _tabPaysToOption($pays, $selectedIdCountry, $onlyPaysSelectable = false){
		$strReturn = '';
		$lvlDecalage = (int)(5 - $pays['Level']);
		$myIndentedText = str_repeat('&nbsp;&nbsp;', $lvlDecalage ).$pays['Text'];
		if(is_array($pays)){
			if($onlyPaysSelectable && isset($pays['_child']) && is_array($pays['_child']) && (count($pays['_child']) > 0)){
				$strReturn .= '<optgroup label="'.$myIndentedText.'">';
				foreach($pays['_child'] as $child){
					$strReturn .= self::_tabPaysToOption( $child, $selectedIdCountry, $onlyPaysSelectable );
				}
				$strReturn .= '</optgroup>';
			}
			else{
				$strReturn .= '<option class="'.$pays['hasZipCode'].'" value="'.$pays['ID'].'" title="'.$pays['CallingCode'].'"';
				if($lvlDecalage != 5){
					$strReturn .= ' style="font-weight:bold;"';
				}
				if($pays['ID'] == $selectedIdCountry){
					$strReturn .= ' selected="selected"';
				}
				$strReturn .= '>';
				$strReturn .= $myIndentedText;
				$strReturn .= '</option>'."\n";
				if(isset($pays['_child']) && is_array($pays['_child']) && count($pays['_child']) > 0){
					foreach($pays['_child'] as $child){
						$strReturn .= self::_tabPaysToOption($child, $selectedIdCountry, $onlyPaysSelectable);
					}
				}
			}
		}
		return $strReturn;
	}

	/**
	 * @param array $countryIds [optional]
	 * @param int $countryLevel [optional]
	 * @return array
	 */
	public static function getCountryList($countryIds = false, $countryLevel = false){
		$countryList = array();
		$query = '
			SELECT DISTINCT
				ID,
				C_'.Application::getLanguage().',
				Level,
				IndicatifTel,
				RefLevelSup,
				haveZipCode
			FROM
				common.Country
			WHERE ';
		if(is_array($countryIds) && count($countryIds) > 0){
			$query .= '
				ID IN ('.implode(', ', $countryIds).') AND ';
		}
		if(is_int($countryLevel) && ($countryLevel >= 0)){
			$query .= '
				Level <= '.$countryLevel.' AND ';
		}
		$query .= '
				C_'.Application::getLanguage().' IS NOT NULL
			ORDER BY
				Level DESC, C_'.Application::getLanguage().' ASC;
		';

		$resource = mysql_load_balanced_query($query);

		if(is_resource($resource)){
			$countriesByLevel = array();
			while(list($id, $name, $level, $callingCode, $upperLevelId, $hasZipCode) = mysql_fetch_array($resource)){
				$data = array(
					'ID'           => (int)$id,
					'Text'         => $name,
					'Level'        => (int)$level,
					'CallingCode'  => (int)$callingCode,
					'UpperLevelId' => (int)$upperLevelId,
                                        'hasZipCode'   => $hasZipCode
				);
				if($level > 0){
				    $data['_child'] = array();
				}
				$allCountries[$id] = $data;
			}
			//Build tree
			foreach($allCountries as $id => $data){
			    $item = &$allCountries[$id];
			    if($item['UpperLevelId'] == 0){
			        $countryList[$id] = &$item;
			    }
			    else{
				    if(isset($allCountries[$item['UpperLevelId']])){
				        $allCountries[$item['UpperLevelId']]['_child'][$id] = &$item;
				    }
				    else{
				        $countryList['_orphans_'][$id] = &$item;
				    }
				}
			}
			if($countryLevel !== false){
				$countryList = $countryList['_orphans_'];
			}
			elseif(isset($countryList[8318])){
				$countryList = $countryList[8318];
			}
		}
		return $countryList;
	}

	/**
	 * @param int $countryLevel
	 * @return array
	 */
	public function getAllCountryForGivenLevel($countryLevel){
		return self::getCountryList(false, $countryLevel);
	}

	/**
	 * Ressemble à la fonction getListPays() de cette librairie, mais ne descend pas jusqu'au pays de level 0.
	 * Dans la table Country, il y a des liaison entre des pays et des ensemble de pays (un pays est de level 0, et un ensemble de pays un level>0)
	 * Si la table avait eu une autre structure (avec une table de liaison par ex.) on aurait pu tout faire en sql, mais là il faut bidouiller dans les requete
	 * pour récupérer une liste de pays à partir d'un ensemble de pays DONT ON NE CONNAIT PAS LE LEVEL (et on ne sait donc pas combien de jointure on doit faire)
	 * Le but de cette fonction est de retourner tous les enregistrements de country de level >0 relié à un country, de level x (x>=1), passé en param
	 * @param int $idCountry
	 * @return int
	 */
	public static function getMinimalLevelGroupFrom($idCountry){
		$return = array();
		//liste des pays associés
		$q = '
			SELECT ID, Level
			FROM common.Country
			WHERE RefLevelSup = '.$idCountry.';
		';
		$r = mysql_load_balanced_query($q);
		$minimalLevelGroup = false;
		while($lig=mysql_fetch_assoc($r)){
			//dés que le pays fourni possède un pays de level 0 associé, on le mémorise
			if($lig['Level']==0){
				$minimalLevelGroup = true;
			}
			//si le pays fourni est associé à d'autres sous-groupes, on appel en récursif
			else{
				$return = array_merge($return, LibCountry::getMinimalLevelGroupFrom($lig['ID']));
			}
		}
		//si le pays fourni est associés à des pays de level 0, on l'ajoute au résultat
		if($minimalLevelGroup){
			$return[] = $idCountry;
		}
		return $return;
	}

	/**
	 * CAT20090226 j'avais des problème de validité xhtml avec les optgroup imbriqués
	 * CATVERIF c'est quoi ce indicatifTel is not null ?!? vérifier
	 * @param string $l [optional]
	 * @param int $idPaysSelecte [optional]
	 * @param bool $zoneGeo [optional]
	 * @param bool $monde [optional]
	 * @return string
	 */
	public static function getOptionsPays($l=null, $idPaysSelected=0, $zoneGeo=false, $monde=false){
		if(is_null($l)) {
			$l = Application::getLanguage();
		}
		$return = '';
		if($zoneGeo){
			$whereMonde = '';
			if($monde){
				$whereMonde = 'OR ID=8318';
			}
			// création du tableau js qui va contenir les zones geos possibles
			$sql = '
				SELECT ID as id, C_'.$l.' as nompays
				FROM common.Country
				WHERE `RefLevelSup` = 8318
					'.$whereMonde.'
				ORDER BY Level DESC, nompays;
			';
			$res = mysql_load_balanced_query($sql);
			while($res && $lig=mysql_fetch_assoc($res)){
				$return.='
				<option value="RefLevelSup_'.$lig["id"].'"'.('RefLevelSup_'.$lig["id"]==$idPaysSelected ? ' selected="selected"' : '').'>'.$lig["nompays"].'</option>';
			}
		}
		$sql='
			SELECT Country.ID as id,Country.C_'.$l.' as nompays
			FROM common.Country
			WHERE Country.IndicatifTel IS NOT NULL
			ORDER BY nompays;
		';
		$res = mysql_load_balanced_query($sql);
		$return.= '<option value="">----------------</option>';
		$idPaysSelected = false;
		while($res && $lig=mysql_fetch_assoc($res)){
			$return.= '
				<option value="'.$lig["id"].'"'.($lig["id"]==$idPaysSelected ? ' selected="selected"' : '').'>'.$lig["nompays"].'</option>';
		}
		return $return;
	}

	/**
	 * @param int $id
	 * @param string $l [optional]
	 * @return string
	 */
	public static function getLabel($id, $l='En'){
	    if(empty($id)) {
	        return "";
	    }
		$label = false;
		$sql = '
			SELECT C_'.$l.' as label
			FROM common.Country
			WHERE ID = '.$id.';
		';
		$r = mysql_load_balanced_query($sql);
		if($r && $lig = mysql_fetch_assoc($r)){
			$label = $lig['label'];
		}
		return $label;
	}

	/**
	 * Get data of all countries available in database
	 * @return array, false if failed,
	 */
	public static function getCompleteCountriesDetail(){
		$countryList = false;
		$sql = '
			SELECT
				ID,
				C_'.Application::getLanguage().' as C_XX,
				Level,
				RefLevelSup
			FROM
				common.Country
			WHERE
				1
			ORDER BY
				C_'.Application::getLanguage().' ASC;
		';
		$res = mysql_load_balanced_query($sql);
		if($res){
			$countryList = array();
			while($row = mysql_fetch_assoc($res)){
				$countryList[$row['RefLevelSup']][] = array(
					'ID' 	=> $row['ID'],
					'Name' 	=> str_replace("'", '&#39;', $row['C_XX']),
					'Level' => $row['Level']
				);
			}
		}
		return $countryList;
	}

	/*
	 * Get continent list
	 *  which implies you dont get worldwide here. use **CountryList methods for that
	 *  @param (optional) $countryIds List of countries to filter continents.
	 *  @return HTML options list or false if no continents
	 */


	public static function getHtmlSelectContinentList($countryIds=false,$selectedId = false){
		$continentList = false;
		$html = '';
		$sql = '
		SELECT
				ID,
				C_'.Application::getLanguage().',
				Level,
				RefLevelSup
			FROM
				common.Country
			WHERE';
			if(is_array($countryIds) && count($countryIds) > 0){
				$sql .= '
				ID IN ('.implode(', ', $countryIds).') AND ';
				}

		$sql .='
		LEVEL > 0

			ORDER BY
				C_'.Application::getLanguage().' ASC;

		';

		$resource = mysql_load_balanced_query($sql);
		if(is_resource($resource)){
			while(list($id, $name, $level, $upperLevelId) = mysql_fetch_array($resource)){
				$entry = array(
					'ID' 		  => (int)$id,
					'Text' 		  => $name,
					'Level' 	  => (int)$level,
					'UpperLevelId'=> (int)$upperLevelId
				);
				if($entry['ID'] != 8318 ){
					$continentList[$id] = $entry;
				}
			}
		}

		if(!empty($continentList)){
			foreach($continentList as $entry){
				//to be able to press a letter and select the country by its first letter
				$html .= '<option value="'.$entry['ID'].'" title="'.$entry['ID'].'"';
				if($entry['ID'] == $selectedId){
					$html .= ' selected="selected"';
				}
				$html .= '>
					'.$entry['Text'];
				$html .= '</option>'."\n";
			}
		return $html;
		}
		else{
			return false; // no continents match the filters. use condition to manage in other methods.
		}
	}


}
?>
