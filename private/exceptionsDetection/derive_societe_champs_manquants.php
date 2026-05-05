<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 71_societe_champs_manquants 71 
 * 
 * - fichier : derive_societe_champs_manquants.php
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 71;
$tout_ok = true;
$requete_derive = "
SELECT Annonceurs.RefFiche, Annonceurs.PWD, Annonceurs.NomSociete, Annonceurs.SiteWeb, Annonceurs.AssoFamille, Annonceurs.Nom4, Annonceurs.Email, Annonceurs.Language, Annonceurs.AssoComFr, Annonceurs.AssoTech, Annonceurs.RefPaysMM, Annonceurs.PublicationWeb
FROM Annonceurs
WHERE Annonceurs.PublicationWeb=-1 AND 
(
	Annonceurs.RefFiche Is Null OR Annonceurs.PWD Is Null OR Annonceurs.NomSociete Is Null OR Annonceurs.SiteWeb Is Null
	OR Annonceurs.AssoFamille Is Null OR Annonceurs.Nom4 Is Null OR Annonceurs.Email Is Null
	OR Annonceurs.Language Is Null OR Annonceurs.AssoComFr Is Null OR Annonceurs.AssoTech Is Null OR Annonceurs.RefPaysMM Is Null
)
 ";
$req_access = "
SELECT [Annonceurs].[RefFiche], [Annonceurs].[PWD], [Annonceurs].[NomSociete], [Annonceurs].[SiteWeb], [Annonceurs].[AssoFamille], [Annonceurs].[Nom4], [Annonceurs].[Email], [Annonceurs].[Language], [Annonceurs].[AssoComFr], [Annonceurs].[AssoTech], [Annonceurs].[RefPaysMM], [Annonceurs].[PublicationWeb]
FROM Annonceurs
WHERE [Annonceurs].[PublicationWeb]=-1 AND 
(
	[Annonceurs].[RefFiche] Is Null OR [Annonceurs].[PWD] Is Null OR [Annonceurs].[NomSociete] Is Null OR [Annonceurs].[SiteWeb] Is Null
	OR [Annonceurs].[AssoFamille] Is Null OR [Annonceurs].[Nom4] Is Null OR [Annonceurs].[Email] Is Null OR [Annonceurs].[Language] Is Null 
	OR [Annonceurs].[AssoComFr] Is Null OR [Annonceurs].[AssoTech] Is Null OR [Annonceurs].[RefPaysMM] Is Null
)
";
$res = mysql_load_balanced_query($requete_derive);

echo "<table cellspacing='1' cellpadding='3'>\n";

if($res && mysql_num_rows($res)>0){
	$tout_ok = false;
	echo "<tr><td colspan=2>".mysql_num_rows($res)." Résultats</td></tr>\n";
	echo "<tr>
				<th>IDSociete</th>
				<th>Champ(s) vide(s) ...</th>
			</tr>\n";
	while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>";
		foreach( $row as $k => $v ) {
			if(!$v && $k != "PublicationWeb") {
				echo $k.' &nbsp; ';
			}
		}
		echo "	</td>";
		echo "</tr>\n";
	}
}

if( $tout_ok ) {
	echo "<tr><th align='center' colspan='2'>Tout est OK</td></tr>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
