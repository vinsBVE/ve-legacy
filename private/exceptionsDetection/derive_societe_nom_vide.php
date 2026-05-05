<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 74_societe_nom_vide 74 Nom société vide en ligne
 *
 * - fichier : derive_societe_nom_vide.php
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 74;
$countError = 0;

$requete_derive = "
SELECT Societe.ID, Societe.Nom, Societe.StatutCom
FROM Societe
WHERE ( Societe.Nom='' Or Societe.Nom Is Null) And Societe.StatutCom>0 ";

$res = mysql_load_balanced_query($requete_derive);

$tout_ok = true;
$countError = mysql_num_rows($res);

if($res && $countError > 0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">" . $countError . " Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatutCom</th>
        <th class=\"nosort\"></th>
        </tr>
        </thead>\n";

    while($row = mysql_fetch_assoc($res)){
		echo "<tr>";
		echo "<td align='center' name='IdSoCiEtE'>".$row['ID']."</td><td>".$StatutCom2Txt[$row['StatutCom']]."</td><td align='center'><input onclick='".'window.open("https://'.make_url_site($l,'admin').'/r/FicheSociete.php?s='.$row['ID'].'&w='.$w2ai.'&droit=on","");'."' type='button' value='go'></td>";
		echo "</tr>\n";
    }

}

if( $tout_ok ) {

    echo "<table cellspacing='1' cellpadding='3'>\n";
    echo "<tr><th align='center'>Tout est OK</th></tr>\n";

}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
