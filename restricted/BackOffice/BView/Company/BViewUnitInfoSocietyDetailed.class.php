<?php
BackOffice::includeBFile('BView/Company/BViewUnitInfoSocietySimple.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitUnavailableData.class.php');
/**
 * Creates the Detail Info View for the Company
 * This includes additional Divison
 *
 */
class BViewUnitInfoSocietyDetailed extends BViewUnitInfoSocietySimple {
	protected $_companyId = 0;

    /**
     * Société courante.
     *
     * @var BClassCompany
     */
    protected $company;

	public $enable_display_unvailableservice = true;
	public $enable_display_ivpn = false;

	public function __construct($company) {
		parent::__construct($company);
	}

	/**
	 * Main method
	 */
	public function getRenderedContent() {

        $resetIdpTextRewrittenHtml = '';
        if(TRUE === BackOffice::isAdmin()) {
            $resetIdpTextRewrittenHtml = '<input '
                . 'type="button" '
                . 'name="resetIdpTextRewrittenStatus" '
                . 'onclick="resetIdpTextRewrittenStatus(' . $this->company->getCompanyID() . ');" '
                . 'value="Déblocage IDPText réécrits" />';
        }

		$html = '<div id="InfoSociety" style="text-align:left">'
                . $resetIdpTextRewrittenHtml
		 		. $this->lecteurVideo->getLecteurVideoBody()
				. $this->getHtml_Info()
				. $this->getHtml_Coordonnees()
				. $this->getHtmlUnavailableService()
				. $this->getHtml_Remark()
				. '<br /><br /></div> <div style="clear:both;"></div>';

		return $html;
	}

	public function getHtmlUnavailableService(){
		$html = '';
		if($this->enable_display_unvailableservice){
			$companyUnvailableService = new BViewUnitUnavailableData($this->company);
			$html = $companyUnvailableService->getRenderedContent();
		}
		return $html;
	}



	/**
	 * Display the Company Division
	 */
	public function getHtmlDivision(){
		if($this->company->getDivision()!=null && $this->company->getDivision() !='')
			return '<tr>
						<td style="float:right;color:blue;padding: 5px;">
                        Division
                    	</td>
						<td>
							'.$this->company->getDivision().'
						</td>
					</tr>';
		else
			return '';
	}

	/**
	 * Display the Company Location Annonceur.RefPaysMM LibCountry getLabel
	 */
	public function getHtmlCompanyLocation(){
		return ' <td>
       				<span style="font-weight:bold">&nbsp;'.$this->company->getCompanyLocation_world().'</span>
				 </td>';
	}

	/**
	 * Display the Company Group Number  Annonceur.CptGroup
	 */
	public function getHtmlCompanyGroupNumber(){
		$count = $this->company->getCompaniesInGroupCount();

		if(!isset($count))
			return '';
		else
			return '<td>&nbsp;
       					<span style="font-weight:bold;color:#FFFFFF;background-color:'.Application::getSiteBgColor().'">&nbsp;'.intval($count).'&nbsp;</span>
				 	</td>';
	}

	public function getHtmlCompanyIVPN(){
		if($this->enable_display_ivpn){
			return '<div style="margin:2px;text-align:center;font-weight:bold;color:#FFFFFF;background-color:'.Application::getSiteBgColor().'">'.$this->company->getIVPNStatus().'</div>';
		}else
			return '';
	}


}
?>
