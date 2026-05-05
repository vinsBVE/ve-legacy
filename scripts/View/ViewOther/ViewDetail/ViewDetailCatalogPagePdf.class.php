<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/ViewDetail/AbstractViewDetailCatalogPage.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/ElementUnit/ElementCatalogPage.class.php');
class ViewDetailCatalogPagePdf extends AbstractViewDetailCatalogPage{

	public function initHtmlContent(){
		parent::initHtmlContent();
		return '<iframe src="http://pdf.'.Application::getUrlMiddle().'.com/pdf/repository_'.Application::getSiteId().'/'.$this->_companyId.'/'.$this->_catalogId.'_'.($this->_pageId ? $this->_pageId : '1').'.pdf" style="width:100%;height:100%;" frameborder="0" id="pdfiframe"></iframe>';
	}

	public function includeCSS(){
		parent::includeCSS();
		Application::getPage()->getCSM()->registerCssFile('/scripts/View/ViewOther/ViewDetail/ViewDetailCatalogPagePdf.tpl.css');
	}
	
}
?>