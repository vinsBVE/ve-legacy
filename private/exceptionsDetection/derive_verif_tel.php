<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 116_derive_verif_tel 116  vérification du format des numéros de téléphone. 
 * fonctionnalités: un bouton qui supprime les 0 en début de tel
 *
 * - fichier : derive_verif_tel.php
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 116;
$requete_derive = "
SELECT Contact.RefSociete, Contact.Tel, Contact.RefPaysTel
FROM Contact
WHERE Contact.Tel LIKE '0%' AND Contact.RefPaysTel NOT LIKE '104';
";

$res = mysql_load_balanced_query($requete_derive);

$tout_ok = true;


if($res && mysql_num_rows($res)>0){
    $tout_ok = false;


    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Ref. Société</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Tel</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Ref. Pays Tel.</th>
        <th></th>
        </tr>
        </thead>\n";
    
    while($row = mysql_fetch_assoc($res)){
        echo "<tr>";
        echo "<td align='center' name='IdSoCiEtE'>".$row['RefSociete']."</td>".
            "<td>".$row['Tel']."</td>".
            "<td>".$row['RefPaysTel']."</td>".
            "<td><input type=\"button\" value=\"Effacer les 0 en début de numéro\"</td>".
		    "</tr>\n";
    }

}

if( $tout_ok ) {
    
    echo "<table cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "<tr><th align=\"center\">Tout est OK</th></tr>\n";

}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
