<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 68_stat_access_a_jour
 *
 * - fichier : derive_stat_access_a_jour.php
 * 
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 68;

$requete_derive = "
	SELECT RefFiche, DateInfoSocieteMAJ AS Expr1
	FROM Annonceurs
	WHERE Annonceurs.PublicationWeb=-1 AND 
	(
		DATE_FORMAT( DateInfoSocieteMAJ, '%Y-%m-%d' ) != DATE_FORMAT( NOW() , '%Y-%m-%d' ) 
		or 
		( NbDeProd is null And NbDeProd=0 )
	)
	";
$req_access = "	SELECT DateValue([DateInfoSocieteMAJ]) AS Expr1
	FROM Annonceurs
	WHERE (DateValue([DateInfoSocieteMAJ])<>Date() And [Annonceurs].[PublicationWeb]=-1 ";
$res = mysql_load_balanced_query($requete_derive);


$tout_ok = true;
echo "<table cellspacing='1' cellpadding='3'>\n";

if($res && mysql_num_rows($res)>0){
	$tout_ok = false;
	echo "<tr><td align='center' colspan='2'>".mysql_num_rows($res)." Résultats</td></tr>\n";
	echo "<tr>
				<th>IDSociete</th>
				<th>Date MAJ</th>
			</tr>\n";

	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td align='center' name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>".$row['Expr1']."</td>
			</tr>\n";
	}
}

if( $tout_ok ) {
	echo "<tr><th align='center' colspan='2'>Tout est OK</td></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
