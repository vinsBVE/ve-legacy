<?
/**
* Données POST du formulaire ModifMultiSousCat:
* @param type_action : MAJ BDD ssi type_action=='modif'
* @param sel_sousCat : tableau d'id des cat à modifier
* @param SousCat".$lg."Sing_".$idSousCat : champs singulier $lg de la sousCat $idSousCat
* @param SousCat".$lg."_".$idSousCat : champs pluriel $lg de la sousCat $idSousCat
*/
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitSearch = new waitSearch("Récupération des informations en cours... Veuillez patienter");
?>
<html>

<head>
	<title>Validation des modifications multiples sur les sous catégories</title>
	<?=$waitSearch->getHtmlHead("document.location = '".$urlDeRetour."'");?>
</head>

<body>
	<?
	echo $waitSearch->getHtmlBody(); 
	flush();
	if($type_action == "modif"){
		foreach ($sel_sousCat as $idSousCat){
			$sql_modif = "
				UPDATE SousCat 
				SET SubCatFr='".addslashes(stripslashes(${"SubCatFr_$idSousCat"}))."', 
					SubCatEn='".addslashes(stripslashes(${"SubCatEn_$idSousCat"}))."', 
					SubCatDe='".addslashes(stripslashes(${"SubCatDe_$idSousCat"}))."',
					SubCatEs='".addslashes(stripslashes(${"SubCatEs_$idSousCat"}))."', 
					SubCatIt='".addslashes(stripslashes(${"SubCatIt_$idSousCat"}))."', 
					SubCatFrSing='".addslashes(stripslashes(${"SubCatFrSing_$idSousCat"}))."', 
					SubCatEnSing='".addslashes(stripslashes(${"SubCatEnSing_$idSousCat"}))."', 
					SubCatDeSing='".addslashes(stripslashes(${"SubCatDeSing_$idSousCat"}))."', 
					SubCatEsSing='".addslashes(stripslashes(${"SubCatEsSing_$idSousCat"}))."', 
					SubCatItSing='".addslashes(stripslashes(${"SubCatItSing_$idSousCat"}))."'
				WHERE ID='$idSousCat'";
			$res_modif = mysql_load_balanced_ALL_query($sql_modif);
		}	
	}
	?>
	<?=$waitSearch->cacher();?>
	
</body>

</html>
