<?php
require_once(Application::getPathBeginning().'/scripts/cookies.fun.php');
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');
//include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
class PageOtherGetStatImg extends AbstractPageHtml {
	var $_language;
	var $_type = "nb_vis";
	var $SITE_ID;
	var $SITE_NAME;
	public function init(){
        // on utilise le mode d'affichage en "preview"
        $this->_isPreview = true;
        
	    $this->_language = Application::getLanguage();
		$this->SITE_ID = Application::getSiteId();
		$this->SITE_NAME = Application::getSiteName();
		if(Application::isSetRequestParameter('type')){
		$this->_type = Application::getRequestParameterValue('type');
		}
		parent::init();
	}
	
	protected function getTitle(){
		return "";
	}
	
	protected function getHtmlBody(){
		header("Content-Type: image/jpeg");
		$f = strtotime("now -1 month");
		$img = LibUrl::getBaseUrl('img',$this->_language).'/2ai/stat/'.$this->_type.date("Ym",$f).'.png';
		if( !file_exists($img) ){
			$str = Application::getPathBeginning().'/scripts/gen_stat_png.php '.$this->SITE_ID.' '.$this->SITE_NAME.' '.$this->_language;
    		if(strstr($this->_type,'nb_vis'))
        		exec("php -q -f ".$str." nb_vis");
        	if(strstr($this->_type,'repart_serv'))
       			exec("php -q -f ".$str." repart_serv");
   			if(strstr($this->_type,'repart_geo'))
       			exec("php -q -f ".$str." repart_geo");
}
		return readfile($img);
	}
	
	protected function getHtmlBodyTop(){
		return "";
	}
	
	protected function getHtmlBodyBottom(){
		return "";
	}
}
?>
