<?php
BackOffice::includeBFile('BPage/BPage.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitEditIDPLink.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitForm.class.php');

class BPageModifyIDPLink extends BPage
{

	protected $company;

	public function __construct($companyId){
		parent::__construct();
		$this->company = new BClassCompany($companyId);
	}

	public function getBody(){
		$product_id =  $this->getParameter('idprod');
		$lg = $this->getParameter('lg');
		$view = new BViewUnitEditIDPLink($product_id , $lg);
		$boutonEnregistrer = "<input id=\"bouton_save\" style=\"font-weight:bold;font-size:10pt;\" onclick=\" Valide_modif_link(document.getElementById('idp_".$product_id."_%%lg%%'),".$product_id.",'%%lg%%');\" type=\"button\" value=\"".Translate(436)."\"/>";
		$lesBoutons = array($boutonEnregistrer);
		$formAction = '/restricted/SaveIDP_lien.php?s=' . $this->company->getCompanyID() . '&amp;profil='.Application::getRequestParameterValue('droit');
		$formMethode = 'post';
		$idForm = "FormID";
		$objForm = new BViewUnitForm($idForm, $lesBoutons,$formMethode,$formAction);
		$objForm->AddView($view);
		return '
			<center>
				'.$objForm->getRenderedContent(true).'
			</center>
		';
	}

	protected function getTitle(){
		return Translate(146);
	}
}
?>