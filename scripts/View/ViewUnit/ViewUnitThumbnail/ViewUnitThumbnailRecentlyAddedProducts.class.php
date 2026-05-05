<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

class ViewUnitThumbnailRecentlyAddedProducts extends AbstractViewUnitThumbnail {
	protected $_productId = 0;

	protected $_companyId = '';
	protected $_companyName = '';

    /**
     * Bean du produit courant.
     *
     * @var ElementProduct
     */
    protected $_productBean;

    /**
     * Définit le texte de la description avec JS.
     *
     * @var string
     */
    protected $_strDescriptionJS;

	/**
	 * Constructor
	 *
	 * $additionnalData = array(
	 *     '_title'       => 'KeyWord.Fr',
	 *     '_companyId'   => 'Societe.ID',
	 *     '_companyName' => 'Societe.Nom')
	 *
	 * @param int    $productId
	 * @param string $lang
	 * @param array  $additionnalData
	 */
	public function __construct($productId, $lang, $additionnalData) {
		$this->ID = 'ViewUnitThumbnailRecentlyAddedProducts_'.$productId;
		$this->_language = $lang;

		$this->_productId = (int)$productId;
		$this->_companyId = $additionnalData['_companyId'];
		$this->_companyName = $additionnalData['_companyName'];
		$this->_nameKWRef = $additionnalData['_nameKWRef'];
		$this->_hiddenDescription = mb_substr($additionnalData['_description'], 0, 500, PROJECT_CHARSET) . '...';
		$this->_title = $additionnalData['_title'];
		$this->_productBean = Application::createObject("ElementProduct", array($this->_productId, Application::getLanguage()));
		parent::__construct($additionnalData);
	}

	protected function initHtmlContent()
    {
        $arrUrlDatas = array('NomSoc'    => $this->_companyName,
                             's'         => $this->_companyId,
                             'IDProduit' => $this->_productBean->getId()
                         );
        $strProductStandUrl = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $arrUrlDatas);

	    $companyLogo = LibUrl::getUrlCompanyLogo('pp', $this->_companyId);

