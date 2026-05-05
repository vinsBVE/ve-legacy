document.write("<script src='/restricted/js/tools.common.js'></script>");

function tout_cocher(etat){

   var arInput = document.getElementsByName( 'Envoi_checked[]');

   for( var i=0, elem; elem = arInput[i]; i++ ){
   		elem.checked= ( etat == 'checked' );
   }
}
function visualiser_pdf(format, actionCo, copie){
    var ar_facture = new Array();
    var error=0 , trouve=false;
    var arInput = document.getElementsByTagName('input');
    for (var i= 0, elem; elem = arInput[i]; i++){
        if(elem.getAttribute('name') == 'Envoi_checked[]' && (elem.getAttribute('checked')==true||elem.getAttribute('checked')=='checked')){
            trouve = true;
            array_info = elem.value.split('_');
            ndefacture = array_info[0];
            if(ndefacture==0){
				error=1;
				trouve=false;
				break;
            }
            if(format=='papier'){
				input_format=document.getElementById('facturePap_'+ndefacture);
				if(input_format.value=='oui'){
                    ar_facture.push(ndefacture);
				}
			}
			else{
                ar_facture.push(ndefacture);
			}
        }
    }
	if(error>0){
		alert('Vous avez demandé l\'impression de FA veuillez d\'abord les passer en Facture');
	}
	else{
        if(trouve){
            document.getElementById('NdeFacture').value = ar_facture.join(',');
            document.getElementById('sortie').value = 'PDF';
            document.getElementById('actionCo').value = actionCo;
            document.getElementById('format').value = format;
            document.getElementById('jsForm').submit();
		}
		else{
			alert('Vous n\'avez sélectionné aucun élément correspondant à votre demande d\'impression.');
		}
	}
	//void(0);
}
function recharge(type){
	if(type=='visualiser'){
		value=document.select_facture.date_impression_compta.value;
		document.location.href="/private/facture/select_facture.php?debut=init&type_recharge="+type+"&date_impression_compta="+value;
	}
	else{
		document.location.href="/private/facture/select_facture.php?debut=init&type_recharge="+type;
	}
}
function nb_case_checked(){
	nb_check = document.select_facture.elements.length;
	var nb_checked=0;
	for(i=0;i<nb_check;i++){
		if(document.select_facture.elements[i].type == "checkbox" && document.select_facture.elements[i].name =="Envoi_checked[]" && document.select_facture.elements[i].checked){
			nb_checked++;
		}
	}
	return nb_checked;
}
function transform_fa(){
	if(nb_case_checked()>0){
		if(confirm('Etes vous sur de vouloir transformer ces '+nb_case_checked()+' propositions en factures?')){
			document.select_facture.action='transform_facture.php';
			document.select_facture.target="_blank";
			document.select_facture.submit();
			document.select_facture.action='select_facture.php';
			document.select_facture.target="";
		}
	}
	else{
		alert('Vous n\'avez sélectionné aucun élément correspondant à votre demande d\'impression');
	}
}
function valideFA(){
	if(nb_case_checked()>0){
		if(confirm('Etes vous sur de vouloir valider ces '+nb_case_checked()+' FA?')){
			var bloque = new Array();
			var nb_check = document.select_facture.elements.length;
			for(i=0;i<nb_check;i++){

				if(document.select_facture.elements[i].type == "checkbox" && document.select_facture.elements[i].name =="Envoi_checked[]" && document.select_facture.elements[i].checked){
					v = document.select_facture.elements[i].value;
					if(document.getElementById('erreurBlocantMajCommercialeSur_'+v).value=='1'){
						tmp = v.split('_');
						document.select_facture.elements[i].checked = '';
						bloque.push(tmp[1]);
					}
				}
			}
			if(bloque.length>0){
				alert("Les FA suivants sont en erreur, ils ont étés retirés de la liste.\n"+bloque.join(', ')+" ");
			}

			document.select_facture.action='validationDirCom_facture.php';
			document.select_facture.target="_blank";
			document.select_facture.submit();
			document.select_facture.action='select_facture.php';
			document.select_facture.target="";
		}
	}
	else{
		alert('Vous n\'avez sélectionné aucun élément à valider');
	}
}
function envoi_mail(typeFacture){
	if(nb_case_checked()>0){
		document.select_facture.action='mail_facture.php';
		document.select_facture.target="_blank";
		document.select_facture.typeFacture.value=typeFacture;
		document.select_facture.submit();
		document.select_facture.action='select_facture.php';
		document.select_facture.target="";
	}
	else{
		alert('Vous n\'avez sélectionné aucun élément correspondant à votre demande d\'impression');
	}
}
function setScrollTop(id, enleve){
	var top = getTop(document.getElementById(id));
	document.documentElement.scrollTop = top - enleve + 6;
}

