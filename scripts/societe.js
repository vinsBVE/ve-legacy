var nb_step=10;
var refresh=25;
var xmin = 480;
var coef = 0.82;
var oContener;
var ContactWindow;
var contener_div = document.getElementById('contener_div');
if (contener_div){
	xmin = 0;
	coef = 0;
}
if(top==self && document.getElementById('page_content_div')){
	oContener = document.getElementById('page_content_div');
}
else{
	oContener = document.body;
}
var tmpflag = 0;


function DemandePreIdentif(type,id,source,idSoc){    
   
   	var js_pro  = 'inconnu';		// le code js pro à executer
   	var js_part = 'inconnu';		// le code js part à executer
   	var lien_fiche_pro = 'inconnu';	// le lien fiche pro
	var in_popup_js = true;			// =true si on privilegie la popup js par rapport a un window.open
	
	if(!source){
		source = JSVars.source;
	}
	if(idSoc){
		idSociete = idSoc;
	}
	else{
		idSociete = JSVars.s;
	}
   	
	if(arguments.length>=5){
    	js_pro=arguments[4];
		if(typeof(js_pro)!='string'){
			var func = js_pro.shift();
	        js_pro = func+"('"+js_pro.join("','")+"')";
	    }
  	}
	else{
		in_popup_js = false;
	}
  	if(arguments.length>=6){
		js_part=arguments[5];
		if(typeof(js_part)!='string'){
			var func = js_part.shift();
	        js_part = func+"('"+js_part.join("','")+"')";
	    }
	}
  	if(arguments.length>=7){
		lien_fiche_pro=arguments[6];
  	}
	
	if(HeadGlobalJsVar_CONTEXT=="DEV") {	
		var debut_url = HeadGlobalJsVar_SITE_NAME+'.www';
	}
	else {
	    var debut_url ='www'; 
	}
	
  	var letopwin=(document.body.clientWidth-480)/2;
	try{
		ContactWindow.detruire();
	}
	catch(e){
	}
  	
	var url="/scripts/DemandeTypeVis.php?TypeDem="+type+"&l="+HeadGlobalJsVar_l+"&IDProduit="+id+"&s="+idSociete+"&SourceType="+source+((JSVars.IDPHeader)?("&IDPHeader="+JSVars.IDPHeader):(""))+(JSVars.AFFICH_REPORT ? '&AFFICH_REPORT=' + JSVars.AFFICH_REPORT : '');
  
  	if(!in_popup_js){	//a l'ancienne (pour la transition)
		window.open("","PopUpDemandeTypeVis","toolbar=no,scrollbars=yes,location=no,directories=no,status=no,menubar=no,resizable=yes,"+centered_param(480,560));
		document.getElementById('form_goto_page_direct').target = 'PopUpDemandeTypeVis';
	}
	else{	//nouveau style
  		//alert('DemandePreIdentif HeadGlobalJsVar_TypeVis = '+HeadGlobalJsVar_TypeVis);
		if(HeadGlobalJsVar_TypeVis){	//on sait si le visiteur est pro/part
			
			if(HeadGlobalJsVar_TypeVis == 'pro'){
				if(js_pro != 'inconnu' && js_pro != ''){
					eval(js_pro);
					return false;
				}
				else{
					if(lien_fiche_pro != 'inconnu'){
						create_input_hidden(lien_fiche_pro);
						document.form_goto_page_direct.target = "_blank";
						goto_page_direct("/scripts/go_to_fichepro.php");
						document.form_goto_page_direct.target = "";
						return false;
					}
				}
			}
			if(HeadGlobalJsVar_TypeVis == 'part'){
				if(js_part != 'inconnu' && js_part != ''){
					eval(js_part);
					return false;
				}
				else{
					if(lien_fiche_pro != 'inconnu'){
						create_input_hidden(lien_fiche_pro);
						document.form_goto_page_direct.target = "_blank";
						goto_page_direct("/scripts/go_to_fichepro.php");
						document.form_goto_page_direct.target = "";
						return false;
					}
				}
			}
			
		}
		else{
		  
			var hauteurFenetrePour600 = 360 ;
			var hauteurFenetrePour1080 = 1050;
			var hauteurFenetre = 360 ; 
			if ( document.body.clientHeight > 600 ) {
				hauteurFenetre += (document.body.clientHeight - 600)*(hauteurFenetrePour1080 - hauteurFenetrePour600) / ( 1080 - 600 );
			}
			var topFenetre=(document.body.clientHeight-hauteurFenetre)/2;
				
			ContactWindow=new Fenetre('dtc','',HeadGlobalJsVar_BaseUrlImage+'/2ai/identif/',480,hauteurFenetre,letopwin,topFenetre,'');
			ContactWindow.altminimize='minimize';
			ContactWindow.altclose='close';
			ContactWindow.afficher();
			test2=document.createElement("iframe");
			test2.style.height='100%';
			test2.style.width='100%';
			test2.style.zIndex='201';
			test2.name='testiframe2';
			test2.id='testiframe2';
			ContactWindow.addContent(test2);
			try{
				if(self.frames['testiframe2'].name != 'testiframe2') { 
					self.frames['testiframe2'].name = 'testiframe2'; 
				}
			}
			catch(e){}
			document.getElementById('form_goto_page_direct').target = 'testiframe2'; 
			
			add_form_input('form_goto_page_direct','js_part',js_part.replace(/'/, '\\\''));
			add_form_input('form_goto_page_direct','js_pro',js_pro.replace(/'/, '\\\''));
			add_form_input('form_goto_page_direct','lien_fiche_pro',lien_fiche_pro.replace(/'/, '\\\''));
			
		}
	}
	
	goto_page_direct(url.split('/'));
	document.getElementById('form_goto_page_direct').target = "";
  
}

