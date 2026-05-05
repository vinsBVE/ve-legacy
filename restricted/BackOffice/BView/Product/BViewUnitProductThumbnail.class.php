<?php
BackOffice::includeBFile('BView/Product/BViewUnitProduct.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibLanguage.class.php');
require_once VE_COMMONS_CONFIG_PATH . "enums/AnnouncerComStatusEnum.class.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/UserTypeEnum.class.php";

class BViewUnitProductThumbnail extends BViewUnitProduct{

	public $display_HtmlAllLinkButton = true;

	public $additional_onclick = '';			//define action when clicking on the thumbnail
	public $additional_html = '';				//append additional html to the thumbnail
	public $additional_title = '';				//define title of thumbnail

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /**
     * Service Produit.
     *
     * @var ProductService
     */
    private $_productService;

    /**
     * Prix associé au produit.
     *
     * @var PriceBean
     */
    private $_priceBean;

    /**
     * Helper pour l'affichage des prix.
     *
     * @var PricesDisplayHelper
     */
    private $_pricesDisplayHelper;

    /**
     * Service des annonceurs.
     *
     * @var AnnouncersService
     */
    private $_announcersService;

    /**
     * Gestionnaire des labels i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

    public function __construct(BClassProduct $product, $view, $containerID, $order, PriceBean $priceBean = NULL) {
		parent::__construct($product, $view, $containerID, $order);
		$this->videoEditable=false;
        $this->_priceBean = $priceBean;

        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        $this->_pricesDisplayHelper = Application::getIocComponent("PricesDisplayHelper");

        // Initialisation du statut de spécialisation du produit.
        $siteBean = WebContextManagerImpl::getSiteBean();
        $this->_productService = Application::getIocComponent('ProductService');
        $intProductId = TypeCaster::toInteger($product->getProductID());
        $specializedStatus = $this->_productService->getSpecializedStatus($intProductId, $siteBean->getName());
        $product->setSpecializedStatus($specializedStatus);
        $this->_announcersService = Application::getIocComponent("AnnouncersService");
        $this->_labelManager = Application::getIocComponent('LabelManager');
	}

	public function header(){
		return '<li class="product_thumbnail" id="product_' . $this->product->getProductID() . '">';
	}

	public function footer(){
		return '</li>';
	}

	public function getRenderedContent() {
        $this->initialize_helpZone();
        $productName = $this->product->getName(Application::getLanguage());

        if ('De' === Application::getLanguage()) {
            $productName = $this->_textCleaningHelper->removeSectionSign($productName);
        }

        $specification = $this->product->getSpecification();
		if (!empty($specification) && $specification != ' ') {
			if (mb_strlen($specification, PROJECT_CHARSET) > 21) { // Trimming model name (keep within two line)
				$specificationthumbnail = '<span style="color:#BDBDBD;">' . $this->trimProductName($specification, 21) . '</span>';
            } else {
				$specificationthumbnail = '<span style="color:#BDBDBD;">' . $specification . '</span>';
            }
		} else {
			$specification = '';
		}

        // On verifie si le produit est marqué comme nouveau pour afficher l'icone.
        $imgIcoTag = '';
        if($this->product instanceof BClassProduct){
            $imgIcoTag = $this->product->renderNewIcon();
        }

		$noOfChar = 30; // Trimming specification name (keep within three line).
	    try {
            $strRenderHtmlProductImage = $this->renderProductImage($this->product->getMainPicture('pp'), 'title="'.$this->additional_title . '" class="productImage" id="productImageSmall_' . $this->product->getProductID() . '" ' . $this->additional_onclick);
        } catch (Exception $e) {
            $strRenderHtmlProductImage = $this->renderDefaultProductImage($this->product->getNoImage('pp'), 'title="'.$this->additional_title . '" class="productImage" id="productImageSmall_' . $this->product->getProductID() . '" ' . $this->additional_onclick);
        }

        $styleSpecialty = '';
        if (BackOffice::isAdmin()) {
            if (FALSE === $this->product->isSpecialty()) {
                $styleSpecialty = 'border: 2px solid lightblue;';
            }
        }

        $isHighlighted = $this->product->itProduct->isHighlighted();

        $getPriceLabelAndUnit = $this->getPriceLabelAndUnit($this->product);

		return $this->header() . '
			<table class="thumbnail_container ' . $this->onlineOpacity() . '" style="' . $styleSpecialty . '">
				<tr>
					<td name="' . $this->product->getProductID() . '" colspan="3" class="productImageFrame thumbnail_size thumbnail_img_frame smallImage"'
                        . ' data-highlighted="' . ($isHighlighted ? '1' : '0') . '"'
                        . ' style="' . $this->imgBorder() . '" ondblclick="editProduct(' . $this->product->getProductID() . ',' . $this->containerID . ');">'
                        . $strRenderHtmlProductImage
                        . $imgIcoTag . '
					</td>
				</tr>
					' . $this->getHtmlAllLinkButton() . '
				<tr>
					<td colspan="3" class="thumbnail_spec" style="color:gray;"
                                        onmouseover="storeDisplay(\'title_detail_'.$this->product->getProductID().'\');"
						onmousemove="get_position;adjustDisplay(\'ladivhelp\');"
						onmouseout="cacherAideFicheSociete();">'
							. ((mb_strlen($productName, PROJECT_CHARSET) > $noOfChar) ? $this->trimProductName($productName, $noOfChar) : $productName)
							. '<br />' . $specificationthumbnail . '
                        <div class="productPrice">
                            <span class="price">' . $getPriceLabelAndUnit['priceStringWithoutUnit'] . '</span>
                        </div>
					</td>
				</tr>
			</table>
			<div id="title_detail_' . $this->product->getProductID() . '" style="display:none;">
				<div class="product-detail-tooltip">'
					. $productName . '<br />
					<span style="color:#BDBDBD;">' . $specification . '</span>
                    <div class="productPrice">
                        ' . $getPriceLabelAndUnit['priceTypeLabelTpl'] . '
                        <span class="price">' . $getPriceLabelAndUnit['priceStringWithUnit'] . '</span>
                    </div>' . $getPriceLabelAndUnit['popinMessage'] . ' </div>
			</div>'
			. $this->renderNewInput("hidden")
			. $this->additional_html
			. $this->footer();
	}

	public function trimProductName($productName, $noOfChar){
		return mb_substr(str_replace(array('<BR>','<br>','<br/>','<BR/>','<br />'), "", $productName), 0, $noOfChar, PROJECT_CHARSET).'...';
	}

	public function getHtmlAllLinkButton(){
        $langList = WebContextManagerImpl::getLanguages();
        $txt_border = '';
        if (FALSE === $this->isClient()) {
            foreach ($langList as $lang) {
                $langSearch = ucfirst($lang);
                if ('' == $this->product->getText($langSearch)) {
                    continue;
                }
                $detectedLanguage = LibLanguage::detectLanguage($this->product->getText($langSearch));
                $detectedLanguage = array_keys($detectedLanguage);
                $detectedLanguage = $detectedLanguage[0];
                if($langSearch != $detectedLanguage && $this->product->getText($langSearch) != ''){
                    $txt_border = ' style="border:1px solid red;"';
                    break;
                }
            }
        }

        $html = '';
		if ($this->display_HtmlAllLinkButton) {
			$html .= '<tr>
						<td>' . $this->getIcon('video', Application::getLanguage()) . '</td>
						<td' . $txt_border . '>' . $this->getIcon('txt', Application::getLanguage()) . '</td>
						<td>' . $this->getIcon('www', Application::getLanguage()) . '</td>
					</tr>';
        }

		return $html;
	}

	public function getHtmlLinkButton($function,$name){
		if( $this->product->$function(Application::getLanguage()) ){
			$status = 'ok';
		}
		else{
			$status = 'no';
		}
		return $this->renderImage('2ai/'.$name.'-'.$status.'.gif',' value="'.$this->product->getProductID().'"');
	}

    private function getPriceLabelAndUnit($product) {

        $siteBean = WebContextManagerImpl::getSiteBean();
        $companyId = TypeCaster::toInteger($this->product->getCompanyID());
        $popinMessage = '';

        $price = array(
            'priceStringWithoutUnit' => '',
            'priceStringWithUnit' => '',
            'priceTypeLabelTpl' => '',
            'popinMessage' => '',
        );

        if ($this->getPermission() === UserTypeEnum::LEGACY_CUSTOMER) {
            $siteBean = WebContextManagerImpl::getSiteBean();
            $companyId = TypeCaster::toInteger($product->getCompanyID());

            $comStatus = $this->_announcersService->getComStatus($companyId, $siteBean->getName());
            $allowedStatus = array(AnnouncerComStatusEnum::SUBSCRIBER, AnnouncerComStatusEnum::TEST, AnnouncerComStatusEnum::TEST_FEE);

            // 2. Si la société n'est pas un abonné ou un essai, on n'affiche rien.
            if (FALSE === in_array($comStatus, $allowedStatus)) {
                return $price;
            }

            $hasUpdatePricesByOutsourcers = $this->_announcersService->hasUpdatePricesByOutsourcers($companyId, $siteBean->getName());
            $popinMessage = '<div class="message-content">';
            if (FALSE === $hasUpdatePricesByOutsourcers) {
                // bo_product_price_noUpdateOutsourcerMessage
                $noUpdateOutsourcerMessage = $this->_labelManager->translate("bo_product_price_noUpdateOutsourcerMessage",
                                                                           Application::getLanguage(),
                                                                           $siteBean->getId());
                $popinMessage .= '<div>' . $noUpdateOutsourcerMessage . '</div>';
            }

            $popinMessage .= '</div>';
        }

        // Formattage de l'affichage du prix.
        $labelManager = Application::getLabelManager();
        $siteBean = WebContextManagerImpl::getSiteBean();
        $priceTypeLabelTpl = "";

        if($this->_priceBean === NULL) {
            $priceStringWithUnit = "-";
            $priceStringWithoutUnit = $priceStringWithUnit;
        } else if (TRUE === $this->_priceBean->isNotFound()) {
            $priceStringWithUnit = $labelManager->translate(
                "Bo_Price_Edit_Not_Found",
                Application::getLanguage(),
                $siteBean->getId()
            );
            $priceStringWithoutUnit = $priceStringWithUnit;
        } else {
            $priceStringWithUnit = $this->_pricesDisplayHelper->displayWithUnit($this->_priceBean,
                                                                 WebContextManagerImpl::getLanguage(),
                                                                 WebContextManagerImpl::getSiteCommonId());

            $priceStringWithoutUnit = $this->_pricesDisplayHelper->displayWithoutUnit($this->_priceBean,
                                                                 WebContextManagerImpl::getLanguage(),
                                                                 WebContextManagerImpl::getSiteCommonId());

            if (0 == $this->_priceBean->getTypeId()) {
                $priceTypeLabel = $labelManager->translate(
                    "fo_product_price_indicatedPriceLabel",
                    Application::getLanguage(),
                    $siteBean->getId()
                );
            } else {
                $priceTypeLabel = $labelManager->translate(
                    "global_price_fromLabel",
                    Application::getLanguage(),
                    $siteBean->getId()
                );
            }

            $priceTypeLabelTpl = '<span class="small">' . $priceTypeLabel . '*</span><br />';
        }

        $price = array(
            'priceStringWithoutUnit' => $priceStringWithoutUnit,
            'priceStringWithUnit' => $priceStringWithUnit,
            'priceTypeLabelTpl' => $priceTypeLabelTpl,
            'popinMessage' => $popinMessage,
        );

        return $price;
    }
}
?>
