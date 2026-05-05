<?php
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/scripts/View/ViewOther/ViewVisitorIdentificationForm.class.php';
require_once VE_COMMONS_CONFIG_PATH . "/enums/VisitorTypeEnum.class.php";

class ViewClickThroughForm extends AbstractView {
	private $_sourceId;
	private $_sourceType;
	private $_companyName;
	private $_visitorInfo = false;
	protected $_companyId = 0;

    public function __construct($companyId, $sourceId, $sourceType, $companyName) {
		$this->_companyId = $companyId;
    	$this->_sourceId = $sourceId;
		$this->_sourceType = $sourceType;
		$this->_companyName = $companyName;
    }
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {

	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
		$viewVisitorIdentForm = new ViewVisitorIdentificationForm("",'GoToWeb');
		if($this->_visitorInfo){
			$viewVisitorIdentForm->setPostedDataToForm($this->_visitorInfo);
		}
		$lang = Application::getLanguage();
		if($this->_sourceType == 'ADS'){
			$companyLogo = LibUrl::getUrlVisitorLogo('pp', $this->_companyId, $this->_companyName);
		}
		else{
			$companyLogo = LibUrl::getUrlCompanyLogo('p', $this->_companyId);
		}

		$html = '
		<form action="" method="post" name="formEnvoi" id="formEnvoi">
			<table style="width:450px;">
				<tr>
					<td id="clickThroughFormCompanyLogo">
						<img src="'.$companyLogo.'" alt="'.$this->_companyName.' logo" />
					</td>
				</tr>
				<tr>
					<td id="clickThroughFormMessages">
						<p>'.str_replace("%%nom_societ%%",$this->_companyName,Translate(1523,$lang)).'</p>
		    			<p>'.Translate(1842,$lang).'</p>
		    		</td>
				</tr>
				<tr>
					<td id="IdentificationArea">
						'.$viewVisitorIdentForm->getRenderedContent().'
						<input type="submit" name="submitForm" id="submitForm" value="'.Translate(175,$lang).'" />
					</td>
				</tr>
			</table>
		</form>';
		return $html;
	}
	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/scripts/View/ViewOther/ViewClickThroughForm.js');
		$script = '
			$(".customer_type")
				.click(	function(){
					if($(this).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PART . '" ) {
						changeStateClickThroughForm();
					}
					else {
						changeStateClickThroughFormPro();
					}
			});
			$(".customer_type[value="+$("input[name=TypeVis]").val()+"]").click();
			$("#formEnvoi").submit(function(e) {
				e.preventDefault();

				if($(this.OriginalTypeVis).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PART . '" && $(this.TypeVis).val() == "' . VisitorTypeEnum::VISITOR_TYPE_PRO . '"){
					if(false === verif_form(this)){
						return false;
                    }
				}

 				if(!ValideForm(this)) {
                    return false;
                }
         ';

		$script .= '

				obj = $(this).context;
				$.each($(this).serializeArray(), function(i, field) {
					clickThroughAjaxerLinkParams[field.name] = field.value;
				});
				clickThroughAjaxerLinkParams["submitForm"] = $("#submitForm").val();

				$("#clickThroughDialog").html(\'<div style="margin:0 auto;text-align:center;width:300px;height:200px;"><img src="/lib/jquery/plugins/facebox/loading.gif" style="margin-top:60px;" /></div>\');
				$("#clickThroughDialog").dialog("option",{width: 360, position: "center"});
			});
			function changeStateClickThroughForm(){
				$("#VisitorCompanyFormTable").hide();
			}
			function changeStateClickThroughFormPro(){
				$("#VisitorCompanyFormTable").show();
			}
		';
		$this->registerEndEval('companyRequestForm.submitForm', $script);
	}

	public function setPostedDataToForm($data) {
		$this->_visitorInfo = $data;
	}

}
?>
