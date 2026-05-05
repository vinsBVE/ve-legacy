/**
 * filter result based on language
 * @param selectedLanguage string language of result to be selected
 */
function filterDataByLanguage(selectedLanguage){
	document.getElementById("language").value = selectedLanguage;
	document.WorkshopLanguage.submit();
}

function unlockAllLines(url){
	data = "action=unlockAllLines";
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(request){
			document.location.href=url;
		}
	});
}


/**
 * manages checking and updating line "LockStatus" (if line is unlocked)
 * give alert if line selected is under processed by another person (locked)
 * @param element checkbox "Selection"
 * @param companyID string ID of annoncer (company)
 */
function processLine(element,companyID,userid){
	if(element.checked){
		var rpt = Math.floor(Math.random()*11);
		var data = "action=checkStatus&companyID="+companyID+"&rpt="+rpt;
		
		$.ajax({
			type : "POST",
			url : "/restricted/outsourceursRecupContact.ajax.php",
			data : data,
			complete : function(request){
				if(request.getResponseHeader("Locked")){
					displayMessagePopUp("AlreadySelectLine");
					element.checked = false;
					element.disabled = true;
					try{
						document.getElementById("tr_"+companyID).disabled = true;
					}
					catch(e){
						
					}
				}
				else{
					document.getElementById("IndicatifTel_"+companyID).disabled = false;
					document.getElementById("companyTel_"+companyID).disabled = false;
					document.getElementById("companyEmail_"+companyID).disabled = false;
					document.getElementById("civility_"+companyID).disabled = false;
					document.getElementById("contactLanguage_"+companyID).disabled = false;
					document.getElementById("firstName_"+companyID).disabled = false;
					document.getElementById("name_"+companyID).disabled = false;
					document.getElementById("position_"+companyID).disabled = false;
					document.getElementById("personalTel_"+companyID).disabled = false;
					document.getElementById("personalEmail_"+companyID).disabled = false;
					document.getElementById("status_"+companyID).disabled = false;
					document.getElementById("remark_"+companyID).disabled = false;
					document.getElementById("remark_"+companyID).style.backgroundColor = "#FFFFFF";
					try{
						document.getElementById("Annuler_"+companyID).disabled = false;
						document.getElementById("Valider_"+companyID).disabled = false;
					}
					catch(e){
						
					}
					try{
						document.getElementById("Enregistrer_"+companyID).disabled = false;
					}
					catch(e){
						
					}
					element.checked = true;
				}
			}
		});
	}
	else{
		document.getElementById("IndicatifTel_"+companyID).disabled = true;
		document.getElementById("companyTel_"+companyID).disabled = true;
		document.getElementById("companyEmail_"+companyID).disabled = true;
		document.getElementById("civility_"+companyID).disabled = true;
		document.getElementById("contactLanguage_"+companyID).disabled = true;
		document.getElementById("firstName_"+companyID).disabled = true;
		document.getElementById("name_"+companyID).disabled = true;
		document.getElementById("position_"+companyID).disabled = true;
		document.getElementById("personalTel_"+companyID).disabled = true;
		document.getElementById("personalEmail_"+companyID).disabled = true;
		document.getElementById("status_"+companyID).disabled = true;
		document.getElementById("remark_"+companyID).disabled = true;
		document.getElementById("remark_"+companyID).style.backgroundColor = "#EEEEEE";
		try{
			document.getElementById("Annuler_"+companyID).disabled = true;
			document.getElementById("Valider_"+companyID).disabled = true;
		}
		catch(e){
			
		}
		try{
			document.getElementById("Enregistrer_"+companyID).disabled = true;
		}
		catch(e){
			
		}
		element.checked = false;
		updateLockStatus(companyID,'0');
	}
}
/**
 * update LockStatus for each line
 * @param companyID string ID of annoncer (company)
 * @param lockStatus status of line
 */
function updateLockStatus(companyID,lockStatus){
	var rpt = Math.floor(Math.random()*11);
	var data = "action=updateStatus&companyID="+companyID+"&lockStatus="+lockStatus+"&rpt="+rpt;
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(request){
		}
	});
}

/**
 * change background color when element is focused
 * @param elementID input element
 */
function getFocus(elementID){
	elementID.style.backgroundColor = "#FFFFFF";
}

/**
 * change background color when element lose its focus
 * @param elementID input element
 */
function loseFocus(elementID){
	elementID.style.backgroundColor = "#EEEEEE";
}

