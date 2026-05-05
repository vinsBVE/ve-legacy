<?php
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCatalog.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';
require_once Application::getPathBeginning() . "/scripts/Element/ElementUnit/ElementCompany.class.php";
require_once Application::getPathBeginning() . "/scripts/View/ViewOther/ViewVisitorIdentificationForm.class.php";
require_once VE_COMMONS_CONFIG_PATH . "/enums/VisitorTypeEnum.class.php";

/**
 * @created 12-Jan-2009
 */
class ViewRequestForm extends AbstractView {

	private $_sourceId;
	private $_sourceType;
	private $_sourceName;

	protected $_companyId = 0;
	protected $_objCompany;
	protected $_companyName = '';
	protected $_sourceModel;

	private $_typeDem;
	private $_visitorInfo = false;

	private $_lastQuoteText = "";
	protected $_typeIdentification = '';

	//Default text to be displayed in a quote request

	/**
	 * Constructor
	 *
	 * @param int $id societe ID
	 * @param string $lang The preview language
	 * @param enum('Doc','Devis','Ou','Tel')
	 */
	public function __construct($companyId, $typeDem, $sourceId, $sourceType, $sourceName, $typeIdentification) {

		$this->ID = get_class($this);
		$this->_language = Application::getLanguage();

		$this->_companyId = $companyId;
		$this->_objCompany = Application::createObject("ElementCompany", array($this->_companyId, $this->_language));
		$this->_companyName = $this->_objCompany->getCompanyName();

		$this->_sourceId = (int)$sourceId;
		$this->_sourceType = $sourceType;
		$this->_sourceName = $sourceName;

		$this->_typeDem = $typeDem;
		$this->_typeIdentification = $typeIdentification;

		parent::__construct();
	}

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {

		//Obtains last quote made by the visitor
		if($this->_typeDem=="Devis") {
                    $this->_lastQuoteText = '';
                    if(isset($_COOKIE['DernierDevis'])){
                        $this->_lastQuoteText = $_COOKIE['DernierDevis'];
                    }
		}
		//initialize source class
		switch($this->_sourceType) {
			case 'Produit':
				$objProduct = Application::createObject('ElementProduct', array($this->_sourceId, $this->_language));
				$this->_sourceTitle = $objProduct->getKeyword();
				$this->_sourceModel = $objProduct->getModel();
				break;
			case 'PDF':
				$objCatalog = Application::createObject('ElementCatalog', array($this->_sourceId, $this->_language));
				$this->_sourceTitle = $objCatalog->getTitle();
				break;
		}

	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
		$viewVisitorIdentForm = new ViewVisitorIdentificationForm($this->_typeDem, $this->_typeIdentification);

		if($this->_visitorInfo) {

            $viewVisitorIdentForm->setPostedDataToForm($this->_visitorInfo);
		}
		$html = '
		<form action="" method="post" name="formEnvoi" id="formEnvoi">
			<table>
				<tr>
					<td id="VisitorFormArea">
						<div id="popupRequestForm">
							'.$this->displayInfoArea().'
							'.$this->displaySpecificRequestArea().'
						</div>
					</td>
					<td id="IdentificationArea">
						'.$viewVisitorIdentForm->getRenderedContent().'
						<input type="submit" name="submitForm" id="submitForm"  value="'.Translate(174).'" />
                        <img alt="spinner" src="' . LibUrl::getBaseUrlVeNg($this->_language) . '/common/loader/loader-white-bg-very-small.gif" style="display:none; float:right" id="submit-spinner">
					</td>
				</tr>
			</table>
		</form>';
		return $html;
	}
	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID() {
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When it's an ajax call (present), this call don't work because CSS is not processed
	 * If it's work correctly on website, it's because, include of CSS is doing by ViewCompanyRequestButtons.class.php
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewRequestForm.tpl.css');
	}
	/**
	 * Same remark that for include CSS => When this view is using in ajax call, registerScriptFile don't work.
	 */
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/scripts/View/ViewOther/ViewRequestForm.js');
		$this->registerScriptJquery();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.bgiframe.js');

		$this->registerHeadVar("VRF_requestType",$this->_typeDem);
		$this->registerHeadVar("VRF_Translate89",Translate(89,$this->_language));
		$this->registerHeadVar("VRF_Translate90",Translate(90,$this->_language));

		$doRequestLogging = (LibVisiteur::isGoogleAnalyticsVisitor() && ApplicationConst::$doRequestLogs);

		$btnPri = $this->_objCompany->getButtonState($this->_typeDem, VisitorTypeEnum::VISITOR_TYPE_PART);
		$btnPro = $this->_objCompany->getButtonState($this->_typeDem, VisitorTypeEnum::VISITOR_TYPE_PRO);
		$script = '
			$("#alertPrivate").html("'.addslashes(str_replace(array("\n", "\r", "%%Société%%"), array('', '', $this->_companyName), Translate(1686))).'");

