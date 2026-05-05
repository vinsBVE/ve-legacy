<?php
include_once Application::getPathBeginning() . "/restricted/FicheSociete_Requete.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete_TabLangues.php";

$waitSearch = new waitSearch("Modification des sousCat (cat " . $IDcat . ")... Veuillez patienter");
echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN"
    "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" xml:lang="fr">
	<head>
		<title>Modification des sous-categories</title>
		<script language="JavaScript" src="/scripts/win_utils.js" type="text/javascript"></script>
		<style>
			body {
				font-size : 10px;
				font-family : Arial, Helvetica, sans-serif;
			}
		</style>
		<?=$waitSearch->getHtmlHead()?>
	</head>

	<body>
<?php
		echo $waitSearch->getHtmlBody();

                $message = '';
		$new_ordre_ID1 = array();
		$new_ordre_ID2 = array();
		foreach ($liste_IDLink as $list_no => $list_val) {
			$new_ordre_ID1[$list_no] = $_POST["Ordre_" . $list_val];
			$new_ordre_ID2[$list_no] = $_POST["Ordre_" . $list_val];
		}
		array_multisort($new_ordre_ID1, SORT_ASC, $liste_IDSousCat);
		array_multisort($new_ordre_ID2, SORT_ASC, $liste_IDLink);

		$nb_sousCat = count($liste_IDSousCat);
		for ($i = 0; $i < $nb_sousCat; $i++) {
                        $incomplete = FALSE;
			$tmp_ID = $liste_IDSousCat[$i];
			$separationColumn = 0;
	    	if ($liste_IDLink[$i] == $_POST["separationColumn"]) {
	        	$separationColumn = 1;
	    	}

			//
			// set the length parameters (min/max) for the selected
			// sub-category
			//

			$lengthMin = 0;
			$lengthMax = 0;

			if (${'check_longueur_'.$tmp_ID}) {
				$lengthMin = addslashes(stripslashes($_POST["check_longueur_" . $tmp_ID . "_min"]));
				$lengthMax = addslashes(stripslashes($_POST["check_longueur_" . $tmp_ID . "_max"]));
			};

            //modif de la table souscat
            foreach($tab_langues_full as $lang){
                if (stripslashes($_POST[$lang . "_" . $tmp_ID]) == '' || stripslashes($_POST["Sing" . $lang . "_".$tmp_ID]) == '') {
                    $incomplete = TRUE;
                }
                $sqlSsCatSet .= "SubCat" . $lang . "='" . addslashes(stripslashes($_POST[$lang . "_" . $tmp_ID])) . "', ";
			    $sqlSsCatSet .= "SubCat" . $lang . "Sing='" . addslashes(stripslashes($_POST["Sing" . $lang . "_".$tmp_ID])) . "', ";
            }
            $sqlSsCat = "
                                UPDATE SousCat SET
                    $sqlSsCatSet
                    ExclureDeLaTrad='" . addslashes(stripcslashes($_POST["check_exclureDeLaTrad_" . $tmp_ID])) . "'
                        ";
            if (TRUE == $incomplete) {
                $sqlSsCat .= ",Visibilite = 0";
            } else {
                $sqlSsCat .= ",Visibilite = 7";
            }

            if ("ne" === $SITE_ID) {
                                $sqlSsCat .= '
                                        , ParametresProduit="' . ${'check_longueur_' . $tmp_ID} . '"
                    , LongueurMin="' . $lengthMin . '"
                    , LongueurMax="' . $lengthMax . '"
                ';
                        };

            $sqlSsCat .= "
                                        WHERE ID='" . $tmp_ID . "'";
            echo $waitSearch->sortir("UPDATE SousCat $tmp_ID");
            flush();

                        $resSsCat = mysql_load_balanced_ALL_query($sqlSsCat);

                        $new_ordre_val = ($i+1)*10;
                        $tmp_link = $liste_IDLink[$i];

                        // Modif de la table de liaison cat-souscat.
                        $sqlLink = "
                                UPDATE LienCatSousCat SET
                                        Ordre='" . $new_ordre_val . "',
                                        SeparationColumn='" . $separationColumn . "'
                                WHERE RefSousCat='" . $tmp_ID . "'
                                  AND LinkID = '" . $tmp_link . "'";
                        echo $waitSearch->sortir("UPDATE LienCatSousCat $tmp_link");
            flush();

                        $res_modif_liaison = mysql_load_balanced_ALL_query($sqlLink);

                }
		?>
		<script language="javascript">
			window.moveTo(0,0);
			window.resizeTo(screen.width-5,screen.height-5);
			date = new Date();
			window.location.href = "FicheSociete_ModifSousCat.php?IDcat=<?=$IDcat?>&r="+date.getTime() + "&message=<?=$message?>";
		</script>
	</body>
</html>