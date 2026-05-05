<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/AbstractViewUnitProduct.class.php');

class ViewUnitPreviewProduct extends AbstractViewUnitProduct {
    private static $_COMPTEUR = 0;

    private $_ajaxifier;
	/**
	 * @param int $productId
	 * @param string $language
	 */
	public function __construct($productId, $language, $debugInfo=false, $appelAjax = false){
		$this->_productId = $productId;
		$this->_language = $language;
		$this->ID = $productId;
		$this->_debugInfo = $debugInfo;
		$this->_ajaxifier = $appelAjax;
	}

	protected function getDebugInfo(){
		$argsList = $this->_debugInfo;
		if(!URL::ipExterne() && Application::isSetRequestParameter('SCORE') and $argsList ){
			$debugInfo = '
<table><tr><td><pre style=\'text-align:left\'>
[productID]        =&gt; '.$argsList['productID'].'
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

			//ToolTip
			$this->registerScriptFile('/lib/jquery/plugins/jquery.tipTip.js');
			$this->registerEndEval('UnitProductDebugDisplay', '$(".product-img > div > div > div > img").tipTip({maxWidth:"700px"});');

		}else{
			$debugInfo='';
		}
		return $debugInfo;
	}

	protected function getElementData(){
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
		$elementproduct = Application::createObject('ElementProduct', array($this->_productId, $this->_language));
		$this->_productDescription = $elementproduct->getKeywordSing();
		$this->_altImageProduct = $elementproduct->getNameKWRef();
		if ($elementproduct->getModel() != '') {
			$this->_productModel = $elementproduct->getModel();
		}
		if(Application::getSiteId()=="ne" &&$elementproduct->getLength()!=0){
			$this->_productLength = $elementproduct->getLength() .'m <img src="'. LibUrl::getLengthIcoUrl($this->_language) . '" alt="" /> '.$elementproduct->getLength($type = 'ft').'ft';
		}
		$this->_productIsNew = $elementproduct->getIsNew();
		$this->_productIdVideo = $elementproduct->getIdVideo();
		$this->_companyName = $elementproduct->getCompanyName();
		require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
		$this->_productImgUrl = LibUrl::getFrontMainProductPictureUrl($elementproduct->getId(), 'pp', $elementproduct->getKeyword());
		$this->_productImgLargeUrl = LibUrl::getFrontMainProductPictureUrl($elementproduct->getId(), 'p', $elementproduct->getKeyword());
		// On récupère le lien vers l'image medium m2 du produit
		$this->_productImgMediumUrl = LibUrl::getFrontMainProductPictureUrl($elementproduct->getId(), 'm2', $elementproduct->getKeyword());
		$data = array(
			'NomSoc' 	=> $elementproduct->getCompanyName(),
			's' 		=> $elementproduct->getCompanyId(),
			'IDProduit' => $elementproduct->getId()
		);
		$this->_productStandLink = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $data);
		$this->_productFullDescription = $elementproduct->getDescription();
		$this->_productDescriptionEn = $elementproduct->getDescriptionEn();
		$this->_descriptionTranslation = $elementproduct->getTranslation();
	}

	/**
	 * Initialize attribute htmlcontent
	 * @return string
	 */
	protected function initHtmlContent(){
	    if(($this->_ajaxifier) && (self::$_COMPTEUR < 3)) {
	        self::$_COMPTEUR++;
	        return "";
	    }
		$debugInfo = $this->getDebugInfo();
		$title = "";

	    if (mb_strlen($this->_productFullDescription, PROJECT_CHARSET) > 0) {
			$title = $this->getToolTipTitle($this->_productFullDescription);
			$showButton = false;
		} else if (mb_strlen($this->_descriptionTranslation, PROJECT_CHARSET) > 0) {
			$title = $this->getToolTipTitle($this->_descriptionTranslation);
			$showButton = true;
		} else {
			$title = $this->getToolTipTitle("");
			$showButton = false;
		}

		$html = '
			<div class="product-preview" id="productpreview_'.$this->_productId.'" >';
		$html .= '<div class="prod-img">';
		if($this->_productIsNew){
			$html .= '
					<div><img class="ico-new" src="'.LibUrl::getNewIcoUrl($this->_language).'" alt="" /></div>';
		}
		$html .= '<a name="productJS_'.$this->_productId.'" href="'.$this->_productImgMediumUrl.'" rel="'.LibUrl::getJsUrl($this->_productStandLink).'" class="sPopupProduct">';

		$html .= '
					<img class="image" src="'.$this->_productImgUrl.'" alt="'.htmlentities($this->_altImageProduct, ENT_COMPAT, PROJECT_CHARSET).'"';
		if($debugInfo){
		    $html .= ' onmouseover="document.getElementById(\'tooltipDebug'.$this->_productId.'\').style.display = \'block\'" onmouseout="document.getElementById(\'tooltipDebug'.$this->_productId.'\').style.display = \'none\'" ';
		}
		$html .= '/></a>
					<span></span>
				</div>
				';
		if($debugInfo){
			$html .= '<div id="tooltipDebug'.$this->_productId.'" style="position:absolute; display:none; z-index:10001; background:#888888; line-height:1em;">
						 '.$debugInfo.'
					</div>';
		}
		$html .= '<div class="prod-title">
					<strong>
						<a href="'.$this->_productStandLink.'">';


		$html .= '
				<span style="font-weight: bold;">'.str_replace(array("<br>","&"),array("</span><span class='indent prevdesc'>","&amp;"),LibString::simpleUcFirst($this->_productDescription)).'</span>';

		if ($this->_productModel != ''){
			$html .= '
							<span class="JSAddBreakLine">&nbsp;</span>'.$this->_productModel.'';
		}

		if($this->_companyName){
			$html .= '
							<span class="alternateCompany">'.$this->_companyName.'</span>';
		}

		$html .= '
						</a>
					</strong>
					';
		$html .= '<div class="hiddenToolTip" id="toolTip'.$this->_productId.'">'.$title.'</div>';

		if($this->_productLength != ''){
			$html .= '<span class="prod-length">'.$this->_productLength.'</span>';
		}
		if($this->_productIdVideo){
			$html .= '<img class="video" src="'.LibUrl::getVideoIcoUrl($this->_language).'" alt="" />';
		}
		$html .= '</div>
		</div>';
		return $html;
	}

	/**
	 * @see AbstractView::includeCSS()
	 */
	protected function includeCSS(){
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewProduct.tpl.css');
	    //ToolTip CSS
	    $this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$script = '

		$(".product-preview").each(function(){
			var divID = $(this).attr("id");
			var targetID = "productzonetoggleshow" + divID.substring(divID.indexOf("_"));
			$(this).find(".prod-title").prepend($("#"+targetID));
		});';

		$script .= '
			$(".JSAddBreakLine").each(function(){
				$(this).html(\'<br />\');
			});';
		$this->registerEndEval('AdjustDisplay', $script);

		$txtLengthMax = 400;

		$linkMore = '<a rel="'.LibUrl::getJsUrl($this->_productStandLink).'">'.Translate(1919).'</a>';

		$productDescription = ( (mb_strlen($this->_productFullDescription, PROJECT_CHARSET) > 0) ? $this->_productFullDescription : $this->_productDescriptionEn );
		$productDescription = $this->cutIDPText($productDescription,$this->_productStandLink,$txtLengthMax,false);
		$productDescriptionTranslation = $this->cutIDPText($this->_descriptionTranslation,$this->_productStandLink,$txtLengthMax,false);

		$this->registerHeadVarRow("descriptionOrig", $this->_productId, $productDescriptionTranslation);
		$this->registerHeadVarRow("descriptionEn", $this->_productId, $productDescription);
        $this->registerHeadVarRow("linkMore", $this->_productId, $linkMore);

		$script = '
		$(".hiddenToolTip").each(function(){
			var productID = ($(this).attr("id")).replace("toolTip","");
			$("#TN"+productID).attr("title",$(this).html());
		});
		';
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
			view : "tile",
			translateButton : "producttoggleTrad",
			showOrigLabel: "'.Translate(1935).'",
			showEnLabel: "'.Translate(1092, $this->_language).'"
		});
		';
		$this->registerEndEval('IDP.tiptip', $script);

		$this->registerScriptFile('/scripts/cookies.fun.js');
		$this->registerEndEval('save-lastVisitedProductID-cookie', '$(".product-preview").click(function() {
			var productId= this.id.substring(15);
			SetCookie("lastVisitedProductID",productId);
		});');

		$scriptLine = '
		if ($.browser.webkit==undefined) {
			$(".product-img .ico").each(function(){
				$(this).css({top:$(this).parent().position().top});
				$(this).css({left:$(this).parent().position().left});
			});
		}
		';
		//$this->registerStartEval('icon-position-entry', $scriptLine);

		$scriptCenterImage = '
			$(".product-img img").each(function(){
				var _prev_height = $(this).parent().height();
				var _curr_height = $(this).height();
				var _curr_top = (_prev_height-_curr_height)/2;
				$(this).css("margin-top",_curr_top+"px");
			});
		';
		//$this->registerEndEval('vertical-align-middle-image-ie7', $scriptCenterImage);
	}
}
?>
