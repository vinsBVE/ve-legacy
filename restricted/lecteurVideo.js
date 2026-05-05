var divPopUp = 'undefined';
var ns = Boolean(document.layers);
var ie = Boolean(document.all);
var ns6 = Boolean(document.getElementById) && !ie;
var so = 'undefined';
var videoPlayerShown = false;
/**
* Initialisation du lecteur
*/
function initialisation() {

  //renvoi vrai si a pu s'initialiser correctement
  if(!ns && !ie && !ns6){
    return false;
  }

//changed by Thin for Redmine #333 where video cannot be played on FicheSociete.php page and Product page
  divPopUp = document.getElementById(jsVideoVarArray.idLecteur);
  return true;
}

/**
* Fonction pour l'enregistrement des stats video en ajax
*/
function registerVideoStat(idVideo, idObjetAssocie, sourceType, s) {

  // Url pour envoyer les stats et objet ajax associe
  var urlStatVideo = '/scripts/registerVideoStats.php';
  var ajax = xmlhttp_gen();
  ajax.open('POST', urlStatVideo);
  // CallBack ajax
  ajax.onreadystatechange = function() {
    var resultText;
    var resultObject;
    var context = jsVideoVarArray.context;
    if (ajax.readyState == 4) {
      eval('var resultObject = '+ajax.responseText);
      if (!resultObject.result && context == 'DEV') {
         alert(resultObject.error);
      }
    }
  }

  // Object dans lequel on envoit les infos qui nous interesse.
  var videoInfo = new Object();
  videoInfo.idVideo = idVideo;
  videoInfo.idVisit = false;
  videoInfo.tableIndex = false;

  // On recupere l'idVisite. Il faut que la fonction getIdVisite() de societe.js.php existe.
  // sinon c'est qu'on a un probleme de toute facon
  if (typeof window.getIdVisit != 'undefined') {
     videoInfo.idVisit = getIdVisit(sourceType, idObjetAssocie);
  }

  // On construit l'index de la table Visite a partir de l'indentifiant de la societe
  // dans le formulaire cache. On verifie que le formulaire existe bien et qu'il a bien
  // une valeur pour la societe en question.
  if(s==null){
    var hiddenForm = document.redirect_form;
    if (typeof hiddenForm != 'undefined') {
      if (hiddenForm.s.value != '') {
        var idSociete = hiddenForm.s.value;
        videoInfo.tableIndex = idSociete.substring(idSociete.length - 4);
      }
    }
  }
  else{
    var idSociete = s;
    videoInfo.tableIndex = idSociete.substring(idSociete.length - 4);
  }

  // Data a envoyer en post a la page.
  var postData = 'videoInfo=' + encodeURIComponent(toJsonString(videoInfo));
  // Reglage des headers de la requete
  ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  ajax.setRequestHeader("Content-length", postData.length);
  ajax.setRequestHeader("Connection", "close");

  // Envoi.
  ajax.send(postData);
}

