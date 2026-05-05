<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageOtherSitemap extends AbstractPageXml {

	public function init(){
		$this->_language = Application::getLanguage();

		$subdomain = "www";
		if(Application::getUrlBeginning()!="" && in_array(Application::getUrlBeginning(), array('www', 'classified', 'news', 'pdf'))) {
			$subdomain = Application::getUrlBeginning();
		}
		$this->_xmlUrlPath = 'sitemap_'.Application::getSiteId().'/'.ucfirst($this->_language).'/'.$subdomain;
		$this->_xmlListPath = Application::getPathBeginning().'/'.$this->_xmlUrlPath;
		$this->elementData = $this->getElementData($this->_xmlListPath);
		parent::init();
	}


	public function getRenderedContent(){
		$render = '<?xml version="1.0" encoding="'.$this->getCharset().'"?>'.
		' <sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.
			$this->_getXmlBody().'
		 </sitemapindex>';
		$this->sendHttpHeaders();
		return $render;
	}

	protected function getCharset(){
		return 'UTF-8';
	}

	protected function _getDataTagContent(){
		return '';
	}


	protected function _getDataTag(){
		return $this->_getXmlItem();
	}

	/**
	 * @return string
	 */
	protected function _getXmlBody(){
		$xmlBody = $this->_getDataTag();
		return $xmlBody;
	}

	protected function _getXmlItem(){
		$item = '';
		if (isset($this->elementData)){
			foreach($this->elementData as $xmlfile){
				if (mb_substr($xmlfile, -4, 0, PROJECT_CHARSET) == ".xml") {
					$item .= '
					<sitemap>
						<loc>https://'.make_url_site($this->_language, Application::getUrlBeginning()).'/'.$this->_xmlUrlPath.'/'.$xmlfile.'</loc>
						<lastmod>'.$this->getLastMod($this->_xmlListPath.'/'.$xmlfile.'').'</lastmod>
					</sitemap>';
				}
			}
		}
		if($item=='') {
			$item .= '
			<sitemap>
			</sitemap>';
		}
		return $item;

	}

	protected function getLastMod($filename) {
		if (file_exists($filename)) {
			return date ("Y-m-d", filemtime($filename));
		}
	}

	protected function getElementData($dir) {
		if (!is_dir($dir))
		{
			return NULL;
		}
		return scandir($dir);
	}
}


?>