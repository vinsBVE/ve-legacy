<?php
require_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

abstract class AbstractViewList extends AbstractView {
	/**
	 * Count of cols
	 * @var int
	 */
	protected $cols = false;
	/**
	 * Count of rows
	 * @var int
	 */
	protected $rows = 0;
	/**
	 * List of arguments used to make ViewUnit or other (setup is doing by method getElementData)
	 * @var array
	 */
	protected $elementData = null;
	/**
	 * First offset of displayed list
	 * @var int
	 */
	protected $_firstOffset = 0;
	/**
	 * @var int
	 */
	protected $_maxElementToDisplayPerPage = false;

	/**
	 * Get the body of list
	 * @return string
	 */
	public function getBody(){
		$htmlBody = '';
		if(is_array($this->elementData) && count($this->elementData)){
			$elementsToDisplay = $this->_getElementsToDisplay();
			if(is_array($elementsToDisplay) && count($elementsToDisplay)){
				$list = array();
				if($this->cols === false){
					foreach($elementsToDisplay as $data){
						$list[] = $this->getSubView($data);
					}
					$htmlBody = implode($this->getSeparator(), $list);
				}
				else{
					$htmlBody = '';
					$cols = (int)$this->cols;
					$rows = (int)$this->rows;
					if($rows == 0){
						$rows = 1;
					}
					if($cols == 0){
						$cols = ceil($this->getTotalElementCount() / $rows);
					}
					else{
						$rows = ceil($this->getTotalElementCount() / $cols);
					}
					reset($elementsToDisplay);
					$htmlBody = '<table class="subview-table">';
					for($r = 0; $r < $rows; $r++){
						$htmlBody .= '<tr>';
						for($c = 0; $c < $cols; $c++){
							if($data = current($elementsToDisplay)){
								$htmlBody .= '<td class="subview-td">'.$this->getSubView($data).'</td>';
								next($elementsToDisplay);
							}
							else{
								$htmlBody .= '<td class="subview-empty-td">&nbsp;</td>';
							}
						}
						$htmlBody .= '</tr>';
					}
					$htmlBody .= '</table>';
				}
			}
		}else if($this instanceof ViewListResultSetProductsDisplayedAsTile){
		    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewProduct.tpl.css');
    	    $this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
    		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
		}
		return $htmlBody;
	}

	/**
	 * Get the first offset of displayed list
	 * @return int
	 */
	protected function _getFirstOffset(){
		return $this->_firstOffset;
	}

	/**
	 * Get the Last offset of displayed list
	 * @return int
	 */
	protected function _getLastOffset(){
		if($this->_getMaxElementToDisplayPerPage() === false){
			$lastOffset = $this->getTotalElementCount() - 1;
		}
		else{
			$lastOffset = $this->_getMaxElementToDisplayPerPage() + $this->_getFirstOffset() - 1;
			if($lastOffset >= $this->getTotalElementCount()){
				$lastOffset = $this->getTotalElementCount() - 1;
			}
		}
		return $lastOffset;
	}

	/**
	 * Get the count of view displayable per page
	 * @return int
	 */
	protected function _getMaxElementToDisplayPerPage(){
		return $this->_maxElementToDisplayPerPage;
	}

	/**
	 * @return int
	 */
	protected function _getCurrentPageIndex(){
		$currentPage = 0;
		if($this->_getMaxElementToDisplayPerPage() !== false && $this->_getMaxElementToDisplayPerPage() > 0){
			$currentPage = (int)floor($this->_getFirstOffset() / $this->_getMaxElementToDisplayPerPage());
		}
		return $currentPage;
	}

	/**
	 * Get the count of Element into the ElementList associate
	 * @return int
	 */
	public function getTotalElementCount(){
		return count($this->elementData);
	}

	/**
	 * @return array
	 */
	protected function _getElementsToDisplay(){
		$elementsToDisplay = array();
		if($this->_getMaxElementToDisplayPerPage() > 0){
			$maxElementToDisplayPerPage = $this->_getMaxElementToDisplayPerPage();
		}
		else{
			$maxElementToDisplayPerPage = $this->getTotalElementCount();
		}
		$elementIdsToDisplay = array_slice(array_keys($this->elementData), $this->_getFirstOffset(), $maxElementToDisplayPerPage, true);
		if(count($elementIdsToDisplay) > 0){
			foreach($elementIdsToDisplay as $elementId){
				if(isset($this->elementData[$elementId])){
					$elementsToDisplay[$elementId] = $this->elementData[$elementId];
				}
			}
		}
		return $elementsToDisplay;
	}

	/**
	 * To link Element and sub view
	 * @param array $listArgs
	 */
	protected function getSubView($listArgs){}

	/**
	 * a separator for each element of list
	 * @return string
	 */
	public function getSeparator(){
		return '';
	}

	/**
	 * Get the footer of list
	 * @return string
	 */
	public function getFooter(){
		return '';
	}

	/**
	 * Get the header of list
	 * @return string
	 */
	public function getHeader(){
		return '';
	}

	/**
	 * Initialize attribute htmlcontent
	 * @return string
	 */
	protected function initHtmlContent(){
		//body must be called before header and footer
		$body = $this->getBody();
		return $this->getHeader().$body.$this->getFooter();
	}
}
?>