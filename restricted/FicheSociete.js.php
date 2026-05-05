<?php
global $__GLOB__, $profil;
include_once(Application::getPathBeginning()."/private/statutcom.func.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete_DroitDI.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete.const.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete.func.php");
include_once(Application::getPathBeginning()."/restricted/Degrade.func.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete_ConversionMFt.php");
include_once(Application::getPathBeginning()."/restricted/FSProperty.php");
include_once(Application::getPathBeginning()."/restricted/restricted_auth.fun.php");
include_once(Application::getPathBeginning()."/scripts/FormIDP.php");
Application::getPage()->getCSM()->registerScriptFile('/restricted/ajax.js');
Application::getPage()->getCSM()->registerScriptFile('/restricted/FicheSociete.js');
Application::getPage()->getCSM()->registerScriptFile('/restricted/FicheSociete_Singulier.js');
Application::getPage()->getCSM()->registerScriptFile('/restricted/ConversionMFt.js');
Application::getPage()->getCSM()->registerScriptFile('/restricted/string.js');
Application::getPage()->getCSM()->registerScriptFile('/scripts/win_utils.js');
global $s, $w, $droit;
ob_start();
?>
    //<![CDATA[
    //fonction js utilisées dans la fiche Societe
	/*
	 * Mise à jour du contact pour les modifications fiche
	 */
	function valide_contact_fiche() {
		// On met tous les champs dans un objet.
		var contactFields = new Object();
		contactFields.mrMme = document.getElementById("mrMmeModif");
		contactFields.prenom = document.getElementById("prenomModif");
		contactFields.nom = document.getElementById("nomModif");
		contactFields.email = document.getElementById("mailModif");
		// et toutes les infos sur ces champs dans un objet aussi pour
		// envoyer en ajax ensuite.
		var contactInfo = new Object();
		contactInfo.idSociete = "<?=$s?>";
		contactInfo.passSociete = "<?=$w?>";
		contactInfo.mrMme = encodeURIComponent(contactFields.mrMme.options[contactFields.mrMme.selectedIndex].value);
		contactInfo.prenom = contactFields.prenom.value;
		contactInfo.nom = contactFields.nom.value;
		contactInfo.email = contactFields.email.value;
		// On encode l'objet info en json et on le rend passable dans une url
		var encodedContactInfo = encodeURIComponent(toJsonString(contactInfo));
		// On envoie le tout à la page chargé de faire le traitement, tout ca en ajax
		var updateUrl = 'FicheSociete_majContactModif.php?contactInfo='+encodedContactInfo+'&s=<?=$s?>&w=<?=$w?>';
		var ajaxCall = create_xmlhttp();
		// Fonction de callback pour la mise à jour du contact sur la page.
		ajaxCall.onreadystatechange = function() {
            if (ajaxCall.readyState == 4) {
                var returnedText = ajaxCall.responseText;
			    //alert(returnedText);
				// On essaye de décoder le retour en json
				try{
				    //var newContactInfo = returnedText.parseJSON();
				    eval('var newContactInfo = '+returnedText+';');
				    if(feedback_animation){
						feedback_animation('mailModif', true);
					}
				}
				// le json decode n'a pas fonctionné. La page a du rencontrer une erreur
				// lors du traitement. Le message d'erreur est non vide seulement si on est en
				// dev pour debuguer. Sinon la page renvoit rien. On arrete de toute les façon
				// le traitement ici.
				catch (err) {
					if (returnedText.length > 0) {
						alert('[DEBUG] Retour de la page appellée en ajax: ' + returnedText);
					}
					return;
				}
				// On vérifie brièvement que l'objet a bien une propriété "Email"
				// avant de modifier les valeurs à l'écran.
				if(newContactInfo.Email){
					<?php
					//foreach (array(320, 256) as $mrMmeIdDico) {
					$possibleMr = array();
					$possibleMme = array();
					$languages = array('En', 'Fr', 'De', 'Es', 'It');
					foreach($languages as $aLanguage){
						$possibleMr[] = Translate(320, $aLanguage);
						$possibleMme[] = Translate(256, $aLanguage);
					}
					?>
					var possibleMr = new Array("<?php echo join('", "', $possibleMr); ?>");
					var possibleMme = new Array("<?php echo join('", "', $possibleMme); ?>");
					if (possibleMr.toString().indexOf(newContactInfo.MrMme) != -1) {
						contactFields.mrMme.options[0].selected = true;
					}
					else if (possibleMme.toString().indexOf(newContactInfo.MrMme) != -1) {
						contactFields.mrMme.options[1].selected = true;
					}
					/*
					for (var i=0; i<contactFields.mrMme.options.length; i++) {
					   if (contactFields.mrMme.options[i].value == newContactInfo.MrMme) {
					       contactFields.mrMme.options[i].selected = true;
					   }
					}
					*/
					contactFields.prenom.value = newContactInfo.Prenom;
					contactFields.nom.value = newContactInfo.Nom;
					contactFields.email.value = newContactInfo.Email;
				}
			}
		}
		// Fin de la fonction callback
		// On lance l'appel ajax.
		ajaxCall.open("get",updateUrl);
		ajaxCall.send(null);
	}

	function afficherWaiting(arecouvrir){
		document.getElementById("zonewaiting").style.display="block";
		hauteurbox=document.getElementById(arecouvrir).offsetHeight;
		margintopimg=Math.round(hauteurbox/2)-24;
		document.getElementById("zonewaiting").style.width=document.getElementById(arecouvrir).offsetWidth+"px";
		document.getElementById("zonewaiting").style.height=hauteurbox+"px";
		// soyons fou et centrons aussi l image :
		document.getElementById("imgwaiting").style.marginTop=margintopimg+"px";
		document.getElementById("zonewaiting").style.top=getTop(document.getElementById(arecouvrir));
		document.getElementById("zonewaiting").style.left=getLeft(document.getElementById(arecouvrir));
	}
	function cacherWaiting(){
		document.getElementById("zonewaiting").style.display="none";
	}

	var droit_di = <?=( (droit_di($droit)==1 || droit_comp($droit)==1) ? 1 : 0 )?>;
	var droit_stag = <?=droit_stag($droit)?>;
	var droit_client = <?=droit_client($droit)?>;

	function ficheBloquee(etat, modif){
		if(etat==0){
			return false;
		}
		else{
			if(		(droit_di==1 && etat_fiche_global==1)
				|| 	(droit_stag==1 && (		etat_fiche_global==1
										||	(etat_fiche_global==2 && profilModificateur!='CLIENT')
									  )
					)
				||	(droit_client==1 && etat_fiche_global==2 && profilModificateur=='CLIENT') ){
				return false;
			}
			else{
				return true;
			}
		}
	}

	function new_save(param,elem_to_save,old_value,w,s,id_input,lg_input){
		xmlhttp = create_xmlhttp();
		verif_url_idp(elem_to_save.id);
		var data = "&droit=";
		data += "&todo=save_href&s="+s+"&w="+w;
		urlIDP = elem_to_save.value;
		old_urlIDP = old_value;
		if(urlIDP.indexOf("+")>0){
			urlOK=urlIDP.replace(/\+/g,"§§");
			old_urlOK=old_urlIDP.replace(/\+/g,"§§");
			data += "&modif_plus=1";
		}
		else{
			urlOK = urlIDP;
			old_urlOK = old_urlIDP;
		}
		data += "&idp_href["+id_input+"]["+lg_input+"]="+encodeURIComponent(urlOK);
		data += "&old_idp_href["+id_input+"]["+lg_input+"]="+encodeURIComponent(old_urlOK);
		xmlhttp.open("POST","SaveIDP.php",true);
		xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
		xmlhttp.onreadystatechange=function() {
			if (xmlhttp.readyState == 4) {
			<?if(!droit_di($droit)){?>
				if(xmlhttp.responseText == "alerte"){
					alert("Lien incorrect!!");
					elem_to_save.value = "http://";
				}
				else{
			<?}?>
					if(param == 1){
						window.location.reload();
					}
					urlIDP = elem_to_save.value;
					if(document.getElementById('t'+id_input+'_'+lg_input)){
						if(urlIDP != 'http://' && urlIDP != ''){
							document.getElementById('t'+id_input+'_'+lg_input).style.backgroundColor ='#0000FF';
							document.getElementById('t'+id_input+'_'+lg_input).style.color='#FFFFFF';
						}else{
							document.getElementById('t'+id_input+'_'+lg_input).style.backgroundColor ='#FFFFFF';
							document.getElementById('t'+id_input+'_'+lg_input).style.color='#0000FF';
						}
					}else if (document.getElementById('img_lien_'+id_input+'_'+lg_input)){
						if(urlIDP != 'http://' && urlIDP != ''){
							document.getElementById('img_lien_'+id_input+'_'+lg_input).src='../images_<?=$__GLOB__->SITE_ID()?>/2ai/www-ok.gif';
						}else{
							document.getElementById('img_lien_'+id_input+'_'+lg_input).src='../images_<?=$__GLOB__->SITE_ID()?>/2ai/www-no.gif';
						}
					}
	        <?if(!droit_di($droit)){?>
				}
	        <?}?>
			}
		}
		xmlhttp.send(data);
	}
    <?php
		/*
		Lightbox JS: Fullsize Image Overlays
		by Lokesh Dhakar - http://www.huddletogether.com

		For more information on this script, visit:
		http://huddletogether.com/projects/lightbox/

		Licensed under the Creative Commons Attribution 2.5 License - http://creativecommons.org/licenses/by/2.5/
		(basically, do anything you want, just leave my name and link)

		Table of Contents
		-----------------
		Configuration

		Functions
		- getPageScroll()
		- getPageSize()
		- pause()
		- getKey()
		- listenKey()

		- showLightbox()
		- hideLightbox()
		- initLightbox()
		- addLoadEvent()

		Function Calls
		- addLoadEvent(initLightbox)

	*/



	//
	// Configuration
	//

	// If you would like to use a custom loading image or close button reference them in the next two lines.
    ?>
    var loadingImage = '/images_<?=$__GLOB__->SITE_ID()?>/2ai/wait.gif';
	//
	// getPageScroll()
	// Returns array with x,y page scroll values.
	// Core code from - quirksmode.org
	//
	function getPageScroll(){
		var yScroll;
		if (self.pageYOffset) {
			yScroll = self.pageYOffset;
		}
		else if (document.documentElement && document.documentElement.scrollTop){	 // Explorer 6 Strict
			yScroll = document.documentElement.scrollTop;
		}
		else if (document.body) {// all other Explorers
			yScroll = document.body.scrollTop;
		}
		var arrayPageScroll = new Array('',yScroll)
		return arrayPageScroll;
	}
	//
	// getPageSize()
	// Returns array with page width, height and window width, height
	// Core code from - quirksmode.org
	// Edit for Firefox by pHaez
	//
	function getPageSize(){
		var xScroll, yScroll, pageWidth, pageHeight;
		if (window.innerHeight && window.scrollMaxY) {
			xScroll = document.body.scrollWidth;
			yScroll = window.innerHeight + window.scrollMaxY;
		}
		else if (document.body.scrollHeight > document.body.offsetHeight){ // all but Explorer Mac
			xScroll = document.body.scrollWidth;
			yScroll = document.body.scrollHeight;
		}
		else { // Explorer Mac...would also work in Explorer 6 Strict, Mozilla and Safari
			xScroll = document.body.offsetWidth;
			yScroll = document.body.offsetHeight;
		}
		var windowWidth, windowHeight;
		if(self.innerHeight) {	// all except Explorer
			windowWidth = self.innerWidth;
			windowHeight = self.innerHeight;
		}
		else if (document.documentElement && document.documentElement.clientHeight) { // Explorer 6 Strict Mode
			windowWidth = document.documentElement.clientWidth;
			windowHeight = document.documentElement.clientHeight;
		}
		else if (document.body) { // other Explorers
			windowWidth = document.body.clientWidth;
			windowHeight = document.body.clientHeight;
		}
		// for small pages with total height less then height of the viewport
		if(yScroll < windowHeight){
			pageHeight = windowHeight;
		}
		else {
			pageHeight = yScroll;
		}
		// for small pages with total width less then width of the viewport
		if(xScroll < windowWidth){
			pageWidth = windowWidth;
		}
		else {
			pageWidth = xScroll;
		}
		var arrayPageSize = new Array(pageWidth,pageHeight,windowWidth,windowHeight)
		return arrayPageSize;
	}
	/**
	 * pause(numberMillis)
	 * Pauses code execution for specified time. Uses busy code, not good.
	 * Code from http://www.faqts.com/knowledge_base/view.phtml/aid/1602
	 */
	function pause(numberMillis) {
		var now = new Date();
		var exitTime = now.getTime() + numberMillis;
		while (true) {
			now = new Date();
			if (now.getTime() > exitTime)
				return;
		}
	}

	/**
	 * getKey(key)
	 * Gets keycode. If 'x' is pressed then it hides the lightbox.
	 */
	function getKey(e){
		if (e == null) { // ie
			keycode = event.keyCode;
		}
		else { // mozilla
			keycode = e.which;
		}
		key = String.fromCharCode(keycode).toLowerCase();
		if(key == 'x'){ hideLightbox(); }
	}
	//
	// listenKey()
	//
	function listenKey () {
		document.onkeypress = getKey;
	}
	//
	// showLightbox()
	// Preloads images. Pleaces new image in lightbox then centers and displays.
	//
	function showLightbox(objLink, src_big)	{
		if(document.getElementById('lightbox')){ //si la div n'a pas eu encore le temps d'etre chargée
			// prep objects
			var objOverlay = document.getElementById('overlay');
			var objLightbox = document.getElementById('lightbox');
			var objCaption = document.getElementById('lightboxCaption');
			var objImage = document.getElementById('lightboxImage');
			var objLoadingImage = document.getElementById('loadingImage');
			var objLightboxDetails = document.getElementById('lightboxDetails');
			var maxSizeRatio = 0.85;
			var arrayPageSize = getPageSize();
			var arrayPageScroll = getPageScroll();
			// center loadingImage if it exists
			if (objLoadingImage) {
				objLoadingImage.style.top = (arrayPageScroll[1] + ((arrayPageSize[3] - 35 - objLoadingImage.height) / 2) + 'px');
				objLoadingImage.style.left = (((arrayPageSize[0] - 20 - objLoadingImage.width) / 2) + 'px');
				objLoadingImage.style.display = 'block';
			}
			// set height of Overlay to take up whole page and show
			objOverlay.style.height = (arrayPageSize[1] + 'px');
			objOverlay.style.display = 'block';
			// preload image
			imgPreload = new Image();
			imgPreload.onload=function(){
				//objImage.src = objLink.href;
				objImage.src = src_big;
				// Modified By Olivier Clavel on 28.06.2007 to allow automatic resizing
				// to a certain percentage of screen if too big
				var imageHeight = imgPreload.height;
				var maxHeight = arrayPageSize[3] * maxSizeRatio;
				var imageWidth = imgPreload.width;
				var maxWidth = arrayPageSize[0] * maxSizeRatio;
				var resizeRatio = 1;
				// We first check the height and resize both dimension accordingly
				if (imageHeight > maxHeight) {
				  resizeRatio = maxHeight / imageHeight;
				  imageHeight = maxHeight;
				  imageWidth = imageWidth * resizeRatio;
				}
				// Then we check the width. Once again, we resize both dimensions
				if (imageWidth > maxWidth) {
				  resizeRatio = maxWidth / imageWidth;
				  imageWidth = maxWidth;
				  imageHeight = imageHeight * resizeRatio;
				}
				// Put image to good size (if it has changed... else original size).
				objImage.style.height = imageHeight;
				objImage.style.width = imageWidth;
				// center lightbox and make sure that the top and left values are not negative
				// and the image placed outside the viewport
				var lightboxTop = arrayPageScroll[1] + ((arrayPageSize[3] - 35 - imageHeight) / 2);
				var lightboxLeft = ((arrayPageSize[0] - 20 - imageWidth) / 2);
				objLightbox.style.top = (lightboxTop < 0) ? "0px" : lightboxTop + "px";
				objLightbox.style.left = (lightboxLeft < 0) ? "0px" : lightboxLeft + "px";
				objLightboxDetails.style.width = imageWidth + 'px';
				if(objLink.getAttribute('title')){
					objCaption.style.display = 'block';
					//objCaption.style.width = imageWidth + 'px';
					objCaption.innerHTML = objLink.getAttribute('title');
				}
				else {
					objCaption.style.display = 'none';
				}
				// A small pause between the image loading and displaying is required with IE,
				// this prevents the previous image displaying for a short burst causing flicker.
				if (navigator.appVersion.indexOf("MSIE")!=-1){
					pause(250);
				}
				if (objLoadingImage) {	objLoadingImage.style.display = 'none'; }
				// Hide select boxes as they will 'peek' through the image in IE
				selects = document.getElementsByTagName("select");
				for (i = 0; i != selects.length; i++) {
						selects[i].style.visibility = "hidden";
				}
				objLightbox.style.display = 'block';
				// After image is loaded, update the overlay height as the new image might have
				// increased the overall page height.
				arrayPageSize = getPageSize();
				objOverlay.style.height = (arrayPageSize[1] + 'px');
				// Check for 'x' keypress
				listenKey();
				return false;
			}
			//imgPreload.src = objLink.href;
			imgPreload.src = src_big;
		}
	}
	//
	// hideLightbox()
	//
	function hideLightbox(){
		// get objects
		objOverlay = document.getElementById('overlay');
		objLightbox = document.getElementById('lightbox');
		// hide lightbox and overlay
		objOverlay.style.display = 'none';
		objLightbox.style.display = 'none';
		// make select boxes visible
		selects = document.getElementsByTagName("select");
		for (i = 0; i != selects.length; i++) {
			selects[i].style.visibility = "visible";
		}
		// disable keypress listener
		document.onkeypress = '';
	}
	//
	// initLightbox()
	// Function runs on window load, going through link tags looking for rel="lightbox".
	// These links receive onclick events that enable the lightbox display for their targets.
	// The function also inserts html markup at the top of the page which will be used as a
	// container for the overlay pattern and the inline image.
	//
	function initLightbox(){
		if (!document.getElementsByTagName){
			return;
		}
		var anchors = document.getElementsByTagName("a");
		// loop through all anchor tags
		for (var i=0; i<anchors.length; i++){
			var anchor = anchors[i];
			if (anchor.getAttribute("href") && (anchor.getAttribute("rel") == "lightbox")){
				anchor.onclick = function () {showLightbox(this); return false;}
			}
		}
		var objBody = document.getElementsByTagName("body").item(0);
		// create overlay div and hardcode some functional styles (aesthetic styles are in CSS file)
		var objOverlay = document.createElement("div");
		objOverlay.setAttribute('id','overlay');
		objOverlay.onclick = function () {hideLightbox(); return false;}
		objOverlay.style.display = 'none';
		objOverlay.style.position = 'absolute';
		objOverlay.style.top = '0';
		objOverlay.style.left = '0';
		objOverlay.style.zIndex = '101';
		objOverlay.style.width = '100%';
		objBody.insertBefore(objOverlay, objBody.firstChild);
		var arrayPageSize = getPageSize();
		var arrayPageScroll = getPageScroll();
		// preload and create loader image
		var imgPreloader = new Image();
		// if loader image found, create link to hide lightbox and create loadingimage
		imgPreloader.onload=function(){
			var objLoadingImageLink = document.createElement("a");
			objLoadingImageLink.setAttribute('href','#');
			objLoadingImageLink.onclick = function () {hideLightbox(); return false;}
			objOverlay.appendChild(objLoadingImageLink);
			var objLoadingImage = document.createElement("img");
			objLoadingImage.src = loadingImage;
			objLoadingImage.setAttribute('id','loadingImage');
			objLoadingImage.style.position = 'absolute';
			objLoadingImage.style.zIndex = '150';
			objLoadingImageLink.appendChild(objLoadingImage);
			imgPreloader.onload=function(){};	//	clear onLoad, as IE will flip out w/animated gifs
			return false;
		}
		imgPreloader.src = loadingImage;
		// create lightbox div, same note about styles as above
		var objLightbox = document.createElement("div");
		objLightbox.setAttribute('id','lightbox');
		objLightbox.style.display = 'none';
		objLightbox.style.position = 'absolute';
		objLightbox.style.zIndex = '102';
		objBody.insertBefore(objLightbox, objOverlay.nextSibling);
		// create link
		var objLink = document.createElement("a");
		objLink.setAttribute('href','#');
		objLink.setAttribute('title','<?=Translate(437)?>');
		objLink.onclick = function () {hideLightbox(); return false;}
		objLightbox.appendChild(objLink);
		// create image
		var objImage = document.createElement("img");
		objImage.setAttribute('id','lightboxImage');
		objLink.appendChild(objImage);
		// create details div, a container for the caption and keyboard message
		var objLightboxDetails = document.createElement("div");
		objLightboxDetails.setAttribute('id','lightboxDetails');
		objLightbox.appendChild(objLightboxDetails);
		// create caption
		var objCaption = document.createElement("div");
		objCaption.setAttribute('id','lightboxCaption');
		objCaption.style.display = 'none';
		objLightboxDetails.appendChild(objCaption);
		// create keyboard message
		var objKeyboardMsg = document.createElement("div");
		objKeyboardMsg.setAttribute('id','keyboardMsg');
		objKeyboardMsg.innerHTML = '<?=Translate(998)?>';
		objLightboxDetails.appendChild(objKeyboardMsg);
	}
	//
	// addLoadEvent()
	// Adds event to window.onload without overwriting currently assigned onload functions.
	// Function found at Simon Willison's weblog - http://simon.incutio.com/
	//
	function addLoadEvent(func){
		if(typeof window.addEventListener != 'undefined'){    //.. gecko, safari, konqueror and standard
			window.addEventListener('load', func, false);
		}
		else if(typeof document.addEventListener != 'undefined'){    //.. opera 7
			document.addEventListener('load', func, false);
		}
		else if(typeof window.attachEvent != 'undefined') {   //.. win/ie
		   window.attachEvent('onload', func);
		}
		else{
			var oldonload = window.onload;
			if (typeof window.onload != 'function'){
				window.onload = func;
			}
			else {
				window.onload = function(){
				oldonload();
				func();
				}
			}
		}
	}

	addLoadEvent(initLightbox);	// run initLightbox onLoad

	//////////////////// mises à jour
	var marque_maj = 0;

	function ajout_ligne_kwref(fr,en,de,es,it,id){
		tableau = document.getElementById("tab_kws");
		ligne = tableau.insertRow(-1);
		cell0 = ligne.insertCell(-1);
		cell0.innerHTML = "&nbsp;";
		cell0.style.cursor = "pointer";
		cell0.style.backgroundColor="#F3F3F3";
		cell1 = ligne.insertCell(-1);
		cell1.innerHTML="<font color='<?=$couleur_kws[$tab_langues[0]]?>'>"+fr+"<\/font>";
		cell2 = ligne.insertCell(-1);
		cell2.innerHTML="<font color='<?=$couleur_kws[$tab_langues[1]]?>'>"+en+"<\/font>";
		cell3 = ligne.insertCell(-1);
		cell3.innerHTML="<font color='<?=$couleur_kws[$tab_langues[2]]?>'>"+de+"<\/font>";
		cell4 = ligne.insertCell(-1);
		cell4.innerHTML="<font color='<?=$couleur_kws[$tab_langues[3]]?>'>"+es+"<\/font>";
		cell5 = ligne.insertCell(-1);
		cell5.innerHTML="<font color='<?=$couleur_kws[$tab_langues[4]]?>'>"+it+"<\/font>";
	}


	function swapIDs(elem1,elem2) {
		var tmp=elem1.id;
		elem1.id=elem2.id;
		elem2.id=tmp;
	}

	function swapValues(elem1,elem2) {
		var tmp=elem1.value;
		elem1.value=elem2.value;
		elem2.value=tmp;
	}

	/**
	 * Modifie l'ordre des produits dans les interfaces client et commercial
	 */
	function change_ordre_ann(sens,ligne1,s,w,rand) {
		if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			var xmlhttp_an = create_xmlhttp();
			var date = new Date();
			var r = date.getTime();
			xmlhttp_an.open("GET","FicheSociete_ChangeOrdre.php?prod="+ligne1+"&sens="+sens+"&s="+s+"&w="+w+"&r="+r,true);
			xmlhttp_an.onreadystatechange=function(){
				if (xmlhttp_an.readyState==4){
					if(xmlhttp_an.responseText == r){
					    var ligne2;
						if(sens == "haut"){
							ligne2 = parseInt(ligne1) - 1;
						}
						else{
							ligne2 = parseInt(ligne1) + 1;
						}
						var tableau = document.getElementById("tab_contour");
						var nb_elem = tableau.rows.length;
						if((ligne2 >= 1 && sens == "haut") || ( sens == "bas" && ligne2<nb_elem)){
							//Swapping full table lines
							var oRow = tableau.rows[ligne1];
							var nb_cell = oRow.cells.length;
							for(i=0;i<nb_cell;i++){
								var temp = tableau.rows[ligne2].cells[i].innerHTML;
								tableau.rows[ligne2].cells[i].innerHTML = oRow.cells[i].innerHTML;
								oRow.cells[i].innerHTML = temp;
							}
							var case1;
							//swapping back order buttons
							var col_id_1 = document.getElementById("col_id_"+ligne1);
							var col_id_2 = document.getElementById("col_id_"+ligne2);

							case1 = col_id_1.innerHTML;
							col_id_1.innerHTML =  col_id_2.innerHTML;
							col_id_2.innerHTML = case1;
							swapIDs(col_id_1,col_id_2);

							//only for commercial, outsourcers and stag
							if(document.getElementById('ligne_'+ligne1)){
								var elemLigne1 = document.getElementById('ligne_'+ligne1);
								var elemLigne2 = document.getElementById('ligne_'+ligne2);

								var idProduit1 = elemLigne1.value;
								var idProduit2 = elemLigne2.value;

								var ordreProd1 = document.getElementById("ordre_"+idProduit1);
								var ordreProd2 = document.getElementById("ordre_"+idProduit2);
								if(ordreProd1 && ordreProd2){
									swapIDs(ordreProd1,ordreProd2);
								}

								var sauveOrdreProd1 = document.getElementById("sauvegardeOrdre_"+idProduit1);
								var sauveOrdreProd2 = document.getElementById("sauvegardeOrdre_"+idProduit2);
								if(sauveOrdreProd1 && sauveOrdreProd2){
									swapIDs(sauveOrdreProd1,sauveOrdreProd2);
								}

								swapValues(elemLigne1,elemLigne2);
							}
						}
					}
					else {
						window.alert(xmlhttp_an.responseText);
					}
				}
			}
			xmlhttp_an.send(null);
		}
		else{
			var fenetre = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
			fenetre.focus();
		}
	}

	function majuscule(champ){
		if(champ.value == ""){
			marque_maj = 1;
		}
		else{
			marque_maj = 0;
		}
	}

	function liste_produits(){
		vide_tableau('recap_produits');
		nb_elements = document.forms["InfoSociete"].elements.length;
		indice = 0;
		for(i=0;i<nb_elements;i++){
			if(document.forms["InfoSociete"].elements[i].type == "hidden" && (document.forms["InfoSociete"].elements[i].name).indexOf("visible")>=0){
				etat = document.forms["InfoSociete"].elements[i].value;
				if(etat != 0){
					id_produit = (document.forms["InfoSociete"].elements[i].name).substring(8);
					ajout_ligne_kws(document.getElementById("prod<?=$tab_langues[0]?>Sing_"+id_produit).value,'recap_produits',indice);
					indice++;
				}
			}
		}
	}

	function choix_marque(idprod){
		if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			url = "FicheSociete_MarqueProd.php?id_prod="+idprod+"&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>";
			var fenetre = window.open(url,"marque",centered_param(<? echo DIM_POPUP_MARQUE_WIDTH; ?>,<? echo DIM_POPUP_MARQUE_HEIGHT; ?>));
			fenetre.focus();
		}
		else {
			var fenetre = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
			fenetre.focus();
		}
	}

	function change_produit(nb,type){
		var url = "FicheSociete_ModifImageProduit.php?prod="+nb+"&type_image="+type+"&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>";
		var popup_produit = window.open(url,'photoproduit_'+nb,'width=1000 height=800 toolbars=no, scrollbars=yes');
		popup_produit.focus();
	}

	function ajoute_image(nb,photo){
		<?php
		/* @popmodif tcc 2008-04-05 Cf ticket 2234 (et 2113)*/
		if(droit_di($droit) && $_REQUEST['provenance']=='comparaison'){?>
			if(document.getElementById('divBloquante')){
				document.getElementById('divBloquante').style.display='none';
			}
			var url = "/restricted/FicheSociete_NouvelleImage.php?type_image="+photo+"&prod="+nb+"&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>";
			hauteur = <?=( ($droit=='') ? (DIM_POPUP_IMAGES_HEIGHT) : (DIM_POPUP_IMAGES_HEIGHT+60) )?>;
			var window_name = "image_" + nb;
			var popup_image = window.open(url,window_name,"resizable=yes,"+centered_param(<?=DIM_POPUP_IMAGES_WIDTH?>, hauteur));
			popup_image.focus();
<?php
		}
		else{
?>
		if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			var url = "/restricted/FicheSociete_NouvelleImage.php?type_image="+photo+"&prod="+nb+"&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>";
			hauteur = <?=( ($droit=='') ? (DIM_POPUP_IMAGES_HEIGHT) : (DIM_POPUP_IMAGES_HEIGHT+60) )?>;
			var window_name = "image_" + nb;
			var popup_image = window.open(url,window_name,"resizable=yes,"+centered_param(<?=DIM_POPUP_IMAGES_WIDTH?>, hauteur));
			popup_image.focus();
		}else {
			var fenetre = window.open("/restricted/FicheSociete_AlerteClient.php?id_trad=718","alerte", centered_param(<?=DIM_POPUP_ALERTE_WIDTH?>, <?=DIM_POPUP_ALERTE_HEIGHT?>));
			fenetre.focus();
		}
<?php
		}
