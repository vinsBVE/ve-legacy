tabLanguages = new Array("En","Fr","It","De","Es");
fields = new Array("birthday","email","profil","temps","begin","end","motive","password","company","activation");

/**
 * Remove any additional character typed by user.
 * Purpose : date should be changeable only by using calendar.
 * @param elementID string ID of input (for date)
 * @param event
 */
function resetDate(elementID,event){
	var code;
	if (event.keyCode){
		code = event.keyCode;
	}
	else if (event.which){
		code = event.which;
	}
	var character = String.fromCharCode(code);
	document.getElementById(elementID).value = document.getElementById(elementID).value.replace(character,"");
	document.getElementById(elementID).value = document.getElementById(elementID).value.replace(character.toLowerCase(),"");
}

/**
 * Reset production statistic according to date interval and related outsourcer
 */
function resetStatistic(){
	var data = "action=reset";
	data += "&startDate=" + document.getElementById("start").value;
	data += "&endDate=" + document.getElementById("finish").value;
	data += "&outsourcer=" + document.getElementById("operator").value;
	$.ajax({
		type : "GET",
		url : "/restricted/OutsourcerStatistic.ajax.php",
		data : data,
		complete : function(request){
			if(request.responseText){
				var table = document.getElementById("StatProduction");
				var cells = table.rows[2].cells;
				var statisticResult = request.responseText.split(",");
				for(var i=0;i<cells.length;i++){
					cells[i].innerHTML = statisticResult[i];
				}
			}
		}
	});
}

function displayOnly(elementID){
	document.getElementById(elementID).blur();
}

function editContent(elementID){
	if(document.getElementById(elementID).style.backgroundColor != "#FFFFFF"){
		document.getElementById(elementID).style.backgroundColor = "#FFFFFF";
	}
	document.getElementById(elementID).style.border = "1px solid #A9A9A9";
}

function displayContent(elementID){
	var table = document.getElementById("operatorHistory");
	var index = parseInt( elementID.substring(elementID.indexOf("_")+1) ) + 2;
	document.getElementById(elementID).style.backgroundColor = table.rows[index].style.backgroundColor;
	document.getElementById(elementID).style.border = "none";
}

function editSelect(elementID){
	document.getElementById(elementID).className = "";
}

function displaySelect(elementID){
	document.getElementById(elementID).className = "saved";
}

/**
 * Purpose : by default checkbox is checked. It will be unchecked only when column "Date fin" is filled.
 * 			 Otherwise, it will be remained still.
 * @param elementID string ID of checkbox
 */
function prohibitCheckboxChanged(elementID){
	if( document.getElementById(elementID).checked == true){
		document.getElementById(elementID).checked = false;
	}
	else{
		document.getElementById(elementID).checked = true;
	}
}

/**
 * Uncheck "Activation checkbox" when column "Date fin" is filled.
 * @param elementID string ID of input element (esp. for date)
 */
function uncheckActiveStatus(elementID){
	if(elementID.match("end")){
		if(document.getElementById(elementID).value.length > 0){
			var elementActivationID = "activation_" + elementID.substring(elementID.indexOf("_")+1);
			document.getElementById(elementActivationID).checked = false;
		}
	}
}

/**
 * Any changes for this particular element is not allowed.
 * Used by mandatory columns such as 'Prénom', 'Nom', 'Mot de passe'
 * @param elementID string ID of Element
 */
function prohibitDataChanged(elementID){
	var stringToBeReplaced = elementID.substring(0,elementID.indexOf("_"));
	var backupID = elementID.replace(stringToBeReplaced,stringToBeReplaced + "Backup");
	if(document.getElementById(elementID).value != document.getElementById(backupID).value){
		document.getElementById(elementID).value = document.getElementById(backupID).value;
	}
}

/**
 * Create a new line in table "Historique Opéreateurs"
 */
