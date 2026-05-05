<?php

/**
 * Detection de derive: idgroup=0.
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID= 31;
$countError = 0;
$tout_ok = true;
$requete_derive = false;

ob_start();
$q = "SELECT ID,StatutCom FROM Societe WHERE IDGroup=0 ORDER BY ID ASC";
$requete_derive.= $q;
$r = mysql_load_balanced_query($q);
$countError = mysql_num_rows($r);
while($r && $d = mysql_fetch_assoc($r)){
	echo "<tr><td name='IdSoCiEtE'>".$d["ID"]."</td><td>".$StatutCom2Txt[$d["StatutCom"]]."</td><td>Societe</td><td><input type='button' value='GO' onclick='go_to_soc(".$d["ID"].",\"on\")'></td></tr>\n";
	$tout_ok = false;
}

$table = ob_get_clean();

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan=4>Tout est OK</td></tr>\n";
}else {
    echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "<thead><tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Soci&eacute;t&eacute;</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">StatutCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Table</th>
        <th class=\"nosort\"></th>
        </tr></thead>\n";
	echo "<tbody>".$table."</tbody>";
}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
