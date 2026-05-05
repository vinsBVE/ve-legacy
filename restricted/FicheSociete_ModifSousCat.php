<?php
/**
* @theme : gestion des souscat
* possibilité de modifier les labels des souscat, d'en ajouter , d'en supprimer, d'en deplacer... modifier l'ordre d'affichage
*
* @param $IDcat = id de la cat a laquelle sont reliées les sous-cat présentées
*/

include_once Application::getPathBeginning() . '/restricted/FicheSociete_Requete.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_TabLangues.php';
include_once Application::getPathBeginning() . '/restricted/Items/SubCategory/ItemSubCategoryCollection.class.php';

if (!isset($droit)) {
    // Ha hummm... (en cas d'appel direct de la page).
	$droit='on';
}

$out = '
			<tr>
				<th width="50" class="text_10" title="ID de la sous-catégorie" valign="top" >ID</th>
                <th width="50" valign="top" class="text_10" title="Nombre de catégories auxquelles est associée la sous-catégories" >NbCat</th>

                <th >&nbsp;</th>
				<th valign="top" class="text_10" title="Ordre de la catégorie" >Ordre</th>
                <th valign="top" class="text_10" title="exclureDeLaTrad" >Pas traduction</th>';

if ($SITE_ID == 'ne') {
	$out .= '
				<th width="50" valign="top" class="text_10" title="SPECIFIQUE NAUTICEXPO: cette sous-catégorie accepte-elle des longueurs?" > Long. </th>';
};

foreach ($tab_langues_full as $lg_cours) {
	$out .= '
				<th ><img src="../images_' . $SITE_ID.'/2ai/flag-' . $lg_cours.'.gif" alt="" /></th>
				<th align="center" class="text_10" >&nbsp;Info&nbsp;</th>';
}

$out .= '
			</tr>';
$subcatsCollection 	= new ItemSubCategoryCollection();

