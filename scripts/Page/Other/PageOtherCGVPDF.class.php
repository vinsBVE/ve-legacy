<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPagePDF.class.php');

class PageOtherCGVPDF extends AbstractPagePDF {

	protected $_language;

	public function init(){
		$this->_language = Application::getLanguage();
		$this->pageHtml = 'https://'.make_url_site($this->_language, 'www').'/pdf/cgv.html';
		$this->pdfFileName = 'cgv_'.$this->_language.'.pdf';
		parent::init();
	}

	/**
	 * @return string
	 */
	protected function getHtmlBody() {}
}
?>