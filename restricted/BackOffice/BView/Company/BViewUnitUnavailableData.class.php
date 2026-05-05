<?php
BackOffice::includeBFile('BView/BView.class.php');
require_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/UserTypeEnum.class.php";
/**
 * Creates the Services impossible table View for the Company
 *
 */
class BViewUnitUnavailableData extends BView {
	protected $_companyId = 0;
	/**
     * Bean de la société
     *
     * @var BClassCompany
     */
    protected $company;
	protected $_nbVideo;

	public function __construct(BClassCompany $company) {
		parent::__construct();
		$this->ID = get_class($this);
		$this->company = $company;
		$this->csm->registerStartEval('BViewUnitCompanyUnavailableData','
			function getDayDate(){
                var now = new Date();
                var day = now.getDate();
                if(day < 10) day = \'0\' + day;
                var monthnumber = now.getMonth()+ 1;
                if(monthnumber < 10) monthnumber = \'0\' + monthnumber;
                var year = now.getFullYear();
                var dateString = day+\' / \'+monthnumber +\' / \'+year;
                return dateString;
            }

            function saveServiceImpossible(){
            	var callback = function(request){
					var html = getResponseHTML(request);
					if(html){
						$("#service_unavailable_data").html(html);
						feedback_animation("serviceImpossibleButton", true);
					}
				};
    			var parameters ={
					IDPLien: 	document.getElementById("dt_idp_lien").value,
					IDPLien_Old:   document.getElementById("dt_idp_lien_old").value,
					IDPTexte: 	document.getElementById("dt_idp_text").value,
					IDPTexte_Old:  document.getElementById("dt_idp_text_old").value,
					PDF: 	document.getElementById("dt_pdf").value,
					PDF_Old:   document.getElementById("dt_pdf_old").value,
					Gima: 	document.getElementById("dt_gima").value,
					Gima_Old:  document.getElementById("dt_gima_old").value,
					Video: 	document.getElementById("dt_video").value,
					Video_Old:     document.getElementById("dt_video_old").value
				}
				load(\'Product-SaveServiceUnavailableData\',parameters,callback);
    		}
		');
	}


	/**
	 * Main method
	 */
	public function getRenderedContent() {
		return '
            <div ' . BView::getHelpZoneBalise('droiton', 'infoszoneservicerecup') . '>
                <div id="service_unavailable_data" style="margin-top: 32px;">' . $this->getHtml_ServiceImpossible() . '
                </div>
            </div>';
	}

	/**
	 * code html de l'en-tete "Services impossibles à récupérer
	 */
	public function getHtml_ServiceImpossible(){
		global $s, $w, $user;
		$size = 14;
		$nbPdf = $this->company->getPDFsCount();
		$nbPress = $this->company->getNewsCount();
		$nbSalon = $this->company->getSalonCount();
		$field = array('IDPLien', 'IDPTexte', 'PDF', 'Gima', 'Video');
		foreach ($field as $name) {
			${'ServiceImpossible' . $name} = $this->company->getUnavailableData($name);
			${'color_code_' . $name} = $this->getColorCode($name, ${'ServiceImpossible' . $name});
			// Ancienne valeur avant le post
			if (FALSE === isset($_POST[$name])) {
                ${$name.'_Old'} = $this->company->getUnavailableData($name);
			}
		}

        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

        if (BackOffice::isOutSourcer()) {
            $w = $this->company->getCompanyPassword() . PasswordConst::$wOutSourcing;
            $droit = UserTypeEnum::LEGACY_OUTSOURCER;
        } else if(BackOffice::isAdmin() || BackOffice::isCommercial()) {
            $w = $this->company->getCompanyPassword() . PasswordConst::$basew2ai;

            if (BackOffice::isAdmin()) {
                $droit = UserTypeEnum::LEGACY_ON;
            } else {
                $droit = UserTypeEnum::LEGACY_COMMERCIAL;
            }
        } else {
            $w = $this->company->getCompanyPassword();
            $droit = UserTypeEnum::LEGACY_CUSTOMER;
        }
        $boPdfUrl = LibUrl::getBaseUrl('www', Application::getLanguage()) . '/restricted/PDFList.php?s=' . $s . '&w=' . $w . '&droit=' . $droit;

		$html = '
        <div title="'.Translate(2006,Application::getLanguage()).'" style="margin: 16px 0px; border: 1px solid #BDBDBD; width: 100%;">
            <table width="100%">
                <tr>
                    <td colspan="6" style="text-align:left;height:30px;line-height:30px;font-size:10px;">
                        <span style="font-weight:bold;font-size:10px;">'.Translate(2007,Application::getLanguage()).'</span> '.Translate(1320,Application::getLanguage()).'
                    </td>
                </tr>
                <tr>
                    <td style="text-align:right;" class="'.$color_code_IDPLien.'">&nbsp;'.Translate(2008,Application::getLanguage()).'&nbsp;</td>
                    <td>
                        <input type="text" id="dt_idp_lien" size="'.$size.'" name="dt_idp_lien" value="'.$ServiceImpossibleIDPLien.'" ondblclick="this.value=getDayDate();"/>
                        <input type="hidden"  id="dt_idp_lien_old" name="dt_idp_lien_old"  value="'.$ServiceImpossibleIDPLien.'">
                    </td>
                    <td style="text-align:right;" class="'.$color_code_Video.'">&nbsp;' . $textCleaningHelper->ucFirst(Translate(1270,Application::getLanguage())) . '&nbsp;</td>
                    <td>
                        <input type="text" id="dt_video" size="'.$size.'" name="dt_video" value="'.$ServiceImpossibleVideo.'" ondblclick="this.value=getDayDate();"/>
                        <input type="hidden"  id="dt_video_old" name="dt_video_old"  value="'.$ServiceImpossibleVideo.'">
                    </td>
					<td style="text-align:right;">
						<a target="_blank" style="text-decoration:none;" class="'.$color_code_PDF.'" href="'. $boPdfUrl . '">PDF</a><span class="grey">('.$nbPdf.')</span>
					</td>
					<td>
                        <input  type="text" id="dt_pdf" size="'.$size.'" name="dt_pdf" value="'.$ServiceImpossiblePDF.'" ondblclick="this.value=getDayDate();"/>
                        <input type="hidden"  id="dt_pdf_old" name="dt_pdf_old"  value="'.$ServiceImpossiblePDF.'">
					</td>
                </tr>
                <tr>
                    <td style="text-align:right;" class="'.$color_code_IDPTexte.'" >&nbsp;'.Translate(2010,Application::getLanguage()).'&nbsp;</td>
                    <td>
						<input  type="text" id="dt_idp_text" size="'.$size.'" name="dt_idp_text" value="'.$ServiceImpossibleIDPTexte.'" ondblclick="this.value=getDayDate();"/>
						<input type="hidden"  id="dt_idp_text_old" name="dt_idp_text_old"  value="'.$ServiceImpossibleIDPTexte.'">
                    </td>
                    <td style="text-align:right;" class="'.$color_code_Gima.'">&nbsp;'.Translate(2020,Application::getLanguage()).'&nbsp;</td>
                    <td>
						<input  type="text" id="dt_gima" size="'.$size.'" name="dt_gima" value="'.$ServiceImpossibleGima.'" ondblclick="this.value=getDayDate();"/>
						<input type="hidden"  id="dt_gima_old" name="dt_gima_old"  value="'.$ServiceImpossibleGima.'">
                    </td>
					<td></td>
					<td></td>
                </tr>
                <tr>
                    <td style="text-align:right;" colspan="6">
                        	<button class="button" id="serviceImpossibleButton" onclick="saveServiceImpossible();" title="'.Translate(2011,Application::getLanguage()).'">
                            	'.Translate(436,Application::getLanguage()).'
                        	</button>
                    </td>
                </tr>
            </table>
        </div>';

		return $html;

	}

	/**
	 * Refer to issue 1229
	 * @param $name can be 'IDPLien', 'IDPTexte', 'PDF', 'Gima', 'Video'
	 *
	 * Color code for the field of Service Unavailable
	 *
	 * Blue OK  css:blue
	 * Grey NOK+Date<1 year except for Ou Acheter: NOK+ date<1year OR form activated(any of pro or private for AE and NE) css:grey
	 * Red + Bold NOK+(no date or date>1 year) css:bold_red
	 */
	public function getColorCode($name, $date) {
		$ok = $this->company->{'check_unavailable_' . $name}();
		$this->_nbVideo = getNbVideoOfSociete($this->company->items["itCompany"]);
		if($ok)
			return 'blue';
		else{
			// If date is set to 01/01/2020 (exhibitor does not wish to use one of these services) : no label color
			if( $date == '01 / 01 / 2020' ) return 'black';

            if($this->checkDateCustom($date))
                return 'grey';
            else if ($name == 'Video' && ($this->_nbVideo>0)){
                return 'blue';
            }
            else
                return 'bold_red';
		}
	}

	/**
	 * True if less than 1 year
	 * @param $dateFrom
	 * @return unknown_type
	 */
	public function checkDateCustom($dateFrom = null){
		if(empty($dateFrom)) {
			return false;
		}
		$dateFrom = preg_replace('/(\d+) *\/ *(\d+) *\/ *(\d+)/','$3$2$1',$dateFrom);
		return( date('Ymd', strtotime('-1 year')) <= $dateFrom );
	}



}
