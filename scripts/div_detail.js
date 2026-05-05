var timer;
var divx;
var divy;
var decalx;
var decaly;
var contenerw;
var contenerh;
var contenersl;
var contenerst;
var currentDivDetail;
function afficheDetail(ladiv){
	if (document.getElementById(ladiv) == null) return;
	var d = document.getElementById(ladiv);
	if((document.URL.indexOf('/FicheSociete_RechercheCat.php') != -1) || (document.URL.indexOf('/FicheSociete_RechercheSousCat.php') != -1)){
		d.style.top = 45;
		d.style.left = 200;
		d.style.display="inline";
	}
	else{
    	d.style.left = divx;
		d.style.top = divy;
		d.style.display="inline";
		if( (divx - contenersl + d.clientWidth) > contenerw ) d.style.left = contenerw - d.clientWidth + contenersl;
		if( (divy - contenerst + d.clientHeight) > contenerh ) d.style.top = contenerh - d.clientHeight + contenerst;
	}
}
function restartDetail(ladiv,event,time){
 	if (document.getElementById(ladiv) == null) return;
	stopDetail(ladiv);
	startDetail(ladiv,event,time);
}
function startDetail(ladiv,event,time){
 	if (document.getElementById(ladiv) == null) return;

	//var noeud_ladiv = document.getElementById(ladiv);
	var td_info = ladiv.replace("div_info","td_info");

	if(document.getElementById(td_info).innerHTML == "" || document.getElementById(td_info).innerHTML == "VIDE") return;

	stopDetail(ladiv);
	currentevent = event;

	var contener = document.getElementById('page_content_div');

	if (contener == null) {
		contener = document.body;
		decalx = 0;
		decaly = 0;
	}else {
		decalx = -168;
		decaly = -110;
	}
/*
	if(document.URL.indexOf('/FicheSociete_RechercheCat.php') != -1){
		if(navigator.appName=="Microsoft Internet Explorer"){
			decalx = -300;
			decaly = -100;
		}
		else
		{
			decalx = -300;
			decaly = -90;
		}
	}
	if(document.URL.indexOf('/FicheSociete_RechercheSousCat.php') != -1){
		if(navigator.appName=="Microsoft Internet Explorer"){
			//decalx = -650;
			//decaly = -135;
			decalx = -650;
			decaly = -200;
		}
		else
		{
			decalx = -450;
			decaly = -50;
		}
	}
*/
	divx = decalx + currentevent.clientX + contener.scrollLeft + 15;
	divy = decaly + currentevent.clientY + contener.scrollTop + 15;

	contenerw = contener.clientWidth;
	contenerh = contener.clientHeight;
	contenersl = contener.scrollLeft;
	contenerst = contener.scrollTop;

	if(!time){
    	timer = setTimeout("afficheDetail('"+ladiv+"')",1000);
	}
	else{
	   	timer = setTimeout("afficheDetail('"+ladiv+"')",time);
	}
}
function stopDetail(ladiv){
 	if (document.getElementById(ladiv) == null) return;
	if (timer != null){
		clearTimeout(timer);
	}
	var d = document.getElementById(ladiv);
	d.style.display="none";
}
