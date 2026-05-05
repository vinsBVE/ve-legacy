/**
 * Une classe en javascript qui permet de faire quelques opérations sur un contact
 *
 */
var ContactPrincipal=function(){
	// Nom du contact
	this.Nom='';
	// Prénom du contact principal
	this.Prenom='';
	// Intitulé du contact Principal
	this.Intitule='';
	// adresse email du contact
	this.Email='';
	// Localisation du contact
	this.Localisation=0;
	// Telephone du contact
	this.Telephone='';
	// telephone entier du contact
	this.FullTelephone='';
	// ID du contact
	this.ID=null;
	//le monsieur/madame
	this.MrMme=320;
	// Est ce que la case de reroutage est cochée ou pas
	this.ReroutCopie=false;
	// grace au système di, avoir le chemin d'une image n'est pas chose aisée pour pas dire super chiant.
	this.lechemindesimages;
	//liste des zone géos => un array d'array(id,nom)
	this.zoneGeo=new Array();
	this.idsoc=null;
	this.pass=null;
	this.selectLangues=new Array();
	this.mode='';
	// la fenetre dans laquelle est affichée le formulaire
	this.mafenetre;
	// s est une variable globale représentant l'id de la société (doit être initialisée sur la page)
	this.RefSociete=s;
	// ça dit si la société est dégradée ou pas => comme ça on sait quand balancer la popup degradé
	this.socDegradee=false;
	// la série de texte pour l'internationalisation
	this.labelnom='Nom : ';
	this.labelprenom='Prénom : ';
	this.labelemail='Email : ';
	this.labellangue='Langage : ';
	this.labelemailformat='Format du mail : ';
	this.labelpays='Pays : ';
	this.labeltel='Telephone : ';
	this.labelreroutcopie='Je souhaite être mis en copie de toutes les demandes reroutées par pays';
	this.labeltitle1='';
	this.labeltitle2='';
	this.altedit='Editer ce contact : ';
	this.txtbtnsave='Enregistrer';
	this.DateLastUpdate='';
	this.TitleBar='';
};
/**
 * Permet de lancer l'ajax qui va mettre à jour le contact principal
 */
ContactPrincipal.prototype.save=function(){
	xmlhttp=create_xmlhttp();
	xmlhttp.open('POST','saveContactPrincipal.ajax.php',true);
	var current=this;
	xmlhttp.onreadystatechange=function(){
		if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
			cacherWaiting();
			// traitement du retour en XML
			var reterror=xmlhttp.responseXML;
			var idnode=reterror.getElementsByTagName('errormsg');
			if(idnode[0].hasChildNodes()==true ){
				alert(idnode[0].childNodes[0].data);
				// on va mettre en surbrillance rouge le champs méchant (bon en fait c'est soit le mail, soit le tel)
				//#ffcca6
				var nodemail=reterror.getElementsByTagName('Email');
				if(nodemail && nodemail.length>0){
					isvalide=nodemail[0].getAttribute('isvalid');
					if(isvalide!="true"){
						document.getElementById('Contact_'+current.ID+'_Email').style.backgroundColor='#ffcca6';
					}
				}
			}
			else{
				// On recalcule l'intitulé qu'on choppe du XML
				var nodeNom = reterror.getElementsByTagName('Intitule');
				if (nodeNom && nodeNom.length > 0 ) {
					current.Intitule=decodeURI(nodeNom[0].getAttribute('value'));
				}
				current.majTR();
				current.mafenetre.detruire();
			}
		}
	};
	var ReroutCopie=1;
	if (this.ReroutCopie) {
		ReroutCopie = 1;
	}
	else {
		ReroutCopie = 0;
	}
	// tout ce dont on a besoin pour enregistrer le contact :
	var data="FormatMail="+this.FormatMail+"&RefSociete="+this.RefSociete+"&ReroutCopie="+ReroutCopie+"&MrMme="+this.MrMme+"&Nom="+this.Nom+"&Prenom="+this.Prenom+"&Telephone="+this.Telephone+"&Email="+this.Email+"&Localisation="+this.Localisation+"&Langue="+this.Langue+"&s="+s+"&w="+w;
	xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	xmlhttp.send(encodeURI(data));
};
/**
 * Permet d'ajouter une ligne sur le tableau d'affichage des contacts
 * On va rajouter la ligne au tbody ayant pour id "editContact"
 */
