<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageOtherCGV extends AbstractPageHtml {

	protected $_language;

	public function init(){
		$this->_language = Application::getLanguage();
		parent::init();
	}

	/**
	 * @return string
	 */
	protected function getHtmlBody() {
		require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewCGV.class.php');
		$cgv = new ViewCGV($this->_language);
		$print = mb_strtoupper(Translate(288, $this->_language), PROJECT_CHARSET);
		$html = '
		<div class="right">
			<a style="font-size: 8px;font-weight:normal;" href="https://'.make_url_site($this->_language,'www').'/pdf/cgv.php">
				'.$print.'<img style="margin:0 10px;vertical-align:baseline;" alt="'.$print.'" src="https://'.make_url_site($this->_language,'img').'/images_'.Application::getSiteId().'/layout/print.png"/>
			</a>
		</div>
		'.$cgv->getRenderedContent();
		return $html;
	}
}
?>