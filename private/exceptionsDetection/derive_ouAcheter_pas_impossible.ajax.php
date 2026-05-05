<?php
if($action=='videServiceImpossible'){
	$listeId = explode(',', $chaineId);
	foreach($listeId as $id){
		$req = "UPDATE Annonceurs SET ServiceImpossibleOuAcheter = null WHERE RefFiche = $id";
		$res = mysql_load_balanced_query($req);
	}
}
?>