<?php
/**
 * Table of broken links for Doc and Devis
 */

if(!isset($SITE_ID) && $argv[1]){
	$SITE_ID = $argv[1];
}
if(!isset($SITE_NAME) && $argv[2]){
	$SITE_NAME = $argv[2];
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}


function buildTheSamePrenomAndNomTable(){
	global $langues, $SITE_ID, $SITE_LABEL, $SITE_NAME, $l;

	//GROUP_CONCAT(PrenomTable.TypeFormulaire) as listeType,
	$requestLinkQuery = "
		select
			distinct PrenomTable.IDSociete,
			GROUP_CONCAT(PrenomTable.TypeFormulaire) as listeType,
			PrenomTable.urlFormulaire,
			PrenomTable.NomChampClient NomChampClientPrenom,
			NomTable.NomChampClient NomChampClientNom
		FROM 
			(SELECT 
				FCL.urlFormulaire,
				AF.TypeFormulaire,
				C.NomChampClient, 
				S.ID as IDSociete,  
				C.NomChampVE 
			FROM 
				FormulaireClientLiaison FCL
				INNER JOIN Societe S ON FCL.IDSociete = S.ID
				INNER JOIN AssoFormulaireClientType AF ON FCL.ID = AF.RefFormulaire
				LEFT JOIN AssoFormulaireClientTypeChamp AC ON AF.ID = AC.RefAssoFormClient 
				LEFT JOIN FormulaireClientLiaisonChamp C ON AC.RefChamp = C.ID 
			WHERE  
				NomChampVE='Prenom' AND C.SensAssociationVeClient='in') PrenomTable
		INNER JOIN 
			(SELECT 
				C.NomChampClient,
				AF.TypeFormulaire,				
				S.ID as IDSociete,  
				C.NomChampVE 
			FROM 
				FormulaireClientLiaison FCL
				INNER JOIN Societe S ON FCL.IDSociete = S.ID
				INNER JOIN AssoFormulaireClientType AF ON FCL.ID = AF.RefFormulaire
				LEFT JOIN AssoFormulaireClientTypeChamp AC ON AF.ID = AC.RefAssoFormClient 
				LEFT JOIN FormulaireClientLiaisonChamp C ON AC.RefChamp = C.ID 
			WHERE  
				NomChampVE='Nom' AND C.SensAssociationVeClient='in') NomTable
		on PrenomTable.IDSociete=NomTable.IDSociete 
		WHERE 
		(PrenomTable.NomChampClient!='' AND NomTable.NomChampClient!='') 
		AND
		PrenomTable.NomChampClient=NomTable.NomChampClient
		AND
		PrenomTable.TypeFormulaire=NomTable.TypeFormulaire
		group by PrenomTable.IDSociete
		order by PrenomTable.IDSociete";

	$requestLinkResult = mysql_load_balanced_query($requestLinkQuery);


	echo "<table class='brokenLinksResult'>";
	echo "<tr class='titleRow'><th>ID Societe</th><th>urlFormulaire</th><th>TypeFormulaire</th><th>Prenom = Nom</th></tr>";
	while ($rowResult = mysql_fetch_assoc($requestLinkResult)) {
		
		$types = explode(",", $rowResult['listeType']);
		echo "<tr>";
		echo "<td align='center'>".$rowResult['IDSociete']."</td>";
		echo "<td><a href='".$rowResult['urlFormulaire']."'>".$rowResult['urlFormulaire']."</a></td>";
		echo "<td>";
		foreach($types as $t) {
			$url = "https://".make_url_site($l,$SITE_NAME)."/restricted/lienVEFormClient.php?typeFormulaireEntree=".$t."&idSociete=".$rowResult['IDSociete'];
			echo "<div><a href='".$url."'>".$t."</a></div>";
		}
		echo "</td>";
		echo "<td>".$rowResult['NomChampClientPrenom']."</td>";
		echo "</tr>";
	
	}
	echo "</table>";
}