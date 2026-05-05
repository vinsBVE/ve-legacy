<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 53_no_contact_actif  53 Pas de contact actif. Aucune case de contact nest cochée
 *
 * - fichier : derive_no_contact_actif.php
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 53;
$tout_ok = true;

$requete_derive = "SELECT Annonceurs.RefFiche, Annonceurs.ContactActif4, Annonceurs.ContactActif5, Annonceurs.ContactActif6, Annonceurs.StatuCom
		  FROM Annonceurs
		  WHERE Annonceurs.PublicationWeb=-1 And 
		   Annonceurs.ContactActif4=0 AND Annonceurs.ContactActif5=0 AND Annonceurs.ContactActif6=0";
		  
$res = mysql_load_balanced_query($requete_derive);
if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatuCom</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)) {
		echo "<tr>\n";
		echo "	<td align='center' name='IdSoCiEtE'>".$row['RefFiche']."</td>\n";
		echo "	<td align='center'>".$row['StatuCom']."</td>\n";
		echo "</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    
    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th>Tout est OK</th></tr>\n";
    
}
echo "</table>\n";

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
