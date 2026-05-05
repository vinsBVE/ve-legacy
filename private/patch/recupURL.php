<?php
/*
 * Script used to get data back from the logActionAnnonceur table to the Annonceurs table (due to a bug, data was not saved in Annonceurs)
 */

switch($_GET['type']) {
	case 'News':
		$typeElementModifie="PUB";
		$columnToUpdate="URLNews";
	break;
	case 'Salon':
		$typeElementModifie="SALON";
		$columnToUpdate="URLSalon";
	break;
}
 
$sql = "
	SELECT
		IDSociete
	FROM
		LogActionAnnonceur
	WHERE
		TypeModif = 'URL'
		AND TypeElementModifie = '".$typeElementModifie."'
	GROUP BY IDSociete
";
$res = mysql_load_balanced_query($sql);
if($res===false) { echo("ERREUR SQL: ".mysql_error()); }
while($row = mysql_fetch_array($res)) {
	echo("--------".$row['IDSociete']."<br/>");
	$sql2 = "
		SELECT
			Detail,
			DateAction,
			Heure,
			TypeElementModifie
			
		FROM
			LogActionAnnonceur
		WHERE
			TypeModif = 'URL'
			AND IDSociete = '".$row['IDSociete']."' 
			AND TypeElementModifie = '".$typeElementModifie."'
		ORDER BY DateAction DESC, Heure DESC
		LIMIT 1
	";
	$res2 = mysql_load_balanced_query($sql2);
	if($res2===false) { echo("ERREUR SQL: ".mysql_error()); }
	while($row2 = mysql_fetch_array($res2)) {
		echo($row2['DateAction']." - ".$row2['Heure']." - ".$row2['TypeElementModifie']." - ".$row2['Detail']."<br/>");
		
		$toSplit = $row2['Detail'];
		$tabSplitted = explode('Modification d\'URL: ',$toSplit);
		echo($tabSplitted[1]."<br/>");
		
		
		
		$sql3 = "
			UPDATE
				Annonceurs
			SET
				".$columnToUpdate." = '".$tabSplitted[1]."'
			WHERE
				RefFiche='".$row['IDSociete']."'
		";
		$res3 = mysql_load_balanced_query($sql3);
		if($res3===false) { echo("ERREUR SQL: ".mysql_error()); }
		echo("UPDATE effectué ".$row['IDSociete']."<br/>");
	}
}



?>
