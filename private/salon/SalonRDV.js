var scn; //Globa variable for blocking screen
var sorts = false;
var ref;
/*Our validation for Modif interface*/
function validateRDV(){
	var dateRDV = document.getElementById('dateRDV').value;
	var tel = document.getElementById('telephone').value;
	if(tel!=""){
		var alpha = new Array("a","b","c","d","e","f","g","h","i","j","k","l","m","o","p","q","r","s","t","u","v","x","y","z");
		for(var n=0;n<tel.length;n++){
			var t = n+1;
			for(var i in alpha){
				if(tel.substr(n,t)==alpha[i]||tel.substr(n,t)==alpha[i].toUpperCase()){
					alert("Caractères incorrects dans le numéro de téléphone");
					return false;
				}
			}
		}
	}
	 if(dateRDV==""){
		 alert("La date du RDV est obligatoire");
		 return false;
	 }
	 if(dateRDV.length!=10){
			alert("Date invalide, le format est JJ-MM-AAAA");
			return false;
		}
		for(var i=0;i<dateRDV.length;i++){
			if(dateRDV.substring(2,3)!="/"){
				alert("Date invalide, le format est JJ/MM/AAAA");
				return false;
			}
			if(dateRDV.substring(5,6)!="/"){
				alert("Date invalide, le format est JJ/MM/AAAA");
				return false;
			}
		}
	var dateFin = document.getElementById('dateFin_num').value;
	var dateDebut = document.getElementById('dateDebut_num').value;
	var d=dateRDV.split('/');
	var D=[];
	var DT=new Date(d[2]+'/'+d[1]+'/'+d[0]);
	D[2]=DT.getFullYear();D[1]=DT.getMonth()+1;D[0]=DT.getDate();
	for(var i=0;i<d.length;i++){
		if(d[i]!=D[i]){alert("Date invalide, le format est JJ/MM/AAAA");;return false;}
	}
	var dfin = dateFin.split("-");
	var ddbut = dateDebut.split("-");
		if(D[2]<ddbut[2]){
			alert("L'année du RDV est antérieure à la date de debut du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
		if(D[2]>dfin[2]){
			alert("L'année du RDV est postérieure à la date de fin du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
		if(D[1]<ddbut[1]){
			alert("Mois du RDV est antérieur à la date de debut du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
		if(D[1]>dfin[1]){
			alert("Mois du RDV est postérieur à la date de fin du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
		if(D[0]<ddbut[0] && D[1]<=dfin[1] && D[1]<=ddbut[1]){
			alert("Jour du RDV est antérieur à la date de debut du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
		if(D[0]>dfin[0] && D[1]>=ddbut[1] && D[1]>=dfin[1]){
			alert("Jour du RDV est postérieur à la date de fin du salon");
			document.getElementById('dateRDV').value = dateRDV;
			return false;
		}
	return true;
}
/*Our validation for search interface*/
function checkParams(){

	var pass = false;
	//var form = document.all.searchInterfaceForm;
	var formElements = new Array('salon','pays-salon','hall','dateDebut','nomSociete','refFiche','pays-societe','commercial');
	var formEle = new Array('statucom','socPrioritaire');

	//check one critria at least
	for(var i in formElements){
		if(document.getElementById(formElements[i]).value!=""){
			pass = true;
			break;
		 }
	}
	if(!pass){
		for(var i in formEle){
			if(document.getElementById(formEle[i]).value!=""){
				pass = true;
				break;
			 }
		}
	}
	if(!pass){
		alert("Entrez au moins un critère de recherche");
		return false;
	}

	//check min criteria with statucom and socPrioritaire
	for(var x in formEle){
		if(document.getElementById(formEle[x]).value!=""){
			pass = false;
			for(var z in formElements){
				if(document.getElementById(formElements[z]).value!=""){
					pass = true;
					break;
				}
			}
		}
	}
	if(!pass){
		alert("Entrez un critère de recherche supplémentaire");
		return false;
	}




	if(isNaN(document.getElementById('refFiche').value)){
		alert("RefFiche doit être numérique");
		document.getElementById('refFiche').focus();
		return false;
	}
}
//We create a clear function to clear form datas and return everyting back to normal
function clearForm(){
	var formElements = new Array('salon','paysSalon','hall','dateDebut','nomSociete','refFiche','paysSociete', 'socPrioritaire','statucom','statutech','commercial','unique', 'catDef');
	for(var i in formElements){
		document.getElementById(formElements[i]).value="";
	}
	document.getElementById("rdv1").checked = true;
	document.getElementById("rdv2").checked = false;
        jQuery('select').trigger("chosen:updated");
}
//RunAjax will provide the function to run our ajax call base on the type as parameters we pass in
function runAjax(type,arg,refx){
	ref = refx
	if(type=="modifTable"){
		modif();
	}
	if(arg!=""){
	if(window.XMLHttpRequest) // FIREFOX
		var xhr_object = new XMLHttpRequest();
	else if(window.ActiveXObject) // IE
		var xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return(false);
	xhr_object.onreadystatechange = function()
	{
		if(xhr_object.readyState == 4 && xhr_object.status == 200)
		{
			document.getElementById(type).innerHTML = xhr_object.responseText;
		}
	};
	xhr_object.open("POST", "SalonRDVajax.php?type="+type+"&arg="+arg,true);
	xhr_object.send(null);
	}
}
//This function basically runs an ajax call to return the url to relocate
function newExhibit(arg){
	if(arg!=""){
	if(window.XMLHttpRequest) // FIREFOX
		var xhr_object = new XMLHttpRequest();
	else if(window.ActiveXObject) // IE
		var xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return(false);
	xhr_object.onreadystatechange = function()
	{
		if(xhr_object.readyState == 4 && xhr_object.status == 200)
		{
			var url = xhr_object.responseText.split("-");
			url = "https://"+url[0]+"."+url[1]+".fr/r/ExhibitionList.php?s="+url[2]+"&w="+url[3]+"TiNo4Hs6tZmC5l2D56Z41Y1Z2l2V7pzgri52S4p3T3&droit=COMMERCIAL";
			window.open(url);
		}
	};
	xhr_object.open("POST", "SalonRDVajax.php?type=newex&arg="+arg,true);
	xhr_object.send(null);
	}
}
/**************This part handles the modif pop screen************/
function modif(){
	disableScreen(true);
	var mbox = document.getElementById("modifTable");
	if(document.documentElement.scrollTop){
		mbox.style.top = (document.documentElement.scrollTop+200)+'px';
	}else{mbox.style.top = (document.body.scrollTop+200)+'px';
	}
	mbox.style.left = (document.body.clientWidth/2)-200+'px';
	mbox.style.display = "block";
}
function cancelbtn(){
	var modif = document.getElementById("modifTable");
	modif.style.display = "none";
	modif.innerHTML = "";
	disableScreen(false);
}
function actionbtn(type){
	var spID = document.getElementById('idsalonparticipation').value;
	var keyed = new Array("dateRDV","heureRDV","telephone","commentaire");
	if(window.XMLHttpRequest) // FIREFOX
		var xhr_object = new XMLHttpRequest();
	else if(window.ActiveXObject) // IE
		var xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return(false);
	var con = true;
	var modif = document.getElementById("modifTable");
	if(type=="delete"){
		con = confirm("Confirmez vous la suppression de ce RDV ?");
		if(con){
			xhr_object.onreadystatechange = function()
			{
				if(xhr_object.readyState == 4 && xhr_object.status == 200)
				{
					var del = xhr_object.responseText;
					if(del=="true"){
						for(var i in keyed){
							if(keyed[i]=="commentaire"){
								document.getElementById("rs"+keyed[i]+"-"+ref).innerHTML = "";
								document.getElementById("rs"+keyed[i]+"-"+ref+"-t").innerHTML = "";
							}else{
							document.getElementById("rs_"+keyed[i]+"-"+ref).innerHTML = "";
							document.getElementById("rs_"+keyed[i]+"-"+ref+"-t").innerHTML = "";
							}
							if(keyed[i]=="telephone"){
								document.getElementById("rs_telephone-"+ref).style.display = "none";
								document.getElementById("rs_telephone-"+ref+"-t").style.display = "none";
							}
						}
						document.getElementById("rdv_change-"+ref).innerHTML = "Ajout";
						modif.style.display = "none";
						modif.innerHTML = "";
						disableScreen(false);
					}
				}
			};
		}
		xhr_object.open("POST", "SalonRDVajax.php?type="+type+"&idsp="+spID,true);
		xhr_object.send(null);
		return true;
	}
	if(validateRDV()){
		//get the necessary arguements
		var ndate = document.getElementById("dateRDV").value;
		var nd = ndate.split("/");
		var dateRDVx = nd[0]+"/"+nd[1]+"/"+nd[2];
		var heureRDVx =  document.getElementById("heureRDV").value;
		var telephonex =  document.getElementById("telephone").value;
		var commentairex =  document.getElementById("commentaire").value;
		if(type=="add"){
			xhr_object.onreadystatechange = function()
			{
				if(xhr_object.readyState == 4 && xhr_object.status == 200)
				{
					var res = xhr_object.responseText;
					var resArray = res.split("~");
					if(resArray[0]=="true"){
						for(var i=1;i<resArray.length;i++){
							var nameArray = resArray[i].split("|");
							if(nameArray[0]=="commentaire"){
								document.getElementById("rs"+nameArray[0]+"-"+ref).innerHTML = nameArray[1].substring(0,60);
								document.getElementById("rs"+nameArray[0]+"-"+ref+"-t").innerHTML = nameArray[1].substring(0,60);
							}else{
								if(nameArray[0]=="telephone"){
									document.getElementById("rs_telephone-"+ref).style.display = "block";
									document.getElementById("rs_"+nameArray[0]+"-"+ref).innerHTML = "Tel: "+nameArray[1];
									document.getElementById("rs_telephone-"+ref+"-t").style.display = "block";
									document.getElementById("rs_"+nameArray[0]+"-"+ref+"-t").innerHTML = "Tel: "+nameArray[1];
								}else{
									document.getElementById("rs_"+nameArray[0]+"-"+ref).innerHTML = nameArray[1].replace(/-/g,"/");
									document.getElementById("rs_"+nameArray[0]+"-"+ref+"-t").innerHTML = nameArray[1].replace(/-/g,"/");
								}
							}
						}
						document.getElementById("rdv_change-"+ref).innerHTML = "Modifier";
						modif.innerHTML = "";
						modif.style.display = "none";
						disableScreen(false);
					}
				}
			}
		}
		if(type=="update"){
			xhr_object.onreadystatechange = function()
			{
				if(xhr_object.readyState == 4 && xhr_object.status == 200)
				{
					var res = xhr_object.responseText;
					var resArray = res.split("~");
					if(resArray[0]=="true"){
						for(var i=1;i<resArray.length;i++){
							var nameArray = resArray[i].split("|");
							if(nameArray[0]=="commentaire"){
								document.getElementById("rs"+nameArray[0]+"-"+ref).innerHTML = nameArray[1].substring(0,60);
								document.getElementById("rs"+nameArray[0]+"-"+ref+"-t").innerHTML = nameArray[1].substring(0,60);
							}else{
								if(nameArray[0]=="telephone"){
									document.getElementById("rs_telephone-"+ref).style.display = "block";
									if(nameArray[1]==""){
										document.getElementById("rs_"+nameArray[0]+"-"+ref).innerHTML = "";
									}else{
										document.getElementById("rs_"+nameArray[0]+"-"+ref).innerHTML = "Tel: "+nameArray[1];
									}
									document.getElementById("rs_telephone-"+ref+"-t").style.display = "block";
									document.getElementById("rs_"+nameArray[0]+"-"+ref+"-t").innerHTML = "Tel: "+nameArray[1];

								}else{
									document.getElementById("rs_"+nameArray[0]+"-"+ref).innerHTML = nameArray[1].replace(/-/g,"/");
									document.getElementById("rs_"+nameArray[0]+"-"+ref+"-t").innerHTML = nameArray[1].replace(/-/g,"/");
								}
							}
						}
						modif.innerHTML = "";
						modif.style.display = "none";
						disableScreen(false);
					}
				}
			};
		}
		xhr_object.open("POST", "SalonRDVajax.php?type="+type+"&dateRDV="+dateRDVx+"&heureRDV="+heureRDVx+"&telephone="+telephonex+"&commentaire="+commentairex+"&idsp="+spID,true);
		xhr_object.send(null);
	}
}
/***************************************************************************/
//Disabling the screen when modif table is click
function disableScreen(enable){//Disabling the background straight user click as the ajax takes time to process during this time we don wnt user to click

	if(enable){
		scn = document.createElement('div');
		var opc = (50/100);
		var bdy = document.body;
		scn.id = 'screenblock';
		 if(bdy.scrollWidth || bdy.scrollHeight){
				scn.style.height = bdy.scrollHeight+'px';
				scn.style.width = bdy.scrollWidth+10+'px';
	    } else if(bdy.offsetWidth) {
	    	scn.style.height = document.body.offsetWidth+10+'px';
	    	scn.style.width = document.body.offsetHeight+'px';
	    }
			else {
				scn.style.height ='100%';
				scn.style.width = '110%';
	    }
		scn.style.top = '1px';
		scn.style.left = '1px';
		scn.style.display = 'block';
		scn.style.overflow = 'hidden';
		scn.style.backgroundColor = '#FFFFFF';
		scn.style.zIndex = '5';
		scn.style.position = 'absolute';
		//scn.innerHTML = 'j';
		document.body.appendChild(scn);
	}else{
		document.body.removeChild(scn);
	}
}
//Created this to allow user to read full data, while our table only show 60 char..
function reveal(type1,type2){
	document.getElementById(type1).style.display = "block";
	document.getElementById(type2).style.display = "none";
}
//Handles the changing of sort up n down image when clicking for sort
function change(key,col,path,e){
	var sValue = 0;
	var icon = document.getElementById(key+"-"+col).value;
	var evtobj=window.event? event : e;
		if(icon==""){
			document[key+"-up"].src = path+"/2ai/fleche-up-a.gif";
			document[key+"-down"].src = path+"/2ai/fleche-down.gif";
			document.getElementById(key+"-"+col).value = 0;
		}else if(icon=="0"){
			document[key+"-up"].src = path+"/2ai/fleche-up.gif";
			document[key+"-down"].src = path+"/2ai/fleche-down-a.gif";
			document.getElementById(key+"-"+col).value = 1;
			sValue = 1;
		}else{
			document[key+"-up"].src = path+"/2ai/fleche-up-a.gif";
			document[key+"-down"].src = path+"/2ai/fleche-down.gif";
			document.getElementById(key+"-"+col).value = 0;
		}
	if (!evtobj.shiftKey){
		original(key,col,path);
		document.getElementById("sortOrder").value = col;
		sorts = false;
	}else{
		sorts = true;
		var sortVal = document.getElementById("sortOrder").value;
			if(sortVal==""){
				document.getElementById("sortOrder").value= col;
			}else{
				var add = true;
				var sortArray = sortVal.split("-");
				for(var i=0;i<sortArray.length;i++){
					if(col==sortArray[i]){
						add = false;
						break;
					}
				}
				if(add){
					sortArray.push(col);
					document.getElementById("sortOrder").value = sortArray.join("-");
				}
			}
		}
}
//If no shift key is detected we will have to reset everything back to normal, while still holding on to current sort value
function original(key,col,path){
	var keyed = new Array("Salon","Société", "RefFiche","","StatuCom","StatuTech","SocPrioritaire","AssoCom","Contact","Hall","Stand","","",
        "Date RDV","Heure RDV");
	if(key!=""){
	for(var i=0;i<15;i++){
		if(i==col || keyed[i]===''){
			continue;
		}else{
		document[keyed[i]+"-up"].src = path+"/2ai/fleche-up.gif";
		document[keyed[i]+"-down"].src = path+"/2ai/fleche-down.gif";
		}
	}
	}else{
		for(var i=1;i<9;i++){
			document[keyed[i]+"-up"].src = "http://www.directindustry.com/images_di/2ai/fleche-up.gif";
			document[keyed[i]+"-down"].src = "http://www.directindustry.com/images_di/2ai/fleche-down.gif";
		}
	}
}
function setValue(){

	var hasInnerText = !!document.getElementsByTagName('body')[0].innerText;
	var tab=document.getElementById("resultsInterfaceTbl-hidden");

	var CSVText="";

	var TabTitre = tab.getElementsByTagName('thead');
	var x=0;
	while(TabTitre[x]){
		TabTit =TabTitre[x].getElementsByTagName('th');
		var y=0;
		var ArrTitle=new Array()
		while (TabTit[y]){
			if (hasInnerText) {
				ArrTitle.push(TabTit[y].innerText.replace(/"/g,''));
			} else {
				ArrTitle.push(TabTit[y].textContent.replace(/"/g,''));
			}
			y++;
		}



		CSVText+='"'+ArrTitle.join('","')+'"\n';
		x++;
	}
	var TabBody = tab.getElementsByTagName('tbody');
	var TabContenu = TabBody[0].getElementsByTagName('tr');
	var x=0;
	while(TabContenu[x]){
		TabCol=TabContenu[x].getElementsByTagName('td');
		var ArrLine=new Array()
		var z=0;
		while (TabCol[z]){
			if (hasInnerText) {
				ArrLine.push(TabCol[z].innerText.replace(/"/g,'""'));
			} else {
				ArrLine.push(TabCol[z].textContent.replace(/"/g,'""'));

			}
			z++;
		}
		CSVText+='"'+ArrLine.join('","')+'"\n';
		x++;
	}

	document.getElementById("contents-excel").value = CSVText;
	return true;
}

// Shorthand for $( document ).ready()
$(function() {
    jQuery('select').not('#socPrioritaire').chosen({
        placeholder_text_multiple: 'Selectionner les élements',
    });
});