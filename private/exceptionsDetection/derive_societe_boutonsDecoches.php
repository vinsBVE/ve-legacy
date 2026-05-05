<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 85_societe_boutonsDecoches
 *
 * - fichier : derive_societe_boutonsDecoches.php
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 85;
$tout_ok = true;

$requete_derive = "SELECT Societe.ID, \n"
                 ."   Societe.Nom, \n"
                 ."   Annonceurs.StatuCom, \n"
                 ."   Annonceurs.AssoComFr \n"
                 ."FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs \n"
                 ."INNER JOIN ".$SITE_ID.".Societe ON Annonceurs.RefFiche = Societe.ID \n"
                 ."WHERE Annonceurs.StatuCom not in ('DégradéDéfinitif','Dégradé') AND Annonceurs.PublicationWeb=-1 \n"
                 ."ORDER BY Annonceurs.AssoComFr \n";
$r = mysql_load_balanced_query($requete_derive);

echo '<table cellspacing="1" cellpadding="3">'."\n";
if(!$r) {
    echo '<tr><th colspan="5">Requête ECHOUÉE</th></tr>'."\n";
}elseif( @mysql_num_rows($r) ) {
	echo '<tr><th colspan="5">'.mysql_num_rows($r).' Résultats</th></tr>'."\n";
	echo '<tr><th>ID Société</th><th>Société</th><th>StatuCom</th><th>AssoComFr</th><th>&nbsp;</th></tr>'."\n";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td name="IdSoCiEtE">'.$d["ID"].'</td>';
		echo '<td>'.$d["Nom"].'</td>';
		echo '<td>'.$d["StatuCom"].'</td>';
		echo '<td>'.$d["AssoComFr"].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_soc('".$d['ID']."','on');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
	}
}else {
	echo "<tr><th colspan='5'>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
