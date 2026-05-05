<?php

/**
 * Detection de derive: 89	Facture abonné pas cochée
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 125;

$requete_derive = "
SELECT Societe.Nom, Societe.ID, Annonceurs.PublicationWeb, Annonceurs.StatuCom, Societe.Web
FROM Annonceurs
INNER JOIN " . $SITE_ID . ".Societe ON Annonceurs.RefFiche = Societe.ID
WHERE
Annonceurs.PublicationWeb=-1
AND (
	Societe.Nom Like '% GmbH%'
	OR Societe.Nom Like '% GmbH & Co KG%'
	OR Societe.Nom Like '% Ltd%'
	OR Societe.Nom Like '% Co.Ltd%'
	OR Societe.Nom Like '% B.V.%'
	OR Societe.Nom Like '% SAS%'
	OR Societe.Nom Like '% Limited%'
	OR Societe.Nom Like '% BV%'
	OR Societe.Nom Like '% & Co%'
	OR Societe.Nom Like '% S.p.A.%'
	OR Societe.Nom Like '% llc%'
	OR Societe.Nom Like '% Co.,Ltd%'
	OR Societe.Nom Like '% Spa%'
	OR Societe.Nom Like '% Corp.%'
	OR Societe.Nom Like '% S.A%'
	OR Societe.Nom Like '% srl%'
	OR Societe.Nom Like '% S.A.%'
	OR Societe.Nom Like '% Inc.%'
	OR Societe.Nom Like '% Corp%'
	OR Societe.Nom Like '% Ltd.%'
	OR Societe.Nom Like '% S.R.L.%'
)";



$res = mysql_load_balanced_query($requete_derive);


$tout_ok = true;

if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
	echo "	<thead><tr>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Nom</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">ID</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">PublicationWeb</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">StatuCom</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Web</th>
			</tr></thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td align='center'>".$row['Nom']."</td>
				<td name='IdSoCiEtE'>".$row['ID']."</td>
				<td>".$row['PublicationWeb']."</td>
				<td>".$row['StatuCom']."</td>
				<td>".$row['Web']."</td>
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
