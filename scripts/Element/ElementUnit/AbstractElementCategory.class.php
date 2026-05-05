<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

abstract class AbstractElementCategory extends AbstractElementUnit {
	/**
	 * The catogory identifiant.
	 * @var string
	 */
	protected $_catId = '';
	/**
	 * Category title
	 * @var string
	 */
	protected $_title = '';
	/**
	 * Category title (singular)
	 * @var string
	 */
	protected $_titleSing = '';
	/**
	 * subcategories list.
	 * @var array
	 */
	protected $_subCatList = array();
	
	public function InitElementFromBDD(){
		$query = '
			SELECT
				C.Cat'.$this->_language.' 					   AS catTitle,
				C.Cat'.$this->_language.'Sing 				   AS catTitleSing,
				IF('.$this->_getVisibilityCondition().', 1, 0) AS catIsOnline,
				SC.ID 						  				   AS subCatId,
				SC.SubCat'.$this->_language.' 				   AS subCatTitle,
				SC.SubCat'.$this->_language.'Sing 			   AS subCatTitleSing
			FROM
				Cat AS C
				LEFT JOIN LienCatSousCat AS LCSC ON LCSC.RefCat = C.ID
				LEFT JOIN SousCat AS SC ON SC.ID = LCSC.RefSousCat
			WHERE
				C.ID = "'.$this->_catId.'"
			ORDER BY
				LCSC.Ordre ASC;
		';
		$result = mysql_load_balanced_query($query);
		$valide = true && $result;
		$this->ResValide = $valide;
		
		if(is_resource($result)){
			if(mysql_num_rows($result) > 0){
				$this->_isElementExistsInDB = true;
				$row = mysql_fetch_object($result);
				$this->_title 	 = $row->catTitle;
				$this->_titleSing = $row->catTitleSing;
				$this->_isOnline = $row->catIsOnline;
				do {
					$this->_subCatList[] = array(
						'id'    => $row->subCatId,
						'title' => $row->subCatTitle,
						'titleSing' => $row->subCatTitleSing
					);
				} while($row = mysql_fetch_object($result));
			}
		}
	}
	
	/**
	 * @return string
	 */
	public function getID(){
		return $this->_catId;
	}
	
	/**
	 * @return string
	 */
	public function getTitle($isSingular=false){
		$return = "";
		if($isSingular) {
			$return = $this->_titleSing;
			if($this->_isEmptyWord($return)) {
				$return = $this->_title;
			}
		}
		else {
			$return = $this->_title;
			if($this->_isEmptyWord($return)) {
				$return = $this->_titleSing;
			}
		}
		return $return;
	}
	
	/**
	 * @return array
	 */
	public function getSubCategories(){
		return $this->_subCatList;
	}
	
	public function isOnline() {
		return $this->_isOnline;
	}
	
	/**
	 * @return string
	 */
	protected function _getVisibilityCondition(){
		require_once(Application::getPathBeginning().'/const/application.const.php');
		return sprintf(' (C.Verrouille = "0") AND (C.Visibilite & %s > 0) ', ApplicationConst::getCategoryVisibilityCoefficient($this->_getCategoryType()));
	}
	
	/**
	 * @return string
	 */
	abstract protected function _getCategoryType();
	
	protected function getSingular() {
		return $this->getTitle(true);
	}
	
	protected function getPlural() {
		return $this->getTitle();
	}
	
	public function getCachingReturnValue(){
		return '[OK]';
	}
	
}
?>