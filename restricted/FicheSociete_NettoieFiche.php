<?php
/**
* @theme Fiche Societe
* supprime les entrees dans les tables de modification pour revenir a la version en ligne
* @param : $s = id de la societe
* @param : $w = pwd de la societe
*/

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibProduct.class.php');
$tools = new OutilsDeModification();

/**
(1) Effacer les nouveax produits
(quand on insère un nouveau prod dans ModifProduitStand, on fait aussi une entrée dans Produit: qu'il faut aussi effacer)
*/
$idSupp = array();
$sql = "SELECT ModifProduitStand.ID as ID
			FROM ModifProduitStand
			JOIN Produit p ON p.ID = ModifProduitStand.ID
			WHERE p.RefSociete = '".$s."'
		  	AND p.scenarioId IS NULL
		UNION
		SELECT ID
			FROM Produit
			WHERE RefSociete = '".$s."'
		  	AND scenarioId IS NULL
		  ";
$res = mysql_load_balanced_query($sql);
while ($res && $lig = mysql_fetch_assoc($res)) $idSupp[] = $lig['ID'];

foreach($idSupp as $idS){
	LibProduct::del($idS);
	logAction( $s, 'INTERNE', 'PRODUIT', $idS, 'SUPPRESSION', 'FicheSociete_NettoieFiche, Suppression du produit : '.$idS );
}
/**
(1.1) Reordonnation des produits supprimés (quand on supprime un produit, on met son ordre à null), il faut le réaffecter
@todo : cette gestion ne permet pas de réinitialiser l'ordre des produits tel qu'il était établi avant les différentes modifications (ie. la MAJ de l'ordre se faisant directement dans la table produit, on perd l'ordre initial lors de la modification: une solution serait (peut-être) de rajouter un champs ordre dans la table ModifProduitStand et de gérer l'ordre de la même manière qu'une autre modif.
*/
$sql = "SELECT ID, Ordre
		FROM Produit
		WHERE RefSociete = '".$s."'
		ORDER BY Ordre ASC";
$res = mysql_load_balanced_query($sql);
$tabIdProdAvecOrdreNull = array();
$tabIdProdAvecOrdreNonNull = array();
$ordre = 0;
while ($res && $lig = mysql_fetch_assoc($res)){
	if ($lig['Ordre']=='') {
		$tabIdProdAvecOrdreNull[] = $lig['ID'];
	}
	else{
		$tabIdProdAvecOrdreNonNull[] = $lig['ID'];
		if ($ordre<$lig['Ordre']) $ordre = $lig['Ordre'];
	}
}
foreach ($tabIdProdAvecOrdreNull as $id){
	$ordre += 10;
	$sql = "UPDATE Produit
			SET Ordre = '$ordre'
			WHERE ID = '$id'";
	mysql_load_balanced_query($sql);
}

/**
(2) Effacer les enregistrement dans les tables ModifProduitStand
*/

/** (2.1) Suppression des images proposées */
$sql = "SELECT ID
		FROM ModifProduitStand
		WHERE RefSociete = '".$s."'
		  AND ModifImage = '1'";
$res = mysql_load_balanced_query($sql);
while ($res && $lig = mysql_fetch_assoc($res)) {
	echo "<br>Suppression des images proposées pour le produit ".$lig['ID'];
	$tools->supprimeImagesProduitVersionModif($lig['ID']);
}

/** (2.2) on efface les enregistrement de la table ModifProduitStand */
echo "<br>Suppression des enregistrement de la table ModifProduitStand";
$sql_produit = "DELETE FROM ModifProduitStand WHERE RefSociete = '".$s."'";
$res_produit = mysql_load_balanced_query($sql_produit);


/**
(3) Effacer les enregistrement dans les tables ModifSocieteStand
*/

/** (3.1) Suppression du logo proposé */
echo "<br>Suppression du logo proposé";


/** (2.2) on efface les enregistrement de la table ModifSocieteStand */
echo "<br>Suppression des enregistrement de la table ModifSocieteStand";
$sql_societe = "DELETE FROM ModifSocieteStand WHERE ID = '".$s."'";
$res_societe = mysql_load_balanced_query($sql_societe);



?>
<HTML>
<SCRIPT language="javascript">
window.opener.document.location.reload();
window.close();
window.opener.focus();
</SCRIPT>
</HTML>
