<?php
/**
 * @addtogroup detecter_derives
 * @section fonctionnalitées de la plate forme index
 * @theme gestion de la plateform index
 *
 * aussi utilisé pour la plateform gazette
 *
 * tableau des requetes
 * lancement et jukebox des requetes
 * ajax change : ordre, etat, section
 * indiquation requete par coloration dans les tables
 *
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

			var memo_contenu       = Array();
			memo_contenu["auto"]   = Array();
			memo_contenu["Result"] = Array();

			var popup_editer_derive = false;
			var popup_voir_info     = false;

			var no_change_ordre  = false;
			var requete_en_cours = false;
			var ask_stop_requete = false;

			var vis_actu = Array();
			vis_actu[0]  = 'none';
			vis_actu[1]  = 'none';

			var id_derive    = Array();
			var scr_derive   = Array();
			var dat_derive   = Array();
			var etat_derive  = Array();
			var place_derive = Array();
			var max_derive   = 0;
			var pos_derive   = 0;

			var max_manuel  = 0;
			var stat_derive = Array();
			var memo_elle   = -1;

			var count_node = 0;
			var ListeNode  = new Array();

			// --------------------------------------------------------------------
			// Gestion des requètes manuelles

			/**
			 * @theme instancie la gestion des requetes manuelles
			 * stat_derive : etat actif ou non
			 * max_manuel : le nombre total de requetse manuelles
			 * @param onof : activité de la requete
			 */
			function add_manuel(onof) {
				max_manuel++;
				stat_derive[max_manuel] = onof;
			}

			// --------------------------------------------------------------------
			// Gestion des requètes automatiques

			/**
			 * @theme instancie la gestion des requetes automatiques
			 *  - scr_derive : associe à une position , le script à exécuter
			 *  - id_derive : associe un id à une position
			 *  - dat_derive : associe à la position , la date de traitement
			 *  - etat_derive : associe à la position, l'état d'activité
			 *  - place_derive : associe à l'id , la position
			 * .
			 * max_derive : le nombre total de requetes automatiques
			 * @param src : script
			 * @param idD : identifiant de la requete
			 * @param dat : date enregistrée du dernier traitement
			 * @param onof : etat d'activité
			 */
			function add_requete(src, idD, dat, onof) {
				max_derive++;
				scr_derive[max_derive] = src;
				id_derive[max_derive] = idD;
				dat_derive[max_derive] = dat;
				etat_derive[max_derive] = onof;
				place_derive[idD] = max_derive;
			}

			/**
			 * @theme lance l'éxecution de toutes les requetes automatiques une à une
			 * change les boutons en stop/reprendre
			 * @param aucun
			 * @return aucun
			 */
			function start_requete() {
				if (!requete_en_cours) {
					if (max_derive > 0) {
						pos_derive = 0;
						ask_stop_requete = false;
						suite_requete(true);
						change_boutton(true);
					}
				} else {
					ask_stop_requete = true;
					change_boutton(false);
				}
			}

			/**
			 * @theme inverse entre les boutons démarrer/arreter et pause/reprendre
			 * @param lancement : etat lancée ou etat arreté
			 * @return aucun
			 */
			function change_boutton(lancement) {
				if (lancement) {
					document.getElementById('pause_req_1').value = " Pause ";
					document.getElementById('pause_req_2').value = " Pause ";
					document.getElementById('demar_req_1').value = " Arrêter ";
					document.getElementById('demar_req_2').value = " Arrêter ";
				} else {
					document.getElementById('pause_req_1').value = " Reprendre ";
					document.getElementById('pause_req_2').value = " Reprendre ";
					document.getElementById('demar_req_1').value = " Démarrer ";
					document.getElementById('demar_req_2').value = " Démarrer ";
				}
			}

			/**
			 * @theme met en pause la succession d'exécution des requêtes
			 * @param aucun
			 * @return aucun
			 */
			function pause_requete() {
				if (!requete_en_cours) {
					ask_stop_requete = false;
					suite_requete(true);
					change_boutton(true);
				} else {
					change_boutton(false);
					ask_stop_requete = true;
				}
			}

			/**
			 * @theme lance la requete suivante ou informe de la fin des exécutions
			 * @param continu : spécifie s'il s'agit de lancements successifs ou spécifique
			 * @return aucun
			 */
			function suite_requete(continu) {
				if (continu && !ask_stop_requete) {
					if (pos_derive < max_derive) {
						pos_derive++;
						requete_en_cours = false;
						lance_requete(pos_derive, continu, false);
					} else {
						requete_en_cours = false;
					}
				} else {
					requete_en_cours = false;
				}
				if(!requete_en_cours) {
					if (document.getElementById('inform_autorise_haut').style.color != '#228822') {
						document.getElementById('inform_autorise_haut').innerHTML = 'Les dérives ont données leurs résultats';
						document.getElementById('inform_autorise_haut').style.color = '#228822';
						document.getElementById('inform_autorise_bas').innerHTML = 'Les dérives ont données leurs résultats';
						document.getElementById('inform_autorise_bas').style.color = '228822';
						init_inform();
					}
				} else {
					if (document.getElementById('inform_autorise_haut').style.color != '#CC3333') {
						document.getElementById('inform_autorise_haut').innerHTML = 'REQUETE EN COURS : vous ne pouvez ni déplacer, ni des/activer les dérives';
						document.getElementById('inform_autorise_haut').style.color = '#CC3333';
						document.getElementById('inform_autorise_bas').innerHTML = ' REQUETE EN COURS : vous ne pouvez ni déplacer, ni des/activer les dérives';
						document.getElementById('inform_autorise_bas').style.color = '#CC3333';
						init_inform();
					}
				}
			}

			/**
			 * @theme place en évidence le statut des exécutions si nous y affichons quelque chose
			 * @param aucun
			 * @return aucun
			 */
			function init_inform() {
				document.getElementById('inform_autorise_haut').style.padding = '8px';
				document.getElementById('inform_autorise_haut').style.borderWidth = '2px';
				document.getElementById('inform_autorise_bas').style.padding = '8px';
				document.getElementById('inform_autorise_bas').style.borderWidth = '2px';
			}

			function parcourt(n) {
				var countinuer = true;
				if (n.nodeType == 1) {
					if (n.getAttribute('name') == 'IdSoCiEtE') {
						ListeNode[count_node] = n;
						count_node++;
						countinuer = false;
					}
				} else{
					countinuer = false;
				}
				if (countinuer) {
					if (n.hasChildNodes()) {
						var nbchildren = n.childNodes.length;
						for (var i = 0; i < nbchildren; i++){
							parcourt(n.childNodes[i]);
						}
					}
				}
			}

			function add_OuvreAccess(n) {
				count_node = 0;
				ListeNode = new Array();
				//alert(n.innerHTML);
				parcourt(n);
				var nbMax = ListeNode.length;
				//alert("nombre d'element dans ListeNode "+nbMax);
				for (var i = 0; i < nbMax; i++){
					var currentNode = ListeNode[i];
					var contenuNode = currentNode.innerHTML;
					var patt = new RegExp(/^([^\d]*)(\d+)([^\d]*)$/gi);
					var result = patt.exec(contenuNode);
					var tecos = null;
					var idsoc = null;
					if (result) {
						if (result.length && result.length > 1){
							var idsoc = result[2];
						}
					}
					if (idsoc && idsoc != 0 && idsoc != '0'){
						tecos = AssoTec[idsoc];
						if (tecos == '') {   // Pas d'association Tecos avec la fiche.
							tecos = 'Chris'; // On force 'Chris' pour pouvoir ouvrir Access.
						}
						var new_contenu = '<a href="#" onclick="OuvreAccess(\'' + tecos + '\', \'' + idsoc + '\');return false;" style="cursor:pointer">' + idsoc + '</a>';
						currentNode.innerHTML = new_contenu;
					 } else{
						//alert("probleme lors de la recuperation de l'ID societe : idsoc = "+idsoc);
					 }
				}
			}

			/**
			 * @theme exécute une requete en ajax
			 * le lancement n'aura lieu qu'aprés étude des propriétés de la requete , activité et script
			 *  - gére l'apparition d'une barre d'attente sur la ligne correspondant à la requete exécutée
			 *  - affiche OK ou NOK avec la date de lancement
			 *  - place le tableau de résultats dans la table des résultats
			 *  - appel suite_requete à la fin si tout s'est bien passé
			 *  - génére une alerte si deja une requete en cours
			 * .
			 * @param num_deriv : identifiant numerique ( id ou pos )
			 * @param continu : transmet l'aspect successif ou spécifique du lancement
			 * @param IsId : booléen précise si le num_derive est un id , par défaut la position
			 * @return aucun : lance set_tout_ok
			 */
			function lance_requete(num_deriv, continu, IsId) {
				if (!requete_en_cours) {
					requete_en_cours = true;
					ask_stop_requete = false;
					if (IsId) {
						num_deriv = place_derive[num_deriv];
					}
					script = scr_derive[num_deriv];
					idd = id_derive[num_deriv];
					dat = dat_derive[num_deriv];
					eta = etat_derive[num_deriv];

					if (eta == "on" && script != -1) {
						aff_derive('bt_info_' + idd, 0);
						xmlhttp_lance = xmlhttp_gen();
						document.getElementById('td_' + idd).innerHTML = "<?=$img_wait?>";
						document.getElementById('h2_' + idd).innerHTML = "<?=$img_wait?>";
						indique_requete(idd);
						divtab = document.getElementById("requete_" + idd);
						divtab.innerHTML = "";
						separateur = "?";
						if (script.indexOf("?") >= 0) {
							separateur = "&";
						} else {
							separateur = "?";
						}
						//on ajoute /private pour quand on relance depuis les interfaces restricted
						xmlhttp_lance.open("GET","/private/exceptionsDetection/" + script + separateur + "rand=" + (new Date()).getTime(), true);
						//alert("/private/"+script+separateur+"rand="+(new Date()).getTime());
					 	xmlhttp_lance.onreadystatechange = function() {
							if (xmlhttp_lance.readyState == 4) {
								divtab.innerHTML = xmlhttp_lance.responseText;
								add_OuvreAccess(divtab);
								// IE will give error if you try to access element which is null so check that first
								if(document.getElementById("etat_" + idd) && (elementidd =
									document.getElementById("etat_" + idd))){
                                    set_tout_ok(idd, elementidd.value, dat, continu);
								}
								suite_requete(continu);
							}
					 	}
						xmlhttp_lance.send(null);
					} else{
					 	suite_requete(continu);
					}
				} else {
					alert_en_cours();
				}
			}

            /**
             * Choix de l'assoTech proposé dans la liste déroulante.
             */
            function chooseAssoTech(e) {
                var element = e.currentTarget;
                if (0 == element.selectedIndex) {
                    return false;
                }

                modifyAssoTech(element.value, element.dataset.company, "soc_" + element.dataset.company);
            }

			/**
			 * modifie l'assoTech de la societe
			 * @param assoTech
			 * @param idSociete
			 *
			*/
			function modifyAssoTech(assoTech,idSociete,idLigneTab){
			     xmlhttp_lance = xmlhttp_gen();
			     xmlhttp_lance.open("GET","/restricted/modifyAssoTech.php?idSoc="+idSociete+"&assoTech="+assoTech+"&rand=" + (new Date()).getTime(), true);
			     xmlhttp_lance.onreadystatechange = function() {
                    if (xmlhttp_lance.readyState == 4) {
                        document.getElementById(idLigneTab).style.display="none";
                    }
                 }
                  xmlhttp_lance.send(null);
			}

			/**
			 * @theme restitue le nombre de dérives.
			 * déclare l'événement onclick sur cette info pour ouvrir un popup d'information
			 * si appel spécifique et non successif on place le visiteur sur le résultat
			 * @param id_der : identifiant de la dérive
			 * @param countError : Nombre de dérives
			 * @param datep : date de réponse
			 * @param HaveSuite : précise si nous sommes dans une succession d'appel ou un lancement spécifique et unique
			 * @return aucun
			 */
			function set_tout_ok(id_der, countError, datep, HaveSuite) {
				date = new Date();
				dateY = date.getFullYear();
				datem = date.getMonth()+1;
				if (datem < 10) {
					datem = "0" + datem;
				}
				dated = date.getDate();
				if (dated < 10) {
					dated = "0" + dated;
				}
				dateH = date.getHours();
				if (dateH < 10){
					dateH = "0" + dateH;
				}
				datei = date.getMinutes();
				if (datei < 10) {
					datei = "0" + datei;
				}
				dates = date.getSeconds();
				if (dates < 10){
					dates = "0" + dates;
				}
				if (countError > 0) {
					document.getElementById('td_' + id_der).innerHTML = "<font color=red>"+ countError +"&nbsp;/&nbsp;" + datep + "</font>";
				} else {
                    document.getElementById('td_' + id_der).innerHTML = "<font color=blue>"+ countError +"&nbsp;/&nbsp;" + dateY + "-" + datem + "-" + dated + "&nbsp;" + dateH + ":" + datei + ":" + dates + "</font>";
				}
				document.getElementById('h2_' + id_der).innerHTML = document.getElementById('td_' + id_der).innerHTML;
				tmp_req = document.getElementById('exec_' + id_der).value;
				while (tmp_req.search(/\\\'/) != -1) {
					tmp_req = tmp_req.replace(/\\\'/,"'");
				}
				aff_derive('bt_info_' + id_der, 1);
				document.getElementById('bulle_' + id_der).innerHTML = tmp_req;
				document.getElementById('td_' + id_der).style.cursor = 'pointer';
				document.getElementById('td_' + id_der).onclick = function() {
					voir_info_requete( id_der );
				}
				if (!HaveSuite) {
					PosDiez = window.location.href.indexOf('#');
					if (PosDiez) {
						StrUrl = window.location.href.substr(0, PosDiez);
					} else {
						StrUrl = window.location.href;
					}
					window.location.href = StrUrl + "#" + id_der;
				}
			}

			/**
			 * @theme appel ajax et modification html suite à une demande de changement d'ordre
			 * génére une alert si echec de l'appel xmlhttp
			 * fait suivre aussi les tableaux javascript d'interfaçage des requetes entre id et pos
			 * inverse les contenus de cellule de deux lignes
			 * sinon génére une alerte si une requete en cours
			 * @param sens : + ou -
			 * @param elem : l'élément où le visiteur à clické, splité donnera les infos dont nous avons besoin
			 * @return aucun
			 */
			function change_ordre_requete(sens, elem) {
				tmp = elem.id.split('_');
				typ = tmp[1];
				tab = 'tab_' + typ;
				ligne1 = tmp[2];
				if (!no_change_ordre && (tab=='tab_manuel' || (tab=='tab_auto' && !requete_en_cours))) {
					tableau = document.getElementById(tab);
					nb_elem = tableau.rows.length;
					if (sens == "+") {
						ligne2 = parseInt(ligne1) + 1;
					} else {
						ligne2 = ligne1 - 1;
					}
					if (ligne2 > 0 && ligne2 < nb_elem) {
						if (typ == "auto") {
							id1 = id_derive[ligne1];
							id2 = id_derive[ligne2];
						} else {
							id1 = recup_id(tab, ligne1);
							id2 = recup_id(tab, ligne2);
						}
						xmlhttp_ord = xmlhttp_gen();
						url = "detecter_derives.ajax.php?actionAjax=maj&ch=Ordre&type=" + typ + "&val=" + ligne2 + "&old=" + ligne1 + "&id=" + id1 + "&id2=" + id2;
						xmlhttp_ord.open("GET", url + "&rand=" + (new Date()).getTime(), true);
					 	xmlhttp_ord.onreadystatechange = function() {
							if (xmlhttp_ord.readyState == 4) {
								str = xmlhttp_ord.responseText;
								if (str.charAt(0) == 1) {
									if (tab == "tab_auto") {
										// Les requètes
										//setRowColor(ligne1, false);
										//setRowColor(ligne2, false);
										mem_dat = dat_derive[ligne1];
										mem_src = scr_derive[ligne1];
										mem_etat = etat_derive[ligne1];
										id_derive[ligne1] = id2;
										dat_derive[ligne1] = dat_derive[ligne2];
										scr_derive[ligne1] = scr_derive[ligne2];
										etat_derive[ligne1] = etat_derive[ligne2];
										id_derive[ligne2] = id1;
										dat_derive[ligne2] = mem_dat;
										scr_derive[ligne2] = mem_src;
										etat_derive[ligne2] = mem_etat;
										place_derive[id1] = ligne2;
										place_derive[id2] = ligne1;
										// Les résultats de requètes
										tabl2 = document.getElementById("tab_result");
										oRow = tabl2.rows[ligne1];
										nb_cell = oRow.cells.length;
										for (i = 0; i < nb_cell; i++) {
											if (tabl2.rows[ligne2].cells[i].id != "num_" + ligne2) {
												temp = tabl2.rows[ligne2].cells[i].innerHTML;
												tabl2.rows[ligne2].cells[i].innerHTML = oRow.cells[i].innerHTML;
												oRow.cells[i].innerHTML = temp;
											}
										}
									} else {
										mem_stat = stat_derive[ligne1];
										stat_derive[ligne1] = stat_derive[ligne2];
										stat_derive[ligne2] = mem_stat;
									}
									// L'affichage
									oRow = tableau.rows[ligne1];
									nb_cell = oRow.cells.length;
									for (i = 0; i < nb_cell; i++) {
										if (tableau.rows[ligne2].cells[i].id == "actif_" + ligne2) {
											temp = document.getElementById('img_' + typ + '_' + ligne2).src;
											document.getElementById('img_' + typ + '_' + ligne2).src = document.getElementById('img_' + typ + '_' + ligne1).src;
											document.getElementById('img_' + typ + '_' + ligne1).src = temp;
										} else {
											if (tableau.rows[ligne2].cells[i].id != tab + "_" + ligne2) {
												temp = tableau.rows[ligne2].cells[i].innerHTML;
												tableau.rows[ligne2].cells[i].innerHTML = oRow.cells[i].innerHTML;
												oRow.cells[i].innerHTML = temp;
											}
										}
									}
									affich(tab, true);
								} else {
							  		alert_echec();
							  	}
							}
					 	}
				 		xmlhttp_ord.send(null);
				 	}
				} else {
					if(requete_en_cours) {
						alert_en_cours();
					}
				}
			}

			/**
			 * @theme appel ajax et modification html suite à une demande de changement d'etat
			 *  - génére une alert si echec de l'appel xmlhttp
			 *  - met à jour l'image, le tableau etat_derive ou stat_derive si auto ou manuel
			 *   appel changeEtatJs( typ , idd , pos , val ) pour faire suivre l'HTML
			 *  - sinon génére une alerte si une requete en cours
			 * .
			 * @param sens : + ou -
			 * @param elem : l'élément où le visiteur à clické, splité donnera les infos dont nous avons besoin
			 * @return aucun
			 */
			function change_etat_requete(elem) {
				tmp = elem.id.split('_');
				typ = tmp[1];
				pos = tmp[2];
				if (typ == 'manuel' || (typ == 'auto' && !requete_en_cours)) {
					xmlhttp_etat = xmlhttp_gen();
					if (typ == "auto") {
						stat = etat_derive[pos];
					} else {
						stat = stat_derive[pos];
					}
					if (stat == 'on') {
						val = 'of';
					} else {
						val = 'on';
					}
					tabl = 'tab_' + typ;
					idd = recup_id(tabl, pos);
					urlAjax = "exceptionsDetection/detecter_derives.ajax.php?actionAjax=maj&ch=Etat&val=" + val + "&id=" + idd + "&type=" + typ + "&rand=" + (new Date()).getTime();
					//alert(urlAjax);
					xmlhttp_etat.open("GET", urlAjax, true);
			 		xmlhttp_etat.onreadystatechange = function() {
						if (xmlhttp_etat.readyState == 4) {
							str = xmlhttp_etat.responseText;
							// alert(str);
							if (str.charAt(0) == 1) {
								changeEtatJs(typ, idd, pos, val);
							} else {
								alert_echec();
							}
						}
				 	}
					xmlhttp_etat.send(null);
				} else {
					if (requete_en_cours) {
						alert_en_cours();
					}
				}
			}

			/**
			 * @theme effectue la visualisation d'un changement d'etat actif/inactif
			 *  - affiche le nouvel etat et met à jour l'image feu_vert/feu_rouge dans le tableau de liste
			 *  - affiche le nouvel etat dans le tableau des résultats
			 *  - change la couleur en bordeaux-marron pour faciliter l'interpretation visuelle, en changeant le style css appliqué
			 *  - lance une actualisation de maintien des actives visible et des inactifs invisibles selon le statut choisi préalablement (appel de aff_derive)
			 * .
			 * @param string typ : auto ou manuel
			 * @param int idd : id en base de la requête
			 * @param int pos : ordre
			 * @param mixed/booleen val : on/false
			 * @return aucun
			 */
			function changeEtatJs(typ, idd, pos, val) {
				src_feu = (val == 'on' ? 'vert' : 'rouge');
				div_clas = (val=='on' ? '' : 'inactif');
				document.getElementById('img_' + typ + '_' + pos).src = 'http://<?= make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/feu_' + src_feu + '.jpg';
			    cache_etiquette(idd);
				if (typ == "auto") {
					etat_derive[pos] = val;
					base1 = document.getElementById('td_' + idd).innerHTML;
					base2 = document.getElementById('etat_result_' + pos).innerHTML;
					if (!memo_contenu["auto"][idd] && memo_contenu["auto"][idd] != -1) {
						memo_contenu["auto"][idd] = (base1 == '&nbsp;Inactive&nbsp;' ? -1 : '');
						memo_contenu["Result"][idd] = (base2 == 'Inactive' ? -1 : '');
						MemoHtml = 'Desactivée';
						InfoResult = "Arrêtée";
					}
					if (val == 'on') {
						if (memo_contenu["auto"][idd] && memo_contenu["auto"][idd] != -1) {
							MemoHtml = memo_contenu["auto"][idd];
							InfoResult = memo_contenu["Result"][idd];
						} else {
							MemoHtml = "Active";
							InfoResult = "Relancée";
						}
					} else {
						if (memo_contenu["auto"][idd] == -1 ) {
							MemoHtml = 'Inactive';
							InfoResult = 'Inactive';
						} else {
							MemoHtml = 'Désactivée';
							InfoResult = 'Arrêtée';
						}
					}
					document.getElementById('td_' + idd).innerHTML = MemoHtml;
					document.getElementById('td_' + idd).className = div_clas;
					document.getElementById('etat_result_' + pos).innerHTML = InfoResult;
				} else {
					stat_derive[pos] = val;
				}
				document.getElementById('info_' + idd).className = div_clas;
				affich('tab_' + typ, true);
			}

			/**
			 * @theme appel ajax et modification html suite à une demande de changement de section (type auto ou manuel)
			 *  - génére une alert si echec de l'appel xmlhttp
			 *  - tag la ligne et bloque le changement d'ordre, oblige une réactualisation
			 *  - sinon génére une alerte si une requete en cours
			 * .
			 * @param elem : l'élément où le visiteur à clické, splité donnera les infos dont nous avons besoin
			 * @return aucun
			 */
			function change_type_requete(elem) {
				tmp = elem.id.split('_');
				typ = tmp[0];
				id = tmp[1];
				pos = tmp[2];
				aff_derive('bulle_' + tmp[1], 0);
				aff_derive('bubulle_' + tmp[1], 0);
				if (!requete_en_cours) {
					if (confirm("Voulez vous vraiment changer la dérive de section \n vous perdrez l'ordre et sera à la fin de sa nouvelle section !\n")) {
						if(<?
						   if (isset($exclu_auto) && is_array($exclu_auto) && count($exclu_auto)) {
								foreach ($exclu_auto as $i => $IdDeriv) {
									echo ($i ? " || " : "")." id==".$IdDeriv;
								}
						   } else{
							   echo "false";
						   }
						?>) {
							alert('Cette dérive reste obligatoirement en manuel ...');
						} else {
							var urlbase=window.location.href.replace("https://","").replace(/\/.*/,"");
							xmlhttp_type = xmlhttp_gen();
							old = typ;
							typ = (old == 'Auto' ? 'Manuel' : 'Auto');
							xmlhttp_type.open("GET","https://"+urlbase+"/private/exceptionsDetection/detecter_derives.ajax.php?actionAjax=maj&ch=Section&val=" + typ + "&old=" + old + "&id=" + id + "&rand=" + (new Date()).getTime(), true);
						 	xmlhttp_type.onreadystatechange = function() {
								if (xmlhttp_type.readyState == 4){
									str = xmlhttp_type.responseText;
									//alert(str);
									if (str.charAt(0) == 1) {
										no_change_ordre = true;
										imag = document.getElementById('img_' + typ + '_' + pos);
										imag.src = '../images_<?=$SITE_ID?>/2ai/feu_rouge.jpg';
										imag.onclick = '';
										imag.style.cursor = '';
										if (old == "auto") {
											etat_derive[tmp[2]] = 'of';
										} else {
											stat_derive[tmp[2]] = 'of';
										}
										td_info = document.getElementById('info_' + id);
										deriv_memo = document.getElementById(elem.id).innerHTML;
										td_info.innerHTML = '<div class="tdeplac"><span style="float:left;" class="deplace">DEPLACER VERS ' + typ.toUpperCase() + '</span><span style="float:right;" class="deplace">DEPLACER VERS ' + typ.toUpperCase() + '</span>' + deriv_memo + '</div>';
									} else {
										alert_echec();
									}
								}
						 	}
						 	xmlhttp_type.send(null);
						}
					}
				} else {
					alert_en_cours();
				}
			}

			/**
			 * @theme gére l'affichage ligne par ligne d'un tableau
			 * permet de faire disparaitre les incatives et de faire apparaitre par réactivation
			 * @param tab : table concerné
			 * @param force : permet de forcer la visibilité sinon récupére la visibilité des inactifs en cours
			 * @return aucun
			 */
			function affich(tab, force) {
				indice = (tab == 'tab_manuel' ? 1 : 0);
				if (!force) {
					vis_actu[indice] = vis_actu[indice] ? '' : 'none';
				}
				tableau = document.getElementById(tab);
				nb_tr = tableau.rows.length;
				for (i = 1; i < nb_tr; i++) {
					id_r = recup_id(tab, i);
					if (id_r) {
						oRow = tableau.rows[i];
						if (!indice) {
							stat = etat_derive[i];
						} else {
							stat = stat_derive[i];
						}
						if (stat == 'of') {
							if (oRow.style) {
								oRow.style.display = vis_actu[indice];
							} else {
								oRow.visibility = (vis_actu[indice] == 'none' ? 'hidden' : 'show');
							}
						} else {
							if (oRow.style) {
								oRow.style.display = '';
							} else {
								oRow.visibility = 'show';
							}
						}
					}
				}
			}

			/**
			 * @theme recupére l'id selon la position dans le tableau en lisant un id précis (nécessaire pour les manuels)
			 * @param tab : le tableau de liste concerné
			 * @param row : la ligne ou le click à eu lieu
			 * @return id : identifiant numeric de la requete associé à cettte position
			 */
			function recup_id(tab, row) {
				tableau = document.getElementById(tab);
				myRow = tableau.rows[row];
				str = myRow.cells[3].innerHTML;
				tmp = str.match(/info_([0-9]+)/);
				id_row = tmp[1];
				return(id_row);
			}

			/**
			 * @theme mettre en valeur par des couleurs la ligne correspondant à une requete voulu
			 * rétablie les couleurs de la derniére modifié
			 * mémorise la derniére changé
			 * @param id_elle : l'identifiant de la requete
			 */
			function indique_requete(id_elle) {
				elle = place_derive[id_elle];
				bgClr = etat_derive[elle]=='on'?'#669966':'#996666';
				document.getElementById('elle_'+elle).style.backgroundColor = bgClr;
				document.getElementById('num_'+elle).style.backgroundColor = bgClr;
				setRowColor( elle , bgClr );
				bord_visible = '2px solid '+(etat_derive[elle]=='on'?'#66bb66':'#bb6666');
				document.getElementById('elle_'+elle).style.border = bord_visible;
				document.getElementById('elle_'+elle).style.borderRightColor = bgClr;
				document.getElementById('num_'+elle).style.border = bord_visible;
				document.getElementById('num_'+elle).style.borderRightColor = bgClr;
				document.getElementById('num_'+elle).style.borderLeftColor = bgClr;
				document.getElementById('result_'+elle).style.border = bord_visible;
				document.getElementById('result_'+elle).style.borderLeftColor = bgClr;
				if( memo_elle != elle ) {
					desindique_requete( false );
				}
				memo_elle = elle;
			}

			/**
			 * @theme rétablie les couleurs de la ligne d'un tableau de résultats et appel setRowColor pour gérer le tableau de liste
			 * @param force_pos : option permettant de demandé une ligne en particulier sinon gére la derniére modifié par indication colorié
			 * @return aucun
			 */
			function desindique_requete(force_pos) {
				do_elle = false;
				if (force_pos) {
					do_elle = place_derive[force_pos];
				} else {
					if (memo_elle != -1) {
						do_elle = memo_elle;
					}
				}
				if (do_elle) {
					document.getElementById('elle_' + do_elle).style.backgroundColor = "<?= $SITE_BGCOLOR ?>";
					document.getElementById('num_' + do_elle).style.backgroundColor = "<?= $SITE_BGCOLOR ?>";
					setRowColor(do_elle, false);
					/* -----------------------------------------------------------------
					 * Ticket : #2601
					 * Sujet  : Interface de détection des dérives - Le cadrage sur FF ne fonctionne pas
					 *
					 * Auteur : Camille ATTIA
					 * Date   : 27.08.200
					 */
					document.getElementById('tr_' + elle).style.border = '1px solid #CCCCCC';
					document.getElementById('elle_' + do_elle).style.border = '1px solid #CCCCCC';
					document.getElementById('num_' + do_elle).style.border = '1px solid #CCCCCC';
					document.getElementById('result_' + do_elle).style.border = '1px solid #CCCCCC';
					//document.getElementById('tr_' + elle).style.border = 'none';
					//document.getElementById('elle_' + do_elle).style.border = 'none';
					//document.getElementById('num_' + do_elle).style.border = 'none';
					//document.getElementById('result_' + do_elle).style.border = 'none';
					/*----------------------------------------------------------------*/
					if (memo_elle == do_elle) {
						memo_elle = -1;
					}
				}
			}

			/**
			 * @theme gestion des couleurs d'indication en cours sur le tableau de liste , mais repéré par id du div conteneur d'info
			 * @param position : ordre ou place de la requete
			 * @param bgCol : couleur voulu sinon retourne en style css
			 */
			function setRowColor(position, bgCol) {
				if (bgCol) {
					document.getElementById('visu_' + position).className = "";
					document.getElementById('visu_' + position).style.backgroundColor = bgCol;
					document.getElementById('stat_' + position).className = "";
					document.getElementById('stat_' + position).style.backgroundColor = bgCol;
				} else {
					document.getElementById('visu_' + position).style.backgroundColor = '';
					document.getElementById('visu_' + position).className = "div_deriv" + ((position % 2) + 1);
					document.getElementById('stat_' + position).style.backgroundColor = '';
					document.getElementById('stat_' + position).className = "div_deriv" + ((position % 2) + 1);
				}
			}

			// --------------------------------------------------------------------
			// Module exception

			/**
			 * function to change display of ignoreList :
			 * - remove background color (red)
			 * - change detail of date ignore list into button to add data into ignore list
			 * to be called when adding data into ignore list is cancelled
			 */
			function changeDisplay(exceptionID){
				var nom_form = "unexcept_" + exceptionID;
				for (var i = 0; i < document.getElementById(nom_form).elements.length; i++) {
					elem = document.getElementById(nom_form).elements[i];
					if (elem.type == "checkbox"){
						if (elem.checked){
							data = elem.value;
							var strM = document.getElementById("except_"+ exceptionID + "_" + data).innerHTML;
							var ignoreID = strM.substring(strM.indexOf(">")+1,strM.indexOf("</"));
							var currentTime = new Date();
							var month = currentTime.getMonth() + 1;
							var day = currentTime.getDate();
							var year = currentTime.getFullYear();

							document.getElementById("IdSoCiEtE"+ exceptionID + "_" + ignoreID).style.backgroundColor = "";
							document.getElementById("NomSociete"+ exceptionID + "_" + ignoreID).style.backgroundColor = "";
							document.getElementById("StatuTech" + exceptionID + "_" + ignoreID).style.backgroundColor = "";
							document.getElementById("Button" + exceptionID + "_" + ignoreID).style.backgroundColor = "";
							document.getElementById("Button" + exceptionID + "_" + ignoreID).innerHTML = "<input value=\"Ignore Fiche Société(s)\" type=\"button\" onclick=\"except('" + exceptionID + "','" + ignoreID + "','" + year + "-" + month + "-" + day + "');\" />";
						}
					}
				}
			}

			/**
			 * ajax call to add data (ignore list) into field "Exception" in table "DetecterDerives"
			 * @param exceptionID : ID of exception to be updated
			 * @param ignoreID : data to be added (company ID)
			 */
			function except(exceptionID,ignoreID,date) {
				xmlhttp_except = xmlhttp_gen();
				xmlhttp_except.open("GET", "/private/exceptionsDetection/detecter_derives.ajax.php?actionAjax=except&ID="+exceptionID+"&ignoreID="+ignoreID+"&date="+date, true);
				xmlhttp_except.onreadystatechange = function() {
					if (xmlhttp_except.readyState == 4) {
						var textResult = xmlhttp_except.responseText;
						if(textResult.indexOf("1Update") != -1){
							var part = exceptionID+"_"+ignoreID;
							var textToBeRemoved = textResult.substring(textResult.indexOf("1Update"));
							textResult = textResult.replace(textToBeRemoved,"");

							document.getElementById("IdSoCiEtE"+exceptionID+"_"+ignoreID).style.backgroundColor = "#FF0000";
							document.getElementById("NomSociete"+exceptionID+"_"+ignoreID).style.backgroundColor = "#FF0000";
							document.getElementById("StatuTech"+exceptionID+"_"+ignoreID).style.backgroundColor = "#FF0000";
							document.getElementById("Button"+exceptionID+"_"+ignoreID).style.backgroundColor = "#FF0000";
							document.getElementById("Button"+exceptionID+"_"+ignoreID).innerHTML = date;
							document.getElementById("ignoreList").innerHTML = textResult;
						}
					}
				}
				xmlhttp_except.send(null);
			}

			/**
			 * @therme appel ajax pour annuler une exception à une requête prouvant des dérives à une régle de fonctionnement
			 * application modulaire pour toutes requete et type de restitution ou presque
			 * propose de relancer l'exécution si réussite
			 * @param IdDer : identifiant numeric de la requete
			 */
			function unexcept(IdDer) {
				nom_form = 'unexcept_' + IdDer;
				data = "?actionAjax=unexcept&ID=" + IdDer;
				a_faire = Array();
				pos_f = -1;
				for (i = 0; i < document.getElementById(nom_form).elements.length; i++) {
					elem = document.getElementById(nom_form).elements[i];
					if (elem.type == "checkbox"){
						if (elem.checked){
							data += "&" + elem.name + "=" + elem.value;
							pos_f++;
							a_faire[pos_f] = elem.value;
						}
					}
				}
				xmlhttp_unexcept = xmlhttp_gen();
				xmlhttp_unexcept.open("GET", "/private/exceptionsDetection/detecter_derives.ajax.php" + data, true);
				xmlhttp_unexcept.onreadystatechange = function() {
					if (xmlhttp_unexcept.readyState == 4) {
						str = xmlhttp_unexcept.responseText;
						if (str.charAt(0) == 1) {
							for (i = 0; i < a_faire.length; i++) {
								document.getElementById('except_' + IdDer + '_' + a_faire[i]).style.display = 'none';
							}
							lance_requete(place_derive[IdDer], false, false);
						}
					}
				}
				xmlhttp_unexcept.send(null);
			}

			function replaceExcept(hav, aura, myVar) {
				while (myVar.indexOf(hav) > -1) {
					myVar.replace(hav, aura);
				}
				return myVar;
			}

			// --------------------------------------------------------------------
			// Module SELECT ALL

			/**
			 * @theme coche tous les checkbox d'un formulaire
			 * @param id_form : identifiant du formulaire
			 * @param precise : identifiant d'un element du formulaire devant être différent de -1 optionnel permet une condition
			 */
			function select_all(id_form, precise) {
				for (var i = 0; i < document.getElementById(id_form).elements.length; i++){
					if (document.getElementById(id_form).elements[i].type == "checkbox" && (!precise || (precise && document.getElementById(id_form).elements[i].name.search(precise) != -1))) {
						if (document.getElementById(id_form).elements[i].checked) {
							document.getElementById(id_form).elements[i].checked = false;
						} else{
							document.getElementById(id_form).elements[i].checked = true;
						}
					}
				}
			}
