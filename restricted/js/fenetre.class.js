/**
 * Une petite classe permettant d'afficher une fenêtre
 */
var Fenetre = function(id,content,cheminimg,width, height, left, top, title){
	// Nom du contact de la balle
	this.ID=id;
	// adresse email du contact
	this.Content=content;
	// le chemin des images
	this.lechemindesimages=cheminimg;
	// largeur de base
	this.largeur=width;
	// hauteur de base
	this.hauteur=height;
	// positionY
	this.positionY=top;
	// position X
	this.positionX=left;
	// titre de la fenêtre
	this.title=title;
	// la fenêtre quand elle est créée
	this.madiv=null;
	// le contenu de la fenêtre
	this.contentdiv=null;
	// ça sert à savoir si la fenêtre est minimisée ou pas
	this.isMinimize=false;
	this.sourisX=null;
	this.sourisY=null;
	this.droitdebouger=false;
	// le texte du alt de minimize
	this.altminimize='minimize';
	// le texte du alt de close
	this.altclose='close';
}

Fenetre.prototype.retailler = function(w,h){
	this.largeur = w;
	this.hauteur = h;
	document.getElementById(this.ID).style.width = this.largeur+'px';
	document.getElementById('Content_'+this.ID).style.height=this.hauteur+'px';
	document.getElementById('TopBar_'+this.ID).style.width= this.largeur+'px';
	document.getElementById('iframe'+this.ID).style.width= this.largeur+2+'px';
	document.getElementById('iframe'+this.ID).style.height= this.hauteur+42+'px';
	
}

Fenetre.prototype.deplacer = function(x,y){
	
	this.positionX = x;
	this.positionY = y;
	document.getElementById(this.ID).style.top = this.positionY+'px';
	document.getElementById(this.ID).style.left = this.positionX+'px';
}


Fenetre.prototype.afficher = function(){
    var div = document.createElement('DIV');
    div.className = 'windows_jeff';
	div.style.top=this.positionY+'px';
	div.style.left=this.positionX+'px';
	div.style.width=this.largeur+'px';
	div.id=this.ID;
	// le haut de la fenêtre
    var topDiv = document.createElement('DIV');
    topDiv.className = 'windows_jeff_top';
	topDiv.id='TopBar_'+this.ID;
	topDiv.target=this;

	document.documentElement.target=this;
    document.documentElement.onmouseup = function(){
		this.target.stopmove();
	}
	topDiv.onmouseup = function(){
		this.target.stopmove();
	}	
	topDiv.onmousedown = function(){
		this.target.startmove();
	}

	topDiv.style.width=this.largeur+'px';

	// le div contenant les deux boutons minimize et close
    var buttonDiv = document.createElement('DIV');
    buttonDiv.className = 'top_buttons';

	// l'image permettant de minimiser la fenêtre
    /*
    var img = document.createElement('IMG');
    img.src = this.lechemindesimages+'minimize.gif';
    img.id='minimize_'+this.ID;
	img.target=this;
	img.alt=this.altminimize;
	img.className = 'minimizeButton';
	img.onclick =function(){
		this.target.minimize();
	} 
    buttonDiv.appendChild(img);
    */
	// l'image permettant de détruire la fenêtre
    var img = document.createElement('IMG');
    img.id='UnicityClosedButn'+this.ID;
    img.src = this.lechemindesimages+'close.gif';
    img.className = 'closeButton';
	img.target=this;
	img.alt=this.altclose;
	img.onclick = function(){
		this.target.detruire();
	};
    buttonDiv.appendChild(img);
    
	// l'image servant de décoration à droite
    var img = document.createElement('IMG');
    img.src = this.lechemindesimages+'top_right2.gif';
    img.style.height='30px';
    img.style.width='5px';
	img.className = 'decoDroite';
    buttonDiv.appendChild(img);

    topDiv.appendChild(buttonDiv);
    
	// l'image de décoration de gauche qui donne du relief
    var img = document.createElement('IMG');
    img.src =this.lechemindesimages+ 'top_left2.gif';
    img.align = 'left';
    topDiv.appendChild(img);
    
	// le titre de la fenêtre
    var titlewindow = document.createTextNode(this.title);
    topDiv.appendChild(titlewindow);
    topDiv.onselectstart=function(){return false;};
    div.appendChild(topDiv);
    
	// une div pour les controler tous
    var middleDiv = document.createElement('DIV');
    middleDiv.className = 'windows_jeff_Middle';
    div.appendChild(middleDiv);
    
	// La div servant pour le contenu de la fenêtre
    var contentDiv = document.createElement('DIV');
	contentDiv.style.height=this.hauteur+'px';
	contentDiv.id='Content_'+this.ID;
    contentDiv.className = 'windows_jeff_Content';
    //contentDiv.appendChild(this.Content);
	middleDiv.appendChild(contentDiv);
    
	// La div servant de bas de fenêtre
    var bottomDiv = document.createElement('DIV');
    bottomDiv.className = 'windows_jeff_bottom';
    div.appendChild(bottomDiv);
    
	// L'image permettant de retailler la fenêtre à la souris 
/*
    var img = document.createElement('IMG');
    img.src = this.lechemindesimages+'bottom_right.gif';
	img.id='Resize_'+this.ID;
    img.className = 'resizeImage';
	//img.onmousedown = initResizeWindow;
    bottomDiv.appendChild(img);
 */  

    this.madiv=div;
    //document.getElementById('DebugLienInfo').appendChild(div);
    //    document.body.insertBefore(div,document.body.firstChild);
    patchiframe=document.createElement('IFRAME');
    patchiframe.className = 'windows_jeff';
    patchiframe.style.border='0px';
    patchiframe.style.top=this.positionY+'px';
    patchiframe.style.left=this.positionX-1+'px';
    patchiframe.style.width=this.largeur+2+'px';
    patchiframe.style.height=this.hauteur+42+'px';
    patchiframe.id='iframe'+this.ID;
    patchiframe.style.Zindex=185;
    document.body.appendChild(patchiframe);
    document.body.appendChild(div);
};
Fenetre.prototype.detruire = function(){
	try{
		this.madiv.parentNode.removeChild(this.madiv);
		document.body.removeChild(document.getElementById('iframe'+this.ID));
	}
	catch(e){
		var mess_error=e.message;
	}
};
Fenetre.prototype.minimize = function(){
	//
    if (this.isMinimize) {
		this.isMinimize=false;
		document.getElementById('Content_'+this.ID).style.display = 'block';
		//document.getElementById('Resize_'+this.ID).style.display = 'block';
        document.getElementById('minimize_'+this.ID).src=this.lechemindesimages+'minimize.gif';
		document.getElementById('iframe'+this.ID).style.height= document.getElementById(this.ID).offsetHeight+'px';
    }
    else {
		this.isMinimize=true;
		document.getElementById('Content_'+this.ID).style.display = 'none';
		//document.getElementById('Resize_'+this.ID).style.display = 'none';
       	//document.getElementById('minimize_'+this.ID).src=this.lechemindesimages+'maximize.gif';
		document.getElementById('iframe'+this.ID).style.height= document.getElementById(this.ID).offsetHeight+'px';

    }
};
Fenetre.prototype.cache = function(){
		document.getElementById(this.ID).style.display = 'none';
		document.getElementById('iframe'+this.ID).style.display = 'none';
};
Fenetre.prototype.startmove = function(){
    // déclenché par un mousedown sur le div
	// on setup les var glovales
	souX=x;
	souY=y;
	id=this.ID;
	posX=this.positionX;
	posY=this.positionY;
	droitdebouger=true;
};
Fenetre.prototype.stopmove = function(){
	// déclenché par un mouseup sur le document
	if(droitdebouger){
		this.positionX=posX-souX+x;
		this.positionY=posY-souY+y;
		document.getElementById('iframe'+this.ID).style.height= document.getElementById(this.ID).offsetHeight+'px';
		if(this.positionY>0){
			document.getElementById(this.ID).style.top = this.positionY+'px';			
			document.getElementById('iframe'+this.ID).style.top = this.positionY-1+'px';			
		}
		if(this.positionX>0){
			document.getElementById(this.ID).style.left=this.positionX+'px';
			document.getElementById('iframe'+this.ID).style.left=this.positionX-1+'px';
		}
		droitdebouger=false;
	}
};
Fenetre.prototype.addContent = function(content){
	//on vide le div ou on ajoute le contenu
	try{
		lediv=document.getElementById('Content_'+this.ID);
		lediv.appendChild(content);
	}
	catch(e){
		var mess_error=e.message;
	}
};
Fenetre.prototype.delContent = function(content){
	//on vide le div ou on ajoute le contenu
	try{
		lediv=document.getElementById('Content_'+this.ID);
		while( letr.firstChild ) {
    		letr.removeChild( letr.firstChild );
		}
	}
	catch(e){
		var mess_error=e.message;
	}
};

