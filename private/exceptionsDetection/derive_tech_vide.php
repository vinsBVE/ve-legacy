<?php

/** 
 * Detection des derives: liste des fiches qui n'ont pas de technicien associé
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID= 30;
$tout_ok = true;

$requete_derive = "SELECT ID FROM Societe WHERE AssoTech = '' OR AssoTech IS NULL";
$res = mysql_load_balanced_query($requete_derive);

echo "<table cellspacing=1 cellpadding=3>\n";
if( $res && mysql_num_rows($res) ) {
	$tout_ok = false;
	echo "<tr><td>".mysql_num_rows($res)." Résultats</td></tr>\n";
	echo "<tr><th>ID Societe</th></tr>\n";
	while (list($idsociete) = mysql_fetch_array($res)) {
		echo "<tr><td name='IdSoCiEtE'>".$idsociete."</td></tr>\n";	
	}
}

if( $tout_ok ) {
	echo "<tr><th colspan=3>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