ContactPrincipal.prototype.addTR=function(){
	var montr=document.createElement('tr');
	montr.id="Cont_"+this.ID;
	montr.className='trPasClair';
	montr.target=this;
	montr.onmouseover=function(){
		this.className='trPasClairOver';
	};
	montr.onmouseout=function(){
		this.className='trPasClair';
	};
	var tdpays=document.createElement('td');
	for(var i=0;i<this.zoneGeo.length;i++){
		var texte=document.createTextNode(this.zoneGeo[i][1]);
		tdpays.appendChild(texte);
		var espace=document.createElement('BR');
		tdpays.appendChild(espace);
	}
	tdpays.target=this;
	tdpays.onclick=function(){
		if(droit == 'client' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContactPrincipal(this.target);
		}
	};
	tdpays.style.borderBottom="0px";
	montr.appendChild(tdpays);
	var tdnom=document.createElement('td');
	texte=document.createTextNode(this.Intitule);
	tdnom.appendChild(texte);
	tdnom.target=this;
	tdnom.onclick=function(){
		if(droit == 'client' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContactPrincipal(this.target);
		}
	};
	tdnom.style.width='200px';
	tdnom.style.borderBottom="0px";
	montr.appendChild(tdnom);
	var tdmail=document.createElement('td');
	// traitement spécial pour le mail, il va falloir le découper si on a plusieurs mails séparés par des ; ou des ,
	var tabmail=this.Email.split(';');
	if(tabmail.length==1){
		tabmail=this.Email.split(',');
	}
	for (var i=0;i<tabmail.length;i++){
		var texte=document.createTextNode(tabmail[i]);
		tdmail.appendChild(texte);
		var espace=document.createElement('BR');
		tdmail.appendChild(espace);
	}

	tdmail.target=this;
	tdmail.onclick=function(){
		if(droit == 'client' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContactPrincipal(this.target);
		}
	};
	tdmail.style.width='200px';
	tdmail.style.borderBottom="0px";
	montr.appendChild(tdmail);

	var tdedition=document.createElement('td');
	tdedition.style.width="60px";
	// l'image avec le symbole d'édition
	var imgedit=document.createElement('img');
	imgedit.id=this.ID+'_note_edit';
	imgedit.src=this.lechemindesimages+'note_edit.png';
	imgedit.alt=this.altedit;
	imgedit.style.width='26px';
	imgedit.style.height='26px';
	imgedit.style.display='inline';
	imgedit.style.cursor='pointer';
	imgedit.target=this;
	imgedit.onclick=function(){
		if(droit == 'client' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContactPrincipal(this.target);
		}
	};
	tdedition.appendChild(imgedit);
	tdedition.style.borderBottom="0px";
	montr.appendChild(tdedition);
	document.getElementById('editContact').appendChild(montr);
	// another TR to add the checkbox =========================================================================
	var checkTR=document.createElement('tr');
	checkTR.className = 'trPasClair';
	document.getElementById('editContact').appendChild(checkTR);
	var checkTD = document.createElement('td');
	checkTD.colSpan = montr.childNodes.length;
	var checkBox = document.createElement('INPUT');
	checkBox.id = 'Contact_'+this.ID+'_ReroutCopie2';
	checkBox.type = 'checkbox';
	checkBox.value='1';
	checkBox.style.verticalAlign = 'middle';
	checkTD.style.border = '0px';
	checkTD.appendChild(checkBox);
	var label = document.createElement('LABEL');
	label.setAttribute('for', 'Contact_'+this.ID+'_ReroutCopie2');
	label.appendChild(document.createTextNode(this.labelreroutcopie));
	checkBox.checked = this.ReroutCopie; // IE needs this to be placed here :/
	checkBox.target = this;
	checkBox.onclick = function(){
		editerContactPrincipal(this.target);
		document.getElementById('Contact_'+this.target.ID+'_ReroutCopie').checked = this.checked;
		saveContact(this.target)
	}
	checkTD.appendChild(label);
	checkTR.appendChild(checkTD);
	calculerOverflowTBody(9);
};
/**
 * Permet de mettre à jour une ligne sur le tableau d'affichage des contacts
 * On va rajouter la ligne au tbody ayant pour id "editContact"
 */
