/**
 * Grosse simplification de systeme de hover du menu gauche
 */
var old_o = null;
function rIn(id){
    o = document.getElementById(id);
    if(o){
        o.style.color = SITE_FGCOLOR;
    }
}
function rOut(id){
    if(id != on_page){
        o = document.getElementById(id);
        if(o){
            o.style.color = '#FFFFFF';
        }
    }
}
function oClic(id){
    if(old_o != null){
        old_o.style.color = '#FFFFFF';
    }
    o = document.getElementById(id);
    if(o){
        o.style.color = SITE_FGCOLOR;
        old_o = o;
    }   
    on_page=id;
}


/**
 * Les hover sur les liste cat / souscat
 */
function o_over(o){
	if (typeof(o.style) != 'undefined'){
		o.style.backgroundColor = '#F2F3F7';
	}
}
function o_move(o){}
function o_out(o){
	if (typeof(o.style) != 'undefined'){
		o.style.backgroundColor = '';
	}
}


/* PRECEDEMENT DANS scripts/ObjetGlobal.php
 * @theme fonction de reroutage des pages en js (pour tous les liens "cachés" a google
 * on passe par la soumission d'un formulaire parce que les document.location en javascript
 * nous font perdre le referrer... hors il est INDISPENSABLE pour l'historique des visites
 */

/**
 * Redirection sur la page d'accueil
 */
function goHome(){
    document.location = HeadGlobalJsVar_searchBaseUrlProduit;
}

/**
 * Retaillage du menu de gauche a la hauteur de la fenetre
 */
function resize_tabnav(){
    var o = document.getElementById('tab_nav');
    if( o ) {
        o.style.height = document.body.clientHeight;
    }
}

/**
 * Fonction de redirection en js (pour les liens caché a google
 */
function goto_page_direct(tabLien){
    if(typeof(tabLien)=='string'){
    	lien = tabLien;
    }else{
    	lien = tabLien.join('/');
    }
    document.getElementById('form_goto_page_direct').action = lien;
    document.getElementById('form_goto_page_direct').submit();
}
function goto_page_direct_lien(lien){
    goto_page_direct(lien);
}

function create_input_hidden(url){
    var tab_url=url.split('?');
    if(tab_url.length>1){
        tab_var=tab_url[1].split('&');
        first_elem=document.getElementById('insert_recherche_position_input')
        for (var i = 0; i < tab_var.length; i++) {
            tab_val=tab_var[i].split('=');
            var newInputHidden = document.createElement('Input');
            newInputHidden.type='hidden';
            newInputHidden.name=tab_val[0];
            newInputHidden.value=tab_val[1];
            document.form_goto_page_direct.insertBefore(newInputHidden,first_elem);
        }
        return tab_url[0];
    }
    else{
        return url;
    }
}

window.setInterval('resize_tabnav()',1000);
