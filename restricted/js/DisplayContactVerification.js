function verifyDataFilled(companyID,status){
	var result=true;
	var civility	= document.getElementById("civility_"+companyID).value;
	var firstName 	= document.getElementById("firstName_"+companyID).value;
	var name 		= document.getElementById("name_"+companyID).value;
	
	switch(status){
		case "AVerifier"		:
									result = false;
									break;
		case "ConfirmContact" 	:
									var companyTel 	 = document.getElementById("companyTel_"+companyID).value;
									var companyEmail = document.getElementById("companyEmail_"+companyID).value;
									var position	 = document.getElementById("position_"+companyID).value;
									var phoneNumber  = document.getElementById("personalTel_"+companyID).value;
									var Email 		 = document.getElementById("personalEmail_"+companyID).value;
									if(
											companyTel == document.getElementById("generalTel_"+companyID).value
											&& companyEmail == document.getElementById("generalEmail_"+companyID).value
											&& civility == document.getElementById("personCivility_"+companyID).value
											&& firstName == document.getElementById("personFirstName_"+companyID).value
											&& name == document.getElementById("personName_"+companyID).value
											&& position == document.getElementById("personPosition_"+companyID).value
											&& phoneNumber == document.getElementById("personTel_"+companyID).value
											&& Email == document.getElementById("personEmail_"+companyID).value
											&& document.getElementById("remark_"+companyID).value==''
									){
										result = true;
									}
									else{
										result = false;
									}
									break;
		case "UpdateContact" 	:
									if(firstName != document.getElementById("personFirstName_"+companyID).value || name != document.getElementById("personName_"+companyID).value){
										result = false;
									}
									else{
										var companyTel 	 = document.getElementById("companyTel_"+companyID).value;
										var companyEmail = document.getElementById("companyEmail_"+companyID).value;
										var position	 = document.getElementById("position_"+companyID).value;
										var phoneNumber  = document.getElementById("personalTel_"+companyID).value;
										var Email 		 = document.getElementById("personalEmail_"+companyID).value;
										if(
												companyTel == document.getElementById("generalTel_"+companyID).value
												&& companyEmail == document.getElementById("generalEmail_"+companyID).value
												&& civility == document.getElementById("personCivility_"+companyID).value
												&& firstName == document.getElementById("personFirstName_"+companyID).value
												&& name == document.getElementById("personName_"+companyID).value
												&& position == document.getElementById("personPosition_"+companyID).value
												&& phoneNumber == document.getElementById("personTel_"+companyID).value
												&& Email == document.getElementById("personEmail_"+companyID).value
										){
											result=false;
										}
										else{
											result=true;
										}
									}
									break;
		case "NewContact" 		:
									if(civility != document.getElementById("personCivility_"+companyID).value || firstName != document.getElementById("personFirstName_"+companyID).value || name != document.getElementById("personName_"+companyID).value){
										result = true;
									}
									else{
										result=false;
									}
									break;
		default					:
									result = true;
									break;
	}
	return result;
}
function saveContactDetails(action,companyID,status){
	var the_data = "action=" +action;
	the_data += "&companyID="+companyID;
	the_data += "&status=" + status;
	the_data += "&remark=" + document.getElementById("remark_"+companyID).value;
	the_data += "&dataAnnonceur[TelephoneStandard]=" + escape(document.getElementById("IndicatifTel_"+companyID).value + " " + document.getElementById("companyTel_"+companyID).value);
	the_data += "&dataAnnonceur[EmailGeneral]=" + escape(document.getElementById("companyEmail_"+companyID).value);
	the_data += "&dataAnnonceur[MrMme4]=" + escape(document.getElementById("civility_"+companyID).value);
	the_data += "&dataAnnonceur[Language]=" + escape(document.getElementById("contactLanguage_"+companyID).value);
	the_data += "&dataAnnonceur[Prenom4]=" + escape(document.getElementById("firstName_"+companyID).value);
	the_data += "&dataAnnonceur[Nom4]=" + escape(document.getElementById("name_"+companyID).value);
	the_data += "&dataAnnonceur[Fontion4]=" + escape(document.getElementById("position_"+companyID).value);
	the_data += "&dataAnnonceur[Telephone4]=" + escape(document.getElementById("personalTel_"+companyID).value);
	the_data += "&dataAnnonceur[Email]=" + escape(document.getElementById("personalEmail_"+companyID).value);
	the_data += "&dataAnnonceur[Remark]=" + escape(document.getElementById("remark_"+companyID).value);
	the_data += "&dataAnnonceur[StatuTech]=" + escape(document.getElementById("StatuTech_"+companyID).value);
	the_data += "&dataAnnonceur[AssoTech]=" + escape(document.getElementById("AssoTech_"+companyID).value);
	the_data += "&dataAnnonceur[AssoComFr]=" + escape(document.getElementById("AssoComFr_"+companyID).value);
	
	if(document.getElementById("saveBackUp_"+companyID).value == '1'){
		the_data += "&dataAnnonceur[OldContactDetail]=" + escape(document.getElementById("backUp_"+companyID).innerHTML);
	}
	if(action == "saveLine"){
		the_data += "&dataAnnonceur[StatutsDappel]=" + escape(status);
	}
	else{
		the_data += "&dataAnnonceur[StatutsDappel]=";
		the_data += "&updateTime=1";
	}

	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : the_data,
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
			displayMessagePopUp(status);
		}
	}
	else{
		displayMessagePopUp('SelectLine');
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