function selectInput(moninput){
    moninput.style.backgroundColor = '#fdffd0';
}
function blurInput(moninput){
    moninput.style.backgroundColor = '#FFFFFF';
}
function afficherWaiting(arecouvrir){
	document.getElementById("zonewaiting").style.display="block";
	document.getElementById("zonewaiting").style.zIndex="2000";
	var hauteurbox=document.getElementById(arecouvrir).offsetHeight;
	var margintopimg=Math.round(hauteurbox/2)-24;
	document.getElementById("zonewaiting").style.width=document.getElementById(arecouvrir).offsetWidth+"px";
	document.getElementById("zonewaiting").style.height=hauteurbox+"px";
	// soyons fou et centrons aussi l image :
	document.getElementById("imgwaiting").style.marginTop=margintopimg+"px";
	document.getElementById("zonewaiting").style.top=getTop(document.getElementById(arecouvrir))+"px";
	document.getElementById("zonewaiting").style.left=getLeft(document.getElementById(arecouvrir))+"px";
}
function cacherWaiting(){
	document.getElementById("zonewaiting").style.display="none";
}

function maj_societe(ch, avec_pro, typeMaj, logActionCo) {
	var nom;
	var exclu = 0;
	var val = 0;
	nom = ch;

	val_part=0;
	lien_part = document.getElementById('lien_actif_'+nom+'_part').checked;
	if(lien_part) val_part++;
	redirect_part = document.getElementById('redirect_actif_'+nom+'_part').checked;
	if(redirect_part) val_part++;

	if(avec_pro!='0') {
		val_pro=0;
		lien_pro = document.getElementById('lien_actif_'+nom+'_pro').checked;
		if(lien_pro) val_pro++;
		redirect_pro = document.getElementById('redirect_actif_'+nom+'_pro').checked;
		if(redirect_pro) val_pro++;
	}
	change_img(nom,avec_pro);
}

/**
 * retourne la valeur correpondante à la case cochée
 */
function chopperVal(nom,avec_pro){
	val_part=0;
	lien_part = document.getElementById('lien_actif_'+nom+'_part').checked;
	if(lien_part){
		var link_Fr = document.getElementById('link_'+nom+'_Fr').value;
		var link_En = document.getElementById('link_'+nom+'_En').value;
		var link_De = document.getElementById('link_'+nom+'_De').value;
		var link_Es = document.getElementById('link_'+nom+'_Es').value;
		var link_It = document.getElementById('link_'+nom+'_It').value;
		if(link_Fr || link_En || link_De || link_Es || link_It){
			val_part=1;
		}
		else{
			document.getElementById('lien_actif_'+nom+'_part').checked=false;
		}
	}
	else{
		if(document.getElementById('redirect_actif_'+nom+'_part')){
			redirect_part = document.getElementById('redirect_actif_'+nom+'_part').checked;
			if(redirect_part) val_part=2;
		}
	}

	if(avec_pro!='0') {
		val_pro=0;
		lien_pro = document.getElementById('lien_actif_'+nom+'_pro').checked;
		if(lien_pro){
			var link_Fr = document.getElementById('link_'+nom+'_Fr').value;
			var link_En = document.getElementById('link_'+nom+'_En').value;
			var link_De = document.getElementById('link_'+nom+'_De').value;
			var link_Es = document.getElementById('link_'+nom+'_Es').value;
			var link_It = document.getElementById('link_'+nom+'_It').value;
			if(link_Fr || link_En || link_De || link_Es || link_It){
				val_pro=1;
			}
			else{
				document.getElementById('lien_actif_'+nom+'_pro').checked=false;
			}
		}
		else{
			if(document.getElementById('redirect_actif_'+nom+'_pro')){
				redirect_pro = document.getElementById('redirect_actif_'+nom+'_pro').checked;
				if(redirect_pro) val_pro=2;
			}
		}
	}
	else{
		val_pro=-1;
	}
	var tab_return = Array();
	tab_return['pro'] = val_pro;
	tab_return['part'] = val_part;

	return tab_return;
}

function getVisibleWidth() {
	var width = 0;
	if( window.innerWidth ) {
		width = window.innerWidth;
	}
	else if( document.body && document.body.offsetWidth ) {
		width = document.body.offsetWidth;
	}
	return width;
}

function getVisibleHeight() {
	var height = 0;
	if( window.innerHeight ) {
		height = window.innerHeight;
	}
	else if( document.body && document.body.offsetHeight ) {
		height = document.body.offsetHeight;
	}
	return height;
}

function getViewportScrollX() {
	var scrollX = 0;
	if( document.documentElement && document.documentElement.scrollLeft ) {
	  scrollX = document.documentElement.scrollLeft;
	}
	else if( document.body && document.body.scrollLeft ) {
	  scrollX = document.body.scrollLeft;
	}
	else if( window.pageXOffset ) {
	  scrollX = window.pageXOffset;
	}
	else if( window.scrollX ) {
	  scrollX = window.scrollX;
	}
	return scrollX;
}