/**
 * change civility options based on language
 * @param language string selected language of contact
 * @param companyID string ID of announcer (company)
 */
function changeCivility(language,companyID){
	var data = "action=changeCivility&language="+language;
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText.length > 0){
				document.getElementById("div_civility_"+companyID).innerHTML = "<select id=\"civility_"+companyID+"\">"+request.responseText+"</select>";
			}
		}
	});
}

/**
 * changes div to be editable
 * @param elementID id of div to be edited
 * @param companyID string ID of annoncer (company)
 */
function editRemark(elementID,companyID){
	elementID.style.backgroundColor = "#FFFFFF";
	document.getElementById("remark_"+companyID).contentEditable = "true";
	document.getElementById("remark_"+companyID).focus();
}

/**
 * changes div to be non-editable when it lose its focus
 * @param elementID id of div to be edited
 * @param companyID string ID of annoncer (company)
 */
function displayRemark(elementID,companyID){
	elementID.style.backgroundColor = "#EEEEEE";
	document.getElementById("remark_"+companyID).blur();
	elementID.blur();
}

/**
 * limit inputted text into div
 * @param limitedField editable div for remark
 * @param companyID string ID of annoncer (company)
 */
function limitText(limitedField,companyID){
	var totalCharactersLeft = 500 - (document.getElementById("backUp_"+companyID).innerHTML.length);
	if( limitedField.innerHTML.length > totalCharactersLeft ){
		limitedField.innerHTML = limitedField.innerHTML.substring(0, totalCharactersLeft);
	}
}
/**
 * unlock line so it can be selected
 * @param companyID string ID of annoncer (company)
 */
function unlockLine(companyID){
	var data = "action=unlock&companyID="+companyID;
	$.ajax({
		type : "POST",
		url : "/restricted/outsourceursRecupContact.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText == '1'){
				var count = 0;
				var table = document.getElementById("lockedLineList");
				for(var i=1;i<table.rows.length;i++){
					if(table.rows[i].style.display != "none"){
						count++;
					}
				}
				if(count == 1){
					document.getElementById("lockedList").style.display = "none";
				}
				else{
					document.getElementById("lock_"+companyID).style.display = "none";
				}
			}
		}
	});
}
function getLockedLineList(interfaceName,language){
	var data = "language="+language+"&interfaceName="+interfaceName;
	$.ajax({
		type : "POST",
		url : "/restricted/OutsourcersContact.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText){
				document.getElementById("lockedList").innerHTML = request.responseText;
			}
		}
	});
}
function displayMessagePopUp(status){
	switch(status){
		case "Atraiter"		:
			$('#KoATraiterDialog').dialog('open');
		break;
		case "Rappel"		:
			$('#OkQualifDialog').dialog('open');
			break;
		case "OkQualif"		:
			$('#OkQualifDialog').dialog('open');
			break;
		case "QualifDept"	:
			$('#QualifDeptDialog').dialog('open');
			break;
		case "IncompleteData"	:
			$("#KoIncompleteDataDialog").dialog('open');
			break;
		case "SelectLine"	:
			$("#KoSelectLineDialog").dialog('open');
			break;
		case "AlreadySelectLine"	:
			$("#KoAlreadySelectLineDialog").dialog('open');
			break;
		case "ConfirmContact"	:
			$('#ConfirmContactDialog').dialog('open');
			break;
		case "UpdateContact"	:	
			$('#UpdateContactDialog').dialog('open');
			break;
		case "NewContact"		:
			$('#NewContactDialog').dialog('open');
			break;
		case "AVerifier"		:
			$('#BadStatusDialog').dialog('open');
			break;
		default				:
			break;
	}
}
function changefocus(){
	document.getElementById("mobileHeader").focus();
}
function tickAll(){
	$('.checkQualif').each(function(index) {
	    if( ($(this).attr('checked') == false) && (!$(this).attr('disabled')) ){
	    	$(this).attr('checked', true);
	    	$(this).trigger('change');
	    }
	});
}
function untickAll(){
	$('.checkQualif').each(function(index) {
	    if( ($(this).attr('checked') == true) ){
	    	$(this).attr('checked', false);
	    	$(this).trigger('change');
	    }
	});
}
function validAllLine(){
	$('.validQualif').each(function(index) {
		if( !$(this).attr('disabled') ){
	    	$(this).click();
		}
	});
}
function cancelAllLine(){
	$('.annulQualif').each(function(index) {
		if( !$(this).attr('disabled') ){
	    	$(this).click();
		}
	});
}
