/**
 * Une classe en javascript qui permet de faire quelques opérations sur un contact
 *
 */
var Contact=function(){
	// Nom du contact
	this.Nom='';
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
	// grace au système di, avoir le chemin d'une image n'est pas chose aisée pour pas dire super chiant.
	this.lechemindesimages;
	//liste des zone géos => un array d'array(id,nom)
	this.zoneGeo=new Array();
	//sauvegarde des zones géos au moment de l'enregistrement
	this.oldzoneGeo=new Array();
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
	this.labelemail='Email : ';
	this.labellangue='Langage : ';
	this.labelemailformat='Format du mail : ';
	this.labelpays='Pays : ';
	this.labeltel='Telephone : ';
	this.altedit='Editer ce contact : ';
	this.altdel='Supprimer ce contact : ';
	this.txtbtnsave='Enregistrer';
	this.titleselect1='Sélectionnez';
	this.titleselect2='Zones définies';
	this.titlebtn1='Ajouter';
	this.titlebtn2='Supprimer';
	this.messsuppr='Etes vous sur de vouloir supprimer ce contact ?';
	this.labeltitle1='';
	this.labeltitle2='';
	this.TitleBar='';
	this.DateLastUpdate='';
};
// permet de gérer quand on appuie sur le boutons enregistrer contact
Contact.prototype.valider=function(){
	$('big'+this.id).src=this.lechemindesimages+"vide.gif";
	this.recouvreAvecWaiting2();
	this.mabigimage=new Image();
	this.mabigimage.src=this.genereUrl();
	this.mabigimage.target=this;
	if(this.mabigimage.complete){
		this.majImage3();
	}
	else{
		this.mabigimage.onload=this.majImage2;
	}
};
/**
 * Permet de créer une fenêtre associée au contact avec à l'intérieur le formulaire d'édition ou d'ajout
 */
Contact.prototype.creerFenetre=function(){

};
/**
 * Permet de générer le formulaire d'édition ou de création
 * Renvoit un div pouvant s'insérer n'importe ou
 */
Contact.prototype.creerFormulaire=function(action){

};
/**
 * Permet de lancer l'ajax qui va créer un nouveau contact
 */
Contact.prototype.create=function(){
	xmlhttp=create_xmlhttp();
	xmlhttp.open('POST','saveContact.ajax.php',true);
	var current=this;
	xmlhttp.onreadystatechange=function(){
		if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
			cacherWaiting();
			// traitement du retour en XML : si ça a foiré, il faut quand même prévenir et ne rien mettre à jour
			var reterror=xmlhttp.responseXML;
			var idnode=reterror.getElementsByTagName('errormsg');
			if (idnode[0].childNodes.length>0) {
				var msg = idnode[0].childNodes[0].data;
				if(droit == 'client' && msg == 'Erreur, Société dégradée') {
					popup_degrade();
				}
				else{
					alert(msg);
					// on va mettre en surbrillance rouge les champs méchant (bon en fait c'est soit le mail, soit le tel)
					//#ffcca6
					var nodemail = reterror.getElementsByTagName('Email');
					if (nodemail && nodemail.length > 0) {
						isvalide = nodemail[0].getAttribute('isvalid');
						if (isvalide != "true") {
							document.getElementById('Contact_' + current.ID + '_Email').style.backgroundColor = '#ffcca6';
						}
					}
				}
			}
			else {
				// il faut mettre à jour la liste des zonegeo disponibles
				// avant de détruire la fenêtre quand même ...
				// et aussi avant de changer l'ID du contact
				tableauZoneGeoDispo = new Array();
				var selection = document.getElementById('Contact_' + current.ID + '_ZoneGeoAll').options;
				for (i = 0; i < selection.length; i++) {
					tableauZoneGeoDispo[i] = new Array(selection[i].value, selection[i].text);
				}
				// dans le cas d'un nom vide, il y a un nom par défaut envoyé dans le XML => on le récuppère pour l'affichage !
				var nodeNom = reterror.getElementsByTagName('Nom');
				if (nodeNom && nodeNom.length > 0 ) {
					current.Nom=decodeURI(nodeNom[0].getAttribute('value'));
				}
				current.initIDFromXML(xmlhttp.responseXML);
				current.addTR();
				current.mafenetre.detruire();
			}
		}
	};
	// tout ce dont on a besoin pour enregistrer le contact :
	// construction d'une chaine spéciale pour les zones geos :
	var chaine="";
	for (var i = 0; i < this.zoneGeo.length; i++) {
		chaine+="leszones[]="+this.zoneGeo[i][0]+"§"+this.zoneGeo[i][1]+"&";
	}
	this.Nom = this.Nom.replace(/[^\s]+@[^\s]+\.[^\s]+/g, '').replace(/[<>&%@]/g, ''); 	//CAT20091116 Ticket #4253
	document.getElementById('Contact_' + current.ID + '_Nom').value = this.Nom;			//CAT20091116 Ticket #4253
	var data="action=add&ID="+this.ID+"&FormatMail="+this.FormatMail+"&RefSociete="+this.RefSociete+"&Nom="+this.Nom+"&Email="+this.Email+"&Langue="+this.Langue+"&Localisation="+this.Localisation+"&Telephone="+this.Telephone+"&s="+s+"&w="+w+"&droit="+droit+"&"+chaine;
	xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	xmlhttp.send(encodeURI(data));
};
/**
 * Permet de lancer l'ajax qui va mettre à jour un contact existant
 */
