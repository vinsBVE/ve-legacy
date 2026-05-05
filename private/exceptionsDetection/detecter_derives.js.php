<?php
/**
 * @addtogroup detecter_derives
 * @section les popups depuis les plateforms index ou news
 * @theme : les popups
 * - tous les go_to (contact, press, dico, kw, cat, souscat, etc.)
 * - les popups modification : pour demandé une modif
 * - les popups edition : commentaire, intitulé, requete access
 * - les popups edition par automate : requete SQL et liste des champs restitués
 **/
?>
		<link rel="stylesheet" type="text/css" media="all" href="/lib/scriptaculous/scriptaculous.css"/>
		<script type="text/javascript" src="/lib/scriptaculous/lib/prototype.js"></script>
		<script type="text/javascript" src="/lib/scriptaculous/src/fastinit.js"></script>
		<script type="text/javascript" src="/lib/scriptaculous/src/tablesort.js"></script>
		<script type="text/javascript" >
			// <![CDATA[

			// reset mailcontact [MDZ 2009-05-21]
			function go_to_mailcontactprincipal(script,requestID,RefsFiche) {
				xmlhttp = getXmlHttp();
				url = "/private/exceptionsDetection/derive_mailcontactprincipal_mailpresse.php?toUpdate="+script+"&RefsFiche=" + RefsFiche;// + "&avecW2ai=1";
				//?TODO empty table? already deleted when lance_requete is executed
				xmlhttp.onreadystatechange = function() {
					if (xmlhttp.readyState == 4) {
						lance_requete(requestID, false, true)
					}
				}
				xmlhttp.open("GET", url);
				xmlhttp.send(null);
			}

			function go_to_correctsociete(requestID, scriptName) {
				var SocsID = "";
				for (var i = 0; i < document.getElementById('action_'+requestID).elements.length; i++) {
					elem = document.getElementById('action_'+requestID).elements[i];
					if (elem.type == "checkbox") {
						if (elem.checked) {
							SocsID = SocsID+elem.value+",";
						}
					}
				}

				xmlhttpID = getXmlHttp();
				url = "/private/exceptionsDetection/"+scriptName+"?updateSocieteRequests=1&societeid="+SocsID;
				xmlhttpID.onreadystatechange = function() {
					if (xmlhttpID.readyState == 4) {
						lance_requete(requestID, false, true);
					}
				}
				xmlhttpID.open("GET", url);
				xmlhttpID.send(null);
			}

			function go_to_visiteur(idVisiteur) {
				win_visiteur = window.open('/private/visiteur_detail.php?ID=' + idVisiteur,'', centered_param(900,500) + ', location=yes, resizable=yes ');
				win_visiteur.focus();
			}

			function go_to_contact(idsociete) {
				xmlhttp = getXmlHttp();
				url = "/private/getPWD.php?s=" + idsociete + "&avecW2ai=1";
				xmlhttp.onreadystatechange = function() {
					if (xmlhttp.readyState == 4) {
						var pwdSociete = xmlhttp.responseText;
						//on bascule sur la fiche societe
						win_contact = window.open('/restricted/ContactList.php?s=' + idsociete + '&w=' + pwdSociete, '');
						win_contact.focus();
					}
				}
				xmlhttp.open("GET", url);
				xmlhttp.send(null);
			}
			function go_to_soc(idsociete, droit, param) {
				if (param) {
					param = '&' + param; // pour etre sur de pas polluer le dernier param
				} else {
					param = '';
				}
				xmlhttp = getXmlHttp();
				url = "/private/getPWD.php?s=" + idsociete + "&avecW2ai=1";
				xmlhttp.onreadystatechange = function() {
					if (xmlhttp.readyState == 4) {
						var pwdSociete = xmlhttp.responseText;
						//on bascule sur la fiche societe
						//UrlSoc = '/restricted/FicheSociete.php?s=' + idsociete + '&w=<?=$w2ai?>&droit=' + droit;
						win_soc = window.open('/restricted/FicheSociete.php?s=' + idsociete + '&w=' + pwdSociete + '&droit=' + droit+param, '');
						win_soc.focus();
					}
				}
				xmlhttp.open("GET", url);
				xmlhttp.send(null);
			}

			function go_to_dico(iddico) {
				win_dico = window.open('http://www.directindustry.com/trad/trad_navig.php?choix=id&keyword=' + iddico, '');
				win_dico.focus();
			}

			function go_to_kwref(idkw, index) {
				win_kw = window.open('/restricted/FicheSociete_ModifKWRef.php?kwref=' + idkw, '');
				win_kw.focus();
			}

			function go_to_souscat(idCat) {
				win_souscat = window.open('/restricted/FicheSociete_ChoixCat.php?action=copier&souscat[]=' + idCat , '');
				win_souscat.focus();
			}

			function go_to_cat(idCat) {
				win_souscat = window.open('/restricted/FicheSociete_ModifCat.php', 'win_fcat_<?php echo $SITE_NAME.'_'.$SITE_ID; ?>');
				win_souscat.focus();
			}

			function go_to_PDF(idSoc, idPDF, ordPDF) {
				win_voirPDF = window.open('/restricted/PDFList.php?s=' + idSoc + '&w=<?php echo $GLOBALS['w2ai']; ?>#cat_' + ordPDF, '',centered_param('1000','800')+",resizable=yes, scrollbars=yes, location=yes ");
				win_voirPDF.focus();
			}

			function correction_mail_demande_avertir_assocom(assocom, dem) {
				win_correction_mail_demande_avertir_assocom = window.open('https://admin.<?=make_fin_url()?>/private/exceptionsDetection/derive_erreurs_demande_15j_avertir.php?assocom=' + assocom + '&dem=' + dem, 'win_correction_mail_demande_avertir_assocom_<?php echo $SITE_NAME.'_'.$SITE_ID; ?>', 'width=300, height=100');
				win_correction_mail_demande_avertir_assocom.focus();
			}

			//pour éviter d'être pris pour de la pub depuis une autre popup
			function DoEdit(param1, param2, param3, param4) {
				editer(param1, param2, param3, param4);
			}

			function editer(id_der, typeDer, tmpos, relod) {
				UrlEdit = "http://<?php echo(make_url_site($l, 'www')); ?>/private/exceptionsDetection/detecter_derives.popup_editer.php?ID=" + id_der + '&reload=' + (relod==1 ? "on" : (relod==2 ? 'of' : relod)) + "&pos=" + tmpos + "&type=" + typeDer;
				popup_editer_derive = false;
				popup_editer_derive = window.open(UrlEdit, "editer_derive_<?php echo $SITE_NAME.'_'.$SITE_ID; ?>", centered_param(725, 600) + " location=no, menu=no, resizable=no, scrollbars=no, statusbar=no");
				if (popup_editer_derive != undefined) {
					popup_editer_derive.focus();
				}
			}

			function modifier(id_der, relod) {
				UrlModif = "/private/exceptionsDetection/detecter_derives.popup_modifier.php?ID=" + id_der + '&reload=' + relod;
				popup_modifier_derive = false;
				popup_modifier_derive = window.open(UrlModif, "modifier_derive_<?php echo $SITE_NAME.'_'.$SITE_ID; ?>", centered_param(720, 350) + " location=no, menu=no, resizable=no, scrollbars=no, statusbar=no");
				if (popup_modifier_derive != undefined) {
					popup_modifier_derive.focus();
				}
			}

			function automatiz(idd, relod) {
				UrlAutomate = "/private/exceptionsDetection/detecter_derives.popup_automate.php?ID=" + idd + "&reload=" + relod;
				popup_automatiz = false;
				popup_automatiz = window.open(UrlAutomate, "automate_derive_<?php echo $SITE_NAME.'_'.$SITE_ID; ?>", centered_param(720, 420) + " location=no, menu=no, resizable=yes, scrollbars=yes, statusbar=no");
				if (popup_automatiz != undefined) {
					popup_automatiz.focus();
				}
			}

			function getXmlHttp(){
				//on recupere le pwd de la societe
				var xmlhttp;
			    try {
			    	xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
			    }
			    catch (e) {
			        try {
			            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			        }
			        catch (E) {
			            xmlhttp = false;
			        }
			    }
				if (!xmlhttp && typeof XMLHttpRequest != 'undefined') {
					xmlhttp = new XMLHttpRequest();
				}
				return xmlhttp;
			}