/**
* Factorisation du code de lecture video pour lectureVideoSitePublique()
* et lectureVideoSimple() (on ne peut pas appeller cet fonction lectureVideo
* car il y a deja une fonction avec le meme nom plus bas
* appellee depuis la fiche societe).
*
* @param int idVideo identifiant de la video
* @param int idObjetAssocie Identifiant de l'objet associe a la video
* @param string sourceType Type de la source pour le click pour affichage (Produit, Presse....)
* @param type Type de lecture (public, ou simple)
*/
var typeLectureGlobal = null;
function metaLectureVideo(idVideo, idObjetAssocie, sourceType, typeLecture, s , idExt) {
  // On enregistre les stats pour la video qu'on est en train d'afficher
  // seulement si on a tous les parametres.
  if(divPopUp=='undefined'){
    initialisation();
  }
  typeLectureGlobal = typeLecture;
  if (idObjetAssocie != null && sourceType != null) {
    if(s!=null){
      registerVideoStat(idVideo, idObjetAssocie, sourceType,s);
    }
    else{
      registerVideoStat(idVideo, idObjetAssocie, sourceType);
    }
  }
  self.videoPlayerShown = true;
  placeVideoPlayer(); // function called outside this script [MDZ 2009-05-07]
  if (typeof divPopUp !='undefined'){
    document.getElementById(jsVideoVarArray.idLecteur).style.display = "";
    setTimeout("construitVideo("+idVideo+", 'videos' ,'"+idExt+"')",100);
  }
}
/**
 *  [MDZ 2009-05-07]
* placeVideoPlayer() moves the video player to the center of the window
* this function is called by page_content_div_resize() called itself by window.onresize event (regroupe.js)
*/
function placeVideoPlayer(){ // patched :/
	if( (page = document.getElementById('page_content_div')) != null ){
		if (typeLectureGlobal == 'public') {
			xOffset = 200;
			yOffset = 100;
		}
		else{
			xOffset = 0;
			yOffset = 0;
		}
		divPopUp.style.left = parseInt(centered_x(jsVideoVarArray.wVideo+jsVideoVarArray.marge,jsVideoVarArray.hVideo+jsVideoVarArray.marge)-xOffset)+'px';
	    divPopUp.style.top = parseInt(centered_y(jsVideoVarArray.wVideo+jsVideoVarArray.marge,jsVideoVarArray.hVideo+jsVideoVarArray.marge)-yOffset) + page.scrollTop+'px';
    }
	else{
		if( document.documentElement && document.documentElement.scrollTop > 0 ){
			scrollTop = document.documentElement.scrollTop;
		}
		else if( document.body.scrollTop > 0 ){
			scrollTop = document.body.scrollTop;
		}
		else{
			scrollTop = 0;
		}
		if( document.documentElement && document.documentElement.clientHeight > 0 ){
			clientHeight = document.documentElement.clientHeight;
		}
		else if( document.body.clientHeight > 0 ){
			clientHeight = document.body.clientHeight;
		}
		else{
			clientHeight = 0;
		}
        divPopUp.style.position = "fixed";
		divPopUp.style.left = parseInt(centered_x(jsVideoVarArray.wVideo+jsVideoVarArray.marge,jsVideoVarArray.hVideo+jsVideoVarArray.marge))+'px';
        divPopUp.style.top = "150px";

	}
}

/**
* Lecture simple de la video (depuis l'interface restricted)
*
* Note: pas sur que cette fonction soit encore utilisee...
* @param int idVideo Identifiant de la video
* @param int idObjetAssocie Identifiant de l'objet associe a la video
* @param string sourceType Type de la source pour le click pour affichage (Produit, Presse....)
*/
function lectureVideoSimple(idVideo, idObjetAssocie, sourceType , extvideo){
  metaLectureVideo(idVideo, idObjetAssocie, sourceType, 'simple' , null ,extvideo);
}

/**
* Cache le lecteur video
*/
function cache(){
  self.videoPlayerShown = false;
  document.getElementById(jsVideoVarArray.idLecteur).style.display = "none";
  document.getElementById('divBloquante_'+jsVideoVarArray.idLecteur).style.display = "none";
  document.getElementById('divLecteur').innerHTML = jsVideoVarArray.messageAttente;
}

/**
* Affichage de la div bloquante pendant la lecture
*/
function afficheDivBloquante(){
  //dans le cas de l'affichage dans le stand de l'annonceur
  if( (page_content = document.getElementById('page_content_div')) != null ){
	  page = page_content;
  }
  else{
	  page = document.body;
  }
  document.getElementById('divBloquante_'+jsVideoVarArray.idLecteur).style.height = page.scrollHeight+'px';
  document.getElementById('divBloquante_'+jsVideoVarArray.idLecteur).style.width = page.scrollWidth+'px';
  document.getElementById('divBloquante_'+jsVideoVarArray.idLecteur).style.display = "";
}


