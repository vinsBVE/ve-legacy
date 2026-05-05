<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

abstract class AbstractViewListUniverses extends AbstractViewList {

	/**
	 * Improvment #3137
	 * hidden section name tag for SEO
	 * @var string
	 */
	protected $_seoSectionName;
	
	public function __construct($lang, $section = '') {
		$this->ID = 'Universes';
		$this->_language = $lang;
		$this->_seoSectionName = $section;
		parent::__construct();
	}

	public function getHeader() {
		return '
			<div class="universes-list">';
	}

	public function getFooter() {
		return '
			</div>';
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUniverses/AbstractViewListUniverses.tpl.css');
	}
}