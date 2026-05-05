<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

abstract class AbstractElementSubCategory extends AbstractElementUnit {
	/**
	 * Subcategory ID
	 * @var int
	 */
	protected $_subcatId = 0;
	/**
	 * Subcategory title (cf. SubCat* fields in SousCat table)
	 * @var string
	 */
	protected $_title = '';
	/**
	 * Subcategory title (singular)
	 * @var string
	 */
	protected $_titleSing = '';
	/**
	 * @var int
	 */
	protected $_firstCategoryId;
	/**
	 * @var string
	 */
	protected $_firstCategoryTitle;
	/**
	 * @var string (singular)
	 */
	protected $_firstCategoryTitleSing;
	/**
	 * @var string
	 */
	protected $_subCategoryType;
	
	/**
	 * maximum and minimum length of subcategory - ISS#5744
	 * @var int
	 */
	protected $_maxLength;
	protected $_minLength;
	
	/**
	 * @return int
	 */
	public function getId(){
		return $this->_subcatId;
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
	 * @return int
	 */
	public function getFirstCategoryId(){
		return $this->_firstCategoryId;
	}
	
	/**
	 * @return string
	 */
	public function getFirstCategoryTitle($isSingular=false){
		$return = "";
		if($isSingular) {
			$return = $this->_firstCategoryTitleSing;
			if($this->_isEmptyWord($return)) {
				$return = $this->_firstCategoryTitle;
			}
		}
		else {
			$return = $this->_firstCategoryTitle;
			if($this->_isEmptyWord($return)) {
				$return = $this->_firstCategoryTitleSing;
			}
		}
		return $return;
	}
	
	/**
	 * @return string
	 */
	protected function _getVisibilityCondition(){
		require_once(Application::getPathBeginning().'/const/application.const.php');
		return sprintf(' (SC.Visibilite & %s > 0) ', ApplicationConst::getCategoryVisibilityCoefficient($this->_subCategoryType));
	}
	
	protected function _getCategoryVisibilityCondition(){
		require_once(Application::getPathBeginning().'/const/application.const.php');
		return sprintf(' (C.Verrouille = "0") AND (C.Visibilite & %s > 0) ', ApplicationConst::getCategoryVisibilityCoefficient($this->_getCategoryType()));
	}
	
	protected function getSingular() {
		return $this->getTitle(true);
	}
	
	protected function getPlural() {
		return $this->getTitle();
	}
	
	public function getMaxLength(){
		return $this->_maxLength;
	}
	
	public function getMinLength(){
		return $this->_minLength;
	}
}