function validateDates(event) {
    var debutDateStr = $('input[id$=debutSalon]').val();
    var finDateStr = $('input[id$=finSalon]').val();

    // Efface les messages d'erreur existants
    $('#error-debutSalon').text('').hide();
    $('#error-finSalon').text('').hide();

    // Expression régulière pour le format de date AAAA-MM-JJ
    var dateRegex = /^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/;

    // Vérifier si la date de début est au bon format
    if (!dateRegex.test(debutDateStr)) {
        $('#error-debutSalon').text("La date de début doit être au bon format (AAAA-MM-JJ).").show();
        event.preventDefault();
        return false;
    }

    // Vérifier si la date de fin est au bon format
    if (!dateRegex.test(finDateStr)) {
        $('#error-finSalon').text("La date de fin doit être au bon format (AAAA-MM-JJ).").show();
        event.preventDefault();
        return false;
    }

    var debutDate = $('input[id$=debutSalon]').datepicker('getDate');
    var finDate = $('input[id$=finSalon]').datepicker('getDate');

    // Vérifier si la date de début est après la date de fin
    if (debutDate && finDate && debutDate > finDate) {
        $('#error-debutSalon').text("La date de début ne peut pas être après la date de fin.").show();
        event.preventDefault();
        return false;
    }

    var form = document.getElementById('editform');
    // Date valide
    form.submit();
    return true;
}


/**
 * Retourne la classe Css d'alternance pourles tables
*/
function checkLatest(element,idGroup,idSalon){
	disableScreen(true);
	var next = '';
	if(window.XMLHttpRequest) // FIREFOX
		xhr_object = new XMLHttpRequest();
	else if(window.ActiveXObject) // IE
		xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return(false);

	xhr_object.onreadystatechange = function()
	{
		if(xhr_object.readyState == 4)
		{
			if(xhr_object.status == 200 && xhr_object.responseText == '1'){
				onConfirm('Etes-vous sûr(e) de vouloir créer un nouveau salon en copiant ce salon ?', 'confirm', element,element);
			}else{
				var str = xhr_object.responseText;
				var strArray = str.split("~");
				var elementY = element.replace(idSalon,strArray[0]);
				onConfirm('Un salon plus recent du meme groupe a été trouvé \n\t'
							+strArray[2]+'-'+strArray[3]+'-'+strArray[4]+
								'\n  Préferez vous l\'utiliser pour la copie','notConfirm',elementY,element);
			}
		}
	}
	xhr_object.open("POST", "ajax_checkLatest.php?idGroup="+idGroup+"&idSalon="+idSalon, true);
	xhr_object.send(null);
	return false;
}
function makeLineColors(){

	//if( currentClass == 'dark' ){
	//	return 'light';
	//}

	//return 'dark';

	var tableCatSalon= document.getElementById( 'tableListCatSalon' );
	var tabCssClass= new Array( 'light', 'dark' );

	for( var i=0; i < tableCatSalon.rows.length; i++ ){
		tableCatSalon.rows[i].className= tabCssClass[i % 2];
	}
}

