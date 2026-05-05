<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListDetailUsefulLinks.class.php');
/**
 * @created 15-Oct-2009 4:01:55 PM
 */
class ViewListUsefulLinks extends AbstractViewList {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->rows = 3;
		$additionnalData=null;
		$listArgs1 = array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'HeaderTitleText' => 'Fair Industry'
		);
		$listArgs2 = array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'HeaderTitleText' => 'Websites for industry'
		);
		$listArgs3 = array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'HeaderTitleText' => 'Industrial Press'
		);

		$this->arrayListArgs = array($listArgs1, $listArgs2, $listArgs3);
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
		$subView = new ViewListDetailUsefulLinks($listArgs );
		$subView->_headerTitle = $listArgs['HeaderTitleText'];
		return $subView->getRenderedContent();
	}
}
?>