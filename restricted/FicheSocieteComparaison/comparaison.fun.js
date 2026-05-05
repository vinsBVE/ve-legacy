var tabID_soc = new Array;
var index_id = 0;
var filtretype="";
var old_row=null;
var old_row_color = null;
var afficher=true;
var x;// Position en x du curseur
var y;// position en y du curseur

function debloquer_client(soc){
    var date = new Date();
	var xmlhttp = xmlhttp_gen();
	xmlhttp.open("GET","/restricted/FicheSocieteComparaison/debloqueFicheClient.php?action=DEBLOQUE&s="+soc+"&r="+date.getTime(),false);
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4){
			if(xmlhttp.status != 200 || xmlhttp.responseText != 1){
				alert("Une erreur s'est produite lors du deblocage de la fiche");
			}
		}
	}
	xmlhttp.send(null);
}

function change_produit(nb,type){
	var url = "FicheSociete_ModifImageProduit.php?prod="+nb+"&type_image="+type+"&s=1&droit=on";
	var popup_produit = window.open(url,'photoproduit_'+nb,'width=1000 height=800 toolbars=no, scrollbars=yes');
	popup_produit.focus();
}

function toOrange(row){
	if (old_row!=null) old_row.bgColor = old_row_color;
    old_row_color = row.bgColor;
    old_row = row;
    row.bgColor = '#FF9600';
}

function displayMenu(type, menu) {
	var idMenu= 'menu1';
	if(menu == 2) idMenu = 'menu2';
	filtretype=type;
	document.getElementById(idMenu).style.left=x+"px";
	document.getElementById(idMenu).style.top=y+"px";
	document.getElementById(idMenu).style.visibility="visible";
}

function affichage_lignes(filtre,typeFiltre){
	var indexTableauSoc = 1;
	if(typeFiltre == 'status') indexTableauSoc = 2;
	document.getElementById("menu1").style.visibility="hidden";
	document.getElementById("menu2").style.visibility="hidden";
	var nb_soc = tabID_soc.length;
    for(var i=0;i<nb_soc;i++){
		idsoc = tabID_soc[i][0];
		var contenu=tabID_soc[i][indexTableauSoc];
		if(filtre == "par"){
			if(contenu == filtretype){
				try{
				    document.getElementById("tr_"+idsoc).style.visibility = "table-row";
				}
				catch(e){
				    document.getElementById("tr_"+idsoc).style.display = "block";
				}
			}
			else document.getElementById("tr_"+idsoc).style.display = "none";
		}
		else if(filtre == "hors"){
			if(contenu == filtretype) document.getElementById("tr_"+idsoc).style.display = "none";
			else{
				try{
				    document.getElementById("tr_"+idsoc).style.display = "table-row";
				}
				catch(e){
				    document.getElementById("tr_"+idsoc).style.display = "block";
				}
			}
		}
		else{
			try{
			    document.getElementById("tr_"+idsoc).style.display = "table-row";
			}
			catch(e){
			    document.getElementById("tr_"+idsoc).style.display = "block";
			}
		}
	}
	document.location.href='#top';
}
/**
 * Permet d'afficher l'aide qui suit la souris
 * Les infos sont récuppérées en Ajax directement dans la base
 */
function afficherBulle(id,ymarg,xmarg,iddiv){
	if(iddiv==null) iddiv='ladivhelp';
	if(ymarg==null) ymarg=0;
	if(xmarg==null) xmarg=0;
	document.getElementById(iddiv).innerHTML=document.getElementById(id).innerHTML;
	afficheDetailBulle(iddiv,ymarg,xmarg);
}
/**
 * Permet d'effectuer des traitement avant de cacher l'objet div
 */
function cacherBulle(iddiv){
	if(iddiv==null){
		iddiv='ladivhelp';
	}
	stopDetailBulle(iddiv);
}
/**
 * Permet d'afficher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function afficheDetailBulle(ladiv,xmarg,ymarg){
	if(ymarg==null) ymarg=0;
	if(xmarg==null) xmarg=0;
	if(afficher){
		var d = document.getElementById(ladiv);
		//calcul savant pour positionner correctement la bulle qui suit la souris
		// reccup des infos concernant le body
		var contener=document.body;
		var contenerw = contener.clientWidth;
		var contenerh = contener.clientHeight;
		var contenersl = contener.scrollLeft;
		var contenerst = contener.scrollTop;
		d.style.left = x+xmarg+"px";
		d.style.top = y+ymarg+"px";
		d.style.visibility="visible";
	}
}
/**
 * Permet de cacher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function stopDetailBulle(ladiv){
 	if(document.getElementById(ladiv) == null) return;
	document.getElementById(ladiv).style.visibility="hidden";
}
/**
 * Fonction permettant de récuppérer la position du curseur de la souris
 * quelque soit le navigateur et de lmettre les coordonnées dans les variables
 * globales x et y associé à l'évènement onmousemove de la souris
 */
