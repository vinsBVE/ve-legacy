<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/AbstractViewListResultSet.class.php');

abstract class AbstractViewListResultSetProducts extends AbstractViewListResultSet {
	/**
	 * @var int
	 */
	protected $_companyId;
	protected $_debugInfo=false;
	public $_ajaxifier;
	/**
	 * @param int $companyId
	 * @param string $language
	 * @param array $productIds
	 * @param int $firstOffset [optionnal]
	 * @param int $maxElementToDisplayPerPage [optionnal]
	 */
	public function __construct($companyId, $language, $productIds, $firstOffset = 0, $maxElementToDisplayPerPage = false, $appelAjax = false){
		$this->ID = $companyId;
		$this->_companyId = $companyId;
		$this->_language = $language;
		$this->elementData = $productIds;
		$this->_firstOffset = $firstOffset;
		$this->_maxElementToDisplayPerPage = $maxElementToDisplayPerPage;
		$this->_ajaxifier = $appelAjax;
		
		parent::__construct();
	}
	
	public function setDebugInfo($debugArray){
		$this->_debugInfo = $debugArray;
	}
	
	/**
	 * @return string
	 */
	protected function initHtmlContent(){
		if($this->_getMaxElementToDisplayPerPage() > 0){
			$hiddenProducts = array_slice($this->elementData, $this->_getMaxElementToDisplayPerPage(), $this->getTotalElementCount());
			$this->registerHeadVarRow('fullProductsByCompany', $this->_companyId, $this->elementData);
			$this->registerHeadVarRow('hiddenProductsByCompany', $this->_companyId, $hiddenProducts);
			$ajaxPageUrl = Application::getCurrentUrlTool()->getFullUrl('ajaxSeeHiddenProducts', array());
			if(!empty($hiddenProducts)){
				$script = '
					$(".resultset-footer-link span").css("cursor", "pointer").click( 
						function(){
							var regexHideResult = /no-more-products/;
							if(!$(this).attr("class").match(regexHideResult)){
								var url = "'.$ajaxPageUrl.'";
								var id = this.id.substring(1);
								var params = {
									companyId : id,
									productIds : fullProductsByCompany[id],
									displayMode : "'.$this->_getDisplayMode().'"
								};
								var callback = function(html){
									if(html){
										var elementsToAdd = $(html).children();
										$("#P"+id).html(elementsToAdd);
										$.scrollTo($("#P"+id),800,{offset:{top:-200}});
										$(this).html("");
										$(this).removeClass("more-products");
										$(this).addClass("no-more-products");
									}
								};
								$(this).ajaxer(url, params, callback);
							
							}
							else{
								var id = this.id.substring(1);
								$("#P"+id).html("");
								$.scrollTo($("#R"+id),800,{offset:{top:-200}});
								$(this).html($(this).attr("title"));
								$(this).removeClass("no-more-products");
								$(this).addClass("more-products");
							}
						}
					);
				';
				$this->registerStartEval('resultset-pagination-link.click', $script, 'document');
			}
			switch( get_class($this) ){
				case "ViewListResultSetProductsDisplayedAsThumbnail":
					$modeName ='product-thumbnail';
					break;
				case "ViewListResultSetProductsDisplayedAsTile":
					$modeName ='productpreview';
					break;
			}
			$script ='
				if(GetCookie("lastVisitedProductID")!= null){
					var lastVisitedProductID = GetCookie("lastVisitedProductID");
					var x;
					var companyId = null;
					var productExist = false;
					for(x in fullProductsByCompany){
						var y;
						for(y in fullProductsByCompany[x]){
							if(fullProductsByCompany[x][y]==lastVisitedProductID){
								productExist = true;
							}
							if(hiddenProductsByCompany[x][y]==lastVisitedProductID){
								companyId = x;
							}
						}
					}
					if(productExist){
						if(companyId !=null){
							var url = "'.$ajaxPageUrl.'";
							var id = companyId;
							var params = {
								companyId : id,
								productIds : fullProductsByCompany[id],
								displayMode : "'.$this->_getDisplayMode().'"
							};
							var callback = function(html){
								if(html){
									var elementsToAdd = $(html).children();
									$("#P"+id).html(elementsToAdd);
									$("#C"+id).find("img").attr("src","'.LibUrl::getBaseUrl('img',$this->_language).'/new-graphics/main/picto-moins.gif");
									$.scrollTo($("#'.$modeName.'_"+lastVisitedProductID),800,{offset:{top:-200}});
								}
							};
							jQuery.ajaxer(url, params, callback);
						}
						else{
							$.scrollTo($("#'.$modeName.'_"+lastVisitedProductID),800,{offset:{top:-200}});
						}
					}
				}	
			';
			$this->registerEndEval('postion-on-lastVisitedProduct', $script, 'document');
		}
		return '<div class="resultset-products-list">'.parent::initHtmlContent().'</div>';
	}
	
	protected function getElementData(){}
	
	/**
	 * @return string
	 */
	public function getHeader(){
		return '';
	}
	
	/**
	 * @return string
	 */
	public function getFooter(){
		$footer = '';
		if($this->_getHiddenProductCount() > 0){
			global $NBRRESULT;
			$NBRRESULT = $this->_getHiddenProductCount();
			if( 1 == $this->_getHiddenProductCount() ) {
			    $moreResult = $this->_getHiddenProductCount().' '.Translate(1972);
			} else {
			    $moreResult = $this->_getHiddenProductCount().' '.Translate(1973);
			}
			$footer = '
					<div class="hiddenProductList" id="P'.$this->ID.'"></div>
					<div class="resultset-footer-link">
						<span id="C'.$this->ID.'" title="'.$moreResult.'" class="more-products">'.$moreResult.'</span>
					</div>';
		}
		return $footer;
	}
	
	/**
	 * @return int
	 */
	protected function _getHiddenProductCount(){
		$hiddenProductCount = 0;
		if($this->_getMaxElementToDisplayPerPage() > 0){
			$hiddenProductCount = $this->getTotalElementCount() - $this->_getMaxElementToDisplayPerPage();
		}
		return $hiddenProductCount;
	}
	
	/**
	 * @return string
	 */
	abstract protected function _getDisplayMode();
	
	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProducts.tpl.css');
	}
	
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hoverize.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hrefizer.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.scrollTo.js');
		if($this->_getHiddenProductCount() > 0){
			$this->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
		}
		$this->registerEndEval('hoverize-resultset-products-list', '$(".product-preview").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});');
		$this->registerEndEval('hrefizer-resultset-products-entry', '$.hrefizer();');
	}
}
?>