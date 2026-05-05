/**
 * Insert une div dans le dom de l'élément à recouvrir et place un div transparent
 * @param {Object} arecouvrir id de l'objet à recouvrir
 * @param {string} messageWait le message à afficher
 */
function afficherWaitingNextGen(arecouvrir, messageWait){
    lazonerecouvrir = document.getElementById(arecouvrir);
	var hauteurbox = lazonerecouvrir.offsetHeight;
	var margintopimg = Math.round(hauteurbox / 2) -24;
	afficherWaitingNextGenManual(arecouvrir, messageWait, margintopimg);
}

/**
 * Insert une div dans le dom de l'élément à recouvrir et place un div transparent 
 * @param {Object} arecouvrir id de l'objet à recouvrir
 * @param {string} messageWait le message à afficher
 * @param {string} margintopimg la marge supérieure de l'image du loader
 */
function afficherWaitingNextGenManual(arecouvrir, messageWait, margintopimg){
    lazonerecouvrir = document.getElementById(arecouvrir);
	var hauteurbox = lazonerecouvrir.offsetHeight;
	var widthbox = lazonerecouvrir.offsetWidth+3;
	// on va créer notre magnifique box et l'ajouter dans le DOM	
	var divwait = document.createElement('DIV');
	divwait.id = "BoxWaiting";
	divwait.className = 'boxwaiting';
	divwait.style.display = "block";
	divwait.style.zIndex = "2000";
	divwait.style.width = widthbox+"px";
	divwait.style.height = hauteurbox+"px";
	divwait.style.top = getTop(lazonerecouvrir)+"px";
	divwait.style.left = getLeft(lazonerecouvrir)+"px";
	// la petite image qui est trop stylée web 2.0
	var monimg = document.createElement('IMG');
	monimg.src = 'https://img.directindustry.com/images_di/2ai/wait24.gif';
	monimg.style.marginTop = margintopimg+"px";
	divwait.appendChild(monimg);
	// on saute une ligne
	var espace = document.createElement('BR');
	divwait.appendChild(espace);
	// on saute une deuxième ligne	
	var espace = document.createElement('BR');
	divwait.appendChild(espace);
	// on ajoute le texte qui précise pourquoi on attend
	var monspan = document.createElement('SPAN');    
	var texte = document.createTextNode(messageWait);
	monspan.appendChild(texte)
    divwait.appendChild(monspan);
	// on met le tout au bout de notre document.
	document.body.appendChild(divwait);
}

/**
 * Permet de détruire le noeud DOM représentant la waitingBox, même si il n'existe pas
 */
function cacherWaitingNextGen(){
	try{
		document.getElementById('BoxWaiting').parentNode.removeChild(document.getElementById('BoxWaiting'));
	}
	catch(e){
		var mess_error=e.message;
	}
}
/**
 * Permet de récuppérer la position x d'un élément par rapport au document.
 * @param {Object} l l'objet dont on cherche la position
 */
function getLeft(l){
	if (l.offsetParent){
		return (l.offsetLeft + getLeft(l.offsetParent));
	} 
	else{
		return (l.offsetLeft);
	} 
}
/**
 * Permet de récuppérer la position y d'un élément par rapport au document.
 * @param {Object} l l'objet dont on cherche la position
 */
function getTop(l){
	if (l.offsetParent){
		return (l.offsetTop + getTop(l.offsetParent));
	} 
	else{
		return (l.offsetTop);
	} 
}