function get_position(e){
    var DocRef,x,y;
    //Cas firefox (entre autres)
    if(e && e.target){
        x = e.pageX;
        y = e.pageY;
    }
    else{
        if(document.documentElement && document.documentElement.clientWidth) DocRef = document.documentElement;
        else DocRef = document.body;
        x = event.clientX +DocRef.scrollLeft-2;
        y = event.clientY +DocRef.scrollTop-2;
    }
}
/**
 * Redimmensionne le champ marque lors d'une saisie
 */
function resize_champ_marque(id){
    var marque_prod = document.getElementById("marque_"+id).value;
    var longueur_marque = marque_prod.length * 9;
    if(longueur_marque < 50) longueur_marque = 50;
    document.getElementById("marque_"+id).style.width = longueur_marque;
}

function removeBloque(lidentifiant){
    var identifiant = lidentifiant+"__NVP_KW";
    if(! document.getElementById("img_"+identifiant)){
        identifiant = lidentifiant+"__KW";
    }
    remove(identifiant,bloque);
    //invalide.push(identifiant);
    if(!isValide(identifiant)) {
        var img = document.getElementById("img_"+identifiant);
        valide_invalide(identifiant,img);
    }
}
function isValide(identifiant){
    var isValid = false;
    for(var j=0; j< valide.length; j++){
        if (valide[j] == identifiant){
            isValid = true;
        }
    }
    return isValid;
}
function remove(identifiant,tab){
    for(var j=0; j< tab.length; j++){
        if(tab[j] == identifiant){
            if(j==(tab.length - 1)) tab.pop();
            else{
                var der = tab.pop();
                tab[j] = der;
            }
            break;
        }
    }
}
/**
 * Annule les modifications
 */
function annule_tout(){
    document.form_comp.valide.value = valide.join(",");
    document.form_comp.invalide.value = invalide.join(",");
    document.form_comp.is_annulation.value='ok';
    document.form_comp.laction.value='save';
    document.form_comp.submit();
}
/**
 * Soumet le formulaire
 */
function submit_form(){
    document.form_comp.valide.value = valide.join(",");
    document.form_comp.invalide.value = invalide.join(",");
    document.form_comp.laction.value='save';
    document.form_comp.submit();
}

function redirect_mail(lien){
	var invalides = invalide.join(",");
	lien += '&invalide='+invalides;
	document.location.href=lien;
}

// Clic Droit sur les images ///////////////////////////////////////////////
function menu_gestion_des_images(elem){
    var r = recupere_id_prod(elem);
    modif_image(r[0],r[1],r[2]);
}
function menu_appercu(elem){
    var r = recupere_id_prod(elem);
    zoom(r[0]);
}
function menu_recadrer(elem){
    var r = recupere_id_prod(elem);
    recadre_image(r[0],r[1],r[2]);
}
function menu_preview(elem){
    var r = recupere_id_prod(elem);
    preview_image(r[0],r[1],r[2]);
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
/**
 * Modifie l'ordre des produits dans l'interface de comparaison
 */
function change_ordre_comp(sens,id_ligne,s,w,nb_ligne){
    var ligne1 = parseInt(id_ligne.substring(6,id_ligne.length));
    if(!ficheBloquee(etat_fiche_global, profilModificateur)){
		if(isValidMove(ligne1,sens) == true){
    		var date = new Date();
    		var r = date.getTime();
    		var xmlhttp = xmlhttp_gen();
    		xmlhttp.open("get","/restricted/FicheSociete_ChangeOrdre.php?prod="+ligne1+"&sens="+sens+"&s="+s+"&w="+w+"&r="+r+"&nb_ligne="+nb_ligne,false);
    		xmlhttp.send(null);
    		if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
    		    if(xmlhttp.responseText == r){
    				var ligne2;
    			    if(sens == "haut") ligne2 = parseInt(ligne1) - parseInt(nb_ligne);
    				else ligne2 = parseInt(ligne1) + parseInt(nb_ligne);
					var id1 = "ligne_"+ligne1;
					var id2 = "ligne_"+ligne2;
					var old_line = document.getElementById(id1);
					var new_line = old_line.cloneNode(true);
				    var near_line = document.getElementById(id2);
					//Insertion de la copie de la ligne à déplacer
				    if(sens == "haut") old_line.parentNode.insertBefore(new_line,near_line.firstChild.parentNode);
					else old_line.parentNode.insertBefore(new_line,near_line.nextSibling);
					//Suppression de la ligne d'origine
					new_line.parentNode.removeChild(old_line);
					//Renumérotation des lignes
					var tableau = document.getElementById("tableComparaison");
					var compteur = 1;
					for(var i=0;i<tableau.rows.length;i++){
					    if(tableau.rows[i].id.substring(0,6) == 'ligne_'){
    					    tableau.rows[i].setAttribute('id','ligne_'+compteur);
    					    var input = tableau.rows[i].getElementsByTagName('input')[0];
    					    input.id = 'input_ordre_'+compteur;
    					    input.name = 'ordre_'+compteur;
    					    input.value = (compteur*10);
    					    compteur++;
					    }
					}
				}
            }
		}
	}
	else{
		var fenetre = window.open("FicheSociete_AlerteClient.php?id_trad=718","alerte","width=600,height=150,"+centered_param(600,150));
		fenetre.focus();
	}
}
/**
 * Retourne true si le déplacement demandé est valide, false sinon
 */
