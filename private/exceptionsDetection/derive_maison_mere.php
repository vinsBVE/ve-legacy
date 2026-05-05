<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 58_maison_mere 58 Le champ asso famille et N°4 sont différents alors que le statut est maison mère
 *
 * - fichier : derive_maison_mere.php
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$tout_ok = true;
$ID = 58;
$countError = 0;

$requete_derive = "
	SELECT Annonceurs.RefFiche, Annonceurs.NomSociete, Annonceurs.FabriRevend
	FROM Annonceurs
	WHERE Annonceurs.FabriRevend = 'Maison mère' AND Annonceurs.AssoFamille != Annonceurs.RefFiche";
$r = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($r);

if ($r && $countError > 0) {
	$tout_ok = false;

    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociété</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">NomSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">FabriRevend</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo "<tr>
				<td name='IdSoCiEtE'>".$d["RefFiche"]."</td>
				<td>".$d["NomSociete"]."</td>
				<td>".$d["FabriRevend"]."</td>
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
