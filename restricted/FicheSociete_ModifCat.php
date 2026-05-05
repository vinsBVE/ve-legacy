<?php
/**
 * @addtotheme FicheSociete
 * Interface de gestion des categories (ordre, libellé, alias...)
 *
 * Affiche toutes les infos des categories et possibilité de les modifier
 *
 */

set_time_limit(0);

/**
 * Transforme un entier en chaîne comme ceci : 0 => A, 1 => B, 26 => AA, 27 => AB...
 * @param integer $n
 * @return string
 */
function int2alpha($n)
{
    $r = '';
    for ($i = 1; $n >= 0 && $i < 10; $i++) {
        $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
        $n -= pow(26, $i);
    }
    return $r;
}

/**
 * Transforme une chaîne en entier comme ceci : A => 0, B => 1, AA => 26, AB => 27...
 * @param string $a
 * @return integer
 */
function alpha2int($a)
{
    $r = 0;
    $l = strlen($a);
    for ($i = 0; $i < $l; $i++) {
        $r += pow(26, $i) * (ord($a[$l - $i - 1]) - 0x40);
    }
    return $r - 1;
}

function determinerNouvelID()
{
    // Déterminer code ASCII minimal et maximal
    $query = "SELECT ID FROM Cat ORDER BY CONV(ID,36,10) DESC LIMIT 1";
    $results = mysql_load_balanced_query($query);
    $ID = mysql_result($results, 0);

    $lastCat = "A";
    if($ID !== FALSE) {
        $lastCat = $ID;
    }

    $lastCatInt = alpha2int($lastCat);

    // On incrémente
    $newCatId = int2alpha($lastCatInt + 1);
    return $newCatId;
}

$langue_choisie = $_COOKIE["l"];
include_once Application::getPathBeginning() . '/scripts/load_balancer.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_TabLangues.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibAssoTech.class.php';

if (!isset($droit)) {
    $droit = 'on'; //ha hummm... (en cas d'appel direct de la page)
}
?>
<html>
    <head>
        <title>Modification des catégories</title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
        <link rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
        <style type="text/css">
            body {
                margin: 0px;
                padding: 0px;
                height: 100%;
            }
            #element {
                position: absolute;
                bottom: 0px;
                left: 0px;
                width: 100%;
                height: 50px;
                background-color: #ECE9D8;
                border-top: 2px solid #000000;
                text-align: center;
            }
        </style>
        <script language="javascript" src="/scripts/win_utils.js"></script>
        <script type="text/javascript">
            function suppcat(id) {
                document.location.href = "FicheSociete_SuppCat.php?id=" + id + "&type=Cat";
            }
            function creerGroupe() {
                window.open('');
            }

            function onClickHandler(cb){

                // tableau des champs textes
                text = ['SingFr_', 'SingEn_', 'SingDe_', 'SingEs_', 'SingIt_', 'Sing_Zh', 'SingPt_', 'SingRu_', 'SingJa_',
                        'Fr_', 'En_', 'De_', 'Es_', 'It_', 'Zh_', 'Pt_', 'Ru_', 'Ja_'];

                // Dans le cas ou on coche la case on test que les champs ne sont pas vides
                if (cb.checked === false) {
                    for (var t = 0; t < text.length; t++) {
                        varText = document.getElementsByName(text[t] + cb.value);
                        // le premier test concerne les champs ou les caractères ne sont pas reconnus (nouvelles langues)
                        if (varText[0] !== undefined && varText[0].value === "") {
                            alert ("La catégorie " + cb.value + " ne peut être déverrouillée car elle n'est pas traduite dans toutes les langues");
                            cb.checked = true;
                            return false;
                        }
                    }
                }

            }

            function verifAssociation() {
                collectionGroupe = document.getElementsByTagName('select');
                compteurAssocie = 0;
                compteurPasAssocie = 0;
                compteur = 0;
                var patt1 = new RegExp("^IDGroupe_");
                for (var i = 0; i < collectionGroupe.length; i++) {
                    if (true == patt1.test(collectionGroupe[i].name)) {
                        if ('NULL' == collectionGroupe[i].value) {
                            compteurPasAssocie++;
                        } else {
                            compteurAssocie++;
                        }
                        compteur++;
                    }
                }

                if (0 == compteurPasAssocie && compteurAssocie==compteur) {
                    return true;
                } else {
                    if (0 == compteurAssocie && compteurPasAssocie==compteur) {
                        return true;
                    } else {
                        alert("Toutes les catégories doivent être associées a des groupe - Impossible de continuer");
                        return false;
                    }
                }
            }
        </script>
    </head>
    <body onload="setMaxHeight('divPrincipale', 50); focus();" style="overflow: hidden; height: 100%;" >
        <form name="modifCat" id="modifCat" action="FicheSociete_ValideModifCat.php" method="post" target="_blank" onsubmit="return verifAssociation();">
            <div id="divPrincipale" style="position:absolute;top:0px;left:0px;width:100%;overflow:auto;background-color:#FFFFFF;border:0px solid black;" align="center" >
                <br />
                <h3>Modification des catégories</h3>
                <br />
                <h4 class="warning">Attention les catégories verrouillées n'apparaitront pas en ligne!</h4>
                <table class="text_10 cadre2px">

