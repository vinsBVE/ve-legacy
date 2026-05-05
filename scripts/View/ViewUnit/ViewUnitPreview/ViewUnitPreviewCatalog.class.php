<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');

class ViewUnitPreviewCatalog extends AbstractViewUnit {
	/**
	 * @var int
	 */
	protected $_catalogId = 0;
	/**
	 * @var string
	 */
	protected $_catalogName = '';
	/**
	 * @var int
	 */
	protected $_catalogPageCount = 0;
	/**
	 * @var int
	 */
	protected $_catalogLanguage = '';
	/**
	 * @var int
	 */
	protected $_companyId = 0;
	/**
	 * @var string
	 */
	protected $_companyName = '';

	/**
	 * @param int $id The pdf ID
	 * @param string $lang The preview language
	 */
	public function __construct($id, $lang) {
		$this->ID = get_class($this);
		$this->_language = $lang;
		$this->_catalogId = (int)$id;
		parent::__construct();
	}

	/**
	 * View needs datas and this methos is used to set up data with  Element
	 */
	protected function getElementData() {
		require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCatalog.class.php');
		$elementCatalog = Application::createObject("ElementCatalog", array($this->_catalogId, $this->_language));
		$this->_catalogName = $elementCatalog->getTitle();
		$this->_catalogPageCount = $elementCatalog->getPages();
		$this->_catalogLanguage = $elementCatalog->getPdfLanguage();
		$this->_companyId = (int)$elementCatalog->getCompanyId();
		$this->_companyName = $elementCatalog->getCompanyName();
	}

	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {
		if(TRUE === empty($this->_companyId)){
			return '';
		}
		$data = array(
			'NomSoc' => $this->_companyName,
			's' => $this->_companyId,
			'IDProduit' => $this->_catalogId
		);
		$viewURl =  Application::getCurrentUrlTool()->getFullUrl("standListOtherCatalog", $data);
		$catalogUrl = Application::getCurrentUrlTool()->getFullUrl("pageCatalog", array('IDProduit' => $this->_catalogId, 'language' => $this->_catalogLanguage));

                if ('ae' === WebContextManagerImpl::getSiteId() || strtolower($this->_catalogLanguage) === strtolower(Application::getLanguage())) {
                    $catalogHref = ' href="'. $catalogUrl .'" ';
                } else {
                    $catalogHref = ' rel="'. LibUrl::getJsUrl($catalogUrl) .'" ';
                }

		// show flag En for English PDF when we are NOT on .com
		$flagEn = '';
		if($this->_language != 'En' && $this->_catalogLanguage == 'En'){
			$flagEn = '<img alt="" src="/images_' . Application::getSiteId() . '/layout/flag-en.gif">';
		}
		$html = '
            <div class="super-container-catalog">
				<div class="preview-catalog">
					<div class="pdf-preview">
						<a rel="'.LibUrl::getJsUrl($catalogUrl).'">
							<img src="'.LibUrl::getUrlCatalogPicture('p', $this->_companyId, $this->_catalogId, $this->_catalogName, 1).'" alt="'.$this->_catalogName.'" />
						</a>
					</div>
					<div class="center">
							<a ' . $catalogHref . '>
								<strong>'.str_replace("&", "&amp;",$this->_catalogName).'</strong>
							</a>
						<p>'.$this->_catalogPageCount.' '.($this->_catalogPageCount==1?Translate(379):Translate(653)).'</p>
						'.$flagEn.'
					</div>
					<div class="company-logo">
						<a rel="'.LibUrl::getJsUrl($viewURl).'">
							<img src="'.LibUrl::getUrlCompanyLogo('pp', $this->_companyId).'" alt="'.$this->_companyName.'" />
						</a>
					</div>
                </div>
				<p class="stand-link">
				    <a class="stand-all-catalogue" href="'.$viewURl.'">'.Translate(1920).' ' . $this->_companyName  . '</a>
				</p>
            </div>
				';
		return $html;
	}

	/**
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewCatalog.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js'
			)
			);

		$scriptHover = '
			$(".preview-catalog").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
		';
		$this->registerEndEval('hover-preview-catalog-entry', $scriptHover);
		$this->registerEndEval('hrefizer-preview-catalog-entry', '$.hrefizer();');

	}
}
?>
