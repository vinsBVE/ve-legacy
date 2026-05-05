<?php
/**
 * @filesource : derive_categories_differentes.php
 * @author : Camille ATTIA
 * @since : 06.11.2008
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 141;

$tout_ok = true;

$updateSQL = "
UPDATE
	"  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs AS A_1
	INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs AS A_2 ON A_1.RefFiche = A_2.RefFiche
	INNER JOIN " . $SITE_ID . ".Cat AS C ON A_2.Cat = C.ID
SET
	A_1.CatDefSite = A_2.Cat
WHERE
	(A_1.CatDefSite IS NOT NULL
		AND A_1.CatDefSite <> '')
	AND (A_2.Cat <> A_2.CatDefSite
		AND A_2.Cat IS NOT NULL
		AND A_2.Cat NOT LIKE '')
	AND A_2.PublicationWeb = -1";

$ressourceSQL = mysql_load_balanced_query($updateSQL);

$nbMAJCat = mysql_affected_rows();

$htmlBody = "
	<!-- UPDATE SQL
	" . $updateSQL . "
	\n-->
	<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" id=\"tab_result_" . $ID . "\">
		<thead>
			<tr>
				<th>Tout OK</th>
			</tr>
		</thead>
	</table>";

if ($nbMAJCat > 0) {
	$htmlBody .=
		"<b>" . $nbMAJCat . " mise" . (($nbMAJCat > 1) ? "s" : "") . " &agrave; jour effectu&eacute;e" . (($nbMAJCat > 1) ? "s" : "") . "</b>\n";
} // if

echo $htmlBody;

$requete_derive = $updateSQL ;
include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
