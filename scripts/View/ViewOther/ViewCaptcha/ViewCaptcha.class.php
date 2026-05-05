<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/AbstractView.class.php');

class ViewCaptcha extends AbstractView {
	
	protected $_name;
	protected $_cryptedCode;
	
	public function __construct($lang, $name, $code) {
		$this->ID = get_class($this);
		$this->_language = ($lang)? $lang : Application::getLanguage();

		$this->_name = $name;
		$this->_cryptedCode = $code;

		parent::__construct();
	}
	
	protected function getElementData() {}
	/**
	 * 
	 */
	protected function initHtmlContent() {
		$hidden	= '<input type="hidden" name="'.$this->_name.'_check" id="'.$this->_name.'_check" value="'.$this->_cryptedCode.'" />';
		
		$img 	= '<img id="'.$this->_name.'_img" src="https://'.make_url_site( $this->_language ).'/scripts/captcha.php?captchaName='.urlencode($this->_name).'&amp;captchaCode='.$this->_cryptedCode.'" alt="" />';
		
		$refresh = '<img class="reloadCaptchaButton captcha-img" id="button_'.$this->_name.'" src="https://'.make_url_site( $this->_language, "img" ).'/images_'.Application::getSiteId().'/2ai/refresh.gif" alt="" />';
		
		$html = '
			<div class="ad-field-captcha">
				<div class="ad-field-name"> </div>
				<div class="ad-field-captcha-input">'.$img.' '.$refresh.'</div>
				'.$hidden.'
			</div>
		';
		return $html;
	}
	
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewCaptcha/ViewCaptcha.tpl.css');
	}
	
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
		
		$script = '
		$(function() {
			$(".reloadCaptchaButton").css("cursor", "pointer").click( function(){
				var postValSplitter = (this.id).split("_");
				var name 		= postValSplitter[1];

				var url = "/ajax/ajaxCaptchaCode.xml";
				var params = {
					cryptedCode : "'.$this->_cryptedCode.'"
				};
				var callback2 = function(data){
					if(data){
						document.getElementById( name + \'_check\' ).value = data;
						document.getElementById( name + \'_img\' ).src = \'https://'.make_url_site( $this->_language ).'/scripts/captcha.php?captchaCode=\' + data;
					}
				};
				$(this).ajaxer(url, params, callback2);
			});
		});
		';
		$this->registerStartEval('reloadCaptcha.click', $script);
	}
}