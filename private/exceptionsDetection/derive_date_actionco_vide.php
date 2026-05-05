<?php
/** 
 * @addtotheme detection_derives detection des derives
 * @section 100_date_actionco_vide 100 Date vide dans actionCo
 *
 * - fichier : derive_date_actionco_vide.php
 *
 * - commentaire :
 * Une actionCo n'a pas de date 
 * 
 * - sql :     
 *  SELECT Annonceurs.RefFiche, `Action co`.DateActionCo, `Action co`.Comentaires
 *  FROM `Action co` 
 *  INNER JOIN Annonceurs ON `Action co`.RefFiche = Annonceurs.RefFiche
 *  WHERE `Action co`.DateActionCo IS NULL;        
 * .
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 100;
$tout_ok = true;

$requete_derive = "".
    "
    SELECT Annonceurs.RefFiche, `Action co`.DateActionCo, `Action co`.Comentaires
    FROM `Action co` 
    INNER JOIN Annonceurs ON `Action co`.RefFiche = Annonceurs.RefFiche
    WHERE `Action co`.DateActionCo IS NULL;
    ";

$res = mysql_load_balanced_query($requete_derive);


ob_start();
if ( $res && mysql_num_rows($res)>0 ) {
    $tout_ok=false;
    while( $row = mysql_fetch_assoc($res) ) {
        echo "<tr>";
        echo "<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";
        echo "<td>".$row['DateActionCo']."</td>";
        echo "<td>".$row['Comentaires']."</td>";
        echo "</tr>\n";
    }

}

$table = ob_get_clean();

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th>Tout est OK</th></tr></thead>\n";
}
else {            
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "<thead><tr>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">RefFiche</th>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">DateActionCo</th>";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Commentaires</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    echo $table;
    echo "</tbody>";
}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
