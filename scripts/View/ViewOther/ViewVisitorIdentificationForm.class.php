<?php
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCatalog.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';
require_once Application::getPathBeginning() . "/scripts/Element/ElementUnit/ElementCompany.class.php";
require_once Application::getPathBeginning() . "/restricted/lib/LibCountry.class.php";
require_once Application::getPathBeginning() . "/restricted/lib/LibAnnonceurs.class.php";
require_once VE_COMMONS_CONFIG_PATH . "/enums/VisitorTypeEnum.class.php";

/**
 * @created 12-Jan-2009
 */
class ViewVisitorIdentificationForm extends AbstractView {


	private $_visitorObj;
	private $_visitorInfo = null;
	private $_identificationType = false;
	private $_requestTypeFields;
	private $_typeDem;

	protected $formInfo = false;
	protected $_idvReplacement = false;
	protected $_originalTypeVis;

    /**
	 * Définit si on charge la css de cette vue.
	 *
	 * @var boolean
	 */
	private $_loadCss;

    /**
     * Désactivation des champs coordonnées du formulaire
     *
     * @var boolean
     *
     */
    private $_deactivateField;

	/**
	 * Constructor
	 *
	 * @param string  $typeDem            type de la demande: enum('Doc','Devis','Ou','Tel')
	 * @param string  $identificationType type de l'identification souhaitée (ex: "Demande")
	 * @param string  $visitorInfo        definit les infos du visiteur si elles ont été passées par une autre view.
	 * @param boolean $loadCss            Définit si on charge la css de ce formulaire ou pas.
	 */
	public function __construct($typeDem,  $identificationType, $visitorInfo=null, $loadCss = TRUE) {
		$this->ID = get_class($this)."-".$typeDem."-".$identificationType;
		$this->_language = Application::getLanguage();
		$this->_identificationType = $identificationType;
		$this->_typeDem=$typeDem;
		$this->_loadCss = $loadCss;

        //@see ticket #2676
		if( null != $visitorInfo ){
            $this->_visitorInfo = $visitorInfo;
		}
		parent::__construct();
	}

	/*
	 * @param Array("id"=>"monFormulaire", "action"=>"monAction", "class"=>etc.)
	 */
	public function setFormInfo($data){$this->formInfo = $data;}

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		//initialize visitor class
		$this->_visitorObj = Application::getVisitor();
		if($this->_idvReplacement){
			$this->_visitorObj->setIDV($this->_idvReplacement);
		}
		$this->_visitorObj->Identification($this->_identificationType);
		// get visitor info

		if(TRUE === empty($this->_visitorInfo)) {
                    $this->_visitorInfo = $this->_visitorObj->GetVisiteur();
                     if(!isset($this->_visitorInfo['WebSociete'])){
                        $this->_visitorInfo['WebSociete'] = '';
                    }
                    if(!isset($this->_visitorInfo['TypeVis'])){
                        /*
                         * we assume that if there is no 'TypeVis' after retrieving data from database
                         * means there is no record in database for this visitor
                         * because TypeVis will have value (by default it's set as VisitorTypeEnum::VISITOR_TYPE_PRO)
                         */
                        $this->_visitorInfo['TypeVis'] = VisitorTypeEnum::VISITOR_TYPE_PRO;
                    }

                    if(!isset($this->_visitorInfo['OriginalTypeVis'])){
                        $this->_originalTypeVis = $this->_visitorInfo['TypeVis'];
                    }
		} else {
                    if(isset($this->_visitorInfo['OriginalTypeVis'])){
                        $this->_originalTypeVis = $this->_visitorInfo['OriginalTypeVis'];
                    }
		}
		if(is_null(Application::getVisitorType())){
			LibCookies::_SetCookie("TypeVis", $this->_visitorInfo['TypeVis'] ,time()+31536000, "/");
		}

