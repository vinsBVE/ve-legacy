<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 59_prod_a_supprimer 59 
 *
 * - fichier : derive_prod_a_supprimer.php
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$tout_ok = true;
$ID = 59;
$requete_derive = "
	SELECT Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.NbDeProd
	FROM Annonceurs
	GROUP BY Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.NbDeProd
	HAVING (Annonceurs.StatuCom='Abandon' AND Annonceurs.NbDeProd!=0)";
$res = mysql_load_balanced_query($requete_derive);


if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociété</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatutCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">NbDeProd</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($res)){
		echo "<tr>
				<td name='IdSoCiEtE'>".$d["RefFiche"]."</td>
				<td>".$d["StatuCom"]."</td>
				<td>".$d["NbDeProd"]."</td>
			 </tr>";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan=3>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
