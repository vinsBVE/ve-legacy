<?php
BackOffice::includeBFile('BPage/Product/BPageProduct.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitFloatingBar.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitBackOfficeMenu.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitUnavailableData.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitKWRefManagement.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitInfoSocietyDetailed.class.php');
/**
 * Generates the Stag interface
 */
class BPageProduct_Stag extends BPageProduct{

	protected $officeMenuView = false;
	protected $companyInfoView = false;
	protected $productContainerView = false;
	protected $unavailableDataView = false;
	protected $requestView = false;

	protected $rounded_corner_div = array();

	public function __construct($companyId){
		parent::__construct($companyId);
	}

	/**
	 * Returns the Menu View for Customer/Client
	 */
	protected function getOfficeMenuView(){
		if($this->officeMenuView===false){
			$this->officeMenuView = new BViewUnitBackOfficeMenu($this->company);
		}
		return $this->officeMenuView;
	}

	/**
	 * Returns the Company Information View
	 */
	protected function getCompanyInfoView(){
		if($this->companyInfoView===false){
			$this->companyInfoView = new BViewUnitInfoSocietyDetailed($this->company);
			$this->companyInfoView->enable_display_unvailableservice = false;
			$this->companyInfoView->enable_display_ivpn = true;
			$this->companyInfoView->remark_col =145;
		}
		return $this->companyInfoView;
	}

	/**
	 * Returns the service impossible View
	 */
	protected function getServiceUnavailableView(){
		if($this->unavailableDataView===false){
			$this->unavailableDataView = new BViewUnitUnavailableData($this->company);
		}
		return $this->unavailableDataView;
	}

    public function getBody(){
        global $droit;
        $s = BPage::getParameter('s');
        $w = BPage::getParameter('w');
        $l = Application::getLanguage();
        $page_id = 'FicheSociete';
		$this->csm->registerCssFile('/restricted/css/reset.css');
        $this->csm->registerCssFile('/restricted/css/global.tpl.css');
        $this->csm->registerCssFile('/restricted/css/' . Application::getSiteId() . '.tpl.css');
        $this->csm->registerScriptFile('/lib/jquery/jquery.js');
        $this->csm->registerScriptFile('/lib/jquery/plugins/jquery.corner.js');
        $jsNewDisign = '
              function open_societe(s){
            	  var societe_win = window.open("/?f=1&s="+s+"&l=' . $l . '", "societe");
            	  societe_win.focus();
              }
             function go_to_page(new_page){
            	  document.location="/restricted/"+new_page+".php?s=' . $s . '&w=' . $w . ((isset($droit) && ($droit != '')) ? '&droit=' . $droit : '' ) . '";
             }
            $(document).ready(function() {
    		$(".logo_client").corner("bottom 5px");
    		});
       ';
        $this->csm->registerStartEval('blocHeaderNewDisign', $jsNewDisign);
        $bar = new BViewUnitFloatingBar($this->company);
		ob_start();
		?>
		<div id="general" class="ficheSociete">
    		<?php
    		include_once '/home/dirind/www/' . Application::getSiteName() . '/restricted/BackOffice/template/header.php';
    		?>
    		<div id="mainWrapper">
    			<div class="contentWrapper">
    				<br />
    				<div id="fiche_societe" style="display:block;">
        				<div id="infosociety_product" style="background-color: #F9F9F9;padding:14px 1px;width: 100%;">
        					<?= $this->getOfficeMenuView()->getRenderedContent() .
        					    $this->getCompanyInfoView()->getRenderedContent() .
    					        $this->getCompanyMiscellaneousView()->getHtml_CadLink(FALSE) .
    					        '<br />' .
    					        $this->getServiceUnavailableView()->getRenderedContent() .
    					        '<br />' .
    					        $this->getProductContainerView()->getRenderedContent() .
    					        $this->getCompanyMiscellaneousView()->getHtml_CancelModification()
    					    ?>
    					    <div id="linkFormat" class="center">
        					    <?=$this->getCompanyMiscellaneousView()->getHtml_linkFormat()?>
    					    </div>
        				</div>
    				</div>
    				<?= $this->getHtml_BlockUser() . $bar->getRenderedContent() . $this->getHtmlHidden()?>
    			</div>
    		</div>
    		<?php
    		include_once '/home/dirind/www/' . Application::getSiteName() . '/restricted/BackOffice/template/footer.php';
    		?>
		</div>
		<?php
		return ob_get_clean();
	}
}
?>