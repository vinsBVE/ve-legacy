<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageCaptcha extends AbstractPageHtml {
	protected $_language;
	protected $_regenCode = false;
	/**
	 * Nom du captcha (utilise dans les noms d input)
	 */
	protected $name;
	/**
	 * Code 'public' affiché
	 */
	protected $code;
	
	public function init() {
		$this->_language = Application::getLanguage();
		if(Application::isSetRequestParameter('captchaName')){
			$this->name = Application::getRequestParameterValue('captchaName');
		}
		if(Application::isSetRequestParameter('captchaCode')){
			$this->code = Application::getRequestParameterValue('captchaCode');
		}
		parent::init();
	}

	protected function getHtmlBody() {
		require_once(Application::getPathBeginning().'/restricted/lib/LibCaptcha.class.php');
		$captcha= new CaptchaManager( $this->name );
		$captcha->initFromHidden( $this->code );
		$captcha->flushImage();
	}
}
?>