Contact.prototype.save=function(){
	xmlhttp=create_xmlhttp();
	xmlhttp.open('POST','saveContact.ajax.php',true);
	var current=this;
	xmlhttp.onreadystatechange=function(){
		if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
			cacherWaiting();
			// traitement du retour en XML
			var reterror=xmlhttp.responseXML;
			var idnode=reterror.getElementsByTagName('errormsg');
			if(idnode[0].hasChildNodes()==true ){
				var msg = idnode[0].childNodes[0].data;
				if(droit == 'client' && msg == 'Erreur, Société dégradée') {
					popup_degrade();
				}
				else{
					alert(msg);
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
			}
			else{
				// dans le cas d'un nom vide, il y a un nom par défaut envoyé dans le XML => on le récuppère pour l'affichage !
				var nodeNom = reterror.getElementsByTagName('Nom');
				if (nodeNom && nodeNom.length > 0 ) {
					current.Nom=decodeURI(nodeNom[0].getAttribute('value'));
				}
				current.majTR();
				// il faut mettre à jour la liste des zonegeo disponibles
				// avant de détruire la fenêtre quand même ...
				tableauZoneGeoDispo=new Array();
				var selection=document.getElementById('Contact_'+current.ID+'_ZoneGeoAll').options;
				for (i=0;i<selection.length;i++){
					tableauZoneGeoDispo[i]=new Array(selection[i].value,selection[i].text);
				}
				current.mafenetre.detruire();
			}
		}
	};
	// tout ce dont on a besoin pour enregistrer le contact :
	// construction d'une chaine spéciale pour les zones geos :
	var chaine="";
	for (var i = 0; i < this.zoneGeo.length; i++) {
		chaine+="leszones[]="+this.zoneGeo[i][0]+"§"+this.zoneGeo[i][1]+"&";
	}
	this.Nom = this.Nom.replace(/[^\s]+@[^\s]+\.[^\s]+/g, '').replace(/[<>&%@]/g, ''); 	//CAT20091116 Ticket #4253
	document.getElementById('Contact_' + current.ID + '_Nom').value = this.Nom;			//CAT20091116 Ticket #4253
	var data="action=update&ID="+this.ID+"&FormatMail="+this.FormatMail+"&RefSociete="+this.RefSociete+"&Nom="+this.Nom+"&Email="+this.Email+"&Langue="+this.Langue+"&Localisation="+this.Localisation+"&Telephone="+this.Telephone+"&s="+s+"&w="+w+"&droit="+droit+"&"+chaine;
	xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	xmlhttp.send(encodeURI(data));
};
/**
 * Permet de lancer l'ajax qui va supprimer le contact
 */
