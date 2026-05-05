<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 50_commercial_fiche_ferme 50 le commercial de la fiche est entièrement fermé
 *
 * - fichier : derive_commercial_fiche_ferme.php
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 50;

$requete_derive = "SELECT DISTINCT(Annonceurs.RefFiche), Annonceurs.NomSociete, 
          Annonceurs.NbDeDemande, Annonceurs.abandoncomOK,
		  Annonceurs.StatuCom, Annonceurs.AssoComFr, Annonceurs.StatuTech
		  FROM Annonceurs
		  LEFT JOIN `Action co` ON ( Annonceurs.RefFiche = `Action co`.RefFiche AND `Action co`.Validation=0 )
		  LEFT JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
		  WHERE Annonceurs.abandoncomOK=0 AND `Action co`.RefFiche IS NULL
		  AND Annonceurs.StatuCom not in ('Abandon','DégradéDéfinitif','---','EssaiDefinitif') AND Annonceurs.PublicationWeb=-1
			AND 
			(
				( 
					Annonceurs.StatuCom='Abonné' And Facture.DateFA IS NULL
				) OR (
					Annonceurs.StatuCom!='Abonné'
				)
			)
		  ORDER BY Annonceurs.RefFiche, Annonceurs.StatuCom";

// Cette requete pourrie (ci-dessous) avec des conditons en double (et certainement d'autres horreurs je vois pas bien j'ai les yeux qui piquent...) à été généré par (et est compatible avec ) l'assistant access. condition sine qua non pour que le dev soit validé.... 
$requete_access = "".
    "
SELECT DISTINCT (Annonceurs.RefFiche) AS Expr1, 
Annonceurs.NomSociete, Annonceurs.NbDeDemande, 
Annonceurs.abandoncomOK, Annonceurs.StatuCom, 
Annonceurs.AssoComFr, Annonceurs.StatuTech
FROM Annonceurs LEFT JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
WHERE (((Annonceurs.abandoncomOK)=0) AND ((Annonceurs.StatuCom)='Abonné' AND (Annonceurs.StatuCom) NOT IN ('Abandon','DégradéDéfinitif','---','EssaiDefinitif')) AND ((Annonceurs.RefFiche) NOT IN (SELECT [Action co].RefFiche FROM [Action co] WHERE [Action co].Validation=0)) AND ((Facture.DateFA) IS NULL) AND ((Annonceurs.PublicationWeb)=-1)) OR (((Annonceurs.abandoncomOK)=0) AND ((Annonceurs.StatuCom)<>'Abonné' AND (Annonceurs.StatuCom) NOT IN ('Abandon','DégradéDéfinitif','---','EssaiDefinitif')) AND ((Annonceurs.RefFiche) NOT IN (SELECT [Action co].RefFiche FROM [Action co] WHERE [Action co].Validation=0)) AND ((Annonceurs.PublicationWeb)=-1))
ORDER BY Annonceurs.RefFiche, Annonceurs.StatuCom;
";

$res = mysql_load_balanced_query($requete_derive);
if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    
    echo "
        <thead>
        <tr>
        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Nom Annonceur</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "<tr>";
		echo "<td name='IdSoCiEtE'>".$row['RefFiche']."</td>";
		echo "<td>".$row['NomSociete']."</td>";
		echo "</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan=2>Tout est OK</td></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
