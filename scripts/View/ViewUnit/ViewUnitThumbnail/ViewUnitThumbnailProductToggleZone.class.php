<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');

class ViewUnitThumbnailProductToggleZone extends AbstractViewUnitThumbnail {
    private static $_COMPTEUR = 0;

    private $_ajaxifier;

	public function __construct($productId, $language, $currentIndex=0, $debugInfo=false, $appelAjax = false){
		$this->ID = $productId;
		$this->_productId = $productId;
		$this->_language = $language;
		$this->_debugInfo = $debugInfo;
		$this->_elementPosition = $currentIndex;
		$this->_ajaxifier = $appelAjax;
		parent::__construct($productId, $language, $debugInfo);
	}

	protected function getElementData(){
	    $elementProduct = Application::createObject('ElementProduct', array($this->_productId, $this->_language));

		$this->_productDescription = $elementProduct->getKeywordSing();
		$this->_productFullDescription = $elementProduct->getDescription();
		$this->_productDescriptionEn = $elementProduct->getDescriptionEn();
		$this->_descriptionTranslation = $elementProduct->getTranslation();

		// sets the product length
		if($elementProduct->getLength() != 0){
			$this->_productLength = $elementProduct->getLength().'m <img src="' . LibUrl::getLengthIcoUrl($this->_language) . '" alt="" /> '.$elementProduct->getLength($type = 'ft').'ft';
		}

		// sets image alternative name
		$this->_altImageProduct = $elementProduct->getNameKWRef();

		// sets product model
		if ($elementProduct->getModel() != '') {
			$this->_productModel = $elementProduct->getModel();
		}
		// sets company name
		if ($elementProduct->getCompanyName() != '') {
			$this->_companyName = ' ' . $elementProduct->getCompanyName();
		}
		// checks if the product is new
		$this->_productIsNew = $elementProduct->getIsNew();
		// gets ID of the video
		$this->_productIdVideo = $elementProduct->getIdVideo();
		// gets the product image
		$this->_productImgUrl = LibUrl::getFrontMainProductPictureUrl($elementProduct->getId(), 'p', $elementProduct->getKeyword());
		// On récupère le lien vers l'image medium m2 du produit
		$this->_productImgMediumUrl = LibUrl::getFrontMainProductPictureUrl($elementProduct->getId(), 'm2', $elementProduct->getKeyword());
		/**
		* generates product link
		*/
		$data = array(
			'NomSoc' 	=> $elementProduct->getCompanyName(),
			's' 		=> $elementProduct->getCompanyId(),
			'IDProduit' => $elementProduct->getId()
		);
		$this->_productStandLink = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $data);

