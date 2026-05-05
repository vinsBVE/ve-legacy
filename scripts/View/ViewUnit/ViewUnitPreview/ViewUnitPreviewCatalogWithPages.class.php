<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');
/**
 * @created 15-Oct-2009 3:47:32 PM
 */
class ViewUnitPreviewCatalogWithPages extends AbstractViewUnit {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->catwp_imgurl 	= "http://img.nauticexpo.fr/pdf/repository_ne/30082/lian-ya-inflatable-boat-12828_1.jpg";
		$this->catwp_logo 		= "http://img.nauticexpo.fr/images_ne/logo-pp/qingdao-lian-ya-boat-co-ltd-L30082.gif";
	}
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
	}
	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {
		$html = '
				<div class="previewCatalogWithCatalog">
					<div class="cataloglogo">
						<img src="'.$this->catwp_logo.'" alt=""/>
					</div>
					<div class="catalogPages">';
					foreach(range(0, 18) as $number) {
						$html .= '<div class="resImg"><img src="'.$this->catwp_imgurl.'" alt=""/></div>';
					}
		$html .= '	</div>
				</div>';
		$html .= '<div class="clear"></div>';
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
	    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewCatalogWithPages.css');
	}	
}
?>