<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/AbstractViewListResultSet.class.php');

abstract class AbstractViewListResultSetProductsGroupedByCompany extends AbstractViewListResultSet {

	/**
	 * @var int
	 */
	const MAX_DISPLAYED_ROW_PER_PAGE = 12;
	/**
	 * @var string
	 */
	protected $_searchedSentence;
	/**
	 * @var string
	 */
	protected $_displayMode = 'tile';
	/**
	 * @var int
	 */
	protected $_firstVisibleCompanyOffset = false;
	/**
	 * @var int
	 */
	protected $_lastVisibleCompanyOffset = false;
	/**
	 * @var int
	 */
	protected $_pagesCount = false;
	/**
	 * @var int
	 */
	protected $_currentPage = 0;
	/**
	 * @var int
	 */
	protected $_totalProducts = 0;
	/**
	 * @var int
	 */
	protected $_totalCompanies = 0;
	/**
	 * @var string
	 */
	protected $_searchHeaderHtml = '';
	/**
	 * @return array
	 */
	protected function _getElementsToDisplay(){
        if (isset($this->elementData[$this->_currentPage])) {
            return $this->elementData[$this->_currentPage];
        }
        return NULL;
	}

	/**
	 * @return string
	 */
	public function getHeader()
    {
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

		$cmpCount = $this->_getTotalCompanyCount();
		$cmpLabel = ($cmpCount<=1)? Translate(111, $this->_language) : Translate(1937, $this->_language);
		$prodCount = $this->getTotalElementCount();
		$idText = 77;
		if( $prodCount <= 1 ){ //if single or no result, label is in singular form
			$idText = 1942;
		}
		$prodLabel = $textCleaningHelper->ucFirst(Translate($idText, $this->_language));
		$this->_resultSetLabel = '<strong>' . $prodCount.'</strong> '.$prodLabel ;
		$this->_searchHeaderHtml = parent::getHeader();

		if($prodCount > 0){
            $this->_searchHeaderHtml .= '
					<div class="clear"></div>
					<div class="resultset-sub-header-wrapper">
						<div class="left">' .
                            $this->_resultSetLabel . ' | <strong>' . $this->_getPaginationCountLabel() . '</strong> ' . $cmpLabel . '
						</div>
						<div class="right">
    						<div class="resultset-icon tile-icon'.($this->_displayMode == 'tile' ? ' current' : '').'" id="tile">&nbsp;</div>
    						<div class="resultset-icon thumb-icon'.($this->_displayMode == 'thumbnail' ? ' current' : '').'" id="thumbnail">&nbsp;</div>
						</div>
					</div>
			';
		}
		return '';
	}

	public function getSearchHeaderHtml(){
		return $this->_searchHeaderHtml;
	}
	protected function getDebugInfo($argsList){
		if(Application::getContext()=='DEV'){
			$debugInfo = 'title="
&lt;pre style=\'text-align:left\'&gt;
[companyID]   =&gt; '.$argsList['companyID'].'
[companyName] =&gt; ' . htmlentities($argsList['companyName'], ENT_COMPAT, PROJECT_CHARSET) . '
   -----------------------------------------
[companyStatutCom]      =&gt; '.Permissions::getLabel($argsList['companyStatutCom']).'('.$argsList['companyStatutCom'].')
[maxProductCoefficient] =&gt; '.$argsList['MaxProductCoefficient'].'
[productCount]          =&gt; '.count($argsList['productsList']).'
   -----------------------------------------
Sorting:
array_multisort(
	$sortStatutComIsDowngraded, SORT_ASC,
	$sortMaxProductCoefficient, SORT_DESC, SORT_NUMERIC,
	$sortProductCount,          SORT_DESC, SORT_NUMERIC,
	$sortCompanyName,           SORT_ASC,  SORT_STRING
);&lt;/pre&gt;"';

			//ToolTip
			$this->registerScriptFile('/lib/jquery/plugins/jquery.tipTip.js');
			$this->registerEndEval('resultSetDebugDisplay', '$(".resultset-company-action > img").tipTip({maxWidth:"500px"});');
			//ToolTip CSS
			$this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
			$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');

		}else{
			$debugInfo='';
		}
		return $debugInfo;
	}

	public function getBody(){
		$htmlBody = '';
		$dataToBeDisplayed = $this->_getElementsToDisplay();

		if( is_array($dataToBeDisplayed) && count($dataToBeDisplayed) ){
			foreach($dataToBeDisplayed as $row => $dataCompany){
				$companyBlock = array();
				foreach($dataCompany as $companyID => $data){
					$companyBlock[] = $this->getSubView($data);
				}
				$htmlBody .= implode("\n", $companyBlock).$this->getSeparator();
			}
		}
		return $htmlBody;
	}

	public function getSeparator(){
		return '
				<div class="product-line-separator"></div>
		';
	}