ContactPrincipal.prototype.majTR=function(){
	//on vide le TR et on recréé les TD dedans
	letr=document.getElementById("Cont_"+this.ID);
	while( letr.firstChild ) {
    	letr.removeChild( letr.firstChild );
	}
	var tdpays=document.createElement('td');
	for(var i=0;i<this.zoneGeo.length;i++){
		var texte=document.createTextNode(this.zoneGeo[i][1]);
		tdpays.appendChild(texte);
		var espace=document.createElement('BR');
		tdpays.appendChild(espace);
	}
	tdpays.target=this;
	tdpays.style.borderBottom="0px";
	tdpays.onclick=function(){
		editerContactPrincipal(this.target);
	};
	letr.appendChild(tdpays);
	var tdnom=document.createElement('td');
	texte=document.createTextNode(this.Intitule);
	tdnom.appendChild(texte);
	tdnom.target=this;
	tdnom.onclick=function(){
		editerContactPrincipal(this.target);
	};
	tdnom.style.borderBottom="0px";
	letr.appendChild(tdnom);
	var tdmail=document.createElement('td');
	// traitement spécial pour le mail, il va falloir le découper si on a plusieurs mails séparés par des ; ou des ,
	var tabmail=this.Email.split(';');
	if(tabmail.length==1){
		tabmail=this.Email.split(',');
	}
	for (var i=0;i<tabmail.length;i++){
		var texte=document.createTextNode(tabmail[i]);
		tdmail.appendChild(texte);
		var espace=document.createElement('BR');
		tdmail.appendChild(espace);
	}

	tdmail.target=this;
	tdmail.onclick=function(){
		editerContactPrincipal(this.target);
	};
	tdmail.style.borderBottom="0px";
	letr.appendChild(tdmail);

	var tdedition=document.createElement('td');
	tdedition.style.width="60px";
	// l'image avec le symbole d'édition
	var imgedit=document.createElement('img');
	imgedit.id=this.ID+'_note_edit';
	imgedit.src=this.lechemindesimages+'note_edit.png';
	imgedit.alt=this.altedit;
	imgedit.style.width='26px';
	imgedit.style.height='26px';
	imgedit.style.display='inline';
	imgedit.style.cursor='pointer';
	imgedit.target=this;
	imgedit.onclick=function(){
		editerContactPrincipal(this.target);
	};
	tdedition.style.borderBottom="0px";
	tdedition.appendChild(imgedit);
	letr.appendChild(tdedition);
	calculerOverflowTBody(9);
};
/**
 * Permet d'initialiser le contact grâce à un fichier XML fournit par la classe Contact PHP
 */
ContactPrincipal.prototype.initFromXML=function(xmlfile){

};
/**
 * Permet d'initialiser l'ID du contact grâce à un fichier XML fournit par la classe Contact PHP
 * ça sert surtout à la création d'un nouveau contact pour pouvoir créer le TR qui va bien
 */
ContactPrincipal.prototype.initIDFromXML=function(xmlfile){
	var idnode=xmlfile.getElementsByTagName('ID');
	this.ID=idnode[0].getAttribute('value');
};
/**
 * Permet d'initialiser le contact directement en lui filant les attributs en paramètre
 */
