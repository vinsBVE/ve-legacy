<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 78_cat_souscat_sans_correspondance 78 Cat et LienCatSousCat sans correspondance
 *
 * - fichier : derive_cat_souscat_sans_correspondance.php
 *
 * - sql :
 *
 * SELECT Cat.ID, Cat.CatFr, Cat.Ordre, Cat.MAJ,
 * Cat.CatEn, Cat.CatDe, Cat.CatEs, Cat.CatIt, Cat.Verrouille, Cat.indice_appart
 * FROM Cat
 * LEFT JOIN LienCatSousCat ON Cat.ID = LienCatSousCat.RefCat
 * WHERE ( ( (Cat.ID) NOT LIKE '%-%' ) AND ( (Cat.Verrouille)<>1 ) AND ( (LienCatSousCat.RefCat) IS NULL) );
 * .
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 78;
$tout_ok = true;
$countError = 0;

// Ticket #2706 par Camille ATTIA : Enlever les -  (qui correspondent aux séparateurs). Champ ID de la table Cat
$requete_derive = "
    				SELECT
    						Cat.ID,
    						Cat.CatFr,
    						Cat.Ordre,
    						Cat.MAJ,
    						Cat.CatEn,
    						Cat.CatDe,
    						Cat.CatEs,
    						Cat.CatIt,
    						Cat.Verrouille,
    						Cat.indice_appart
    				FROM
    						Cat
    						LEFT JOIN LienCatSousCat ON Cat.ID = LienCatSousCat.RefCat
    				WHERE
    						( ( (Cat.ID) NOT LIKE '%-%' ) AND ( (Cat.Verrouille)<> '1' ) AND ( (LienCatSousCat.RefCat) IS NULL) );";

$r = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($r);

if(!$r) {
    echo '<table cellspacing="1" cellpadding="3">
    		<thead>
    			<tr>
    				<th colspan=\'4\'>Requête ECHOUÉE</th>
    			</tr>
    		</thead>';
} elseif( $countError > 0 ) {

    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Cat</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\" title=\"en etiquette : En, De , Es , It \">Cat Fr</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Ordre</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Cat générique</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Verrouillée</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),7);return false;\">indice_appart</th>
        <th class=\"nosort\">&nbsp;</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td>'.$d["ID"].'</td>';
		echo '<td title="'.$d['CatEn']."\n".$d['CatDe']."\n".$d['CatEs']."\n".$d['CatIt'].'">'.$d["CatFr"].'</td>';
		echo '<td>'.$d["Ordre"].'</td>';
		echo '<td>'.$d["CatGenerique"].'</td>';
		if($d["Verrouille"]) {
		    $infoVerrouille = "OUI";
		}else {
		    $infoVerrouille = "NON";
		}
		echo '<td>'.$infoVerrouille.'</td>';
		echo '<td>'.$d['indice_appart'].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_cat('".$d['ID']."');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
	}
    echo "</tbody>";
}else {
    echo '<table cellspacing="1" cellpadding="3">'."\n";
	echo "<thead><tr><th colspan='4'>Tout est OK</th></tr></thead>\n";
}
echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
