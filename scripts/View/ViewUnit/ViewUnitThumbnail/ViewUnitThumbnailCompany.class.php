<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
/**
 * @created 15-Oct-2009 3:34:27 PM
 */
class ViewUnitThumbnailCompany extends AbstractViewUnitThumbnail {

	/**
	 * Total product images on display
	 * @var int
	 */
	const MAX_VISIBLE_COMPANY_PRODUCT_IMAGE = 3;
	/**
	 * Total associated kwref
	 * @var int
	 */
	const MAX_VISIBLE_PRODUCT_ASSOCIATED_KWREF = 8;
	/**
	 * Company's ID
	 * @var string
	 */
	protected $_companyId;
	/**
	 * Company's Name
	 * @var string
	 */
	protected $_companyName;

	/**
	 * List of company's products image url
	 * @var array
	 */
	protected $_productImgUrl = array();
	/**
	 * List of KWRef associated with company's products
	 * @var array
	 */
	protected $_associatedKWRef = array();


	public function __construct($companyId, $language, $additionalData){
		$this->ID = $companyId;
		$this->_language = $language;
		$this->_companyId = $companyId;
		parent::__construct($additionalData);
	}

	protected function getElementData()
        {
            //----------------- get complete data -----------------
            require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');
            require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementKwRefSociete.class.php');

            $arrKWRefSoc = ElementKwRefSociete::getKWRefSocByCompanyId($this->_companyId, Application::getLanguage());

            $elementCompany = Application::createObject("ElementCompany", array($this->_companyId, $this->_language, true));
            $this->_companyName = $elementCompany->getCompanyName();
            $CompanyProductGroupedByKwRef = $elementCompany->getElementListCompanyProductGroupedByKwRef();
            $dataListKWRef = $CompanyProductGroupedByKwRef->getDataList();
            //----------------- get associated KWRef & Product Images -----------------
            require_once (Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
            $i = 1;
            foreach ($dataListKWRef as $index => $dataKWRef) {
                // On vérifie l'existence dun KWRef / Soc pour ce couple.
                $urlKWRefSoc = '';
                foreach ($arrKWRefSoc as $elementKWRefSoc) {
                    if($elementKWRefSoc->getKwRefId() === $index){
                        $urlKWRefSoc = $elementKWRefSoc->getUrl();
                        break;
                    }
                }

                /*
                 * There are a lot of products in 'productList' for each KWRef.
                 * But we will only get one product per each KWRef
                 */
                $productList = $dataKWRef['productList'];
                // get only the first product in the list
                reset($productList);
                $productID = key($dataKWRef['productList']);

                // get associated KWRef
                $this->_associatedKWRef[$productID] = array(
                    'name' => $dataKWRef['_nomKwRef'],
                    'url' => $urlKWRefSoc
                );

                // On stocke l'url de l'image principale du produit.
                $this->_productImgUrl[$productID] = LibUrl::getFrontMainProductPictureUrl($productList[$productID]['_productId'],
                                                                    'pp',
                                                                    $productList[$productID]['_title']
                                                                );

                if($i == self::MAX_VISIBLE_PRODUCT_ASSOCIATED_KWREF){
                        break;
                }
                $i++;
            }
            $this->_productImgUrl = array_unique($this->_productImgUrl);
        }

	protected function initHtmlContent() {
        IOCManager::initialize();
        $iocManagerInstance = IOCManager::getContainerInstance();
        $companyService = $iocManagerInstance->getComponent('CompanyService');
        $urlHelper = $iocManagerInstance->getComponent('UrlHelper');
        $shortCompanyBean = $companyService->getShortCompanyBean($this->_companyId, WebContextManagerImpl::getSiteId(), $this->_language);
        $url = Application::getCurrentUrlTool()->getDebRequestUrl() . '/prod/' . $urlHelper->treatStringForUrl(mb_strtolower($shortCompanyBean->getName(), PROJECT_CHARSET), $this->_language) . '-' . $this->_companyId . '.html';

		$html = '
			<div class="thumbnail company-thumbnail" id="TN'.$this->_companyId.'">
				<div class="outer-wrapper company-logo">
					<div class="middle-wrapper">
						<div class="inner-wrapper">
							<div class="logo">'.parent::initHtmlContent().'</div>
						</div>
					</div>
				</div>
				<div class="outer-wrapper company-name">
					<div class="middle-wrapper">
						<div class="inner-wrapper">
							<div class="title">
								<a href="'.$url.'">' . (mb_strlen($this->_title, PROJECT_CHARSET) > 34 ? mb_substr($this->_title, 0, 29, PROJECT_CHARSET).'...' : $this->_title).'</a>
							</div>
						</div>
					</div>
				</div>
			</div>'.$this->getToolTipHtml();
		return $html;
	}

	protected function getAlternativeText() {
		return LibUrl::urlTextEncode($this->_title);
	}

	protected function getSource() {
		return LibUrl::getBaseUrl('img', $this->_language).'/logo-pp/L'.$this->_companyId.'.gif';
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompany.tpl.css');
		$this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.tipTip.js');
		$this->registerStartEval("ToolTip",'
				$(".hiddenToolTip").each(function(){
					var companyID = ($(this).attr("id")).replace("toolTip","");
					$("#TN"+companyID).attr("title",$(this).html());
				});
				$(".company-thumbnail").tipTip({maxWidth: "290px", keepAlive:true});');
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js'
			)
		);

		$scriptHover = '
			$(".company-thumbnail").hoverize({linkSelector:"a", defaultOverCssClass:"rollover-Borders"});
		';
		$this->registerEndEval('hover-company-thumbnail-entry', $scriptHover);
		$this->registerEndEval('hrefizer-company-thumbnail-entry', '$.hrefizer();');
	}

	protected function getToolTipHtml(){
		$html = '';
		if (count($this->_associatedKWRef)) {
			$html = '<div id="toolTip' . $this->_companyId . '" class="hiddenToolTip">
						<div class="toolTip">
							<table cellpadding="2">
								<tr>
									<td class="companyName" valign="top">
										<span>' . $this->_companyName . '</span>
									</td>
									<td rowspan="2" class="prodImg">';
			$_toBeDisplayedImageUrl = array_slice($this->_productImgUrl, 0, self::MAX_VISIBLE_COMPANY_PRODUCT_IMAGE, TRUE);
			foreach ($_toBeDisplayedImageUrl as $i => $url) {
				$addedStyle = '';
				if ($i != 0) {
					$addedStyle = 'margin-top: 2px;';
				}
				$html .= '<img alt="'.$this->_associatedKWRef[$i]['name'].'" src="'.$url.'" />';
			}
                        $html .= '</td>
								</tr>
								<tr>
									<td valign="top">
										<ul>';
                        foreach ($this->_associatedKWRef as $key => $kwref) {
                            if (!empty($kwref['url'])) {
                                $html .= '<li>&gt;&nbsp;<a href="'.$kwref['url'].'">'.$kwref['name'].'</a></li>';
                            } else {
                                $html .= '<li>&gt;&nbsp;'.$kwref['name'].'</li>';
                            }
                        }
                            $html .= '</ul>
									</td>
								</tr>
							</table>
						</div>
					</div>';
		}
		return $html;
	}
}

?>