/**
 * Monte ou descend un catégorie salon en modifiant l'ordre
*/
function changeOrder( lineId, sens ){
	var toSwitchIndex= 0;
	var tableCatSalon= document.getElementById( 'tableListCatSalon' );

	var lineIndex= document.getElementById( lineId ).rowIndex;

	if( sens == '+' ) toSwitchIndex= lineIndex - 1;
	else toSwitchIndex= lineIndex +1;

	if( toSwitchIndex < 0 || toSwitchIndex >= tableCatSalon.rows.length ) return true;

	var idCatSalon1= tableCatSalon.rows[lineIndex].id;
	var idCatSalon2= tableCatSalon.rows[toSwitchIndex].id;

	if( lineIndex < toSwitchIndex ){
		var row1= tableCatSalon.rows[toSwitchIndex];
		var row2= tableCatSalon.rows[lineIndex];
	}
	else{
		var row1= tableCatSalon.rows[lineIndex];
		var row2= tableCatSalon.rows[toSwitchIndex];
	}

	showWaitSearch();


 	if(window.XMLHttpRequest) // FIREFOX
		xhr_object = new XMLHttpRequest();
	else if(window.ActiveXObject) // IE
		xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return(false);

	xhr_object.onreadystatechange = function()
	{
		if(xhr_object.readyState == 4)
		{
			if(xhr_object.status == 200 && xhr_object.responseText == '1'){
				var tmp= row1;
				row1.parentNode.removeChild( row1 );
				row2.parentNode.insertBefore(tmp,row2);
				makeLineColors();
				// On modifie les contenus des span qui affichent l'ordre
				var tmpOrdre= tmp.cells[0].childNodes[2].innerHTML
				tmp.cells[0].childNodes[2].innerHTML= row2.cells[0].childNodes[2].innerHTML;
				row2.cells[0].childNodes[2].innerHTML= tmpOrdre;
				//alert( row2.cells[0].childNodes[2].innerHTML);
			}
			hideWaitSearch();
		}
	};

	xhr_object.open("GET", "ajax_changeOrder.php?idCatSalon1="+idCatSalon1+"&idCatSalon2="+idCatSalon2, true);
	xhr_object.send(null);
}

function checkEditForm(){

	var myForm= document.getElementById( 'editform' );
	var ok= true;
	for( var i=0; i<myForm.elements.length; i++ ){
		if( myForm.elements[i].value == '' ) ok= false;
	}

	if( !ok ){
		alert( "Vous devez renseigner tous les champs" );
		return false;
	}

	myForm.submit();
	return true;
}


function refreshTdOnlineColor(){
	var mySelect= document.getElementById( 'onlineSelect' );
	var newBackground= '';
	if(mySelect.selectedIndex==0) newBackground='#55FF55';
	if(mySelect.selectedIndex==1) newBackground='#FF5555';
	if(mySelect.selectedIndex==2) newBackground='#4FC0FF';
	if(mySelect.selectedIndex==3) newBackground='#AF6F00';


	document.getElementById( 'status_td' ).style.backgroundColor= newBackground;
}

function test_url(lurle){
	if( lurle.length != 0 ) {
		if( lurle.indexOf('http')!=0 )
			lurle = 'http://' + lurle;

		win = window.open(lurle,'test_url','');
		win.focus();
	}
}

function modifImageSalon( idSalon )
{
	url = "../../restricted/FicheSociete_ModifImageProduit.php?type_image=salon&prod=W"+idSalon;
	window.open(url,"images_salon");
}

function reload_image(num_img){
	var oImg = document.getElementById("img_"+num_img);
	document.getElementById("unleurre").style.display='none';
	oImg.style.display='inline';
	if( oImg ){
		var now = new Date();
		oImg.src = oImg.src+"?"+now.getTime();
	}
}

function ajouteImageSalon(nb)
{
	var photo= 'salon';
	var url = "../../restricted/FicheSociete_NouvelleImage.php?type_image="+photo+"&prod="+nb+"&droit=on";

	var popup_image = window.open(url,'selectphoto_'+nb,"width=400,height=300,top=0,left=0");
	popup_image.focus();
}

function clicNbExposant(idSalon){
	var url = "/restricted/ExhibitionExposantsParticipant.php?idSalon="+idSalon;
	var popup_image = window.open(url,'exposantsSalon_'+idSalon, centered_param(600,600));
	popup_image.focus();
}