function createNewOperator(){
	var table = document.getElementById("operatorHistory");
	var lastRow = table.rows.length;
	var iteration = lastRow - 2;
	var row = table.insertRow(lastRow);
	row.className = "content";
	row.id = "row_"+iteration;

	//create column "Prénom"
	var cellFirstName = row.insertCell(0);
	var ElementFirstName = document.createElement("input");
	ElementFirstName.type = "text";
	ElementFirstName.id = "firstName_" + iteration;
	ElementFirstName.className = "nameDetail";
	ElementFirstName.value = "";
	ElementFirstName.onblur = function(){
		return displayContent(this.id);
	};
	ElementFirstName.onfocus = function(){
		return editContent(this.id);
	};
	cellFirstName.appendChild(ElementFirstName);

	//create column "Nom"
	var cellName = row.insertCell(1);
	var ElementName = document.createElement("input");
	ElementName.type = "text";
	ElementName.id = "name_" + iteration;
	ElementName.className = "nameDetail";
	ElementName.value = "";
	ElementName.onblur = function(){
		return displayContent(this.id);
	};
	ElementName.onfocus = function(){
		return editContent(this.id);
	};
	cellName.appendChild(ElementName);

	//create column "Né(e)le"
	var cellBirthday = row.insertCell(2);
	var ElementBirthday = document.createElement("input");
	ElementBirthday.type = "text";
	ElementBirthday.id = "birthday_" + iteration;
	ElementBirthday.className = "date";
	ElementBirthday.onkeydown = "resetDate(this.id)";
	ElementBirthday.onblur = function(){
		return displayContent(this.id);
	};
	ElementBirthday.onfocus = function(){
		return [editContent(this.id),showCalendar(this.id, '%d-%m-%Y')];
	};
	cellBirthday.appendChild(ElementBirthday);
	var birthdayBackup = document.createElement("input");
	birthdayBackup.type = "hidden";
	birthdayBackup.id = "birthdayBackup_" + iteration;
	cellBirthday.appendChild(birthdayBackup);

	//create column "Adresse mail"
	var cellEmail = row.insertCell(3);
	var ElementEmail = document.createElement("input");
	ElementEmail.type = "text";
	ElementEmail.id = "email_" + iteration;
	ElementEmail.className = "email";
	ElementEmail.onblur = function(){
		return displayContent(this.id);
	};
	ElementEmail.onfocus = function(){
		return editContent(this.id);
	};
	cellEmail.appendChild(ElementEmail);

	//create column "Société"
	var cellCompany = row.insertCell(4);
	cellCompany.className = "right";
	var ElementCompany = document.createElement("input");
	ElementCompany.type = "text";
	ElementCompany.id = "company_" + iteration;
	ElementCompany.className = "company";
	ElementCompany.onblur = function(){
		return displayContent(this.id);
	};
	ElementCompany.onfocus = function(){
		return editContent(this.id);
	};
	cellCompany.appendChild(ElementCompany);

	//create column "Profil"
	var cellProfil = row.insertCell(5);
	var ElementProfil = document.createElement("select");
	ElementProfil.id = "profil_" + iteration;
	ElementProfil.options[0] = new Option("opérateur","operators");
	ElementProfil.options[1] = new Option("superviseur","supervisors");
	cellProfil.appendChild(ElementProfil);

	//create column "Mot de passe"
	var cellPassword = row.insertCell(6);
	var ElementPassword = document.createElement("input");
	ElementPassword.type = "text";
	ElementPassword.id = "password_" + iteration;
	ElementPassword.className = "password";
	ElementPassword.onblur = function(){
		return displayContent(this.id);
	};
	ElementPassword.onfocus = function(){
		return editContent(this.id);
	};
	cellPassword.appendChild(ElementPassword);

	//create column "Activation"
	var cellActivation = row.insertCell(7);
	var ElementActivation = document.createElement("input");
	cellActivation.className = "right activation";
	ElementActivation.type = "checkbox";
	ElementActivation.id = "activation_" + iteration;
	ElementActivation.checked = true;
	cellActivation.appendChild(ElementActivation);
	var text = document.createElement("span");
	text.innerHTML = "activé";
	cellActivation.appendChild(text);

	//create column "Langues pratiquées" -> "En,Fr,It,De,Es"
	var indexCell = 8;
	for(var i=0;i<tabLanguages.length;i++){
		var cellLanguage = row.insertCell(indexCell);
		var ElementLanguage = document.createElement("select");
		ElementLanguage.id = tabLanguages[i] + "_" + iteration;
		ElementLanguage.options[0] = new Option("oui","1");
		ElementLanguage.options[1] = new Option("non","0");
		ElementLanguage.selectedIndex = 0;
		cellLanguage.appendChild(ElementLanguage);
		if(i == (tabLanguages.length - 1)){
			cellLanguage.className = "right";
		}
		indexCell++;
	}

	//create column "% Temps"
	var cellTemps = row.insertCell(13);
	var ElementTemps = document.createElement("input");
	ElementTemps.type = "text";
	ElementTemps.id = "temps_" + iteration;
	ElementTemps.className = "temps";
	ElementTemps.onblur = function(){
		return displayContent(this.id);
	};
	ElementTemps.onfocus = function(){
		return editContent(this.id);
	};
	cellTemps.appendChild(ElementTemps);

	//create column "Date début"
	var cellBeginDate = row.insertCell(14);
	var ElementBeginDate = document.createElement("input");
	ElementBeginDate.type = "text";
	ElementBeginDate.id = "begin_" + iteration;
	ElementBeginDate.className = "date";
	ElementBeginDate.value = "";
		ElementBeginDate.onblur = function(){
		return displayContent(this.id);
	};
	ElementBeginDate.onfocus = function(){
		return [editContent(this.id),showCalendar(this.id, '%d-%m-%Y')];
	};
	cellBeginDate.appendChild(ElementBeginDate);
	var beginBackup = document.createElement("input");
	beginBackup.type = "hidden";
	beginBackup.id = "beginBackup_" + iteration;
	cellBeginDate.appendChild(beginBackup);

	//create column "Date fin"
	var cellEndDate = row.insertCell(15);
	var ElementEndDate = document.createElement("input");
	ElementEndDate.type = "text";
	ElementEndDate.id = "end_" + iteration;
	ElementEndDate.className = "date";
	ElementEndDate.value = "";
	ElementEndDate.onkeydown = function(){
		return resetDate(this.id);
	}
	ElementEndDate.onblur = function(){
		return displayContent(this.id);
	};
	ElementEndDate.onfocus = function(){
		return [editContent(this.id),showCalendar(this.id, '%d-%m-%Y')];
	};
	ElementEndDate.onchange = function(){
		return uncheckActiveStatus(this.id);
	};
	cellEndDate.appendChild(ElementEndDate);
	var endBackup = document.createElement("input");
	endBackup.type = "hidden";
	endBackup.id = "endBackup_" + iteration;
	cellEndDate.appendChild(endBackup);

	//create column "Motif de fin"
	var cellMotive = row.insertCell(16);
	var ElementMotive = document.createElement("input");
	ElementMotive.type = "text";
	ElementMotive.id = "motive_" + iteration;
	ElementMotive.className = "motive";
	ElementMotive.onblur = function(){
		return displayContent(this.id);
	};
	ElementMotive.onfocus = function(){
		return editContent(this.id);
	};
	cellMotive.appendChild(ElementMotive);

	var cellAnnule = row.insertCell(17);
	var ElementAnnule = document.createElement("input");
	ElementAnnule.type = "button";
	ElementAnnule.id = "annule_" + iteration;
	ElementAnnule.value='Annuler';
	ElementAnnule.onclick = function(){
		document.getElementById("row_"+this.id.substring(this.id.indexOf("_")+1)).style.display='none';
	};
	cellAnnule.appendChild(ElementAnnule);
}

