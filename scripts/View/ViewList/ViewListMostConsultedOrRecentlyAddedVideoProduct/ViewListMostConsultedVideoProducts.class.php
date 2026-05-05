<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListMostConsultedOrRecentlyAddedVideoProduct/AbstractViewListMostConsultedOrRecentlyAddedVideoProduct.class.php');
/**
 * @created 15-Oct-2009 4:19:06 PM
 */
class ViewListMostConsultedVideoProducts extends AbstractViewListMostConsultedOrRecentlyAddedVideoProduct {
	
	protected function getUniqueID() {} //TODO
	
	protected function getElementData() {
		parent::getElementData();
		$this->title = 'Les plus consultes';
	}
	
}
?>