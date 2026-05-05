<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
/**
 * @created 15-Oct-2009 4:02:05 PM
 */
class ViewListLinksImagesExample extends AbstractViewList {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$additionnalData=null;
		$listeArgs1	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'LinkImage' => 'http://img.directindustry.com/images_di/photo-p/articulated-assembly-robot-101069.jpg'
		);
		$listeArgs2	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'LinkImage' => 'http://img.directindustry.com/images_di/logo-pp/abell-howe-crane-L19167.gif'
		);
		$listeArgs3	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'LinkImage' => 'http://img.directindustry.com/images_di/logo-pp/aoli-pump-manufacture-co-ltd-L57041.gif'
		);
		$this->rows = 3;

		$this->arrayListArgs=array($listeArgs1, $listeArgs2, $listeArgs3, $listeArgs1, $listeArgs2, $listeArgs3);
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
		$subView = '<div class="linksImageContainer">
						<img src="'.$listArgs['LinkImage'].'" class="pointer"/>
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