Contact.prototype.del=function(){
	if(confirm(this.messsuppr)){
		xmlhttp=create_xmlhttp();
		afficherWaiting('EditScrollFeinte');
		xmlhttp.open('POST','saveContact.ajax.php',true);
		var current=this;
		xmlhttp.onreadystatechange=function(){
				if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
					cacherWaiting();
					// traitement du retour en XML
					var reterror=xmlhttp.responseXML
					var idnode=reterror.getElementsByTagName('errormsg');
					if (idnode[0].hasChildNodes==true) {
						var msg = idnode[0].childNodes[0].data;
						if(droit == 'client' && msg == 'Erreur, Société dégradée') {
							popup_degrade();
						}
						else{
							alert(msg);
						}
					}
					else {
						current.delTR();
						// faut penser à mettre à jour la liste des zones geos dispo => on supprime le contact => les zones geos sont de nouveaux dispos
						for (var i = 0; i < current.zoneGeo.length; i++) {
							tableauZoneGeoDispo.push(new Array(current.zoneGeo[i][0], current.zoneGeo[i][1]));
						}
					}
				}
				else{
					afficherWaiting('EditScrollFeinte');
				}
			};
		// tout ce dont on a besoin pour enregistrer le contact :
		// construction d'une chaine spéciale pour les zones geos :
		var chaine="";
		for (var i = 0; i < this.zoneGeo.length; i++) {
			chaine+="leszones[]="+this.zoneGeo[i][0]+"§"+this.zoneGeo[i][1]+"&";
		}
		var data="action=delete&ID="+this.ID+"&FormatMail="+this.FormatMail+"&RefSociete="+this.RefSociete+"&Nom="+this.Nom+"&Email="+this.Email+"&Langue="+this.Langue+"&Localisation="+this.Localisation+"&Telephone="+this.Telephone+"&s="+s+"&w="+w+"&droit="+droit+"&"+chaine;
		xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded; charset=UTF-8');
		xmlhttp.send(encodeURI(data));
	}
};
/**
 * Permet d'ajouter une ligne sur le tableau d'affichage des contacts
 * On va rajouter la ligne au tbody ayant pour id "editContact"
 */
Contact.prototype.addTR=function(){
	var montr=document.createElement('tr');
	montr.id="Cont_"+this.ID;
	montr.className='trClair';
	montr.target=this;
	montr.onmouseover=function(){
		this.className='trClairOver';
	};
	montr.onmouseout=function(){
		this.className='trClair';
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
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContact(this.target);
		}
	};
	montr.appendChild(tdpays);
	var tdnom=document.createElement('td');
	texte=document.createTextNode(this.Nom);
	tdnom.appendChild(texte);
	tdnom.target=this;
	tdnom.onclick=function(){
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContact(this.target);
		}
	};
	tdnom.style.width='200px';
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
	//var texte=document.createTextNode(this.Email);
	//tdmail.appendChild(texte);
	tdmail.target=this;
	tdmail.onclick=function(){
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContact(this.target);
		}
	};
	tdmail.style.width='200px';
	montr.appendChild(tdmail);
	/*
	var tdtelephone=document.createElement('td');
	texte=document.createTextNode(this.FullTelephone);
	tdtelephone.appendChild(texte);
	tdtelephone.target=this;
	tdtelephone.onclick=function(){
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContact(this.target);
		}
	};
	montr.appendChild(tdtelephone);
	*/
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
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			editerContact(this.target);
		}
	};
	tdedition.appendChild(imgedit);
	// l'image avec le symbole de suppression
	var imgedit=document.createElement('img');
	imgedit.src=this.lechemindesimages+'delcontact.png';
	imgedit.alt=this.altdel;
	imgedit.style.width='26px';
	imgedit.style.height='26px';
	imgedit.style.display='inline';
	imgedit.style.cursor='pointer';
	imgedit.target=this;
	imgedit.onclick=function(){
		if(droit!='commercial' && this.target.socDegradee){
			popup_degrade();
		}
		else{
			this.target.del();
		}
	};
	tdedition.appendChild(imgedit);
	montr.appendChild(tdedition);
	document.getElementById('editContact').appendChild(montr);
	calculerOverflowTBody(9);
};
/**
 * Permet de mettre à jour une ligne sur le tableau d'affichage des contacts
 * On va rajouter la ligne au tbody ayant pour id "editContact"
 */
Contact.prototype.majTR=function(){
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
	tdpays.onclick=function(){
		editerContact(this.target);
	};
	letr.appendChild(tdpays);
	var tdnom=document.createElement('td');
	texte=document.createTextNode(this.Nom);
	tdnom.appendChild(texte);
	tdnom.target=this;
	tdnom.onclick=function(){
		editerContact(this.target);
	};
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
	//var texte=document.createTextNode(this.Email);
	//tdmail.appendChild(texte);
	tdmail.target=this;
	tdmail.onclick=function(){
		editerContact(this.target);
	};
	letr.appendChild(tdmail);
	/*
	var tdtelephone=document.createElement('td');
	texte=document.createTextNode(this.FullTelephone);
	tdtelephone.appendChild(texte);
	tdtelephone.target=this;
	tdtelephone.onclick=function(){
		editerContact(this.target);
	};
	letr.appendChild(tdtelephone);
	*/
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
		editerContact(this.target);
	};
	tdedition.appendChild(imgedit);
	// l'image avec le symbole de suppression
	var imgedit=document.createElement('img');
	imgedit.src=this.lechemindesimages+'delcontact.png';
	imgedit.alt=this.altdel;
	imgedit.style.width='26px';
	imgedit.style.height='26px';
	imgedit.style.display='inline';
	imgedit.style.cursor='pointer';
	imgedit.target=this;
	imgedit.onclick=function(){
		this.target.del();
	};
	tdedition.appendChild(imgedit);
	letr.appendChild(tdedition);
	calculerOverflowTBody(9);
};
/**
 * Permet de supprimer une ligne sur le tableau d'affichage
 * Chaque ligne à un ID de la forme "Cont_"+ID
 */
