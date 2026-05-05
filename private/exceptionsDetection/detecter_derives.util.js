<?php
/**
 * @addtogroup detecter_derives
 * @section fonctionnalitées des menus click droit
 * @theme les fonctionnalitées des interfaces
 * 
 * - Actualisation Intitulé, Commentaire sans rafraichir
 * - Les Fonctions du boutons droits
 * - Le masque des tableaux de résultats
 * - La gestion des etiquettes
 * - Le select_all universelle
 * - Alert pour les specificités par site
 *
 */
 
 /**
  * @addtogroup detecter_derives
  * @section fonciton d'ergonomie
  * @theme fonctions 
  *	etiquette : info commentaire et info access sur passage de souris
  * alert : les messages d'erreur ou d'info pourquoi refusé
  */

/*
 * Ticket : #2601
 * Sujet  : Interface de détection des dérives - Le cadrage sur FF ne fonctionne pas
 * 
 * Auteur : Camille ATTIA
 * Date   : 28.08.2008
 * 
 * Code Javascript clarifié et ré-indenté. 
 */

?>
			// --------------------------------------------------------------------
			// Routine d'actualisation
			var MyTime = '<?=strtotime("NOW")?>';
			var CreaTime = '<?=strtotime("NOW")?>';
		
			/**
			 * @theme appel ajax pour savoir si on a du nouveau depuis la création de la page 
			 * @param gazet : 0 ou 1 , spécifie si plateform index ou news
			 * @return aucun : mais appelle MettreAjour( responseText , gazet ) ou responseText!=0
			 */
			function VerifInfo(gazet) {
				if (!requete_en_cours) {
					requete_en_cours = true;
					xmlhttp_type = xmlhttp_gen();
					UrlActualiz = "/private/exceptionsDetection/detecter_derives.ajax.php?actionAjax=info&timeMaj=" + MyTime + "&timeCrea=" + CreaTime + "&Gazette=" + gazet + "&rand=" + (new Date()).getTime();
					xmlhttp_type.open("GET", UrlActualiz, true);
				 	xmlhttp_type.onreadystatechange = function() {
						if (xmlhttp_type.readyState == 4) {
							str = xmlhttp_type.responseText;
							//setTimeout("VerifInfo(" + (gazet ? "1" : "0") + ")", 20000); // 20s
							requete_en_cours = false;
							if (str.charAt(0) != 0) {
								MettreAJour( str , gazet );
							}
						}
				 	}
				 	xmlhttp_type.send(null);
				}
			}
	
			// --------------------------------------------------------------------
			// Mise à jour des intitulés et des étiquettes
	
			/**
			 * @theme met à jour les tables selon les modifs récuperer 
			 *  - intitulé
			 *  - commentaire
			 *  - requeteAccess
			 *  - Active ou pas (Visible ou non)
			 * .
			 * @param str : liste des infos reçu par ajax
			 * @param str : liste des infos reçu par ajax
			 * @param gazet : plateform 0=>index ou 1=>news
			 * @return aucun
			 */
			function MettreAJour(str, gazett) {
				DerivesElems = str.split('§!§');
				MyTime = DerivesElems[1] - 1;
				for (i = 2; i < DerivesElems.length; i++) {
					Elem = DerivesElems[i].split('§');	// tab_id_pos § Nom § Comm § ReqAcs § Etat
					Info = Elem[0].split('_'); 			// tab _ id _ pos
					Info[0] = Info[0].toLowerCase();
					if (document.getElementById(Elem[0]) != undefined) {
						document.getElementById(Elem[0]).innerHTML = Elem[1];
					}
					if (document.getElementById("bubulle_" + Info[1]) != undefined) {
						document.getElementById("bubulle_" + Info[1]).innerHTML = Elem[2];
					}
					if (document.getElementById("bulle_" + Info[1]) != undefined) {
						document.getElementById("bulle_" + Info[1]).innerHTML = Elem[3];
					}
					// Etat
					if (Elem[4]) {
						if (!gazett) {
							changeEtatJs(Info[0], Info[1], Info[2], Elem[4] );
						} else {
							document.location.reload();
						}
					}
					requete_en_cours = false;
				}
			}
	
			// --------------------------------------------------------------------
			// Gestion de la suppression
	
			/**
			 * @theme demande confirmation sur suppression définitive 
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun : appel supprimer_requete(id);
			 */
			function DemandeSuppRequete(elem) {
				tmp = elem.id.split('_');
				id = tmp[1];
				if (confirm(" Souhaitez vous vraiment supprimer définitivement le requête ID=" + id + " \n Intitulée : " + elem.innerHTML + " ? ")) {
					supprimer_requete(id);
				}
			}
		
			/**
			 * @theme appel ajax faisant la suppression de la base sur les sites
			 * @param id : id de la derive en base
			 * @return aucun : appel suppression ou alert echec
			 */
			function supprimer_requete(id) {
				var urlbase=window.location.href.replace("https://","").replace(/\/.*/,"");
				xmlhttp_supp = xmlhttp_gen();
				UrlSupp = "https://"+urlbase+"/private/exceptionsDetection/detecter_derives.ajax.php?actionAjax=supprim&id=" + id + "&rand=" + (new Date()).getTime();
				xmlhttp_supp.open("GET", UrlSupp, true);
				xmlhttp_supp.onreadystatechange = function() {
					if (xmlhttp_supp.readyState == 4) {
						str = xmlhttp_supp.responseText;
						if (str.charAt(0) == 1) {
							tmp = str.split('§');
							if (tmp[1] != 0) {
								suppression(tmp[1], tmp[2]);
							} else {
								window.location.reload();
							}
						} else {
							//alert(str);
							alert_echec();
						}
					}
				}
				xmlhttp_supp.send(null);
			}
	
			/**
			 * @theme fait la suppression de l'html
			 * @param pos : int ordre
			 * @param section : str manuel ou auto
			 * @return aucun
			 */
			function suppression(pos, section) {
				tabl = document.getElementById('tab_' + section);
				tabl.rows[pos].parentNode.removeChild(tabl.rows[pos]);
				for (i = pos; i <= max_derive; i++) {
					if (i != pos) {
						imgSup = document.getElementById('sup_' + section + '_' + i);
						imgSup.id = 'sup_' + section + '_' + (i - 1);
						imgInf = document.getElementById('inf_' + section + '_' + i);
						imgInf.id = 'inf_' + section + '_' + (i - 1);
						imgImg = document.getElementById('img_' + section + '_' + i);
						imgImg.id = 'img_' + section + '_' + (i - 1);
					}
					if (i < max_derive) {
						for (j = 0; j < tabl.rows[i].cells.length; j++) {
							oCell = tabl.rows[i].cells[j];
							newid = oCell.id.substr(0, oCell.id.indexOf('_') + 1) + section + '_' + i;
							oCell.id = newid;
							if (j > 2) {
								oCell.className = "div_deriv" + ((i % 2) + 1);
							}
						}
						scr_derive[i] = scr_derive[i + 1];
						id_derive[i] = id_derive[i + 1];
						dat_derive[i] = dat_derive[i + 1];
						etat_derive[i] = etat_derive[i + 1];
						place_derive[id_derive[i]] = i;
					} else {
						scr_derive[i] = -1;
						id_derive[i] = -1;
						dat_derive[i] = -1;
						etat_derive[i] = -1;
						place_derive[id_derive[i]] = undefined;
						max_derive--;
					}
				}
			}
	
			// --------------------------------------------------------------------
			// Fonctionalitées des menus
	
			// --------------------------------------------------------------------
			// Lancer une dérive depuis un click droit
	
			/**
			 * @theme cache les étiquettes et lance l'éxécution de la requête automatique
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function lance_derive_auto(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				lance_requete(tmp[2], false);
			}
	
			/**
			 * @theme cache les étiquettes et lance l'éxécution de la requête manuel
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function lance_derive_manuel(elem) {
				tmp = elem.id.split('_');
				window.open(elem.href);
				cache_etiquette(tmp[1]);
			}
	
			// --------------------------------------------------------------------
			// Ouverture d'une fenêtre popup d'édition
	
			/**
			 * @theme cache les étiquettes et execute editer ( id , type , pos , 0 ) spécifiant que nous sommes sur la plateform index
			 * pour ouvrir le popup d'édition des informations
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function editer_information(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				editer(tmp[1], tmp[0], tmp[2], 0);
			}
	
			/**
			 * @theme cache les étiquettes et execute editer ( id , type , pos , 0 ) spécifiant que nous sommes sur la plateform news
			 * pour ouvrir le popup d'édition des informations
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function editer_information_gazette(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				editer(tmp[1], tmp[0], tmp[2], 'gazet');
			}
	
			// --------------------------------------------------------------------
			// Ouverture d'une fenêtre popup de modification
	
			/**
			 * @theme cache les étiquettes et execute automatiz ( id , 'platform' ) spécifiant que nous sommes sur la plateform index
			 * pour ouvrir le popup d'édition des données du developpeur
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function editer_automate(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				automatiz(tmp[1], 'platform');
			}
	
			/**
			 * @theme cache les étiquettes et execute automatiz ( id , 'gazet' ) spécifiant que nous sommes sur la plateform news
			 * pour ouvrir le popup d'édition des données du developpeur 
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function editer_automate_gazette(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				automatiz(tmp[1], 'gazet');
			}
	
			// --------------------------------------------------------------------
			// Ouverture d'une fenêtre popup d'information
	
			/**
			 * @theme cache les étiquettes et execute voir_info_requete ( ideriv )
			 * pour ouvrir le popup de visualisation des informations d'une requete automatique 
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function voir_information(elem) {
				tmp = elem.id.split('_');
				type_tab = tmp[0].toLowerCase();
				ideriv = tmp[1];
				row = tmp[2];
				cache_etiquette(ideriv);
				tabl = document.getElementById('tab_' + type_tab);
				str_test = tabl.rows[row].cells[tabl.rows[row].cells.length - 1].innerHTML;
				if (str_test.search(/FONT/) != -1 || str_test.search(/font/) != -1) {
					voir_info_requete(ideriv);
				} else {
					alert("Les informations ne sont disponibles qu'une fois que la requête a été éxecutée ...");
				}
			}
	
			/**
			 * @theme cache les étiquettes et ouvre un popup de visualisation des informations d'une requete manuel 
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function voir_information_manuel(elem) {
				tmp = elem.id.split('_');
				type_tab = tmp[0].toLowerCase();
				ideriv = tmp[1];
				row = tmp[2];
				cache_etiquette(ideriv);
				UrlVoir = "/private/exceptionsDetection/detecter_derives.popup_voir.php?ID=" + tmp[1];
				popup_voir_info = window.open(UrlVoir, "information_derive_<?=$SITE_ID?>", centered_param(1000, 600) + " location=no, menu=no, resizable=yes, scrollbars=yes, statusbar=no");
				popup_voir_info.focus();
			}
	
			/**
			 * @theme prepare et envoi le formulaire avec les infos récupérées en live d'une execution de requete
			 * ouvre le popup de visualisation des informations d'une requete automatique 
			 * @param id_der : identifiant en base de la dérive
			 * @return aucun
			 */
			function voir_info_requete(id_der) {
				document.getElementById('requete').value = document.getElementById('exec_' + id_der).value;
				document.getElementById('req_access').value = document.getElementById('access_' + id_der).value;
				document.getElementById('statut').value = document.getElementById('td_' + id_der).innerHTML;
				document.getElementById('ID').value = id_der;
				// Récupérer l'intitulé
				base_derive= document.getElementById('info_' + id_der).innerHTML;
				debut = base_derive.search(/\">/) + 2;
				fin = base_derive.length - 4;
				document.getElementById('derive').value = base_derive.substr(debut, fin);
				popup_voir_info = window.open("", "information_derive_<?=$SITE_ID?>", centered_param(1000, 600) + " location=no, menu=no, resizable=yes, scrollbars=yes, statusbar=no");
				document.getElementById('voir_requete').target = 'information_derive_<?=$SITE_ID?>';
				document.getElementById('voir_requete').submit();
				popup_voir_info.focus();
			}
	
			// --------------------------------------------------------------------
			// Réactiver la dérive
	
			/**
			 * @theme cache les étiquettes
			 * autorise si pas de requete en cours la fonction remizEnJeu( id , pos , etat )
			 * sinon génére une alerte de requete en cours
			 * @param elem : l'élément d'où provient le click droit
			 * @return aucun
			 */
			function remise_en_jeu(elem) {
				tmp = elem.id.split('_');
				cache_etiquette(tmp[1]);
				if (!requete_en_cours) {
					requete_en_cours = true;
					remizEnJeu(tmp[1], 0, tmp[2]);
				} else {
					alert_en_cours();
				}
			}
	
			/**
			 * @theme appel ajax pour réactiver sur tous les sites la dérive concernée
			 * soit s'appel elle même pour faire le site suivant
			 * soit recharge la page
			 * @param id : identifiant de la dérive
			 * @param PosSite : le site demandé
			 * @param Active : statut à transmettre
			 * @return aucun
			 */
			function remizEnJeu(id, PosSite, Active) {
				site = Array("directindustry", "nauticexpo", "archiexpo");
				if (!PosSite) {
					PosSite = 0;
				}
				typActiv = Active!=0 ? 'ReActive' : 'RemizEnJeu';
				UrlRemiz = "https://admin." + site[PosSite] + ".com/r/detecter_derives.base.php?ID=" + id + "&" + typActiv + "=ok&rand=" + (new Date()).getTime();
				xmlhttp_rz = xmlhttp_gen();
				xmlhttp_rz.open("GET", UrlRemiz, true);
			 	xmlhttp_rz.onreadystatechange = function() {
					if (xmlhttp_rz.readyState == 4){
						if (site[PosSite] != undefined) {
							//remizEnJeu(id, PosSite, Active);
						} else {
							requete_en_cours = false;
							window.location.reload();
						}
					}
				}
				xmlhttp_rz.send(null);
			}
	
			// --------------------------------------------------------------------
			// OUTILS GENERAUX :
			//    * Affichage ou non des dérives inactives.
			//    * Gestion des étiquettes.
			//    * Sélection totale d'un formulaire.
			//    * Module Un - Exception.
			//    * Vérification spécifique.
	
			// --------------------------------------------------------------------
			// Etiquette : id = bulle_ et bubulle_
	
			/**
			 * @theme gére l'affichage des étiquettes 
			 * @param nom : identifiant de l'étiquette
			 * @param etat : visibilité de l'étiquette
			 * @return aucun
			 */
			function montre_etiquette(nom, etat) {
				elem = document.getElementById(nom);
				if (elem.innerHTML != '') {
					if (etat) {
						if (elem.style) {
							elem.style.display = '';
						} else {
							elem.visiblity = 'show';
						}
					} else {
						if (elem.style) {
							elem.style.display = 'none';
						} else {
							elem.visiblity = 'hidden';
						}
					}
				}
			}
	
			// --------------------------------------------------------------------	
			// Disparition des dérives inactives
	
			/**
			 * @theme spécifié un état de visibilité d'un élément HTML
			 * @param NomElem : Identifiant de l'élément HTML
			 * @param force_etat : Permet de forcer l'état de visibilité des inactives de cette table sinon change l'état
			 * @return aucun
			 */
			function aff_derive(NomElem, force_etat) {
				div = document.getElementById(NomElem);
				if (div.innerHTML.length > 0 || force_etat != -1) {
					if (div.style) {
						if (force_etat == 0 || (div.style.display == '' && force_etat == -1)) {
							div.style.display = 'none';
						} else {
							div.style.display = '';
						}
					} else {
						if (force_etat == 0 || (div.visiblity == 'show' && force_etat == -1)) {
							div.visiblity = 'hidden';
						} else {
							div.visiblity = 'show';
						}
					}
				}
			}
	
			/**
			 * @theme force la visibilitée des étiquettes d'une requête
			 * @param id : identifiant de la requete
			 * @return aucun
			 */
			function cache_etiquette(id) {
				aff_derive('bulle_' + id, 0);
				aff_derive('bubulle_' + id, 0);
			}
	
			// --------------------------------------------------------------------
			// Gestion des alertes
			
			function alert_en_cours() {
				alert("Opération interdite pendant l'éxécution des ou d'une requéte(s) automatiques");
			}
	
			function alert_echec() {
				alert("L'opération a echoué ...\n veuillez réessayez !");
			}
	
			// Alerte : retire spécifique
			function AlertSpec(elem) {
				if (!elem.checked) {
					if (confirm("Vous remmettez ce champ commun aux sites !!! \n Vous écraserez les autres ...\n Etes vous sur ?")) {
						return true;
					} else {
						elem.checked = true;
					}
				}
			}
