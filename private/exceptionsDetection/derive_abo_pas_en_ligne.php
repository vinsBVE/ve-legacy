<?php

/**
 * Detection de derive: Des abonnés ne sont pas en ligne ou le statut Non Réabo na pas été actualisé
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 51;

$tabAExclure = array("di"=>array(5169,11650,12332,27573),"ne"=>array(),"ae"=>array(),"me"=>array());
$requete_derive = "
SELECT
        Annonceurs.NomSociete,
        Annonceurs.RefFiche,
        Annonceurs.StatuCom,
        Annonceurs.PublicationWeb,
		Facture.DateDebAbon,
        Facture.DateFinAbon,
        Max(Facture.NdeFacture) AS MaxDeNdeFacture,
        Annonceurs.AssoComFr,
        Annonceurs.StatuTech
FROM
        Annonceurs LEFT JOIN
        Facture ON Annonceurs.RefFiche = Facture.RefFiche
";

if(count($tabAExclure[$SITE_ID])>=1){
    $requete_derive .= "WHERE Annonceurs.RefFiche NOT IN ('".implode("','",$tabAExclure[$SITE_ID])."') ";
}


$requete_derive .= "
GROUP BY Annonceurs.NomSociete, Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.PublicationWeb, Facture.DateDebAbon, Facture.DateFinAbon, Annonceurs.AssoComFr, Annonceurs.StatuTech
HAVING
(
    ( Annonceurs.StatuCom = '---' OR Annonceurs.StatuCom IS NULL )
    AND
    ( Annonceurs.PublicationWeb = -1 )
    AND
    ( Facture.DateDebAbon < CURDATE() )
)
OR
(
    ( Annonceurs.StatuCom = 'Abonné' )
    AND
    ( Annonceurs.PublicationWeb = 0 )
    AND
    ( Facture.DateDebAbon < CURDATE() )
    AND
    ( Annonceurs.StatuTech != 'En créa' )
AND
    ( Annonceurs.StatuTech != 'En créa-client' )
    )
OR
(
    ( Annonceurs.StatuCom = 'Retiré' )
    AND
    ( Annonceurs.PublicationWeb = -1 )
    AND
    ( Facture.DateDebAbon < CURDATE() )
)
";
$req_access = "
 SELECT Annonceurs.NomSociete, Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.PublicationWeb, Facture.DateDebAbon, Facture.DateFinAbon, Max(Facture.NdeFacture) AS MaxDeNdeFacture, Annonceurs.AssoComFr, Annonceurs.StatuTech
FROM Annonceurs LEFT JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
GROUP BY Annonceurs.NomSociete, Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.PublicationWeb, Facture.DateDebAbon, Facture.DateFinAbon, Annonceurs.AssoComFr, Annonceurs.StatuTech
HAVING (((Annonceurs.RefFiche)<>5169 And (Annonceurs.RefFiche)<>11650 And (Annonceurs.RefFiche)<>12332 And (Annonceurs.RefFiche)<>27573) AND ((Annonceurs.StatuCom)='---' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.PublicationWeb)=-1) AND ((Facture.DateDebAbon)<Date())) OR (((Annonceurs.RefFiche)<>5169 And (Annonceurs.RefFiche)<>11650 And (Annonceurs.RefFiche)<>12332 And (Annonceurs.RefFiche)<>27573) AND ((Annonceurs.StatuCom)='Abonné') AND ((Annonceurs.PublicationWeb)=0) AND ((Facture.DateDebAbon)<Date()) AND ((Annonceurs.StatuTech)<>'En créa')) OR (((Annonceurs.RefFiche)<>5169 And (Annonceurs.RefFiche)<>11650 And (Annonceurs.RefFiche)<>12332 And (Annonceurs.RefFiche)<>27573) AND ((Annonceurs.StatuCom)='Retiré') AND ((Annonceurs.PublicationWeb)=-1) AND ((Facture.DateDebAbon)<Date()));
";
$res = mysql_load_balanced_query($requete_derive);
if($res && mysql_num_rows($res)>0){
	$tout_ok = false;
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($r_societe)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=1 cellpadding=3>\n";
    echo "
        <thead>
        <tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Nom annonceur</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Statut com</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Date fin abonnement</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">N° de facture (Max)</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Asso com</th>
        </tr>
        </thead>
            \n";

	$result = array();
	while($res && $row = mysql_fetch_assoc($res)){
		$result[ $row['RefFiche'] ]['NomSociete'] = $row['NomSociete'];
		$result[ $row['RefFiche'] ]['StatuCom'] = $row['StatuCom'];
		$result[ $row['RefFiche'] ]['AssoComFr'] = $row['AssoComFr'];
		$result[ $row['RefFiche'] ]['DateFinAbon'] = $row['DateFinAbon'].'<br>';
		$result[ $row['RefFiche'] ]['MaxDeNdeFacture'] = $row['MaxDeNdeFacture'].'<br>';
	}
    echo "<tbody>";
	foreach( $result as $ref => $row ) {
		echo "<tr>";
		echo "<td name='IdSoCiEtE'>".$ref."</td>";
		echo "<td>".$row['NomSociete']."</td>";
		echo "<td align='center'>".$row['StatuCom']."</td>";
		echo "<td align='center'>".$row['DateFinAbon']."</td>";
		echo "<td align='center'>".$row['MaxDeNdeFacture']."</td>";
		echo "<td>".$row['AssoComFr']."</td>";
		echo "</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan=6>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
