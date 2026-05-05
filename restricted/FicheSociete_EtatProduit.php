<?php

/**
* @theme : modifie l'etat d'un produit
*
* @param : $prod : id du produit
* @param : $etat : nouvel etat du produit
*
* modifie la valeur du champ visibleEnLigne dans table ModifProduitStand
*/

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$sql = "UPDATE ModifProduitStand SET VisibleEnLigne = '".$etat."' WHERE ID = '".$prod."'";
$res = mysql_load_balanced_query($sql);

echo "1";

?>