function isValidMove(ligne,sens){
    var isValid = true;
    var isLastElement = false;
    if(document.getElementById('ligne_'+(ligne+1)) == null){
        isLastElement = true;
    }
    if((ligne == 1 && sens == "haut") || (sens == "bas" && isLastElement == true)){
        isValid = false;
    }
    return isValid;
}
/**
 * Modifie l'ordre des produits (suite à une saisie manuelle)
 * (Détermine le sens et le nombre de ligne de décallage avant l'appel de change_ordre_comp() )
 */
function manual_change_ordre(id_ligne,s,w){
    /*var all_alert='';
    var j=1;
    while(document.getElementById('input_ordre_'+j) !== null){
        var ordre = document.getElementById('input_ordre_'+j);
        all_alert += 'j='+j+', id='+ordre.id+', name='+ordre.name+', value='+ordre.value+"\n";
        j++;
    }
    alert(all_alert);*/
    var ligne = parseInt(id_ligne.substring(6,id_ligne.length));
    var new_ordre = parseInt(document.getElementById('input_ordre_'+ligne).value);
    var sens = false;
    var nb_ligne = 0;
    //On détermine le sens et le nombre de ligne de décallage
    if(new_ordre > (ligne*10)){
        sens = 'bas';
        var i = parseInt(ligne)+1;
        while((document.getElementById('input_ordre_'+i) !== null) && (new_ordre > parseInt(document.getElementById('input_ordre_'+i).value))){
            nb_ligne++;
            i++;
        }
    }
    else if(new_ordre < (ligne*10)){
        sens = 'haut';
        var i = parseInt(ligne)-1;
        while((document.getElementById('input_ordre_'+i) !== null) && (new_ordre < parseInt(document.getElementById('input_ordre_'+i).value))){
            nb_ligne++;
            i--;
        }
    }
    //alert('ligne='+ligne+', new_ordre='+new_ordre+', sens='+sens+', nb_ligne='+nb_ligne);
    //Modification de l'ordre de la ligne si le sens est déterminé et le nombre de ligne de décallage > 0
    if((sens !== false) && (nb_ligne > 0)){
        change_ordre_comp(sens,id_ligne,s,w,nb_ligne);
    }
    else{
        document.getElementById('input_ordre_'+ligne).value = (ligne*10);
    }
}
 /**
  * Created on 17th July 2009 for issue #155
  * @author Thin
  * The purpose of the following fucntion is to validate
  * the check boxes (Email, Droit = on, MAJ de Date) in ComparModifstand.class.php
  */
  function validerAll(){
	  if($('input[name*="newSuggested_"]').val() == '1'){
		  alert('Merci de valider les définitions suggérées sur les produits');
		  return;
	  }

      var emailChk = document.forms["form_comp"].elements["validerEmail"].checked;
      var droitChk = document.forms["form_comp"].elements["validerDroit"].checked;
      var dateChk  = document.forms["form_comp"].elements["validerDate"].checked;

      if(document.forms["form_comp"].elements["validerMaj2010"].checked == true) {
   	   document.forms["form_comp"].elements["MAJ2010"].value='1';
      }
      else {
   	   document.forms["form_comp"].elements["MAJ2010"].value='0';
      }


      if (emailChk === true){
   	   	document.forms["form_comp"].elements["no_mail"].value='0';
      }
      else {
    	  document.forms["form_comp"].elements["no_mail"].value='1';
      }

      // Email + date are checked, droitOn is not 110,
      // will redirect to the email interface with date MAJ will be ticked
      if (dateChk === true){
     		 document.forms["form_comp"].elements["no_date"].value='0';
      }
      else {
    	  document.forms["form_comp"].elements["no_date"].value='1';
      }

      // Email + droitOn are checked, date is not 101
      // will validate the process and redirect to droit=on interface
      if (droitChk === true){
          	document.forms["form_comp"].elements["droit_chk"].value='1';
      }
      else {
    		document.forms["form_comp"].elements["droit_chk"].value='0';
      }


   // TEMPORARY FIX: 29 Oct 2010.     Forced definitif =1 to allow saving of data and disable test mode.
      document.forms["form_comp"].elements["definitif"].value='1';

      submit_form();

  }

    /**
     * Suppression de produit.
     * @param integer productID
     * @param integer forceSuppression
     */
    function deleteProducts(productID, forceSuppression) {
        var forceSuppression = typeof forceSuppression !== 'undefined' ? forceSuppression : 0;
        var deleteEvent = function() {
            var parameters = new Array();
            if (undefined !== defaultParameters) {
                parameters['droit'] = defaultParameters['droit'];
                parameters['s'] = defaultParameters['s'];
                parameters['w'] = defaultParameters['w'];
                parameters['profil'] = defaultParameters['profil'];
                parameters['from'] = "comparaison";
            }
            parameters['productIDs'] = productID;
            parameters['forceSuppression'] = forceSuppression;
            load('Product-deleteProducts', parameters, function(response) {
                // Et on recharge la page pour refléter les suppressions.
                window.location.reload();
            });
        };
        deleteEvent();
    }

