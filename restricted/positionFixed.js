var nb_step=1;
var refresh=25;

var el_top_start = 0;
var el_left_start = 0;

document.write("<script src='/restricted/js/tools.common.js'></script>");


/*
l'élément ne bouge pas (xDepart, yDepart) tant qu'il reste dans l'écran
dés qu'il sort, il bouge ()  pour rester au bord de l'écran
*/
function resteDansEcran(id, sens, xDepart, yDepart, idCouverture){
	var couverture = (idCouverture!='') ? document.getElementById(idCouverture) : false;
	var xMax = parseInt(getLeft(couverture) + couverture.offsetWidth);
	var yMax = parseInt(getTop(couverture) + couverture.offsetHeight);
	if(sens=='vertical' || sens=='2D'){
		var ydiff = el_top_start - document.documentElement.scrollTop;
		if(ydiff!=0){
			if(ydiff >0){
				movey=Math.ceil(ydiff/nb_step);
				el_top_start-=movey
			}
			else{
				movey=Math.floor(ydiff/nb_step);
				el_top_start-=movey
			}
		}
		else{
			if	(	document.documentElement.scrollTop > yDepart
				&& 	(	!couverture
					|| 	document.documentElement.scrollTop < yMax
					)
				){
				document.getElementById(id).style.top = el_top_start+'px'; //pour le coller en haut de l'écran

			}
			else{
				document.getElementById(id).style.top = yDepart+'px'; //ne bouge pas
			}
		}
	}
	if(sens=='horizontal' || sens=='2D'){
		var xdiff = el_left_start - document.documentElement.scrollLeft;
		if(xdiff!=0){
			if(xdiff>0){
				movex=Math.ceil(xdiff/nb_step);
				el_left_start-=movex
			}
			else{
				movex=Math.floor(xdiff/nb_step);
				el_left_start-=movex
			}
		}
		if	(	document.documentElement.scrollLeft > xDepart
			&& 	(	!couverture
				||	document.documentElement.scrollLeft < xMax
				)
			){
			document.getElementById(id).style.left = el_left_start+'px'; //pour le coller à gauche de l'écran
		}
		else{
			document.getElementById(id).style.left = xDepart+'px'; //ne bouge pas
		}
	}
}
/*
l'élément "id" bouge verticalement, horizontalement, ou les deux ("sens")  pour rester à sa position initiale ("xDepart", "yDepart")
*/
function fixe(id, sens, xDepart, yDepart){
	if(sens=='vertical' || sens=='2D'){
		var ydiff = el_top_start - document.documentElement.scrollTop;
		if(ydiff!=0){
			if(ydiff >0){
				movey=Math.ceil(ydiff/nb_step);
				el_top_start-=movey
			}
			else{
				movey=Math.floor(ydiff/nb_step);
				el_top_start-=movey
			}
		}
		document.getElementById(id).style.top = (yDepart + el_top_start)+'px'; //pour le coller en haut de l'écran
	}
	if(sens=='horizontal' || sens=='2D'){
		var xdiff = el_left_start - document.documentElement.scrollLeft;
		if(xdiff!=0){
			if(xdiff>0){
				movex=Math.ceil(xdiff/nb_step);
				el_left_start-=movex
			}
			else{
				movex=Math.floor(xdiff/nb_step);
				el_left_start-=movex
			}
		}
		document.getElementById(id).style.left = (xDepart + el_left_start)+'px'; //pour le coller à gauche de l'écran
	}
}

function start_resteDansEcran(id, sens, x, y, idCouverture) {
	setInterval("resteDansEcran('"+id+"', '"+sens+"', "+x+", "+y+", '"+idCouverture+"')",refresh);
}
function start_fixe(id, sens, x, y) {
	setInterval("fixe('"+id+"', '"+sens+"', "+x+", "+y+")",refresh);
}
