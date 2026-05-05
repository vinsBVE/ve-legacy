<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCategoryProduct.class.php');

class ElementCategoryVideoProducts extends ElementCategoryProduct {
	
	public function getCachingReturnValue(){
		return array(
			'ElementListUniversesVideos' => array(array('language' => $this->_language))
		);
	}
}
?>