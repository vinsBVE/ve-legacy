<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 103_actionco_annonceurs_sans_corresp 103 Action co et Annonceurs sans correspondance
 *
 * - fichier : derive_actionco_annonceurs_sans_corresp.php
 *
 * - commentaire :
 *   Il reste des action co alors que la fiche annonceur n'existe plus
 *
 * - sql :

    SELECT `Action co`.RefFiche, `Action co`.Comentaires, `Action co`.DateActionCo, `Action co`.heureActionCo
    FROM `Action co`
    LEFT JOIN Annonceurs ON `Action co`.RefFiche=Annonceurs.RefFiche
    WHERE Annonceurs.RefFiche IS NULL
    ORDER BY `Action co`.RefFiche;

 *
 *
 * .
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 103;
$countError = 0;

$requete_derive = "".
    "
    SELECT `Action co`.Ref, `Action co`.RefFiche, `Action co`.Comentaires, `Action co`.DateActionCo, `Action co`.heureActionCo
    FROM `Action co`
    LEFT JOIN Annonceurs ON `Action co`.RefFiche=Annonceurs.RefFiche
    WHERE Annonceurs.RefFiche IS NULL
    ORDER BY `Action co`.RefFiche;

    ";

$res = mysql_load_balanced_query($requete_derive);

$countError = mysql_num_rows($res);
if ($res && $countError > 0) {
    echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";

	// Tableau javascript.
	$tab_js = "[";

    ob_start();
    while( $row = mysql_fetch_assoc($res) ) {
        echo "<tr>";
        echo "<td>".$row['Ref']."</td>";
        echo "<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";
        echo "<td>".$row['Comentaires']."</td>";
        echo "<td>".$row['DateActionCo']."</td>";
        echo "<td>".$row['heureActionCo']."</td>";
        echo "</tr>\n";

        // Tableau javascript.
        $tab_js .= "'".$row['Ref']."',";

    }

    // Tableau javascript.
    $tab_js = mb_substr($tab_js, 0, mb_strlen($tab_js, PROJECT_CHARSET) - 1, PROJECT_CHARSET); // Enlever la dernière virgule.
    $tab_js .= "]";

    echo "<tr>";
    echo "<th colspan=\"5\">";
    echo "<input type=\"button\" onClick=\"suppr_action_co(".$tab_js.");\" value=\"Supprimer ces entrées\" />";
    echo "</th>";
    echo "</tr>";
    $table = ob_get_clean();
}
else $table = '';


if (0 == $countError) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th>Tout est OK</th></tr>\n";
} else {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=1 cellpadding=3>\n";
    echo "<thead><tr>";
    echo "<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Ref 'Action co'</th>";
    echo "<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">RefFiche</th>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Commentaires</th>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">DateActionCo</th>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">heureActionCo</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    echo $table;
    echo "</tbody>";
}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
