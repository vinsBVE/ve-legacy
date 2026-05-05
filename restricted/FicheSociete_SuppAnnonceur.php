<?php
/**
* @theme Fiche Societe
* @theme partie annonceur => suppression d'un produit par l'annonceur
*
* @param : $prod : id du produit qu'on veut supprimer
* @param :$s
* @parma : $w
*
* Affiche un message d'alerte avant la suppression si il y a presence d'un idp
*
*/

$langue_choisie = $_COOKIE["l"];

require_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibProduct.class.php');
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}

//regarde si il existe de l'IDP pour le produit
if(!$supp){
	foreach ($tab_langues as $langue_cours){
		//recupere les infos de la table Produit pour le produit passé en parametre
		$sql = "SELECT 	IDPLien".$langue_cours." 	as IDPLien,
						IDPTexte".$langue_cours." 	as IDPTexte
				FROM Produit
				WHERE ID='".$prod."'";
		$resultat_detail = mysql_load_balanced_ALL_query($sql);
		$rows_detail = mysql_fetch_assoc($resultat_detail);

		$Lien_Info[$langue_cours] = $rows_detail["IDPLien"];
		$Description[$langue_cours] = $rows_detail["IDPTexte"];
		$Info[$langue_cours] = 0;
		if($Description[$langue_cours]){
			$Info[$langue_cours] = 1;
		}
		else{
			$Info[$langue_cours] = 0;
		}
		$info = $info + $Info[$langue_cours];
	}

	if($info > 0){
		$supp = 0;
	}else{
		$supp = 1;
	}
}
//on affiche le message d'alerte
if($supp==0){
?>
	<HTML>
	<HEAD>
	<TITLE><?=$SITE_LABEL?></TITLE>
	<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
	</HEAD>
	<BODY>
	<CENTER>
	<TABLE height="100%" width="100%">
	<TR>
	<TD colspan="2" align="center" valign="middle"><font face="Arial" size="2">
	<?=Translate(685,$langue_choisie);?></FONT>
	</TD>
	</TR>
	<TR>
	<TD align="center" width="100%" colspan="2">
	<INPUT type="button" value="<?=Translate(670,$langue_choisie)?>" onClick="document.location.href='FicheSociete_SuppAnnonceur.php?prod=<?=$prod?>&supp=2&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>'">
	&nbsp;&nbsp;
	<INPUT type="button" value="<?=Translate(686,$langue_choisie)?>" onClick="window.close()">
	</TD>
	</TR>
	</CENTER>
	</BODY>
	</HTML>
<?php

}else if($supp == 1){

	//message de confirmation
?>	<HTML>
	<TITLE><?=$SITE_LABEL?></TITLE>
	<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
	<BODY>
	<CENTER>
	<TABLE height="100%" width="100%">
	<TR>
	<TD colspan="2" align="center" valign="middle"><font face="Arial" size="2">
	<?=Translate(713,$langue_choisie);?></FONT>
	</TD>
	</TR>
	<TR>
	<TD align="center" width="100%" colspan="2">
	<INPUT type="button" value="<?=Translate(670,$langue_choisie)?>" onClick="document.location.href='FicheSociete_SuppAnnonceur.php?prod=<?=$prod?>&supp=2&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?>'">
	&nbsp;&nbsp;
	<INPUT type="button" value="<?=Translate(686,$langue_choisie)?>" onClick="window.close()">
	</TD>
	</TR>
	</CENTER>
	</BODY>
	</HTML>
	<?php

}else{
	//S'il s'agit d'un nouveau produit, on efface simplement la ligne dans les deux tables (ie pas besoin de valider l'annulation d'un ajout de produit pas encore validé...)
    $log_profil=($profil=='CLIENT'?'CLIENT':'INTERNE');
    //On log la suppression de la definition produit
	logAction($s, $log_profil, 'DEF_PROD', $prod, 'SUPPRESSION', 'Suppression de la definition du produit '.$prod);
    //On log la suppression de la definition produit
	if(imageExist('photo', $prod))	logAction($s, $log_profil, 'PHOTO_PROD', $prod, 'SUPPRESSION', 'Suppression de la photo du produit '.$prod);

    //On log la suppression des idp
	$sql_idp = "	SELECT 	IDPLienEn,
							IDPLienFr,
							IDPLienDe,
							IDPLienEs,
							IDPLienIt,
							IDPTexteEn,
							IDPTexteFr,
							IDPTexteDe,
							IDPTexteEs,
							IDPTexteIt
					FROM Produit
					WHERE ID='$prod'";
	$resultat_idp = mysql_load_balanced_cache_query($sql_idp);
	$rows_idp = mysql_fetch_array($resultat_idp);

	if(!empty($rows_idp["IDPLienEn"]))		logAction($s, $log_profil, 'IDP_LIEN', $prod, 'SUPPRESSION', 'Suppression de l\'IDP lien pour la langue En', 'En');
	if(!empty($rows_idp["IDPLienDe"]))		logAction($s, $log_profil, 'IDP_LIEN', $prod, 'SUPPRESSION', 'Suppression de l\'IDP lien pour la langue De', 'De');
	if(!empty($rows_idp["IDPLienFr"]))		logAction($s, $log_profil, 'IDP_LIEN', $prod, 'SUPPRESSION', 'Suppression de l\'IDP lien pour la langue Fr', 'Fr');
	if(!empty($rows_idp["IDPLienEs"]))		logAction($s, $log_profil, 'IDP_LIEN', $prod, 'SUPPRESSION', 'Suppression de l\'IDP lien pour la langue Es', 'Es');
	if(!empty($rows_idp["IDPLienIt"]))		logAction($s, $log_profil, 'IDP_LIEN', $prod, 'SUPPRESSION', 'Suppression de l\'IDP lien pour la langue It', 'It');

	if(!empty($rows_idp["IDPTexteEn"]))		logAction($s, $log_profil, 'IDP_TEXT', $prod, 'SUPPRESSION', 'Suppression de l\'IDP texte pour la langue En', 'En');
	if(!empty($rows_idp["IDPTexteDe"]))		logAction($s, $log_profil, 'IDP_TEXT', $prod, 'SUPPRESSION', 'Suppression de l\'IDP texte pour la langue De', 'De');
	if(!empty($rows_idp["IDPTexteFr"]))		logAction($s, $log_profil, 'IDP_TEXT', $prod, 'SUPPRESSION', 'Suppression de l\'IDP texte pour la langue Fr', 'Fr');
	if(!empty($rows_idp["IDPTexteEs"]))		logAction($s, $log_profil, 'IDP_TEXT', $prod, 'SUPPRESSION', 'Suppression de l\'IDP texte pour la langue Es', 'Es');
	if(!empty($rows_idp["IDPTexteIt"]))		logAction($s, $log_profil, 'IDP_TEXT', $prod, 'SUPPRESSION', 'Suppression de l\'IDP texte pour la langue It', 'It');

	//On log la suppression des videos
	$sql_videos = "SELECT * FROM videoProduit WHERE idProduit = '".$prod."'";
	$res = mysql_load_balanced_query($sql_videos);
	if($res and mysql_num_rows($res)>0){
		while($row = mysql_fetch_assoc($res)){
			logAction($s, $log_profil, 'VIDEO_PROD', $prod, 'SUPPRESSION', 'Suppression de la video du produit '.$prod.' pour la langue '.$row['langue'], $row['langue']);
		}
	}

	echo "<br>".$sql = "SELECT scenarioId
			FROM ModifProduitStand
			JOIN Produit p ON p.ID = ModifProduitStand.ID
			WHERE ID = '$prod'
			  AND (p.scenarioId IS NULL)";
	$res = mysql_load_balanced_query($sql);
	if ($res && mysql_num_rows($res)>0){
     	$lig = mysql_fetch_assoc($res);
		LibProduct::del($prod);
	}
	else{
		//sinon
		//MAJ de la table ModifProduitStand
		//$s définit via url
		$p = $prod;
		//$profil définit dans url
		$champs = array('deleted'=>'1');
		include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
		$tools = new OutilsDeModification();
		$prodActu = $tools->majModifProduitStand($s, $p, $champs, $profil);
        echo "<br>majModifProduitStand($s, $p, $champs, $profil)";
        $tools->recalculOrdre($s);

	}
	LibCache::clearCacheCompanyProduct($s);
?>
	<SCRIPT language="javascript">
		url = "FicheSociete.php?s=<?=$s?>&w=<?=$w?>";
<?		if($droit || $droit==''){
?>			url += "&droit=<?=$droit?>";
<?		}
?>		window.opener.document.location.href = url;
		window.close();
	</SCRIPT>
<?php
}
?>