ContactPrincipal.prototype.init=function(reroutcopy,mrmme,intitule,nom,prenom,email,langue,formatmail,refsociete,localisation,telephone,fulltelephone,id,zonegeo,socdegradee,title,date){
	this.ID=id;
	this.ReroutCopie=reroutcopy;
	this.Telephone=telephone;
	this.FullTelephone=fulltelephone;
	this.Localisation=localisation;
	this.Email=email;
	this.Nom=nom;
	this.MrMme=mrmme;
	this.Intitule=intitule;
	this.Prenom=prenom;
	this.Langue=langue;
	this.zoneGeo=zonegeo;
	this.FormatMail=formatmail;
	this.RefSociete=refsociete;
	this.isDegradee=socdegradee;
	this.socDegradee=socdegradee;
	this.TitleBar = title;
	this.DateLastUpdate=date;
};
/**
 * Permet d'initialiser le contact directement en lui filant les attributs en paramètre
 */
ContactPrincipal.prototype.initLabel=function(labelnom,labelprenom,labelmail,labellangue,labelemailformat,labelpays,labeltel,altedit,txtbtnsave,labelreroutcopie,labeltitle1,labeltitle2){
	this.labelnom=labelnom;
	this.labelprenom=labelprenom;
	this.labelemail=labelmail;
	this.labellangue=labellangue;
	this.labelemailformat=labelemailformat;
	this.labelpays=labelpays;
	this.labeltel=labeltel;
	this.altedit=altedit;
	this.txtbtnsave=txtbtnsave;
	this.labelreroutcopie=labelreroutcopie;
	this.labeltitle1=labeltitle1;
	this.labeltitle2=labeltitle2;
};
ContactPrincipal.prototype.setCheminDesImages=function(chemin){
	this.lechemindesimages=chemin;
};
ContactPrincipal.prototype.setlisteLangues=function(meslangues){
	this.selectLangues=meslangues;
};
ContactPrincipal.prototype.setMode=function(mode){
	this.mode=mode;
};
ContactPrincipal.prototype.setFenetre=function(fenetre){
	this.mafenetre=fenetre;
};
ContactPrincipal.prototype.initCheck=function(){
	document.getElementById('Contact_'+this.ID+'_ReroutCopie').checked=this.ReroutCopie;

};
ContactPrincipal.prototype.getDateLastUpdate=function(){
	return this.DateLastUpdate;
};
ContactPrincipal.prototype.getTitleBar=function(){
	return this.TitleBar;
};
/**
 * Permet d'afficher un formulaire d'édition du contact
 */
