<?php

/**
* @theme Fiche Societe
* Tri des produits par ordre passé en parametre
* @param $s = id de la société sur laquelle on applique le nouvel ordre
* @param $droit = type d'utilisateur demandant le tri (pour connaitre la table a modifier
* @param $ordre = type d'ordre (alpha, longueur...)
*
*/
$langue_choisie = $_COOKIE["l"];

include "/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php";
include "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_DroitDI.php";
include "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_TabLangues.php";

//recupere les produits en tenant compte des modifications dans l'ordre demande et modifie le champ ordre
$sql = "SELECT p.ID
		FROM Produit p
		LEFT JOIN ModifProduitStand mps on p.ID = mps.ID
		WHERE p.RefSociete = '".$s."'
		  AND (mps.deleted IS NULL
				OR	mps.scenarioId IS NULL
				)
		ORDER BY";

if($ordre == "alpha"){
	$sql .= " p.scenarioId IS NULL";
} elseif($ordre == "longueur" && $SITE_ID == "ne"){
	$sql .= " p.scenarioId IS NULL, mps.Longueur = '0' ,p.Longueur = '0', mps.Longueur, p.Longueur ASC";
} else {
	$sql .= " p.Ordre ASC";
}

$res = mysql_load_balanced_cache_query($sql);
$indice = 10;
while (list($id) = mysql_fetch_array($res)) {
	$sql_update = "UPDATE Produit SET Ordre = '" . $indice . "' WHERE ID = '" . $id . "'";
	$res_update = mysql_load_balanced_cache_query($sql_update);
	$html .= $id . ";;" . $indice . "§§";
	$indice += 10;
}

echo $html;

?>