/**
* fonction de lecture video utilisee dans les FichesSociete
*/
function lectureVideo(idVideo, idProduit, langue, typeVideo, extVideo){
  document.getElementById('lecteurVideo_idVideo').value = idVideo;
  document.getElementById('lecteurVideo_idProduit').value = idProduit;
  document.getElementById('lecteurVideo_langue').value = langue;
  document.getElementById('lecteurVideo_typeVideo').value= typeVideo;

  if (idVideo!='-1'){
    // On passe les parametres null pour etre sur de ne pas
    // lancer l'appel ajax pour l'enregistrement des stats
    lectureVideoSimple(idVideo, null, null, extVideo);
  }
  else{
    if (jsVideoVarArray.nouvelleVideoAuthorise){
    	ajouter(idVideo, idProduit, langue, typeVideo);
    }
  }
}
function setJsVideoVarArray(compID,compW){
	jsVideoVarArray.s = compID;
	jsVideoVarArray.w = compW;
}
/**
* fonction de lecture de la video originale s'il s'agit d'un flv
*/
function lectureFlvOriginal(idVideo, idProduit, langue , extVideo ){
    if(divPopUp=='undefined'){
    initialisation();
  }

  self.videoPlayerShown = true;
  placeVideoPlayer(); // function called outside this script [MDZ 2009-05-07]
  if (typeof divPopUp !='undefined'){
    document.getElementById(jsVideoVarArray.idLecteur).style.display = "";
    }
    setTimeout("construitVideo("+idVideo+", 'video-vo' ,'"+extVideo+"')",100);
}

/**
 * Lance le player de la video 360.
 *
 * @return void
 */
function playVideo360(idVideo, idProduit, langue , extVideo) {
  if(divPopUp=='undefined'){
    initialisation();
  }

  self.videoPlayerShown = true;
  placeVideoPlayer();
  if (typeof divPopUp != 'undefined'){
    document.getElementById(jsVideoVarArray.idLecteur).style.display = "";
    setTimeout("construitVideo("+idVideo+", 'videos-360' ,'"+extVideo+"')",100);
  }
}

/**
* Construction de la video
*
* @param int idVideo Identifiant de la video
* @param string idRep repertoire de la video
* @param string extVideo Extention de la video
*/
function construitVideo(idVideo, idRep , extVideo){
  var hauteurBoutonFermer = 50;

  afficheDivBloquante();

//recuperation des dimensions de la video

    var urlFic = '/restricted/ajax.getVideoDim.php?idVideo='+idVideo;
    $.ajax({
        "type": "GET",
        "url": urlFic,
        success: function(response) {
            if (response != '-1') {
              var dims = response.split('x');
              wVideo = parseInt(dims[0]);
              hVideo = parseInt(dims[1]);
              /**
               * ISSUE#5704 Move 4 lines of code below to line 299 to re-adjust the dimensions of video displayers for different languages
               */
            } else {
              wVideo = jsVideoVarArray.wVideo;
              hVideo = parseInt(jsVideoVarArray.hVideo);
            }

            document.getElementById('divLecteur').style.width = wVideo+'px';
            document.getElementById('divLecteur').style.height = hVideo+'px';

            document.getElementById(jsVideoVarArray.idLecteur).style.width = wVideo+'px';
            document.getElementById(jsVideoVarArray.idLecteur).style.height = (hVideo+hauteurBoutonFermer)+'px';

            var jwplayerParams = {
                html5player: "https://video." + HeadGlobalJsVar_myDomain + "/lib/jwplayer/players/jwplayer.html5.js",
                flashplayer: "https://video." + HeadGlobalJsVar_myDomain + "/lib/jwplayer/players/jwplayer.flash.swf",
                autostart: true,
                file: HeadGlobalJsVar_searchBaseUrlVideo + "/video_" + HeadGlobalJsVar_SITE_ID + "/" + idRep + "/" + idVideo + "." + extVideo,
                height: hVideo,
                width: wVideo
            };

            // Lancement du lecteur vidéo.
            jwplayer("divLecteur").setup(jwplayerParams);
        },
        error: function(response) {
            throw new Error("Erreur lors du chargement de l'ajax [" + urlFic + "]");
        }
    });

}

