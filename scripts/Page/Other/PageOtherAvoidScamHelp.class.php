<?php
/**
 * Created on : March 15, 2010
 * ~ BW ~
 */
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageOtherAvoidScamHelp extends AbstractPageHtml {
	
	public function init(){
        // on utilise le mode d'affichage en "preview"
        $this->_isPreview = true;
        
		$this->getCSM()->registerCssFile('/scripts/Page/Other/PageOtherAvoidScamHelp.tpl.css');
		parent::init();
	}
	
	protected function getTitle(){
		return Application::getSiteLabel()." - ".Translate(1672);
	}
	
	protected function getHtmlBody(){
			return '
			<div class="scam-help">
				'.Translate(1668, Application::getLanguage()).'
			</div>';
	}
	
	protected function getHtmlBodyTop(){
		return "";
	}
	
	protected function getHtmlBodyBottom(){
		return "";
	}
}
?>