?>
	}
<?php
if($fiche_comparaison!=1) {
?>
	/**
	 * Reload l'image
	 * @param num_img : ID de l'image
	 * @param rep : Type d'image (logo, photo, etc.)
	 */
	function reload_image(num_img,rep){
		var now = new Date();
		var ext_temp = '<?=$ext_temp?>';
		if(rep == "logo"){
			extension = "gif";
			ext_temp = '<?=(droit_di($droit) ? '' : $ext_temp)?>';
		}
		else{
			extension = "jpg";
		}
		document.images["img_"+num_img].src = "../images_<?=$__GLOB__->SITE_ID()?>/"+rep+"-p/"+num_img+ext_temp+"."+extension+"?"+now.getTime();

		//if image is big enought, the text to change the photo is displayed in blue
		//else it is displayed in red
		if(document.location.href.indexOf("FicheSociete.php") >= 0) {
			fontNode = document.getElementById('change_image_text_'+num_img);
			if(fontNode!=null) {
				fontColor = sjaxIt('/restricted/ajax.isAssezGrande.php?s=<?=$s?>&w=<?=$w?>&prod='+num_img);
				$('#change_image_text_'+num_img).css("color", fontColor);
			}
		}

		window.focus();
	}
<?php } ?>
	/**
	 * Reload du logo: fonction apparue quand ve nous a demander de re-comparer le logo SAUF lorsque c'est eux qui changent
	 * @param num_img : ID de l'image
	 */
	function reload_logo(num_img,ext_temp){
		var now = new Date();
		document.images["img_"+num_img].src = "<?=LibUrl::getBaseUrl('img')?>/logo-p/"+num_img+ext_temp+".gif?"+now.getTime();
		window.focus();
	}

	function Afficher_Produit(langue,IDprod){
		<?if($droit!=''){?>
			url = "FicheSociete_ModifIDP.php?idprod="+IDprod+"&w="+HeadGlobalJsVar_w+"&droit=<?=$droit?>&profil=<?=$profil?>&s="+HeadGlobalJsVar_s+"&from=FS&lg_prem="+langue;
			largeur = 720;
			hauteur = 450;
	    <?}
		else{?>
			url = "FicheSociete_ModifIDP.php?idprod="+IDprod+"&w="+HeadGlobalJsVar_w+"&droit=<?=$droit?>&profil=<?=$profil?>&s="+HeadGlobalJsVar_s+"&from=FS&lg="+langue;
			largeur = 740;
			hauteur = 460;
	   <?}?>
		var detail = window.open(url,"detail_<?=$s?>","scrollbars=yes,resizable=yes,"+centered_param(largeur,hauteur));
		detail.focus();
	}

	function fonction_Recherche(nb) {
		droit_di = <?=droit_di($droit)?>;
		if(droit_di == 1){
			change_cadre(nb);
		} else {
			if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			} else {
				var recherche = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
                recherche.focus();
            }
		}
	}

	function ajout_produit(param) {
		if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			<?
			if (	droit_client($droit)
				&&  isAbonne($s)
				&& 	isDepasseAbo($s, $nb_prod_interface_client)
				&& 	$factNdeFacture
			){
				echo getJsPopupNbMaxProdAtteint($l, $s, ($factNbProd), 1023);	//$factNbProd contient deja le nombre de produits offerts
			}
			elseif(		droit_client($droit)
					&& 	applique_degrade($StatutCom_societe)
					&& 	$nb_prod_interface_client > 10) {
				echo '
				url = "/restricted/restricted_access.php?s='.$s.'";
				window.open(url,"alert_acces","width=700,height=500,"+centered_param(700,500));';
			}
			else{
				echo '
				url = "FicheSociete_AjoutProduit.php?s='.$s.'&w='.$w.'&param_new="+param+"&profil='.$profil.'";';
				if($droit!='') echo 'url += "&droit='.$droit.'";';
				echo '
				var fenetre = window.open(url,"ajout","width=760, height=700, menubar=no, directories=no, location=no, scrollbars=yes, resizable=yes, "+centered_param(760,700));
				fenetre.focus();';
			}
			?>
		}
		else{
			var fenetre = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
			fenetre.focus();
		}
	}

	function montre_fiche() {
		var url = document.location.toString();
		var er = new RegExp('FicheSociete.php');
		if (url.search(er) != -1){
			if(document.layers){// NN4
				document.fiche_societe.visibility="visible";
			}
			if(document.all){// IE
				document.all.fiche_societe.style.visibility="visible";
			}
			if(!document.all && document.getElementById){// NN6
				document.getElementById("fiche_societe").style.visibility="visible";
			}
		}
	}

	function hide_waitsearch() {
		if(document.layers){// NN4
			document.waitsearch.visibility="hidden";
		}
		if(document.all){// IE
			document.all.waitsearch.style.visibility="hidden";
		}
		if(!document.all && document.getElementById){// NN6
			document.getElementById("waitsearch").style.visibility="hidden";
		}
		montre_fiche();
	}

	var imgON="checkgreen.gif"; // Image pour la case cochée : produit online
	var imgOFF="checkred.gif";  // Image pour la case décochée : produit offline

	function ClicCBProd(nom,id,val){
		<?if(droit_di($droit)){?>
			url = '';
			if(val==5){
				var src=document.images[nom].src;
				src=src.substring(src.lastIndexOf("/")+1);
				if(src==imgON){
					document.images[nom].src="../images_<?=$__GLOB__->SITE_ID()?>/2ai/"+imgOFF;
					document.forms["InfoSociete"].elements["visible_"+id].value = 0;
					document.images[nom].alt = "0";
					change_couleur_prod(id,0);
					//mise à jour du champs dans ModifProduitStand
					url+= "&champs[VisibleEnLigne]=0";
				}
				else{
					document.images[nom].src="../images_<?=$__GLOB__->SITE_ID()?>/2ai/"+imgON;
					<?if($StatutCom_societe>=0){?>
						document.forms["InfoSociete"].elements["visible_"+id].value = 1;
						document.images[nom].alt = "1";
						change_couleur_prod(id,1);
						//mise à jour du champs dans ModifProduitStand
						url+= "&champs[VisibleEnLigne]=1";
					<?}
					else{?>
						document.forms["InfoSociete"].elements["visible_"+id].value = -1;
						document.images[nom].alt = "-1";
						change_couleur_prod(id,-1);
						//mise à jour du champs dans ModifProduitStand
						url+= "&champs[VisibleEnLigne]=-1";
					<?}?>
				}
			}
			else{
				if(val==1) {
					document.images[nom].src="../images_<?=$__GLOB__->SITE_ID()?>/2ai/"+imgON;
					<?if($StatutCom_societe>=0){?>
						document.forms["InfoSociete"].elements["visible_"+id].value = 1;
						document.images[nom].alt = "1";
						change_couleur_prod(id,1);
						//mise à jour du champs dans ModifProduitStand
						url+= "&champs[VisibleEnLigne]=1";
					<?}
					else{?>
						document.forms["InfoSociete"].elements["visible_"+id].value = 1;
						document.images[nom].alt = "-1";
						change_couleur_prod(id,-1);
						//mise à jour du champs dans ModifProduitStand
						url+= "&champs[VisibleEnLigne]=-1";
					<?}?>
				}
				else {
					document.images[nom].src="../images_<?=$__GLOB__->SITE_ID()?>/2ai/"+imgOFF;
					document.forms["InfoSociete"].elements["visible_"+id].value = 0;
					document.images[nom].alt = "0";
					change_couleur_prod(id,0);
					//mise à jour du champs dans ModifProduitStand
					url+= "&champs[VisibleEnLigne]=0";
				}
			}
			if (url != '') {
				ajaxIt("FicheSociete_majProd.php?s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&p="+id+url+"&profil=<?=$profil?>");
               etat_fiche('<?=$s?>','<?=$w?>','<?=$droit?>');
			}
		<?}?>
	}

	function liste_cat(id_produit,langue){
		url = "FicheSociete_ListeCat.php?s=<?=$s?>&w=<?=$w?><? if(droit_di($droit)) echo "&droit=$droit";?>&prod="+id_produit+"&langue="+langue;
		var fenetre = window.open(url,"cat_<?=$s?>","width=500 height=300"+centered_param(500,300));
		fenetre.focus();
	}

	function check_produit(test){
		nb_eleme = document.forms["InfoSociete"].elements.length;
		for(i=0;i<nb_eleme;i++){
			if(document.forms["InfoSociete"].elements[i].type == "checkbox" && (document.forms["InfoSociete"].elements[i].name).indexOf("supp_")>=0){
				document.forms["InfoSociete"].elements[i].checked = test;
			}
		}
	}

	function supp_annonceur(idproduit) {
		if(!ficheBloquee(etat_fiche_global, profilModificateur)){
			var url = "FicheSociete_majSoc.php?s=<?=$s?>&w=<?=$w?>&profil=<?=$profil?>";
			var url2 = '';
			//Site Web
			if (document.getElementById('site_web')){
				document.getElementById('site_web').value = trim(document.getElementById('site_web').value);
				Web = document.getElementById('site_web').value;
				SVG_Web = document.getElementById('SVG_site_web').value;
				if (Web!=SVG_Web) {
					url2+= "&champs[Web]="+encodeURIComponent(Web);
				}
			}
			//Lien Visible
			if (document.getElementById('lien_visible')){
				document.getElementById('lien_visible').value = trim(document.getElementById('lien_visible').value);
				WebTag = document.getElementById('lien_visible').value;
				SVG_WebTag = document.getElementById('SVG_lien_visible').value;
				if (WebTag!=SVG_WebTag) {
					url2+= "&champs[WebTag]="+encodeURIComponent(WebTag);
				}
			}
			//Societe
			if (document.getElementById('nom_societe')){
				Nom = document.getElementById('nom_societe').value;
				SVG_Nom = document.getElementById('SVG_nom_societe').value;
				if (Nom!=SVG_Nom) {
					url2+= "&champs[Nom]="+encodeURIComponent(Nom);
				}
			}
			//Groupe
			if (document.getElementById('nom_groupe')){
				Groupe = document.getElementById('nom_groupe').value;
				SVG_Groupe = document.getElementById('SVG_nom_groupe').value;
				if (Groupe!=SVG_Groupe) {
					url2+= "&champs[Groupe]="+encodeURIComponent(Groupe);
				}
			}
			//Remarques sur la fiche
			if (document.getElementById('RemarqueSociete')){
				RemarqueSociete = document.getElementById('RemarqueSociete').value;
				SVG_RemarqueSociete = document.getElementById('SVG_RemarqueSociete').value;
				if (RemarqueSociete!=SVG_RemarqueSociete) {
					url2+= "&champs[RemarqueSociete]="+encodeURIComponent(RemarqueSociete);
				}
			}
			//Cad
			if (document.getElementById('cad')){
				LienCad = document.getElementById('cad').value;
				SVG_LienCad = document.getElementById('SVG_cad').value;
				if (LienCad!=SVG_LienCad) {
					url2+= "&champs[LienCad]="+encodeURIComponent(LienCad);
				}
			}
			// TCC 2007-08-09 Les urls trop longues faisaient planter l'appel ajax même en POST
			// Alors on décompose. Ticket 1019.
			if (url2!='') {
				sjaxIt(url+url2);
			}
			url = "FicheSociete_SuppAnnonceur.php?prod="+idproduit+"<? if($droit) echo "&droit=$droit";?>&s=<?=$s?>&w=<?=$w?>&max_produits=<?=$max_produits?>&profil=<?=$profil?>";
			var fenetre = window.open(url,"supp","resizable=yes,"+centered_param(500,150));
			fenetre.focus();
		}
		else{
			var fenetre = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
			fenetre.focus();
		}
	}

	function modif_idp(element_idp,lg,s,frame,web) {
		<? if(droit_di($droit) || droit_stag($droit)){ ?>
			idElem = element_idp.id;
			reg = new RegExp("_","g");
			decoupe = idElem.split(reg);
			idprod = decoupe[1];
			window.open("/restricted/FicheSociete_LoupeIDPLien.php?ext=Modification&idprod="+idprod+"&lg="+lg+"&droit=<?=$droit?>&s="+s+"&w=<?=$w?>&idpframe="+frame+"&web="+encodeURIComponent(web),"idp",centered_param(800,600));
		<?}
		else{?>
			loupe_idp(element_idp,lg,s,frame,web);
		<?}?>
	}

	function vider_idp(){
		leForm = document.getElementById("InfoSociete");
		nbElem = leForm.elements.length;
		data = "&s=<?=$s?>";
		reg = new RegExp("_","g");
		message = "Etes-vous sur de vouloir vider tous: ";
		for(var i=0;i<nbElem;i++){
			if(leForm.elements[i].type == "checkbox" && leForm.elements[i].checked){
				decoupe = leForm.elements[i].id.split(reg);
				if(decoupe[0]=="vider"){
					data += "&"+leForm.elements[i].id+"=1";
					if(decoupe[1] == "txt"){
						message += "\n - les IDP Texte en "+decoupe[2];
					}
					else
						message += "\n - les IDP Lien en "+decoupe[2];
				}
			}
		}
		if(confirm(message)){
			xmlhttp = xmlhttp_gen();
			date = new Date();
			data += "&r="+date.getTime();
			xmlhttp.open("POST","/restricted/FicheSociete_VideIDP.php?s=<?=$s?>&w=<?=$w?>",false);
			xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
			xmlhttp.send(data);
			if (xmlhttp.status==200) {
				if(xmlhttp.responseText != 1)
					alert("une erreur s'est produite");
				else{
					document.location.reload();
				}
			}
		}
	}

	function verif_url_idp(id){
		var url=document.getElementById(id).value;
		if(url!=''){
			x=url.indexOf('http://',0);
			y=url.indexOf('https://',0);
			if(x==-1 && y==-1){
				document.getElementById(id).value='http://'+url;
			}
		}
	}

	function popup_degrade(){
		var win_degrade = window.open('/restricted/popup_degrade.php?l=<?=$l?>&c=<?=$c?>&statutcom=<?=$StatutCom_societe?>&s=<?=$s?>&nomsoc=<?=rawurlencode($Nom_societe)?>', 'popup', 'menubar=no, status=no, scrollbars=no, resizable=yes,'+centered_param(900,400));
		win_degrade.focus();
	}
	/**
	 * ajout pour visualiser un lien idp pour un commercial
	 */
	function visualiser(id){
		var url=document.getElementById(id).value;
		if(url!='' && url!=undefined){
			target=document.getElementById('InfoSociete').target;
			document.getElementById('InfoSociete').target="_blank";
			open(url,"previsualiser");
			document.getElementById('InfoSociete').target=target;
		}
	}

	function type_bt(val) {
		if(val==1) {
			typ = "Pro";
		}
		else if(val==-1) {
			typ= "Part";
		}
		else if(val==2) {
			typ = "Part+Pro";
		}
		else {
			typ = "Aucun";
		}
		return(typ);
	}

	function save_Cache(s,assoTech,assoCom,nbProd,nbProdAbo,dateFinAbo,val_action) {
		document.forms["InfoSociete"].elements["type_valide"].value="cache";
		document.getElementById("aspiration_idp").value = "0";
		if(document.getElementById("majDateBox").checked){
			document.getElementById("majDate").value = "1";
		}
		else{
			document.getElementById("majDate").value = "0";
		}

		if(document.getElementById("maj2010Box").checked){
			document.getElementById("MAJ2010").value = "1";
		}
		else{
			document.getElementById("MAJ2010").value = "0";
		}

		document.getElementById("action").value=val_action;
		document.forms["InfoSociete"].submit();
	}



    /**
     * Outil : Retourne la position en X de l'objet l
     * par rapport au document
     */
    function getLeft(l){
      if(l !=undefined){
      	if (l.offsetParent) {
          return (l.offsetLeft + getLeft(l.offsetParent));
      	}
      	else{
          return (l.offsetLeft);
      	}
      }
    }

    /**
     * Outil : Retourne la position en Y de l'objet l
     * par rapport au document
     */
    function getTop(l){
      if(l !=undefined){
       if (l.offsetParent) {
          return (l.offsetTop + getTop(l.offsetParent));
       }
       else{
          return (l.offsetTop);
       }
      }
    }



	/**
	 * @theme Déclenche l'enregistrement temporaire de la fiche société.
	 * (ssi les niveaux de référencement de la société sont définis)
	 */
	function save_Temp(){
		document.forms["InfoSociete"].elements["type_valide"].value="valide";
		document.forms["InfoSociete"].elements["enreg"].value="1";
		document.forms['InfoSociete'].submit();
	}

	/**
	 * Ouvre la popup de modification de l'image du produit
	 */
	function modif_image(prod,soc,droit){
	    if(prod.indexOf('L')==0) typeImage = 'logo';
	    else typeImage = 'photo';
	    var url = '/restricted/FicheSociete_ModifImageProduit.php?prod='+prod+'&s=<?=$s?>&w=<?=$w?>&type_image='+typeImage+'&droit=<?php echo $droit.(empty($_REQUEST['AFFICH_REPORT'])?'\'':'+"&AFFICH_REPORT='.$_REQUEST['AFFICH_REPORT'].'"');?>;
	    var popup_produit = window.open(url,'photoproduit_'+prod,'width=1000 height=800 toolbars=no,scrollbars=yes');
	    popup_produit.focus();
	}
    /**
     * Ouvre la popup de zoom sur l'image
     */
    function zoom(limg){
        var url = "/restricted/FicheSocieteComparaison/zoomphoto.php?img="+limg<?=(empty($_REQUEST['AFFICH_REPORT'])?'':'+"&AFFICH_REPORT='.$_REQUEST['AFFICH_REPORT'].'"')?>;
        var fenetre = window.open(url,"zoom","scrollbars=no,menubar=no,directories=no,scrollbars=yes,resizable=yes"+centered_param(1100, 800));
        fenetre.focus();
    }
	/**
	 * Ouvre la popup de modification de l'image du produit
	 */
	function recadre_image(prod,soc,droit){
	    if(prod.indexOf('L')==0) typeImage = 'logo';
	    else typeImage = 'photo';
	    alert('ok1');
	    url = "/restricted/FicheSociete_ImageProduitRecadrer.php?directRecadrer=1&todo=recadrer&prod="+prod+"&type_image="+typeImage+"&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=&actionDirecte=1";
	    var popup_produit = window.open(url,'recadreproduit_'+prod,'width=1000 height=800 toolbars=no,scrollbars=yes');
	    popup_produit.focus();
	}

     function menu_gestion_des_images(elem){
	    var r = recupere_id_prod(elem);
	    modif_image(r[0],r[1],r[2]);
	 }
	function menu_appercu(elem){
		var regex = /zoomImage/;
		if(elem.getAttribute("onclick") && elem.getAttribute("onclick").match(regex)) {
			eval(elem.getAttribute("onclick"));
			return true;
		}
	    var r = recupere_id_prod(elem);
	    zoom(r[0]);
	}
	function menu_recadrer(elem){
	    var r = recupere_id_prod(elem);
	    recadre_image(r[0],r[1],r[2]);

	}
	function recupere_id_prod(elem){
	    var elemID = elem.id;
	    var reg = new RegExp("_","g");
	    var decoupe = elemID.split(reg);
	    var r = new Array();
	    r[0] = decoupe[1];
	    r[1] = decoupe[2];
	    r[2] = (decoupe[3]=='null')?"":decoupe[3];
	    return r;
	}


//]]>
<?php
$out = ob_get_clean();
Application::getPage()->getCSM()->registerStartEval('FicheSociete.js.php', $out);
?>
