<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 88_visiteur_existenceTestNewsLetter 88 Vérif envoi newsletter DI à Tino
 * 
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 88;
$tout_ok = true;

$requete_derive = "SELECT Visiteur.ID, Visiteur.Nom, Prenom, Email \n"
                 ."FROM Visiteur \n"
                 ."WHERE Visiteur.ID=5 \n"; //13189
$r = mysql_load_balanced_query($requete_derive);

if(!$r) {

    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo '<tr><th colspan="5">Requête ECHOUÉE</th></tr>'."\n";

}elseif( @mysql_num_rows($r) ) {
    
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($r)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDV</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Infos</th>
        <th class=\"nosort\">&nbsp;</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td>'.$d["ID"].'</td>';
		echo '<td>'.$d["Nom"]." ".$d['Prenom'].'<br />'.$d["Email"].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_visiteur('".$d['ID']."');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
    }
    echo "</tbody>";

}else {

    echo '<table cellspacing="1" cellpadding="3">'."\n";
    echo "<tr><th colspan='5'>Aucun Résultat ...</th></tr>\n";

}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
