<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 61_pb_mise_en_ligne_societe 61 Les statuts sur Access et en ligne diffèrent. Pb de mise à jour
 * @prérequis : SERVEUR_UNIQUE
 *
 * - fichier : derive_pb_mise_en_ligne_societe.php
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 61;
$tout_ok = true;

	$requete_derive = "
		SELECT Annonceurs.RefFiche, Annonceurs.PublicationWeb, Annonceurs.StatuCom, Societe.StatutCom, Annonceurs.StatuTech
		FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
		INNER JOIN Societe ON Annonceurs.RefFiche = Societe.ID
		WHERE Annonceurs.StatuCom not like '%---%' AND
		(
			Annonceurs.PublicationWeb=-1 AND
			(
				(
					Annonceurs.StatuCom='Essai' AND Societe.StatutCom!=1
				) OR (
					Annonceurs.StatuCom='Relance' AND Societe.StatutCom!=2
				) OR (
				Annonceurs.StatuCom='Abonné' AND Societe.StatutCom!='3'
				) OR (
					Annonceurs.StatuCom='Dégradé' AND Societe.StatutCom!=4
				) OR (
					Annonceurs.StatuCom='Abandon' AND Societe.StatutCom!=5
				) OR (
					Annonceurs.StatuCom='NonReabo' AND Societe.StatutCom!=6
				) OR (
					Annonceurs.StatuCom='NonPaiem' AND Societe.StatutCom!=7
				) OR (
					Annonceurs.StatuCom='Retiré' AND Societe.StatutCom!=8
				) OR (
					Annonceurs.StatuCom='EssaiDemo' AND Societe.StatutCom!=11
				) OR (
					Annonceurs.StatuCom='EssaiPayant' AND Societe.StatutCom!=12
				) OR (
					Annonceurs.StatuCom='DégradéDéfinitif' AND Societe.StatutCom!=9
				)
			)
		) OR (
			Annonceurs.PublicationWeb=0 AND
			(
				(
					Annonceurs.StatuCom='Essai' AND Societe.StatutCom!=-1
				) OR (
					Annonceurs.StatuCom='Relance' AND Societe.StatutCom!=-2
				) OR (
					Annonceurs.StatuCom='Abonné' AND Societe.StatutCom!=-3
				) OR (
					Annonceurs.StatuCom='Dégradé' AND Societe.StatutCom!=-4
				) OR (
					Annonceurs.StatuCom='Abandon' AND Societe.StatutCom!=-5
				) OR (
					Annonceurs.StatuCom='Relance' AND Societe.StatutCom!=-6
				) OR (
					Annonceurs.StatuCom='NonPaiem' AND Societe.StatutCom!=-7
				) OR (
					Annonceurs.StatuCom='Retiré' AND Societe.StatutCom!=-8
				) OR (
					Annonceurs.StatuCom='EssaiDemo' AND Societe.StatutCom!=-11
				) OR (
					Annonceurs.StatuCom='EssaiPayant' AND Societe.StatutCom!=-12
				) OR (
					Annonceurs.StatuCom='DégradéDéfinitif' AND Societe.StatutCom!=-9
				)
			)
		)
";

