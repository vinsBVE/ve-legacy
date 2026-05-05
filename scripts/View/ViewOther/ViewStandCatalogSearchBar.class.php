<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/AbstractViewSearchBar.class.php');

class ViewStandCatalogSearchBar extends AbstractViewSearchBar {

	protected $_companyId;
	protected $_companyName;

	public function __construct($id, $language, $additionalData){
		$this->_companyId = $additionalData['_companyId'];
		$this->_companyName = $additionalData['_companyName'];
		parent::__construct($id, $language, $additionalData);
	}

	protected function getElementData(){
		$this->generateUrlFormat = '/pdf/incatsoc/'.$this->_companyName.'/'.$this->keywordMarker.'-'.$this->_companyId.'.html';
		$this->generateUrlBase = LibUrl::getBaseUrl('pdf');
	}

	protected function getUniqueID() {} //TODO

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewStandCatalogSearchBar.tpl.css');
	}
}
?>