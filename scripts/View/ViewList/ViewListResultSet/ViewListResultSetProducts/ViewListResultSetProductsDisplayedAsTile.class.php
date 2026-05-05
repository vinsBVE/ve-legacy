<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProducts.class.php');

class ViewListResultSetProductsDisplayedAsTile extends AbstractViewListResultSetProducts {
	
	/**
	 * To link Element and sub view
	 * @param $listArgs
	 */
	protected function getSubView($productId){
		require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewProduct.class.php');
		$subView = new ViewUnitPreviewProduct($productId, $this->_language, $this->_debugInfo[$productId], $this->_ajaxifier);
		return $subView->getRenderedContent();
	}
	
	/**
	 * @return string
	 */
	protected function _getDisplayMode(){
		return 'tile';
	}
}
?>