Fenetre.prototype.setTitle = function(title){
	this.title = title;
};
// des fonctions nécessaires au bon fonctionnement du système

// on bouge qu'un seul élément en même temps dont l'id est dans la variable globale id
var y;
var x;
var droitdebouger=false;
var id;
var posX;
var posY;
var souX;
var souY;
var DocRef;
/**
 * Fonction permettant de récuppérer la position du curseur de la souris
 * quelque soit le navigateur et de lmettre les coordonnées dans les variables
 * globales x et y
 * associé à l'évènement onmousemove de la souris
 */
function get_position(e){
	//Cas firefox (entre autres)
	if( e && e.target){
		x = e.pageX;
		y = e.pageY;
	}
	else{
		x = event.clientX +DocRef.scrollLeft-2;
		y = event.clientY +DocRef.scrollTop-2;
	}
	if(droitdebouger){
		document.getElementById('iframe'+id).style.left = posX-souX-1+x+'px';
		document.getElementById(id).style.left = posX-souX+x+'px';
		document.getElementById('iframe'+id).style.top = posY-souY-1+y+'px';
		document.getElementById(id).style.top = posY-souY+y+'px';
		document.getElementById('iframe'+id).style.height= document.getElementById(id).offsetHeight+'px';
	}
}
function cancelEvent(){
	return !droitdebouger;
}
function getLeft(l){
	if (l.offsetParent) return (l.offsetLeft + getLeft(l.offsetParent));
	else return (l.offsetLeft);
}
function getTop(l){
	if (l.offsetParent) return (l.offsetTop + getTop(l.offsetParent));
  	else return (l.offsetTop);
}
var oldwindowonload = document.onload;
window.onload=function(){
	if(document.documentElement && document.documentElement.clientWidth){
		DocRef = document.documentElement;
	}
	else {
		DocRef = document.body;
	}
	DocRef.onmousemove = get_position;
	var oldondragstart = DocRef.ondragstart;
	if (typeof DocRef.ondragstart != 'function'){
		DocRef.ondragstart = cancelEvent;
	} 
	else {
		DocRef.ondragstart = function(){
			oldondragstart();
			cancelEvent();
		}
	}
	var oldonselectstart = DocRef.onselectstart;
	if (typeof DocRef.onselectstart != 'function'){
		DocRef.onselectstart = cancelEvent;
	} 
	else {
		DocRef.onselectstart = function(){
			oldonselectstart();
			cancelEvent();
		}
	}	
	if (typeof oldwindowonload == 'function'){
		oldwindowonload();
	}
}
