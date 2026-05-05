<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 70_produit_aucun_en_ligne 70 Nombre de produits en ligne nul
 *
 * - fichier : derive_produit_aucun_en_ligne.php
 * - commentaire :  
 * Detecte des fiches On-line sans produits
 * A effectuer le matin pour eviter de faux resultats.
 *      - Cette requête regarde le nombre de produits affiché sur Access 
 *      - chiffre calculé 1 fois par jour.
 *      - Les fiches créées et mis en ligne  le jour de la verification sortiront dans cette requête 
 *      - les ignorer mais vérifier qu'elles ne sortent pas le lendemain.
 * Pour des fiches on line sans produits
 *      - Mettre la fiche offline et verifier ses statuts Tech et Com.
 *      .
 *  - sql :
 *	
 *	SELECT Annonceurs.RefFiche, Annonceurs.NbDeProd, Annonceurs.PublicationWeb, 
 *	Annonceurs.StatuCom, Annonceurs.AssoComFr
 *	FROM Annonceurs
 *	WHERE Annonceurs.NbDeProd=0 AND Annonceurs.PublicationWeb=-1;
 *
 *  .
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 70;
$tout_ok = true;

$requete_derive = "
	SELECT Annonceurs.RefFiche, Annonceurs.NbDeProd, Annonceurs.PublicationWeb, Annonceurs.StatuCom, Annonceurs.AssoComFr
	FROM Annonceurs
	WHERE Annonceurs.NbDeProd=0 AND Annonceurs.PublicationWeb=-1;
 ";
$req_access = "
	SELECT [Annonceurs].[RefFiche], [Annonceurs].[NbDeProd], [Annonceurs].[PublicationWeb], [Annonceurs].[StatuCom], [Annonceurs].[AssoComFr]
	FROM Annonceurs
	WHERE [Annonceurs].[NbDeProd]=0 AND [Annonceurs].[PublicationWeb]=-1;
	";
$res = mysql_load_balanced_query($requete_derive);


if($res && mysql_num_rows($res)>0){
    $tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <thead>
        <tr>
        <th>IDSociete</th>
        <th>NbDeProd</th>
        <th>Publication</th>
        <th>StatuCom</th>
        <th>Asso Com Fr</th>
        </tr>
        </thead>\n";

    echo "<tbody>";
    while($row = mysql_fetch_assoc($res)){
		echo "
			<tr>
				<td name='IdSoCiEtE'>".$row['RefFiche']."</td>
				<td>".$row['NbDeProd']."</td>
				<td>".($row['PublicationWeb']==0?"No":"Yes")."</td>
				<td>".$row['StatuCom']."</td>
				<td>".$row['AssoComFr']."</td>
			</tr>\n";
    }
    echo "</tbody>";

}else {
    
    echo "<table cellspacing='1' cellpadding='3'>\n";
    echo "<tr><th align='center' colspan='5'>Tout est OK</td></tr>\n";

}
echo "</table>\n";

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