		$this->_showAdditionalDescription = $this->showAdditionalDescription();
		$this->_showPlusButton = $this->showPlusButton();
	}

	protected function initHtmlContent() {
	    if(($this->_ajaxifier) && (self::$_COMPTEUR < 3)) {
	        self::$_COMPTEUR++;
	        return "";
	    }
		$debugInfo = $this->getDebugInfo();
		$title = "";

	    if (mb_strlen($this->_productFullDescription, PROJECT_CHARSET) > 0) {
			$title = $this->getToolTipTitle($this->_productFullDescription);
			$showButton = false;
		} else if(mb_strlen($this->_descriptionTranslation, PROJECT_CHARSET) > 0) {
			$title = $this->getToolTipTitle($this->_descriptionTranslation);
			$showButton = true;
		}else{
			$title = $this->getToolTipTitle("");
			$showButton = false;
		}

		$html = '
		<div class="product-zone-item-wrapper">'.
		'<div class="prod-image">
			<div class="img-block">'.
		$this->getLeftIcons().
		'<a name="productJS_'.$this->_productId.'" href="'.$this->_productImgMediumUrl.'" rel="'.LibUrl::getJsUrl($this->_productStandLink).'" class="sPopupProduct">'.
			'<img class="img" src="'.$this->_productImgUrl.'" alt="'.htmlspecialchars(str_replace(array("<br>","<br/>","<br />"),array(" "," "," "),$this->_altImageProduct), ENT_NOQUOTES, PROJECT_CHARSET, 0).'" ';
        if($debugInfo){
            $html .= ' onmouseover="document.getElementById(\'tooltipDebug'.$this->_productId.'\').style.display = \'block\'" onmouseout="document.getElementById(\'tooltipDebug'.$this->_productId.'\').style.display = \'none\'" ';
        }
		$html .= ' /></a>';
	    if($debugInfo){
			$html .= '<div id="tooltipDebug'.$this->_productId.'" style="position:absolute; display:none; z-index:10001; background:#888888; line-height:1em;">
						 '.$debugInfo.'
					</div>';
		}
		$html .= ' <span></span>
			</div>
		</div>
		<div class="prod-desc">';
		$html .= '<span class="prod-title-wrapper"> '.
		$this->getProductTitle().
		$this->getProductLength().'
		</span>';
		if($this->_showPlusButton){
			$html .= '<div class="prod-desc-text hiddenToolTip hidden" id="toolTip'.$this->_productId.'">'.$title.'</div>';
		}
		$html .='</div>
		</div>';
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		//ToolTip CSS
		$this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailProductToggleZone.tpl.css');

	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js',
			'/lib/jquery/plugins/jquery.tipTip.js'
			)
		);

		// switch order of prod model and description
		$switching = '$(".product-zone-item-wrapper").each(function(){
			$(this).find(".product-zone-toggleshow").after($(this).find(".prod-title-wrapper"));
		});';
		$this->registerEndEval('switching-of-prod-model-and-desc', $switching);

		// when hover to unit, highlight
		$scriptHover = '$(".product-zone-item-wrapper").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});';
		$this->registerEndEval('hover-product-zone-item-entry', $scriptHover);
		$this->registerEndEval('hrefizer-product-zone-item-entry', '$.hrefizer();');


		//resize too big company logo
		$this->registerScriptFile('/lib/jquery/plugins/jquery.ahpi.js');
		$scriptLine = '
			$(document).ready(function() {
				var topHeight = 38;
				var updateHeight = false;
				$(\'div[class="inner-logo-wrapper resultset-company-action"] img\').each(function(index, Element){
					height = $(this).attr(\'height\');
					if(height > topHeight) {
						topHeight = height;
						updateHeight = true;
					}
				});

				if(updateHeight) {
					var newHeight = Math.ceil(topHeight + (0.1*topHeight) + 15);
					$(\'div[class="outer-logo-wrapper"]\').each(function(index, Element){
						//change height
						$(this).css(\'height\', newHeight);
					});
				}
			});
		';
		$this->registerEndEval('resize-company-logo-if-height-is-more-than-expected', $scriptLine);

		$txtLengthMax = 400;

		$linkMore = '<a class="more-spec-link"  rel="'.LibUrl::getJsUrl($this->_productStandLink).'">'.Translate(1919).'</a>';

		$productDescription = ( (mb_strlen($this->_productFullDescription, PROJECT_CHARSET)>0 ) ? $this->_productFullDescription : $this->_productDescriptionEn );
		$productDescription = $this->cutIDPText($productDescription,$this->_productStandLink,$txtLengthMax,false);


		$productDescriptionTranslation = $this->cutIDPText($this->_descriptionTranslation,$this->_productStandLink,$txtLengthMax,false);



		$this->registerHeadVarRow("descriptionOrig", $this->_productId, $productDescriptionTranslation);
		$this->registerHeadVarRow("descriptionEn", $this->_productId, $productDescription);
        $this->registerHeadVarRow("linkMore", $this->_productId, $linkMore);

		$script = '
		$(".hiddenToolTip").each(function(){
			var productID = ($(this).attr("id")).replace("toolTip","");
			$("#TN"+productID).attr("title",$(this).html());
		});';

		$this->registerEndEval('IDP.tiptiptitle', $script);
		$script = '
		$(".sPopupProduct")';
		if(LibVisiteur::isGoogleAnalyticsVisitor()){
		$script .= '.click(function(){
			trackEvent("Produit", "Preview", "DivMoreInfo");
		})';
		}
		$script .= '.productZoneTranslate({
			maxWidth:"400px",
			activation:"hover",
			keepAlive:true,
			delay: 1000,
			fadeIn: 800,
			textOrig: descriptionOrig,
			textEn: descriptionEn,
			view : "thumbnail",
		    translateButton : "producttoggleTrad",
			showOrigLabel: "'.Translate(1935).'",
			showEnLabel: "'.Translate(1092, $this->_language).'"
		});
		';


		$this->registerEndEval('IDP.tiptip', $script);

	}

	private function getLeftIcons() {
		$html = "";
		if($this->_productIsNew or $this->_productIdVideo){
			$html .= '<div class="ico">';

			if($this->_productIsNew){
				$icoNew = LibUrl::getNewIcoUrl($this->_language);
				$html .= '<img src="'.$icoNew.'" alt="" /> ';
			}

			if($this->_productIdVideo){
				$icoVideo = LibUrl::getVideoIcoUrl($this->_language);
				$html .= '<img src="'.$icoVideo.'" alt="" /> ';
			}

			$html .= '</div>';
		}
		return $html;
	}

	private function getMoreInfoIcon() {
		$html = '<span class="product-zone-toggleshow" id="productzonetoggleshow_'.$this->_productId.'">';
		if( isset($this->_showPlusButton) && !empty($this->_showPlusButton) ){
			$html .= '<img class="moreinfoprod" id="TN'.$this->_productId.'" src="'.LibUrl::getBaseUrl('img',$this->_language).'/layout/ico_plus.gif" alt="" />';
		}
		$html .= '</span>';
		return $html;
	}

	protected function getSource() {
		return $this->_productImgUrl;
	}

	private function getProductTitle() {
		$html = '';
		$companyName = '';
		if($this->_companyName){
			$companyName = '<span class="alternateCompany">'.$this->_companyName.'</span>';
		}
		$productModel = '';
		if ($this->_productModel != '') {
			$productModel = htmlspecialchars(str_replace(array("<br>","<br/>","<br />"),array(" "," "," "),$this->_productModel), ENT_NOQUOTES, PROJECT_CHARSET, 0);
		}
		$productKWRef = $this->getProductDescription();
		$html .='<strong class="prod-model"><a href="'.$this->_productStandLink.'">'.$productKWRef."<br />".$productModel.$companyName.'</a></strong>';
		return $html;
	}

	private function getProductDescription() {
		return '<span class="prod-title">'.str_replace(array("<br>","<br/>","<br />","&"),array(" "," "," ","&amp;"),LibString::simpleUcFirst($this->_productDescription)).'</span>';
	}

	private function getProductLength() {
		$html = "";
		if($this->_productLength != '') {
			$html .= '<div>'.$this->_productLength.'</div>';
		}
		return $html;
	}

	private function showAdditionalDescription() {
		if((mb_strlen($this->_productFullDescription, PROJECT_CHARSET) > 0) || (mb_strlen($this->_descriptionTranslation, PROJECT_CHARSET) > 0)){
			return true;
		}
		return false;
	}

	private function showPlusButton() {
	    if( (mb_strlen($this->_productFullDescription, PROJECT_CHARSET) > 0) || (mb_strlen($this->_productDescriptionEn, PROJECT_CHARSET) > 0 && mb_strlen($this->_descriptionTranslation, PROJECT_CHARSET) > 0) ){
			return true;
		}
		return false;
	}

	private function getDebugInfo(){
		$argsList = $this->_debugInfo;
		if(!URL::ipExterne() and Application::isSetRequestParameter('SCORE') && $argsList) {
			$debugInfo = '
<table><tr><td><pre style=\'text-align:left\'>
[productID]        =&gt; '.$argsList['productID']."<br/>".'
   -----------------------------------------
[productPriority]  =&gt; '.$argsList['productPriority'].'
[productLength]    =&gt; '.$argsList['productLength'].'
[productCoef]      =&gt; '.$argsList['productSearchSourcesCoef'].'(Source) + '.$argsList['productSearchBonusCoef'].'(Bonus)
[productKeyWord]   =&gt; '.htmlentities($argsList['productKeyWord'], ENT_COMPAT, PROJECT_CHARSET).'
   -----------------------------------------
';
			$debugInfo2 = '';
			if(isset($argsList['productCoefDetails']['searchDatas'])){
				$productSearchBonusCoefficients = array();
				include(Application::getPathBeginning().'/const/search.const.php');

				$debugInfo2 .= '[productSourceCoefDetails]   => ';
				foreach($argsList['productCoefDetails']['searchDatas'] as $word=>$source){
					$debugInfo2 .= "\n	[".$word."]";
					foreach($source as $sourceType){
						$point = '-';
						if(isset($productSearchBonusCoefficients[$sourceType])){
							$point = $productSearchBonusCoefficients[$sourceType];
						}elseif(isset($productSearchSourcesCoefficients[$sourceType])){
							$point = $productSearchSourcesCoefficients[$sourceType];
						}
						$debugInfo2 .= "\n		".$sourceType.'('.$point.')';
					}
				}
			}

$debugInfo .= '
   -----------------------------------------
Sorting:
array_multisort(
	$sortProdPriority, ASC,
	$sortProdCoef,	   DESC,
	$sortProdLength,   DESC,
	$sortProdKeyWord,  ASC
);
</pre></td><td><pre style=\'text-align:left\'>'.$debugInfo2.'</pre></td></tr></table>';

/*			//ToolTip
			$this->registerScriptFile('/lib/jquery/plugins/jquery.tipTip.js');
			$this->registerEndEval('UnitProductDebugDisplay', '$(".prod-image > div > img").tipTip({maxWidth:"700px"});');
			//ToolTip CSS
			$this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
			$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
*/
		}else{
			$debugInfo='';
		}
		return $debugInfo;
	}

}
?>
