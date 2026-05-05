<?php
/**
 * Parent class that manages pagination
 * => February 3, 2010
 * => BW
 */
require_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

class AbstractViewUnitPagination extends AbstractView {

	/**
	 * How pagination will be displayed ( numeric or alphabetic )
	 * @var string
	 */
	protected $_paginationType;
	/**
	 * Current page
	 * @var int
	 */
	protected $_currentPage = 0;
	/**
	 * Total element to be displayed per page
	 * @var int
	 */
	protected $_maxElementPerPage;
	/**
	 * Total element to be displayed
	 * @var int
	 */
	protected $_totalElementCount;
	/**
	 * Current offset
	 * @var int
	 */
	protected $_currentElementOffset;
	/**
	 * Url key for generating URL
	 * @var string
	 */
	protected $_urlKey;
	/**
	 * Url parameters for generating URL
	 * @var array
	 */
	protected $_urlParameters = array();
	/**
	 * Total pages
	 * @var int
	 */
	protected $_totalPagesCount;
	/**
	 * @var string
	 */
	protected $_postFormName = false;
	/**
	 * @var boolean
	 */
	//protected $_addOneOffset = false;
	/**
	 * @param string $type
	 * @param int $maxElementPerPage
	 * @param int $totalElementCount
	 * @param int $currentElementOffset
	 * @param string $urlKey
	 * @param array $urlParameters
	 * @param string $postFormName [optional]
	 */
	public function __construct($type, $maxElementPerPage, $totalElementCount, $currentElementOffset, $urlKey, $urlParameters, $postFormName = false/*, $addOneOffset = false*/){
		$this->_paginationType = $type;
		$this->_maxElementPerPage = $maxElementPerPage;
		$this->_totalElementCount = $totalElementCount;
		$this->_currentElementOffset = $currentElementOffset;
		$this->_urlKey = $urlKey;
		$this->_urlParameters = $urlParameters;
		$this->_urlParameters['bypass']=true;
		if( $type == 'numeric' && $this->_currentElementOffset > 0 ){
			//$this->_currentPage = floor($this->_currentElementOffset / $this->_maxElementPerPage);
			$this->_currentPage = $this->_currentElementOffset - 1;
		}
		$this->_postFormName = $postFormName;
		if($this->_postFormName !== false){
			$script = '
				$(".pagination a").click(function(event){
					event.preventDefault();
					var newUrl = $(this).attr("href");
					var form = $.getForm("'.$this->_postFormName.'");
					$(form).attr("action", newUrl);
					$(form).submit();
				});
			';
			$this->registerEndEval('pagination-link-override', $script);
		}
		/*$this->_addOneOffset = $addOneOffset;*/
	}

	protected function getElementData(){
		$this->_firstPage = 0;
		$this->_lastPage = $this->_getTotalPageCount() - 1;
	}

	public function initHtmlContent(){
		return '';
	}

	/**
	 * @param int $elementOffset
	 * @return string
	 */
	protected function _getPageUrl($elementOffset){
		switch($this->_paginationType){
			case 'numeric' 		:
									$this->_urlParameters['page'] = $elementOffset;
									break;
			case 'alphabetic' 	:
									$this->_urlParameters['Lettre'] = $elementOffset;
									break;
			default 			:
									break;
		}
		return Application::getCurrentUrlTool()->getFullUrl($this->_urlKey, $this->_urlParameters);
	}

	/**
	 * @return int
	 */
	protected function _getTotalPageCount(){
		if($this->_maxElementPerPage > 0){
			$this->_totalPagesCount = (int)ceil($this->_totalElementCount / $this->_maxElementPerPage);
		}
		else{
			$this->_totalPagesCount = 1;
		}
		return $this->_totalPagesCount;
	}

	/**
	 * @return string
	 */
	protected function _renderCurrentItem(){
		switch($this->_paginationType){
			case 'numeric' 		:
									$currentPage = $this->_currentPage + 1;
									break;
			case 'alphabetic' 	:
									$currentPage = $this->_currentElementOffset;
									break;
			default 			:
									break;
		}
		return '
					<a class="current" href="javascript:void(0);">'.$currentPage.'</a>';
	}

	/**
	 * @return string
	 */
	protected function _renderHiddenPages(){
		return '
					<span>...</span>';
	}

	/**
	 * @return string
	 */
	protected function _renderItemGoToFirst(){
		return '
					<a href="'.$this->_getPageUrl($this->_firstPage).'">1</a>';
	}

	/**
	 * @return string
	 */
	protected function _renderItemGoToLast(){
		/*$lastOffset = $this->_currentElementOffset + (($this->_lastPage - $this->_currentPage) * $this->_maxElementPerPage);
		if($this->_addOneOffset && $this->_currentPage == 0){
			$lastOffset += 1;
		}*/
		return '
					<a href="'.$this->_getPageUrl($this->_getTotalPageCount()).'">'.$this->_getTotalPageCount().'</a>';
	}

	/**
	 * @return string
	 */
	protected function _renderItemGoToNext(){
		/*$nextOffset = $this->_currentElementOffset + $this->_maxElementPerPage;
		if($this->_addOneOffset && $this->_currentPage == 0){
			$nextOffset += 1;
		}*/
		$nextOffset = $this->_currentPage + 2;
		return '
					<a class="next" href="'.$this->_getPageUrl($nextOffset).'">
						'.Translate(1909).' <span>&gt;</span></a>';
	}

	/**
	 * @return string
	 */
	protected function _renderItemGoToPrevious(){
		/*$previousOffset = $this->_currentElementOffset - $this->_maxElementPerPage;*/
		$previousOffset = $this->_currentElementOffset - 1;
		return '
					<a class="previous" href="'.$this->_getPageUrl($previousOffset).'">
						<span>&lt;</span></a>';
	}

	/**
	 * @return string
	 */
	protected function _renderItemGoToPage($nbPage){
		switch($this->_paginationType){
			case 'numeric' 		:
									/*$elementOffset = $this->_currentElementOffset + (($nbPage - $this->_currentPage) * $this->_maxElementPerPage);
									if($this->_addOneOffset && $this->_currentPage == 0){
										$elementOffset += 1;
									}*/
									$elementOffset = $pageString = $nbPage + 1;
									break;
			case 'alphabetic' 	:
									$elementOffset = $pageString = chr($nbPage);
									break;
			default 			:
									break;
		}
		return '
					<a href="'.$this->_getPageUrl($elementOffset).'">'.$pageString.'</a>';
	}

	/**
	 * @see AbstractView::includeJS();
	 */
	protected function includeJS() {
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.formManipulator.js');
	}
}
?>