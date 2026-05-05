<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageXmlAjaxCaptchaCode extends AbstractPageXml {
	protected $_name;
	
	public function init() {
		if(Application::isSetRequestParameter('cryptedCode')) {
			$this->_name = Application::getRequestParameterValue('cryptedCode');
		}
	}

	protected function _getDataTagContent() {
		require_once(Application::getPathBeginning().'/restricted/lib/LibCaptcha.class.php');
		$captcha= new CaptchaManager($this->_name);
		$captcha->genereCode();
		return $captcha->getCryptedCode();
	}
}
?>