<?php
BackOffice::includeBFile('BPage/Product/BPageProduct.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitBackOfficeMenu.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitVEContact.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitCompanyContact.class.php');
/**
 * Generates the Customer/Client interface
 */
class BPageProduct_Customer extends BPageProduct{

	protected $officeMenuView = false;
	protected $companyInfoView = false;
	protected $productContainerView = false;
	protected $veContact = false;
	protected $companyContact = false;

	protected $rounded_corner_div = array();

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
			$this->companyInfoView = new BViewUnitInfoSocietySimple($this->company);
		}
		return $this->companyInfoView;
	}

	/**
	 * Returns the VE Contact View
	 */
	protected function getVEContactView(){
		if($this->veContact===false){
			$this->veContact = new BViewUnitVEContact($this->company);
		}
		return $this->veContact;
	}

	/**
	 * Returns the Company  Contact View
	 */
	protected function getCompanyContactView(){
		if($this->companyContact===false){
			$this->companyContact = new BViewUnitCompanyContact($this->company);
		}
		return $this->companyContact;
	}

    public function getBody(){
        global $__GLOB__, $droit;
        $SITE_NAME = Application::getSiteName();

        $s = BPage::getParameter('s');
        $w = BPage::getParameter('w');
        $l = Application::getLanguage();
        $page_id = 'FicheSociete';
		$this->csm->registerCssFile('/restricted/css/reset.css');
        $this->csm->registerCssFile('/restricted/css/global.tpl.css');
        $this->csm->registerCssFile('/restricted/css/'.Application::getSiteId().'.tpl.css');
        $this->csm->registerScriptFile('/lib/jquery/jquery.js');
        $this->csm->registerScriptFile('/lib/jquery/plugins/jquery.corner.js');
        $jsNewDisign = '
              function open_societe(s){
            	  var societe_win = window.open("/?f=1&s="+s+"&l='.$l.'", "societe");
            	  societe_win.focus();
              }
             function go_to_page(new_page){
            	  document.location="/restricted/"+new_page+".php?s='.$s.'&w='.$w.((isset($droit)&&($droit!=''))? '&droit='.$droit :'' ).'";
             }
            $(document).ready(function() {
    		$(".logo_client").corner("bottom 5px");
    		});
       ';
        $this->csm->registerStartEval("blocHeaderNewDisign",$jsNewDisign);
		ob_start();
		?>
		<div id="general" class="ficheSociete">
    		<?php
    		include_once "/home/dirind/www/" . Application::getSiteName() . "/restricted/BackOffice/template/header.php";
    		?>
    		<div id="mainWrapper">
    			<div class="contentWrapper">
    				<div id="fiche_societe" style="display:block;">
        				<div id="infosociety_product">
        					<?= $this->getOfficeMenuView()->getRenderedContent().$this->getCompanyInfoView()->getRenderedContent().
        					    $this->getProductContainerView()->getRenderedContent().
        					    $this->getCompanyContactView()->getRenderedContent()
        					?>
        				</div>
    				</div>
                    <div id="zonewaiting" style="display:none">
                        <img src="https://<?= make_url_site($l, "img") ?>/images_<?= $__GLOB__->SITE_ID() ?>/2ai/wait24.gif" id="imgwaiting" alt=""/>
                        <br/><br/>
                        <span><?= Translate(452) ?></span>
                    </div>
    				<?= $this->getHtmlHidden()?>
    			</div>
    		</div>
    		<?php
    		include_once("/home/dirind/www/".Application::getSiteName()."/restricted/BackOffice/template/footer.php");
    		?>
		</div>
		<?php
		return ob_get_clean();
	}

}

?>