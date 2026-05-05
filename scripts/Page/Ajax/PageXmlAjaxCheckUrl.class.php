<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageXmlAjaxCheckUrl extends AbstractPageXml {
	protected $_url;
	protected $_urlTool = false;
	
	public function init(){
		$this->_url = Application::getRequestParameterValue('urlToLoad');
		
		include_once(Application::getPathBeginning().'/scripts/UrlTool.class.php');
		$this->_urlTool = new UrlTool(false, $this->_url);
	}
	
	protected function _getDataTagContent() {
		return $this->_getRealUrl();
	}
	
	/*
	 * Traitement de l'URL
	 */
	protected function _getRealUrl(){
		$url = $this->_url;
		
		$urlInfos = $this->_urlTool->getInfoFromUrl($this->_urlTool->getRequestUrl() );
		if($urlInfos['HttpStatus'] != 200){
			$url = $urlInfos['urlRedir'];
		}
		
		return $url;
	}
}