$requete_access = "
		SELECT [Annonceurs].[RefFiche], [Annonceurs].[PublicationWeb], [Annonceurs].[StatuCom], [Societe].[StatutCom], [Annonceurs].[StatuTech]
		FROM [Annonceurs]
		INNER JOIN [Societe] ON [Annonceurs].[RefFiche] = [Societe].ID
		WHERE [Annonceurs].[StatuCom] not like '%---%' AND
		(
			[Annonceurs].[PublicationWeb]=-1 AND
			(
				(
					[Annonceurs].[StatuCom]='Essai' AND [Societe].[StatutCom]!=1
				) OR (
					[Annonceurs].[StatuCom]='Relance' AND [Societe].[StatutCom]!=2
				) OR (
				[Annonceurs].[StatuCom]='Abonné' AND [Societe].[StatutCom]!='3'
				) OR (
					[Annonceurs].[StatuCom]='Dégradé' AND [Societe].[StatutCom]!=4
				) OR (
					[Annonceurs].[StatuCom]='Abandon' AND [Societe].[StatutCom]!=5
				) OR (
					[Annonceurs].[StatuCom]='NonReabo' AND [Societe].[StatutCom]!=6
				) OR (
					[Annonceurs].[StatuCom]='NonPaiem' AND [Societe].[StatutCom]!=7
				) OR (
					[Annonceurs].[StatuCom]='Retiré' AND [Societe].[StatutCom]!=8
				) OR (
					[Annonceurs].[StatuCom]='EssaiDemo' AND [Societe].[StatutCom]!=11
				) OR (
					[Annonceurs].[StatuCom]='EssaiPayant' AND [Societe].[StatutCom]!=12
				) OR (
					[Annonceurs].[StatuCom]='DégradéDéfinitif' AND [Societe].[StatutCom]!=9
				)
			)
		) OR (
			[Annonceurs].[PublicationWeb]=0 AND
			(
				(
					[Annonceurs].[StatuCom]='Essai' AND [Societe].[StatutCom]!=-1
				) OR (
					[Annonceurs].[StatuCom]='Relance' AND [Societe].[StatutCom]!=-2
				) OR (
					[Annonceurs].[StatuCom]='Abonné' AND [Societe].[StatutCom]!=-3
				) OR (
					[Annonceurs].[StatuCom]='Dégradé' AND [Societe].[StatutCom]!=-4
				) OR (
					[Annonceurs].[StatuCom]='Abandon' AND [Societe].[StatutCom]!=-5
				) OR (
					[Annonceurs].[StatuCom]='Relance' AND [Societe].[StatutCom]!=-6
				) OR (
					[Annonceurs].[StatuCom]='NonPaiem' AND [Societe].[StatutCom]!=-7
				) OR (
					[Annonceurs].[StatuCom]='Retiré' AND [Societe].[StatutCom]!=-8
				) OR (
					[Annonceurs].[StatuCom]='EssaiDemo' AND [Societe].[StatutCom]!=-11
				) OR (
					[Annonceurs].[StatuCom]='EssaiPayant' AND [Societe].[StatutCom]!=-12
				) OR (
					[Annonceurs].[StatuCom]='DégradéDéfinitif' AND [Societe].[StatutCom]!=-9
				)
			)
		)
";
	$res = mysql_load_balanced_query($requete_derive);

$NoteDebug->Calque();


if($res && mysql_num_rows($res)){
	$tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">On/Off</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Statut</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\"><u>Statut en ligne</u></th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Statut Tech</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Fiche Société/th>
        </tr>
        </thead>\n";

    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "<tr>";

		//echo "	<td><a href=\"https://".make_url_site($l,'admin')."/r/FicheSociete.php?s=".$row['RefFiche']."&w=".$w2ai."&droit=on\" target=\"_blank\"  name='IdSoCiEtE'>".$row['RefFiche']."</a></td>";
		echo "	<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";
		echo "	<td align='center'>".($row["PublicationWeb"]==-1?"ON":"OFF")."</td>\n";
		echo "	<td>".$row["StatuCom"]."</td>\n";
		if( isset($societe) ) {
			echo "	<td align='center'>".$societe[$row['RefFiche']]."</td>\n";
		}else {
			echo "	<td align='center'>".$row["StatutCom"]."</td>\n";
		}
		echo "	<td>".$row["StatuTech"]."</td>\n";
		$lien_fiche_soc="https://".make_url_site($l,'admin')."/restricted/FicheSociete.php?s=".$row['RefFiche']."&w=".$w2ai."&droit=on";
		echo "	<td><a href=\"".$lien_fiche_soc."\" onclick=\"window.open(this.href);return false;\">Aller à la fiche</a></td>\n";
		echo "</tr>\n";
		flush();
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan='6' align='center'>Tout est OK</th></tr>\n";
}
echo "</table>\n";
flush();


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";

$NoteDebug->Affiche();
?>
