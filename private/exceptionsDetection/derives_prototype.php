<?php

/** 
 * Detection de derive : prototype des automates
 * 
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

list( $requete_derive , $ListeChamps ) = AutoInfo( $ID );
$res = mysql_load_balanced_query($requete_derive);
$champs = explode(";",$ListeChamps);

$tout_ok = true;
echo "<table cellspacing='1' cellpadding='3'>\n";

if($res && mysql_num_rows($res)>0){
	$tout_ok = false;
	echo "<tr><td align='center' colspan='".count($ch)."'>".mysql_num_rows($res)." Résultats</td></tr>\n";
	echo "<tr>";
	foreach( $champs  as $ch ) {
		if( in_array( $ch , array("RefFiche","Annonceurs.RefFiche","Societe.ID") ) )
			$ch = 'IDSociété';
		echo '<th>'.$ch.'</th>';
	}
	echo "</tr>\n";
	while($row = mysql_fetch_assoc($res)){
		echo "<tr>";
		foreach( $champs  as $ch ) {
			echo '<td>'.$row[$ch].'</td>';
		}
		echo "</tr>\n";
	}
}
if( $tout_ok ) {
	echo "<tr><th align='center' colspan='6'>Tout est OK</td></tr>\n";
}
echo "</table>\n";

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
