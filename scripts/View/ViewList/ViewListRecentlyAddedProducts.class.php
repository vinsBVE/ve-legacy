<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

/**
 * @created 15-Oct-2009 3:57:27 PM
 */
class ViewListRecentlyAddedProducts extends AbstractViewList {
	protected $product_count = 3;

	/**
	 * Définit la catégorie des produits récemment ajoutés à remonter.
	 *
	 * @var string
	 */
	protected $_catId;

	public function __construct($lang, $catId = null) {
		$this->ID = 'ViewListRecentlyAddedProducts';
		$this->_language = $lang;
		$this->_catId    = $catId;

        if('di' == Application::getSiteId()){
            if (NULL === $catId) {
                $this->product_count = 5;
            } else {
                $this->product_count = 4;
            }
        } elseif ('me' == Application::getSiteId()) {
            $this->product_count = 3;
        } else {
            if (NULL === $catId) {
                $this->product_count = 4;
            } else {
                $this->product_count = 3;
            }
        }

        parent::__construct();
	}

	/**
	 * to link Element and sub view
	 */
	public function getSubView ($args) {
		$productName = $args['productName'];
		if ((mb_strlen($productName, PROJECT_CHARSET) < 1) || ($productName == '-')) {
			$productName = $args['productNameEn'];
		}
		$additionnalData = array(
			'_title' 	=> $productName,
			'_companyId'   	=> $args['companyId'],
			'_companyName' 	=> $args['companyName'],
			'_nameKWRef' 	=> $args['_nameKWRef'],
			'_description' 	=> $args['_description']);

		require_once Application::getPathBeginning() . '/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailRecentlyAddedProducts.class.php';
		$view = new ViewUnitThumbnailRecentlyAddedProducts($args['productId'], $this->_language, $additionnalData);
		return $view->getRenderedContent();
	}
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		require_once Application::getPathBeginning().'/scripts/Element/ElementList/ElementListRecentlyAdded/ElementListRecentlyAddedProducts.class.php';
		$productsList = Application::createObject('ElementListRecentlyAddedProducts', array($this->_language, $this->_catId));
		$elementData  = $productsList->getDataList();
		if (!is_array($elementData)) {
		    return FALSE;
        }
		shuffle($elementData);
		// @TODO generate $start with page in additionnal data for pagination
		$offset = 0;
		$this->elementData = array_slice($elementData, $offset, $this->product_count, false);
	}

	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
    }

	public function getHeader() {
		return '';
	}

	public function getFooter() {
		return '';
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListRecentlyAddedProducts.tpl.css');
	}

    /**
     * Enregistre les scripts js de la vue.
     *
     * @see AbstractView::includeJS()
     *
     * @return void
     */
    protected function includeJS() {
        $this->registerScriptFile('/scripts/View/ViewList/ViewListRecentlyAddedProducts.js');
        $this->registerHeadVar('recentProductDescription', array());
    }
}
?>
