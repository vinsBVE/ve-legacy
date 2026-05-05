<?php
include_once(Application::getPathBeginning()."/restricted/restricted_auth.fun.php");
BackOffice::includeBFile('BPage/BPage.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer_DoubleCat.class.php');

class BPageDoublon extends BPage{

	protected $company;

	public function __construct($companyId){
		parent::__construct();
		$this->company = new BClassCompany($companyId);
	}

	public function getBody(){
        #DefParam Interface de gestion des doublons.
		$this->company->initDoublonList();
		$html='<div align="center" style="margin-bottom: 48px;">
						<div style="display:block;width:950px;">';
		$view = new BViewUnitProductContainer_DoubleCat($this->company, $this->company->doublonList[BClassCompany::KeywordAndSpec],Translate(2057), 'red');
		$html .= $view->getRenderedContent();
		$view = new BViewUnitProductContainer_DoubleCat($this->company, $this->company->doublonList[BClassCompany::Keyword],Translate(2058));
		$html .= $view->getRenderedContent();
		$view = new BViewUnitProductContainer_DoubleCat($this->company, $this->company->doublonList[BClassCompany::Spec],Translate(2059));
		$html .= $view->getRenderedContent();

		$html.='	</div>
						<div style="clear:both;"></div>	';

		if( empty($this->company->doublonList[BClassCompany::KeywordAndSpec]) ){
			$html.=	'<div>
							<input type=button onClick="window.opener.saveCompanyInfo('.Application::getRequestParameterValue('reaction').');self.close();" value="'.Translate(720).'">
						</div>';
		} else {
            $nbDoublon = count($this->company->doublonList[BClassCompany::KeywordAndSpec]);
            $this->company->logActionValidationAvecDoublon( $nbDoublon );
        }
		$html.= '
						<div id="ladivhelp" style="display:none; position: absolute; z-index:11;"></div>
					</div>';

		return $html;
	}

	protected function getTitle(){
		return Translate(146);
	}
}
?>