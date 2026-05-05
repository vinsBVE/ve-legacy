<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 82_societe_depassement_abonnement 82 Dépassement d'abonnement
 *
 * - fichier : derive_societe_depassement_abonnement.php
 *  
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 82;
$tout_ok = true;
/*
1 ere requete
SELECT Annonceurs.RefFiche, 
Facture.NdeFacture, 
Facture.NbProd, 
Facture.DateFinAbon, 
Annonceurs.NbDeProd, 
Facture.DateDebAbon 
INTO Dépassement_table
FROM Annonceurs 
INNER JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
WHERE Facture.NdeFacture!=0 AND Facture.NbProd Is Not Null AND Facture.DateFinAbon>Date()+150 AND Facture.DateDebAbon<Date()-120

2ème requete
SELECT Annonceurs.AssoComFr, 
Annonceurs.NomSociete, 
Annonceurs.RefFiche, 
Facture.NdeFacture, 
Annonceurs.NbDeProd-Facture.NbProd AS Expr1
FROM Annonceurs 
INNER JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
WHERE Facture.NdeFacture!=0 AND Facture.NbProd Is Not Null AND Facture.DateFinAbon>Date()+150 AND Facture.DateDebAbon<Date()-120
Having Expr1>0
ORDER BY Expr1 DESC;
*/


/**
 * Les societes qui sont en depassement d'abonnement
 * et qui ne sont pas dans les 4 premiers mois du dernier abonnement
 * ni dans les 5 derniers mois de l'abonnement
 */
$requete_derive  = "SELECT Annonceurs.AssoComFr,";
$requete_derive .= " Annonceurs.NomSociete,";
$requete_derive .= " Annonceurs.RefFiche,";
$requete_derive .= " Facture.NdeFacture,";
$requete_derive .= " Facture.DateFinAbon as Fin,";
$requete_derive .= " Facture.DateDebAbon as Debut,";
$requete_derive .= " ADDDATE(Facture.DateDebAbon, INTERVAL 120 DAY) as DebPlus,";
$requete_derive .= " SUBDATE(Facture.DateFinAbon, INTERVAL 150 DAY) as FinMoins,";
$requete_derive .= " Facture.NbProd,";
$requete_derive .= " Annonceurs.NbDeProd,";
$requete_derive .= " Annonceurs.NbDeProd-Facture.NbProd AS Expr1";
$requete_derive .= " FROM Annonceurs";
$requete_derive .= " INNER JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche";
$requete_derive .= " WHERE Facture.NdeFacture!=0";

//pour prendre la derniere facture
$requete_derive .= " AND Facture.DateFacture = (SELECT max(F.DateFacture) FROM Facture F WHERE F.RefFiche = Facture.RefFiche )";
$requete_derive .= " AND (Facture.DateFinAbon = (SELECT max(F1.DateFinAbon) FROM Facture F1 WHERE F1.RefFiche = Facture.RefFiche ) OR Facture.DateFinAbon IS NULL)";

$requete_derive .= " AND Facture.NbProd Is Not Null";

//pour celles qui sont pas dans les 5 derniers mois ou dans les 4 premiers
//$requete_derive .= " Having Expr1>0 AND FinMoins > NOW() AND DebPlus < NOW()";
//Ticket 1727 : produits en ligne strictement supérieur à celui de la facture plus 2
$requete_derive .= " Having Expr1>2 AND FinMoins > NOW() AND DebPlus < NOW()";
$requete_derive .= " ORDER BY Expr1 DESC";

$r = mysql_load_balanced_query($requete_derive);


if (!$r) {
  
    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo '<tr><th colspan="6">Requête ECHOUÉE</th></tr>'."\n";

}elseif( @mysql_num_rows($r) ) {

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($r)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <thead>
        <tr>
        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Société</th>
        <th class=\"casesensitivetext sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Société</th>
        <th class=\"casesensitivetext sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">AssoComFr</th>
        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">N° facture</th>
        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Dépassement</th>
        <th cass=\"nosort\">&nbsp;</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td name="IdSoCiEtE">'.$d["RefFiche"].'</td>';
		echo '<td>'.$d["NomSociete"].'</td>';
		echo '<td>'.$d["AssoComFr"].'</td>';
		echo '<td>'.$d["NdeFacture"].'</td>';
		echo '<td>'.$d["Expr1"].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_soc('".$d['RefFiche']."','on');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
    }
    echo "</tbody>";

}else {
    
    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo "<tr><th colspan='5'>Tout est OK</th></tr>\n";

}

echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
