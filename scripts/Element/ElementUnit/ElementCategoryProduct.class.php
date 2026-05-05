<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementCategory.class.php');

class ElementCategoryProduct extends AbstractElementCategory {
	
	/**
	 * @param string $id
	 * @param string $lang
	 */
	public function __construct($id, $language){
		$this->_catId = $id;
		$this->_language = $language;
		$this->ID = 'ElementCategoryProduct_'.$id.'_'.$language;
		parent::__construct();
	}
	
	/**
	 * @return string
	 */
	protected function _getCategoryType(){
		return 'product';
	}
	
	public function getCachingReturnValue(){
		return array(
			'ElementCategoryVideoProducts' => array('id' => $this->getID(), 'language' => $this->_language),
			'ElementListUniversesProducts' => array(array('language' => $this->_language))
		);
	}
	
}
?>