<?php
    function afficheCatGroupe($row, $selectgroupe, $vide = FALSE)
    {
        global $tab_langues_full, $SITE_ID;
        // Récupération des catégories.
        $out='';
        if ($vide) {
            $requete_cat = "SELECT 	c.*
                            FROM 	Cat c
                            WHERE IDGroupe='' OR IDGroupe IS NULL
                            ORDER BY Ordre ASC";
        } else {
            $requete_cat = "SELECT 	c.*
                            FROM 	Cat c
                            WHERE IDGroupe='" . $row['ID'] . "'
                            ORDER BY Ordre ASC";
        }

        $res_cat = mysql_load_balanced_cache_query($requete_cat);
        if (0 == mysql_num_rows($res_cat)) {
            return '<tr><td colspan="15" style="font-size:14pt;">Ce groupe est vide</td></tr>';
        }

        $out .= '
                    <tr>
                        <th class="text_10" title="ID de la catégorie" valign="top" >ID</th>
                        <th class="text_10" title="Pourcentage BtoC" valign="top" >% BtoC</th>
                        <th class="text_10" title="Ordre de la catégorie" valign="top" >Ordre</th>

                        <th class="text_10" title="Nombre de kwRefs génériques associés à cette catégorie" valign="top" >KwRef Gén.</th>
                        <th class="text_10" title="Groupe News letter" valign="top" >Groupe News letter</th>
                        <th class="text_10" title="Verrou" valign="top" >Verr.</th>
                        <th class="text_10" valign="top" >News Home Page</th>
                        <th class="text_10" title="Technicien associé à cette catégorie" valign="top" >AssoTech</th>
                        <th class="text_10" title="Groupe de la catégorie" valign="top" >Groupe</th>';

        foreach ($tab_langues_full as $langue_cours) {
            $out .= '
                        <th class="text_10" ><img src="../images_' . $SITE_ID . '/2ai/flag-' . $langue_cours . '.gif" alt="' . $langue_cours . '" height="14" width="22"/>&nbsp;</th>';
        }

        $out .= '
                    </tr>';

        // Tableaux de valeur des pourcentages BtoC
        $percentBtoCList = array();
        $percentBtoCList [0] = "0";
        $percentBtoCList [20] = "20";
        $percentBtoCList [50] = "50";
        $percentBtoCList [80] = "80";
        $percentBtoCList [100] = "100";

        while ($rows_cat = mysql_fetch_array($res_cat)) {
            $tmp_catID              = $rows_cat["ID"];
            $tmp_percentBtoC        = $rows_cat["percentBtoCProduct"];
            $tmp_catOrdre           = $rows_cat["Ordre"];
            $tmp_catNbKwRefGen      = $rows_cat["nbKwRef"];
            $tmp_catGroupe          = $rows_cat["GroupeCatVoisine"];
            $tmp_catOkHomePage      = '';
            if (1 == $rows_cat["OKHomePage"]) {
                $tmp_catOkHomePage = ' checked="checked"';
            }

            //récupération des KwRef génériques associés à cette cat
            $nb_kwRef = 0;
            $liste_kwRef = array();
            if (FALSE === mb_strpos($rows_cat["ID"], '-', 0, PROJECT_CHARSET)) {
                $sql_kwref="SELECT FrSing
                            FROM KWRef
                            WHERE CatGenerique='" . $rows_cat["ID"] . "'
                              AND (		SousCatGenerique IS NULL
                                    OR	SousCatGenerique=''
                                    OR	SousCatGenerique='0')";
                $res_kwref = mysql_load_balanced_cache_query($sql_kwref);
                while ($rows_kwref = mysql_fetch_array($res_kwref)) {
                    $nb_kwRef++;
                    $liste_kwRef[] = $rows_kwref["FrSing"];
                }

                if (0 == count($liste_kwRef)) {
                    $liste_kwRef[] = 'aucun Kw de référence associé';
                }

                $catSeparatrice = FALSE;
                $fond = "";
            } else {
                $catSeparatrice = TRUE;
                $fond = "";
            }

            //Ligne du tableau: quelques options et le noms des Cats
            reset($tab_langues_full);
            foreach ($tab_langues_full as $langue_cours) {
                $tmp_cat[$langue_cours] = $rows_cat["Cat" . $langue_cours];
                $tmp_cat[$langue_cours . "Sing"] = $rows_cat["Cat" . $langue_cours . "Sing"];
            }

            $checked = "";
            if (1 == $rows_cat["Verrouille"]) {
                $checked = ' checked="checked"';
            }

            $out .= '
                        <tr ' . $fond . '>
                            <td>' . $tmp_catID . '<input type="hidden" name="liste_ID[]" value="' . $tmp_catID . '" /></td>
                            <td><SELECT name="percentBtoC_'.$tmp_catID.'" class="text_10" size="1">' . getGroupeOptions($percentBtoCList, $tmp_percentBtoC) . '</td>
                            <td><input type="text" size="3" name="Ordre_' . $tmp_catID . '" value="' . $tmp_catOrdre . '" class="text_10"/></td>
                            <td title=" - ' . implode("&#10 - ", $liste_kwRef) . '">
                    ';

            if ($nb_kwRef > 0) {
                $out .=  $nb_kwRef;
            } else {
                $out .= '0';
            }

            $out .= '
                            </td>
                            <td><input type="text" size="2" name="Groupe_' . $tmp_catID . '" value="' . $tmp_catGroupe . '" class="text_10"/></td>
                            <td><input type="checkbox" name="is_verrou[]" value="' . $tmp_catID . '"' . $checked . ' onclick="onClickHandler(this)"/></td>
                            <td><input type="checkbox" name="is_okHomePage[]" value="' . $tmp_catID . '"' . $tmp_catOkHomePage . ' /></td>
                            <td><select name="AssoTech_' . $tmp_catID . '" class="text_10" />' . LibAssoTech::getAssoTechOptions($rows_cat['AssoTech']) . '</select></td>
                            <td><select name="IDGroupe_' . $tmp_catID . '" class="text_10" />' . getGroupeOptions($selectgroupe, $rows_cat['IDGroupe']) . '</select></td>';

            reset($tab_langues_full);
            foreach ($tab_langues_full as $langue_cours) {
                $out .= '
                            <td>
                                <div style="padding:4px;">
                                    <table cellpadding="2px" cellspacing="0px" class="cadre0px">
                                        <tr>
                                            <td class="text_gris_10" title="champs au SINGULIER">S</td>
                                            <td><input type="text" class="text_gris_10" size="70" name="Sing' . $langue_cours . '_' . $tmp_catID . '" value="' . $tmp_cat[$langue_cours . "Sing"] . '" /></td>
                                        </tr>
                                        <tr>
                                            <td class="text_' . $langue_cours . '_10" title="champs au PLURIEL">P</td>
                                            <td><input 	type="text" class="text_' . $langue_cours . '_10" size="70" name="' . $langue_cours . '_' . $tmp_catID . '" value="' . $tmp_cat[$langue_cours] . '" /></td>
                                        </tr>
                                    </table>
                                </div>
                            </td>';
            }

            $out .= '
                        </tr>';
        }

        return $out;
    }

    function getGroupeOptions($groupeIDetNoms, $select)
    {
        $out='';
        foreach ($groupeIDetNoms as $ID => $Nom) {
            if ($select && $select == $ID) {
                $out .= '
                <option value="' . $ID . '" selected="selected">' . $Nom . '</option>';
            } else {
                $out .= '
                <option value="' . $ID . '">' . $Nom . '</option>';
            }
        }

        return $out;
    }

    $requete_groupe = "SELECT * FROM GroupeCat ORDER BY Ordre ASC;";
    $res_groupe = mysql_load_balanced_cache_query($requete_groupe);
    $nbgroupe = mysql_num_rows($res_groupe);
    $tabnomgroupe = array();
    $tabnomgroupe['NULL'] = 'Pas associé';
    $tabrows = array();
    $out = '';

    if ($nbgroupe > 0) {
        while ($res_groupe && $row = mysql_fetch_array($res_groupe)) {
            $tabnomgroupe[$row['ID']] = $row['Groupe' . $l];
            $tabrows[] = $row;
        }
    }

    $tabtitlelangue = array(
        'Fr' => 'Groupe en français',
        'En' => 'Groupe en anglais',
        'Es' => 'Groupe en espagnol',
        'It' => 'Groupe en italien',
        'De' => 'Groupe en allemand',
        'Pt' => 'Groupe en Portugais',
        'Ru' => 'Groupe en Russe',
        'Ja' => 'Groupe en Japonais',
        'Zh' => 'Groupe en chinois'
    );

    foreach ($tabrows as $groupecat) {
        $out .= '
            <tr style="background-color:#EFEFEF;">
                <th class="text_10" colspan="9" style="background-color:#B5B5B5;">Ordre </th>';
            reset($tab_langues_full);
            foreach ($tab_langues_full as $langue_cours) {
                $out .= '
                    <th class="text_10" style="background-color:#B5B5B5;"><img src="../images_' . $SITE_ID . '/2ai/flag-' . $langue_cours . '.gif" style="vertical-align:middle;" alt="' . $langue_cours . '"  height="14" width="22"/>&nbsp;' . $tabtitlelangue[$langue_cours] . '</td>';
            }

        $out .= '
            </tr>
            <tr>
                <td colspan="9" style="background-color:#B5B5B5;"><input type="hidden" name="listeGroupe_ID[]" value="' . $groupecat['ID'].'" /><input name="Ordre_' . $groupecat['ID'].'" value="' . $groupecat['Ordre'].'" style="width:50px;height:50px;font-size:24pt;" />
                    <a href="#" onclick="window.open(\'ChangeImageUniverse.php?idUniverse=' . $groupecat['ID'] . '\', \'\', \'width=430,height=250,top=100,left=100,scrollbars=1\');" style="text-decoration:none;"><img src="../images_' . $SITE_ID . '/universe/' . $groupecat['ID'] . '.jpg" alt="Uploader une nouvelle image" title="Changer l\'image" align="top"></a></td>';
            reset($tab_langues_full);
            foreach ($tab_langues_full as $langue_cours) {
                $out .= '
                <td style="background-color:#B5B5B5;">
                    <div style="padding:4px;">
                        <table cellpadding="2px" cellspacing="0px" class="cadre0px">
                            <tr>
                                <td class="text_gris_10" title="champs au SINGULIER">S</td>
                                <td><input type="text" class="text_gris_10" size="70" name="GroupeSing' . $langue_cours . '_' . $groupecat['ID'] . '" value="' . $groupecat['GroupeSing' . $langue_cours] . '" /></td>
                                <td rowspan="2">
                                    <a class="lien-desc-univ" style="cursor:pointer;" onClick="window.open(\'FicheSociete_ModifDescUnivers.php?idUnivers=' . $groupecat['ID'] . '&lg=' . $langue_cours . '&l=' . $l . '\', \'\', \'width=820,height=430,top=50,left=100,scrollbars=1\');">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="text_' . $langue_cours . '_10" title="champs au PLURIEL">P</td>
                                <td><input 	type="text" class="text_' . $langue_cours . '_10" size="70" name="Groupe' . $langue_cours . '_' . $groupecat['ID'] . '" value="' . $groupecat['Groupe' . $langue_cours] . '" /></td>
                            </tr>
                        </table>
                    </div>
                </td>';
            }

            $out .= '
            </tr>';
        $out .= afficheCatGroupe($groupecat, $tabnomgroupe);
        $checked = '';
        if (1 == $groupecat['separationColumn']) {
            $checked = 'checked="checked"';
        }

        $out .= '
            <tr><td colspan="15" style="height:40px;text-align:left;"><input type="radio" name="separationColumn" ' . $checked . ' value="' . $groupecat['ID'] . '">Saut de colonne après ce groupe</td></tr>
            <tr><td colspan="15" style="background-color:#FFFFFF;height:40px;">&nbsp;</td></tr>	';
    }

    $requete_cat = "SELECT 	c.* FROM Cat c WHERE IDGroupe='' OR IDGroupe IS NULL ORDER BY Ordre ASC";
    $res_cat = mysql_load_balanced_cache_query($requete_cat);
    if (mysql_num_rows($res_cat) > 0) {
        $out .= '
            <tr style="background-color:red;">
                <td colspan="15" style="font-size:22pt;text-align:left;">
                Catégories non groupées :
                </td>
            </tr>';
        $out .= afficheCatGroupe(array(), $tabnomgroupe, TRUE);
    }

    echo $out;
    flush();
