<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
/**
 * @created 15-Oct-2009 4:02:05 PM
 */
class ViewListLinksListExample extends AbstractViewList {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$additionnalData=null;
		$link1	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'WebLink' => 'North America and Latin',
			'TotalLink' => 28
		);
		$link2	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'WebLink' => 'Europe, Africa, Middle East',
			'TotalLink' => 112
		);
		$link3	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'WebLink' => 'Asia, Oceania',
			'TotalLink' => 17
		);
		$this->rows = 3;

		$this->arrayListArgs=array($link1, $link2, $link3);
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
		$subView = '<div class="linksListContainer">
						<div class="linksListWebLink"><span class="pointer">'.$listArgs['WebLink'].'</span></div>
						<div class="linksListTotalLink"><span>'.$listArgs['TotalLink'].'</span></div>
					</div>';
		return $subView;
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewList/ViewListLinks/ViewListLinksExample.css');
	}

}
?>