ContactPrincipal.prototype.afficherFormulaire=function(){
	var divResult=document.createElement('DIV');
	divResult.className='DynContactBox';
	divResult.id='Contact_'+this.ID;

	var divgauche=document.createElement('DIV');
	divgauche.style.height='185px';
	divgauche.style.width='550px';

	var fieldsetgauche=document.createElement('FIELDSET');
	fieldsetgauche.style.width='542px';
	fieldsetgauche.style.height='185px';

	var divfieldgauche=document.createElement('DIV');
	divfieldgauche.style.textAlign='right';
	divfieldgauche.style.lineHeight='30px';
	divfieldgauche.style.width='428px';
	divfieldgauche.style.marginTop='4px';
	divfieldgauche.style.marginBottom='4px';
	divfieldgauche.style.marginLeft='57px';


	var divtitle=document.createElement('DIV');
	divtitle.style.textAlign='center';
	divtitle.style.width='428px';
    var texte = document.createTextNode(this.labeltitle1);
    divtitle.appendChild(texte);
	var espace=document.createElement('BR');
	divtitle.appendChild(espace);
	divfieldgauche.appendChild(divtitle);



	// mrmme
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_MrMme';
	moninput.style.marginRight='3px';
	loadSelect(moninput,tabMrMme,this.MrMme)
	divfieldgauche.appendChild(moninput);


	// 1er champs (prénom)
	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_Prenom');
    var texte = document.createTextNode(this.labelprenom);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_Prenom';
	moninput.type='text';
	moninput.value=this.Prenom;
	moninput.onclick=function(){
		selectInput(this);
	};
	moninput.onblur=function(){
		blurInput(this);
	};
	moninput.style.width='260px';
	divfieldgauche.appendChild(moninput);
	var espace=document.createElement('BR');
	divfieldgauche.appendChild(espace);

	// 2ème champs (nom)
	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_Nom');
    var texte = document.createTextNode(this.labelnom);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_Nom';
	moninput.type='text';
	moninput.value=this.Nom;
	moninput.onclick=function(){
		selectInput(this);
	};
	moninput.onblur=function(){
		blurInput(this);
	};
	moninput.style.width='260px';
	divfieldgauche.appendChild(moninput);
	var espace=document.createElement('BR');
	divfieldgauche.appendChild(espace);

	// 2ème champs (email)
	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_Email');
    var texte = document.createTextNode(this.labelemail);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_Email';
	moninput.type='text';
	moninput.value=this.Email;
	moninput.onclick=function(){
		selectInput(this);
	};
	moninput.onblur=function(){
		blurInput(this);
	};
	moninput.style.width='260px';
	divfieldgauche.appendChild(moninput);
	var espace=document.createElement('BR');
	divfieldgauche.appendChild(espace);

	// 3ème champs (Sélection du langage)
	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_Langue');
    var texte = document.createTextNode(this.labellangue);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_Langue';
	loadSelect(moninput,this.selectLangues,this.Langue);
	divfieldgauche.appendChild(moninput);

	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_FormatMail');
    var texte = document.createTextNode(this.labelemailformat);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_FormatMail';
	loadSelect(moninput,tabFormatMail,this.FormatMail)
	divfieldgauche.appendChild(moninput);
	var espace=document.createElement('BR');
	divfieldgauche.appendChild(espace);
	// on imbrique tous nos éléments dans le bon ordre
	// la case a cocher et son label :

	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_ReroutCopie';
	moninput.type='checkbox';
	moninput.value='1';
	moninput.style.border='0px';
	divfieldgauche.appendChild(moninput);

	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_ReroutCopie');
    var texte = document.createTextNode(this.labelreroutcopie);
    monlabel.appendChild(texte);
	divfieldgauche.appendChild(monlabel);

    fieldsetgauche.appendChild(divfieldgauche);
	divgauche.appendChild(fieldsetgauche);
    divResult.appendChild(divgauche);

	// le bouton d'enregistrement
	var divzonesave=document.createElement('DIV');
	divzonesave.className='ZoneSave';

	var btnSave=document.createElement('BUTTON');
	btnSave.target=this;
	btnSave.onclick=function(){
		saveContact(this.target);
	};
	var imgSave=document.createElement('IMG');
	imgSave.src=this.lechemindesimages+'ok.png';
	imgSave.style.marginRight='15px';
	btnSave.appendChild(imgSave);

	var spanSave=document.createElement('SPAN');
	spanSave.style.verticalAlign='middle';
    var texte = document.createTextNode(this.txtbtnsave);
    spanSave.appendChild(texte);
	btnSave.appendChild(spanSave);
	divzonesave.appendChild(btnSave);
	divResult.appendChild(divzonesave);
	return divResult;
};
function saveContact(target){
	afficherWaiting('Contact_'+target.ID);
	target.Email=document.getElementById('Contact_'+target.ID+'_Email').value;
	target.Prenom=document.getElementById('Contact_'+target.ID+'_Prenom').value;
	target.Nom=document.getElementById('Contact_'+target.ID+'_Nom').value;
	target.MrMme=document.getElementById('Contact_'+target.ID+'_MrMme').value;
	target.Langue=document.getElementById('Contact_'+target.ID+'_Langue').value;
	if(document.getElementById('Contact_'+target.ID+'_ReroutCopie').checked){
		target.ReroutCopie = true;
		document.getElementById('Contact_'+target.ID+'_ReroutCopie2').checked = true;
	}
	else{
		target.ReroutCopie = false;
		document.getElementById('Contact_'+target.ID+'_ReroutCopie2').checked = false;
	}
	target.FormatMail=document.getElementById('Contact_'+target.ID+'_FormatMail').value;
	if(target.mode=='update'){
		target.save();
	}
	else{
		cacherWaiting();
		alert('fatal error');
	}
}
