<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtmlPrintable.class.php');

class PageOtherCGVHTML extends AbstractPageHtmlPrintable {
	protected $_language;

	public function init(){
		$this->_language = Application::getLanguage();
		parent::init();
	}

	/**
	 * @return string
	 */
	public function getHtmlBody() {
		require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewCGV.class.php');
		$cgv = new ViewCGV($this->_language,true);
		$html = $cgv->getRenderedContent();
		return $html;
	}
}
?>