		//si on a pas encore les infos visiteurs, on initialise à vide //set to blank for the not yet identified visitor
		$this->_requestTypeFields = array_keys($this->_visitorObj->getRequiredFieldForIdentification());
		foreach($this->_requestTypeFields as $fld){
                    if(!isset($this->_visitorInfo[$fld])){
                        $this->_visitorInfo[$fld]='';
                    }
		}
		if(!isset($this->_visitorInfo['IDV'])){
                    $this->_visitorInfo['IDV']= "";
		}
	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
		$form = array('start'=>'', 'end'=>'');
		if(is_array($this->formInfo) && count($this->formInfo)){
			$form = array('start'=>'<form ', 'end'=>'</form>');
			foreach($this->formInfo as $k=>$v)	$form['start'].= $k.'='.$v.' ';
			$form['start'].= ' >';
		}
		$html = '
		<div id="popupVisitorIdentificationForm">
			'.$form['start'].'
				<strong class="form-name-label align-center"><span>'.Translate(1421).'</span></strong>
		';
		if( $this->_typeDem == 'tel' ){
			$html .= '
				<div class="popup-desc">'.Translate(956).'</div><br/>
			';
		}

        if(FALSE === isset($_POST['Email'])) {
            $this->_visitorObj->clearFormErrorMessagesMap();
        }

