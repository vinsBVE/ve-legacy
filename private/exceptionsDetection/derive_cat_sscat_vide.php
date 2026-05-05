<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 64_65_cat_sscat_vide 64 65 Nom Cat ou SsCat Vide
 *
 * - fichier : derive_cat_sscat_vide.php
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
if (isset($type)) {//on traite les sous-categories
	$ID = 65;
} else { //on traite les categories
	$ID = 64;
	$type = '';
	$base = '';
}
$countError = 0;

$requete_derive = "
	SELECT
		C_OR_SC.ID AS ID,
		" . $type . "CatFr AS Fr,
		" . $type . "CatEn AS En,
		" . $type . "CatDe AS De,
		" . $type . "CatEs AS Es,
		" . $type . "CatIt AS It";

if ($base != '') {
	$requete_derive .= ", Cat.CatFr AS CatNom ";
}

$requete_derive .= "
	FROM
		" . $base . "Cat AS C_OR_SC";

if ($base != '') {
	$requete_derive .= "
		LEFT JOIN LienCatSousCat ON LienCatSousCat.RefSousCat = C_OR_SC.ID
		LEFT JOIN Cat ON Cat.ID = LienCatSousCat.RefCat";
}

$requete_derive .= "
	WHERE
		(
			(" . $type . "CatFr = '' OR " . $type . "CatFr IS NULL)
			OR (" . $type . "CatEn = '' OR " . $type . "CatEn IS NULL)
			OR (" . $type . "CatDe = '' OR " . $type . "CatDe IS NULL)
			OR (" . $type . "CatEs = '' OR " . $type . "CatEs IS NULL)
			OR (" . $type . "CatIt = '' OR " . $type . "CatIt IS NULL)
	  )
	  AND C_OR_SC.ID NOT LIKE '%-%'
	  AND Verrouille = '0'";

$res = mysql_load_balanced_query($requete_derive);

$tout_ok = true;
$countError = mysql_num_rows($res);
if($res && $countError > 0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing='1' cellpadding='3'>\n";
    echo "
    	<thead>
        	<tr>
		        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>
		        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Fr</th>
		        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">En</th>
		        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">De</th>
		        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Es</th>
		        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">It</th>";
    if($base != '') {
    	echo("<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),7);return false;\"> Cat </th>");
    }
    echo "
		        	        </tr>
   	    </thead>
    	<tbody>";
	while($res && $row = mysql_fetch_assoc($res)){
		echo "<tr><td>".$row['ID']."</td><td>".$row['Fr']."</td><td>".$row['En']."</td><td>".$row['De']."</td><td>".$row['Es']."</td><td>".$row['It']."</td>";
		if($base != '') { echo ("<td>".$row['CatNom']."</td>"); }
		echo("</tr>\n");
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing='1' cellpadding='3'>\n";
	echo "<thead><tr><th align='center' colspan='6'>Tout est OK</td></tr></thead>\n";
}
echo "</table>\n";
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
