<?php

/** 
 * @addtotheme detection_derives detection des derives
 * Detection de derive: 69)	Société à abonné
 * 
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 69;

$requete_derive = "
	SELECT Annonceurs.RefFiche, Annonceurs.StatuCom, Facture.ReglePar, Annonceurs.PublicationWeb, Facture.NbProd, Annonceurs.NbDeProd
	FROM Annonceurs LEFT JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
	WHERE Annonceurs.StatuCom!='Abonné' AND Facture.NdeFacture!=0 AND Annonceurs.abandoncomOK=0 
	AND ( Facture.NonReabo='' Or Facture.NonReabo Is Null ) AND 
	(
		(
			Facture.NbProd!=0	AND DATE_FORMAT( Facture.DateFinAbon , '%Y%m%d')>DATE_FORMAT( Now() , '%Y%m%d' )
		) OR (
			Facture.NbProd=0 AND ( Facture.NbAfich='' OR Facture.NbAfich Is not Null )
		)
	) 
	Order By RefFiche ASC";
	
$req_access = "
	SELECT [Annonceurs].[RefFiche], [Annonceurs].[StatuCom], [Facture].[ReglePar], [Annonceurs].[PublicationWeb]
	FROM Annonceurs LEFT JOIN Facture ON [Annonceurs].[RefFiche] = [Facture].[RefFiche]
	WHERE [Annonceurs].[StatuCom]!='Abonné' AND [Facture].[NdeFacture]!=0 AND ( [Facture].[NonReabo]='' Or [Facture].[NonReabo] Is Null ) 
	AND [Annonceurs].[abandoncomOK]=0 AND 
	(
		[Facture].[NbProd]!=0 AND [Facture].[DateFinAbon]>Date()
	) OR (
		[Facture].[NbProd]=0 AND 
		( [Facture].[NbAfich]='' Or [Facture].[NbAfich] Is Not Null )
	) ";
$res = mysql_load_balanced_query($requete_derive);


$tout_ok = true;
echo "<table cellspacing='1' cellpadding='3'>\n";
if($res && mysql_num_rows($res)>0){
	echo "<tr><td colspan='6' align='center'><b>".mysql_num_rows($res)." résultats</b></td></tr>\n";
	echo "<tr>
				<th>IDSociete</th>
				<th>StatuCom</th>
				<th>Réglé Par</th>
				<th>Publication</th>
				<th>Facture.NbProd</th>
				<th>Annonceurs.NbDeProd</th>
		</tr>\n";


	$tout_ok = false;
	while($row = mysql_fetch_array($res)){
		echo "
			<tr>
				<td align='center' name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>".$row['StatuCom']."</td>
				<td>".$row['ReglePar']."</td>
				<td align='center'>".($row['PublicationWeb']==0?"No":"Yes")."</td>
				<td align='center'>".$row['NbProd']."</td>
				<td align='center'>".$row['NbDeProd']."</td>
			</tr>\n";
	}
}

if( $tout_ok ) {
	echo "<tr><th align='center' colspan='6'> &nbsp; Tout est OK &nbsp; </td></tr>\n";
}
echo "</table>\n";

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
