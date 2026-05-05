<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

class ViewUnitThumbnailProduct extends AbstractViewUnitThumbnail {
	/**
	 * @var int
	 */
	protected $_productId;
	/**
	 * @var int
	 */
	protected $_productLength;
	/**
	 * @var boolean
	 */
	protected $_productIsNew;
	/**
	 * @var int
	 */
	protected $_productIdVideo;
	/**
	 * @var string
	 */
	protected $_productDescription;
	/**
	 * @var string
	 */
	protected $_productImgUrl;
	/**
	 * @var string
	 */
	protected $_productStandLink;

	/**
	 * Marque / Brand of the product.  Used in the zone div
	 *
	 * @var string
	 */
	protected $_productModel;

	public function __construct($productId, $language, $debugInfo=false){
		$this->ID = $productId;
		$this->_productId = $productId;
		$this->_language = $language;
		$this->_debugInfo = $debugInfo;
	}

	protected function getElementData(){
		$elementProduct = Application::createObject('ElementProduct', array($this->_productId, $this->_language));
		$this->_productDescription = $elementProduct->getKeywordSing();
		if($elementProduct->getLength() != 0){
			$this->_productLength = $elementProduct->getLength().'m <img src="' . LibUrl::getLengthIcoUrl($this->_language) . '" alt="" /> '.$elementProduct->getLength($type = 'ft').'ft';
		}
		$this->_altImageProduct = $elementProduct->getNameKWRef();
		if ($elementProduct->getModel() != '') {
			$this->_productModel = $elementProduct->getModel();
		}
		$this->_productIsNew = $elementProduct->getIsNew();
		$this->_productIdVideo = $elementProduct->getIdVideo();
		$this->_productImgUrl = LibUrl::getFrontMainProductPictureUrl($elementProduct->getId(), 'p', $elementProduct->getKeyword());
		$data = array(
			'NomSoc' 	=> $elementProduct->getCompanyName(),
			's' 		=> $elementProduct->getCompanyId(),
			'IDProduit' => $elementProduct->getId()
		);
		$this->_productStandLink = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $data);
	}

	/**
	 * 	Improvment #2505
	 */
	protected function initHtmlContent() {
		$html = '
			<div class="product-thumbnail" id="product-thumbnail_'.$this->_productId.'">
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

        <?php if ($this->_productIdVideo) { ?>
            <div class="inovo-icons video-small"></div>
        <?php } ?>
        </div>

        <?php $html .= ob_get_clean();

		$html .='		<img class="img" src="'.$this->_productImgUrl.'" alt="'.htmlspecialchars(str_replace(array("<br>","<br/>","<br />"),array(" "," "," "),$this->_altImageProduct), ENT_NOQUOTES, PROJECT_CHARSET, 0).'" />
						<span></span>
					</div>
				</div>
				<div class="prod-desc">
					<a href="'.$this->_productStandLink.'">
						<span class="prod-title">'.str_replace(array("<br>","<br/>","<br />","&"),array(" "," "," ","&amp;"),LibString::simpleUcFirst($this->_productDescription)).'</span><br/>';
		if ($this->_productModel != '') {
			$html .='	<span>'.htmlspecialchars(str_replace(array("<br>","<br/>","<br />"),array(" "," "," "),$this->_productModel), ENT_NOQUOTES, PROJECT_CHARSET, 0).'</span><br/>';
		}
		$html .='	</a>';

		if($this->_productLength != '') {
			$html .= '
					<span>'.$this->_productLength.'</span>';
		}
		$html .='
				</div>
			</div>';
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailProduct.tpl.css');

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
		$this->registerScriptFile('/scripts/cookies.fun.js');
		$this->registerEndEval('save-lastVisitedProductID-cookie', '$(".product-thumbnail").click(function() {
			var productId= this.id.substring(18);
			SetCookie("lastVisitedProductID",productId);
		});');
		$scriptHover = '
			$(".product-thumbnail").hoverize({defaultOverCssClass:"rolloverNoBorders"});
		';
		$this->registerEndEval('hover-product-zone-item-entry', $scriptHover);
	}

	protected function getSource() {
		return $this->_productImgUrl;
	}

}
?>