?>
                </table>
                <br /><br /><br /><br />
                <div>
                    <fieldset style="margin-bottom:50px;">
                        <legend style="font-size:16pt;font-weight:bold;">Création d'un nouveau Groupe :</legend>
                        <table style="margin:10px;" class="text_10 cadre2px">
<?php
                        echo '
                            <tr style="background-color:#EFEFEF;">
                                <th class="text_10" colspan="10" style="background-color:#B5B5B5;">Ordre </td>';
                                reset($tab_langues_full);
                                foreach ($tab_langues_full as $langue_cours) {
                                    echo '
                                    <th class="text_10" style="background-color:#B5B5B5;"><img src="../images_' . $SITE_ID . '/2ai/flag-' . $langue_cours . '.gif" style="vertical-align:middle;" alt="' . $langue_cours . '" />&nbsp;' . $tabtitlelangue[$langue_cours] . '</td>';
                                }

                        echo '
                            </tr>';

                        echo '
                            <tr>
                                <td colspan="10" style="background-color:#B5B5B5;"><input name="Ordre" value="" style="width:50px;height:50px;font-size:24pt;" /></td>';
                            reset($tab_langues_full);
                            foreach ($tab_langues_full as $langue_cours) {
                                echo '
                                    <td style="background-color:#B5B5B5;">
                                        <div style="padding:4px;">
                                            <table cellpadding="2px" cellspacing="0px" class="cadre0px">
                                                <tr>
                                                    <td class="text_gris_10" title="champs au SINGULIER">S</td>
                                                    <td><input type="text" class="text_gris_10" size="70" name="GroupeSing' . $langue_cours . '" value="" /></td>
                                                </tr>
                                                <tr>
                                                    <td class="text_' . $langue_cours . '_10" title="champs au PLURIEL">P</td>
                                                    <td><input 	type="text" class="text_' . $langue_cours . '_10" size="70" name="Groupe' . $langue_cours . '" value="" /></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>';
                            }
                        echo '
                            </tr>';
