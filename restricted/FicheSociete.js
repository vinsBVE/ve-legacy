function create_xmlhttp(){
    var xmlhttp;
    try{
        xmlhttp = new XMLHttpRequest();
    }
    catch(e){
        try{
            xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
        }
        catch(e) {
            try{
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            catch(e){
               xmlhttp = false;
            }
        }
    }
    return xmlhttp;
}

function supp_fiche(s){
    if(confirm("Etes-vous sur de vouloir supprimer cette fiche et TOUTES les données qui lui sont rattachées")){
        document.location.href = "FicheSociete_SuppSociete.php?s="+s;
    }
}

function change_couleur_prod(id_prod,nb){
    if(Math.abs(nb)==1) document.getElementById("table_prod_"+id_prod).bgColor = "";
    else document.getElementById("table_prod_"+id_prod).bgColor = "#B5B5B7";
    var xmlhttp_an = create_xmlhttp();
    xmlhttp_an.open("get","FicheSociete_EtatProduit.php?p="+id_prod+"&etat="+nb,true);
    xmlhttp_an.onreadystatechange=function(){
        if((xmlhttp_an.readyState == 4 || xmlhttp_an.readyState == 0) && xmlhttp_an.status == 200){
            var ok = xmlhttp_an.responseXML;
        }
    }
    xmlhttp_an.send(null);
}

function test_lien(){
    var http = "http://";
    var site = document.forms['InfoSociete'].elements['site_web'].value;
    if((document.forms['InfoSociete'].elements['site_web'].value).indexOf("http://") == -1){
        url = "http://"+document.forms['InfoSociete'].elements['site_web'].value
        var test = window.open(url,"Test_lien_web","");
        test.focus();
    }
    else if((document.forms['InfoSociete'].elements['site_web'].value).indexOf("http://") == 0){
        var test = window.open(document.forms['InfoSociete'].elements['site_web'].value,"Test_lien_web","");
        test.focus();
    }
    else{
        alert("erreur dans la saisie de l'adresse web");
    }
}

function affiche_lien(champ){
    var url = document.forms['InfoSociete'].elements[champ].value;
    var reg = new RegExp("(http://)|(https://)","g");
    var trouveHttp = reg.exec(url);
    if(!trouveHttp) url = "http://"+url;
    var test = window.open(url,"Test_lien","");
    test.focus();
}

function change_cadre(nb){
    var tab_tableau = document.getElementsByTagName("TABLE");
    var nb_tableau = tab_tableau.length;
    for(i=0;i<nb_tableau;i++){
        if((tab_tableau[i].id).indexOf("table_prod_")>=0){
            if((tab_tableau[i].id).indexOf(nb)>=0){
                tab_tableau[i].border = "1";
                tab_tableau[i].borderColor = "#FF9600";
            }
            else tab_tableau[i].border = "0";
        }
    }
}

function change_cadre_annonceur(nb,pos){

    //Interface annonceur
    if(pos == false){
        //remet tous les cadres à COCOCO
        var tab = document.getElementsByTagName("TR");
        var nb_lignes = tab.length;
        for(var i=0;i<nb_lignes;i++){
            if((tab[i].id).indexOf("tab") == 0){
                tab[i].style.backgroundColor = "#C0C0C0";
            }
        }
        var tab = document.getElementsByTagName("TD");
        var nb_lignes = tab.length;
        for(var i=0;i<nb_lignes;i++){
            if((tab[i].id).indexOf("tab") == 0){
                tab[i].style.backgroundColor = "#C0C0C0";
            }
        }
        for(i=1;i<=7;i++){
            var cellule = document.getElementById("tab"+i+"_"+nb);
            cellule.style.backgroundColor = "#FF9600";
        }
    }
    //Interface stag/com/outsourceur
    else{
        //remet tous les cadres à COCOCO
        var tab = document.getElementsByTagName('TD');
        var nb_lignes = tab.length;
        for(var i=0;i<nb_lignes;i++){
            if((tab[i].id).indexOf('col_id_') == 0){
                var table = tab[i].parentNode.parentNode.parentNode;
                table.style.borderColor = '#C0C0C0';
                table.style.borderTop = 'none';
                var ligne = tab[i].parentNode;
                var tabCell = ligne.childNodes;
                for(var j=0;j<tabCell.length;j++){
                    if(tabCell[j].nodeType == 1){
                        tabCell[j].style.borderColor = '#C0C0C0';
                    }
                }
            }
        }
        var table = document.getElementById('col_id_'+pos).parentNode.parentNode.parentNode;
        table.style.borderTop = '1px solid';
        table.style.borderColor = '#FF9600';
        var ligne = document.getElementById('col_id_'+pos).parentNode;
        var tabCell = ligne.childNodes;
        for(var i=0;i<tabCell.length;i++){
            if(tabCell[i].nodeType == 1){
                tabCell[i].style.borderColor = '#FF9600';
            }
        }
    }
}
function modif_nbMax(s,w,max,oldmax,inh,mess_ok,mess_refus){
    var xmlhttp_an = create_xmlhttp();
    var cdate = new Date();
    xmlhttp_an.open("GET","FicheSociete_ModifNbMaxProd.php?s="+s+"&w="+w+"&maxprod="+max+"&r="+cdate.getTime(),true);
    xmlhttp_an.onreadystatechange = function(){
        if((xmlhttp_an.readyState == 4 || xmlhttp_an.readyState == 0) && xmlhttp_an.status == 200){
            var str = xmlhttp_an.responseText;
            if(str=='0'){
                inh.value=oldmax;
                alert(mess_refus);
            }
            else if(str=='1') alert(mess_ok);
        }
    }
    xmlhttp_an.send(null);
}
//recalcule l'ordre des produits .. par ordre alphabétique
function ordre(s,ordre,droit) {
    var xmlhttp_an = create_xmlhttp();
    var date = new Date();
    xmlhttp_an.open("GET","FicheSociete_TriProduits.php?s="+s+"&ordre="+ordre+"&droit="+droit+"&r="+date.getTime(),true);
    xmlhttp_an.onreadystatechange=function() {
        if((xmlhttp_an.readyState == 4 || xmlhttp_an.readyState == 0) && xmlhttp_an.status == 200){
            var str = xmlhttp_an.responseText;
            var reg1 = new RegExp("§§","g");
            var reg2 = new RegExp(";;","g");
            var decoupe_par_prod = str.split(reg1);
            var nb_prod = decoupe_par_prod.length;
            for(i=0;i<nb_prod;i++){
                var decoupe_prod = decoupe_par_prod[i].split(reg2);
                if(decoupe_prod.length == 2){
                    var id_prod = decoupe_prod[0];
                    var ordre_prod = decoupe_prod[1];
                    if (document.getElementById("ordre_"+id_prod)) document.getElementById("ordre_"+id_prod).value = ordre_prod;
                }
            }
            document.location.reload();
        }
    }
    xmlhttp_an.send(null);
}

//converstion m => ft
function calcul_ft(idprod){
    var reg = new RegExp(",","g");
    var metres = document.getElementById("longueur_"+idprod).value;
    if(metres.indexOf(",")>=0){
        metres = metres.replace(reg,".");
        document.getElementById("longueur_"+idprod).value = metres;
    }
    var ft = convert_mft(metres);
    document.getElementById("longueur_"+idprod+"_ft").value = ft;
}

//conversion ft => m
function calcul_m(idprod){
    var ft = document.getElementById("longueur_"+idprod+"_ft").value;
    var place = ft.indexOf("\'");
    var nbinc;
    var nbft;
    if(place < 0){
        nbft = ft;
        nbinc = 0;
    }
    else{
        nbft = ft.substr(0,place);
        if(place+1 < ft.length){
            var indice = place+1;
            var place2 = ft.indexOf("\"");
            if(place2 >= 0){
                var fin = place2-place;
                nbinc = ft.substr(indice,fin);
            }
            else nbinc = ft.substr(indice);
        }
        else nbinc = 0;
    }
    var nb_m = convert_ftm(nbft,nbinc);
    document.getElementById("longueur_"+idprod).value = nb_m;
}

function vide_tableau(id,max){
    if(!max) max = 0;
    var tableau = document.getElementById(id);
    var nb_ligne = tableau.rows.length;
    for(var i=nb_ligne-1;i>=max;i--){
        tableau.deleteRow(i);
    }
}

function ajout_ligne_kws(valeur,id,ind){
    var tableau = document.getElementById(id);
    var ligne = tableau.insertRow(ind);
    var cellule = ligne.insertCell(-1);
    cellule.colSpan = 3;
    cellule.align = "center";
    cellule.innerHTML = "- "+valeur;
}

function DIHelp(IDDico){
    var WinHelp=window.open("/restricted/help.php?Text=" + IDDico,"DIHelp","toolbar=no,scrollbars=yes,location=no,directories=no,status=no,menubar=no,resizable=yes,"+centered_param(540,450));
    WinHelp.focus();
}

function gere_majuscule(champ,id_site){
    if(id_site == "ne" || id_site == "ae" || id_site == "me"){
        if(marque_maj == 1){
            champ.value = champ.value.toUpperCase();
        }
    }
}

function change_ancre(nom){
    document.forms["InfoSociete"].elements["ancre_fs"].value = nom;
}

function enregistre_info(type,oChamp,s,w,id){
    var xmlhttp = create_xmlhttp();
    var val = escape(oChamp.value).replace(/\+/g,'\%2B');
    var date = new Date();
    xmlhttp.open("GET","/restricted/FicheSociete_EnregistreInfo.php?type="+type+"&val="+val+"&p="+id+"&s="+s+"&w="+w+"&r="+date.getTime(),true);
    xmlhttp.onreadystatechange=function() {
        if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
            var str = xmlhttp.responseText;
            if(str != 1){
                alert("une erreur s'est produite lors de l'enregistrement (enregistre_info) !!"+str);
            }
        }
    }
    xmlhttp.send(null);
}

