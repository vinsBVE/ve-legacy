<?php
/**
 * @addtotheme FicheSociete
 * Vérification et enregistrement des modification sur les catégories
 */
include_once Application::getPathBeginning() . "/scripts/load_balancer.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete_TabLangues.php";

$waitSearch = new waitSearch("Récupération des informations en cours... Veuillez patienter");

echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN"
    "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" xml:lang="fr">
    <head>
        <title>Valide les modifications sur les catégories</title>
        <link rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript">
                function modifie_fenetre() {
                    this.resizeTo(600, 300);
                    position = centered_param(600, 300);
                    var reg = new RegExp(",");
                    liste_pos = position.split(reg);
                    left_texte = liste_pos[0];
                    var reg_egal = new RegExp("=");
                    liste_left = left_texte.split(reg_egal);
                    left_pos = liste_left[1];
                    top_texte = liste_pos[1];
                    liste_top = top_texte.split(reg_egal);
                    top_pos = liste_top[1];
                    window.moveTo(left_pos, top_pos);
                    window.tollbars = "no";
                }

                function retour() {
                    window.moveTo(0, 0);
                    window.resizeTo(screen.width - 5, screen.height - 5);
                    window.location.href = "FicheSociete_ModifCat.php?droit=<?= $droit ?>";
                }
            </script>
            <?= $waitSearch->getHtmlHead() ?>
    </head>
    <body>
        <?= $waitSearch->getHtmlBody() ?>
        <?php
        flush();

        $new_ordre_ID = array();
        foreach ($liste_ID as $list_no => $list_val) {
            $new_ordre_ID[$list_no] = $_POST["Ordre_" . $list_val];
        }
        array_multisort($new_ordre_ID, SORT_ASC, $liste_ID);

        $nb_cat = count($liste_ID);
        for ($i = 0; $i < $nb_cat; $i++) {
            $tmp_ID = $liste_ID[$i];
            $new_ordre_val = ($i + 1) * 10;

            $verrou = 0;
            if (count($_POST["is_verrou"]) > 0 && in_array($tmp_ID, $_POST["is_verrou"])) {
                $verrou = 1;
            }

            $okHomePage = 0;
            if (count($_POST["is_okHomePage"]) > 0 && in_array($tmp_ID, $_POST["is_okHomePage"])) {
                $okHomePage = 1;
            }

            // Calcul de la clause SET pour l'AssoTech
            if (empty($_POST['AssoTech_' . $tmp_ID])) {
                $assoTechSet = 'AssoTech = null';
            } else {
                $assoTechSet = 'AssoTech = "' . $_POST['AssoTech_' . $tmp_ID] . '"';
            }
            // Calcul de la clause SET pour l'IDGroupe
            if (empty($_POST['IDGroupe_' . $tmp_ID])) {
                $IDGroupeSet = 'IDGroupe = null';
            } else {
                $IDGroupeSet = 'IDGroupe="' . $_POST['IDGroupe_' . $tmp_ID] . '"';
            }

            $percentBtoC = "percentBtoCProduct = ".mysql_real_escape_string($_POST['percentBtoC_' . $tmp_ID]);

            $gr = '';
            foreach ($tab_langues_full AS $tabLangue) {
                $cat .= "Cat" . $tabLangue . "='" . mysql_real_escape_string($_POST[$tabLangue . "_" . $tmp_ID]) . "',";
                $catSing .= "Cat" . $tabLangue . "Sing='" . mysql_real_escape_string($_POST["Sing" . $tabLangue . "_" . $tmp_ID]) . "',";
            }

            $sql_modifie_cat = "
		UPDATE Cat SET
			" . $assoTechSet . ",
			" . $IDGroupeSet . ",
			" . $percentBtoC . ",
			Verrouille='" . mysql_real_escape_string($verrou) . "',
			Ordre='" . mysql_real_escape_string($new_ordre_val) . "',
			GroupeCatVoisine='" . mysql_real_escape_string($_POST["Groupe_" . $tmp_ID]) . "',
			$cat
            $catSing
            OKHomePage = $okHomePage
		WHERE
			ID='" . $tmp_ID . "'";
            echo $waitSearch->sortir("UPDATE CAT " . $tmp_ID . " en cours...");
            flush();
            $res_modifie_cat = mysql_load_balanced_query($sql_modifie_cat);
        }

        $nb_cat = count($listeGroupe_ID);

        for ($i = 0; $i < $nb_cat; $i++) {
            $tmp_ID = $listeGroupe_ID[$i];
            $separationColumn = 0;

            if ($tmp_ID === $_POST['separationColumn']) {
                $separationColumn = 1;
            }


            $gr = '';
            foreach ($tab_langues_full AS $tabLangue) {
                $groupe .= "Groupe" . $tabLangue . "='" . mysql_real_escape_string($_POST["Groupe" . $tabLangue . "_" . $tmp_ID]) . "',";
                $groupeSing .= "GroupeSing" . $tabLangue . "='" . mysql_real_escape_string($_POST["GroupeSing" . $tabLangue . "_" . $tmp_ID]) . "',";
            }

            $sql_modifie_cat = "
		UPDATE GroupeCat SET
			Ordre='" . mysql_real_escape_string($_POST["Ordre_" . $tmp_ID]) . "',
			$groupe
			$groupeSing
			separationColumn='" . $separationColumn . "'
		WHERE
			ID='" . $tmp_ID . "'";

            echo $waitSearch->sortir("UPDATE GroupeCat " . $tmp_ID . " en cours...");
            flush();
            $res_modifie_cat = mysql_load_balanced_query($sql_modifie_cat);
        }

