<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 52_statut_a_revoir 52 StatuTech "à définir"
 *
 * - fichier : derive_statut_a_revoir.php
 */

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 52;
$tout_ok = true;

$requete_derive = "SELECT Annonceurs.RefFiche, Annonceurs.StatuTech, Annonceurs.NomSociete, Annonceurs.AssoTech
FROM Annonceurs
WHERE Annonceurs.StatuTech='A définir' Or Annonceurs.StatuTech=' vérifier'";
$res = mysql_load_balanced_query($requete_derive);

if($res && mysql_num_rows($res)>0){

	$tout_ok = false;
    
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatuTech</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Nom annonceur</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">AssoTech</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
    while($row = mysql_fetch_assoc($res)) {
		echo "<tr>";
		echo "<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";
		echo "<td>".$row['StatuTech']."</td>";
		echo "<td>".$row['NomSociete']."</td>";
		echo "<td>".$row['AssoTech']."</td>";
		echo "</tr>\n";
    }
    echo "</tbody>";

}

if( $tout_ok ) {
    
    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th colspan=4>Tout est OK</td></tr>\n";

}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