?>
                        </table>
                    </fieldset>
                </div>
<?php //Ticket #2975: Create 'Add category' interface?>
                <div>
                    <fieldset style="margin-bottom: 50px;">
                        <legend style="font-size: 16pt; font-weight: bold;">Création d'une nouvelle catégorie :</legend>
                        <table style="margin:10px;" class="text_10 cadre2px">
                            <tr>
                                <th class="text_10" title="ID de la catégorie" valign="top" >ID</th>
                                <th class="text_10" title="Ordre de la catégorie" valign="top" >Ordre</th>

                                <th class="text_10" title="Groupe News letter" valign="top" >Groupe News letter</th>
                                <th class="text_10" title="Verrou" valign="top" >Verr.</th>
                                <th class="text_10" valign="top" >News Home Page</th>
                                <th class="text_10" title="Technicien associé à cette catégorie" valign="top" >AssoTech</th>
                                <th class="text_10" title="Groupe de la catégorie" valign="top" >Groupe</th>
                                <?php
                                    $NewID = determinerNouvelID();
                                    foreach ($tab_langues_full as $langue_cours) {
                                        echo '<th class="text_10" ><img src="../images_' . $SITE_ID . '/2ai/flag-' . $langue_cours . '.gif" alt="' . $langue_cours . '" />&nbsp;</th>';
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td><input class="text_10" style="text-transform: uppercase" type="text" value="<?=$NewID?>" name="cat_ID" size="2" /></td>
                                <td><input class="text_10" type="text" name="cat_Ordre" size="3" /></td>
                                <td><input class="text_10" type="text" name="cat_GroupeCatVoisine" size="2" /></td>
                                <td><input type="checkbox" value="1" name="cat_Verrouille" checked /></td>
                                <td><input type="checkbox" value="1" name="cat_OKHomePage" /></td>
                                <td>
                                    <select name="cat_AssoTech" class="text_10" /><?php echo LibAssoTech::getAssoTechOptions()?></select>
                                </td>
                                <td>
                                    <select name="cat_IDGroupe" class="text_10" /><option value="">-------</option><?php echo getGroupeOptions($tabnomgroupe, "")?></select>
                                </td>
<?php
                                foreach($tab_langues_full as $langue_cours) {
?>
                                    <td>
                                        <div style="padding:4px;">
                                            <table cellpadding="2px" cellspacing="0px" class="cadre0px">
                                            <tr>
                                                <td class="text_gris_10" title="champs au SINGULIER">S</td>
                                                <td><input type="text" class="text_gris_10" size="70" name="cat_Cat<?=$langue_cours?>Sing" value="" /></td>
                                            </tr>
                                            <tr>
                                                <td class="text_<?=$langue_cours?>_10" title="champs au PLURIEL">P</td>
                                                <td><input type="text" class="text_<?=$langue_cours?>_10" size="70" name="cat_Cat<?=$langue_cours?>" /></td>
                                            </tr>
                                        </table>
                                        </div>
                                    </td>
<?php
                                }
?>
                            </tr>
                        </table>
                </div>
            </div>
            <div id="element" align="center">
                <br />
                <input type="submit" value="Valider" />
                <input type="button" value="Annuler" onclick="window.close(); window.opener.focus();" />
                <input type="button" value="Ré-initialiser" onclick="document.location.reload();" />
                <br /><br />
            </div>
        </form>
        <script type="text/javascript">
            window.onresize = function() {
                setMaxHeight('divPrincipale', 50);
                focus();
            }
            setMaxHeight('divPrincipale', 50);
        </script>
    </body>
</html>