function enregistreDirect(oChamp,nomChamp,s,id){
    var xmlhttp = create_xmlhttp();
    var val = oChamp.value;
    var date = new Date();
    xmlhttp.open("GET","/restricted/FicheSociete_majProdDirect.php?champs["+nomChamp+"]="+val+"&p="+id+"&s="+s+"&r="+date.getTime(),true);
    xmlhttp.onreadystatechange=function() {
        if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
            var str = xmlhttp.responseText;
            if(str != 1) alert("une erreur s'est produite lors de l'enregistrement (enregistreDirect) !!"+str);
        }
    }
    xmlhttp.send(null);
}

function enregistreDirectConfirm(oChamp,nomChamp,s,id, previousVal){
    var question = "ce produit a déjà eu un statut \'Nouveau\'. voulez-vous vraiment le remettre en \'Nouveau\' ?";
    var val = oChamp.value;

    if((previousVal=="0000-00-00")||confirm(question)){
    	enregistreDirect(oChamp,nomChamp,s,id);
    	return;
    }

    document.getElementById('newProduct_'+id).value = previousVal;
}

function enregistreServiceImpossible(s){
    var field2save = new Array("dt_idp_lien","dt_idp_text","dt_pdf","dt_gima","dt_news","dt_video","dt_contact_us","dt_ou","dt_salon");
    var xmlhttp = create_xmlhttp();
    for(var i=0; i<field2save.length; i++){
        var field = field2save[i];
        var oChamp = document.getElementById(field);
        var val = oChamp.value;
        var key = oChamp.name;
        xmlhttp.open("get","FicheSociete_majDtServiceImpossible.php?s="+s+"&key="+key+"&val="+val,false);
        xmlhttp.send(null);
        if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
            var str = xmlhttp.responseText;
            if(str != 1){
                alert('\nErreur à l\'enregistrement de '+field+' \n'+str+'\n');
                document.getElementById(field).style.border = "1px solid red";
            }
            else document.getElementById(field).style.border = "1px solid green";
        }
    }
}

