<?php

/** 
 * Detection de derive: Il n'y a aucune ligne de commercial associée à la fiche
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 49;

$requete_derive = "
					SELECT
							Annonceurs.RefFiche,
							Annonceurs.NomSociete,
							Annonceurs.StatuTech, 
							Annonceurs.StatuCom,
							Annonceurs.PublicationWeb
		  			FROM
		  					Annonceurs
		  					LEFT JOIN `Action co` as action_co ON Annonceurs.RefFiche = action_co.RefFiche
		  			WHERE
		  					( Annonceurs.PublicationWeb = '-1' OR Annonceurs.StatuTech = 'A mettre en ligne' )
		  					AND action_co.RefFiche IS NULL";

$res = mysql_load_balanced_query($requete_derive);
if($res && mysql_num_rows($res)>0){

    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=1 cellpadding=3>\n";
    echo "
        <thead>
        <tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">RefFiche</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Société</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">StatuTech</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">StatuCom</th>
        </tr>
        </thead>
            \n";

    echo "<tbody>";
	while ($row = mysql_fetch_assoc($res) ) {
		echo "<tr>";
		echo "	<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";		
		echo "	<td>".$row['NomSociete']."</td>";
		echo "	<td>".$row['StatuTech']."</td>";
		echo "	<td>".$row['StatuCom']."</td>";
		echo "</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {

    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th colspan=2 align='center'>Tout est OK</th></tr></thead>\n";
}
echo "</table>\n";

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
