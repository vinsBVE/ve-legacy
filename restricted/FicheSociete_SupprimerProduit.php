<?php

/** @theme Fiche Societe
* Suppression d'un Produit offline de la table Produit
*
* @param $id_prod = l'id du produit a supprimer
* @param $derive = l'id de la derive (108)
* @param $id_soc = l'id de la societe
*
*/

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibProduct.class.php');
?>
<html>
<head></head>
<body>
<?php
if($derive and $id_prod)
{
    $productsIds = explode(',', $id_prod);
    foreach($productsIds as $productId) {
        // Supprime le produit de la table Produit
        LibProduct::del($productId);
        logAction($id_soc, 'INTERNE', 'PRODUIT', $productId, 'SUPPRESSION', 'FicheSociete_SupprimerProduit '.$derive.', Suppression du produit : '.$productId);
    }
}
?>
</body>
<script language="Javascript">
    ligne = window.opener.document.getElementById("tr<?=$derive."_".$id_soc?>");
	ligne.style.display = "none";
	window.close();
</script>
</html>