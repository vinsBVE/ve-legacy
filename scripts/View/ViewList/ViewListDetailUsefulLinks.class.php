<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListLinks/ViewListLinksImagesExample.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListLinks/ViewListLinksListExample.class.php');
/**
 * @created 15-Oct-2009 4:02:05 PM
 */
class ViewListDetailUsefulLinks extends AbstractViewList {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->cols = 2;
		$additionnalData=null;
		$listArgs = array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'HeaderTitleText' => 'Industrial Fairs'
		);
		if(empty($this->_headerTitle) ){
			$this->_headerTitle = $listArgs['HeaderTitleText'];
		}

		$this->arrayListArgs = array($listArgs);
	}
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
		return rand(1000,2000);
	}
	/**
	 * to link Element and sub view
	 */
	public function getSubView($listArgs) {
		$images = new ViewListLinksImagesExample($listArgs );
		$list = new ViewListLinksListExample($listArgs );

		$subView = '<div class="listDetailContainer">
						<div class="listDetailImages">'.$images->getRenderedContent().'</div>
						<div class="listDetailTexts">'.$list->getRenderedContent().'</div>
					</div>';
		return $subView;
	}
	/**
	 * header of list
	 */
	public function getHeader() {
		return '<div class="recentAd"><span>'.$this->_headerTitle.'</span></div>';
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewList/ViewListUsefulLinks.css');
	}
}
?>