/**
 * Determine whether or not this line needs update
 * @param index string index of line to be checked
 * @return boolean
 */
function verifyLineNeedUpdate(index){
	var toBeUpdated = false;
	var completeFields = fields.concat(tabLanguages);
	for(var i=0;i<completeFields.length;i++){
		var justTypedInValue = document.getElementById(completeFields[i]+"_"+index).value;
		var existingValue = document.getElementById(completeFields[i]+"Backup_"+index).value;
		if(completeFields[i] == "temps"){
			justTypedInValue = justTypedInValue.replace("%","");
		}
		if( justTypedInValue !=  existingValue){
			toBeUpdated = true;
			break;
		}
	}
	return toBeUpdated;
}

/**
 * Get all the lines that need update
 * @param totalSavedLine string total line that are already saved so far. (used as benchmark)
 * @return array
 */
function getLinesNeedUpdate(totalSavedLine){
	var listIndex = [];
	var x = 0;
	for(var index=0;index<totalSavedLine;index++){
		if( verifyLineNeedUpdate(index) ){
			listIndex[x] = index;
			x++;
		}
	}
	return listIndex;
}

function verifyDataFilled(firstName,name,password,company,action,index){
	if( (firstName.length == 0) || (name.length == 0) || (password.length == 0) || (company.length == 0) ){
		return false;
	}
	else{
		return true;
	}
}

