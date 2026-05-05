<?php
/**
 * @addtotheme FicheSociete_changeOrdre
 * Modification de l'ordre des produits. Ce script repond à des requètes ajax,
 * lancées depuis la fiche société droit client ou droit stag, et depuis l'interface de comparaison
 * Modifie l'ordre d'un produit directement dans la table produit (sans validation de di)
 * @param : $prod = indice du produit a modifier
 * @param : $sens = 'plus' ou 'moins' pour le monter ou le descendre d'un ou plusieurs cran
 * @param : $nb_ligne = nb de ligne de décalage
 * @param : $s = id de la societe
 * @param : $w = mot de passe
 *
 * @reftheme FicheSociete
 * @sa FicheSociete.js.php change_ordre_comp() change_ordre_ann()
 */
global $__GLOB__;
include("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/FicheSociete_ChangeOrdre.func.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/lib/PHPExec.class.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
$tools = new OutilsDeModification();
$tools->recalculOrdre($s);
$tabid = array();
$tabordre = array();
//Recupération de l'ordre des produits de la societe
$sql = "SELECT
            p.Ordre,
            p.ID,
            CASE WHEN p.scenarioId IS NULL
            THEN 1
            ELSE COALESCE( p.VisibleEnLigne, mps.VisibleEnLigne )
            END AS VisibleEnLigne
        FROM
            Produit p
            LEFT JOIN ModifProduitStand mps ON p.ID = mps.ID
        WHERE
            p.RefSociete = '".$s."'
        ORDER BY
            p.Ordre ASC";
$res = mysql_load_balanced_ALL_query($sql);
while (list($ordre,$idproduit,$visibleEnLigne) = mysql_fetch_array($res)){
	$tabid[] = $idproduit;
    $tabordre[] = $ordre;
}

$nb_produits = count($tabid);
if(!isset($nb_ligne)){
	$nb_ligne = 1;
}
if(change_ordre($prod,$sens,$nb_ligne,$tabid,$tabordre)){
    //MAJ du champs Ordre pour les produits précedemment sélectionnés
    for($i=0;$i<$nb_produits;$i++){
    	$sql = "UPDATE Produit
    			SET Ordre = '".$tabordre[$i]."'
    			WHERE ID = '".$tabid[$i]."'";
        $res = mysql_load_balanced_ALL_query($sql);
    	if($res){
    		$nbok ++;
    	}
    }
    if($nbok == $nb_produits){
    	 echo $_GET['r'];
    }
    else{
    	echo " ok: ".$nbok." / ".$nb_produits;
    }
}
?>
