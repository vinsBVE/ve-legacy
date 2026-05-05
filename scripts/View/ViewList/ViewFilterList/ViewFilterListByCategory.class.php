<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewFilterList/AbstractViewFilterList.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/ViewUnitCategoryOrSubCategory.class.php');
/**
 * @created 15-Oct-2009 4:30:44 PM
 */
class ViewFilterListByCategory extends AbstractViewFilterList{
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$listeArgs1= "Category 123";
		$this->arrayListArgs=array($listeArgs1,$listeArgs1,$listeArgs1,$listeArgs1,$listeArgs1);
		
	}
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
	}
	/**
	 * to link Element and sub view
	 */	
    protected function getSubView($listeArgs) {
        $subView='<div>'.$listeArgs.'</div>';
        return $subView;
    }
	
	/**
	 * There is not footer in a list category News
	 */
	public function getFooter() {
		return '';
	}
	/**
	 * There is not footer in a list category News
	 */
	public function getHeader() {
		return '<span>Catégorie connexe</span><br/>';
	}
	protected function initHtmlContent() {
		return parent::initHtmlContent();
	}	
}
?>
