<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategoryOrSubCategory.class.php');

abstract class AbstractViewListCategory extends AbstractViewListCategoryOrSubCategory {
	
	protected function getViewClass() {}

	public function includeJS() {
		parent::includeJS(); 
		$this->registerScriptJquery();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hoverizeList.js');
		$this->registerEndEval('hoverizeList', ' $(".hoverizeList").hoverizeList();', 'window');
		$this->registerEndEval('hrefizer-hoverizelist-entry', '$.hrefizer();');
	}
}	
?>