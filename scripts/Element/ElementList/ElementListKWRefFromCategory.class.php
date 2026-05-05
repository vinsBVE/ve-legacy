<?php
/**
* Created on : 05/17/2010
* by Gilles RONSIN
*/
require_once(__DIR__ . "/../../traitement_global/Application.class.php");
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning().'/scripts/SQLFunc.inc.php');
require_once(Application::getPathBeginning().'/const/SEO.const.php');

class ElementListKWRefFromCategory extends AbstractElementList {
	/**
	 * @var string $_category
	 */
	protected $_category;

	/**
	 * Constructor
	 * @param string $language
	 * @param string $category
	 */
	public function __construct($language, $category=null){
		$this->ID = $category;
		$this->_language = $language;
		$this->_category = $category;
		parent::__construct();
	}

	/**
	 * Initializes Elements/Attributes
	 */
	public function initElementFromBDD(){
		$this->_datalist = array();
		if(isset($this->_category)) {
			$sql = '
				SELECT DISTINCT
					KWRef.'.$this->_language.'Sing	as _name,
					KwrefPosition.kwrefUrl
				FROM
					LienCatSousCat
                    INNER JOIN ScenarioSubCat
                        ON ScenarioSubCat.subCatId = LienCatSousCat.RefSousCat
                    INNER JOIN ScenarioKwRef
                        ON ScenarioKwRef.scenarioId = ScenarioSubCat.scenarioId
					INNER JOIN KWRef
                        ON KWRef.ID = ScenarioKwRef.kwRefId
					INNER JOIN common.KwrefPosition
                        ON KwrefPosition.kwrefId = KWRef.ID
                            AND KwrefPosition.kwrefLanguage = "' . $this->_language . '"
				WHERE
					LienCatSousCat.RefCat = "'.$this->_category.'"
					AND KwrefPosition.kwrefPositionOnGoogle > ' . GOOGLE_POSITION_THRESHOLD . '
				GROUP BY
					KwrefPosition.numberOfGoogleResult
				ORDER BY
					KwrefPosition.numberOfGoogleResult DESC
				LIMIT 5;
				';

			$result = mysql_load_balanced_query($sql);
			$valide = true && $result;
			$this->ResValide = $valide;

			if($result){
				while($row = mysql_fetch_assoc($result)){
					// Stores the data element into _dataList
					$this->_dataList[] = array('link'=>$row['_name'], 'url'=>$row['kwrefUrl']);
				}
			}
		}
	}

	/**
	 * Gets an array of related keyword links for a category
	 * having PositionGoogleG > GOOGLE_POSITION_THRESHOLD and order by NbResultatsGoogle descending
	 * Returns an array with at most three keyword link elements (if any) or empty array if none element found
	 * @param int $number
	 * @return array
	 */
	public function getBestGoogleKWRefByCategory($number=3){
		$return = array();
		for($i=0, $imax=min($number, count($this->_dataList)); $i<$imax; $i++){
			$return[$i]=$this->_dataList[$i];
		}
		return $return;
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

}