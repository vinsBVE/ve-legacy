<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageAboutAdvertising extends AbstractPageHtml {
	
	protected $_language;
	protected $_currentTab;
	
	public function init() {
		$this->_currentTab ="Advertising";
		$this->_language = Application::getLanguage();
		parent::init();
	}

	protected function getHtmlBody() {
		require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/ViewAboutAdvertising.class.php');
		$aboutAdvertising = new ViewAboutAdvertising($this->_language, array('currentTab'=>$this->_currentTab));
		$html = $aboutAdvertising->getRenderedContent();
		return $html;
	}
}
?>