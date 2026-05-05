<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 80_souscat_liensouscat_sans_correspondance 80 SousCat et LienCatSousCat sans correspondance
 *
 * - fichier : derive_souscat_liensouscat_sans_correspondance.php
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 80;
$tout_ok = true;
$countError = 0;

$requete_derive = "SELECT
							SousCat.ID,
                 			SousCat.SubCatFr,
                 			SousCat.MAJ,
                 			SousCat.SubCatEn,
                 			SousCat.SubCatDe,
                 			SousCat.SubCatEs,
                 			SousCat.SubCatIt,
                 			SousCat.SearchEn,
                 			SousCat.SearchFr,
                 			SousCat.SearchDe,
                 			SousCat.SearchEs,
                 			SousCat.SearchIt,
                 			SousCat.ParametresProduit
                  FROM
                  			SousCat
                 			LEFT JOIN LienCatSousCat ON SousCat.ID = LienCatSousCat.RefSousCat
                  WHERE
                 			LienCatSousCat.RefSousCat Is Null ";

$r = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($r);

if(!$r) {

    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo "<tr><th colspan='4'>Requête ECHOUÉE</th></tr>\n";

} elseif ($countError > 0) {

    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID SousCat</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\" title=\"en etiquette : En, De , Es , It \">SousCat</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\" title=\"en etiquette : En, De , Es , It \">Search</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">MAJ</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">ParametresProduit</th>
        <th>&nbsp;</th>
        </tr></thead>\n";

    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td>'.$d["ID"].'</td>';
		echo '<td title="'.$d['SubCatEn']."\n".$d['SubCatDe']."\n".$d['SubCatEs']."\n".$d['SubCatIt'].'">'.$d["SubCatFr"].'</td>';
		echo '<td title="'.$d['SearchEn']."\n".$d['SearchDe']."\n".$d['SearchEs']."\n".$d['SearchIt'].'">'.$d["SearchFr"].'</td>';
	    echo '<td>'.$d["MAJ"].'</td>';
		echo '<td>'.$d["ParametresProduit"].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_souscat('".$d['ID']."');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
    }
    echo "</tbody>";

}else {

    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo "<tr><th colspan='4'>Tout est OK</th></tr>\n";

}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
