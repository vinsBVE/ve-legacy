<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 107_pollution_fiche_a_faire 107 Fiches pourris avec status A faire
 *
 * - fichier : derive_pollution_fiche_a_faire.php
 *
 */

include "/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php";
include_once "/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php";
include_once "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";

// si y a un truc dans todo c'est l'appel ajax pour supprimer les erreurs
if (isset($todo) && $todo=="supprimer"){
	// pour supprimer les fiches sociétés on va utiliser le script fait pour ça :
	if (isset($listesoc)&& !empty($listesoc)){
		//le $listsoc attendu est de la forme id0,id1,id2 etc ...
		$idsatraiter=explode(",",$listesoc);
		foreach($idsatraiter as $idsoc){
			$cmd="php -q -f /home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_SuppSociete.php ".$SITE_ID." ".$SITE_NAME." ".$idsoc." true";
			exec($cmd);
		}
		echo("1");
	}
	else{
		// on a rien fait
		echo("0");
	}
}
else {

	$tout_ok = true;
    $ID = 107;
    $countError = 0;

        /* @popmodif TCC 09/10/2007 Ticket 1348 Christophe veut que la requète reste ecrite comme à l'origine
         * note : je sais pas pourquoi on joignait sur Societe (d'où la diff de résultat ??)
       "SELECT Annonceurs.RefFiche as ID, Annonceurs.StatuTech, Annonceurs.NbDeProd,Annonceurs.NomSociete as Nom,Annonceurs.PWD
        FROM Annonceurs
        LEFT JOIN ".$SITE_ID.".Societe ON Annonceurs.RefFiche=".$SITE_ID.".Societe.ID
        WHERE (Annonceurs.StatuTech) LIKE '%Faire%'
        AND Annonceurs.NbDeProd>0 AND ".$SITE_ID.".Societe.ID IS NOT NULL;";*/
    $requete_derive =
        "
        SELECT
            Annonceurs.RefFiche,
            Annonceurs.StatuTech,
            Annonceurs.NbDeProd,
            Annonceurs.PWD,
            Annonceurs.NomSociete
        FROM "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        WHERE
            (
               Annonceurs.StatuTech = 'Interessant' OR
               Annonceurs.StatuTech = 'Faire + tard' OR
               Annonceurs.StatuTech LIKE 'A définir%' OR
               Annonceurs.StatuTech = 'Pas à faire'
            )
            AND Annonceurs.NbDeProd > 0
    ";

    $req_access = $requete_derive;


    $res = mysql_load_balanced_query($requete_derive);
    $countError = mysql_num_rows($res);

    if(FALSE === headers_sent()) {
        header('Content-Type: text/html; charset=' . PROJECT_CHARSET);
    }

	echo "<form action=\"dtc\" method=\"post\" name=\"pollutionannonceurs\" id=\"pollutionannonceurs\">";

    if ($res && $countError > 0) {

        $tout_ok = false;

        echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";
        echo "<table class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\" id=\"matable107\">\n";

        echo "
            <thead>
            <tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('matable107'),1);return false;\">ID</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable107'),2);return false;\">Nom de la société</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable107'),3);return false;\">StatuTech</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable107'),4);return false;\">Nombre de prod</th>
            <th class=\"nosort\">Fiche Société</th>
            <th class=\"nosort\">Suppression</th>
            </tr>
            </thead>\n";

        echo "
            <tfoot>
            <tr>
            <th colspan=\"6\" align=\"right\">
            <input type=\"button\" id=\"coche_107\" onclick=\"ToutCocher_107('coche');\" value=\"Tout cocher\" />
            <input type=\"button\" name=\"submit_dtc\" onclick=\"ToutSupprimer_107();\" value=\"Supprimer la sélection\" style=\"margin-right:25px;\" />
            </th>
            </tr></tfoot>\n";
        echo "<tbody>";
		$i=0;
		while($row = mysql_fetch_assoc($res)) {
			$passmagique=makeW2aiSoc($row['PWD']);
			$lien_fiche_soc="https://".make_url_site($l,'www')."/restricted/FicheSociete.php?s=".$row['RefFiche']."&w=".$passmagique."&droit=on";
			echo ("<tr>\n");
			echo ("<td name='IdSoCiEtE'>&nbsp;".$row['RefFiche']."</td><td>".$row['NomSociete']."</td><td>".$row['StatuTech']."</td><td>".$row['NbDeProd']."</td><td><a href=\"".$lien_fiche_soc."\" onclick=\"window.open(this.href);return false;\">Aller à la fiche</a></td><td><input type=\"checkbox\" id=\"pollution".$i."\" value=\"".$row['RefFiche']."\"/></td>");
			echo ("</tr>\n");
			$i++;
        }
        echo "</tbody>";
    }

	if( $tout_ok ) {

        echo "<table cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\" id=\"matable107\">\n";
        echo "<tr><th colspan=\"6\">Tout est OK</th></tr>\n";

    }
	echo "</table>\n";
	echo("</form>");
	include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
}
?>
