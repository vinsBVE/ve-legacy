<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

abstract class AbstractViewListGroupSubCategories extends AbstractViewList {
	protected $_catId = '';
	protected $_catTitle = '';
	protected $_separationColumn = '';
	/**
	 * Improvment #3137
	 * hidden section name tag for SEO
	 * @var string
	 */
	protected $_seoSectionName;
	/**
	 * Array of cat or subcat array.
	 * $elementData = array(
	 *     0 => array( // first group
	 *         0 => array(
	 *             'id'            => 491,
	 *             'title'         => 'Flow sensors',
	 *             'productsCount' => 29),
	 *         1 => array(
	 *             'id'            => 844,
	 *             'title'         => 'Flow switches',
	 *             'productsCount' => 38),
	 *         ...),
	 *     1 => array( // second group
	 *         0 => array(
	 *             'id'            => 491,
	 *             'title'         => 'Flow sensors',
	 *             'productsCount' => 29),
	 *         1 => array(
	 *             'id'            => 844,
	 *             'title'         => 'Flow switches',
	 *             'productsCount' => 38),
	 *         ...),
	 *     ...)
	 * 
	 * @var unknown_type
	 */
	protected $elementData = array();

	public function __construct($catId, $lang, $section = '') {
		$this->_catId = $catId;
		$this->_language = $lang;
		$this->_seoSectionName = $section;
		parent::__construct();
	}

	protected function getElementData() {
		if(mb_strlen($this->_catTitle, PROJECT_CHARSET) == 0) {
			$elementCategory = $this->_getElementCategoryClass();
			require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$elementCategory.'.class.php');
			$elementCategory = Application::createObject($elementCategory, array($this->_catId, $this->_language));
			$this->_catTitle = $elementCategory->getTitle();
		}
		if(count($this->elementData) == 0) {
		
			$elementListSubCategories = $this->_getElementListSubCategoriesClass();
	
			require_once(Application::getPathBeginning().'/scripts/Element/ElementList/'.$elementListSubCategories.'.class.php');
			$elementListSubCategories = Application::createObject($elementListSubCategories, array($this->_catId, $this->_language));
			if("souscat" == Application::getCurrentUrlTool()->getKey()){
                $this->_separationColumn = $elementListSubCategories->getSeparationColumn();
            }else{
                $this->_separationColumn = "";
            }
			$rawList = $elementListSubCategories->getDynamicFilteredDataList(Application::getVisitor()->getCountryId(), false);
			$groupRank = 0;
			while($subCat = array_shift($rawList)) {
				if(preg_match('/^-+$/', $subCat['title']) or empty($subCat['title'])) {
					$groupRank++;
				}
				else {
					$this->elementData[$groupRank][] = $subCat;
				}
			}
		}
	}

	abstract protected function _getElementCategoryClass();
	abstract protected function _getElementListSubCategoriesClass();
	abstract protected function _getSubViewClass();

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	}
	public function getHeader() {
		return '
			<div class="universes-list">';
	}

	protected function getSubView($subCatList) {
		$subViewClass = $this->_getSubViewClass();
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/'.$subViewClass.'.class.php');
		$subView = new $subViewClass($this->_catId, $this->_language, $this->_catTitle, $subCatList);
		return $subView->getRenderedContent();
	}
	
	protected function getNewSubView($subView) {
		return $subView->getRenderedContent();
	}

	public function getFooter() {
		return '
			</div>';
	}
	
	public function getBody(){
		$htmlBody = '';
		$subCategoryListDetail = $this->getCompleteSubCategoryListDetail();
		if( is_array($subCategoryListDetail) && count($subCategoryListDetail) ){
			$totalLineAllowedEachColumn = (int)( $subCategoryListDetail['total'] / 2 );
			foreach( $subCategoryListDetail['detail'] as $index => $detail ){
				$firstTD[] = $this->getNewSubView($detail['obj']);
			}
			$firstTD = implode($this->getSeparator(), $firstTD);
			
			$htmlBody = $firstTD;
		}
		return $htmlBody;
	}
	
	protected function getCompleteSubCategoryListDetail(){
		$subCategoryListDetail = array();
		if(is_array($this->elementData) && count($this->elementData)){
			$elementsToDisplay = $this->_getElementsToDisplay();
			if(is_array($elementsToDisplay) && count($elementsToDisplay)){
				$totalSubCategory = 0;
				foreach($elementsToDisplay as $index => $data){
					$subCategoryViewClass = $this->_getSubViewClass();
					require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/'.$subCategoryViewClass.'.class.php');
					$objSubCategoryList = Application::createObject($subCategoryViewClass,array($this->_catId, $this->_language, $this->_catTitle, $data, $this->_seoSectionName));
					$subCategoryListDetail['detail'][$index]['obj'] = $objSubCategoryList;
					$subCategoryListDetail['detail'][$index]['totalLine'] = count($objSubCategoryList->elementData);
					$totalSubCategory += count($objSubCategoryList->elementData);
				}
				$subCategoryListDetail['total'] = $totalSubCategory;
			}
		}
		return $subCategoryListDetail;
	}
}
?>