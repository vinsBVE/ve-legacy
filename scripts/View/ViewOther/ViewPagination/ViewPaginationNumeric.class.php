<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/ViewPagination/AbstractViewUnitPagination.class.php');
/**
 * => February 3, 2010
 * => BW
 */
class ViewPaginationNumeric extends AbstractViewUnitPagination {
	/**
	 * @var int
	 */
	protected $_pageRange = 5;
	/**
	 * @var int
	 */
	protected $_start;
	/**
	 * @var int
	 */
	protected $_stop;
	/**
	 * @var array
	 */
	protected $_startEval = array();
	/**
	 * @var array
	 */
	protected $_headVar = array();
	
	/**
	 * @param int $maxElementPerPage
	 * @param int $totalElementCount
	 * @param int $currentElementOffset
	 * @param string $urlKey
	 * @param array $urlParameters
	 * @param string $postFormName [optional]
	 */
	public function __construct($maxElementPerPage, $totalElementCount, $currentElementOffset, $urlKey, $urlParameters, $postFormName = false){
		parent::__construct("numeric", $maxElementPerPage, $totalElementCount, $currentElementOffset, $urlKey, $urlParameters, $postFormName);
	}
	
	protected function getElementData() {
		parent::getElementData();
		$this->_pageRange = 5;
		$this->_start = $this->_currentPage - $this->_pageRange;
		if( $this->_start < 0 ){
			$this->_start = 0;
		}
		$this->_stop = $this->_currentPage + $this->_pageRange;
		if( $this->_stop > $this->_lastPage ){
			$this->_stop = $this->_lastPage;
		}
	}
	
	/**
	 * @return string
	 */
	public function initHtmlContent() {
		$html = "";
		if( $this->_lastPage != 0 ){
			$html = '';
			if( $this->_currentPage > 0 ){
				$html .= $this->_renderItemGoToPrevious();
			}
			if( $this->_start > 0 ){
				$html .= $this->_renderItemGoToFirst();
				if( $this->_start > 1 ){
					$html .= $this->_renderHiddenPages();
				}
			}
			for($i=$this->_start; $i<=$this->_stop; $i++){
				if( $i == $this->_currentPage ){
					$html .= $this->_renderCurrentItem();
				}
				else{
					$html .= $this->_renderItemGoToPage($i);
				}
			}
			if( $this->_stop < $this->_lastPage ){
				if( $this->_lastPage > ($this->_stop + 1) ){
					$html .= $this->_renderHiddenPages();
				}
				$html .= $this->_renderItemGoToLast();
			}
			if( $this->_currentPage < $this->_lastPage ){
				$html .= $this->_renderItemGoToNext();
			}
			$html .= '
			</div>';
		}

		return $html;
	}

	/**
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewPagination/ViewPaginationNumeric.tpl.css');
	}
}
?>