	/**
	 * To link Element and sub view
	 * @param array $listeArgs
	 * @return string
	 */
	protected function getSubView($argsList){

		$companyId 		= $argsList['companyID'];
		$companyName 	= $argsList['companyName'];
		$productIds 	= $argsList['productIds'];
		$countProducts 	= count($argsList['productsList']);

		require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
		$urlCompanyLogo = LibUrl::getUrlCompanyLogo('pp', $companyId);

		$subViewName = false;
		if($this->_displayMode == 'tile'){
			$subViewName = 'ViewListResultSetProductsDisplayedAsTile';
		}
		elseif($this->_displayMode == 'thumbnail'){
			$subViewName = 'ViewListResultSetProductsDisplayedAsThumbnail';
		}

		$html = '';
		if($subViewName !== false){
			require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/'.$subViewName.'.class.php');
			$subView = Application::createObject($subViewName,array($companyId, $this->_language, $productIds, 0, $countProducts));
			$subView->setDebugInfo($argsList['productsList']);
			$debugInfo = $this->getDebugInfo($argsList);
			if($this->_displayMode == 'thumbnail' && $countProducts < 3){
				if ($countProducts == 2){
				$html .= '
					<div class="resultset-company-bloc-2products">';
				}
				if ($countProducts == 1){
				$html .='
					<div class="resultset-company-bloc-1products">';
				}
			}
			else {
				$html .= '
					<div class="resultset-company-bloc">';
			}

			$html .='
						<div class="outer-logo-wrapper">
							<div class="middle-logo-wrapper">
								<div class="inner-logo-wrapper resultset-company-action"  id="R'.$companyId.'">
									<img src="'.$urlCompanyLogo.'" alt="' . htmlentities($companyName, ENT_COMPAT, PROJECT_CHARSET) . '" '.$debugInfo.'/>
								</div>
							</div>
						</div>
						'.$subView->getRenderedContent().'
					</div>';
		}
		return $html;
	}

	public function getFooter(){
		require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewPagination/ViewPaginationNumeric.class.php');
		$viewPaginationNumeric = new ViewPaginationNumeric(self::MAX_DISPLAYED_ROW_PER_PAGE, $this->_totalCountData, $this->_firstOffset, $this->_urlKey, $this->_urlParameters, $this->_postFormName);
		return '
					<div class="pagination-wrapper">
						'.$viewPaginationNumeric->getRenderedContent().'
					</div>
				</div>';
	}

	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/button.tpl.css');
		$this->registerCssFile('/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProductsGroupedByCompany.tpl.css');
		$this->registerCssFile('/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProductsGroupedByCompany' . ucfirst($this->_displayMode) . '.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$js = '
			$(".resultset-icon").click( function(){
				var displayMode = $(this).attr("id");
				setCookie("mode",displayMode);
				var newUrl = "https://'.make_url_site(Application::getLanguage()).Application::getUrl().'";
				var form = $.getForm("'.$this->_postFormName.'");
				$(form).attr("action", newUrl);
				$(form).submit();
			});';
		$this->registerStartEval("displayModeManagement",$js);
	}

	/**
	 * @return string
	 */
	protected function _getPaginationCountLabel(){
		return $this->_getTotalCompanyCount();
	}

	/**
	 * @return int
	 */
	public function getTotalElementCount(){
		return $this->_totalProducts;
	}

	/**
	 * @return int
	 */
	protected function _getTotalCompanyCount(){
		return $this->_totalCompanies;
	}

	/**
	 * @return int
	 */
	protected function _getFirstVisibleCompanyOffset(){
		return $this->_firstVisibleCompanyOffset;
	}

	/**
	 * @return int
	 */
	protected function _getLastVisibleCompanyOffset(){
		return $this->_lastVisibleCompanyOffset;
	}

	/**
	 * @return int
	 */
	protected function _getPagesCount(){
		if($this->_pagesCount === false){
			$this->_pagesCount = count($this->elementData);
		}
		return $this->_pagesCount;
	}

	protected function _initPagesCount($elementListResultSetProduct){
		$dataToBeDisplayed = $this->_getElementsToDisplay();

		// get first and last company offset
		$companyIDs = $elementListResultSetProduct->getCompanyIDs();
		$firstVisibleCompanyId = reset($companyIDs);
		$lastVisibleCompanyId = end($companyIDs);

		$this->_firstVisibleCompanyOffset 	= $dataToBeDisplayed[0][$firstVisibleCompanyId]['companyIndex'];
		$this->_lastVisibleCompanyOffset 	= $dataToBeDisplayed[count($dataToBeDisplayed)-1][$lastVisibleCompanyId]['companyIndex'];

		//take the total rows from the datalist for the pagination
		$totalRow = 0;
		foreach($this->elementData as $page => $rows){
			$totalRow += count($rows);
		}
		// get other details
		$this->_totalCountData 	= $totalRow;    //$elementListResultSetProduct->getTotalRows();
		$this->_totalProducts 	= $elementListResultSetProduct->getTotalProducts();
		$this->_totalCompanies	= $elementListResultSetProduct->getTotalCompanies();
	}

	protected function getElementData(){}

	public function getTotalPages(){
		return $this->_getPagesCount();
	}
}
?>
