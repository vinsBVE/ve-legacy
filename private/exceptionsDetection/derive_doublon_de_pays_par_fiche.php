<?php

/** 
 * Detection de derive: 89	Facture abonné pas cochée
 * 
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 126;

$requete_derive = "
SELECT Contact.RefSociete, Count(AssoContactPays.RefPays) AS CompteDeRefPays, AssoContactPays.RefPays
FROM AssoContactPays 
INNER JOIN Contact ON AssoContactPays.RefContact=Contact.ID
GROUP BY Contact.RefSociete, AssoContactPays.RefPays
HAVING Count(AssoContactPays.RefPays)>1
";



$res = mysql_load_balanced_query($requete_derive);


$tout_ok = true;

if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
	echo "	<thead><tr>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Reference Societe</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Nombre de doublon pour ce pays</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Reference Pays</th>
			</tr></thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td align='center' name='IdSoCiEtE'>".$row['RefSociete']."</td>
				<td>".$row['CompteDeRefPays']."</td>
				<td>".$row['RefPays']."</td>
			</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing='1' cellpadding='3'>\n";
	echo "<tr><th align='center' colspan='12'>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
