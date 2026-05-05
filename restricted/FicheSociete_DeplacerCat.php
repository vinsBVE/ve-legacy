<?php

/*
@theme : Fiche Societe : Modification des sous-catégories

Modification des liens entre cat et sous cat

@param action: deplacer ou copier
@param liste des sous cat à deplacer ou copier $souscat
@param $cat_sel = catégorie dans laquelle deplacer ou copier
@param $cat_dep = catégorie dans laquelle étaient les sous cat sélectionnées au depart

*/
$nb_souscat = count($souscat);

if($action == "copier")
{
	/*
	copie d'une ou plusieurs sous cat dans une cat => ajoute des entrees dans la table lienCatSousCat
	regarde si cette liaison n'existe pas deja
	*/
	for($i=0;$i<$nb_souscat;$i++)
	{	
		$req_ordre = "SELECT Max(Ordre) as max FROM LienCatSousCat WHERE RefCat='$cat_sel'";
		$res_ordre = mysql_load_balanced_cache_query($req_ordre);
		$rows_ordre = mysql_fetch_array($res_ordre);
		$ordre = $rows_ordre["max"];
		$ordre = $ordre + 10;
		
		//teste si la liaison existe deja
		$sql_test = "SELECT LinkID FROM LienCatSousCat WHERE RefCat = '".$cat_sel."' AND RefSousCat = '".$souscat[$i]."'";
		$res_test = mysql_load_balanced_cache_query($sql_test);
		list($id_test) = mysql_fetch_array($res_test);
		
		//recupere le libelle de la sous-cat pour autoriser les doublons sur les cat ---
		$sql_label = "SELECT SubCatFr FROM SousCat WHERE ID = '".$souscat[$i]."'";
		$res_label = mysql_load_balanced_cache_query($sql_label);
		list($label) = mysql_fetch_array($res_label);
		
		if(!$id_test || preg_match("/^\-(\-)+/",$label))
		{
			$req_insert = "INSERT INTO LienCatSousCat (LinkID,RefCat,RefSousCat,Ordre,MAJ) VALUES ('','$cat_sel','$souscat[$i]','$ordre',NOW())";
			$res_insert = mysql_load_balanced_ALL_query($req_insert);
		}
	}
}
else if($action == "deplacer")
{
	/*
	deplacement d'une ou plusieurs sous cat dans une cat 
	=> suppression des liens entre les sous cat et la cat de depart
	=> ajoute des entrees dans la table lienCatSousCat (regarde si cette liaison n'existe pas deja)
	*/
	for($i=0;$i<$nb_souscat;$i++)
	{
		$sql_delete = "DELETE FROM LienCatSousCat WHERE LinkID='".$id_lien[$i]."'";
		//RefCat='$cat_dep' AND RefSousCat='$souscat[$i]'";
		$res_delete = mysql_load_balanced_ALL_query($sql_delete);
		
		$req_ordre = "SELECT Max(Ordre) as max FROM LienCatSousCat WHERE RefCat='$cat_sel'";
		$res_ordre = mysql_load_balanced_cache_query($req_ordre);
		$rows_ordre = mysql_fetch_array($res_ordre);
		$ordre = $rows_ordre["max"];
		$ordre = $ordre + 10;
		
		//teste si la liaison existe deja
		$sql_test = "SELECT LinkID FROM LienCatSousCat WHERE RefCat = '".$cat_sel."' AND RefSousCat = '".$souscat[$i]."'";
		$res_test = mysql_load_balanced_cache_query($sql_test);
		list($id_test) = mysql_fetch_array($res_test);
		
		//recupere le libelle de la sous-cat pour autoriser les doublons sur les cat ---
		$sql_label = "SELECT SubCatFr FROM SousCat WHERE ID = '".$souscat[$i]."'";
		$res_label = mysql_load_balanced_cache_query($sql_label);
		list($label) = mysql_fetch_array($res_label);
		
		if(!$id_test || preg_match("/^\-(\-)+/",$label))
		{		
			$req_insert = "INSERT INTO LienCatSousCat (LinkID,RefCat,RefSousCat,Ordre,MAJ) VALUES ('','$cat_sel','$souscat[$i]','$ordre',NOW())";
			$res_insert = mysql_load_balanced_ALL_query($req_insert);
		}
	}
}

?>

<SCRIPT language="Javascript">
window.opener.document.location.reload();
window.close();
</script>
