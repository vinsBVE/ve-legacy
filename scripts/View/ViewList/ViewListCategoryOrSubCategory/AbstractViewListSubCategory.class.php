<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategoryOrSubCategory.class.php');

abstract class AbstractViewListSubCategory extends AbstractViewListCategoryOrSubCategory {
	protected $_catId = '';
	protected $_title = '';
	/**
	 * Improvment #3137
	 * hidden section name tag for SEO
	 * @var string
	 */
	protected $_seoSectionName;


	public function __construct($catId, $lang, $categoryTitle = '', array $subCatList = array(), $section = '') {
		$this->ID = 'not null';
		$this->_catId = $catId;
		$this->_title = $categoryTitle;
		$this->_language = $lang;
		$this->elementData = $subCatList;
		$this->_seoSectionName = $section;
		parent::__construct();
	}

	protected function getElementData() {
		if(count($this->elementData) == 0) {
			$elementListSubCategories = $this->_getElementListSubCategoriesClass();
			require_once(Application::getPathBeginning().'/scripts/Element/ElementList/'.$elementListSubCategories.'.class.php');
			$elementListSubCategories = Application::createObject($elementListSubCategories, array($this->_catId, $this->_language));
			$elementData = $elementListSubCategories->getDynamicFilteredDataList(Application::getVisitor()->getCountryId(), false);
			$this->_title = $elementListSubCategories->getCatTitle();
		}
		else {
			$elementData = $this->elementData;
			$this->elementData = array();
		}

		foreach($elementData as $i=>$data) {
			if(array_key_exists('productsCount', $data) && $data['productsCount'] > 0) {
				$this->elementData[] = $data;
			}
		}
	}

	abstract protected function _getElementListSubCategoriesClass();
	abstract protected function _getSubCategoryUrl($subCatId, $subCatTitle, $catId = '', $catTitle = '');

	public function getHeader() {
		return '
		<div class="group-list hoverizeList">
			<ul>';
	}

	public function getSubView($subcat) {
		$catId = $this->_catId;
		if(isset($subcat['catId'])){
			$catId = $subcat['catId'];
		}

		$catTitle = $this->_title;
		if(isset($subcat['catTitle'])){
			$catTitle = $subcat['catTitle'];
		}

		$url = $this->_getSubCategoryUrl($subcat['id'], $subcat['title'], $catId, $catTitle);

		return '
                        <li>
                            <img src="'.LibUrl::getUrlSubCatPicture($subcat['id']).'" alt="'.$subcat["singTitle"].'" class="hidden group-list-img" />
                            <span class="sous-titre cat"><a href="' . $url . '">' . $this->_seoSectionName.$subcat['title'] . '</a></span>
                        </li>';
	}

	public function getFooter() {
		return '
			</ul>
			<div></div>
		</div>';
	}

	public function includeJS() {
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hoverizeList.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hrefizer.js');
		$this->registerEndEval('hoverizeList', ' $(".hoverizeList").hoverizeList();', 'window');
		$this->registerEndEval('hrefizer-group-list-entry', '$.hrefizer();');
	}
}
?>