<?php
/**
 * @filesource : derive_doublons_sous_cat.php
 * @author : Camille ATTIA
 * @since : 12.11.2008
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 147;
$countError = 0;

$tout_ok    = true;
$htmlTable  = "";
$htmlBody   = "";

$selectSQL = "
SELECT
	distinct(SC.ID) AS ID,
	SC.MAJ AS MAJ,
	SC.SubCatFr AS SubCatFr,
	SC.SubCatFrSing AS SubCatFrSing,
	SC.ParametresProduit AS ParametresProduit,
	SC.Visibilite AS Visibilite,
	C.CatFr AS CatFr,
	C.CatFrSing AS CatFrSing,
	C.AssoTech AS AssoTech
FROM
	SousCat AS SC
	INNER JOIN LienCatSousCat AS LCSC ON SC.ID = LCSC.RefSousCat
	INNER JOIN Cat AS C ON LCSC.RefCat = C.ID
WHERE
	SubCatFr IN (
		SELECT
			SubCatFr
		FROM
			SousCat AS Tmp
		GROUP BY
			SubCatFr
		HAVING
			COUNT(*) > 1)
    AND C.Verrouille = '0'
ORDER BY
	SubCatFr ASC;";

$res = mysql_load_balanced_query($selectSQL);
$countError = mysql_num_rows($res);

while ($resultatSQL = mysql_fetch_assoc($res)) {

	$tout_ok = false;

	$htmlTable .= "\t\t\t\t\t<tr>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"center\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['ID'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['MAJ'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['SubCatFr'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['SubCatFrSing'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['ParametresProduit'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['Visibilite'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['CatFr'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['CatFrSing'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['AssoTech'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t</tr>\n";

} // while

$htmlBody .= "
	<!-- SELECT SQL
	" . $selectSQL . "
	-->\n";

if ($tout_ok) {
	$htmlBody .= "
		<br/>
		<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" class=\"admintable\" id=\"tab_result_" . $ID . "\">
			<thead>
				<tr>
					<th>Tout OK</th>
				</tr>
			</thead>
		</table>
		<br/>\n";
} else {
	$htmlBody .= "
		<br/>
		<b>" . $nbResultat ." r&eacute;sultat(s)</b>
		<br/>
		<br/>
		<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" class=\"sortable\" id=\"tab_result_" . $ID . "\">
			<thead>
				<tr>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">MAJ</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Sous cat. Fr</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Sous cat. Fr singulier</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Param&egrave;tres produit</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Visibilit&eacute;</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),7);return false;\">Cat. Fr</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),8);return false;\">Cat. Fr singulier</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),9);return false;\">Asso. Tech.</th>
				</tr>
			</thead>
			<tbody>\n";
	$htmlBody .= $htmlTable;
	$htmlBody .= "
			</tbody>
		</table>
		<br/>\n";
} // if

echo $htmlBody;
$requete_derive = $selectSQL ;
include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
