<?php

/**
 * @addtotheme detection_derives detection des derives
 *
 * These ads must be online
 *
 * - fichier : derive_fiche_online.php
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 96;
$countError = 0;

$requete_derive = "
SELECT	Annonceurs.RefFiche,
		Annonceurs.NomSociete,
		Annonceurs.StatuTech,
		Annonceurs.StatuCom,
		Annonceurs.PublicationWeb,
		Annonceurs.abandoncomOK
FROM Annonceurs
WHERE 	(
				Annonceurs.StatuCom LIKE 'Essai'
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
		)
		OR(
				Annonceurs.StatuCom LIKE 'EssaiPayant'
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
		)
		OR(
				Annonceurs.StatuTech NOT LIKE 'En créa-client'
			AND Annonceurs.StatuCom LIKE 'Abonné'
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
			AND Annonceurs.StatuTech NOT LIKE 'A outsourcer'
		)
		OR(
				Annonceurs.StatuCom LIKE 'Dégradé'
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
		)
		OR(
				Annonceurs.StatuCom LIKE 'NonRéabo'
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
		)
		OR(
				Annonceurs.StatuTech LIKE '------'
			AND (
					Annonceurs.StatuCom NOT LIKE 'Abandon'
				AND Annonceurs.StatuCom NOT LIKE 'Retiré'
				AND Annonceurs.StatuCom LIKE 'NonPaiement'
			)
			AND Annonceurs.PublicationWeb=0
			AND Annonceurs.abandoncomOK=0
		)
ORDER BY Annonceurs.StatuTech;
";
$req_access = "
	SELECT
		Annonceurs.RefFiche,
		Annonceurs.NomSociete,
		Annonceurs.StatuTech,
		Annonceurs.StatuCom,
		Annonceurs.PublicationWeb AS ['Doit être on'],
		Annonceurs.abandoncomOK
	FROM Annonceurs
	WHERE
		(
			((Annonceurs.StatuCom)='Essai')
			AND ((Annonceurs.PublicationWeb)=0)
			AND ((Annonceurs.abandoncomOK)=0)
		) OR (
			((Annonceurs.StatuCom)='EssaiPayant')
			AND ((Annonceurs.PublicationWeb)=0)
			AND ((Annonceurs.abandoncomOK)=0)
		) OR (
			((Annonceurs.StatuCom)='Abonné')
			AND	((Annonceurs.StatuTech)<>'En créa-client')
			AND ((Annonceurs.StatuTech)<>'A outsourcer')
			AND ((Annonceurs.abandoncomOK)=0)
			AND ((Annonceurs.PublicationWeb)=0)

		) OR (
			((Annonceurs.StatuCom)='Dégradé')
			AND ((Annonceurs.PublicationWeb)=0)
			AND ((Annonceurs.abandoncomOK)=0)
		) OR (
			((Annonceurs.StatuCom)='NonRéabo')
			AND ((Annonceurs.PublicationWeb)=0)
			AND ((Annonceurs.abandoncomOK)=0)
		) OR (
			((Annonceurs.StatuTech)='------')
			AND ((Annonceurs.StatuCom)<>'Abandon'
			AND (Annonceurs.StatuCom)<>'Retiré'
			AND (Annonceurs.StatuCom)='NonPaiement')
			AND ((Annonceurs.PublicationWeb)=0)
			AND ((Annonceurs.abandoncomOK)=0)
		)
	ORDER BY Annonceurs.StatuTech;
";
$res = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($res);

if ($res && $countError > 0) {
    echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
            <thead>
            <tr>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">NomSociete</th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">StatuTech</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">StatuCom</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">PublicationWeb</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">abandoncomOK</th>
				<th class=\"nosort\">&nbsp;</th>
            </tr>
            </thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td name='IdSoCiEtE'>".$row['RefFiche']."</td>
                <td align='center'>".$row['NomSociete']."</td>
				<td>".$row['StatuTech']."</td>
				<td>".$row['StatuCom']."</td>
				<td>".$row['PublicationWeb']."</td>
				<td>".$row['abandoncomOK']."</td>
				<td><input type='button' onClick='go_to_soc(".$row['RefFiche'].",\"on\")' value='GO'></td>
			</tr>\n";
	}
    echo "</tbody>";
}

if (0 == $countError) {
    echo "<table cellspacing='1' cellpadding='3'>\n";
	echo "<tr><th align='center' colspan='6'>Tout est OK</td></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
