<?php

/**
 * detection de derive: 5 - Le coefficient des fiches
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Permissions/Permissions.class.php");

$ID= 5;
$tout_ok = true;

$tab_StatutCom_Coeff = Permissions::getPermission('COEFF_RESULT_TAB', false, true);
ksort($tab_StatutCom_Coeff);
$whereSQL = array();
foreach ($tab_StatutCom_Coeff as $statutCom => $coefficient) {
	$whereSQL[] = "Societe.StatutCom IN (" . $statutCom . ", -" . $statutCom . ") AND Coef != " . $coefficient;
} // foreach

$requete_derive = "
	SELECT
		ID,
		Coef,
		StatutCom,
		SocPrioritaire
	FROM
		".$SITE_ID.".Societe
		INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON Annonceurs.RefFiche = ID
	WHERE
		((" . join (")\n\t\tOR (", $whereSQL) . "))
		AND Societe.StatutCom > 0
	ORDER BY
		Societe.StatutCom ASC,
		ID ASC;";

echo "<!-- SELECT SQL" . $requete_derive . "\n-->\n";

$r_societe = mysql_load_balanced_query($requete_derive);

if( $r_societe && mysql_num_rows($r_societe)>0 ) {
    $tout_ok = false;
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($r_societe)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing='1' cellpadding='3'>\n";
    echo "<thead>\n";
	//echo "<tr><td colspan='4' align='center'>".mysql_num_rows($r_societe)." Résultats</td></tr>\n";
    echo "<tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">
                ID Soci&eacute;t&eacute;
            </th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">
                StatutCom
            </th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">
                Prioritaire
            </th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">
                Coef
            </th>
        </tr>\n";
    echo "</thead>\n";
    echo "<tbody>\n";

    while($r_societe && $d_societe = mysql_fetch_assoc($r_societe)){
		echo "<tr><td name='IdSoCiEtE'>".$d_societe["ID"]."</td><td>".$StatutCom2Txt[ $d_societe["StatutCom"] ]."</td><td>".$d_societe['SocPrioritaire']."</td><td>".$d_societe["Coef"]."</td></tr>\n";
    }
    echo "</tbody>\n";

}

if( $tout_ok ) {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing='1' cellpadding='3'>\n";
	echo "<tr><th colspan='4'>&nbsp; Tout est OK &nbsp;</th></tr>\n";
}
echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
