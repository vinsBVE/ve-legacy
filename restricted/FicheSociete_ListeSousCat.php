<?php

/**
* @theme Fiche Societe
* @theme recupere la liste des sous cat d'une cat;
*
* @param $id_cat : id de la cat
*
*/
header("Content-Type: text/html; charset=" . PROJECT_CHARSET);
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$langue_choisie = $_COOKIE["l"];

$sql = "SELECT SousCat.SubCat$langue_choisie,SousCat.ID FROM SousCat INNER JOIN LienCatSousCat ON SousCat.ID = LienCatSousCat.RefSousCat WHERE LienCatSousCat.RefCat='$id_cat' ORDER BY Ordre ASC ";
$res = mysql_load_balanced_cache_query($sql);

while(list($sous_cat,$ID_souscat) = mysql_fetch_array($res))
{
	$chaine_result .= htmlspecialchars($sous_cat, ENT_COMPAT, PROJECT_CHARSET)."!!".$ID_souscat.";;";
}

echo $chaine_result;
?>