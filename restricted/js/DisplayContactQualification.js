function verifyDataFilled(companyID,status){
	var civility	= document.getElementById("civility_"+companyID).value;
	var name 		= document.getElementById("name_"+companyID).value;
	var position	= document.getElementById("position_"+companyID).value;
	var phoneNumber = document.getElementById("personalTel_"+companyID).value;
	var Email 		= document.getElementById("personalEmail_"+companyID).value;
	var result 		= false;
	switch(status){
		case "OkQualif" 	:
								if(civility != '' && name != '' && phoneNumber != '' && Email != ''){	
									result = true;
								}
								break;
		case "QualifDept" 	:
								if(name != '' && position != '' && phoneNumber != '' && Email != ''){
									result = true;
								}
								break;
		case "Rappel"		:
								result = true;
								break;
		case "EchecQualif"	:
								result = true;
								break;
								
		default				:
								break;
	}
	return result;
}
function saveContactDetails(action,companyID,status){
	var data = "action=" +action;
	data += "&companyID="+companyID;
	data += "&status=" + status;
	data += "&remark=" + document.getElementById("remark_"+companyID).innerHTML;
	data += "&dataAnnonceur[TelephoneStandard]=" + escape(document.getElementById("IndicatifTel_"+companyID).value + " " + document.getElementById("companyTel_"+companyID).value);
	data += "&dataAnnonceur[EmailGeneral]=" + escape(document.getElementById("companyEmail_"+companyID).value);
	data += "&dataAnnonceur[MrMme4]=" + escape(document.getElementById("civility_"+companyID).value);
	data += "&dataAnnonceur[Language]=" + escape(document.getElementById("contactLanguage_"+companyID).value);
	data += "&dataAnnonceur[Prenom4]=" + escape(document.getElementById("firstName_"+companyID).value);
	data += "&dataAnnonceur[Nom4]=" + escape(document.getElementById("name_"+companyID).value);
	data += "&dataAnnonceur[Fontion4]=" + escape(document.getElementById("position_"+companyID).value);
	data += "&dataAnnonceur[Telephone4]=" + escape(document.getElementById("personalTel_"+companyID).value);
	data += "&dataAnnonceur[Email]=" + escape(document.getElementById("personalEmail_"+companyID).value);
	data += "&dataAnnonceur[Remark]=" + escape(document.getElementById("remark_"+companyID).innerHTML);
	data += "&dataAnnonceur[AssoTech]=" + escape(document.getElementById("AssoTech_"+companyID).value);
	data += "&dataAnnonceur[AssoComFr]=" + escape(document.getElementById("AssoComFr_"+companyID).value);
	data += '&dataAnnonceur[StatuTech]='+escape(document.getElementById('StatuTech_'+companyID).value);
		
	if(document.getElementById("saveBackUp_"+companyID).value == '1'){
		data += "&dataAnnonceur[OldContactDetail]=" + escape(document.getElementById("backUp_"+companyID).innerHTML);
	}
	
	if(action == "saveLine"){
		data += "&dataAnnonceur[StatutsDappel]=" + escape(status);
	}
	else{
		data += "&dataAnnonceur[StatutsDappel]=";
		data += "&updateTime=1";
	}
	
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(result){
			updateLockStatus(companyID,'0');
			document.getElementById("tr_"+companyID).style.display = "none";
		}
	});
}
function saveRecupContactLine(companyID){
	if(document.getElementById("selectLine_"+companyID).checked){
		var status = document.getElementById("status_"+companyID).value;
		if( verifyDataFilled(companyID,status) ){
			saveContactDetails("saveLine",companyID,status);
		}
		else{
			displayMessagePopUp(status);
		}
	}
	else{
		displayMessagePopUp('SelectLine');
	}
}
function validateRecupContactLine(companyID){
	if(document.getElementById("selectLine_"+companyID).checked){
		var status = document.getElementById("status_"+companyID).value;
		if( verifyDataFilled(companyID,status) ){
			saveContactDetails("saveLine",companyID,status);
		}
		else{
			if(status != "EchecQualif"){
				displayMessagePopUp(status);
			}
		}
	}
	else{
		displayMessagePopUp("SelectLine");
	}
}
function cancelUpdatedInformation(companyID){
	var data = "action=cancel&companyID="+companyID;
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(request){
			if(request.getResponseHeader("restoreOK")){
				document.getElementById("tr_"+companyID).style.display = "none";
			}
			else{
				displayMessagePopUp("RestoreError");
			}
		}
	});
}