Contact.prototype.delTR=function(){
	try{
		document.getElementById('Cont_'+this.ID).parentNode.removeChild(document.getElementById('Cont_'+this.ID));
		calculerOverflowTBody(9);
	}
	catch(e){
		//alert(e.message);
		var mess_error=e.message;
	}
};
/**
 * Permet d'initialiser le contact grâce à un fichier XML fournit par la classe Contact PHP
 */
Contact.prototype.initFromXML=function(xmlfile){

};
/**
 * Permet d'initialiser l'ID du contact grâce à un fichier XML fournit par la classe Contact PHP
 * ça sert surtout à la création d'un nouveau contact pour pouvoir créer le TR qui va bien
 */
Contact.prototype.initIDFromXML=function(xmlfile){
	var idnode=xmlfile.getElementsByTagName('ID');
	this.ID=idnode[0].getAttribute('value');
};
/**
 * Permet d'initialiser le contact directement en lui filant les attributs en paramètre
 */
Contact.prototype.init=function(nom,email,langue,formatmail,refsociete,localisation,telephone,fulltelephone,id,zonegeo,socdegradee,title,date){
	this.ID=id;
	this.Telephone=telephone;
	this.FullTelephone=fulltelephone;
	this.Localisation=localisation;
	this.Email=email;
	this.Nom=nom;
	this.Langue=langue;
	this.zoneGeo=zonegeo;
	this.FormatMail=formatmail;
	this.RefSociete=refsociete;
	this.isDegradee=socdegradee;
	this.socDegradee=socdegradee;
	this.TitleBar=title;
	this.DateLastUpdate=date;
};
/**
 * Permet d'initialiser le contact directement en lui filant les attributs en paramètre
 */
Contact.prototype.initLabel=function(labelnom,labelmail,labellangue,labelemailformat,labelpays,labeltel,altedit,altdel,txtbtnsave,titleselect1,titleselect2,titlebtn1,titlebtn2,messsuppr,labeltitle1,labeltitle2){
	this.labelnom=labelnom;
	this.labelemail=labelmail;
	this.labellangue=labellangue;
	this.labelemailformat=labelemailformat;
	this.labelpays=labelpays;
	this.labeltel=labeltel;
	this.altedit=altedit;
	this.altdel=altdel;
	this.txtbtnsave=txtbtnsave;
	this.titleselect1=titleselect1;
	this.titleselect2=titleselect2;
	this.titlebtn1=titlebtn1;
	this.titlebtn2=titlebtn2;
	this.messsuppr=messsuppr;
	this.labeltitle1=labeltitle1;
	this.labeltitle2=labeltitle2;
};
Contact.prototype.setCheminDesImages=function(chemin){
	this.lechemindesimages=chemin;
};
Contact.prototype.setlisteLangues=function(meslangues){
	this.selectLangues=meslangues;
};
Contact.prototype.setMode=function(mode){
	this.mode=mode;
};
Contact.prototype.setFenetre=function(fenetre){
	this.mafenetre=fenetre;
};
Contact.prototype.getDateLastUpdate=function(){
	return this.DateLastUpdate;
};
Contact.prototype.getTitleBar=function(){
	return this.TitleBar;
};
/**
 * Permet d'afficher un formulaire d'édition du contact
 */
