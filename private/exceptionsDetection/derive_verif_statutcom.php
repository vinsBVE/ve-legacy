<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 106_verif_statutcom 106 Liste les statutcom à 0 (statut pas censé exister)
 * éventuellement les passe à 1 (Essai)
 *
 * - fichier : derive_verif_statutcom
 *
 */
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
// si y a un truc dans todo c'est l'appel ajax pour supprimer les erreurs
if (isset($todo)&&$todo=="modif"){
	$requete_suppr = "UPDATE Societe SET Societe.StatutCom=1 WHERE Societe.StatutCom=0;";
	$res=mysql_load_balanced_query($requete_suppr);
	$res=true;
	if($res){
		echo("1");
	}
	else{
		echo("0");
	}
}
else{
	$ID = 106;
    $countError = 0;
	$requete_derive = "SELECT Societe.ID, Societe.Nom, Societe.PWD, Societe.StatutCom FROM Societe WHERE Societe.StatutCom=0;";
	$res = mysql_load_balanced_query($requete_derive);
    $countError = mysql_num_rows($res);

    if ($res && $countError > 0) {
        echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";
        echo "<table class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\" id=\"matable106\">\n";

        echo "
            <thead>
            <tr>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable106'),1);return false;\">ID</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable106'),2);return false;\">Nom de la société</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('matable106'),3);return false;\">StatutCom</th>
            <th class=\"nosort\">Fiche Société</th>
            </tr>
            </thead>\n";

        echo "
            <tfoot>
            <tr>
            <th colspan=\"4\" align=\"right\">
            <input type=\"button\" name=\"submit_dtc\" onclick=\"ressoudre_106();\" value=\"Passer les StatutCom à 1\" style=\"margin-right:25px;\" />
            </th>
            </tr>
            </tfoot>\n";

        echo "<tbody>";
		while($row = mysql_fetch_assoc($res)) {
			$passmagique=makeW2aiSoc($row['PWD']);
			$lien_fiche_soc="https://".make_url_site($l,'admin')."/restricted/FicheSociete.php?s=".$row['ID']."&w=".$passmagique;
			echo ("<tr>\n");
			echo ("<td name='IdSoCiEtE'>&nbsp;".$row['ID']."</td><td>".$row['Nom']."</td><td>".$row['StatutCom']."</td><td><a href=\"".$lien_fiche_soc."\" onclick=\"window.open(this.href);return false;\">Aller à la fiche</a></td>");
			echo ("</tr>\n");
		}
        echo "</tbody>";

    }

	if (0 == $countError) {
        echo "<table cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\" id=\"matable106\">\n";
        echo "<tr><th colspan=\"4\">Tout est OK</th></tr>\n";
    }
	echo "</table>\n";
	include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
}
?>