// Test des post du form suivant les posts
        $error = FALSE;
        foreach ($tab_langues_full AS $tabLangue) {
            if (!isset($_POST['Groupe' . $tabLangue]) || empty($_POST['Groupe' . $tabLangue])) {
                $error = TRUE;
                break;
            }

            if (!isset($_POST['GroupeSing' . $tabLangue]) || empty($_POST['GroupeSing' . $tabLangue])) {
                $error = TRUE;
                break;
            }
        }

        if ((isset($_POST['Ordre']) && !empty($_POST['Ordre'])) || $error === FALSE) {
            $groupe = "";
            $groupeSing = "";
            $postGroupe = "";
            $test = "";
            foreach ($tab_langues_full AS $tabLangue) {
                $groupe .= "Groupe" . $tabLangue . ",";
                $groupeSing .= "GroupeSing" . $tabLangue . ",";
                $postGroupe .= "'" . mysql_real_escape_string($_POST["Groupe" . $tabLangue]) . "',";
                $postGroupeSing .= "'" . mysql_real_escape_string($_POST["GroupeSing" . $tabLangue]) . "',";
            }
            $sql_modifie_cat = "INSERT INTO GroupeCat(Ordre, $groupe $groupeSing separationColumn) VALUES ('" . $_POST["Ordre"] . "', $postGroupe $postGroupeSing '0')";
            echo $waitSearch->sortir("Création d'un groupe en cours...");
            flush();
            $res_modifie_cat = mysql_load_balanced_query($sql_modifie_cat);
        }

// Ticket 2975 insert newly created category
        $insert = (isset($_POST['cat_ID']) && ($_POST['cat_ID'] != "") && !in_array($_POST['cat_ID'], $liste_ID) && !empty($_POST['cat_Ordre']) && !empty($_POST['cat_IDGroupe']) ) ? TRUE : FALSE;

// ISS#5563 (http://share.pop-development.fr/virtualexpo/Lists/Support/DispForm.aspx?ID=5563)
        if ((FALSE == $insert) && !empty($_POST['cat_Ordre']) && !empty($_POST['cat_IDGroupe'])) {
            echo '
        <script type="text/javascript">
            alert(\'Category ID "' . $_POST['cat_ID'] . '" not valid ! \'+"\n"+\'Please enter a not empty and Unique Category ID\');
        </script>
	';
        }

        if ($insert) {
            $arrField = array(
                'ID' => mb_strtoupper($_POST['cat_ID'], PROJECT_CHARSET),
                'Ordre' => $_POST['cat_Ordre'],
                'IDGroupe' => $_POST['cat_IDGroupe']
            );

            if (!empty($_POST['cat_GroupeCatVoisine'])) {
                $arrField['GroupeCatVoisine'] = $_POST['cat_GroupeCatVoisine'];
            }

            $arrField['Verrouille'] = (!empty($_POST['cat_Verrouille'])) ? $_POST['cat_Verrouille'] : '0';
            $arrField['OKHomePage'] = (!empty($_POST['cat_OKHomePage'])) ? $_POST['cat_OKHomePage'] : '0';
            if (!empty($_POST['cat_AssoTech'])) {
                $arrField['AssoTech'] = $_POST['cat_AssoTech'];
            }

            foreach ($tab_langues_full as $lang) {
                $arrField['Cat' . $lang . 'Sing'] = mysql_real_escape_string($_POST['cat_Cat' . $lang . 'Sing']);
                $arrField['Cat' . $lang] = mysql_real_escape_string($_POST['cat_Cat' . $lang]);
            }

            $sql_insert_cat = "INSERT INTO `Cat` (" . implode(',', array_keys($arrField)) . ") VALUES ('" . implode('\',\'', array_values($arrField)) . "')";
            $res_insert_cat = mysql_load_balanced_query($sql_insert_cat);
        }

        if ($SITE_NAME == 'www') {
            $phpExecPath = "/home/dirind/www/" . $SITE_NAME . "/private/";
            $isValidPath = PHPExec::isValidAbsolutePath($phpExecPath);

            $phpExecFile2 = "makeCatSousCatName.php";
            $catSousCatCmd = "php -q -f " . $phpExecPath . $phpExecFile2 . " " . $SITE_ID . " " . $SITE_NAME . " " . $CONTEXT;
            echo $waitSearch->sortir("makeCatSousCatName.php...");
            flush();
            if ($isValidPath) {
                PHPExec::detach($catSousCatCmd);
            } else {
                PHPExec::notifyValidationError();
            }
        }
        ?>

        <script type="text/javascript">
            window.opener.location.reload();
            window.close();
        </script>
    </body>
</html>