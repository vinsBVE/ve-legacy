<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewList/ViewListMostConsultedOrRecentlyAddedVideoProduct/AbstractViewListMostConsultedOrRecentlyAddedVideoProduct.class.php');
/**
 * @created 15-Oct-2009 4:18:55 PM
 */
class ViewListRecentlyAddedVideoProducts extends AbstractViewListMostConsultedOrRecentlyAddedVideoProduct {
	/*
	 *  numeric value retrieved from IDDico database so we can control the layout for site+lang in subcategory pages
	 *  We cannot override PRODUCT_COUNT already declared in Universe context
	 */
	protected $_prodCount = 0;

	public function __construct($lang, $catId='', $prodCount=0) {
		$this->_prodCount = $prodCount;
		parent::__construct($lang, $catId);
	}

	protected function getUniqueID() {} //TODO

	protected function getElementData() {
        $this->elementData = array ();
	}
}
?>