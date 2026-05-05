<?php
/**
 * @addtotheme detection_derive detection of exceptions
 * Exception 169
 *
 * TITLE :
 * No StatuCom
 *
 * COMMENT :
 * Request of MAJ
 * Set StatuCom for customer that has StatuTech :
 * "A outsourcer", "A mettre en ligne" or "Intéressant"
 * and has no StatuCom
 *
 * ACCESS REQUEST (SQL QUERY):
 * 	UPDATE Annonceurs
 * 	SET Annonceurs.StatuCom = '---'
 * 	WHERE
 * 		(((Annonceurs.StatuCom)='' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)='A outsourcer'))
 * 		OR (((Annonceurs.StatuCom)='' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)='A mettre en ligne'))
 * 		OR (((Annonceurs.StatuCom)='' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)='Intéressant'));
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 169;
$countError = 0;

$requete_derive = '
	UPDATE ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
	SET Annonceurs.StatuCom = \'---\'
	WHERE
		(((Annonceurs.StatuCom)=\'\' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)=\'A outsourcer\'))
		OR (((Annonceurs.StatuCom)=\'\' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)=\'A mettre en ligne\'))
		OR (((Annonceurs.StatuCom)=\'\' Or (Annonceurs.StatuCom) Is Null) AND ((Annonceurs.StatuTech)=\'Intéressant\'));';

$res = mysql_load_balanced_query($requete_derive);

echo "<table cellspacing=1 cellpadding=3>\n";

if ( $res ) {
    $countError = mysql_affected_rows();
}


if (0 == $countError) {
	echo '
		<tr>
			<th>Tout est OK</th>
		</tr>';
} else {
    echo '
    	<tr>
    		<th>Nombre d\'enregistrements affectés : </th>
    	</tr>
    	<tr>
    		<td>'.$countError.'</td>
    	</tr>';
}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
