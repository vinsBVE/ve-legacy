<?php
if(!function_exists('getCountryName')){
	
	function getCountryName($country, $langue){
		$countryName = Application::getCountryPrimaryName($country, $langue);
		return $countryName;
	}
	
	/**
	 * Permet de récuppérer un intitulé complet de pays sous sa forme textuelle en particulier pour les états unis => Pays = USA + Etat (ex: New jersey) => "Etats-Unis - New Jersey"
	 * @param int $country id du pays
	 * @param string $langue La langue dans laquelle on veut le résultat
	 * @return string Une chaine représentant le nom complet du pays (pays+etat)
	 */
	function getFullCountryName($country, $langue){
		$result = '';
		$countryPrimaryName = Application::getCountryPrimaryName($country, $langue);
		$countrySecondaryName = Application::getCountrySecondaryName($country, $langue);
		if($countrySecondaryName !== false){
			$result .= $countrySecondaryName.' - ';
		}
		$result .= $countryPrimaryName;
		return $result;
	}
	
	function GetCountryId($country, $langue){
		return Application::getCountryId($country, $langue);
	}

	function getCountryNameNotState($country, $langue){
		$countrySecondaryName = Application::getCountrySecondaryName($country, $langue);
		if($countrySecondaryName !== false){
			$countryName = $countrySecondaryName;
		}
		else{
			$countryName = Application::getCountryPrimaryName($country, $langue);
		}
		return $countryName;
	}
}
?>
