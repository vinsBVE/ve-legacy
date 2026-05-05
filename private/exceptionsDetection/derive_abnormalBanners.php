<?php

/**
 * Detection de derive: display a list of banners whose settings are unexpected.
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 191;
$SocPrioritaire = array('I', 'V', 'P', 'N');

$requete_derive = "SELECT
		Pub.RefAnnonceur,
		Pub.CreditAff,
		Pub.CreditClic,
		Pub.DateFin,
		Pub.Valide,
		Pub.Affichable,
		Annonceurs.PublicationWeb,
		Annonceurs.StatuCom,
		Annonceurs.SocPrioritaire,
		Max(Facture.NdeFacture)AS MaxDeNdeFacture,
		Annonceurs.AssoComFr,
		Annonceurs.RefFiche
	FROM
		(" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs INNER JOIN " . $SITE_ID . ".Pub ON " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.RefFiche=" . $SITE_ID . ".Pub.RefAnnonceur)
		LEFT JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture ON " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.RefFiche=" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture.RefFiche
	WHERE
		((Facture.DateFinAbon>(INTERVAL 90 DAY + CURDATE())) OR (Facture.DateFinAbon<CURDATE()) OR (Facture.DateFinAbon>(INTERVAL 90 DAY + CURDATE())) OR (Facture.DateFinAbon)<CURDATE())
	GROUP BY
		Pub.RefAnnonceur,
		Pub.CreditAff,
		Pub.CreditClic,
		Pub.DateFin,
		Pub.Valide,
		Pub.Affichable,
		Annonceurs.PublicationWeb,
		Annonceurs.StatuCom,
		Annonceurs.SocPrioritaire,
		Annonceurs.AssoComFr ";

$requete_derive .= " HAVING ";

// Display credit is lower than 1000 and SocPrioritaire I V or P not in'suivi Abo 9'
$requete_derive .= "
		((Pub.CreditAff<1000 AND Pub.CreditAff<>-1 AND Pub.Affichable<>0) AND
		(Annonceurs.SocPrioritaire='P' OR Annonceurs.SocPrioritaire='I' OR Annonceurs.SocPrioritaire='V'))
		OR ";

// Display credit is higher than 2000000 and SocPrioritaire I V ou P not in 'suivi Abo 9'
$requete_derive .= "
		((Pub.CreditAff>1999999 AND Pub.Affichable<>0) AND
		(Annonceurs.SocPrioritaire='P' OR Annonceurs.SocPrioritaire='I' OR Annonceurs.SocPrioritaire='V'))
		OR ";

// No limit on display credit or click credit, ending in more than one year and SocPrioritaire I V ou P not in 'suivi Abo 9'
$requete_derive .= "
		((Pub.CreditAff=-1 AND Pub.CreditClic=-1 AND (Pub.DateFin>(INTERVAL 365 DAY + CURDATE())) AND Pub.Affichable<>0) AND
		(Annonceurs.SocPrioritaire='P' OR Annonceurs.SocPrioritaire='I' OR Annonceurs.SocPrioritaire='V'))
		OR ";

// Not sure of this but it says SocPrioritaire='N'
$requete_derive .= "
		((Pub.CreditAff<1000 AND Pub.CreditAff<>-1 AND Pub.Affichable<>0) AND
		(Annonceurs.SocPrioritaire='N'))
		OR
		((Pub.CreditAff>1999999) AND (Pub.Affichable<>0) AND (Annonceurs.SocPrioritaire='N'))
		OR
		((Pub.CreditAff=-1) AND (Pub.CreditClic=-1) AND (Pub.DateFin>(INTERVAL 365 DAY + CURDATE())) AND (Pub.Affichable<>0) AND
		(Annonceurs.SocPrioritaire='N'))
		OR ";

// society is offline
$requete_derive .= "
		((Pub.Affichable<>0) AND (Annonceurs.PublicationWeb=0))
		OR ";

// banner is active
$requete_derive .= "
		((Pub.CreditClic>50000) AND (Pub.Affichable<>0))";

$res = mysql_load_balanced_query($requete_derive);
if($res && ($count_res = mysql_num_rows($res))>0){
	$tout_ok = false;
    echo "<span style=\"font-weight:bold;\">".$count_res." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing='1' cellpadding='3'>\n";
    echo "
        <thead>
        <tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">RefAnnonceur</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">CreditAff</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">CreditClic</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">DateFin</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Valide</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Affichable</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),7);return false;\">PublicationWeb</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),8);return false;\">StatuCom</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),9);return false;\">SocPrioritaire</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),10);return false;\">MaxDeNdeFacture</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),11);return false;\">AssoComFr</th>
        </tr>
        </thead>
            \n";

	$red_style = "style='background-color:#A6042B'";

	$result = array();
    echo "<tbody>";
	while($res && $row = mysql_fetch_assoc($res)){
		$CreditAff_1000 	= (in_array($row['SocPrioritaire'], $SocPrioritaire) and $row['CreditAff']<1000 and $row['CreditAff']!=-1)? 1 : 0;
		$CreditAff_2000000 	= (in_array($row['SocPrioritaire'], $SocPrioritaire) and $row['CreditAff']>1999999)? 1 : 0;
		$CreditAff_nolimit 	= (in_array($row['SocPrioritaire'], $SocPrioritaire) and $row['CreditClic']==-1 and $row['CreditAff']==-1 and (strtotime($row['DateFin'])>strtotime("+365 days")))? 1 : 0;
		$Society_offline	= ($row['PublicationWeb']==0)? 1 : 0;
		$Banner_active		= ($row['CreditClic']>50000)? 1 : 0;

		echo "<tr>";
		echo "<td align='center' name='RefAnnonceur'><a href='#' onclick='OuvreAccess(\"\", \"".$row['RefFiche']."\");return false;'>".$row['RefAnnonceur']."</a></td>";
		echo "<td ".(($CreditAff_1000 or $CreditAff_2000000 or $CreditAff_nolimit)? $red_style : '')."  align='center' name='CreditAff'>".$row['CreditAff']."</td>";
		echo "<td ".(($CreditAff_nolimit or $Banner_active)? $red_style : '')." align='center' name='CreditClic'>".$row['CreditClic']."</td>";
		echo "<td ".($CreditAff_nolimit? $red_style : '')." align='center' name='DateFin'>".$row['DateFin']."</td>";
		echo "<td align='center' name='Valide'>".$row['Valide']."</td>";
		echo "<td align='center' name='Affichable'>".$row['Affichable']."</td>";
		echo "<td ".($Society_offline? $red_style : '')." align='center' name='PublicationWeb'>".$row['PublicationWeb']."</td>";
		echo "<td align='center' name='StatuCom'>".$row['StatuCom']."</td>";
		echo "<td align='center' name='SocPrioritaire'>".$row['SocPrioritaire']."</td>";
		echo "<td align='center' name='MaxDeNdeFacture'>".$row['MaxDeNdeFacture']."</td>";
		echo "<td align='center' name='AssoComFr'>".$row['AssoComFr']."</td>";
		echo "</tr>\n";
	}
    echo "</tbody>";
	echo "</table>\n";
}

if( $tout_ok ) {
	echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan=6>Tout est OK</th></tr>\n";
	echo "</table>\n";
}


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
