<?php
include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/lib/LibString.class.php');

class LibAdsTools{
	/**
	 * ads list grouped by weight for manufacturers and models
	 * @var unknown_type
	 */
	protected static $_adsWeight;

	/**
	 * return string after manufacturer's treatment algorithm
	 * @param $manufacturer
	 */
	public static function manufacturerTreatment($manufacturer){
		// remove accents and set to lower case
		$x = mb_strtolower(LibString::removeAccents($manufacturer, false, false), PROJECT_CHARSET);
		// replace minus char by space, remove cotes and arround spaces
		$x = trim(str_replace(array('-','\''),array(' '),$x));
		// remove multi spaces
		$x = preg_replace('¤\s{2,}¤',' ',$x);
		// remove space around specials char
		$x = preg_replace('¤([a-z0-9]*)\s*([^0-9a-z\s]+)\s*([a-z0-9])¤','\1\2\3',$x);
		// extract first word
		$fw = strtok($x,' ');
		// truncate big first word
		if (mb_strlen($fw, PROJECT_CHARSET) > 5) {
			$x = $fw;
		}
		// replace all special char to space
		$x = preg_replace('¤[^0-9a-z]¤',' ',$x);
		return $x;
	}
	/**
	 * return string after model's treatment algorithm
	 * @param $model
	 */
	public static function modelTreatment($model){
		// remove accents and set to lower case
		$x = mb_strtolower(LibString::removeAccents($model, false, false), PROJECT_CHARSET);
		// remove multi spaces
		$x = preg_replace('¤\s{2,}¤',' ', $x);
		// remove minus and cote char then arround spaces
		$x = trim(str_replace(array('-', '\''), array(' '), $x));
		// check for only numerical models
		if(preg_match('¤^[0-9]+$¤', $x)){
			return false;
		}
		// move beginning number to end
		$x = preg_replace('¤^([0-9]+)\s(.+)¤', '\2 \1', $x);
		// replace all specials char to space
		$x = preg_replace('¤[^0-9a-z]¤',' ',$x);
		return $x;
	}

	/**
	 * rebuild a presentable display for a search string
	 * ie add a dot between two numerics datas
	 * @param unknown_type $s
	 */
	public static function dotify($s){
		return preg_replace('¤\b([0-9]+) ([0-9]+)\b¤','\1.\2',$s);
	}

	/**
	 * return the ElementListAdsGroupedByWeightManufacturerAndModel array
	 */
	public static function getListAdsGroupedByWeightManufacturerAndModel(){
		if(!is_array(self::$_adsWeight)){
			self::$_adsWeight = array();
			require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListAdsGroupedByWeightManufacturerAndModel.class.php');
			$ads = Application::createObject('ElementListAdsGroupedByWeightManufacturerAndModel',array());
			self::$_adsWeight = $ads->getDataList();
		}
		return self::$_adsWeight;

	}

	/**
	 * return the ElementListAdsGroupedByWeightManufacturer array
	 */
	/*not used
	public static function getListAdsGroupedByWeightManufacturer(){
		$temp = self::getListAdsGroupedByWeightManufacturerAndModel();
		return $temp["manufacturer"];
	}
	*/
	/**
	 * return the ElementListAdsGroupedByWeightModel array
	 */
	/* not used
	public static function getListAdsGroupedByWeightModel(){
		$temp = self::getListAdsGroupedByWeightManufacturerAndModel();
		return $temp["model"];
	}
	*/

	/**
	 * identify current param if belong to manufacturer or model list
	 * otherwise return false
	 * @param string $searched
	 */
	public static function getSearchedType($searched){
		$type = false;
		if(!empty($searched)){
			$listAds = self::getListAdsGroupedByWeightManufacturerAndModel();
			if(array_key_exists($searched, $listAds['manufacturer'])){
				$type = 'manufacturer';
			}
			if(array_key_exists($searched, $listAds['model'])){
				$type = 'model';
			}
		}
		return $type;
	}

	/**
	 * return array of ID list of current searched sentence (not strict)
	 * @param $searched
	 */
	public static function getIDList($typeAds,$searched){
		$IDList = array();
		$tab = array();
		$temp = self::getListAdsGroupedByWeightManufacturerAndModel();
		if(is_array($temp)) {
			$tab = $temp[$typeAds];
		}
		foreach($tab as $word => $listID) {
			if (mb_strpos($word, $searched, 0, PROJECT_CHARSET) !== false) {
				$IDList = array_merge($IDList,$listID);
			}
		}
		return array_unique($IDList);
	}
}
