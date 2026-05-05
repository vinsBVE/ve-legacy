<?php
if($action=='insereActionCo'){
	$listeId = explode(',', $chaineId);
	foreach($listeId as $id){
		$req = "SELECT AssoComFr, AssoTech FROM Annonceurs WHERE RefFiche = '".$id."';";
		$res = mysql_load_balanced_query($req);
		if($res){
			$lig = mysql_fetch_assoc($res);
			$reqMAJ = "
			INSERT INTO `Action co` 
			SET RefFiche = ".$id.",
				IdentifCom='".$lig['AssoComFr']."', 
				DateActionCo='".(date('Y-m-d').' 00:00:00')."', 
				Titre='Ligne Co fermée ?',
				Comentaires='".$lig['AssoTech']." ".date('Y-m-d')." Ligne Co fermée ?';";
			mysql_load_balanced_query($reqMAJ);
		}
		else{
			echo 'Probleme avec la requete de selection sur la société "'.$id.'".';
		}
	}
}
?>
