<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewVideoProduct.class.php');
define("PRODUCT_COUNT", intval(Translate(2028))); // constant value for number of product videos to be displayed
/**
 * @created 15-Oct-2009 4:18:27 PM
 */
abstract class AbstractViewListMostConsultedOrRecentlyAddedVideoProduct extends AbstractViewList {
	protected $cols = 2;
	protected $title;
	protected $moreLabel;

	public function __construct($lang, $catId='') {
		$this->ID = 'not null';
		$this->_language = $lang;
		$this->_catId = $catId;
		parent::__construct();
	}

	public function getHeader() {
		$title = Translate(1922);
		return '
			<div class="preview-video-product-list">
				<p class="title">' . $title . '</p>';
	}

	protected function getSubView($productId) {
		$subView = new ViewUnitPreviewVideoProduct($productId, $this->_language);
		return $subView->getRenderedContent();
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
		$this->registerCssFile('/scripts/View/ViewList/ViewListMostConsultedOrRecentlyAddedVideoProduct/AbstractViewListMostConsultedOrRecentlyAddedVideoProduct.tpl.css');
    }
}
?>