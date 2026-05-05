<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');
/**
 * Empty default page used for compatibility: front office <-> back office
 */
 
class PageEmptyDefault extends AbstractPageHtml {
	
	protected $headerDescription = 'This is the default page used only for compatibility';
	
	public function init(){
        return null;
    }
    
	public function _initViewClassName(){
        return null;
    }

	public function getCSM(){
		return $this->getClientScriptManager();
	}
		
	/**
	 * @return string
	 */
	protected function getHtmlBody(){
		return null;
	}
	
	/**
	 * @return string
	 */
	protected function getViewClassName(){
		return null;
	}
	
	/**
	 * @return array
	 */
	protected function initArgsList(){
		return null;
	}
	
	/**
	 * @return string
	 */
	protected function getTitle(){
		return 'Empty default class';
	}
}
?>