		$html = '
			<div id="thumbnail-recent-product_' . $this->_productId . '" class="thumbnail thumbnail-recent-product">
				<div class="logo"><img src="'.$companyLogo.'" alt="'.$this->_companyName.'"/></div>
				<div id="thumbnail-recent-product-observer_' . $this->_productId . '" class="picture thumbnail-recent-product-observer">
					' . $this->_renderThumbnailProduct() . '
					<div class="clear"></div>
				</div>' .
		        $this->_renderTooltip($strProductStandUrl) . '
			</div>';
		return $html;
	}

	/**
	 * Construit le thumbnail du produit.
	 *
	 * @return void
	 */
	private function _renderThumbnailProduct()
	{
		$html = '
			<div class="product-thumbnail" id="product-thumbnail_' . $this->_productBean->getId() . '">
				<div class = "product-zone-item">
					<div class="prod-img">';

        // On récupère le InovoProductBean lié au produit.
        $inovoService = Application::getIocComponent('InovoService');
        $inovoProductBean = $inovoService->getInovoProductBeanByProductId($this->_productBean->getId(),
                                                                          WebContextManagerImpl::getSiteId());
        ob_start(); ?>
        <div class="product-inovo-pictos">
        <?php if (TRUE  === $inovoProductBean->isDurable()) { ?>
            <div class="inovo-icons eco-small"></div>
        <?php } ?>

        <?php if (TRUE === $inovoProductBean->isDesign()) { ?>
            <div class="inovo-icons design-small"></div>
        <?php } ?>

        <?php if (TRUE === $inovoProductBean->isTechno()) { ?>
            <div class="inovo-icons techno-small"></div>
        <?php } ?>

        <?php if (TRUE === $this->_productBean->getIsNew()
                && FALSE === $inovoProductBean->isDurable()
                && FALSE === $inovoProductBean->isDesign()
                && FALSE === $inovoProductBean->isTechno()) { ?>
            <div class="inovo-icons new-small"></div>
        <?php } ?>

        <?php if ($this->_productBean->getIdVideo()) { ?>
            <div class="inovo-icons video-small"></div>
        <?php } ?>
        </div>

        <?php $html .= ob_get_clean();

		$strAltTitle = htmlspecialchars(str_replace(array("<br>","<br/>","<br />"),array(" "," "," "),$this->_productBean->getNameKWRef()), ENT_NOQUOTES, PROJECT_CHARSET, 0);
		$html .='			<img class="img" src="' . LibUrl::getFrontMainProductPictureUrl($this->_productId, 'p', $this->_nameKWRef) . '" alt="' . $strAltTitle . '" />
						<span></span>
					</div>
				</div>
			</div>';
		return $html;
	}

    /**
     * Rend la vue de la tooltip.
     *
     * @param string $strProductStandUrl Url du stand.
     *
     * @return string
     */
    private function _renderTooltip($strProductStandUrl)
    {
        $strHtmlRender  = '';
        $strIcoRender   = '';
        $strLinksRender = '';
        $strDescription = '';
        $strTranslation = '';
        $strLength      = '';

        if (NULL !== $this->_productBean) {
            if($this->_productBean->getLength() != 0){
                $strLength = ' - ' . $this->_productBean->getLength().'m
                              <img src="' . LibUrl::getLengthIcoUrl($this->_language).'" alt="" /> ' .
                              $this->_productBean->getLength($type = 'ft').'ft';
            }

            $strDescription = $this->_productBean->getDescription();
            $strTranslation = $strDescription;
            if ('' == $strDescription) {
                $strDescription = $this->_productBean->getDescriptionEn();

                $strTranslation = $this->_productBean->getTranslation();
                if ('' == $strTranslation) {
                    $strTranslation = $strDescription;
                }
            }

            // On définit le bouton
            $strRenderTradButton = '';
            if (''!= $strTranslation && $strTranslation != $strDescription) {
                // On coupe le texte de la traduction.
                $intTranslationLength = mb_strlen($strTranslation, PROJECT_CHARSET);
                if ($intTranslationLength > 0) {
                    $intLengthMaxDesc = min(ceil($intTranslationLength/4.), 400);
                    $strTranslation   = $this->cutIDPText($strTranslation, FALSE, $intLengthMaxDesc);
                }

                $strRenderTradButton = '<div class="small-button product-toolip-translate-button">
                                            <span class="fond">' . Translate(1092) . '</span>
                                        </div>
                                        <div class="product-toolip-translate-content">' .
                                            stripslashes($strTranslation) . '
                                        </div>';
            }

            // On coupe le texte de la description.
            $intDescriptionLength = mb_strlen($strDescription, PROJECT_CHARSET);
            if ($intDescriptionLength > 0) {
                $intLengthMaxDesc = min( ceil($intDescriptionLength/4.), 400);
                $strDescription   = $this->cutIDPText($strDescription, FALSE, $intLengthMaxDesc);
            }
            $strDescription          = stripslashes($strDescription);
            $this->_strDescriptionJS = addslashes($strDescription);

            // Si le bouton de traduction est actif.
            if (FALSE === empty($strRenderTradButton)) {
                // On vide la description qui sera remplie en js.
                $strDescription = '';
            }

            $strHtmlRenderTpl = '<div id="product-toolip-container_' . $this->_productBean->getId() . '" class="product-toolip-container">
                                   <div class="product-toolip">
                                       <div class="product-toolip-image"></div>
                                       <div class="product-toolip-title">
                                           <a href="%3$s">
                                               %1$s
                                               <div class="product-toolip-model">%2$s%4$s</div>
                                               <div class="product-toolip-company">%8$s</div>
                                           </a>
                                       </div>
                                       <div class="product-toolip-description">
                                           <div class="product-toolip-description-content">%5$s</div>
                                                <span class="link-more-info">
                                                    %6$s
                                                </span>
                                                %7$s
                                           </div>
                                       </div>
                               </div>';

            $strHtmlRender = sprintf($strHtmlRenderTpl,
                                     $this->_textCleaningHelper->ucFirst(stripslashes($this->_productBean->getKeyword())),
                                     $this->_productBean->getModel(),
                                     $strProductStandUrl,
                                     $strLength,
                                     $strDescription,
                                     Translate(1919),
                                     $strRenderTradButton,
                                     $this->_productBean->getCompanyName()
                                 );
        }

        return $strHtmlRender;
	}
	protected function getSource() {}

		/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailRecentlyAddedProducts.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js',
		    '/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailRecentlyAddedProducts.js'
			)
		);

        // Libellé du bouton du bouton à traduire.
        $this->registerHeadVar('labelToggleTranslation', Translate(1935, $this->_language));


        // Enregistre la description du produit à afficher en mode JS.
        if (NULL !== $this->_productBean) {
            $jsDescriptionScript = 'recentProductDescription["' . $this->_productBean->getId() . '"] = "' . $this->_strDescriptionJS . '";';
            $this->registerEndEval('description-js-recent-product-' . $this->_productBean->getId(), $jsDescriptionScript);
        }
	}
}
?>