function clicPoubelle(idSalon){
	var w = window.open('/r/ExhibitionRemove.php?salon='+idSalon, 'removeSalon', ''+centered_param(700,320));
	w.focus();
}
/*************************************************************************/
// fonction qui permet de comparer les dates debut/fin et la date de jour
/*************************************************************************/
function CompareDates()
{
   var myForm= document.getElementById( 'editform' );
   var str1  = myForm.elements[6].value;
   var str2  = myForm.elements[7].value;
   var yr1   = parseInt(str1.substring(0,4),10);
   var mon1  = parseInt(str1.substring(5,7),10);
   var dt1   = parseInt(str1.substring(8,10),10);
   var yr2   = parseInt(str2.substring(0,4),10);
   var mon2  = parseInt(str2.substring(5,7),10);
   var dt2   = parseInt(str2.substring(8,10),10);

   var date0 = new Date();
   var date1 = new Date(yr1, mon1, dt1);
   var date2 = new Date(yr2, mon2, dt2);
// Comparer date actuelle avec date debut
   if  (date0 > date1){
        //alert("La Date de début doit être superieur ou égale à la date actuelle.");
   		return 1;}
// Comparer date debut avec date fin
   if  (date1 > date2){
 		//alert("La Date de fin doit être inferieure à la date debut.");
   		return 2;}
}
/************************************************************************************/
//fonction qui permet de vérifier tous les zones (input de type text)  (samir)
//Lancer submit de formulaire de création / Modification de salon et return true  OU
//Afficher des alert pour les champs non renseignés ou mal renseignés et retunr false
/************************************************************************************/
function checkEditFormNew(){

   var myForm= document.getElementById( 'editform' );
   var comparaison;
   var str1  = myForm.elements[6].value;
   var str2  = myForm.elements[7].value;

   var mon1  = parseInt(str1.substring(5,7),10);
   var dt1   = parseInt(str1.substring(8,10),10);
   var Phrase = document.getElementById("titrepage").innerHTML;
   var Mot = "Edition du salon";
   var contient = Phrase.toLowerCase().indexOf(Mot.toLowerCase());
   var mon2  = parseInt(str2.substring(5,7),10);
   var dt2   = parseInt(str2.substring(8,10),10);
	if( myForm.elements[2].value == '' )
		{
			alert ("Vous devez renseigner le champs Nom du salon.");
			return false;
		}

	if ( myForm.elements[6].value == '' || myForm.elements[6].value == '0000-00-00')
	{
		alert ("Vous devez renseigner le champs Date de début.");
		return false;

	}
	if ( myForm.elements[7].value == '' || myForm.elements[7].value == '0000-00-00')
	{
		alert ("Vous devez renseigner le champs Date de fin.");
		return false;

	}
	if ( myForm.elements[6].value != '' && myForm.elements[6].value != '0000-00-00' && myForm.elements[7].value != '' && myForm.elements[7].value != '0000-00-00')
		{
			if (mon1 > 11 || mon1 < 0 || dt1 < 1 || dt1 > 31 )
			{
			alert ("Vous devez  bien renseigner le champs Date de debut.");
			return false;
			}
			if (mon2 > 11 || mon2 < 0 || dt2 < 1 || dt2 > 31)
			{
			alert ("Vous devez  bien renseigner le champs Date de fin.");
			return false;
			}
		}
	if ( myForm.elements[8].value == '' )
	{
		alert ("Vous devez renseigner le champs Ville.");
		return false;
	}
		if (myForm.elements[10].value == '' && myForm.elements[13].value == '' && myForm.elements[16].value == '' && myForm.elements[19].value == '' && myForm.elements[22].value == '' )
		{
			alert ("Vous devez renseigner aux mois un champs Lien Web.");
			return false;
		}
		if ( myForm.elements[6].value != '' && myForm.elements[6].value != '0000-00-00' && myForm.elements[7].value != '' && myForm.elements[7].value != '0000-00-00')
		{
			comparaison = CompareDates();
			if (comparaison == 1 && contient <= -1 )
			{
				alert("La Date de début doit être superieur ou égale à la date actuelle.");
				return false;
			}
			if (comparaison == 2 )
			{
				alert("La Date de début doit être inferieure à la date de fin.");
				return false;
			}
		}
	myForm.submit();
	return true;
}
