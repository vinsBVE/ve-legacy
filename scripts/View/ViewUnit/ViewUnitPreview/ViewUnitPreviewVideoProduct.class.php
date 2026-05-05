<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');

class ViewUnitPreviewVideoProduct extends AbstractViewUnit {
	protected $_productId = 0;
	protected $_productName = '';
	protected $_productModel = '';
	protected $_productLength = '';
	protected $_productIdVideo;
	protected $_productDescription = '';

	protected $_companyId = 0;
	protected $_companyName = '';

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

	public function __construct($productId, $lang) {
		$this->ID = 'not null';
		$this->_productId = (int)$productId;
		$this->_language = $lang;
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	}

	public function getElementData() {
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
		$product = Application::createObject('ElementProduct', array($this->_productId, $this->_language));
		$this->_productName = $product->getKeywordSing();
		$this->_productModel = $product->getModel();
		$this->_productIdVideo = $product->getIdVideo();
		if($product->getLength() !=0){
			$this->_productLength = $product->getLength().'m <img src="' . LibUrl::getLengthIcoUrl($this->_language) . '" alt="" /> '.$product->getLength($type = 'ft').'ft';
		}
		$this->_companyId = $product->getCompanyId();
		$this->_companyName = $product->getCompanyName();
		$this->_hiddenProductDescription = mb_substr(str_replace(array("\r\n", "\r", "\n", "<br>"), ' ',$product->getDescription()), 0, 500, PROJECT_CHARSET) . '...';
		$this->_nameKWRef = $product->getNameKWRef();
	}

	protected function initHtmlContent() {
		$logo = LibUrl::getUrlCompanyLogo('pp', $this->_companyId);
		$img = LibUrl::getFrontMainProductPictureUrl($this->_productId, 'p', $this->_productName);
		$data = array(
			'NomSoc' 	=> $this->_companyName,
			's' 		=> $this->_companyId,
			'IDProduit' => $this->_productId
		);
		$url = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $data, $this->_language);
		$html = '
			<div class="preview-video-product">
				<img src="'.$logo.'" alt="'.$this->_companyName.'"/><br/>
				<img src="'.$img.'" alt="'.$this->_nameKWRef.'"/>
				<p>
					<a href="'.$url.'">' . $this->_textCleaningHelper->ucFirst(stripslashes($this->_productName));
		if ($this->_productModel != '' ||$this->_productLength != '') {
			$html .='<span>';
			if ($this->_productModel != '') {
				$html .=' <br />'.$this->_productModel;
			}
			if($this->_productLength != ''){
				$html .='<br />'.$this->_productLength;
			}
			$html .='</span>';
		}
		$html .= '</a>';
		if($this->_productIdVideo){
				$icoVideo = LibUrl::getVideoIcoUrl($this->_language);
				$html .= '<br /><img src="'.$icoVideo.'" alt="" /> ';
			}
		$html .= '
				</p>
			</div>';
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewVideoProduct.tpl.css');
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
		$this->registerEndEval('save-lastVisitedProductID-cookie', '$(".product-preview").click(function() {
			var productId= this.id.substring(15);
			SetCookie("lastVisitedProductID",productId);
		});');
		$scriptHover = '
			$(".subview-td").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
		';

		$this->registerEndEval('hover-preview-video-entry', $scriptHover);
		$this->registerEndEval('hrefizer-preview-video-entry', '$.hrefizer();');

	}
}
?>
