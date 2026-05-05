<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 98_maj_champ_com_vide_actionco 98 Requete MAJ du champ commercial vide dans ActionCo
 *
 * - fichier : derive_maj_champ_com_vide_actionco.php
 *
 * - commentaire :
 * Requete de mise à jour du champ commercial dans la table action co.
 * On le met à jour par le champ AssocomFr
 *
 * - sql :
 *  UPDATE `Action co` AS AC
 *  INNER JOIN Annonceurs AS A ON AC.RefFiche = A.RefFiche
 *  SET AC.IdentifCom = A.AssoComFr
 *  WHERE AC.IdentifCom IS NULL;
 *
 * .
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 98;
$countError = 0;

$requete_derive = "".
    "
    UPDATE `Action co` AS AC
    INNER JOIN Annonceurs AS A ON AC.RefFiche = A.RefFiche
    SET AC.IdentifCom = A.AssoComFr
    WHERE AC.IdentifCom IS NULL;
    ";

$res = mysql_load_balanced_query($requete_derive);

echo "<table cellspacing=1 cellpadding=3>\n";


//if ( $res && mysql_num_rows($res)>0 ) {
if ( $res ) {
    $countError = mysql_affected_rows();
}


if (0 == $countError) {
	echo "<tr><th>Tout est OK</th></tr>\n";
}
else {
    echo "<tr>";
    echo "<th>Nombre de ligne affectées dans Action co</th>";
    echo "</tr>";
    echo "<tr>";
    echo "<td>{$countError}</td>";
    echo "</tr>";

}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