<?php

/*
 * Fonction utilisant le système de redirection en place sur le sommaire (index) de l'admin
 * redirigeant vers e bon script avec le pass client ou passepartout (pas le nain)
 * @param int rowAction  1 FicheSociete Liste des produits (droits: client, comm, on)
 *                       2 FicheSociete PDF (droits: client, comm)
 *                       3 FicheSociete Comm Presse (droits: client, comm, on)
 *                       4 FicheSociete reroutage demandes (droits: client, comm)
 *                       7 FicheSociete Stats (droit client, comm)
 *                       9 FicheSociete Recap demandes
 *                       8 Site Public Prod
 *                       10 Site Public Comm Press
 *                       11 Site Public Pdf
 * @param int idSoc si il n'est pas fourni une société sera tirée au hasard dans le statut fourni
 * @param string profil type de droit avec lesquels on veut accéder a l'interface + (type de mdp)
 * @param int statut (online, offline, Essai, abonné...)
 */

?>
			function getAdminRedirect(rowAction, idSoc, profil, statut){
			    var script = '/private/adminRedirectFrame.php';
			    var param  = '?rowAction=' + rowAction + '&statut=' + statut + '&idSoc=' + idSoc + '&profil=' + profil;
			    window.open();
			}
			//]]>
		</script>