function entoure(id, urlImg){
	if(id=='Prix' || id=='Eurodollar') id = 'Eurodollar-Prix';
	if(document.getElementById(id)){
		//document.getElementById(id).style.background = '#8BCB34';
		document.getElementById(id).style.backgroundImage = "url('"+urlImg+"')";
		document.getElementById(id).style.backgroundRepeat = "no-repeat";
		document.getElementById(id).title="Ce champs est utilisé comme filtre dans la requete que vous venez de choisir";
		
	}
}


/* ************************************************************************************************************************ */
/* ****                                fonctions utilisées par la div clic-droit                                      ***** */
/* ************************************************************************************************************************ */
function getNumPF(id){
	tmp = id.split('_');
	return tmp[1];
}
function menuClicDroit_access(e){
	document.getElementById('boutonAccess_'+e.id).onclick(); // là on déclanche le clic sur le bouton, c'est plus facile pour les args
}
function menuClicDroit_modifier(e){
	window.open('modif_facture.php?NumdePF='+getNumPF(e.id),'ModifFacture','menubar=no, status=no, scrollbars=yes, resizable=yes, '+centered_param(500,760));
}
function menuClicDroit_select(e){
	document.getElementById('Envoi_checked_'+e.id).checked = 'checked';
}
function menuClicDroit_DeSelect(e){
	document.getElementById('Envoi_checked_'+e.id).checked = '';
}



/* ************************************************************************************************************************ */
/* ****                                 Function AJAX VERS select_facture.ajax.php                                    ***** */
/* ************************************************************************************************************************ */
/*
petite fonction pour actualiser les 4 div servant à compter le nombre de factures de la requete
*/
function actualiseLesDivDeRelance(){

	var xmlhttp;
	xmlhttp = false;
	try {xmlhttp = new XMLHttpRequest();}
	catch (Er) {
		try {xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");}
		catch (e) {
			try {xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");}
			catch (E) {xmlhttp = false;}
		}
	}

	if(xmlhttp){
		//requete 1
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState==4) {
				if (xmlhttp.status == 200) {
					var txtNb = xmlhttp.responseText;
					//prompt('', txtNb);
					tabNb = txtNb.split('|');
					document.getElementById('divNbRelance1').innerHTML = tabNb[0]+' facture'+(tabNb[0]>1 ? 's' : '');
					document.getElementById('divNbRelance2').innerHTML = tabNb[1]+' facture'+(tabNb[1]>1 ? 's' : '');
					document.getElementById('divNbRelance3').innerHTML = tabNb[2]+' facture'+(tabNb[2]>1 ? 's' : '');
					document.getElementById('divNbRelance4').innerHTML = tabNb[3]+' facture'+(tabNb[3]>1 ? 's' : '');
					document.getElementById('divNbRelanceApresNiveau4').innerHTML=tabNb[4]+' facture'+(tabNb[4]>1?'s':'');
				}
				else {
					return "An error occurred: xmlhttp.status "+xmlhttp.status+ " -> " + xmlhttp.statusText;
				}
			}
			return false;
		}
		var urlBase = '/private/facture/select_facture.ajax.php?action=relances';
		xmlhttp.open("GET",urlBase);
		try{xmlhttp.send(null);}
		catch(e){alert(e.message);}
	}
	else{
		alert("xmlhttp n'est pas defini");
	}
}