function getViewportScrollY() {
	var scrollY = 0;
	if( document.documentElement && document.documentElement.scrollTop ) {
	  scrollY = document.documentElement.scrollTop;
	}
	else if( document.body && document.body.scrollTop ) {
	  scrollY = document.body.scrollTop;
	}
	else if( window.pageYOffset ) {
	  scrollY = window.pageYOffset;
	}
	else if( window.scrollY ) {
	  scrollY = window.scrollY;
	}
	return scrollY;
}

function editerContact(moncontact){
	ContactWindow.detruire();
	moncontact.setMode('update');
	ContactWindow.setTitle(moncontact.getTitleBar()+'  '+moncontact.getDateLastUpdate());
	var test2=moncontact.afficherFormulaire();
	moncontact.setFenetre(ContactWindow);
	// on va positionner la fenêtre juste en dessous du bouton editer
	/*
	ContactWindow.positionX=getLeft(document.getElementById(moncontact.ID+'_note_edit'))-815;
	if(getTop(document.getElementById(moncontact.ID+'_note_edit'))+320>document.documentElement.scrollHeight){
		ContactWindow.positionY=document.documentElement.scrollHeight-320;
	}
	else{
		ContactWindow.positionY=getTop(document.getElementById(moncontact.ID+'_note_edit'))+30;
	}
	*/
	var win_left = (screen)?(screen.width - 500) / 2 : 0;
	var win_top = (screen)?((screen.height - 306) / 2 - 40 ): 0;
	var scrolly = document.documentElement.scrollTop;
	if(getVisibleWidth() >= 1280){
		ContactWindow.positionX = getViewportScrollX()+(getVisibleWidth()/3);
	}
	else{
		ContactWindow.positionX = getViewportScrollX()+(getVisibleWidth()/4);
	}
	ContactWindow.positionY = getViewportScrollY()+(getVisibleHeight()/4);

	//ContactWindow.largeur=moncontact.largeurFenetre || '848px';
	if(navigator.userAgent.search(/msie/i)!= -1) {
		ContactWindow.hauteur=285;
		ContactWindow.largeur=545;
	}
	else {
		ContactWindow.hauteur=323;
		ContactWindow.largeur=550;
	}
	ContactWindow.afficher();
	ContactWindow.addContent(test2);
	// pour ie6 il faut rafraichir le select on va utiliser une feinte pourrave ...
	var feinte=document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').options.length;
	document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').options[feinte]=new Option('','',false,false);
	document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').options.removeChild(document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').options[feinte]);
	var feinte=document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoSelected').options.length;
	document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoSelected').options[feinte]=new Option('','',false,false);
	document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoSelected').options.removeChild(document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoSelected').options[feinte]);
	//document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').setAttribute('multiple','true');
	//document.getElementById('Contact_'+moncontact.ID+'_ZoneGeoAll').multiple=true;
}
function editerContactPrincipal(moncontact){
	ContactWindow.detruire();
	moncontact.setMode('update');
	ContactWindow.setTitle(moncontact.getTitleBar()+'  '+moncontact.getDateLastUpdate());
	var test2=moncontact.afficherFormulaire();
	moncontact.setFenetre(ContactWindow);
	var x = getLeft(document.getElementById(moncontact.ID+'_note_edit'));
	var y = getTop(document.getElementById(moncontact.ID+'_note_edit'));
	var scrolly = document.documentElement.scrollHeight;
	if(getVisibleWidth() >= 1280){
		ContactWindow.positionX = getViewportScrollX()+(getVisibleWidth()/3);
	}
	else{
		ContactWindow.positionX = getViewportScrollX()+(getVisibleWidth()/4);
	}
	ContactWindow.positionY = getViewportScrollY()+(getVisibleHeight()/4);

	if(navigator.userAgent.search(/msie/i)!= -1) {
		ContactWindow.hauteur=200;
		ContactWindow.largeur=550;
	} else {
		ContactWindow.hauteur=210;
		ContactWindow.largeur=550;
	}
	ContactWindow.afficher();
	ContactWindow.addContent(test2);
	moncontact.initCheck();
}


/**
 * Permet de charger un array dans un select qui va créér les options et éventuellement sélectionner la bonne
 * @param {Object} leselect
 * @param {Object} idoptsel
 */
function loadSelect(leselect,learray,idoptsel){
	var longueur=learray.length;
	var elemsel=0;
	for(var i=0;i<longueur;i++){
		var long1=leselect.options.length;
		if(learray[i][0]==idoptsel){
			leselect.options[long1]=new Option(learray[i][1],learray[i][0],false, true);
			elemsel=long1;
		}
		else{
			leselect.options[long1]=new Option(learray[i][1],learray[i][0],false, false);
		}
	}
	// pour ie6 :
	try{
		leselect.options[elemsel].selected=true;
	}
	catch(e){

	}
}
/**
 * Transfert les éléments d'une liste sélectionnés vers une autre
 * @param {Object} idzonedepart
 * @param {Object} idzonearrive
 */