			$(".customer_type")
				.click(	function(){
							if($(this).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PART . '" ) {
								changeStateRequestForm('.$btnPri.');
							}
							else {';
		if($btnPro == '0'){
			$script .= '
								changeStateRequestFormPro('.$btnPri.');';
		}
		else{
			$script .= '
								changeStateRequestFormPro('.$btnPro.');';
		}
		$script .= '
							}
						 }
				);
			$(".customer_type[value="+$("input[name=TypeVis]").val()+"]").click();

			$("#formEnvoi").submit(function(e) {
                e.preventDefault();
                $("#submit-spinner").css("display","block");

				if($(this.OriginalTypeVis).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PART . '" && $(this.TypeVis).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PRO . '"){
					if(false === verif_form(this)){
						return false;

 					}
				}

 				if(!ValideForm(this)){
                    return false;
                }
        ';
		if($this->_typeDem != 'Doc'){
			$script .= '
				if(!ValidateRequestArea()) return false;';
		}

		$script .= '
				//target Url
				var url = "/ajax/ajaxRequestButtonClick.xml";
				//params list for the target page
				var params = {
					companyId : "'.$this->_companyId.'",
					sourceId : "'.$this->_sourceId.'",
					sourceType : "'.$this->_sourceType.'",
					sourceName : "'.addslashes($this->_sourceName).'",
					TypeDem : "'.$this->_typeDem.'",
					rand : '.time().'
				};
				$.each($(this).serializeArray(), function(i, field) {
					params[field.name] = field.value;
				});
				if($(this.Societe).attr("disabled") === true && $(this.Activite).attr("disabled") === true){
					params["Societe"] = $(this.Societe).val();
					params["Activite"] = $(this.Activite).val();
				}
				params["submitForm"] = $("#submitForm").val();

				//callback when the Ajax call sends its response
				var callback = function(data){
					if(data){
						try {
							var tagName = $(data).get(0).tagName;
							if(tagName == "HTMLCONTENT") {
								$("#formEnvoi").hide();';

		$script .= '
								$("#dialog").html($(data));

                                var dialogopt = {height:"auto",bgiframe: true,position:"center"};
								$("#dialog").dialog("option",dialogopt);

                                if ( $.browser.msie  && parseInt($.browser.version, 10) === 9){
                                    $(".ui-dialog").css({
                                        \'top\':(($(window).height() - $(".ui-dialog").height()) / 2),
                                        \'left\':(($(window).width() - $(".ui-dialog").width()) / 2)

                                    });
                                }
							}
							if (tagName == "URL") {
								var cleanExp = new RegExp("<url>|<\/url>","g");
								data = data.replace(cleanExp,"");
								window.open(data);
								//$.redirect(data, true);
								if($("#catalog").length!=0 && $("#catalog").attr("tagName")=="OBJECT"){
									$("#catalog").show();
								}';

		$script .= '
								$("#dialog").dialog("close");
							}
						}
						catch(e) {
							window.alert(e.message);
						}
					}
				};';

		$script .= '
				$(this).ajaxer(url, params, callback,false);
			});
		';
		$this->registerEndEval('companyRequestForm.submitForm', $script);

	}


	protected function displayInfoArea() {

		$companyLogoUrl = LibUrl::getUrlCompanyLogo('p', $this->_companyId);
		switch($this->_sourceType) {
			case 'Produit':
				$infoAreaText = Translate(1051);
				$sourcePhotoUrl = LibUrl::getFrontMainProductPictureUrl($this->_sourceId, 'pp', $this->_sourceTitle);
				break;
			case 'PDF':
				$infoAreaText = Translate(1064);
				$sourcePhotoUrl=LibUrl::getUrlCatalogPicture('', $this->_companyId, $this->_sourceId, "", "1");
				break;
			case 'Press':
				$infoAreaText = Translate(1063);
				$sourcePhotoUrl = LibUrl::getUrlPressPicture('pp', $this->_sourceId,  $this->_sourceTitle);
				break;
		}
		$html = '
				<div class="align-center">
				<img src="'.$companyLogoUrl.'" alt="'.$this->_companyName.'" />
				</div>
				<br/>
				<p class="field-text align-center">'.$infoAreaText.'</p>

				<table id="ProductPreview">
				<tr>
					<td>
						<img src="'.$sourcePhotoUrl.'" border="0" alt="" />
					</td>
					<td>
						<div>'.strip_tags($this->_sourceTitle);
		//For ticket 2747
		if($this->_sourceModel){
			$html .= '<br /><span>'.$this->_sourceModel.'</span>';

		}
		$html .= 		'</div>
					</td>
				</tr>
				</table>

				<br/>
				';
		return $html;
	}

	protected function displaySpecificRequestArea() {

        $checkedContact = '';
        if (TRUE === isset($this->_visitorInfo['souhaite_contact']))
        {
            $checkedContact = 'checked';
        }

        $checkedTarif = '';
        if (TRUE === isset($this->_visitorInfo['souhaite_tarif']))
        {
            $checkedTarif = 'checked';
        }

        $checkedSalon = '';
        if (TRUE === isset($this->_visitorInfo['prochain_salon']))
        {
            $checkedSalon = 'checked';
        }

		$html = '
				<div id="RedirectMessageArea"  class="hidden">
					<br/><br/><br/><br/><br/><br/><br/>
					'.Translate(1871)/*You are being redirected to the manufacturer's website*/.'
				</div>';
		if("Doc" == $this->_typeDem) {
			$html .= '
				<div id="SpecificRequestArea">
					<p class="field-text">
						'.Translate(1062)/*Please send me information on this product.*/.'
					</p>
					<br/>
					<table id="CallOnPhone">
					<tr>
						<td>
                            <input name="souhaite_tarif" value="741" type="checkbox" '. $checkedTarif .'/>
                        </td>
						<td><small>'.Translate(741).'</small></td>
					</tr>
					<tr>
						<td><input name="souhaite_contact" value="742" type="checkbox" '. $checkedContact .' /></td>
						<td><small>'.Translate(742).'</small></td>
					</tr>
					</table>
					<p style="text-align: center;"><font color="#808080">'.Translate(710).'</font><br/>
					<textarea style="font-size:13px;width:420px" rows="3" name="remarque" id="remarque_ta"  onKeyDown="limitMessageSizeInDocRemarkTextarea()">' . (isset($this->_visitorInfo['remarque']) ? $this->_visitorInfo['remarque'] : '') . '</textarea><br/><br/>
				</div>
				';
		}
		else if("Devis" == $this->_typeDem) {

            if ("" == $this->_lastQuoteText && TRUE === isset($this->_visitorInfo['DernierDevis'])){
                $this->_lastQuoteText = $this->_visitorInfo['DernierDevis'];
            }
			$html .= '
				<div id="SpecificRequestArea">
					'.( $specificRequest?
					'<table id="specificRequestQuestion">
					<tr>
						<td>'.$specificRequest.'</td>
					</tr>
					</table>' : '').'
					<p class="field-text">
						'.Translate(107)/*Type your quotation request here (please indicate quantity required):*/.'
					</p>
					<textarea rows="10" cols="22" name="DernierDevis" class="field-dernierdevis">'.$this->_lastQuoteText.'</textarea>

					<table id="CallOnPhone">
						<tr>
							<td><input name="souhaite_tarif" value="741" type="checkbox" '. $checkedTarif .'/></td>
							<td><small>'.Translate(741).'</small></td>
						</tr>
						<tr>
							<td><input name="souhaite_contact" value="742" type="checkbox" '. $checkedContact .'/></td>
							<td><small>'.Translate(742).'</small></td>
						</tr>
					</table>
				</div>
				';
		}
		else if("Ou" == $this->_typeDem) {
			$html .= '
				<div id="SpecificRequestArea">
					'.( $specificRequest?
					'<table id="specificRequestQuestion">
					<tr>
						<td>'.$specificRequest.'</td>
					</tr>
					</table>' : '').'
					<p class="field-text">
						'.Translate(1048)/*Please send me a list of local representatives*/.'
					</p>
					<br/>
					<table id="CallOnPhone">
					<tr>
						<td><input name="souhaite_tarif" value="741" type="checkbox" '. $checkedTarif .'/></td>
						<td><small>'.Translate(741).'</small></td>
					</tr>
					<tr>
						<td><input name="prochain_salon"  value="1049" type="checkbox" '. $checkedSalon .'/></td>
						<td><small>'.Translate(1049).'<small></td>
					</tr>
					</table>
				</div>
				';
		}
		else if("Tel" == $this->_typeDem) {
			$html .= '
				<div id="SpecificRequestArea">
					<p class="field-text">
						'.Translate(1208)/*To get more information, please identify yourself.*/.'
					</p>
				</div>
				';
		}
		return $html;
	}

	public function setPostedDataToForm($data) {
		$this->_visitorInfo = $data;
	}

	/**
	 * Define next step to go after submit request form
	 * Note : we assume that visitor identification process return success
	 *
	 * @param string $typeVisitor: visitor type [VisitorTypeEnum::VISITOR_TYPE_PRO , VisitorTypeEnum::VISITOR_TYPE_PART]
	 * @return string
	 */
	protected function _getAppropriateSubmitBehaviour($typeVisitor){
		// Get prefilling ID and button status
		$preFillingID = $this->_objCompany->getPreFillingID($this->_typeDem);
		$clickedButtonStatus = $this->_objCompany->getButtonState($this->_typeDem, $typeVisitor);
		if($typeVisitor == VisitorTypeEnum::VISITOR_TYPE_PRO && $clickedButtonStatus == '0'){
			$clickedButtonStatus = $this->_objCompany->getButtonState($this->_typeDem, VisitorTypeEnum::VISITOR_TYPE_PART);
		}

		if( $clickedButtonStatus == '1' ) {
			if($preFillingID){
				return 'RedirectToExhibitorForm';
			}
			else{
				return 'RedirectToExhibitorWebFromRequest';
			}
		}
		return 'SubmitRequestOK';

	}
}
?>
