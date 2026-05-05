<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageListUniversesProducts extends AbstractPageHtml {
	protected $_currentGlobalTab = ViewHeader::TAB_PRODUCTS;

	protected function getHtmlBody() {
		$this->getCSM()->registerCssFile('/scripts/Page/Universe/PageListUniversesProducts.tpl.css');
		$this->getCSM()->registerScriptJquery();
		$this->getCSM()->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js',
		    '/scripts/Page/Universe/PageListUniversesProducts.js'
			)
		);

        $html = '';

		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUniverses/ViewListUniversesProducts.class.php');
		$universesList = new ViewListUniversesProducts(Application::getLanguage(), $this->_getSEOSectionName());
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListRecentlyAddedProducts.class.php');
		$recentsProductsList = new ViewListRecentlyAddedProducts(Application::getLanguage());
		$html .= '
		    <div id="home-products">' .
		        $universesList->getRenderedContent().'
				<div class="recent-products-list">
					<p class="title">'.Translate(1253).'</p>
					<div class="left-border-'.Application::getSiteId().'">
						<div class="thumbnail-list">
							'.$recentsProductsList->getRenderedContent().'
						</div>
					</div>
				</div>
			</div>
			';

		return $html;
	}

	/**
	 * @return string
	 */
	protected function getTitle(){
		return Translate(898);
	}

	protected function getDescription(){
		return Translate(1851);
	}

	protected function getRobotsCommands(){
		return "NOODP";
	}

}
?>