function transfert(idzonedepart,idzonearrive){
	destList = document.getElementById(idzonearrive);
	srcList = document.getElementById(idzonedepart);
	var len = destList.length;
	for(var i = 0; i < srcList.length; i++) {
		if ((srcList.options[i] != null) && (srcList.options[i].selected) && (srcList.options[i].value!='')) {
			var found = false;
			for(var count = 0; count < len; count++) {
				if (destList.options[count] != null) {
					if (srcList.options[i].value == destList.options[count].value) {
						found = true;
						break;
					}
				}
			}
			if (found != true) {
				t = srcList.options[i].text;
				v = srcList.options[i].value;
				destList.options[len] = new Option(t,v);
				len++;
			}
			srcList.removeChild(srcList.options[i]);
			i-=1;
		}
	}
}
/**
 * Fait la différence entre deux tableaux (tab1-tab2)
 * @param {Object} tab1
 * @param {Object} tab2
 */
function diffPays(tab1,tab2){
	longueur1=tab1.length;
	longueur2=tab2.length;
	j=0;
	result=new Array();
	for (var i=0;i<longueur1;i++){
		chercher=true;
		k=0;
		while(k<longueur2 && chercher){
			if(tab1[i][0]==tab2[k][0]){
				chercher=false;
			}
			k++;
		}
		if(chercher){
			result[j]=new Array(tab1[i][0],tab1[i][1]);
			j++;
		}
	}
	return result;
}
/**
 *  met à jour la preview du numéro de téléphone
 */
function majTel2(localisation,leinput){
	var longueur=tableauPays.length;
	var i=0;
	var continuer=true;
	var prefixe="";
	var montel="";
	while(i<longueur && continuer){
		if(tableauPays[i][0]==localisation && localisation!=""){
			prefixe=tableauPays[i][2];
			continuer=false;
		}
		i++;
	}
	if(prefixe!="352" && prefixe!="39" && prefixe!="1" && prefixe!="34" && prefixe!="45"){
		montel="+"+prefixe+" (0) ";
	}
	else{
		montel="+"+prefixe+" ";
	}
	leinput.value=montel;
}
/**
 * Charge la liste de tous les pays dans un select
 */
function loadFullPays(idselect,idpays){
	var longueur=tableauPays.length;
	var monselect=document.getElementById(idselect);
	for(var i=0;i<longueur;i++){
		if(tableauPays[i][0]==idpays){
			monselect.options[monselect.options.length]=new Option(tableauPays[i][1],tableauPays[i][0],false, true);
		}
		else{
			monselect.options[monselect.options.length]=new Option(tableauPays[i][1],tableauPays[i][0],false, false);
		}
	}
}
/**
 * Permet de faire un savant calcul pour avoir un overflow sur x ligne
 */
function calculerOverflowTBody(x){
	x=x+2;
	var docwithtr=document.getElementById('editContact');
	var mestr=docwithtr.getElementsByTagName('tr');
	var tottr=mestr.length;
	var hauteurtbody=0;
	if(tottr>x){
		for (var i=0;i<x;i++){
			hauteurtbody+=mestr[i].offsetHeight;
		}
		document.getElementById('EditScrollFeinte').style.height=hauteurtbody+'px';
		document.getElementById('EditScrollFeinte').style.overflowX='hidden';
		document.getElementById('EditScrollFeinte').style.overflow='auto';
	}
	if(tottr>0){
		var mestd2=mestr[1].getElementsByTagName('td');
		if(mestd2.length>0){
			// pour que les colonnes soient ajustées
			document.getElementById('vrai_td_zone').style.width=mestd2[0].offsetWidth+'px';
			//document.getElementById('vrai_td_tel').style.width=mestr[0].offsetWidth-mestd2[0].offsetWidth-mestd2[1].offsetWidth-mestd2[2].offsetWidth+'px';
		}
	}
}
// cette fonction pourrave ne sert qu'à insérer un tr de merde
function insereTRinfo(texte){
		var matable=document.getElementById("editContact");
		var montr=document.createElement('tr');
		montr.className='trPasClair';
		var montd=document.createElement('td');
		montd.colSpan=6;
		montd.style.fontStyle="italic";
		montd.style.marginBottom="0px";
		montd.style.paddingBottom="2px";
		montd.style.marginTop="0px";
		montd.style.paddingTop="0px";
		montd.style.textAlign="center";
		var texte2=document.createTextNode(texte);
		montd.appendChild(texte2);
		montr.appendChild(montd);
		matable.appendChild(montr);
}