function updateHiddenValue(index){
	var completeFields = fields.concat(tabLanguages);
	for(var i=0;i<completeFields.length;i++){
		document.getElementById(completeFields[i]+"Backup_"+index).value = document.getElementById(completeFields[i]+"_"+index).value;
	}
}

function requestAjax(action,totalLineToBeSavedOrUpdated,totalSavedLine,elementTable,listLinesNeedUpdate){
	var valid = true;
	var toDo = new Object();
	var detailEachPerson = new Object();
	toDo['action'] = action;

	for(var i=0;i<totalLineToBeSavedOrUpdated;i++){

		if(action == "save"){
			var index = parseInt(i) + parseInt(totalSavedLine);
		}
		else{
			var index = listLinesNeedUpdate[i];
		}
		var firstName = document.getElementById("firstName_"+index).value;
		var name = document.getElementById("name_"+index).value;
		var company = document.getElementById("company_"+index).value;
		var password = document.getElementById("password_"+index).value;
		if(document.getElementById("row_"+index).style.display!='none'){
			if( verifyDataFilled(firstName,name,password,company) ){
				var activeStatus = 0;
				if(document.getElementById("activation_"+index).checked == true){
					activeStatus = 1;
				}
				if(activeStatus==1 && document.getElementById("temps_"+index).value==''){
					valid = false;
					alert("Ligne "+(index + 1)+": L'activation du compte ne peut se faire sans que % temps ne soit rempli.");
					break;
				}
				if(activeStatus==1 && document.getElementById("end_"+index).value!=''){
					valid = false;
					alert("Ligne "+(index + 1)+": Un compte ne peut rester actif avec une date de fin.");
					break;
				}
				detailEachPerson["outsourcerHistory["+i+"][ID]"] = encodeURIComponent( firstName.toLowerCase() + "." + name.toLowerCase() );
				detailEachPerson["outsourcerHistory["+i+"][FirstName]"] = encodeURIComponent( firstName );
				detailEachPerson["outsourcerHistory["+i+"][Name]"] = encodeURIComponent( name );
				detailEachPerson['outsourcerHistory['+i+'][Birthday]'] = document.getElementById("birthday_"+index).value;
				detailEachPerson['outsourcerHistory['+i+'][Email]'] = encodeURIComponent( document.getElementById("email_"+index).value );
				detailEachPerson['outsourcerHistory['+i+'][Company]'] = encodeURIComponent( company );
				detailEachPerson['outsourcerHistory['+i+'][Profil]'] = document.getElementById("profil_"+index).value;
				detailEachPerson['outsourcerHistory['+i+'][Password]'] = password;
				detailEachPerson['outsourcerHistory['+i+'][ActiveStatus]'] = activeStatus;
				for(var j=0;j<tabLanguages.length;j++){
					detailEachPerson['outsourcerHistory['+i+']['+tabLanguages[j]+']'] = document.getElementById(tabLanguages[j]+"_"+index).value;
				}
				detailEachPerson['outsourcerHistory['+i+'][Temps]'] = (document.getElementById("temps_"+index).value).replace("%","");
				detailEachPerson['outsourcerHistory['+i+'][BeginDate]'] = document.getElementById("begin_"+index).value;
				detailEachPerson['outsourcerHistory['+i+'][EndDate]'] = document.getElementById("end_"+index).value;
				detailEachPerson['outsourcerHistory['+i+'][TerminationReason]'] = encodeURIComponent( document.getElementById("motive_"+index).value );
			}
			else{
				valid = false;
				alert("Ligne "+(index + 1)+": Le prénom, le nom, la société et le mot de passe sont des détails obligatoires. Merci de les remplir correctement et de réessayer.");
				break;
			}
		}
	}
	if(valid){
		var data = jQuery.extend(toDo, detailEachPerson);
		$.ajax({
			type : "GET",
			url : "/restricted/OutsourcerStatistic.ajax.php",
			data : data,
			complete : function(request){
				switch(action){
					case 'save'		:
										if(request.responseText){
											document.getElementById("tableWrapper").innerHTML = request.responseText;
											document.getElementById("totalSavedLine").value = (document.getElementById("operatorHistory").rows.length) - 2;
											document.getElementById("labelinfoNew").innerHTML='Enregistrement des nouveaux utilisateurs effectué ...';
										}
										break;
					case 'update' 	:
										if(parseInt(request.responseText) > 0){
											for(var x=0;x<listLinesNeedUpdate.length;x++){
												updateHiddenValue(listLinesNeedUpdate[x]);
											}
										}
										document.getElementById("labelinfoUpdate").innerHTML='Mise à jour des utilisateurs effectuée ...';
										break;
					default 		:
										break;
				}
			}
		});
	}
}