        $html .= '
				'.$this->displayPrivateProRadios().'
				'.$this->displayCompanyDetailsFields().'
				'.$this->displayVisitorDetailsFields().'
			'.$form['end'].'
		</div>';
		return $html;
	}
	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID() {}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
        if (TRUE === $this->_loadCss) {
            parent::includeCSS();
            $this->registerCssFile('/scripts/View/ViewOther/ViewVisitorIdentificationForm.tpl.css');
        }
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/scripts/form.js');
		$this->registerScriptFile('/scripts/View/ViewOther/ViewVisitorIdentificationForm.js');
		$this->registerHeadVar("VRF_requestType",$this->_typeDem);

        $this->registerHeadVar("emptyMessageCompany",str_replace('%%Field%%', Translate(111), Translate(2605,$this->_language)));  //nom soc
        $this->registerHeadVar("emptyMessageWebSite",str_replace('%%Field%%', Translate(291), Translate(2605,$this->_language)));  //company's website
        $this->registerHeadVar("emptyMessageBusinessSector",str_replace('%%Field%%', Translate(119), Translate(2605,$this->_language))); //Activity
        $this->registerHeadVar("emptyMessageNumberOfEmployees",str_replace('%%Field%%', Translate(121), Translate(2605,$this->_language))); //nb salariés
        $this->registerHeadVar("emptyMessageName",str_replace('%%Field%%', Translate(109), Translate(2605,$this->_language)));  //nom
        $this->registerHeadVar("emptyMessageFirstname",str_replace('%%Field%%', Translate(110), Translate(2605,$this->_language)));  //prénom
        $this->registerHeadVar("emptyMessageAdress",str_replace('%%Field%%', Translate(112), Translate(2605,$this->_language)));  //adresse119
        $this->registerHeadVar("emptyMessageZipCode",str_replace('%%Field%%', Translate(114), Translate(2605,$this->_language)));  //zip code
        $this->registerHeadVar("emptyMessageCity",str_replace('%%Field%%', Translate(115), Translate(2605,$this->_language)));  //City
        $this->registerHeadVar("emptyMessageCountry",str_replace('%%Field%%', Translate(6), Translate(2605,$this->_language))); //Country
        $this->registerHeadVar("emptyMessageTelephoneNumber",str_replace('%%Field%%', Translate(116), Translate(2605,$this->_language)));  //telephone number
        $this->registerHeadVar("emptyMessageEmail",str_replace('%%Field%%', Translate(299), Translate(2605,$this->_language)));  //email
        $this->registerHeadVar("emptyMessageFax",str_replace('%%Field%%', Translate(117), Translate(2605,$this->_language)));  //fax

        $this->registerHeadVar("invalidMessageCompany",str_replace('%%Field%%', Translate(111), Translate(2601,$this->_language)));  //nom soc
        $this->registerHeadVar("invalidMessageWebSite",str_replace('%%Field%%', Translate(291), Translate(2601,$this->_language)));  //company's website
        $this->registerHeadVar("invalidMessageBusinessSector",str_replace('%%Field%%', Translate(122), Translate(2601,$this->_language))); //Activity
        $this->registerHeadVar("invalidMessageNumberOfEmployees",str_replace('%%Field%%', Translate(121), Translate(2601,$this->_language))); //nb salariés
        $this->registerHeadVar("invalidMessageName",str_replace('%%Field%%', Translate(109), Translate(2601,$this->_language)));  //nom
        $this->registerHeadVar("invalidMessageFirstname",str_replace('%%Field%%', Translate(110), Translate(2601,$this->_language)));  //prénom
        $this->registerHeadVar("invalidMessageAdress",str_replace('%%Field%%', Translate(112), Translate(2601,$this->_language)));  //adresse
        $this->registerHeadVar("invalidMessageZipCode",str_replace('%%Field%%', Translate(114), Translate(2601,$this->_language)));  //zip code
        $this->registerHeadVar("invalidMessageCity",str_replace('%%Field%%', Translate(115), Translate(2601,$this->_language)));  //City
        $this->registerHeadVar("invalidMessageCountry",str_replace('%%Field%%', Translate(6), Translate(2601,$this->_language))); //Country
        $this->registerHeadVar("invalidMessageTelephoneNumber",str_replace('%%Field%%', Translate(116), Translate(2601,$this->_language)));  //telephone number
        $this->registerHeadVar("invalidMessageEmail",str_replace('%%Field%%', Translate(299), Translate(2601,$this->_language)));  //email
        $this->registerHeadVar("invalidMessageFax",str_replace('%%Field%%', Translate(117), Translate(2601,$this->_language)));  //fax

		$this->registerHeadVar("VRF_RequiredFields", $this->_requestTypeFields);


		$requestTypeFields = $this->_visitorObj->getMandatoryFields();



		if( $this->_identificationType == 'ModifyProfile' && (Application::getSiteId() != 'di' || 'me' != Application::getSiteId())){
			if( in_array('Societe',$requestTypeFields) ){
                            unset($requestTypeFields[array_search('Societe',$requestTypeFields)]);
			}

			if( in_array('WebSociete',$requestTypeFields) ){
                            unset($requestTypeFields[array_search('WebSociete',$requestTypeFields)]);
			}
			if( in_array('Fax',$requestTypeFields) ){
                            unset($requestTypeFields[array_search('Fax',$requestTypeFields)]);
			}
		}

        $script = '
            function ValideForm(form) {
                    var result = verif_form(form);
                    return result;
            }';


		$this->registerEndEval('visitorIdentificationForm.validateForm', $script,'inline');
	}

	protected function displayPrivateProRadios() {
		$visibilityCssClass = '';
		if(Application::getSiteId() == 'di' || 'me' == Application::getSiteId()){
			$visibilityCssClass = 'hidden';
		}
		if((Application::getSiteId() != 'di' && 'me' != Application::getSiteId()) || $this->_identificationType != 'ModifyProfile'){
			$script = '
			$(".customer_type").click(function(){
				if ($(this).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PART . '" ) {
					$("input[name=\'TypeVis\']").val("' . VisitorTypeEnum::VISITOR_TYPE_PART . '");
					$(".NewFreeAdd>button").attr("disabled","disabled");
					$(".typePro").hide();
					$(".typePart").show();
                    $("#VisitorCompanyFormTable").hide();
                    disableForm("VisitorCompanyFormTable");
				}
				else{
                    $("input[name=\'TypeVis\']").val("' . VisitorTypeEnum::VISITOR_TYPE_PRO . '");
					$(".NewFreeAdd>button").removeAttr("disabled");
					$(".typePart").hide();
					$(".typePro").show();
					enableForm("VisitorCompanyFormTable");
				}
			 });
             $( document ).ready(function() {
                valueToCheck = $("#disableForm").val();
                if("disable" === valueToCheck){
                    disableForm("VisitorCompanyFormTable");
                    disableForm("VisitorFormTable");
                }
             });
             ';
			$this->registerEndEval('displayPrivateProRadios.change', $script);
			$script = '
					$("input[name=customer_type][value='.($this->_visitorInfo['TypeVis']).']").click();';
			$this->registerEndEval('visitorTypeInit', $script);
		}
		$html = '';

        if(TRUE === $this->_deactivateField) {
            $labelManager = Application::getLabelManager();
            $lang = Application::getLanguage();
            $connectionRequiredMessage = $labelManager->translate('Fo_VisitorIdentificationForm_ConnectionRequired', $lang, Application::getSiteCommonId());

            $html .= '<input type="hidden" value="disable" id="disableForm" />'
                 .'<div class="connectionRequired" style="color: red;">'.$connectionRequiredMessage.'</div>';
        }
        else{
            $html .= '<input type="hidden" value="enable" id="disableForm"/>';
        }

		// initialise les valeurs des checkbox pro et particulier.
		$partCheckbox = '';
		$proCheckbox = '';

		if (VisitorTypeEnum::VISITOR_TYPE_PART == $this->_visitorInfo['TypeVis']) {
			$partCheckbox = ' checked="checked"';
		} else {
			$proCheckbox = ' checked="checked"';
		}

        // Initialise la protection des champs radio.
        $radioDisable = '';
        if(TRUE === $this->_deactivateField) {
            $radioDisable = "disabled";
        }

		// Cette div a été ajouté pour pouvoir surchargé correctement le style de ce block sur tous les portails,
		// dans le nouveau formulaire d'abo à la newsletter (ticket #8410).
		$html .= '<div id="subscription-visitor-type">';
		if( $this->showCustomerTypeOption() ){
			$html .= '
				<table id="VisitorType" class="'.$visibilityCssClass.'">
				<tr>
					<td class="form-field-name">
						'.Translate(589).'
					</td>
					<td class="form-field-input">
						<label><input name="customer_type" '.$radioDisable.' class="customer_type" id="Part" value="' . VisitorTypeEnum::VISITOR_TYPE_PART . '" type="radio" ' . $partCheckbox . ' /> '.Translate(590).'</label>
						<label><input name="customer_type" '.$radioDisable.' class="customer_type" id="Pro" value="' . VisitorTypeEnum::VISITOR_TYPE_PRO . '" type="radio" ' . $proCheckbox . ' /> '.Translate(591).'</label>
					</td>
				</tr>
				</table>
			';
		}

		$html .= '
			</div>
			<div id="alertPrivate" class="hidden alert-private"></div>
			';

		return $html;
	}

    /**
     * Liste des champs de la société.
     *
     * @param string $requestType
     *
     * @return string Rendu html.
     */
	protected function displayCompanyDetailsFields($requestType = "formType") {

        $companyWebSite = '';
        if (TRUE === isset($this->_visitorInfo['WebSociete'])) {
            // On supprime le http/https du champ "WebSociete".
            $companyWebSite = preg_replace('/^(https?:\/\/)/', '', $this->_visitorInfo['WebSociete']);
        }

		$urlKey = Application::getCurrentUrlTool()->getKey();
		$html = '<table id="VisitorCompanyFormTable">';

		if(Application::getSiteId()!="di" && "me" != Application::getSiteId()) {

			if(((in_array("Societe",$this->_requestTypeFields) and $this->showCustomerTypeOption()) || $this->_identificationType == 'Demande' || $this->_identificationType == 'DemandeLien' || $this->_identificationType == 'GoToWeb')){
				array_push($this->_requestTypeFields, "WebSociete");
				$html .= '
				<tr class="toggleProPart">
					<td class="form-field-name">
						<label for="Societe">'.Translate(111).' *</label>
					</td>
					<td class="form-field-input">
						<input name="Societe" id="Societe" maxlength="32" type="text" class="detail-field" value="'.((isset($this->_visitorInfo['Societe']))?$this->_visitorInfo['Societe']:'').'" />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('companyMessage')){
                                $html .= '<div name="companyMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('companyMessage');
                            } else {
                                $html .= '<div name="companyMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
			}

            if((in_array("WebSociete",$this->_requestTypeFields) && $this->showCustomerTypeOption())){

                $html .= '
                <tr>
                    <td class="form-field-name">
                        <label class="label-space" for="WebSociete">'.Translate(291).' </label>

                    </td>
                    <td class="form-field-input">
                        http://<input name="WebSociete" id="WebSociete" maxlength="255" type="text" class="detail-field" value="' . $companyWebSite . '" />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('websiteMessage')){
                                $html .= '<div name="websiteMessage" for="webSite" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('websiteMessage');
                            } else {
                                $html .= '<div name="websiteMessage" for="webSite" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
            }

			if((in_array("Activite",$this->_requestTypeFields) and $this->showCustomerTypeOption()) || $this->_identificationType == 'Demande' || $this->_identificationType == 'DemandeLien'){
				$html .= '
				<tr class="toggleProPart">
					<td class="form-field-name">
						<label class="label-space" for="fieldActivite">'.Translate(122).'</label>
					</td>
					<td class="form-field-input">
						'.LibAnnonceurs::getHtmlSelectActivite(((isset($this->_visitorInfo['Activite']))?$this->_visitorInfo['Activite']:'')).'
					</td>

				</tr>';
			}

		}
		else{
			if(in_array("Societe",$this->_requestTypeFields)){
				array_push($this->_requestTypeFields, "WebSociete");
				$html .= '
				<tr>
					<td class="form-field-name">
						<label for="Societe">'.Translate(111).' *</label>
					</td>
					<td class="form-field-input">';

                $html .= '<input name="Societe" id="Societe" maxlength="32" type="text" class="detail-field" value="'.htmlentities($this->_visitorInfo['Societe'], ENT_COMPAT, PROJECT_CHARSET).'" />';

                if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('companyMessage')){
                    $html .= '<div name="companyMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('companyMessage');
                } else {
                    $html .= '<div name="companyMessage" class="valid">';
                }

                    $html .= '</div></td>
                </tr>';
			}
			if(TRUE === in_array("WebSociete",$this->_requestTypeFields) || TRUE === in_array("Societe",$this->_requestTypeFields)){
                $html .= '
				<tr>
					<td class="form-field-name">
						<label class="label-space" for="WebSociete"> '.Translate(291).' </label>
					</td>
					<td class="form-field-input">
						http://<input name="WebSociete" id="WebSociete" maxlength="255" type="text" class="detail-field" value="' . $companyWebSite . '" />
                        <div name="websiteMessage" class="valid"></div>
					</td>
				</tr>

                ';
			}
			if(in_array("Activite",$this->_requestTypeFields)){
				$html .= '
				<tr>
					<td class="form-field-name">
						<label for="fieldActivite">'.Translate(122).'</label>
					</td>
					<td class="form-field-input">
						'.LibAnnonceurs::getHtmlSelectActivite($this->_visitorInfo['Activite']).'
					</td>

				</tr>';
			}
			if(in_array("Service",$this->_requestTypeFields)){
				$html .= '
				<tr>
					<td class="form-field-name">
						<label for="fieldService">'.Translate(119).' *</label>
					</td>
					<td class="form-field-input">
						'.LibAnnonceurs::getHtmlSelectService($this->_visitorInfo['Service']);
                           if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('serviceMessage')){
                                $html .= '<div name="serviceMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('serviceMessage');
                            } else {
                                $html .= '<div name="serviceMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
			}

			if(in_array("Effectif",$this->_requestTypeFields)) {
				$html .= '
				<tr>
					<td class="form-field-name">
						<label for="fieldEffectif">'.Translate(121).' *</label>
					</td>
					<td class="form-field-input">
						'.LibAnnonceurs::getHtmlSelectEffectif($this->_visitorInfo['Effectif']);
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('effectifMessage')){
                                $html .= '<div name="effectifMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('effectifMessage');
                            } else {
                                $html .= '<div name="effectifMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
			}
		}
		$html .= '
			</table>';

		return $html;
	}

    /**
     * Liste des champs pour les informations visiteurs.
     *
     * @param string $requestType
     *
     * @return string Rendu html.
     */
	protected function displayVisitorDetailsFields($requestType = "formType") {

		/* register javascript behavior */
		$this->registerScriptFile('/lib/jquery/plugins/jquery.inputImage.js');
		$script = '
			$("#Pays")
				.change(function(){
				    $("#IndicatifTel").val("+"+$("#Pays").find("option:selected").attr("title")+" (0)");
				    $("#zipCodeHidden").val($("#Pays").find("option:selected").attr("class"));
	            })
			.change();
			';

        $this->registerEndEval('displayVisitorDetailsFields', $script);
		/* end register javascript behavior */


		/* generate html */
		$html = '
		<table id="VisitorFormTable">';
		if(in_array("MrMme",$this->_requestTypeFields)){
            $html .= '
			<tr>
				<td class="form-field-name">
				</td>
				<td class="form-field-input">
					<select size="1" name="MrMme" id="MrMme">
						<option ' . (($this->_visitorInfo['MrMme'] == "320" || $this->_visitorInfo['MrMme'] == "1" || !$this->_visitorInfo['MrMme']) ? 'selected="selected"' : '') . ' value="1">' . Translate(320) . '</option>
						<option ' . (($this->_visitorInfo['MrMme'] == "256" || $this->_visitorInfo['MrMme'] == "2") ? 'selected="selected"' : '') . ' value="2">' . Translate(256) . '</option>
					</select>
				</td>
			</tr>';
		}

		if(in_array("Prenom",$this->_requestTypeFields)){
			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="Prenom">'.Translate(110).' *</label>
				</td>
				<td class="form-field-input">
					<input name="Prenom" id="Prenom" maxlength="32" type="text" class="detail-field" value="'.$this->_visitorInfo['Prenom'].'" />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('firstNameMessage')){
                                $html .= '<div name="firstNameMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('firstNameMessage');
                            } else {
                                $html .= '<div name="firstNameMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
		}

        if(in_array("Nom",$this->_requestTypeFields)){
			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="Nom">'.Translate(109).' *</label>
				</td>
				<td class="form-field-input">
					<input name="Nom" id="Nom" maxlength="32" type="text" class="detail-field" value="'.$this->_visitorInfo['Nom'].'" />';

                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('nameMessage')){
                                $html .= '<div name="nameMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('nameMessage');
                            } else {
                                $html .= '<div name="nameMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
		}

		if(in_array("adresse1",$this->_requestTypeFields)){
			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="adresse1">'.Translate(112).' *</label>
				</td>
				<td class="form-field-input">
					<textarea name="adresse1" id="adresse1" class="detail-field" cols="26" rows="2">'.$this->_visitorInfo['adresse1'].(isset($this->_visitorInfo['adresse2']) ? "\n".$this->_visitorInfo['adresse2'] : '').(isset($this->_visitorInfo['adresse3']) ? "\n".$this->_visitorInfo['adresse3'] : '').'</textarea>';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('adresse1Message')){
                                $html .= '<div name="adresse1Message" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('adresse1Message');
                            } else {
                                $html .= '<div name="adresse1Message" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
		}

		if(in_array("CP",$this->_requestTypeFields) && in_array("Ville",$this->_requestTypeFields)){
			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="CP">'.Translate(114).'</label>/<label for="Ville">'.Translate(115).' *</label>
				</td>
				<td class="form-field-input">
					<input name="CP" id="CP" maxlength="32" type="text" value="'.$this->_visitorInfo['CP'].'" />
                    <input name="Ville" id="Ville" maxlength="48" type="text" value="'.$this->_visitorInfo['Ville'].'" />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('zipCodeMessage')){
                                $html .= '<div name="CPMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('zipCodeMessage') . '</div>';
                            } else {
                                $html .= '<div name="CPMessage" class="valid"></div>';
                            }

                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('cityMessage')){
                                $html .= '<div name="cityMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('cityMessage') . '</div>';
                            } else {
                                $html .= '<div name="cityMessage" class="valid"></div>';
                            }

                    $html .= '</td>
			</tr>';
		}

		if(in_array("Pays",$this->_requestTypeFields)){
            if(isset($this->_visitorInfo['Pays']) && is_numeric($this->_visitorInfo['Pays']) &&
                $this->_visitorInfo['Pays'] != '' && $this->_visitorInfo['Pays'] != '8318')
			{
				$countryId = (int)$this->_visitorInfo['Pays'];
			}
			else{
				$countryId = Application::getVisitor()->getCountryId();
			}
			$html .= '
			<tr>
				<td class="form-field-name">
					 <label for="Pays">'.Translate(6).' *</label>
				</td>
				<td class="form-field-input">
					'.LibCountry::getHtmlSelectCountry(array('name'=>'Pays', 'id'=>'Pays'), $countryId != '8318' ? $countryId : '', true, false, 0, true, false, ' --- ');
                             if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('countryMessage')){
                                $html .= '<div name="countryMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('countryMessage');
                            } else {
                                $html .= '<div name="countryMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
		}

		if(in_array("Telephone",$this->_requestTypeFields)){
			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="Telephone">'.Translate(116).' *</label>
				</td>
				<td class="form-field-input">
					<input name="IndicatifTel" id="IndicatifTel" readonly="readonly" maxlength="20" type="text" value=""  />
                    <input name="Telephone" id="Telephone" maxlength="48" type="text" value="'.$this->_visitorInfo['Telephone'].'" />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('phoneMessage')){
                                $html .= '<div name="phoneMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('phoneMessage');
                            } else {
                                $html .= '<div name="phoneMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';
		}

		if(in_array("Email",$this->_requestTypeFields)){
                        if (false == empty($this->_visitorInfo['Email'])) {
                            $readonly = 'readonly="readonly"';
                        } else {
                             $readonly = '';
                        }

			$html .= '
			<tr>
				<td class="form-field-name">
					<label for="Email">'.Translate(299).' *</label>
				</td>
				<td class="form-field-input">
					<input name="Email" id="Email" maxlength="100" type="text" class="detail-field" value="'.$this->_visitorInfo['Email'].'" '. $readonly .' />';
                            if (NULL !== $this->_visitorObj->getFormErrorMessagesMap()->get('emailMessage')){
                                $html .= '<div name="emailMessage" class="error">' . $this->_visitorObj->getFormErrorMessagesMap()->get('emailMessage');
                            } else {
                                $html .= '<div name="emailMessage" class="valid">';
                            }

                    $html .= '</div></td>
                </tr>';

            $html .= '
			<tr>
				<td colspan="2" align="center">
                   <div class="requiered-fields">'.translate(68) .' * )</div>
				</td>
			</tr>';
		}
		$htmlSubmit = '';
		if(is_array($this->formInfo) && count($this->formInfo)) $htmlSubmit = '<input type="submit" name="submitForm" id="submitForm" value="'.Translate(174).'" />';
		$html .= '
                </table>
                <input name="zipCodeHidden" id="zipCodeHidden" type="hidden" value="" />
                <input type="hidden" name="IDV" id="IdvInput" value="'.$this->_visitorInfo['IDV'].'" />
                <input type="hidden" name="TypeVis" value="'.(isset($this->_visitorInfo['TypeVis']) ? $this->_visitorInfo['TypeVis'] : '').'" />
                <input type="hidden" name="OriginalTypeVis" id="OriginalTypeVis" value="'.$this->_originalTypeVis.'" />
                '.$htmlSubmit.'';
		/* end generate html */
        return $html;
	}


	public function setPostedDataToForm($datas) {

        // Doit on désactiver les champs coordonnées du formulaire d'inscription
        $this->_deactivateField = FALSE;
        if(TRUE === isset($datas['updateCase']) ){
            if(NULL !== $datas['updateCase']) {
                $this->_deactivateField = TRUE;
            }
            else{
                $this->_deactivateField = FALSE;
            }
            // on suprime ensuite ce champ dans datas puisque nous n'en avons plus besoin
            unset($datas['updateCase']);
        }

        foreach ($datas as $key => $data){
            $data = str_replace("\"", "'", $data);
            $this->_visitorInfo[$key] = $data;
        }
	}

	function showCustomerTypeOption() {
		$urlKey = Application::getCurrentUrlTool()->getKey();
		if( $this->_identificationType != 'ModifyProfile' && $this->_identificationType != 'GoToWeb' ) {
			return true;
		}
		return false;
	}

	public function setIdvReplacement($idv){
		$this->_idvReplacement = $idv;
	}

}
?>
