<?php
/**
 * Script d'annulation des modifications du client
 * @param $s : id de la société
 *
 */
ini_set("max_execution_time","0");

include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}

$waitSearch = new waitSearch(Translate(452,$langue_choisie));
$tools = new OutilsDeModification();

?>
<HTML>
<HEAD>
	<?php
	//initialisation barre d'attente
	if ($isClient) {
		$cmd = "window.opener.document.location.reload();";
	}
	else{
		$cmd = "window.opener.document.location.href='FicheSociete_Index.php';";
	}
	$cmd.= "window.close();";
	echo $waitSearch->getHtmlHead($cmd);
	?>
</HEAD>

<BODY>
	<?php
	echo $waitSearch->getHtmlBody();
	flush();
	//////////////////////////////////////////////////////////////////////
	//suppression des images:
	//1 on remplit le tableau tabPhoto avec la liste d'ID des images à supprimer
	$sql_produits = "	SELECT ID
						FROM ModifProduitStand
						WHERE RefSociete='$s'
						  AND ModifImage=1
						  AND Profil!='ON'";
	$res_produits = mysql_load_balanced_cache_query($sql_produits);
	while($rows_produits = mysql_fetch_array($res_produits)){
		$tabPhoto[] = $rows_produits["ID"];
	}
	//2 pour chaque ID, on cherche l'extension de la vo et on supprime la vo et les g, p et pp
	$nb_photo = count($tabPhoto);
	for($i=0;$i<$nb_photo;$i++){
		echo $waitSearch->sortir("Suppression des images proposées pour produit ".$tabPhoto[$i]);
		$tools->supprimeImagesProduitVersionModif($tabPhoto[$i]);
	}


        // Ticket 1965
        // log the action of cancelling modif on products
        $query = "SELECT * FROM `ModifProduitStand` m, `LogActionAnnonceur` l
        			WHERE m.ID=l.IDElementModifie
        			AND   m.RefSociete='$s'
        			AND   l.DateAction=SUBSTRING(m.DateDerniereModif, 1, 10)
        			AND   l.TypeModif!='ANNULATION'
        			AND   l.TypeElementModifie!='ACTION_CO'";
        $res = mysql_load_balanced_query($query);
        if($res){
        	while($row = mysql_fetch_assoc($res)){
        		$logMsg = str_replace(array('Modification', 'Suppression'),'Annulation', $row['Detail']);
        		logAction($s, 'INTERNE', $row['TypeElementModifie'], $row['IDElementModifie'], 'ANNULATION', $logMsg, $row['Langue']);
        	}
        }

	//////////////////////////////////////////////////////////////////////
	// SUPPRESSION BASE DE DONNE
	//Supprime les entrees dans les tables temp
	echo $waitSearch->sortir("Suppression des entrées en base");
	$sql_delete_soc = "	DELETE FROM ModifSocieteStand
						WHERE ID='$s'
						  AND Profil!='ON'";
	$res_delete_soc = mysql_load_balanced_cache_query($sql_delete_soc);
	//ne passe pas a la suite tant qu'elle n'a pas ete executee
	$sql_regardesiok = "SELECT ID
						FROM ModifSocieteStand
						WHERE ID='".$s."'
						  AND Profil!='ON'";
	$id_trouve = $s;
	while ($id_trouve == $s) {
		$res_verif = mysql_load_balanced_cache_query($sql_regardesiok);
		list($id_trouve) = mysql_fetch_array($res_verif);
		$res_delete_soc = mysql_load_balanced_cache_query($sql_delete_soc);
	}
	//Supprime les entrées dans la tables Produits
	$sql_delete_produit = "	DELETE p
							FROM Produit p, ModifProduitStand m
							WHERE p.RefSociete = '$s'
							  AND p.ID = m.ID
							  AND p.scenarioId IS NULL
							";
	mysql_load_balanced_cache_query($sql_delete_produit);
	//regarde si la suppression a bien eu lieu
	$sql_delete_prod = "DELETE
						FROM  ModifProduitStand
						WHERE RefSociete='$s'";
	$res_delete_prod = mysql_load_balanced_cache_query($sql_delete_prod);
	//ne passe pas a la suite tant qu'elle n'a pas ete executee
	$sql_regardesiok = "SELECT RefSociete
						FROM ModifProduitStand
						WHERE RefSociete='$s'";
	$id_trouve = $s;
	while ($id_trouve == $s){
		$res_verif = mysql_load_balanced_cache_query($sql_regardesiok);
		list($id_trouve) = mysql_fetch_array($res_verif);
		$res_delete_prod = mysql_load_balanced_cache_query($sql_delete_prod);
	}
	//////////////////////////////////////////////////////////////////////
	//cache la barre d'attente
	echo $waitSearch->cacher();
	?>
</BODY>
</HTML>
