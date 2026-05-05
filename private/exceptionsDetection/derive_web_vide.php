<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 27_web_vide 27 site web vide.
 *
 * - fichier : derive_web_vide.php
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$tout_ok = true;
$ID = 27;
$countError = 0;

$requete_derive = "SELECT ID,StatutCom FROM Societe WHERE (Web='' OR ISNULL(Web)) and StatutCom > 0 ORDER BY ID ASC";
$r = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($r);

if ($r && $countError > 0) {

    $tout_ok = false;
    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatutCom</th>
        <th class=\"nosort\"></th>
        </tr>\n";
	while($r && $d = mysql_fetch_assoc($r)){
		echo "<tr><td name='IdSoCiEtE'>".$d["ID"]."</td><td>".$StatutCom2Txt[$d["StatutCom"]]."</td><td><input type='button' value='GO' onclick='go_to_soc(".$d["ID"].",\"on\")'></td></tr>\n";
    }

}
if( $tout_ok ) {

    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th colspan=3>Tout est OK</th></tr>\n";

}
echo "</table>\n";



include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
