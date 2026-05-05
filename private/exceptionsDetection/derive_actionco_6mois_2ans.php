<?php
/**
 * @filesource : derive_actionco_6mois_2ans.php
 * @author : Camille ATTIA
 * @since : 06.11.2008
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 143;

$tout_ok    = true;
$nbActionCo = 0;
$htmlTable  = "";
$htmlBody   = "";

$selectSQL = "
SELECT
	AN.RefFiche,
	DATE_FORMAT(AC.DateActionCo, '%d/%m/%Y') AS DateActionCo
FROM
	"  . Application::getContextBean()->getPrefixDatabaseData() . ".`Action co` AS AC
	RIGHT JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".`Annonceurs` AS AN ON AC.RefFiche = AN.RefFiche
WHERE
	AC.Validation = 0
	AND (AC.DateActionCo < DATE_SUB(CURDATE(), INTERVAL 180 DAY)
		OR AC.DateActionCo > DATE_ADD(CURDATE(), INTERVAL 720 DAY))
ORDER BY
	AC.DateActionCo DESC;";
$requete_derive = $selectSQL ;
$ressourceSQL = mysql_load_balanced_query($selectSQL);

$nbActionCo = mysql_affected_rows();

while ($resultatSQL = mysql_fetch_assoc($ressourceSQL)) {

	$tout_ok = false;

	$htmlTable .= "\t\t\t\t\t<tr>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"center\" valign=\"top\" name=\"IdSoCiEtE\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['RefFiche'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";
	$htmlTable .= "\t\t\t\t\t\t<td align=\"left\">\n";
	$htmlTable .= "\t\t\t\t\t\t\t" . $resultatSQL['DateActionCo'] . "\n";
	$htmlTable .= "\t\t\t\t\t\t</td>\n";

} // while

$htmlBody .= "
	<!-- SELECT SQL
	" . $selectSQL . "
	-->";

if ($tout_ok) {
	$htmlBody .= "
		<br/>
		<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" id=\"tab_result_" . $ID . "\">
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
		<b>" . $nbActionCo ." r&eacute;sultat(s)</b>
		<br/>
		<br/>
		<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" class=\"sortable\" id=\"tab_result_" . $ID . "\">
			<thead>
				<tr>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Soci&eacute;t&eacute;</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Date Action Co</th>
				</tr>
			</thead>
			<tbody>
			" . $htmlTable . "
			</tbody>
		</table>
		<br/>\n";
} // if

echo $htmlBody;

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
