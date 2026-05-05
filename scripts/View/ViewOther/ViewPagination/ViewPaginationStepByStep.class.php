<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/ViewPagination/AbstractViewPagination.class.php');
/**
 * @created 15-Oct-2009 3:07:44 PM
 */
class ViewPaginationStepByStep extends AbstractViewPagination {
	
	protected $perLabel;
	
	protected function getElementData() {
		parent::getElementData();
		$this->perLabel = 'sur';
	}
	
	protected function initHtmlContent() {
		$html = '
			<div class="pagination-by-step">
				<a href="#" class="previous">&lt;</a>
				<span>'.$this->currentPage.' sur '.$this->totalPages.'</span>
				<a href="#" class="next">&gt;</a>
			</div>
		';
		return $html;
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewOther/ViewPagination/ViewPaginationStepByStep.tpl.css');
	}
}
?>