<?php
/*
 * Créé le 12 janv. 2009 par jeff
 * pour le ticket #3202 ajax.DerniereMAJContenu.php
 */
if(isset($_GET["idsoc"]) && isset($_GET["date"])){
	$sql="UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET DerniereMAJContenu='".$_GET["date"]."' WHERE RefFiche='".$_GET["idsoc"]."';";
	$result=mysql_load_balanced_query($sql);
	if($result){
		echo("");
	}
	else{
		echo("échec de la mise à jour, requète échouée");
	}
}
else{
	echo("échec de la mise à jour, paramètre manquant");
}
?>