$res_souscat 		= $subcatsCollection->getSubCategoriesByRefCat($IDcat);
// tableau associatif : IdSousCat => Boolean (pour la vérif lors de la suppression)
$haveDescrTab = array();
$arrayIdIncomplete = array();
while ($rows_sousCat = mysql_fetch_array($res_souscat)) {
	$tmp_souscatID                = $rows_sousCat["ID"];
	$tmp_souscatOrdre             = $rows_sousCat["Ordre"];
	$tmp_linkID                   = $rows_sousCat["LinkID"];
	$tmp_ParametresProduit        = $rows_sousCat["ParametresProduit"];
	$Docu                         = $rows_sousCat["SubCatDoc"];
	$Devi				          = $rows_sousCat["SubCatDevis"];
	$Ou                           = $rows_sousCat["SubCatTel"];
	$tmp_exclureDeLaTrad          = $rows_sousCat["ExclureDeLaTrad"];
	$haveDescrTab[$tmp_souscatID] = (mb_strlen(trim($rows_sousCat['DescriptionTechnique']), PROJECT_CHARSET) > 0);
        $visility                     = $rows_sousCat["Visibilite"];
        $incomplete                   = FALSE;

    foreach($tab_langues_full as $lg) {
		$tmp_souscat[$lg] = $rows_sousCat["SubCat" . $lg];
		$tmp_souscat[$lg . "Sing"] = $rows_sousCat["SubCat" . $lg."Sing"];
		$tmp_souscatKw[$lg] = $rows_sousCat["SubCatDesc" . $lg];

                if ($tmp_souscat[$lg . "Sing"] == '' || $tmp_souscat[$lg] == '') {
                    $incomplete = TRUE;
                    $arrayIdIncomplete[] = $tmp_souscatID;
                }
	}

	$checked = '';
	if ( 1 == $rows_sousCat['SeparationColumn']) {
	    $checked = 'checked="checked"';

	}

    $nb_cat_contenu = 0;
	$liste_cat      = array();
	$nb_kw          = 0;
	$liste_kw       = array();

	if (FALSE === mb_strpos($tmp_souscat['Fr'], "-------", 0, PROJECT_CHARSET)) {
		// Recupere la liste des cat dans lesquelles est presente cette sous cat.
		$sql_cat = "SELECT *
					FROM LienCatSousCat l, Cat c
					WHERE l.RefCat = c.ID
					  AND l.RefSousCat='" . $tmp_souscatID."'";
		$res_cat = mysql_load_balanced_cache_query($sql_cat);
		if ($res_cat) {
			while ($rows_cat = mysql_fetch_array($res_cat)) {
				$nb_cat_contenu++;
				$liste_cat[] = $rows_cat["CatFr"];
			}
		}

		if (count($liste_cat) === 0) {
			$liste_cat[] = 'aucune cat contenant cette sousCat !!!';
		}

		//recupere la liste des produits associés à cette sousCat
		$sql_kw = "SELECT ssc.*
                   FROM ScenarioSubCat ssc
                   INNER JOIN ( select scenarioId from ScenarioSubCat group by scenarioId HAVING COUNT(scenarioId) = 1 ) dup on ssc.scenarioId = dup.scenarioId
                   WHERE ssc.subCatId = " . $tmp_souscatID . ";";
		$res_kw = mysql_load_balanced_cache_query($sql_kw);
		if ($res_kw) {
			while ($rows_kw = mysql_fetch_array($res_kw)) {
				$nb_kw++;
				$liste_kw[] = $rows_kw["FrSing"];
			}
		}

		if (count($liste_kw)==0) {
			$liste_kw[] = 'aucun Kw associé';
		}

		//catégorie de séparation ou pas
		$catSeparatrice = FALSE;
                if ('0' === $visility) {
                    $fond = "bgcolor='#9b6f6f'";
                } else {
                    $fond = '';
                }
	} else {
		$catSeparatrice = TRUE;
		$fond = "bgcolor='#CCCCCC'";
	}


    // Excluded from translation.
    $tmp_selectExclureTrad = '';
	if ($tmp_exclureDeLaTrad) {
		$tmp_selectExclureTrad = 'checked="checked"';
	}

    $out .= '
			<tr ' . $fond.' class="offline">
				<td align="center">
					<input type="hidden" name="liste_IDSousCat[]" value="' . $tmp_souscatID . '" />
					<input type="hidden" name="liste_IDLink[]" value="' . $tmp_linkID . '" />
					<input type="hidden" name="nbKw_' . $tmp_souscatID . '" id="nbKw_' . $tmp_souscatID . '" value="' . $nb_kw . '" />
					<input type="hidden" name="nbCatContenu_' . $tmp_souscatID . '" id="nbCatContenu_' . $tmp_souscatID . '" value="' . $nb_cat_contenu . '" />
					' . $tmp_souscatID . '
				</td>
				<td align="center" title=" - ' . str_replace("\"", "&#34;", implode("&#10; - ", $liste_cat)) . '">
					<i>' . $nb_cat_contenu . '</i>
				</td>
				<td><input type="checkbox" name="check_' . $tmp_linkID . '" value="' . $tmp_souscatID . '" /></td>
				<td><input type="text" size="3" name="Ordre_' . $tmp_linkID . '" value="' . $tmp_souscatOrdre . '" class="text_10" /></td>
				<td><input type="checkbox" name="check_exclureDeLaTrad_' . $tmp_souscatID . '" value="1" ' . $tmp_selectExclureTrad . ' /></td>';

	// Gestion des paramètres marqué et logué.
	if ( $SITE_ID == "ne") {
        $checkLong = '';
        $longStyle = 'display:none;';

        if (mb_strpos($tmp_ParametresProduit, 'l', 0, PROJECT_CHARSET) !== FALSE) {
			$checkLong = "checked";
            $longStyle = '';
		}

        $tmp_lengthMin = (float)$rows_sousCat['LongueurMin'];
        $tmp_lengthMax = (float)$rows_sousCat['LongueurMax'];

		$out .= '
        		<td align="center">
					<input type="checkbox" onclick="checkLongueur(this);" name="check_longueur_' . $tmp_souscatID.'" id="check_longueur_' . $tmp_souscatID.'" value="' . $tmp_ParametresProduit.'" ' . $checkLong.' />
                    <span id="check_longueur_' . $tmp_souscatID . '_min" style="' . $longStyle . '">Minlength: <input type="text" name="check_longueur_' . $tmp_souscatID.'_min" value="' . $tmp_lengthMin . '" class="text_gris_10" size="5" /></span>
                    <span id="check_longueur_' . $tmp_souscatID . '_max" style="' . $longStyle . '">Maxlength: <input type="text" name="check_longueur_' . $tmp_souscatID.'_max" value="' . $tmp_lengthMax . '" class="text_gris_10" size="5" /></span>
				</td>';
	}

	foreach ($tab_langues_full as $lg_cours) {
		$out .= '
				<td>
					<div style="padding:4px;">
						<table cellpadding="2" cellspacing="0" class="cadre0px">
							<tr>
								<td class="text_gris_10" title="champs au SINGULIER">S</td>
								<td><input type="text" class="text_gris_10" size="70" name="Sing' . $lg_cours . '_' . $tmp_souscatID . '" value="' . htmlentities($tmp_souscat[$lg_cours . 'Sing']) . '" /></td>
							</tr>
							<tr>
								<td class="text_' . $lg_cours . '_10" title="champs au PLURIEL">P</td>
								<td><input type="text" class="text_' . $lg_cours . '_10" size="70" name="' . $lg_cours . '_' . $tmp_souscatID . '" value="' . htmlentities($tmp_souscat[$lg_cours]) . '" /></td>
							</tr>
						</table>
					</div>
				</td>
				<td align="center">';

        // Edition des kw - Desc.
		if (!$catSeparatrice) {
			$out .= '
				<span title=" - ' . str_replace('<br>', '&#10; - ', $tmp_souscatKw[$lg_cours]) . '" class="desc ' . (!empty($tmp_souscatKw[$lg_cours]) ? 'plein' : 'vide') . '">Kw</span>';
		} else {
			$out .= '	&nbsp;';
		}

		$out .= '</td>';
	}

	$out .= '
		</tr>';

	if ($catSeparatrice) {
		$out .= '<tr><td colspan="19" style="height:40px;text-align:left;"><input type="radio" name="separationColumn" ' . $checked . ' value="' . $tmp_linkID . '" >Saut de colonne après ce groupe</td></tr>';
	}
}
// Generation de l'objet javascript qui correspond au tableau $haveDescrTab.
$tab = array();
foreach ($haveDescrTab as $id => $bool) {
	$tab[] = "'$id': " . ($bool ? 'true' : 'false');
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>Modification des sous catégories</title>
        <link rel="stylesheet" href="FicheSociete_Style.css" type="text/css" />
        <link rel="stylesheet" href="/ve-commons-statics/js/lib/jquery/css/smoothness/jquery-ui.css" type="text/css"/>
        <script language="javascript" type="text/javascript" src="/restricted/FicheSociete.js"></script>
        <script language="javascript" type="text/javascript" src="/scripts/win_utils.js"></script>
        <script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js"></script>
        <script language="javascript" type="text/javascript" src="/ve-commons-statics/js/lib/jquery/jquery-ui.js"></script>

        <script language="javascript" type="text/javascript" src="/restricted/BackOffice/BView/BViewDefault.js"></script>
        <script language="javascript" type="text/javascript">
            //<![CDATA[
            function supprimer_souscat() {
                pre_enregistrement();
                var f = document.forms["form_souscat"];
                var nb_elem = f.elements.length;
                var url = "FicheSociete_SuppSousCat.php?cat=<?=$IDcat?>";
                var reg = new RegExp("_","g");
                var haveDescr = {<?php echo implode(', ', $tab) ?>};
                var alert = false;
                var deletable = true;
                var msg_alert = '';
                var idToDelete = [];

                for (var i = 0; i < nb_elem; i++) {
                    if (f.elements[i].type == "checkbox" &&	f.elements[i].checked == true && f.elements[i].name.match(/check_([0-9]+)/)) {
                        //recupere l'id du lien
                        var nom = f.elements[i].name;
                        var res_decoupe = nom.split(reg);
                        var id_lien = res_decoupe[1];

                        if (document.getElementById('nbKw_'+f.elements[i].value).value>0 && document.getElementById('nbCatContenu_'+f.elements[i].value).value<2) {
                            alert = true;
                            msg_alert += '- La sous-catégorie '+f.elements[i].value+' n\'est plus associée qu\'a une seule catégorie. Avant d\'effacer cette sous-catégorie, veuillez réassocier le(s) ' + document.getElementById('nbKw_'+f.elements[i].value).value + ' produit(s) qui ne sont associés à aucune sous-cat.<br>La liste des produits est accessible ici: <a href="FicheSociete_GenerateCsv.php?id=' + f.elements[i].value + '">Telecharger</a><br>';
                        }

                        if (haveDescr[f.elements[i].value] && document.getElementById('nbCatContenu_'+f.elements[i].value).value<2) {
                            alert = true;
                            deletable = false;
                            msg_alert += '- La sous-cat ' + f.elements[i].value + ' a un bloc info à effacer avant.';
                        }
                        idToDelete.push(f.elements[i]);
                    }
                }

                nb_elem = idToDelete.length;


                if (true == alert) {
                    if (true == deletable) {
                        $("#dialog-confirm-product").dialog({
                            resizable: false,
                            height: "auto",
                            width: 400,
                            modal: true,
                            buttons: {
                              "Continuer": function() {
                                $( this ).dialog( "close" );
                                for(var i = 0; i < nb_elem; i++) {
                                    nom = idToDelete[i].name;
                                    res_decoupe = nom.split(reg);
                                    id_lien = res_decoupe[1];
                                    url = url + "&souscat[]=" + idToDelete[i].value + "&id_lien[]=" + id_lien;
                                }
                                var fenetre = window.open(url);
                                fenetre.focus();
                                return true;
                              },
                              Cancel: function() {
                                $( this ).dialog( "close" );
                                return false;
                              }
                            },
                            open: function(){
                                $("#dialog-confirm-product p").html(msg_alert);
                            }
                        });
                  } else {
                        $("#dialog-confirm-product").dialog({
                            resizable: false,
                            height: "auto",
                            width: 400,
                            modal: true,
                            buttons: {
                              Cancel: function() {
                                $( this ).dialog( "close" );
                                for(var i = 0; i < nb_elem; i++) {
                                    idToDelete[i].checked = false;
                                }
                                return false;
                              }
                            },
                            open: function(){
                                $("#dialog-confirm-product p").html(msg_alert);
                            }
                        });
                  }
                } else {
                        for(var i = 0; i < nb_elem; i++) {
                            nom = idToDelete[i].name;
                            res_decoupe = nom.split(reg);
                            id_lien = res_decoupe[1];
                            url = url + "&souscat[]=" + idToDelete[i].value + "&id_lien[]=" + id_lien;
                        }
                        var fenetre = window.open(url);
                        fenetre.focus();
                        return true;
                }
                return false;
            }

            function ajout_souscat() {
                pre_enregistrement();
                url = "FicheSociete_NouvelleSousCat.php?cat=<?=$IDcat?>";
                var fenetre = window.open(url);
                fenetre.focus();
            }

            function deplacer_souscat() {
                pre_enregistrement();
                url = "FicheSociete_ChoixCat.php?cat=<?=$IDcat?>&action=deplacer";
                f = document.forms["form_souscat"];
                nb_elem = f.elements.length;
                var reg = new RegExp("_","g");
                for(i=0;i<nb_elem;i++) {
                    if (	f.elements[i].type == "checkbox" &&	f.elements[i].checked == true && f.elements[i].name.match(/check_([0-9]+)/)) {
                        //recupere l'id du lien
                        nom = f.elements[i].name;
                        res_decoupe = nom.split(reg);
                        id_lien = res_decoupe[1];
                        url = url+"&souscat[]="+f.elements[i].value+"&id_lien[]="+id_lien;
                    }
                }
                var fenetre = window.open(url);
                fenetre.focus();
            }

            function copier_souscat() {
                pre_enregistrement();
                url = "FicheSociete_ChoixCat.php?cat=<?=$IDcat?>&action=copier";
                f = document.forms["form_souscat"];
                nb_elem = f.elements.length;
                for(i=0;i<nb_elem;i++) {
                    if (	f.elements[i].type == "checkbox" &&	f.elements[i].checked == true && f.elements[i].name.match(/check_([0-9]+)/)) {
                        url = url+"&souscat[]="+f.elements[i].value;
                    }
                }
                var fenetre = window.open(url);
                fenetre.focus();
            }

            function pre_enregistrement() {
                var data = "";
                var f = document.getElementById("form_souscat");
                var nb_form = f.elements.length;

                //creation des données a poster dans le formulaire (en fait on va "simuler" un submit du formulaire en xmlhttp...
                for(var i=0; i < nb_form; i++) {
                    if (f.elements[i].type == "checkbox") {
                        if (f.elements[i].checked) {
                            data += "&" + f.elements[i].name + "=" + encodeURIComponent(f.elements[i].value);
                        }
                    } else {
                        if ("separationColumn" != f.elements[i].name) {
                            data += "&" + f.elements[i].name + "=" + encodeURIComponent(f.elements[i].value);
                        }
                    }
                }

                xmlhttp = create_xmlhttp();
                xmlhttp.open("POST", "FicheSociete_ValideModifSousCat.php", false);
                xmlhttp.onreadystatechange = function() {
                    if (xmlhttp.readyState == 4) {
                        return true;
                    }
                }
                xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
                xmlhttp.send(data);
            }

            function checkLongueur(elem) {
                var lengthMin = document.getElementById(elem.id + '_min');
                var lengthMax = document.getElementById(elem.id + '_max');
                if (elem.checked) {
                    lengthMin.style.display = "";
                    lengthMax.style.display = "";
                } else {
                    lengthMin.style.display = "none";
                    lengthMax.style.display = "none";
                };
                v = elem.value;
                if (v.indexOf('l')!=-1) {
                    v = v.replace(/l/,"");
                } else {
                    v = v + 'l';
                }
                elem.value = v;
            }
            //]]>
        </script>
    </head>
    <body style="overflow: hidden; height: 100%;" >
<?php
    $NoteDebug->AffWiki = TRUE;
    echo $NoteDebug->Wiki('modif_sous_cat', 2);
    //$message = LibString::removeHTML($_GET['message']);
    $arrayIdIncomplete = array_unique($arrayIdIncomplete);
    $message = "";
    if(!empty($arrayIdIncomplete)) {
        $message = 'Attention: Categorie(s) ' . implode(',', $arrayIdIncomplete) . ' non visible(s) en ligne car il manque des traductions.';
    }

?>
        <div id="divPrincipale" style="position:absolute;top:0px;left:0px;width:100%;height:95%;overflow:auto;background-color:#FFFFFF;border:0px solid black;" align="center">
            <br/>
            <h3>Modification des sous-catégories</h3>
            <div class='error'><?php echo $message; ?></div>
            <br/><br/>
            <form action="FicheSociete_ValideModifSousCat.php" method="post" id="form_souscat">
                <table class="cadre2px">
<?php
                    echo $out;
                    flush();
?>
                </table>
                <input type="hidden" name="IDcat" value="<?=$IDcat?>" />
                <br/><br/><br/>
            </form>
        </div>
        <div id="element" style="position:fixed;bottom:0px;width:100%;height:5%;background-color:#ECE9D8;border:2px solid #000000;border-bottom:0px;text-align:center;">
            <br/>
            <input type="button" value="Déplacer" onclick="deplacer_souscat();" />
            <input type="button" value="Copier" onclick="copier_souscat();" />
            <input type="button" value="Supprimer" onclick="supprimer_souscat();" style="background-color:#FFAAAA"/>
            <input type="button" value="Nouveau" onclick="ajout_souscat();" />
            <input type="submit" value="Valider" form="form_souscat" />
            <br/><br/>
        </div>
        <div id="dialog-confirm-product" title="Attention">
            <p></p>
        </div>
    </body>
</html>
