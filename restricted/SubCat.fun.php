<?php

include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/tabref.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");


function sousCatHasDescriptionTechnique($idsc){
	$req = "SELECT DescriptionTechnique FROM SousCat WHERE ID = ".$idsc.";";
	$res = mysql_load_balanced_query($req);
	$lig = mysql_fetch_assoc($res);
	return trim($lig['DescriptionTechnique'])!='';
}
?>
