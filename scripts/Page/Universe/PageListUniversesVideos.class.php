<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

/**
 * @deprecated since version Refonte recherche VENG
 */
class PageListUniversesVideos extends AbstractPageHtml {
	protected $_currentGlobalTab = ViewHeader::TAB_VIDEOS;

	protected function getHtmlBody() {
		$this->getCSM()->registerCssFile('/scripts/Page/Universe/PageListUniversesVideos.tpl.css');
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUniverses/ViewListUniversesVideos.class.php');
		$universesList = new ViewListUniversesVideos(Application::getLanguage(), $this->_getSEOSectionName());

		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListMostConsultedOrRecentlyAddedVideoProduct/ViewListRecentlyAddedVideoProducts.class.php');
		$recentsNews = new ViewListRecentlyAddedVideoProducts(Application::getLanguage(), '', intval(Translate(2028)));

        $intTotalVideos = $this->_countItemsElement->countItem["productVideo"];
        $html = '<h1 id="homepage">' . str_replace('%%NbVideoLg%%', '<span class="ProductVideoCountAjaxToReplace">' . $intTotalVideos . '</span>', Translate(2491)) . '</h1>';

		$html .= $universesList->getRenderedContent().
				$recentsNews->getRenderedContent();
		return $html;
	}

	/**
	 * @return string
	 */
	protected function getTitle(){
		return Translate(1344).' - '.Translate(146);
	}

	protected function getDescription(){
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php');
		$headerCountItem = new ElementHeaderCountItem(Application::getLanguage());
		$headerDescription = str_replace("[nombre de vidéos]", $headerCountItem->countItem['productVideo'], Translate(1860));
		return $headerDescription;
	}
}
?>