/**Focus on product.
 * For Child window to call use in restricted/productBackOffice?doublon
 *
 * @param product_id
 * @param value
 * @param color
 * @return
 */
function doublon_focus(product_id ,value, color) {
    // Si l'element n'existe pas on ne fait rien.
    if ($('#hidden_' + product_id).length == 0) {
        return;
    }
    var element = '#hidden_' + product_id; // Element cible
    var elementRow = $('#hidden_' + product_id).parents('[id^=ligne_]');
    elementRow.find('#header').hide();
    elementRow.find(' >td:not(.permanent)').show("slow", function() {});
    var speed = 750; // Durée de l'animation (en ms)
    // Scroll vers l'element.
    $('html, body').animate( {
        scrollTop: $(element).parents("[id^=ligne_]").offset().top - 200
    }, speed );
}

/**
 * Pour compatibilité avec popup doublon dorit=comp. Appelle validAll().
 *
 */
function saveCompanyInfo() {
    validerAll();
}

/**
 * Ouvre la fenetre popup des doublons.
 *
 * @returns
 */
function openDuplicatePopup() {
    popup('/restricted/productBackOffice.php?popup=Doublon&reaction='+2,950,800);
}

/**
 * Force la suppression des produits marqués comme supprimé.
 *
 * @returns
 */
function forceSuppression() {
    for (var i = 0; i < arguments.length; i++) {
        deleteProducts(arguments[i], 1);
  }
}

/**
 * Pour compatibilité avec popup doublon dorit=comp
 */
function updateDuplicateValues() {
}

// Au chargement de la page on verifie s'il existe des doublons bloquants.
$(document).ready(function() {
    if ($('.hard-duplicate').length != 0) {
        $('.hard-duplicate').parents("[id^=ligne_]").css('background-color','#f9b3b3');
        openDuplicatePopup();
    }

    if ($('.soft-duplicate').length != 0) {
        $('.soft-duplicate').parents("[id^=ligne_]").css('background-color','#eaf7ee');
    }

    $('.duplicate a').click(function(event) {
        openDuplicatePopup();
    });

    $('.not-modified').parent().find('>td:not(.permanent)').hide();
    $('.not-modified').parent().find('#header').show();

    $('.permanent').click(function(event) {
        element = $(this).parent();
        if(element.find('#header').is(':visible')) {
            element.find('#header').hide();
            element.find(' >td:not(.permanent)').toggle("slow", function() {});
        } else {
            element.find(' >td:not(.permanent)').toggle("slow", function() {
            element.find('#header').show();
            });
        }
        return false;
    });

    $('.expand-all button').click(function(event) {
        elements = $("[id^=ligne_]");
        elements.each( function(index, elt) {
            $(elt).find('#header').hide();
            $(elt).find(' >td:not(.permanent)').show("slow", function() {});
        });

        return false;
    });

    $('.reduce-all button').click(function(event) {
        elements = $("[class^=not-modified]").parent();
        elements.each( function(index, elt) {
            $(elt).find(' >td:not(.permanent)').hide("slow", function() {
                $(elt).find('#header').show();
            });
        });

        return false;
    });

});
