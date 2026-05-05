<?php

// permet d'afficher une date passée en paramètre au format YYYY-MM-DD et éventuellement heure minute sec
// au format Mois (traduit en toutes lettres) Année
function affiche_date($date) 
{
	$janvier = 794; // code de janvier dans le dictionnaire
	$tab_date = explode(" ",$date);// si la date est formatée avec heure, minute, sec
	if(is_string (strstr($tab_date[0],"-")))
	{
		$tab_jour = explode("-",$tab_date[0]);
		$jour = Translate($janvier + $tab_jour[1] - 1);
		return $jour." ".$tab_jour[0];
	}
	else return "";
}


function transform_date($date){
	$tab_date=explode(" ",$date);
	if(is_string (strstr($tab_date[0],"-"))){
		$tab_jour=explode("-",$tab_date[0]);
		return $tab_jour[2]."-".$tab_jour[1]."-".$tab_jour[0];
	}
	if(is_string (strstr($tab_date[0],"/"))){
		$tab_jour=explode("/",$tab_date[0]);
		return $tab_jour[2]."-".$tab_jour[1]."-".$tab_jour[0];
	}
	else return "";
}

?>
