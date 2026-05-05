<?php
/**
* @theme Fiche Societe
* enregistre la longeur d'un produit
* @param : $prod
* @param : $longueur
*/
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
$champs['Longueur'] = ($longueur*100);
$tools = new OutilsDeModification();
echo $prodActu = $tools->majModifProduitStand($s, $p, $champs, $profil);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?=$l?>" xml:lang="<?=$l?>">
<head>
<title><?=$SITE_LABEL?></title>
</head>
<body>
<script type="text/javascript">
	//<![CDATA[
    window.close();
    //]]>
</script>
</body>
</html>