function enregistreOneServiceImpossible(s,field){
    var xmlhttp = create_xmlhttp();
    var oChamp = document.getElementById(field);
    var val = oChamp.value;
    var key = oChamp.name;
    xmlhttp.open("get","FicheSociete_majDtServiceImpossible.php?s="+s+"&key="+key+"&val="+val,false);
    xmlhttp.send(null);
    if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
        var str = xmlhttp.responseText;
        if(str != 1){
            alert('\nErreur à l\'enregistrement de '+field+' \n'+str+'\n');
            document.getElementById(field).style.border = "1px solid red";
        }
        else document.getElementById(field).style.border = "1px solid green";
    }
}

function enregistreURL(field,socid) {
	var champ = document.getElementById(field);
    var xmlhttp = create_xmlhttp();
    var data = "s="+socid+"&key="+field+"&val="+encodeURIComponent(champ.value);
    xmlhttp.open("post","FicheSociete_majURL.ajax.php",false);
    xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xmlhttp.send(data);
    if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
        var str = xmlhttp.responseText;
        if(str != 1){
            alert(str);
            champ.style.border = "1px solid red";
        }
        else champ.style.border = "1px solid green";
    }
}

function loupe_idp(element,langue,s,idp_frame,web,fin){
    if(element){
        if(element.value != "") url = element.value;
        else url = web;
    }
    else url = web;
    redirect('web',url,s,idp_frame);
}

