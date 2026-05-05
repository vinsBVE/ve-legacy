<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 90_pas_bouton_mise_en_ligne 90 Pas de bouton pour mise en ligne
 *
 * - fichier derive_pas_bouton_mise_en_ligne.php
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 90;

$requete_derive = "".
    "SELECT " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.PublicationWeb, ".
    Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.StatuTech, ".
    Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.RefFiche, ".
    Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.StatuCom ".
    "FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ".
    "INNER JOIN Societe ON Annonceurs.RefFiche = Societe.ID ".
    "WHERE (".
    "   (".
    "       (" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.PublicationWeb)=0".
    "   ) AND (".
    "       (" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.StatuCom)='Essai' Or (" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.StatuCom)='EssaiPayant'".
    "   )".
    ");";
$res = mysql_load_balanced_query($requete_derive);

$tout_ok = true;

if($res && mysql_num_rows($res)>0){
	$tout_ok = false;
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
            <thead>
            <tr>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">PublicationWeb</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">StatuTech</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">ID Soci&eacute;t&eacute;</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),7);return false;\">StatuCom</th>
            </tr>
            <thead>\n";

    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td>".$row['PublicationWeb']."</td>
				<td>".$row['StatuTech']."</td>
				<td name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>".$row['StatuCom']."</td>
			</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {

    echo "<table cellspacing='1' cellpadding='3'>\n";
    echo "<tr><th align='center' colspan='7'>Tout est OK</td></tr>\n";

}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