function ajouter(idVideo, idProduit, langue, typeVideo){
  date = new Date();
  idPopUp = 'AjoutVideo_'+idProduit+'_'+typeVideo+'_'+langue;
  hauteur = jsVideoVarArray.droit=='' ? 400 : 450;
  r = vePopup.open('/restricted/FicheSociete_NouvelleVideo.php?s='+jsVideoVarArray.s+'&w='+jsVideoVarArray.w+'&idVideo='+idVideo+'&p='+idProduit+'&droit='+jsVideoVarArray.droit+'&profil='+jsVideoVarArray.profil+'&type_video='+typeVideo+'&lgVideo='+langue, idPopUp, 'resizable=yes,'+centered_param(400,hauteur))
  r.focus();
}
function supprimer(idVideo){
  r = vePopup.open('/restricted/FicheSociete_SupprimerVideo.php?id='+idVideo+'&s='+jsVideoVarArray.s+'&w='+jsVideoVarArray.w+'&profil='+jsVideoVarArray.profil,'noname','resizable=yes,width=400 height=190 top=10 left=10');
  window.focus();
  cache();
}

if (typeof(jsVideoVarArray) != "undefined") {
    window.onload=initialisation;
}

function clickMenuAjouter(){
  idVideo = document.getElementById('lecteurVideo_idVideo').value;
  idProduit = document.getElementById('lecteurVideo_idProduit').value;
  langue = document.getElementById('lecteurVideo_langue').value;
  typeVideo= document.getElementById('lecteurVideo_typeVideo').value;
  ajouter(idVideo, idProduit, langue, typeVideo);
}
function clickMenuSupprimer(confirmationMessage){
  idVideo = document.getElementById('lecteurVideo_idVideo').value;
  if(confirm(confirmationMessage)){
    supprimer(idVideo);
  }
}

/**
* Fonction qui modifie le onclick d'un element pour qu'il pointe vers la popup de nouvelle video
* Appelée par la popup de suppression de video car elle n'a pas directement acces au onclick
*/
function lectureVideoRAZ(inputId, idProduit, langue, typeVideo ) {
    document.getElementById( inputId ).onclick= function () { lectureVideo( '-1', idProduit, langue, typeVideo); }
}

////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////

// some variables to save
var currentPosition;
var currentVolume;
var currentItem;


function getUpdate(typ,pr1,pr2,pid) {
  if(typ == "time") { currentPosition = pr1; }
  else if(typ == "volume") { currentVolume = pr1; }
  else if(typ == "item") { currentItem = pr1; setTimeout("getItemData(currentItem)",100); }
  var id = document.getElementById(typ);
  id.innerHTML = typ+ ": "+Math.round(pr1);
  pr2 == undefined ? null: id.innerHTML += ", "+Math.round(pr2);
  if(pid != "null") {
    document.getElementById("pid").innerHTML = "(received from the player with id <i>"+pid+"</i>)";
  }
}
// These functions are caught by the feeder object of the player.
function loadFile(obj) { thisMovie("flvplayer").loadFile(obj); };
function addItem(obj,idx) { thisMovie("flvplayer").addItem(obj,idx); }
function removeItem(idx) { thisMovie("flvplayer").removeItem(idx); }
//la div data n'existe pas ici, mais si on veut recuperer
// des donnees du lecteur, il faudrait la creer
function getItemData(idx) {
  /*
  var obj = thisMovie("flvplayer").itemData(idx);
  var nodes = "";
  for(var i in obj) {
  nodes += "<li>"+i+": "+obj[i]+"</li>";
  }
  document.getElementById("data").innerHTML = nodes;
  */
}
// This is a javascript handler for the player and is always needed.
function thisMovie(movieName) {
  if(navigator.appName.indexOf("Microsoft") != -1) {
    return window[movieName];
  } else {
    return document[movieName];
  }
}
