<?php
require_once(Application::getPathBeginning(). '/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategoryOrSubCategory.class.php');

/** 
 * @author Skyo
 * @created 29-Jan-2010 3:56:29 PM
 * 
 */
abstract class AbstractViewListSubCategoryKWRef extends AbstractViewListCategoryOrSubCategory {
	protected $_catId = '';
	protected $_listKWRef = '';
	
	public function __construct($catId, $lang) {
		$this->ID = 'not null';
		$this->_catId = $catId;
		$this->_language = $lang;
		parent::__construct ();
	}
	
	protected function getElementData() {
		if (count ( $this->elementData ) == 0) {
			$elementListSubCategories = $this->_getElementListSubCategoriesClass ();
			require_once (Application::getPathBeginning () . '/scripts/Element/ElementList/' . $elementListSubCategories . '.class.php');
			$elementListSubCategories = Application::createObject ( $elementListSubCategories, array ($this->_catId, $this->_language ) );
			$this->elementData = $elementListSubCategories->getListKWRef ();
		}
		else {
			$elementData = $this->elementData;
			$this->elementData = array ();
		}
	}
	
	abstract protected function _getElementListSubCategoriesClass();
	
	/*
	 * HTML FUNCTIONS
	 */
	public function getBody(){
		require_once(Application::getPathBeginning().'/scripts/KWRef.fun.php');
		$htmlBody = '';
		if(is_array($this->elementData) && count($this->elementData)){
			$htmlBody .=getHtmlMovingDiv($this->elementData,$this->_language);
		}
		return $htmlBody;
	}
	
}
?>
