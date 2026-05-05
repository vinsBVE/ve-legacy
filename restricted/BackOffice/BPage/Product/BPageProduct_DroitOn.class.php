<?php
BackOffice::includeBFile('BPage/Product/BPageProduct.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitFloatingBar.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitInfoSocietyDetailed.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitBackOfficeDroitOnMenu.class.php');

class BPageProduct_DroitOn extends BPageProduct
{
	protected $officeDroitOnMenuView = FALSE;
	protected $productContainerView = FALSE;
	protected $companyInfoView = FALSE;

	public function __construct($companyId)
    {
		parent::__construct($companyId);

		//register background color of page
        $this->csm->registerStyle('bodyStyle', 'body{background-color: #F9F9F9;margin-left:0;}');
		$this->csm->registerHeadComplement('vbs','
			<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
		');
	}

	/**
	 * Returns the Company Information View
	 */
	protected function getCompanyInfoView(){
		if($this->companyInfoView===false){
			$this->companyInfoView = new BViewUnitInfoSocietyDetailed($this->company);
		}
		return $this->companyInfoView;
	}

	/**
	 * Returns the Technical Menu View
	 */
	protected function getofficeDroitOnMenuView(){
		if($this->officeDroitOnMenuView===false){
			$this->officeDroitOnMenuView = new BViewUnitBackOfficeDroitOnMenu($this->company);
		}
		return $this->officeDroitOnMenuView;
	}

	public function getBody()
    {
		$bar = new BViewUnitFloatingBar($this->company);
		return '
			<div align="center" style="margin-bottom: 48px;">
				<div id="fiche_societe">
					' . $this->getofficeDroitOnMenuView()->getRenderedContent() . '
					<a name="top"></a>
					<div id="infosociety_product" style="background-color: #F9F9F9;">
					' . $this->getCompanyInfoView()->getRenderedContent()
					. $this->getProductContainerView()->getRenderedContent()
					. $this->getCompanyMiscellaneousView()->getRenderedContent()
					. '
					</div>
				</div>
			</div>
			'
			. $this->getHtml_BlockUser()
			. $bar->getRenderedContent()
			. $this->getHtmlHidden();

	}

}
?>
