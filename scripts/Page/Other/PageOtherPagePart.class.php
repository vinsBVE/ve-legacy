<?php

require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListPagePart.class.php');

class PageOtherPagePart extends AbstractPageHtml {
	
	/**
	 * List of arguments sent on url
	 * @var array
	 */
	protected $_args;
	/**
	 * Current letter filter on KwRef list
	 * @var string
	 */
	protected $_pagePart;
	/**
	 * Current page offset
	 * @var int
	 */
	protected $_page = 0;
	
	
	public function init() { 
		$this->_args = Application::getCurrentUrlTool()->getArgs(); 
		if( isset($this->_args['PagePart']) ){
			$this->_pagePart = $this->_args['PagePart'];
		}
		if(isset($this->_args['page'])) {
			$this->_page = (int)$this->_args['page'];
		}  
		parent::init();
	}
	
	protected function getHtmlBody() {
		$viewListPagePart = Application::createObject("ViewListPagePart",array($this->_pagePart, $this->_language, $this->_page));
		 
		return 	'
		<div class="align-center list-title">
			<span style="font-weight: bold">'.$viewListPagePart->pageTitle.'</span> <br/>
			<span>'.$viewListPagePart->pageSubTitle.'</span><br/><br/>
            <p style="text-align: justify">'.$viewListPagePart->pageDescription.'</p><br/>
        </div>'. 
		$viewListPagePart->getRenderedContent(); 
	}
	protected function getTitle(){
		$viewListPagePart = Application::createObject("ViewListPagePart",array($this->_pagePart, $this->_language, $this->_page));
		$title = $viewListPagePart->pageTitle;
		return $title;
	}
}

?>