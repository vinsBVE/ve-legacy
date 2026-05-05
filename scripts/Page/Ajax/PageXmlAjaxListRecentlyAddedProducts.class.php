<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageXmlAjaxListRecentlyAddedProducts extends AbstractPageXml {
	/**
	 * Définit la catégorie des produits récemment ajoutés à remonter.
	 * 
	 * @var string
	 */
    protected $_catId;
    
	/**
	 * @var int
	 */
	public function init() {
	    $this->_catId = Application::getRequestParameterValue('_catId');
	}
	
	/**
	 * @return string
	 */
	protected function _getDataTagContent(){
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListRecentlyAddedProducts.class.php');
		$recentsProductsList = new ViewListRecentlyAddedProducts(Application::getLanguage(), $this->_catId);
		return $recentsProductsList->getRenderedContent();
	}
}
?>
