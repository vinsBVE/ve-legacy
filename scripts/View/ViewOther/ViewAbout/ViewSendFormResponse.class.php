<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/AbstractViewAbout.class.php');

class ViewSendFormResponse extends AbstractView {
	protected $_trans1;
	protected $_trans2;
	
	public function __construct($lang,$trans1,$trans2) {
		$this->_language = $lang;
		if($trans1){
			$this->_trans1 =$trans1;
		}
		else{
			$this->_trans1 = Translate(140);
		}
		if($trans2){
			$this->_trans2 =$trans2;
		}
		else{
			$this->_trans2 = Translate(83);
		}
		parent::__construct();
	}
	/**
	 * 
	 */
	protected function getElementData() {
		
	}

	/**
	 * 
	 */
	protected function initHtmlContent() {
		$imgLogo= LibUrl::getBaseUrl('img',$this->_language).'/2ai/logo-about.gif';
		$imgClose = LibUrl::getBaseUrl('img',$this->_language).'/2ai/close-'.$this->_language.'.gif';
		$html ='
			<script type="text/javascript">
				$(document).ready(function() {
					setTimeout(\'document.location.href="/"\',3000);
				});
			</script>
			<div id= "closeMsg">
			<p ><br><br><br><br>'.$this->_trans1 .'</p>
			<p > '. $this->_trans2 .'</p>
			</div>
		';
		return $html;
	}
	
	protected function includeCSS() {
		parent::includeCSS();                                    
		$this->registerCssFile('/scripts/View/ViewOther/ViewAbout/ViewSendFormResponse.tpl.css');
	}
	
}