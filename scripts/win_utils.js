function windowHeight() {
    return  window.innerHeight != null?window.innerHeight : document.documentElement && document.documentElement.clientHeight ?  document.documentElement.clientHeight : document.body != null? document.body.clientHeight : null;
}
function centered_param(w,h){
	var win_left = (screen)?(screen.width - w) / 2 : 0;
	var win_top = (screen)?((screen.height - h) / 2 - 40 ): 0;
	return " left="+win_left+",top="+win_top+",width="+w+", height="+h+" ";
}
function mini_popup_param(){
	return "toolbar=0, location=0, directories=0, status=0, menubar=0, scrollbars=0, resizable=1";
}
function centered_x(w,h){
	var myversionInfo=detectDoctype();
    // try good method standard xhtml compliant
    if(document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight) && typeof(myversionInfo)!=null && myversionInfo=='XHTML'){
		return ((document.documentElement.clientWidth - w) / 2)+document.documentElement.scrollLeft;
    }
    else{
		// now bad method : quirck mode (public site)
		var innerWidth = document.body.clientWidth;
		var win_top = (window)?(innerWidth - w) / 2 : 0;
		return win_top + document.body.scrollLeft;
	}
}
function centered_y(w,h){
	var myversionInfo=detectDoctype();
	// try good method standard xhtml compliant
    if(document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight) && typeof(myversionInfo)!=null &&  myversionInfo=='XHTML'){
    	return ((document.documentElement.clientHeight - h) / 2)+document.documentElement.scrollTop;
    }
    else{
		// now bad method : quirck mode (public site)
		var innerHeight = document.body.clientHeight;
		var win_top = (window)?(innerHeight - h) / 2 : 0;
		return win_top + document.body.scrollTop;
	}
}
function max_height(h){
	var screen_height = (screen)?(screen.height):(800);
	var wished_h = screen_height * 0.85;
	if(wished_h<h) wished_h=h;
	return wished_h;
}

function max_size(w_percent,h_percent){
	var screen_height = (screen)?(screen.height):(800);
	var screen_width = (screen)?(screen.width):(600);

	wished_w = screen_width * w_percent;
	wished_h = screen_height * h_percent;

	return centered_param(wished_w,wished_h);
}

function plein_ecran(){
    window.moveTo(0,0);
    window.resizeTo(screen.availWidth,screen.availHeight-3);
    //window.resizeTo(screen.availWidth,screen.availHeight);
}
function setMaxHeight(id, diff){
	var height_px = 700;
	if(window.innerHeight){
		height_px = window.innerHeight;
	}
	else{
		if(document.body.offsetHeight){
			height_px = document.body.offsetHeight;
		}
		else{
			if(document.body.clientHeight){
				height_px = document.body.clientHeight;
			}
		}
	}

	height_px -= diff + 5;
	document.getElementById(id).style.height = height_px+'px';
}
/** Retaille la popup a la taille du contenu */
function retaille(nomDiv){
	var x_div = document.getElementById(nomDiv).offsetWidth;
	var y_div = document.getElementById(nomDiv).offsetHeight;
	var x = Math.min(x_div+50,screen.availWidth);
	var y = Math.min(y_div+110,screen.availHeight); //reglage totalement arbitraire !!! il faudrait connaitre la hauteur
	//window.status = 'x_div = '+x_div+' , y_div = '+y_div+' -- x = '+x+' , y = '+y;
	window.resizeTo(x,y);
	window.focus();
}

function surchargerEvenement( obj, type, fn ) {
    if( obj.attachEvent ) {
        obj['e'+type+fn] = fn;
        obj[type+fn] = function(){obj['e'+type+fn]( window.event );}
        obj.attachEvent( 'on'+type, obj[type+fn] );
    }
    else{
        obj.addEventListener( type, fn, false );
    }
}

function dechargerEvenement( obj, type, fn ) {
    if ( obj.detachEvent ) {
        obj.detachEvent( 'on'+type, obj[type+fn] );
        obj[type+fn] = null;
    }
    else{
        obj.removeEventListener( type, fn, false );
    }
}

function surchargerEvenement_old(conteneur, evenement, maFonction){
	//ajout de cette fonction proprement au window.onload
	if(typeof conteneur.attachEvent != "undefined") {   //.. win/ie
	   conteneur.attachEvent("on"+evenement, maFonction);
	}
	else if(typeof conteneur.addEventListener != "undefined"){    //.. gecko, safari, konqueror and standard
		conteneur.addEventListener(evenement, maFonction, false);
	}
	else{
		var oldon = eval('conteneur.on'+evenement);
		if (eval('typeof conteneur.on'+evenement+' != "function"')){
			eval('conteneur.on'+evenement+' = maFonction');
		}
		else {
			eval('conteneur.on'+evenement+' = function(){oldon();maFonction();}');
		}
	}
}
function detectDoctype(){
	var re=/\s+(X?HTML)\s+([\d\.]+)\s*([^\/]+)*\//gi;
	if(typeof document.namespaces != "undefined"){
		if(document.all[0].nodeType==8)
			re.exec(document.all[0].nodeValue);
		else
			return null;
	}
	else{
		if(document.doctype != null)
			re.exec(document.doctype.publicId);
		else
			return null;
	}
	return RegExp.$1;
}