function gotoLoupeIdpLien(idprod, lg, s, frame, web, droit, w){
	window.open("/restricted/FicheSociete_LoupeIDPLien.php?ext=Modification&idprod="+idprod+"&lg="+lg+"&droit="+droit+"&s="+s+"&w="+w+"&idpframe="+frame+"&web="+escape(web),"idp",centered_param(800,600));
}

//////////////////////////////////////////////////////////////////////////////////
// VARIABLE GLOBALES IMPORTANTES POUR LE BLOCAGE DES FICHES SOCIETES /////////////
//////////////////////////////////////////////////////////////////////////////////
var etat_fiche_global = "0";        //////// et utilisées dans d'autres scripts //
var profilModificateur = "";        //////////////////////////////////////////////
var firstModifUser = "";			//////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////

function etat_fiche(s,w,droit){
    var xmlhttp = create_xmlhttp();
    if(xmlhttp){
        var date = new Date();
        xmlhttp.open("GET","FicheSociete_EtatFiche.php?s="+s,true);
        xmlhttp.onreadystatechange = function(){
            if((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
                var etat_avant = etat_fiche_global;
                var str = xmlhttp.responseText;
				var tabEtat = str.split('_');
                etat_fiche_global = tabEtat[0];
                profilModificateur = tabEtat[1];
				firstModifUser = tabEtat[2];
				bloqueDebloqueFiches(etat_fiche_global,droit,profilModificateur,firstModifUser);
                if(etat_avant != etat_fiche_global){
                    change_etat_fiche(etat_fiche_global,profilModificateur.toLowerCase(),firstModifUser,s,w,droit);
                }
                // re-positionnement du care demande (contactbox)
				if(document.getElementById('PositionContactBox') && document.getElementById('AbsoluteContactBox')){
					var container = document.getElementById('PositionContactBox');
					var element = document.getElementById('AbsoluteContactBox');
					if(container.nodeType && element.nodeType) {
						element.style.top = getTop(container)+'px';
					}
				}
			}
        }
        xmlhttp.send(null);
    }
    else alert(" etat_fiche("+s+","+w+","+droit+") xmlhttp n'est pas defini !");
}

function bloqueDebloqueFiches(etat, droit, profilModificateur, firstModifUser){
    if(document.getElementById('divBloquante')){
        with(document.getElementById('divBloquante')){
            //SI PAS DE MODIFS
            if(etat == '0') style.display = 'none';//on DEBLOQUE la fiche
            else{
                //SUR INTERFACE DROIT=ON
                if(is_droit_di(droit)){
                    //modificateur stagiaire, commercial ou client
                    if(etat == '2') style.display = '';//on BLOQUE la fiche
                    //sinon
                    else style.display = 'none';//on DEBLOQUE la fiche
                }
                //SUR INTERFACE STAG
                else if(is_droit_stag(droit)){
                    //si modificateur droit ON ou CLIENT
                    if(etat == '1' || (etat == '2' && !is_droit_stag(profilModificateur))) style.display = '';//on BLOQUE la fiche
                    else style.display = 'none';//on DEBLOQUE la fiche
                }
                //SUR INTERFACE CLIENT
                //pas de div de blocage sur l'interface client, mais des tests sur les valeurs
                //de etat_fiche_global et profilModificateur
            }
        }
    }
}

function change_etat_fiche(etat, profilModificateur, firstModifUser, s, w, droit){
    bloqueDebloqueFiches(etat_fiche_global, droit, profilModificateur, firstModifUser);
    if(document.getElementById("etat_fiche_technique")){
        var cadre = document.getElementById("etat_fiche_technique");
        //on vide le tableau
        var nb_ligne = cadre.rows.length;
        for(var i=0;i<nb_ligne;i++){
            cadre.deleteRow(i);
        }
        //SUR INTERFACE DROIT=ON
        if(is_droit_di(droit)){
            if(etat == '1'){ //modificateur droit ON => cadre vert "Attention client bloqué";
                var ligne = cadre.insertRow(0);
                var cellule = ligne.insertCell(0);
                cellule.innerHTML = "<a href='FicheSocieteComparaison/index.php?s="+s+"&w="+w+"&droit=on' style='font-size:16px; color:yellow; text-decoration:none;'>Modifications (technic. "+firstModifUser+") à valider<br> ou à passer en ligne<br><br><b><u>Attention</u> le client, les stagaires et les commerciaux sont bloqués!</b></a><br><br><a href='FicheSocieteComparaison/index.php?s="+s+"&w="+w+"&droit=on' style='font-size:12px; color:yellow;'>acceder à l'interface de comparaison</a>";
                cellule.style.backgroundColor = "green";
                cellule.align = "center";
            }
            else if(etat == '2'){ //modificateur: stag, commercial ou client
                if (document.getElementById('majDateBox')) document.getElementById('majDateBox').checked = 'checked';
                var ligne = cadre.insertRow(0);
                var cellule = ligne.insertCell(0);
                cellule.innerHTML = "<a href='FicheSocieteComparaison/index.php?s="+s+"&w="+w+"&droit=on' style='font-size:16px; color:yellow; text-decoration:none;'><b>Modifications ( "+profilModificateur+" "+firstModifUser+" ) à valider ou à passer en ligne.</b></a>";
                cellule.style.backgroundColor = "red";
                cellule.align = "center";
            }
        }
        //SUR INTERFACE STAG
        else if(is_droit_stag(droit)){
            if(etat == '1'){ // modificateur droit ON => Client bloqué
                var ligne = cadre.insertRow(0);
                var cellule = ligne.insertCell(0);
                cellule.style.height = '200px';
                cellule.innerHTML = "<span style='font-size:16px; color:yellow;'>Modifications (technic. "+firstModifUser+") à valider ou à passer en ligne.<br><br><b><u>ATTENTION</u> cette fiche et celle du client sont bloqué</b></span>";
                cellule.style.backgroundColor = "green";
                cellule.style.border = '3px solid yellow';
                cellule.align = "center";
            }
            else if(etat == '2' && !is_droit_stag(profilModificateur)){//modificateur client
                var ligne = cadre.insertRow(0);
                var cellule = ligne.insertCell(0);
                cellule.style.height = '200px';
                cellule.innerHTML = "<span style='font-size:16px; color:yellow;'><b>Modifications ( "+profilModificateur+" "+firstModifUser+" ) à valider ou à passer en ligne<br>avant de continuer à modifier</b></span>";
                cellule.style.backgroundColor = "red";
                cellule.style.border = '3px solid yellow';
                cellule.align = "center";
            }
        }
        //SUR INTERFACE CLIENT
        else if(is_droit_client(droit)){
            //alert('client');
        }
    }
}

function is_droit_di(droit){
    var is_droit_di = false;
    if(droit.toLowerCase()=='on') is_droit_di = true;
    return is_droit_di;
}
function is_droit_comp(droit){
    var is_droit_comp = false;
    if(droit.toLowerCase()=='comp') is_droit_comp = true;
    return is_droit_comp;
}
function is_droit_stag(droit){
    var is_droit_stag = false;
    if(droit.toLowerCase()=='stag' || droit.toLowerCase()=='commercial') is_droit_stag = true;
    return is_droit_stag;
}
function is_droit_client(droit){
    var is_droit_client = false;
    if(droit.toLowerCase()=='') is_droit_client = true;
    return is_droit_client;
}

function popupGoogleRank(s, w) {
	var args = $('#KWRefArray input[name^="IDForGoogleRank"]').serialize();
	var url = '/restricted/popupGoogleRank.php?s=' + s + '&w=' + w + '&' + args;
	var win = window.open(
		url,
		'POPUP_GOOGLE_RANK',
		centered_param(800, 600) + ',toolbar=0,location=0,directories=0,status=0,menubar=0,scrollbars=1,resizable=1'
	);
	win.focus();
}

function redirectWithMessage(url, message) {
	if(message) {
		alert(message);
	}
    document.location= url;
}

function closeUploadWindow(type_image, prod, prodFSC, reloadImageInfo, ext_modif, from, droit, smallImage, mediumImage) {
	adresse = window.opener.document.location.href;
	// Si on vient de l'INTERFACE DE COMPARAISON.
	if(adresse.indexOf('FicheSocieteComparaison') >= 0) {
		window.opener.focus();
		// the color for Changer la photo link
		color = '#0000FF';
		if (externalImageSave_border) color = '#FF0000';
		window.opener.reload_image(prodFSC, type_image, reloadImageInfo, color,smallImage, mediumImage);
		window.close();
	}
	else if( window.opener.saved ) {
		window.opener.focus();
		window.opener.saved(prodFSC, 'manualcrop');
		window.close();
	}
	else if( window.opener.externalImageSave ) {
		//reload images in new interface
			window.opener.focus();
		if('logo' == type_image)
			window.opener.reload_logo(prod, ext_modif);
		else{
			window.opener.externalImageReload(prod, externalImageSave_border, smallImage, mediumImage);
		}
		window.close();
	}
	else if(window.opener.window.opener) { // ...
		try{
			window.opener.window.opener.saved;
			window.opener.window.opener.focus();
			window.opener.window.opener.saved(prodFSC, 'manualcrop');
		}catch(e){}
		window.opener.document.location.reload();
		window.close();
	}
	else {
		interfaceModif = ( adresse.indexOf("FicheSociete_ModifImageProduit.php") >= 0 );
		ficheSociete   = ( adresse.indexOf("FicheSociete.php") >= 0 );
		// Si on vient de l'INTERFACE DE MODIF DES PHOTOS ou de la FICHE SOCIETE
		if(interfaceModif  || ficheSociete) {
			if(from) {
				window.opener.focus(); //debug IE7
				window.opener.document.location.reload();
				focus(); //debug IE7
				window.opener.window.opener.focus(); //debug IE7
				adresseGrandParent = window.opener.window.opener.document.location.href;
				if(adresseGrandParent.indexOf("FicheSocieteComparaison") >= 0 ) {
					//quand on vient de l'interface de comparaison apres avoir cliqué sur une image en ligne : droit = ''
					//(ie. quand il n'y a pas 2 produits sur la ligne de comparaison)
					//si on clique sur ces images, on doit recharger l'interface de comparaison pour faire aparaitre
					//la différence
					//(ie. quand la ligne a les 2 produits 'avant' et 'apres')
					if('' == droit) {
						window.opener.window.opener.reload_image(prod, type_image, ext_modif);
					}
					else {
						window.opener.window.opener.document.location.reload();
					}
				}
				if(adresseGrandParent.indexOf("FicheSociete") >= 0 ) {
					if('logo' == type_image) window.opener.reload_logo(prod , ext_modif);
					else window.opener.window.opener.reload_image(prod, type_image);
				}
				focus(); //debug IE7
			}
			else {
				window.opener.focus(); //debug IE7
				if(interfaceModif) window.opener.reload_image("<?=$prod?>");
				if(ficheSociete){
					if('logo' == type_image) window.opener.reload_logo(prod, ext_modif);
					else window.opener.reload_image(prod, type_image);
				}
				focus(); //debug IE7
			}
		}
		else {
			if('part' == type_image || 'salon' == type_image || 'press' == type_image) {
				window.opener.focus(); //debug IE7
				window.opener.reload_image(prod, type_image);
				focus(); //debug IE7
			}
		}
		window.opener.focus(); //pas debug IE7, c'est pour revenir à l'interface de retouche d'image avant de fermer la fenetre
		window.close();
	}
}

function delete_refused_product(companyId) {
    var $boxes = $('input[name=refused_product]:checked');
    var productIds = [];
    $boxes.each(function(index, element) {
        productIds.push($(element).attr("data-id"));
    });
    // verifier si le checkbox est séléctionnée
    if (productIds.length === 0) {
        alert("Veuillez sélectionner au moins un produit !");
        return;
    }
    //préparation des parametres à poster
    var refusedProducts = "";
    for (var i=0; i<productIds.length;i++ ){
        refusedProducts +="&refusedProducts[]="+productIds[i] ;
    } 
    //passe le data ,récupere coté php et afficher coté ajax
    $.ajax({
        url:	'/restricted/FicheSociete_deleteRefusedProduct.php?s=' + companyId,
        type: 	'POST',
        data: refusedProducts , // Inclure le donnée de productIds
        success: function(response) {
            // Affichage d'un array d'id dans le response
            if ("OK" === response) {
                if(!alert("La suppression des produits non éligibles a été faite avec succés et un email d'information a été envoyé au client")){ 
                    location.reload();
                };
            } else {
                alert("[ERROR] Une erreur est survenue lors de la suppression des produits non éligibles");
            }
        },
        error: function(xhr, status, error) {
            alert("[ERROR] Une erreur inconue est survenue");
        }
    });
}

