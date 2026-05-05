<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPage.class.php');

abstract class AbstractPageTxt extends AbstractPage {
	
	/**
	 * @return string
	 */
	public function getRenderedContent(){
		$render = $this->_getTxtBody();
		$this->sendHttpHeaders();
		return $render;
	}
        
	/**
	 * The contents of the text file
	 */
	protected function _getTxtBody(){
		return;
	}	

	protected function sendHttpHeaders(){
		header("Content-Type: text/plain");	
	}
}
?>