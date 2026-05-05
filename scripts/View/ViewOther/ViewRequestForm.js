function changeStateRequestForm(state){
	if(state==0) {
		disableForm("SpecificRequestArea");
		$("#SpecificRequestArea").show();
		$("#RedirectMessageArea").hide();
		$("#VisitorCompanyFormTable").hide();
		showRedAlertMessage(1);
		disableForm("VisitorFormTable");
		$("#submitForm").attr("disabled", "disabled");
	}
	else if(state==1) {
		disableForm("SpecificRequestArea");
		$("#SpecificRequestArea").hide();
		$("#RedirectMessageArea").show();
		$("#VisitorCompanyFormTable").hide();
		showRedAlertMessage(0);
		enableForm("VisitorFormTable");
		$("#submitForm").removeAttr("disabled");
	}
	else if(state==2) {
		enableForm("SpecificRequestArea");
		$("#SpecificRequestArea").show();
		$("#RedirectMessageArea").hide();
		$("#VisitorCompanyFormTable").hide();
		showRedAlertMessage(0);
		enableForm("VisitorFormTable");
		$("#submitForm").removeAttr("disabled");
	}
}
function changeStateRequestFormPro(state){
	if(state==0) {
		disableForm("SpecificRequestArea");
		$("#SpecificRequestArea").hide();
		$("#RedirectMessageArea").show();
		$("#VisitorCompanyFormTable").show();
		showRedAlertMessage(0);
		enableForm("VisitorFormTable");
		$("#submitForm").removeAttr("disabled");
	}
	else if(state==1) {
		disableForm("SpecificRequestArea");
		$("#SpecificRequestArea").hide();
		$("#RedirectMessageArea").show();
		$("#VisitorCompanyFormTable").show();
		showRedAlertMessage(0);
		enableForm("VisitorFormTable");
		$("#submitForm").removeAttr("disabled");
	}
	else if(state==2) {
		enableForm("SpecificRequestArea");
		$("#SpecificRequestArea").show();
		$("#RedirectMessageArea").hide();
		$("#VisitorCompanyFormTable").show();
		showRedAlertMessage(0);
		enableForm("VisitorFormTable");
		$("#submitForm").removeAttr("disabled");
	}
}
/**
 * Verify if text has been entered into the textarea where quote or request can be written 
 * @return true if info exists or textarea cannot be modified, false otherwise
 */
function ValidateRequestArea() {
	if($("#SpecificRequestArea").is(":hidden")) {
		return true;
	}
	if(VRF_requestType=="Devis" && jQuery.trim(document.formEnvoi.DernierDevis.value) == "") {
		alert(VRF_Translate89);
		document.formEnvoi.DernierDevis.focus();
		return false;
	}
	if(VRF_requestType=="Doc" && jQuery.trim(document.formEnvoi.remarque.value) == "") {
		alert(VRF_Translate90);
		document.formEnvoi.remarque.focus();
		return false;
	}
	return true;
}

function limitMessageSizeInDocRemarkTextarea() {
	field = document.getElementById('remarque_ta');
	if (field.value.length > 255){
		field.value = field.value.substring(0, 255);
	}
}

$(document).ready( function(){
	dialogCloseCallback = 1;
	$("#dialog").bind("dialogclose", function(){
		if(dialogCloseCallback == 1 && typeof(logRequestParams) != "undefined"){
			var d = new Date();
			var params = {
				source			: logRequestParams['source'],
				requestType 	: logRequestParams['requestType'],
				action 			: "CancelRequestForm",
				connectionKey 	: logRequestParams['connectionKey'],
				typeVis			: logRequestParams['typeVis'],
				rand			: d.getTime()
			}
			$(this).ajaxer("/ajax/ajaxLogRequest.xml", params, false, false);
		}
	});
});