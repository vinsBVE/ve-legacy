<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementCategory.class.php');

class ElementCategoryNews extends AbstractElementCategory {
	
	/**
	 * @param string $id
	 * @param string $lang
	 */
	public function __construct($id, $language){
		$this->_catId = $id;
		$this->_language = $language;
		$this->ID = 'ElementCategoryNews_'.$id.'_'.$language;
		parent::__construct();
	}
	
	/**
	 * @return string
	 */
	protected function _getCategoryType(){
		return 'news';
	}
	
	public function getCachingReturnValue(){
		return array(
			'ElementListUniversesNews' => array(array('language' => $this->_language))
		);
	}
}
?>
