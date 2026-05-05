<?php
BackOffice::includeBFile('BPage/Product/BPageProduct_Stag.class.php');

class BPageProduct_Commercial extends BPageProduct_Stag{

	protected $kwrefView = false;
	protected $rounded_corner_div = array();

	/**
	 * Returns the keyword placing in google
	 */
	protected function getKWRefMangamentView(){
		if ($this->kwrefView === FALSE) {
			$this->kwrefView = new BViewUnitKWRefManagement($this->company);
			$this->kwrefView->title = Translate(2024);
			$this->kwrefView->display_getHtml_googleButton = TRUE;
		}
		return $this->kwrefView;
	}


    public function getBody(){
        global $droit;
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
        $this->csm->registerScriptFile('/restricted/BackOffice/BView/Company/BViewUnitBackOfficeMenu.js');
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
    		include_once("/home/dirind/www/".Application::getSiteName()."/restricted/BackOffice/template/header.php");
    		?>
    		<div id="mainWrapper">
    			<div class="contentWrapper">
    				<div id="fiche_societe" style="display:block;">
    				<?= $this->getOfficeMenuView()->getRenderedContent()?>
        				<div style="background-color:#F9F9F9;padding:14px 0; width: 100%;">
        					<?= $this->getCompanyInfoView()->getRenderedContent().
    					        $this->getCompanyMiscellaneousView()->getHtml_CadLink(false).
    					        '<br />'.
    					        $this->getServiceUnavailableView()->getRenderedContent().
    					        '<br />'.
    					        $this->getProductContainerView()->getRenderedContent().
    					        $this->getCompanyMiscellaneousView()->getHtml_CancelModification()
    					    ?>
    					    <div id="linkFormat" class="center">
        					    <?=$this->getCompanyMiscellaneousView()->getHtml_linkFormat()?>
    					    </div>
    					    <div id="definitionsProduits" class="center">
        					    <?=$this->getCompanyMiscellaneousView()->getHtml_DefinitionsProduits()?>
        					</div>
        				</div>
        				<br />
    					<div id="kwrefManagement" class="center">
        					<?=$this->getKWRefMangamentView()->getRenderedContent()?>
    					</div>
    				</div>
    				<?= $this->getHtml_BlockUser().$this->getHtmlHidden()?>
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
