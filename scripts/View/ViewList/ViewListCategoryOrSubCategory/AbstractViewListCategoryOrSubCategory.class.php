<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');
/**
 * @created 15-Oct-2009 6:03:19 PM
 */
abstract class AbstractViewListCategoryOrSubCategory extends AbstractViewList {

	protected function initHtmlContent() {
		if(count($this->elementData) == 0) {
			return '';
		}
		return parent::initHtmlContent();
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategoryOrSubCategory.tpl.css');
	}
}
?>