function updateOutsourcerHistory(totalSavedLine){
	var listLinesNeedUpdate = getLinesNeedUpdate(totalSavedLine);
	if(listLinesNeedUpdate.length > 0){
		requestAjax("update",listLinesNeedUpdate.length,false,false,listLinesNeedUpdate);
	}
	else{
		document.getElementById("labelinfoUpdate").innerHTML='Rien à mettre à jour ...';
	}
}

function saveOutsourcerHistory(totalSavedLine){
	var table = document.getElementById("operatorHistory");
	var totalLineNow = (table.rows.length) - 2;
	var totalLineToBeSaved = totalLineNow - totalSavedLine;
	if(totalLineToBeSaved != 0){
		requestAjax("save",totalLineToBeSaved,totalSavedLine,table,false);
	}
	else{
		document.getElementById("labelinfoNew").innerHTML='Pas de nouveaux utilisateurs ...';
	}
}

function updateAndSaveOutsourcerHistory(){
	var totalSavedLine = document.getElementById("totalSavedLine").value;
	document.getElementById("labelinfoNew").innerHTML='Début de la sauvegarde ...';
	document.getElementById("labelinfoUpdate").innerHTML='';
	if(totalSavedLine > 0){
		updateOutsourcerHistory(totalSavedLine);
	}
	saveOutsourcerHistory(totalSavedLine);
}
function changeActivation(mycheckbox){
	if(mycheckbox.value=='1'){
		mycheckbox.value='0';
	}
	else{
		mycheckbox.value='1';
	}
}
