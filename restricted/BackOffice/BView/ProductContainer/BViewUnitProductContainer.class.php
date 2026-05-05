<?php
BackOffice::includeBFile('BView/BView.class.php');
/**
 * Parent class of BViewUnitProductContainer_Group
 * This will be a single group container which will contain the Bar and products for that group
 * List will be done by BViewListProductContainer.class.php
 * -Register the + and - click
 * -has getView() function which will get the user's cookie to determine to display thumbnail or detail view
 */
abstract class BViewUnitProductContainer extends BView {

	protected $useProductContainerState;	// Determine to use state from container or default to thumbnail.
	protected $needToCheckDuplicateValue;   // Determine to check if product has duplicate value.
	protected $company;                     // Company of the Product.
	protected $productsCount;				// Number of products in the container.
	protected $container;					// BClass group.
	protected $view;						// Group.
	protected $id;							// integer, ID of group.

	public    $firstContainer = false;
	public    $lastContainer = false;

	protected static $displayPermissionThumbnail;	// Control the display based on permission.
	protected static $displayPermissionDetail;		// Control the display based on permission.

    /**
     * Service des prix de produit.
     *
     * @var ProductPriceService
     */
    private $_pricesService;

	public function __construct($container, $view) {
		parent::__construct();
		$this->includeFiles(__FILE__, TRUE, TRUE);
		$this->view = $view;
		$this->id = $container->getID();
		$this->container = $container;
		$this->productsCount = count($container->productList);
		$this->useProductContainerState = TRUE;
		$this->needToCheckDuplicateValue = FALSE;
		$this->company = NULL;
		self::$displayPermissionThumbnail = array('getHeader' => array());
		self::$displayPermissionDetail = array('getHeader' => array('STAG','ON'));
        $this->_pricesService = Application::getIocComponent('ProductPriceService');
		$this->csm->registerHeadComplement('BViewUnitProductContainer.IELower','
			<!--[if lt IE 8]>
				<style type="text/css">
					.bothumbl_pack{
						margin-left: -40px;
					}

					.change_gorder_button{
						cursor: pointer;
						height: 9px;
						width:20px;
					}

					.adjustHeight{
						position: relative;
						top: 12%;
					}
				</style>
			<![endif]-->
		');
		// Don't register the togger trigger if it request from ajax.
		if (is_null(Application::getRequestParameterValue('ajax', null))) {
			/**
			 * Contain javascript for
			 * 1) toggling of + and -
			 * 2) toggleCheckBox
			 * @return unknown_type
			 */
			$this->csm->registerEndEval('BViewUnitProductContainer', '
		    	$(document).ready(function(){
		            document.body.onmousemove=get_position;

					$(".toggle_trigger").live(\'click\', function() {
						var $clicked = $(this);
						var $zone = $($clicked.parents(".bopl_bar").next(".bopl_content"));

						if($(this).hasClass("open")){
							$zone.hide();
							switchClass($(this), "open", "close");
							$(this).css("background-position","-408px -32.5px");
						}
						else{
							$zone.show();
							switchClass($(this), "close", "open");
							$(this).css("background-position","-432px -32px");
						}
						$("#VE_Sig").css({margin: 0});
					});
				});
			');
		}
	}

	/**
	 * main method
	 */
	public function getRenderedContent() {
        $div_blog = '<div id="bog_' . $this->id . '" class="product_list" style="background-color: #F9F9F9;">';
        if ('STAG' === Application::getRequestParameterValue('droit')) {
            $div_blog = '<div id="bog_' . $this->id . '" class="product_list" style="background-color: #F9F9F9;">';
        }

		$html = $div_blog . $this->getHtmlBar() . '
				<div class="bopl_content">
					<div class="bopl_products_container" style="width: 100%;">
							' . $this->getHeader() . '
							<div class="bopl_products">
								' . $this->getBody() . '
							</div>
					</div>
				</div>';

        if ('Group' === $this->view) { // Add group button.
            $html .= '<div class="group-range"><div style="clear:both;"></div><div onclick="add_group(this)" class="add-range divCenter">
                ' . Translate(1984) . '
            </div></div>';
        }

        $html .= '</div>';
        return $html;
	}

	public function setUseProductContainerState($flag){
		$this->useProductContainerState = $flag;
	}

    /**
     * Set the compagny class.
     *
     * @param BClassCompany $compagny
     *
     * @return void
     */
	public function setNeedToCheckDuplicateValue(BClassCompany $company){
		$this->needToCheckDuplicateValue = TRUE;
        $this->company = $company;
	}

	/**
	 * get default view or based on clients cookie
	 */
	public function getViewState(){
		if($this->useProductContainerState){
			return $this->container->getState();
		}else{
            if('STAG' === Application::getRequestParameterValue('droit')) {
                return 'detail';
            }
			return 'thumbnail';
		}
	}

	protected function getBody(){
		$length = count($this->container->productList);
		$counter = 1;

		switch ($this->getViewState()) {
			case 'detail':
				BackOffice::includeBFile('BView/Product/BViewUnitProductDetailed.class.php');
				$html = '<div class="bodetail_pack container'.$this->container->getID().'" id="bodetail_pack'.$this->container->getID().'">';
                foreach ($this->container->productList as $order => $product) {
					if( $this->container->getID() == BClass::getEmptySubCat() ){
						$order = 0;
					}
                    // On incrémente $order pour qu'il commence au moins à 1 et ainsi éviter les pb javascript sur la fiche société.
					$productView = new BViewUnitProductDetailed($product,$this->view,$this->container->getID(),$counter);
					$productView->setProductPosition($length,$counter);

                    $nbDuplicateValue = 0;
                    if (TRUE === $this->needToCheckDuplicateValue) {
                        $color = $productView->getColorProduct();
                        $nbDuplicateValue = $this->company->getDuplicateValue($product->getProductID(), $color);
                        $productView->setNbDuplicateValue($nbDuplicateValue, $color);
                    }

					$html .= '
						<div class="product_detail" id="product_'.$product->getProductID().'">
							'.$productView->getRenderedContent()
							. $this->getAddProductButton($order + 1) . '
						</div>
					';
					$counter++;
				}
				//For Empty product Container
				if( $length == 0 ){
					$html .= $this->getAddProductButton();
				}
				$html .= '</div>';
                break;
			case 'thumbnail':
				BackOffice::includeBFile('BView/Product/BViewUnitProductThumbnail.class.php');
				$html = '<div class="bothumbl_pack" id="bothumbl_pack_' . $this->container->getID() . '">
						<ul class="container' . $this->container->getID() . '">';

                // On récupère la liste des prix de la société.
                $companyId = (int)Application::getRequestParameterValue("s");
                $priceBeanMap = $this->_pricesService->findPriceBeanByCompanyId($companyId, WebContextManagerImpl::getSiteId(), TRUE);
				foreach ($this->container->productList as $order => $product) {
                    $productView = new BViewUnitProductThumbnail($product, $this->view, $this->container->getID(), $order, $priceBeanMap->get($product->getProductID()));
					$productView->additional_title = Translate(2075);
					$productView->setProductPosition($length, $counter);
					$html .= $productView->getRenderedContent();
					$counter++;
				}

				$html .= '</ul>
					</div>';

				if ($this->container->getID() != BClass::getEmptySubCat()) {
					$html .= '<div class="blue_add_box thumbnail_size blue_button" style="margin-top:4px;" onclick="addProduct(' . $this->container->getID() . ');">
							<div>' . str_replace(' ', '<br />', Translate(1963)) . '</div>
						</div>';
				}
                break;
		}

        return $html;
	}

	protected function getAddProductButton($order = FALSE) {
		if( $this->container->getID() != BClass::getEmptySubCat() ){
			$addProductParameters = $this->container->getID();
			if( $order ){
				$addProductParameters .= ','.($order+1);
			}
			return '
				<div class="addBar">
					<span class="add-button" onclick="addProduct('.$addProductParameters.');">
						'.Translate(1963).' '.Translate(1456).'
					</span>
				</div>
			';
		}
	}

	protected function getbuttonClass($type){
		if( $this->getViewState() == $type ){
			return 'tabbed_button_active';
		}

		return 'tabbed_button_inactive';
	}


	abstract public  function getHtmlBar();

	/**
	 * Handles the display for Tout offline, Tout online,
	 */
	public function getHeader(){
        $html = '';
		if($this->getDisplayPermission(__FUNCTION__)){
            $html = '<div>
						<span style="float:left;" class="blue">'
							.$this->getHtml_selectAllNone()
							.$this->getHtml_onlineOffline()
							.'
						</span>
							'.$this->getHtml_arrangeOrder().'
						<div style="clear: both;"></div>
					</div>
					<div style="padding: 5px; border-bottom: 1px solid #D8D8D8;"></div>
					';
		}

        return $html;
	}

	public function getHtml_arrangeOrder(){
		if( $this->container->orderByNumeric ){
			$classAlpha = "tabbed_group_inactive";
			$classNumeric = "tabbed_group_active";
		}
		else{
			$classAlpha = "tabbed_group_active";
			$classNumeric = "tabbed_group_inactive";
		}
		return '
			<span style="float:right;">
				<span id="orderofconta_'.$this->id.'" class="'.$classAlpha.'" onclick="switch_orderBy(this, '.$this->id.', \'alphabetic\');">'.Translate(1981).'</span>&nbsp;
				<span id="orderofcontn_'.$this->id.'" class="'.$classNumeric.'" onclick="switch_orderBy(this, '.$this->id.', \'numeric\');">'.Translate(1982).'</span>&nbsp;
			</span>
		';
	}

	public function getHtml_selectAllNone(){
			return '
				<span style="cursor:pointer;" onclick="toggleCheckBox($(\'.select_product_group_'.$this->id.'\'),true);">'.Translate(1977).'</span>&nbsp;/&nbsp;
				<span style="cursor:pointer;" onclick="toggleCheckBox($(\'.select_product_group_'.$this->id.'\'),false);">'.Translate(1980).'</span>&nbsp;';
	}

	public function getHtml_onlineOffline(){
			return '
				<span style="cursor:pointer;" onclick="toggleProductOnline('.$this->id.', true, 0);">'.Translate(1978).'</span>&nbsp;
				<span style="cursor:pointer;" onclick="toggleProductOnline('.$this->id.', true, 1);">'.Translate(1979).'</span>';
	}

	public function getDisplayPermission($functionName){
		switch($this->getViewState()){
			case 'detail': 		return  in_array(BackOffice::getPermission(), self::$displayPermissionDetail[$functionName]);
			case 'thumbnail': 	return  in_array(BackOffice::getPermission(), self::$displayPermissionThumbnail[$functionName]);
		}
	}

	public function getProductCountDico($count){
		if($count<=1)//singular for 0 or 1 product
			return Translate(1972);
		else//plural
			return Translate(1973);
	}

}
?>
