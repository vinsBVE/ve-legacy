<?php

/**
 * BViewUnitProductDetailed.
 */
BackOffice::includeBFile('BView/Product/BViewUnitProduct.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
include_once Application::getPathBeginning() . '/const/input.const.php';
require_once Application::getPathBeginning() . '/const/application.const.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete.const.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibLanguage.class.php';
require_once Application::getPathBeginning() . '/lib/Manager/SSOWebServiceManager.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/AnnouncerComStatusEnum.class.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/UserTypeEnum.class.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/TldEnum.class.php";

/**
 * BViewUnitProductDetailed.
 */
class BViewUnitProductDetailed extends BViewUnitProduct
{
    protected $popup;
    protected $titleKwRef;
    protected $inputLongueurValue;
    protected $specification;
    protected $dicos = array(
             'up' => 2072
            ,'down' => 2073
    );

    /**
     * Gestionnaire des labels i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

    /**
     * Service de scenario.
     *
     * @var ScenarioService
     */
    private $_scenarioService;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /**
     * Service de gestion des propositions de déf client.
     *
     * @var ProductSuggestionService
     */
    private $_productSuggestionService;

    /**
     * Liste des propositions de def du client.
     *
     * @var TypedArrayList <ProductSuggestionBean>
     */
    private $_productSuggestionBeanList;

    /**
     * Liste des specs mise en cache.
     *
     * @var TypedMap (Map)
     */
    private $_cachedScenarioSpecificationMap;

    /**
     * Service des annonceurs.
     *
     * @var AnnouncersService
     */
    private $_announcersService;

    /**
     * Helper d'url.
     *
     * @var UrlHelper
     */
    private $_urlHelper;

    /**
     * Construct.
     *
     * @param integer $product     Product.
     * @param string  $view        View.
     * @param integer $containerID ContainerId.
     * @param string  $order       Order.
     * @param boolean $popup       Popup.
     */
    public function __construct($product, $view, $containerID, $order, $popup = FALSE)
    {
        parent::__construct($product,$view,$containerID,$order);

        $this->csm->registerCssFile('/restricted/css/idptext-rewrite.tpl.css');
		$this->csm->registerCssFile('/restricted/BackOffice/BView/ProductContainer/BViewUnitProductContainer.css');
        $this->popup = $popup;

        // Getting title of Product definition.
        include_once Application::getPathBeginning() . '/restricted/kw.inc.php';
        $this->titleKwRef = getKwRefAssocies($this->product->getProductID());

        $this->inputLongueurValue = $this->product->getLength();
        $this->specification = $this->product->getSpecification();

        // Init html.
        $this->htmlSpecification_spec_helptext = $this->getHtml_helptextDisplay('bo_products_helpModel', TRUE);

        // Récupération du service de gestion des proposition de def.
        $this->_productSuggestionService = Application::getIocComponent('ProductSuggestionService');

        if (TRUE === BackOffice::isClient()) {
            $this->www_onclick_file = 'productBackOffice.php?popup=ModifyIDPLink&';

            // Open pop up with only one language.
            $this->idp_text_popup_frame = 'lg';
            $this->idp_text_popup_ht = '440';
        } else {
            $this->www_onclick_file = 'FicheSociete_LoupeIDPLien.php?ext=Modification&';
            $this->idp_text_popup_frame = 'lg_prem';
            $this->idp_text_popup_ht = '500';
        }

        // Récupération de la liste des propositions de def.
        $contextBean = WebContextManagerImpl::getContextBean();
        $productId = TypeCaster::toInteger($this->product->getProductID());
        $this->_productSuggestionBeanList = $this->_productSuggestionService->findProductSuggestionBeanListByProductId($contextBean->getPrefixDatabase(), $productId);

        $this->_labelManager = Application::getIocComponent('LabelManager');
        $this->_scenarioService = Application::getIocComponent('ScenarioService');
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        $this->_announcersService = Application::getIocComponent("AnnouncersService");
        $this->_urlHelper = Application::getIocComponent('UrlHelper');

        // Initialisation du statut de spécialisation du produit.
        $intProductId = TypeCaster::toInteger($this->product->getProductID());
        $siteBean = WebContextManagerImpl::getSiteBean();
        $productService = Application::getIocComponent('ProductService');
        $specializedStatus = $productService->getSpecializedStatus($intProductId, $siteBean->getName());
        $this->product->setSpecializedStatus($specializedStatus);

        $this->_cachedScenarioSpecificationMap = new TypedMap('Map');
    }

    /**
     * GetHtml_helptextDisplay.
     *
     * @param string $dico Dico.
     *
     * @return string | void
     */
    public function getHtml_helptextDisplay($dico, $hide = true)
    {
		if( $this->isEditable() && mb_strlen(Translate($dico), PROJECT_CHARSET) && ((!BackOffice::isAdmin() && !BackOffice::isOutSourcer()) || !$hide)){
			return $this->renderButton16('info',' style="margin-bottom: 2px;" onmouseout="cacherAideFicheSociete();" onmousemove="get_position;adjustDisplay(\'ladivhelp\');" onmouseover="storeDisplay(\'help'.$dico.'\');"');
		}
	}


    /**
     * Creates the Table with Product photo and Product Detail.
     *
     * @return string
    */
    public function getHtmlMainTable()
    {
        // On verifie si le produit est nouveau.
        $imgIcoTag = '';
        if ($this->product instanceof BClassProduct) {
            $imgIcoTag = $this->product->renderNewIcon();
        }

        try {
            $strRenderHtmlProductImage = $this->renderProductImage($this->product->getMainPicture('p'),' class="productImage" id="productImage_' . $this->product->getProductID() . '"');
        } catch (Exception $e) {
            $strRenderHtmlProductImage = $this->renderDefaultProductImage($this->product->getNoImage('p'),' class="productImage" id="productImage_' . $this->product->getProductID() . '"');
        }

        $isHighlighted = $this->product->itProduct->isHighlighted();

        $isInNewsletter = $this->product->isInNewsletter();

        return '
            <div style="position:relative;">
                <table style="width:100%;" class="productHtmlDetail ' . $this->onlineOpacity(FALSE) . '">
                    <tr class="lineProductHtmlDetail">
                        <td'
                            . $this->renderImageOptions(TRUE, $this->imgBorder() . 'overflow:hidden;width:154px; height: 154px; text-align:center; vertical-align:middle;')
                            . ' data-highlighted="' . ($isHighlighted ? '1' : '0') . '"'
                            . ' data-isInNewsletter="' . ($isInNewsletter ? '1' : '0') . '"'
                            . ' class="productImageFrame largeImage" name="'.$this->product->getProductID() . '">'
                                . $strRenderHtmlProductImage
                                . $imgIcoTag
                        . '</td>
                        <td>' . $this->getHtmlDetail() . '</td>
                    </tr>
                </table>
            </div>
        ';
    }

    /**
     * Display the Bottom portion of the Product Detail View.
     *
     * @return string
	 */
    public function getHtmlBottom()
    {
		$buttons = '';
        // New field modification.
        if (BackOffice::isAdmin() || BackOffice::isOutSourcer()) {
            $newField = '<div '.$this->helpzone_newDate.' class="inlineClass helpzoneClass">
                    NEW: '.$this->renderNewInput().'
                </div>';
        } else {
            $newField = $this->renderNewInput('hidden');
        }

        $productSpecialtyList = '';
        $readOnly = FALSE;
        if (BackOffice::isAdmin()) {
            $productSpecialtyList  = '';
            $productSpecialtyList .= '<div class="company-specialty" data-product-id="'. $this->product->getProductID() .'">';
            $productSpecialtyList .= $this->_buildProductSpecificationSelectTag($readOnly, FALSE);
            $productSpecialtyList .=    $this->renderButton16('info',' style="margin-bottom: 2px;" onmouseout="cacherAideFicheSociete();" onmousemove="get_position;adjustDisplay(\'ladivhelp\');" onmouseover="storeDisplay(\'help2751\');"');
            $productSpecialtyList .= '</div>';
        } else if (BackOffice::isCommercial()) {
            // Checked si le produit est specialisé et si le popup n'est pas un ajout mais une modif
            if (FALSE === $this->product->isFirstCreation() && FALSE === $this->product->isSpecialty()) {
                $readOnly = TRUE;
            }

            $productSpecialtyList = '<div class="company-specialty manual">'
                    . $this->_buildProductSpecificationSelectTag($readOnly, FALSE)
                . '</div>';
        }

        // Bouton "Mettre en avant".
        $itProduct = $this->product->itProduct;
        $isHighlighted = $itProduct->isHighlighted();

        $dataIsHighlighted = 'false';
        $titleTooltip = $this->_labelManager->translate('bo_product_detail_highlightProductTooltip',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId());
        $title = $this->_labelManager->translate('bo_product_detail_highlightProduct',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId());
        $title .= $this->getHtml_helptext('bo_product_detail_highlightProductTooltip', TRUE).$this->getHtml_helptextDisplay('bo_product_detail_highlightProductTooltip', FALSE);

        if($isHighlighted) {
            $dataIsHighlighted = 'true';
        }

        ob_start(); ?>
            <input class="highlightProduct" type="checkbox" data-isHighlighted="<?=$dataIsHighlighted ?>" <?= $dataIsHighlighted == 'true' ? 'checked=checked' : '' ?>>
            <label><?= $title ?></label>
        <?php
        $highlightProductButton = ob_get_clean();

        // Bouton "Publier dans un autre groupe".
        ob_start();
        ?>
            <div><span class="blue_button publishInAnotherGroup">
                <?= $this->_labelManager->translate('bo_products_publishInAnotherGroup',
                                                    WebContextManagerImpl::getLanguage(),
                                                    WebContextManagerImpl::getSiteCommonId()); ?>
                </span></div>

    <?php
            $mediaPlanningAdminParams = [
                "companyId" => $this->product->getCompanyID(),
                "lang" => strtolower(Application::getLanguage())
            ];

            $baseUrl = $this->_urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(), WebContextManagerImpl::getSiteId(), "secure", "https");
            $pushProductUrl = $baseUrl . '/media-planning-admin/views/booking/bookingCalendar.xhtml?' . http_build_query($mediaPlanningAdminParams);

            if (FALSE === BackOffice::isClient()) { ?>

                <div><span class="blue_button pushThisProduct" data-url="<?= $pushProductUrl ?>" >
                    <?= $this->_labelManager->translate('bo_products_pushThisProduct', WebContextManagerImpl::getLanguage(),
                            WebContextManagerImpl::getSiteCommonId());?>
                    </span></div>
    <?php
            }

        $publishInAnotherGroupButton = ob_get_clean();

        // Manage photos button + « Search a definition » button / « Search » button.
        $arrSearchKW = '';
        if ($this->view == 'SubCat' && $this->containerID != BClass::getEmptySubCat()) {
                $arrSearchKW .= "arrSearchKW['subCatID'] = '" . $this->containerID . "';";
        }

        if ($this->product->isNew()) {
                $arrSearchKW .= "arrSearchKW['isNewProduct'] = '1';";
        }

        
        $buttons .= '
                <div>
                <script type="text/javascript">
                        var arrSearchKW = new Array();
                        ' . $arrSearchKW . '
                </script>
                </div>
                <span name="js-manage-image" id="chgImage_'.$this->product->getProductID().'" class="blue_button" style="'.$this->imgBorder().'">'.Translate(1664).'</span>
                <span id="js-count-images-' . $this->product->getProductID() . '">' . $this->product->countImages() . ' ' . Translate(2515) . '</span>
        ';


        $onclick = $this->getOnclickAttribute();
        $mainButton = '<span class="blue_button" onclick="' . $onclick . '">'.Translate(669).'</span>';

        $html = $buttons .
                $this->getHtmlTechSpecification() .
                '<div class="defineProduct">'.$mainButton .'</div>
                <div class="allProductActions">
                    <div class="productActions">' .
                        $this->getHtmlSpecification() .
                        '<div>'.$newField.'</div>'.
                        $this->checkedProduct() .
                        '<div class="highlightProductButton">'.$highlightProductButton .'</div>'.
                    '</div>'.
                    '<div class="productActionsRight">' .
                        $this->getProductPriceBlock() .
                        $publishInAnotherGroupButton .
                        $productSpecialtyList .
                    '</div>'
                . '</div>';

        return $html;
	}

    /**
     * helptext for the question mark image
     * @param $dico
     * @return HTML
     */
    protected function getHtml_helptext($dico, $fromNewLabelManager = FALSE)
    {
        if ($fromNewLabelManager) {
            $labelManager = Application::getIocComponent('LabelManager');
            $labelManager instanceof LabelManager;
            $contextBean = WebContextManagerImpl::getContextBean();
            $siteBean = $contextBean->getSiteBean();

            if (strlen(Translate($dico))) {
                return '
                    <div id="help' . $dico . '" style="display:none;">
                        <div style="border:1px solid #000000;background-color:#FCFCFC;padding:5px;font-family:arial;font-size:9pt;text-align:left;width:100%;">
                            ' . $labelManager->translate($dico, $contextBean->getLanguage(), $siteBean->getId()) . '
                        </div>
                    </div>
                ';
            }
        } else {
            if (mb_strlen(Translate($dico), PROJECT_CHARSET)) {
                return '
                    <div id="help' . $dico . '" style="display:none;">
                        <div style="border:1px solid #000000;background-color:#FCFCFC;padding:5px;font-family:arial;font-size:9pt;text-align:left;width:100%;">
                            ' . Translate($dico) . '
                        </div>
                    </div>
                ';
            }
        }
    }

    /**
     * Retourne le code HTML du bloc relatif aux prix du produit.
     *
     * @return string
     */
    private function getProductPriceBlock()
    {
        // Initialisation des variables.
        $companyId = TypeCaster::toInteger($this->product->getCompanyID());
        $siteBean = WebContextManagerImpl::getSiteBean();
        $enabledButton = TRUE;
        $warningMessage = '';
        $popinMessage = '';
        $mainCssClass = 'blue_button';
        $displayPopinMessage = "false";
        $pricesAdminPopupParams = array();

        $hasUpdatePricesByOutsourcers = $this->_announcersService->hasUpdatePricesByOutsourcers($companyId, $siteBean->getName());

        // Use case : droit=STAG
        if($this->getPermission() === UserTypeEnum::LEGACY_OUTSOURCER) {
            $warningMessage = 'data-hover="false"';
            if (FALSE === $hasUpdatePricesByOutsourcers) {
                $enabledButton = FALSE;
                $mainCssClass = "gray_button";
                $noUpdateOutsourcerAllowedMessage = $this->_labelManager->translate("bo_product_price_noUpdateOutsourcerAllowedMessage", ucfirst(LanguageEnum::FR), $siteBean->getId());
                $warningMessage = 'data-hover="true"';
                $popinMessage = '
                    <div class="message-content">
                        <div>' . $noUpdateOutsourcerAllowedMessage . '</div>
                    </div>';
            }
        // Use case : droit=CLIENT
        } elseif ($this->getPermission() === UserTypeEnum::LEGACY_CUSTOMER) {

            $comStatus = $this->_announcersService->getComStatus($companyId, $siteBean->getName());
            $allowedStatus = array(AnnouncerComStatusEnum::SUBSCRIBER, AnnouncerComStatusEnum::TEST, AnnouncerComStatusEnum::TEST_FEE);

            // 2. Si la société n'est pas un abonné ou un essai, on n'affiche rien.
            if (FALSE === in_array($comStatus, $allowedStatus)) {
                return;
            }

            $warningMessage = 'data-hover="%s"';
            $popinMessage = '<div class="message-content">';
            if (FALSE === $hasUpdatePricesByOutsourcers) {
                // bo_product_price_noUpdateOutsourcerMessage
                $noUpdateOutsourcerMessage = $this->_labelManager->translate("bo_product_price_noUpdateOutsourcerMessage",
                                                                           Application::getLanguage(),
                                                                           $siteBean->getId());
                $popinMessage .= '<div>' . $noUpdateOutsourcerMessage . '</div>';
                $displayPopinMessage = "true";
            }

            $warningMessage = sprintf($warningMessage, $displayPopinMessage);
            $popinMessage .= '</div>';

            // On ajoute les paramètres s/w pour la popup client.
            $pricesAdminPopupParams["s"] = $companyId;
            $pricesAdminPopupParams["w"] = $this->getCompanyPassword();
        // Use case: droit=ON|COMMERCIAL
        } else {
            if (FALSE === $hasUpdatePricesByOutsourcers) {
                // Attention, ce client ne souhaite pas des MAJ sur ses prix.
                $noUpdateOutsourcerAllowedMessage = $this->_labelManager->translate("bo_product_price_noUpdateOutsourcerAllowedMessage", ucfirst(LanguageEnum::FR), $siteBean->getId());
                $warningMessage = 'data-warning="' . $noUpdateOutsourcerAllowedMessage . '"';
            }
        }

        $productPriceService = Application::getIocComponent('ProductPriceService');
        $productId = TypeCaster::toInteger($this->product->getProductID());
        $priceBean = $productPriceService->findPriceBeanByProductId($productId,
                                                                    $siteBean->getName());
        if($priceBean === NULL) {
            $priceString = "-";
        } else if (TRUE === $priceBean->isNotFound()) {
            $labelManager = Application::getLabelManager();
            $priceString = $labelManager->translate(
                "Bo_Price_Edit_Not_Found",
                Application::getLanguage(),
                $siteBean->getId()
            );
        } else {
            $pricesDisplayHelper = Application::getIocComponent('PricesDisplayHelper');
            $priceString = $pricesDisplayHelper->displayWithUnit($priceBean,
                                                                 WebContextManagerImpl::getLanguage(),
                                                                 WebContextManagerImpl::getSiteCommonId());
        }

        $dataUrl = '';
        if (TRUE === $enabledButton) {
            // On génère l'URL vers le BO de gestion des prix.
            $pricesAdminPopupParams["lang"] = strtolower(WebContextManagerImpl::getLanguage());
            $pricesAdminPopupParams["companyId"] = $companyId;
            $pricesAdminPopupParams["productId"] = $productId;
            $pricesAdminPopupParams["droit"] = BackOffice::getPermission();

            $pricesAdminPopupUrl = 'https://secure.' . WebContextManagerImpl::getSiteLabel()
                    . '.'.TldEnum::getDefaultTld(WebContextManagerImpl::getSiteId()).'/prices-admin/popups/putPrice.xhtml?'
                    . http_build_query($pricesAdminPopupParams);

            $dataUrl = 'data-url="' . htmlentities($pricesAdminPopupUrl, ENT_COMPAT, PROJECT_CHARSET) . '"';
        }

        ob_start();
        ?>
                <div class="productPrice">

                    <span class="<?=$mainCssClass?> managePrices" <?=$dataUrl?> <?=$warningMessage?>>
                        <?= $this->_labelManager->translate('bo_productsDetail_managePrices',
                                                            WebContextManagerImpl::getLanguage(),
                                                            WebContextManagerImpl::getSiteCommonId()) ?>
                    </span>
                    <?=$popinMessage?>

                    <span>
                        <?= $this->_labelManager->translate('bo_productsDetail_productPriceLabel',
                                                            WebContextManagerImpl::getLanguage(),
                                                            WebContextManagerImpl::getSiteCommonId()) ?>
                    </span>
                    <span class="price"><?= $priceString ?></span>
                </div>
        <?php
        return ob_get_clean();
    }

	/**
     * Display the Specification Tech of the product.
     *
     * @return string
	 */
    public function getHtmlTechSpecification()
    {
        $siteBean = WebContextManagerImpl::getSiteBean();
        $siteId = $siteBean->getId();
        $locale = WebContextManagerImpl::getLanguage();

        // Initialisation du html.
        $html = '';

        // Si le produit a un scenario, on va chercher les specs.
        if (TRUE === ParametersValidator::isNotNull($this->product->getScenarioId())) {
            $intScenarioId = $this->product->getScenarioId();
            $scenarioSpecificationMap = new Map();

            if (FALSE === $this->_cachedScenarioSpecificationMap->containsKey($intScenarioId)) {
                $scenarioSpecificationMap = $this->_scenarioService->findScenarioSpecificationMapByScenarioId(WebContextManagerImpl::getContextBean(), $intScenarioId);
                $this->_cachedScenarioSpecificationMap->add($intScenarioId, $scenarioSpecificationMap);
            }

            // Affichage des specs.
            $html .= '<ul class="techSpec" >';
            foreach ($scenarioSpecificationMap as $specificationMap) {
                $html .= '<li>
                        <p class="title">' . $this->_textCleaningHelper->ucFirst($specificationMap->get("title")) . ': </p>';

                if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::MIN_VALUE)) {
                    $html .= '<p class="specification-value">
                            <span>' . $this->_labelManager->translate('fo_product_detail_specTypeMI', $locale, $siteId) . ': </span>' . $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::MIN_VALUE) . '
                        </p>';
                }

                if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::MAX_VALUE)) {
                    $html .= '<p class="specification-value">
                            <span>' . $this->_labelManager->translate('fo_product_detail_specTypeMA', $locale, $siteId) . ': </span>' . $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::MAX_VALUE) . '
                        </p>';
                }
                if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::NOMINAL_VALUE)) {
                     $html .= '<p class="specification-value">
                            <span>' . $this->_labelManager->translate('fo_product_detail_specTypeNO', $locale, $siteId) . ': </span>' . $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::NOMINAL_VALUE) . '
                        </p>';
                }
                $html .= '</li>';
            }
            $html .= '</ul>';
        }

        return $html;
    }

    public function checkedProduct()
    {
        // Case à cocher "Vérif OK".
        $checkedProductCheckbox = '';
        if (BackOffice::isAdmin() || BackOffice::isOutSourcer() || BackOffice::isComparison()) {
            ob_start();
?>
            <div><input type="checkbox" name="checkedProduct_<?=$this->product->getProductID()?>" id="checkedProduct_<?=
                    $this->product->getProductID()?>" class="checkedProduct"<?=
                    $this->product->itProduct->isChecked === '1' ? ' checked="checked"' : ''?>>
            <label for="checkedProduct_<?=$this->product->getProductID()?>"><?=
                    $this->_labelManager->translate('bo_productsDetail_isChecked',
                            WebContextManagerImpl::getLanguage(),
                            WebContextManagerImpl::getSiteCommonId()) ?></label></div>
            <?php
            $checkedProductCheckbox = ob_get_clean();
        }

        return $checkedProductCheckbox;
    }

	/**
     * Display the Specification of the product.
     *
     * @return string
	 */
    public function getHtmlSpecification()
    {
		return '
		<div '.$this->helpzone_specification.' class="inlineClass helpzoneClass">
			<span id="text_marque_'.$this->product->getProductID().'">
				'.Translate(714).'
			</span>
			<font 	color="Green"
					style="cursor:pointer;"
					onclick="textChange(\'marque_'.$this->product->getProductID().'\',\'lowerCase\');">
					(m)
			</font>
			<font 	color="Green"
					style="cursor:pointer;"
					onclick="textChange(\'marque_'.$this->product->getProductID().'\',\'upperCase\');">
					(M)
			</font>
			<input  type="text"
					maxlength="'.MAX_MARQUE_COUNT.'"
					size="35"
					name="Specification"
					id="marque_'.$this->product->getProductID().'"
					value=\'' . html_entity_decode(htmlspecialchars($this->specification, ENT_QUOTES, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . '\'
					onkeypress="keypress_enter(event, this);"
					onchange="set_product_data(this, ' . $this->product->getProductID() . ');"
					style="border-width:1px; border-color:#CCCCCC; border-style:solid; color:#0000FF;" />
		</div> ' . $this->_fieldRefHtml($this->product->getProductID(), $this->product->getCompanyID()) . '
            '. $this->htmlSpecification_spec_helptext;
	}

	/**
     * Display the portion for length in NauticExpo site.
     *
     * @param boolean $input Input.
     *
     * @return string
	 */
    public function getHtmlLongeur($input = TRUE)
    {
        // Requête Defparam coûteuse et spec "longueur" uniquement sur "ne" pour le moment.
        // Par souci de perf du BO legacy, on ne fait ce test que sur "ne".
        try {
            $intScenarioId = TypeCaster::toInteger($this->product->getScenarioId());
            if ('ne' === Application::getSiteId() && TRUE === $this->_scenarioService->hasLengthForScenarioId(WebContextManagerImpl::getContextBean(), $intScenarioId)) {
                if ($input) {
                    include_once Application::getPathBeginning() . '/restricted/FicheSociete_ConversionMFt.php';

                    $intag = 'type="text" name="Length" size="5" ';
                    return '
                        <div style="float:right;margin-right: 8px;">
                            <div ' . $this->helpzone_length . ' class="inlineClass helpzoneClass">
                                <span id="text_longueur_' . $this->product->getProductID() . '">
                                    ' . Translate(1934) . '
                                </span>
                                <input disabled="disabled" class="revert_event" ' . $intag . ' id="longueur_' . $this->product->getProductID() . '" value="' . $this->inputLongueurValue . '" onkeypress="keypress_enter(event, this);" onblur="checkSetLength(this, ' . $this->product->getProductID() . ', true);" onKeyUp="calcul_ft(this, \'' . $this->product->getProductID() . '\')" />
                                m
                                <input disabled="disabled" ' . $intag . ' id="longueur_' . $this->product->getProductID() . '_ft" value="' . htmlentities(convert_mft($this->inputLongueurValue), ENT_COMPAT, PROJECT_CHARSET) . '" onkeypress="keypress_enter(event, this);" onblur="checkSetLength(this, ' . $this->product->getProductID() . ', false);" onKeyUp="calcul_m(this, \'' . $this->product->getProductID() . '\')" />
                            </div>
                        </div>
                    ';
                } else {
                    return Translate(715) .': ' . $this->inputLongueurValue . 'm';
                }
            }

        } catch (Exception $exc) {
            unset($exc);
            // On ne fait rien en cas d'exception.
            // Car le "scenarioId" peut être null si c'est un nouveau produit non validé.
        }

		return '';
	}

    /**
     * Creates the Table with Product photo and Product Detail.
     *
     * @return string
     */
    public function getRenderedContent()
    {
        $this->initialize_helpZone();

        if(BackOffice::isClient()){
                $rowspan = 'rowspan="1"';
        } else {
                $colspan = 'colspan="2"';
        }

        return '
            <table class="productdetail_' . $this->product->getProductID() . ' new-product" style="width:100%;">
                <tr>
                    <td ' . $rowspan . ' style="vertical-align:top;" class="first-column">' . $this->getLeftPanel() . '</td>
                    <td style="width:100%;">' . $this->getHtmlMainTable() . '</td>
                </tr>
                <tr>
                    <td class="first-column"></td>
                    <td ' . $colspan . ' style="text-align:left;width:100%;" class="nopadding">' . $this->getHtmlBottom() . '</td>
                </tr>
            </table>
        ';
    }

    /**
     * Get the onclick attribute for the change definition button.
     *
     * @return string
     */
    public function getOnclickAttribute() {
        $ssoWebServiceManager = new SSOWebServiceManager();

        if (TRUE === BackOffice::isClient()) {
            $scenarioPopupProfile = array(
                'profil' => BackOffice::getPermission(),
                'firstModifUser' => $this->product->getCompanyID(),
                'now' => time() * 1000
            );
        } else {
            $scenarioPopupProfile = array(
                'profil' => BackOffice::getPermission(),
                'firstModifUser' => $_COOKIE['VE_USER'],
                'now' => time() * 1000
            );
        }

        // Encryptage du profil utilisateur.
        $scenarioPopupProfile = json_encode($scenarioPopupProfile);
        $encryptedScenarioPopupProfile = $ssoWebServiceManager->encrypt($scenarioPopupProfile);

        // Les parametres s et w ne sont utiles que dans le cas droit = CLIENT.
        if (TRUE === BackOffice::isClient()) {
            $scenarioPopupParams = array(
                'lang' => strtolower(WebContextManagerImpl::getLanguage()),
                'productId' => $this->product->getProductID(),
                'profile' => $encryptedScenarioPopupProfile,
                's' => $this->product->getCompanyID(),
                'w' => $this->getCompanyPassword()
            );
        } else {
            $scenarioPopupParams = array(
                'lang' => strtolower(WebContextManagerImpl::getLanguage()),
                'productId' => $this->product->getProductID(),
                'profile' => $encryptedScenarioPopupProfile
            );
        }

        $urlHelper = Application::getIocComponent('UrlHelper');
        $baseUrl = $urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(), WebContextManagerImpl::getSiteId(), "secure", "https");
        $scenarioPopupUrl = $baseUrl . '/scenario-backoffice/popups/scenario.xhtml?' . http_build_query($scenarioPopupParams);

        $onclick = 'openChangeScenarioPopup(\'' . $scenarioPopupUrl . '\', ' . $this->product->getProductID() . ',' . $this->containerID . ')';
        return $onclick;
    }
	/**
     * Initialize variables for the getHtmlDetail method given the language : -www,idp,txt buttons.
     *
     * @param string $langueCours Langue cours.
     *
     * @return void
	 */
    public function initialize_variables($langueCours)
    {
        $idProd = $this->product->getProductID();
		$product = $this->product;
        // Creates the hidden display for txt link.
		$this->info = array();
		$this->madivavectexte = array();
        $this->info['mesevents' . $langueCours] = '';
        $this->madivavectexte[$langueCours] = '';
        $additionnalWarning = '';
        if (TRUE === $this->product->isIDPTextLocked($langueCours)) {
            $permission = $this->getPermission();
            $messageKey = 'bo_idptext_alert_veContent';
            if ('CLIENT' === $permission || 'STAG' === $permission) {
                $messageKey = 'bo_idptext_modify_rewrittenWarning';
            }

            $siteBean = WebContextManagerImpl::getSiteBean();
            $warning = $this->_labelManager->translate($messageKey,
                                                       WebContextManagerImpl::getLanguage(),
                                                       $siteBean->getId());
            $additionnalWarning = '<span class="warning tooltip">' . $warning . '</span>';
        }

		if ($product->getText($langueCours) != NULL && $product->getText($langueCours) != '') {
            $idpText = $product->getText($langueCours);
            $idpText = $this->_textCleaningHelper->removeNonAlphanumericChar($idpText);
             $this->madivavectexte[$langueCours] = '<div id="bubulle_' . $idProd . '_' . $langueCours . '" style="display:none;">' . $additionnalWarning . '<div class="productIDPTxtNotice">' . nl2br($idpText) . '</div></div>';
		} else {
             $this->madivavectexte[$langueCours] = '<div id="bubulle_' . $idProd . '_' . $langueCours . '" style="display:none;">' . $additionnalWarning . '</div>';
		}

        $this->info['mesevents' . $langueCours] = 'onmouseout="cacherAideFicheSociete();" onmouseover="storeDisplay(\'bubulle_' . $idProd . '_' . $langueCours . '\');" onmousemove="get_position;afficheDetailAideFicheSociete(\'ladivhelp\');"';
	}

	/**
     * Display Product Definition, creates buttons for www, txt and video , creates idpLink input field.
	 *
     * @return string
	 */
    public function getHtmlDetail()
    {
        $idSite = Application::getSiteId();
        $idProd = $this->product->getProductID();
		$count = 0;
        $pId = '';

        if( BackOffice::isAdmin() || BackOffice::isOutSourcer()) {
            $pId = '&nbsp;&nbsp; PId = ' . $idProd;
        }

        $html ='
            <table class="productText">
                <tr>
                    <th colspan="2">
                        ' . Translate(1691) . $pId . '
                    </th>
                    <th colspan="4">
                        ' . Translate(1983) . ' &nbsp;' . $this->getHtml_helptextDisplay(1962) .
                    '</th>
                </tr>';

                $isExtendedLanguage = FALSE;
                $displaySeeMoreButton = TRUE;
                foreach ($this->getOrderedLanguages(TRUE) as $langueCours) {
                    $langueCoursLower = strtolower($langueCours);
                    $isExtendedLanguage = LanguageEnum::isExtended($langueCours);
                    if (TRUE === $isExtendedLanguage && TRUE === $displaySeeMoreButton) {
                        $label = $this->_labelManager->translate(
                            "bo_product_detail_seeMoreLabel",
                            WebContextManagerImpl::getLanguage(),
                            WebContextManagerImpl::getSiteCommonId());
                        $html .= '<tr class="more" onclick="javascript:show_extended_language(event)"><td colspan="6">' . $label . '</td></tr>';

                        $displaySeeMoreButton = FALSE;
                    }
                    $isDefinitionLightEmpty = FALSE;
                    $this->initialize_variables($langueCours);

                    // Bricolage pour compenser le fait qu'on peut avoir une proposition client et une defLight déjà définie.
                    if (FALSE === $isDefinitionLightEmpty) {
                        $definitionLight = $this->product->getName($langueCours);
                        if (TRUE === ParametersValidator::isNotEmpty($definitionLight)) {
                            if (LanguageEnum::DE === $langueCoursLower && TRUE === BackOffice::isClient()) {
                                $definitionLight = $this->_textCleaningHelper->removeSectionSign($definitionLight);
                            }
                        } else {
                            $isDefinitionLightEmpty = TRUE;
                        }
                    }

                    // Si defLight Vide, on affiche la proposition client.
                    if (TRUE === $isDefinitionLightEmpty && FALSE === $this->_productSuggestionBeanList->isEmpty()) {
                        $definitionLight = $this->_productSuggestionBeanList->get(0)->getSuggestion();
                    }

                    $empty = "";
                    if(FALSE === $this->product->getLink($langueCours)){
                        $empty = "empty";
                    }

                    $classExtended = $isExtendedLanguage ? ' class="extended hidden"' : '';
                    $html .= '
                        <tr' . $classExtended . '>
                            <td align="center">
                            ' . $this->renderFlag($langueCours, $flagOption, $flagOption == '') . '
                            </td>
                            <td class="colKwRef" style="text-align: left;" title="' . ((!empty($this->titleKwRef)) ? implode(',&#10;', $this->titleKwRef[$langueCours]) : '') . '">
                                <div class="kwRef" ' . (($count==0) ? $this->helpzone_definition : '') . '>
                                    <input  type="text" size="50"
                                        class="textDef_' . $langueCours . '"
                                        name="prod' . $langueCours . 'Sing_' . $idProd . '"
                                        id="prod' . $langueCours . 'Sing_' . $idProd . '"
                                        value="' . htmlentities(stripslashes($definitionLight), ENT_QUOTES, PROJECT_CHARSET) . '"
                                        style="border: 0; background: none;" readonly >
                                </div>
                            </td>
                        ' . $this->renderInfoButtons($langueCours, ($count == 0)) . '
                            <td class="colIdpLien ' . strtolower($langueCours) . '" align="center">
                                <div ' . (($count==0) ? $this->helpzone_linkButton : '') . '>
                                    <input  class="idpLien ' . $empty . '" type="text"
                                        name="Link"
                                        id="idp_' . $idProd . '_' . $langueCours . '"
                                        style="' . (($this->product->checkBrokenLinks($langueCours)) ? 'color:red' : '') . '"
                                        onkeypress="keypress_enter(event, this);"
                                        onchange="save_link(this, ' . $this->product->getProductID() . ', \'' . $langueCours . '\');"
                                        size="43"
                                        value="' . $this->product->getLink($langueCours) . '" />
                                        <!-- IDP ' . $langueCours . ' -->
                                </div>
                            </td>
                        </tr>';
                    $count++;
                }

		return $html . '</table>';
	}

    /**
     * RenderInfoButtons.
     *
     * @param string  $language Language.
     * @param boolean $isFirst  IsFirst.
     *
     * @return string
     */
    public function renderInfoButtons($language, $isFirst = FALSE)
    {
        global $droit;
	    $droitUrl = '';
	    $droitParam = '';
	    $url = '';

		if(preg_match('#private/admin_press\.php#', $_SERVER['HTTP_REFERER'])) {
		    $url = '../restricted/';
		    $droitUrl = '&droit=ON&profil=INTERNE&containerType=Group';
		    $droitParam = ",droit : 'ON',
		    			profil:'INTERNE',
	    				containerType : 'Group',
	    				language : '" . $language . "'";
		}

        $txtBorder = 'border:1px solid white;';

        if(FALSE == $this->isClient()){
            $detectedLanguage = LibLanguage::detectLanguage($this->product->getText($language));
            $detectedLanguage = array_keys($detectedLanguage);
            $detectedLanguage = $detectedLanguage[0];

            if ($language != $detectedLanguage && $this->product->getText($language) != '') {
                $txtBorder = 'border:1px solid red;';
            }
        }

        // Définition de la propriété onclick.
        $permission = $this->getPermission();
        $onClickTxt = '';
        $boolIsIdptextLocked = $this->product->isIDPTextLocked($language);

        // Si l'IDP n'est pas bloqué dans la langue courante OU qu'il est bloqué et que l'utilisateur n'est pas un outsourceur.
        // On autorise l'ouverture de la popup d'édition des IDPTexte.
        if (FALSE === $boolIsIdptextLocked || ('STAG' !== $permission && TRUE === $boolIsIdptextLocked)) {
            $droitUrl .= '&droit='.$droit;
            $onClickTxt = ' onClick="popup(\'' . $url . 'FicheSociete_ModifIDP.php?idprod='.$this->product->getProductID().'&'.$this->idp_text_popup_frame.'='.$language.'&s='.$this->product->getCompanyID().'&w='.$this->getCompanyPassword(). $droitUrl . '\',
                            820,
                            '.$this->idp_text_popup_ht.',
                            {s:'.$this->product->getCompanyID().',w:\''.$this->getCompanyPassword().'\'' . $droitParam . '},
                            false);" ';
        }

	    return '
			<td class="iconVideo">
                <div ' . ($isFirst ? $this->helpzone_videoButton : '') . '>
					'.$this->getIcon('video',$language,' style="cursor:pointer;"').'
				</div>
			</td>
			<td class="iconTxt">
                <div ' . ($isFirst ? $this->helpzone_txtButton : '') . '>
                    ' . $this->getIcon('txt', $language, ' style="cursor:pointer;' . $txtBorder . '"' . $onClickTxt . $this->info['mesevents' . $language]) . '
					' . $this->madivavectexte[$language].'
				</div>
			</td>
			<td class="iconWww ' . strtolower($language) . '">
                <div ' . ($isFirst ? $this->helpzone_wwwButton : '') . '>
					'.$this->getIcon('www',$language,' style="cursor:pointer;" onclick="popup(
						\''. $url .$this->www_onclick_file.'idprod='.$this->product->getProductID().'&lg='.$language.'&s='.$this->product->getCompanyID().'&w='.$this->getCompanyPassword(). $droitUrl . '\',
						\'100%\',
						\'100%\',
						{s:'.$this->product->getCompanyID().',w:\''.$this->getCompanyPassword().'\'' . $droitParam . '},
						false);"').'
				</div>
			</td>
		';
	}

	/**
     * RenderArrow displays the up and down arrow.
     *
     * @param string $direction Up or Down.
     *
     * @return string
	 */
    public function renderArrow($direction)
    {
		if( !$this->popup ){
			$style = 'margin: -4px auto;';
			if( ($direction == 'up' && $this->firstProduct) ||  ($direction == 'down' && $this->lastProduct) ){
				$style .= 'display:none;';
            } else {
				$style .= 'display:block;';
			}

			return $this->renderButton24($direction,' title="'.Translate($this->dicos[$direction]).'" style="'.$style.'" class="change_gorder_button '.$direction.'Arrow arrow" onclick="change_product_order_swap('.$this->product->getProductID().','.$this->containerID.', \''.$direction.'\');"');
        } else {
			return '';
		}
	}

    /**
     * GetHtmlOrder.
     *
     * @return string
     */
    public function getHtmlOrder()
    {
        if (!$this->popup) {
            $html = '<input title="' . Translate(1069) . '" type="text" size="3" value="' . $this->order . '"';

            if ($this->order == 0) {
                $html .= ' style="text-align: center; background: #AAAAAA;" disabled="disabled" />';
            } else {
				$html = $this->renderArrow('up')
                    . $html .' style="text-align: center;" class="cat_' . $this->containerID . '" id="prod_detailed_order_' . $this->product->getProductID() . '" name="' . $this->product->getProductID() . '" onblur="change_product_order_by_text(this,' . $this->containerID . ');" />'
                    . $this->renderArrow('down');
			}

			if( BackOffice::isAdmin() || BackOffice::isOutSourcer() ){
$html = '
<table>
    <tr>
        <td style="vertical-align:middle; text-align: center;">
            <input style="cursor: pointer;" title="' . Translate(485) . '" type="checkbox" name="productSelection" value="' . $this->product->getProductID() . '" class="select_product_group_' . $this->containerID . '" id="select_product_id_' . $this->product->getProductID() . '">
        </td>
        <td style="vertical-align:middle; text-align: center;">
            ' . $html . '
        </td>
    </tr>
</table>
    ';

                $color = '';
                $nbDuplicateValue = '';
                if ($this->nbDuplicateValue > 0) {
                    $color = ' color: ' . $this->colorProduct . ';';
                    $nbDuplicateValue = '!!' . $this->nbDuplicateValue . '!!';
                }

                $html .= '<span style="font-weight:bold;' . $color . '" id="product_doublon_' . $this->product->getProductID() . '">' . $nbDuplicateValue . '</span>';
			}

			return '
				<tr>
					<td style="vertical-align:middle; text-align: center; height: 76px;" ' . $this->helpzone_order_button . '>
						' . $html . '
					</td>
				</tr>
			';
		}

        // Layout fix.
        if (BackOffice::isAdmin() || BackOffice::isOutSourcer()) {
			return '
				<tr>
					<td style="height: 76px;"></td>
				</tr>
			';
		}
	}

    /**
     * GetLeftPanel.
     *
     * @return string
     */
    public function getLeftPanel()
    {
        if (BackOffice::isClient() || BackOffice::isCommercial()) {
            return '<table class="leftPanel" style="height: 162px; width: 44px;">
                    ' . $this->getHtmlOrder() . '
                    <tr>
                        <td ' . $this->helpzone_delete . '>
                            ' . $this->renderButton32('trash', ' title="' . Translate(670) . '" onclick="deleteProducts([' . $this->product->getProductID() . ']);"') . '
                        </td>
                    </tr>
                </table>
            ';
        }

        $online = $this->product->getProductStatus();
        if ($online) {
			$color = 'green';
        } else {
            $color = 'red';
        }
        return '
            <table class="leftPanel" style="width: 80px;">
                <tr ' . $this->helpzone_visible_button . '>
                    <td class="online_group_' . $this->containerID . ' online_product_' . $this->product->getProductID() . '" onclick="toggleProductOnline(' . $this->product->getProductID() . ', false, 0);" style="cursor:pointer;height: 8px;background-color:' . $color . '; overflow: hidden;">
                        <input class="SVG_online_group_' . $this->containerID . ' SVG_online_product_' . $this->product->getProductID() . '" name="' . $this->product->getProductID() . '" type="hidden" value="' . $online . '" />
                    </td>
                </tr>
                ' . $this->getHtmlOrder() . '
           </table>
        ';
    }

    /**
     * RenderWithCompanyInfo.
     *
     * @param integer $company Company.
     * @param integer $rank    Rank.
     *
     * @return string
     */
    public function renderWithCompanyInfo($company, $rank)
    {
		$infoButtons = '';
		foreach( $this->getOrderedLanguages() as $language ){
			$infoButtons .= '
				<tr>
					<td style="text-align:center;">
                        ' . $this->renderFlag($language, '', TRUE) . '
					</td>
					'.$this->renderInfoButtons($language).'
				</tr>
			';
		}

		$siteFlags = '';
		foreach( $this->getOrderedLanguages() as $language ){
			if( $company->getHaveWebSite($language) == -1 ){
                $siteFlags .= '<div style="padding: 2px;">' . $this->renderFlag($language, '', TRUE) . '</div>';
    	    }
		}

		$zones = $company->getGeographicalZones();
		$zoneText = '';
        foreach ($zones['IN'] as $zone) {
			$zoneText .= '<div>+ '.$zone.'</div>';
		}

        foreach ($zones['OUT'] as $zone) {
			$zoneText .= '<div>- '.$zone.'</div>';
		}

        $this->csm->registerEndEval('renderWithCompanyInfo', '
			$(".productImageImg").each(function(){
                var source = $(this).find(\'img\');
				var image = source.clone(true);
				var inside = false, clicked = false;
				$(document.body).append(image);
                image.attr(\'src\', image.attr(\'src\').replace(\'-p\', \'-g\'))
                    .mouseout(function() {
                        inside = false;
                        if (!clicked) {
                            $(this).hide();
                        }
                        clicked = false;
                    })
                    .mouseover(function() {
                        inside = true;
                        image.center().show();
                    })
                    .mousedown(function() {
                        clicked = true;
                    })
                    .hide();
                source
                    .mouseover(function() {
                        image.center().show();
                    })
                    .mouseout(function() {
                        if (!inside) { image.hide(); }
                    });
            });
        ');

        if ($company->getStatus() <= 0) {
            $background = 'background:#F0F0F0;';
        } else {
			$background = 'background:#FFFFFF;';
		}

	    try {
            $strRenderHtmlProductImage = $this->renderProductImage($this->product->getMainPicture('p'),' class="productImage" id="productImage_'.$this->product->getProductID().'"');
        } catch (Exception $e) {
            $strRenderHtmlProductImage = $this->renderDefaultProductImage($this->product->getNoImage('p'),' class="productImage" id="productImage_'.$this->product->getProductID().'"');
        }

		return '
			<tr style="background-color:'.Permissions::getColor($company->getStatus()).';">
				<td colspan="3"></td>
				<td style="text-align:center;width:140px;color:white;">IDP</td>
				<td style="text-align:center;width:140px;color:white;">'.Translate(365).'</td>
			</tr>
			<tr style="height:150px;'.$background.'">
				<td style="text-align:center;width:250px;">
                    ' . $this->renderFlag($company->getCompanyLanguage(), ' alt="' . $company->getCompanyLocation_world() . '"', TRUE) . '
					<a href="http://'.$company->getWebSite().'" onclick="window.open(this.href);return false;">
						<button class="buttons">'.$company->getCompanyID().'</button>
						<br />
						'.$this->renderImage($company->getLogo().'?'.rand(0,100),' style="border:0px;" alt"logo"').'
					</a>
				</td>
                <td' . $this->renderImageOptions(FALSE, $this->imgBorder(2) . 'text-align:center;width:200px;') . ' class="productImageImg">
					<a href="/restricted/FicheSociete.php?s='.$company->getCompanyID().'&amp;w='.$company->getCompanyPassword().Application::getBaseW2Ai().'&amp;droit=on" onclick="window.open(this.href);return false;">
						<button class="buttons">'.$this->product->getProductID().'</button>
						<br />
						'.$strRenderHtmlProductImage.'
					</a>
					<br />
					'.($this->specification ? Translate(1416).': <i><b>'.$this->specification.'</b></i>' : '').'
				</td>
				<td style="text-align:center;width:160px;">
					<div>
                        ' . $this->getHtmlLongeur(FALSE) . '
					</div>
					<div style="font-weight: bold;">
                        ' . BClassCompany::getStatusToTxt($company->getStatus(TRUE)) . '
						&nbsp;/&nbsp;
						'.$company->getIVPNStatus().'
					</div>
					<div style="text-align:left;border:1px solid #C0C0C0; width: 90%;margin: 4px auto;">
						'.$zoneText.'
					</div>
				</td>
				<td style="text-align: center;">
					<table class="productInfoButton">
						'.$infoButtons.'
					</table>
				</td>
				<td style="text-align: center;">
					'.$siteFlags.'
				</td>
			</tr>
		';
	}

    /**
     * RenderImageOptions.
     *
     * @param boolean $useOnClick UseOnClick.
     * @param string  $style      Style.
     *
     * @return string
     */
    public function renderImageOptions($useOnClick, $style)
    {
		$content = ' style="cursor:pointer;'.$style.'"';
		$content .= ' id="productImageLarge_'.$this->product->getProductID().'"';
		return $content.$this->helpzone_imageButton;
	}

    /**
     * Construit et renvoie la liste html des spécialisations de produit.
     *
     * @param boolean $readOnly     Définit si la selectbox doit être en readonly.
     * @param boolean $isCommercial Définit si l'utilisateur est commercial.
     *
     * @return string
     */
    private function _buildProductSpecificationSelectTag($readOnly, $isCommercial)
    {
        $productSpecializedStatus = $this->product->getSpecializedStatus();

        // Si on est mode readOnly, on affiche que le libellé du statut de spécialisation du produit.
        if (TRUE === $readOnly) {
            $productSpecializedStatusList = ProductSpecializedStatusEnum::getProductSpecializedStatusList();

            $specializedValueLabel = '';
            if (TRUE === array_key_exists($productSpecializedStatus, $productSpecializedStatusList)) {
                $specializedValueLabel = $productSpecializedStatusList[$productSpecializedStatus];
            }

            return '<span>' . $specializedValueLabel . '</span>';
        }

        // Si l'utilisateur est commercial est que l'on n'est pas en mode "readOnly", on affiche pas le statut.
        if (TRUE === $isCommercial) {
            return '';
        }

        // Dans tous les autres cas, on affiche la liste déroulante.
        $selectHtmlTag = '<select name="specializedStatus">';
        foreach (ProductSpecializedStatusEnum::getProductSpecializedStatusList() as $specializedValue => $label) {
            $selected = '';
            $disabled = '';

            if ($productSpecializedStatus === $specializedValue) {
                $selected = ' selected="selected"';
            }

            if (TRUE === ProductSpecializedStatusEnum::isAuto($specializedValue)) {
                $disabled = ' disabled="disabled"';
            }

            $selectHtmlTag .= '<option' . $selected . $disabled . ' value="' . $specializedValue . '">' . $label . '</option>';
        }

        $selectHtmlTag .= '</select>';

        return $selectHtmlTag;
    }

    /**
     * Retourne le code html du bouton de réference pour un produit.
     *
     * @param string $intProductId productId.
     * @param string $companyId    Style.
     *
     * @return string
     */
    private function _fieldRefHtml($intProductId, $companyId) {

        // Récupération du service d'association produit référence.
        $productModification = Application::getIocComponent('ProductModificationService');
        $refLists = $productModification->getProductReference(Application::getContextBean(), $intProductId);
        // Si il y a une modif en cours le champ aura cette valeur sinon il recupere les valeurs par défaut.
        if (empty($refLists)) {
            $referenceAssociationService = Application::getIocComponent('ReferenceAssociationService');
            $siteBean = WebContextManagerImpl::getSiteBean();
            $refLists = $referenceAssociationService->getReferenceListByProductId($intProductId, $siteBean->getName());
        }

        if(!BackOffice::isClient()){
            return '<div>
			<span id="text_prod_ref_'.$this->product->getProductID().'"> Ref :
			</span>
                        <textarea style="font-size:8pt;width:270px;height:30px border-color:#CCCCCC; border-style:solid; color:#0000FF;<?= border:1px solid #FFFFFF;
                            name="productReference" id="ref_'.$intProductId.' onkeypress="keypress_enter(event, this);"
                            onchange="set_reference_data(this, ' . $intProductId . ', '. $companyId . ', ' . $this->product->getScenarioId() . ');"">'.\htmlentities($refLists, ENT_COMPAT, PROJECT_CHARSET).'</textarea>
                    </div>';

        }
    }

}

?>
