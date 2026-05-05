<script language="javascript" type="text/javascript">

			// <![CDATA[

			//////////////////////////////////////
			//		Pour la dérive ID = 20
			//////////////////////////////////////
			function RepareLienSsCat(ids, type) {
				if (type) {
					if (ids.indexOf('_') > 0) {
						idlien = ids.split('_');
					} else {
						idlien = Array();
						idlien[0] = ids;
					}
					for (i = 0; i < idlien.length; i++) {
						if (confirm("Supprimer la liaison Cat<>SousCat " + idlien[i] + "")) {
							SuppLienCsC(idlien[i]);
						}
					}
					if (confirm("Voulez vous relancer la requête ?")) {
						lance_requete(20, false, true);
					}
				}
			}

			function SuppLienCsC(id ,type) {
				xmlhttp_CsC = xmlhttp_gen();
				UrlCsC = "http://<?=make_url_site($l,'admin')?>/private/exceptionsDetection/derive_lien_catsouscat_clean.php?linkid=" + id;
				xmlhttp_CsC.open("GET", UrlCsC, true);
				xmlhttp_CsC.onreadystatechange = function() {
					if (xmlhttp_CsC.readyState == 4) {
						str = xmlhttp_CsC.responseText;
						if (!str){
							alert("Suppression Echouée \n Veuillez réessayer ultérieurement ...");
						}
					}
				}
				xmlhttp_CsC.send(null);
			}


			//////////////////////////////////////
			//		Pour la dérive ID = 106
			//////////////////////////////////////
			function ressoudre_106() {
				UrlSupp = "http://<?=make_url_site($l,'admin')?>/private/exceptionsDetection/derive_verif_statutcom.php?todo=modif";
				document.getElementById('matable106').parentNode.innerHTML = "<div id=\"matable106\"><?=$img_wait?></div>";
				xmlhttp_106 = xmlhttp_gen();
				xmlhttp_106.open("GET", UrlSupp, true);
				xmlhttp_106.onreadystatechange = function() {
					if (xmlhttp_106.readyState == 4) {
						if (xmlhttp_106.responseText == 1) {
							document.getElementById('matable106').parentNode.innerHTML = '<table cellspacing="1" cellpadding="3"><tr><th align="center">Tout est OK</th></tr></table>';
						} else {
							document.getElementById('matable106').parentNode.innerHTML = '<table cellspacing="1" cellpadding="3"><tr><th align="center">Il y a eu un problème de requète, merci de réessayer</th></tr></table>';
						}
					}
				}
				xmlhttp_106.send(null);
			}

			//////////////////////////////////////
			//		Pour la dérive ID = 107
			//////////////////////////////////////
			function ToutCocher_107(action) {
				if (action == "coche") {
					for (var i = 0; i < document.getElementById('pollutionannonceurs').elements.length; i++) {
						elem = document.getElementById('pollutionannonceurs').elements[i];
						if (elem.type == "checkbox") {
							elem.checked = true;
						}
					}
					document.getElementById("coche_107").value = "Tout décocher";
					document.getElementById("coche_107").onclick = function() {
						ToutCocher_107('decoche');
					};
				} else {
					for (var i = 0; i < document.getElementById('pollutionannonceurs').elements.length; i++) {
						elem = document.getElementById('pollutionannonceurs').elements[i];
						if (elem.type == "checkbox") {
							elem.checked = false;
						}
					}
					document.getElementById("coche_107").value = "Tout cocher";
					document.getElementById("coche_107").onclick = function() {
						ToutCocher_107('coche');
					};
				}
			}

			function ToutSupprimer_107() {
				if (confirm('Attention cette action va définitivement supprimer les produits des sociétés sélectionnées\n Toutes les données des produits concernant ces fiches seront supprimées de la base\n Etes vous sur que c\'est ce que vous voulez faire ?')) {
					var UrlSuppSoc = "/private/exceptionsDetection/derive_pollution_fiche_a_faire.php?todo=supprimer&listesoc=";
					var longueur=document.getElementById('pollutionannonceurs').elements.length;
					for (var i = 0; i < longueur; i++) {
						elem = document.getElementById('pollutionannonceurs').elements[i];
						if (elem.type == "checkbox") {
							if (elem.checked) {
								UrlSuppSoc += elem.value + ",";
							}
						}
					}
					var longueurchaine=UrlSuppSoc.length;
					if (UrlSuppSoc.charAt(longueurchaine-1) == ",") {
						UrlSuppSoc=UrlSuppSoc.substr(0, longueurchaine - 1);
					}
					// maintenant on va transférer tout ça au script ajax
					document.getElementById('matable107').parentNode.innerHTML = "<div id=\"matable107\"><?=$img_wait?></div>";
					xmlhttp_107 = xmlhttp_gen();
					xmlhttp_107.open("GET", UrlSuppSoc, true);
					xmlhttp_107.onreadystatechange = function() {
						if (xmlhttp_107.readyState == 4) {
							if (xmlhttp_107.responseText == 1) {
                                                            // ok, on ferme le popin
                                                            document.getElementById('matable107').parentNode.innerHTML = '<table cellspacing="1" cellpadding="3"><tr><th align="center">Suppression réussie</th></tr></table>';
                                                            jQuery('.modal-close').click();
							} else {
							    document.getElementById('matable107').parentNode.innerHTML = '<table cellspacing="1" cellpadding="3"><tr><th align="center">Il y a eu un problème de requète, merci de réessayer</th></tr></table>';
							}
						}
					}
					xmlhttp_107.send(null);
				}
			}

			//////////////////////////////////////
			//      Pour la dérive ID = 108
			//////////////////////////////////////
			function suppr_prod(id_prod, id_derive, id_soc) {
				if (confirm("Supprimer le produit=" + id_prod + " ? ")) {
					win_produit = window.open('/restricted/FicheSociete_SupprimerProduit.php?id_prod=' + id_prod + '&derive=' + id_derive + '&id_soc=' + id_soc, 'win_supprprod_devf_ae');
					win_produit.focus();
				}
			}

			//////////////////////////////////////
			//      Pour la dérive ID = 103
			//////////////////////////////////////
			function suppr_action_co(id_action_co) {
				if (confirm('Voulez vous supprimer ces ' + id_action_co.length + ' \'Action co et annonceurs sans correspondance\' ?')) {
					var url_suppr_action_co = "http://<?=make_url_site($l,'admin')?>/private/exceptionsDetection/derive_actionco_annonceurs_sans_corresp.supprimer.php?id_action_co=";
					for (var i = 0; i < id_action_co.length; i++) {
						xmlhttp_103 = xmlhttp_gen();
						xmlhttp_103.open("GET", url_suppr_action_co + id_action_co[i], true);
						xmlhttp_103.onreadystatechange = function() {
							// NE RIEN FAIRE.
						}
						xmlhttp_103.send(null);
					}
					lance_requete('103', false, true);
				}
			}

			//////////////////////////////////////
			//      Pour la dérive ID = 148
			//////////////////////////////////////
			var dvpi_tous_selectionnes = false;
			var dvpi_id_init = false;
			var dvpi_id = null;
			function dvpi_initialiser() {
				if (!dvpi_id_init) {
					var nb_dvpi_id = document.getElementById('nb_dvpi').value;
					dvpi_id = new Array(nb_dvpi_id);
					for (var i = 0; i < nb_dvpi_id; i++) {
						dvpi_id[i] = document.getElementById('var_dvpi_' + i).value;
					} // for
					dvpi_id_init = true;
				} // if
			} // function

			function dvpi_selectionner_tout(bouton) {
				dvpi_initialiser();
				if (dvpi_tous_selectionnes) {
					dvpi_tous_selectionnes = false;
					bouton.value = 'Sélectionner tout';
				} else {
					dvpi_tous_selectionnes = true;
					bouton.value = 'Déselectionner tout';
				} // if
				for (var i = 0; i < dvpi_id.length; i++) {
					document.getElementById(dvpi_id[i]).checked = dvpi_tous_selectionnes;
				} // for
			} // function
			function dvpi_vider_les_dates() {
				dvpi_initialiser();
				var dvpi_id_checked = '';
				for (var i = 0; i < dvpi_id.length; i++) {
					if (document.getElementById(dvpi_id[i]).checked == true) {
						dvpi_id_checked += dvpi_id[i].substr(5, dvpi_id[i].length) + ',';
					} // if
				} // for
				//alert(dvpi_id_checked);
				xmlhttp_requete = xmlhttp_gen();
				xmlhttp_requete.open('GET', '/private/exceptionsDetection/derive_video_pas_impossible.php?dvpi_id=' + dvpi_id_checked, true);
				xmlhttp_requete.onreadystatechange = function() {
					if (xmlhttp_requete.readyState == 4) {
						lance_requete('148', false, true);
					} // if
			 	} // function
				xmlhttp_requete.send(null);
			} // function

			//]]>

			//////////////////////////////////////
			//      Pour la dérive ID = 156
			//////////////////////////////////////
			function majax_156(e, refFiche){
				var sauvCoul = e.style.backgroundColor;
				e.style.backgroundColor = '#FF0000';
				var url = '/private/exceptionsDetection/derive_commercial_entierement_fermee.ajax.php?action=insereActionCo&chaineId='+refFiche;
				var xmlhttp = getXmlHttp();
				if(xmlhttp){
					xmlhttp.onreadystatechange = function() {}
					xmlhttp.open("GET",url, false);
					try{
						xmlhttp.send(null);
					}
					catch(e){
						alert(e.message);
					}
					var rep = xmlhttp.responseText;
					if(rep!='') alert(rep);
				}
				else{
					alert("probleme sjaxIt("+url+") ::xmlhttp n'est pas defini");
				}
				e.style.backgroundColor = sauvCoul;
				var listeId = refFiche.split(/,/);
				for(i=0; i<listeId.length; i++){
					document.getElementById('soc_'+listeId[i]).style.display = 'none';
				}
			}

			//////////////////////////////////////
			//      Pour la dérive ID = 158
			//////////////////////////////////////
			function majax_158(e, refFiche){
				var sauvCoul = e.style.backgroundColor;
				e.style.backgroundColor = '#FF0000';
				var url = 'derive_fiche_vide_a_supprimer.ajax.php?action=supprimeSociete&id='+refFiche;
				var xmlhttp = getXmlHttp();
				if(xmlhttp){
					xmlhttp.onreadystatechange = function() {}
					xmlhttp.open("GET",url, false);
					try{
						xmlhttp.send(null);
					}
					catch(e){
						alert(e.message);
					}
					var rep = xmlhttp.responseText;
					if(rep!='') alert(rep);
				}
				else{
					alert("probleme sjaxIt("+url+") ::xmlhttp n'est pas defini");
				}
				e.style.backgroundColor = sauvCoul;
			}

			//////////////////////////////////////
			//      Pour la dérive ID = 166
			//////////////////////////////////////
			function majax_166(e, refFiche){
				var sauvCoul = e.style.backgroundColor;
				e.style.backgroundColor = '#FF0000';
				var url = '/private/exceptionsDetection/derive_ouAcheter_pas_impossible.ajax.php?action=videServiceImpossible&chaineId='+refFiche;
				var xmlhttp = getXmlHttp();
				if(xmlhttp){
					xmlhttp.onreadystatechange = function() {}
					xmlhttp.open("GET",url, false);
					try{
						xmlhttp.send(null);
					}
					catch(e){
						alert(e.message);
					}
					var rep = xmlhttp.responseText;
					if(rep!='') alert(rep);
				}
				else{
					alert("probleme sjaxIt("+url+") ::xmlhttp n'est pas defini");
				}
				e.style.backgroundColor = sauvCoul;
				var listeId = refFiche.split(/,/);
				for(i=0; i<listeId.length; i++){
					document.getElementById('soc_'+listeId[i]).style.display = 'none';
				}
			}

			//////////////////////////////////////
			//      Pour les dérive ID = 158 a 167
			//////////////////////////////////////
			function majax(e, refFiche, url){
				var sauvCoul = e.style.backgroundColor;
				e.style.backgroundColor = '#FF0000';
				var xmlhttp = getXmlHttp();
				if(xmlhttp){
					xmlhttp.onreadystatechange = function() {}
					xmlhttp.open("GET",url, false);
					try{
						xmlhttp.send(null);
					}
					catch(e){
						alert(e.message);
					}
					var rep = xmlhttp.responseText;
					if(rep!='') alert(rep);
				}
				else{
					alert("probleme sjaxIt("+url+") ::xmlhttp n'est pas defini");
				}
				e.style.backgroundColor = sauvCoul;
				var listeId = refFiche.split(/,/);
				for(i=0; i<listeId.length; i++){
					document.getElementById('soc_'+listeId[i]).style.display = 'none';
				}
			}



		</script>
