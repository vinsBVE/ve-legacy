<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageOtherSitemapIndex extends AbstractPageXml {
	
	public function init(){
		$this->_language = Application::getLanguage();
		$this->_xmlListPath = Application::getPathBeginning().'/sitemap_'.Application::getSiteId();
		parent::init();
	}
	
	
	public function getRenderedContent(){
		$url = Application::getUrl();
		$file = Application::getPathBeginning().'/'.$url;
		$render = "";
		if(file_exists($file)) {
			$render = file_get_contents($file);
		}
		$this->sendHttpHeaders();
		return $render;
	}
}


?>