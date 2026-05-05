<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 66_67__statut_fiche_offline
 *
 * - fichier : derive_statut_fiche_offline.php
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = isset($online)?67:66;
$countError = 0;

if( !isset($online) ) {

    $requete_derive = "
        SELECT
            Annonceurs.RefFiche,
            Annonceurs.StatuTech,
            Annonceurs.StatuCom,
            Annonceurs.PublicationWeb
        FROM
            Annonceurs
        WHERE
        (
            Annonceurs.StatuTech='Interessant'
            AND
            Annonceurs.StatuCom!='---'
        )
        OR
        (
            Annonceurs.StatuTech='Faire + tard'
            AND
            Annonceurs.StatuCom!='---'
        )
        OR
        (
            Annonceurs.StatuTech='Faire ++ tard'
            AND
            Annonceurs.StatuCom!='---'
        )
        OR
        (
            Annonceurs.StatuTech='A définir'
            AND
            Annonceurs.StatuCom!='---'
        )
        OR
        (
            Annonceurs.StatuTech='A mettre en ligne'
            AND
            Annonceurs.StatuCom!='---'
        )
        OR
        (
            Annonceurs.StatuCom='Retiré'
            AND
            Annonceurs.PublicationWeb=-1
        )
        OR
        (
            Annonceurs.StatuCom='NonPaiement'
            AND
            Annonceurs.PublicationWeb=-1
        )
        OR
        (
            Annonceurs.StatuTech='Pas à faire'
            AND
            (
                Annonceurs.StatuCom!='---'
                And
                Annonceurs.StatuCom!='Abandon'
            )
        )
        OR
        (
            Annonceurs.StatuTech='En créa'
            AND
            (
                Annonceurs.StatuCom!='---'
                And
                Annonceurs.StatuCom!='Abonné'
            )
        )
        ORDER BY Annonceurs.StatuTech
    ";

/*	$req_access = "
		SELECT [Annonceurs].[RefFiche], [Annonceurs].[NomSociete], [Annonceurs].[StatuTech], [Annonceurs].[StatuCom], [Annonceurs].[PublicationWeb]
		FROM Annonceurs
		WHERE [Annonceurs].[PublicationWeb]=Yes AND [Annonceurs].[StatuCom]<>'---'
		AND [Annonceurs].[StatuTech] in ('Interessant','Faire + tard','Faire ++ tard','En créa','A définir','Pas à faire','A mettre en ligne','Retiré','NonPaiement')
		ORDER BY [Annonceurs].[RefFiche], [Annonceurs].[StatuTech] ";
*/
    $req_access = "
       SELECT [Annonceurs].[RefFiche], [Annonceurs].[StatuTech], [Annonceurs].[StatuCom], [Annonceurs].[PublicationWeb] AS ['Doit être off']
        FROM Annonceurs
        WHERE ((([Annonceurs].[StatuTech])='Interessant') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuTech])='Faire   tard') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuTech])='Faire    tard') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuTech])='En créa') And (([Annonceurs].[StatuCom])<>'---' And ([Annonceurs].[StatuCom])<>'Abonné')) Or ((([Annonceurs].[StatuTech])='A définir') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuTech])='Pas à faire') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuTech])='A mettre en ligne') And (([Annonceurs].[StatuCom])<>'---')) Or ((([Annonceurs].[StatuCom])='Retiré') And (([Annonceurs].[PublicationWeb])=-1)) Or ((([Annonceurs].[StatuCom])='NonPaiement') And (([Annonceurs].[PublicationWeb])=-1))
        ORDER BY [Annonceurs].[StatuTech];

    ";
	}else {
		$requete_derive = "
		SELECT RefFiche, NomSociete, StatuTech, StatuCom, PublicationWeb,abandoncomOK
		FROM Annonceurs
		WHERE PublicationWeb=0 And abandoncomOK=0 And StatuTech!='En Créa' And
		(
			StatuCom in ('Essai','EssaiPayant','Abonné','Dégradé','NonRéabo')
			Or
			( StatuTech='------' And StatuCom not in ('Abandon','Retiré','NonPaiement') )
		)
		ORDER BY StatuCom, StatuTech ";
	$req_access = "
		SELECT [Annonceurs].[RefFiche], [Annonceurs].[NomSociete], [Annonceurs].[StatuTech], [Annonceurs].[StatuCom], [Annonceurs].[PublicationWeb], [Annonceurs].[abandoncomOK]
		FROM Annonceurs
		WHERE [Annonceurs].[PublicationWeb]=No  AND [Annonceurs].[abandoncomOK]=No AND [Annonceurs].[StatuTech] <> 'En créa' AND
		(
			[Annonceurs].[StatuCom] in ('Essai','EssaiPayant','Abonné','Dégradé','NonRéabo')
			Or
			( [Annonceurs].[StatuTech]='------' And StatuCom not in ('Abandon','Retiré','NonPaiement')  )
		)
		ORDER BY [Annonceurs].[StatuCom],[Annonceurs].[StatuTech];	";
	}

$res = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($res);

if ($res && $countError > 0) {
    echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <thead>
        <tr>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Societe</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">StatuTech</th>
			<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">StatuCom</th>
    		<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Online</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>".$row['NomSociete']."</td>
				<td>".$row['StatuTech']."</td>
				<td>".$row['StatuCom']."</td>
				<td>".($row['PublicationWeb']=='0'?'OFF':'ON')."</td>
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