Contact.prototype.afficherFormulaire=function(){
	var divResult=document.createElement('DIV');
	divResult.className='DynContactBox';
	divResult.id='Contact_'+this.ID;

	var divgauche=document.createElement('DIV');
	divgauche.style.height='135px';
	divgauche.style.width='450px';

	var fieldsetgauche=document.createElement('FIELDSET');
	fieldsetgauche.style.width='542px';
	fieldsetgauche.style.height='134px';

	var divfieldgauche=document.createElement('DIV');
	divfieldgauche.style.textAlign='right';
	divfieldgauche.style.lineHeight='30px';
	divfieldgauche.style.width='428px';
	divfieldgauche.style.marginTop='5px';
	divfieldgauche.style.marginLeft='57px';

	var divtitle=document.createElement('DIV');
	divtitle.style.textAlign='center';
	divtitle.style.width='428px';
    var texte = document.createTextNode(this.labeltitle1);
    divtitle.appendChild(texte);
	var espace=document.createElement('BR');
	divtitle.appendChild(espace);
	divfieldgauche.appendChild(divtitle);



	// 1er champs (nom)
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

    fieldsetgauche.appendChild(divfieldgauche);
	divgauche.appendChild(fieldsetgauche);
    divResult.appendChild(divgauche);

	// partie de droite
	/*
	var divdroite=document.createElement('DIV');
	divdroite.style.height='135px';
	divdroite.style.width='392px';

	var fieldsetdroite=document.createElement('FIELDSET');
	fieldsetdroite.style.width='390px';
	fieldsetdroite.style.height='134px';


	var divfielddroite=document.createElement('DIV');
	divfielddroite.style.textAlign='right';
	divfielddroite.style.lineHeight='30px';
	divfielddroite.style.width='350px';
	divfielddroite.style.marginTop='5px';

	var divtitle2=document.createElement('DIV');
	divtitle2.style.textAlign='center';
	divtitle2.style.width='350px';
    var texte = document.createTextNode(this.labeltitle2);
    divtitle2.appendChild(texte);
	var espace=document.createElement('BR');
	divtitle2.appendChild(espace);
	divfielddroite.appendChild(divtitle2);


	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_pays');
    var texte = document.createTextNode(this.labelpays);
    monlabel.appendChild(texte);
	divfielddroite.appendChild(monlabel);
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_pays';
	moninput.style.width='274px';
	moninput.target=this;
	moninput.onchange=function(){
		majTel2(document.getElementById('Contact_'+this.target.ID+'_pays').value,document.getElementById('Contact_'+this.target.ID+'_indicatif'));
	};
	loadSelect(moninput,tableauPays,this.Localisation);
	divfielddroite.appendChild(moninput);
	var espace=document.createElement('BR');
	divfielddroite.appendChild(espace);
	// partie pour le input sur tel
	var monlabel=document.createElement('LABEL');
	monlabel.setAttribute('for', 'Contact_'+this.ID+'_Telephone');
    var texte = document.createTextNode(this.labeltel);
    monlabel.appendChild(texte);
	divfielddroite.appendChild(monlabel);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_indicatif';
	moninput.type='text';
	moninput.style.width='56px';
	moninput.style.borderLeft='1px solid #FFFFFF';
	moninput.style.borderTop='1px solid #FFFFFF';
	moninput.style.borderBottom='1px solid #FFFFFF';
	moninput.style.borderRight='1px solid #FFFFFF';
	moninput.style.color='#000000';
	moninput.readOnly=true;
	majTel2(this.Localisation,moninput);
	divfielddroite.appendChild(moninput);

	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_Telephone';
	moninput.type='text';
	moninput.value=this.Telephone;
	moninput.onclick=function(){
		selectInput(this);
	};
	moninput.onblur=function(){
		blurInput(this);
	};
	moninput.style.width='200px';
	moninput.style.borderRight='1px solid #FFFFFF';
	moninput.style.borderTop='1px solid #FFFFFF';
	moninput.style.borderBottom='1px solid #FFFFFF';
	moninput.style.borderLeft='1px solid #FFFFFF';
	moninput.style.marginLeft='10px';
	divfielddroite.appendChild(moninput);
	var espace=document.createElement('BR');
	divfielddroite.appendChild(espace);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_RefSociete';
	moninput.type='hidden';
	moninput.value=this.RefSociete;
	divfielddroite.appendChild(moninput);
    fieldsetdroite.appendChild(divfielddroite);
	divdroite.appendChild(fieldsetdroite);
    divResult.appendChild(divdroite);
	*/

	var divzonegeo=document.createElement('DIV');
	divzonegeo.style.width='542px';
	divzonegeo.style.border='1px solid #FFFFFF';
	divzonegeo.style.paddingBottom='10px';
	divzonegeo.style.paddingTop='10px';

	// le select de gauche
	var divzonegeog=document.createElement('DIV');
	divzonegeog.className='ZonegeoG';
    var texte = document.createTextNode(this.titleselect1);
    divzonegeog.appendChild(texte);
	var espace=document.createElement('BR');
	divzonegeog.appendChild(espace);
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_ZoneGeoAll';
	moninput.multiple=true;
	moninput.size=8;

	// si le tableau n'a pas été rempli en amont (Cf. affichageListContact.class.php), on l'initialise
	if(typeof(tableauZoneGeoDispo) == 'undefined')
		tableauZoneGeoDispo = new Array();
	loadSelect(moninput,tableauZoneGeoDispo,null);
	//moninput.setAttribute('multiple','multiple');
	divzonegeog.appendChild(moninput);
	divzonegeo.appendChild(divzonegeog);

	// les deux boutons du milieu
	var divzonegeom=document.createElement('DIV');
	divzonegeom.className='ZonegeoM';
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
    var texte = document.createTextNode(this.titlebtn1);
    divzonegeom.appendChild(texte);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_AddZone';
	moninput.type='button';
	moninput.value='     >>     ';
	moninput.target=this;
	moninput.onclick=function(){
		transfert('Contact_'+this.target.ID+'_ZoneGeoAll','Contact_'+this.target.ID+'_ZoneGeoSelected');
	};
	divzonegeom.appendChild(moninput);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
	var espace=document.createElement('BR');
	divzonegeom.appendChild(espace);
    var texte = document.createTextNode(this.titlebtn2);
    divzonegeom.appendChild(texte);
	divzonegeom.appendChild(espace);
	var moninput=document.createElement('INPUT');
	moninput.id='Contact_'+this.ID+'_DelZone';
	moninput.type='button';
	moninput.value='     <<     ';
	moninput.target=this;
	moninput.onclick=function(){
		transfert('Contact_'+this.target.ID+'_ZoneGeoSelected','Contact_'+this.target.ID+'_ZoneGeoAll');
	};
	divzonegeom.appendChild(moninput);
	divzonegeo.appendChild(divzonegeom);

	// le select de droite
	var divzonegeod=document.createElement('DIV');
	divzonegeod.className='ZonegeoD';
    var texte = document.createTextNode(this.titleselect2);
    divzonegeod.appendChild(texte);
	var espace=document.createElement('BR');
	divzonegeod.appendChild(espace);
	var moninput=document.createElement('SELECT');
	moninput.id='Contact_'+this.ID+'_ZoneGeoSelected';
	moninput.multiple=true;
	moninput.size=8;
	loadSelect(moninput,this.zoneGeo,null)
	divzonegeod.appendChild(moninput);
	divzonegeo.appendChild(divzonegeod);

  	divResult.appendChild(divzonegeo);

	// le bouton d'enregistrement
	var divzonesave=document.createElement('DIV');
	divzonesave.className='ZoneSave';

	var btnSave=document.createElement('BUTTON');
	btnSave.target=this;
	btnSave.onclick=function(){
		// on affiche la magnifique box d'enregistrement sur la fenêtre
		afficherWaiting('Contact_'+this.target.ID);
		// d'abord on va récuppérer les nouvelles valeurs du formulaires
		//this.target.Telephone=document.getElementById('Contact_'+this.target.ID+'_Telephone').value;
		//this.target.Localisation=document.getElementById('Contact_'+this.target.ID+'_pays').value;
		this.target.Email=document.getElementById('Contact_'+this.target.ID+'_Email').value;
		this.target.Nom=document.getElementById('Contact_'+this.target.ID+'_Nom').value;
		this.target.Langue=document.getElementById('Contact_'+this.target.ID+'_Langue').value;
		var selection=document.getElementById('Contact_'+this.target.ID+'_ZoneGeoSelected').options;
		//this.target.
		this.target.oldzoneGeo=this.target.zoneGeo;
		this.target.zoneGeo=new Array();
		for (i=0;i<selection.length;i++){
			this.target.zoneGeo[i]=new Array(selection[i].value,selection[i].text);
		}
		/*
		if(this.target.Telephone==''){
			this.target.FullTelephone=' ';
		}
		else{
			this.target.FullTelephone=document.getElementById('Contact_'+this.target.ID+'_indicatif').value+this.target.Telephone;
		}
		*/
		this.target.FormatMail=document.getElementById('Contact_'+this.target.ID+'_FormatMail').value;
		if(this.target.mode=='update'){
			this.target.save();
		}
		else if(this.target.mode=='add'){
			this.target.create();
		}
		else{
			cacherWaiting();
			alert('fatal error');
		}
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