/**
 * Retourne l'indentifiant de la visite correspondant à l'identifiant
 * d'un objet et à son type ou false s'il n'y a rien de correspondant
 *
 * 1- Je vérifie qu'il existe un array global d'info visite pour le sourceType courant
 * 2- Je vérifie qu'il y a un index correspondant à ID2 dans cet array
 * 3- J'affecte l'identifiant de visite correspondant à cet index au formulaire redirect.
 */
function getIdVisit(sourceType, idObject) {
    var foundIdVisit = false;
    var infoVisitArrayName = 'infoVisit' + sourceType;
    var infoVisitArray = eval('if (typeof ' + infoVisitArrayName + ' == "undefined") { null } else {' + infoVisitArrayName + '}');
    if (infoVisitArray !== null) {
        if (typeof infoVisitArray[idObject] != 'undefined') {
            foundIdVisit = infoVisitArray[idObject];
        }
    }

    return foundIdVisit;
}

function add_form_input(form_name,input_name,input_value){
	if(document.forms[form_name]){
		var str_eval = 'if(document.'+form_name+'.'+input_name+'){document.'+form_name+'.'+input_name+'.value="'+input_value+'";}else{try{var input = document.createElement("input");input.type = "hidden";input.name = "'+input_name+'";input.value = "'+input_value+'";document.'+form_name+'.appendChild(input);}catch(e){ alert(e.description);}}';
		eval(str_eval);
	}
	else{
		alert('document.forms['+form_name+'] n existe pas');	
	}
}

function extractParams(URL){

	//alert('extractParams('+URL+')');
	var tab_return = Array();
	var tab = URL.split('?',2);
	if(tab.length==2){
		tab_return['debutUrl'] = tab[0];
		var params = tab[1];
		var param_tab = params.split('&');
		//alert("param_tab.length = "+param_tab.length );	
		for(var i=0;i<param_tab.length;i++){
			var param = param_tab[i];
			var val_tab = param.split('=');
			if(val_tab.length==2){
				var name = val_tab[0];
				var val = val_tab[1];
				if(!tab_return['param']) tab_return['param'] = Array();
				tab_return['param'][name] = val;
				//alert("tab_return['param']["+name+"] = "+val);	
			}
			else{
				//alert('val_tab.length = '+val_tab.length);	
				return false;
			}
		}
	}
	else{
		//alert("tab.length = "+tab.length );
		return false;
	}
	if(arguments.length>=2){
		var key = arguments[1];
		if(tab_return['param'][key]) return tab_return['param'][key];
	}
	return tab_return;
}	

function m_over(o){
	if (typeof(o.style) != 'undefined'){
		o.style.backgroundColor = '#F2F3F7';
	}
}
function m_out(o){
	if (typeof(o.style) != 'undefined'){
		o.style.backgroundColor = '';
	}
}
