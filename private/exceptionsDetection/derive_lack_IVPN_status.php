<?php
/**
 * @addtotheme detection_derive detection of exceptions
 * Exception 168
 *
 * TITLE :
 * Lack IVPN Status
 *
 * COMMENT :
 * Request of MAJ
 * Transform empty "Statuts IVPN" to N
 * All customer records that may go online, must have a status IVPN
 *
 * ACCESS REQUEST (SQL QUERY):
 * UPDATE Annonceurs
 * SET Annonceurs.SocPrioritaire = "N"
 * WHERE (
 * 			((Annonceurs.SocPrioritaire)="" Or (Annonceurs.SocPrioritaire) Is Null)
 * 			AND ((Annonceurs.StatuCom)<>"Abandon")
 * 			AND ((Annonceurs.StatuTech)<>"Pas à faire")
 * 		 );
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 168;
$tout_ok = true;

$requete_derive = '
	UPDATE ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
	SET Annonceurs.SocPrioritaire = \'N\'
	WHERE (
			((Annonceurs.SocPrioritaire)=\'\' Or (Annonceurs.SocPrioritaire) Is Null)
			AND ((Annonceurs.StatuCom)<>\'Abandon\')
			AND ((Annonceurs.StatuTech)<>\'Pas à faire\')
	);';

$res = mysql_load_balanced_query($requete_derive);

echo "<table cellspacing=1 cellpadding=3>\n";

if ( $res ) {
    $nb = mysql_affected_rows($res);
    if( $nb > 0 ) {
        $tout_ok=false;
    }
}


if( $tout_ok ) {
	echo '
		<tr>
			<th>Tout est OK</th>
		</tr>';
}
else {
    echo '
    	<tr>
    		<th>Nombre d\'enregistrements affectés : </th>
    	</tr>
    	<tr>
    		<td>$nb</td>
    	</tr>';
}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
