<?php
include_once("/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php");
include_once("/home/dirind/www/" . $SITE_NAME . "/restricted/FSProperty.php");

if($table=="ProdDetail"){
	$query_lien = "select Produit.ID as RefProd, IDPLienFr as LienFr, IDPLienEn as LienEn, IDPLienEs as LienEs, IDPLienDe as LienDe, IDPLienIt as LienIt, Produit.RefSociete as RefSoc from Produit where Produit.ID = '".$prodid."'  ";
}
else die("ERROR : Produit ID (".$prodid.") et Table (".$table.") invalide...");

$sql_lien = mysql_load_balanced_query($query_lien);

// @popmodif OCL 24.07.2007 Nouvelle fonction pour récupérer le contact par défaut.
// on ne lance plus de requête spécifique sur la table annonceurs.
$contact = getDefaultContactInfo($socid);

$langues = array("Fr","En","Es","De","It");

if( $sql_lien && $res_lien = mysql_fetch_assoc($sql_lien)){
?>

<html>
<head>
	<title>Modif lien produit</title>

</head>
<body bgcolor="<?php echo $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
<br>
<br>
<div align="center" valign="middle">

<form name="modif_lien" action="modif_lien_produit_modif.php" method="post">
<input type="hidden" name="table" value="<?php echo $table ; ?>">
<input type="hidden" name="prodid" value="<?php echo $prodid ; ?>">
<input type="hidden" name="socid" value="<?php echo $socid ; ?>">
<input type="hidden" name="langue" value="<?php echo $langue ; ?>">
<table border="0" cellspacing="1" cellpadding="5" bgColor="#FFFFFF" id='table_liens'>
<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>">
<td colspan="2"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b>Modification des liens produit détail</b></font></td>
</tr>

<?php

	$langue = explode(",",$langue);

	$longueur_champ = 0;
	for ($i=0;$i<count($langues);$i++){
		$lang = $langues[$i];
            $long_tmp = mb_strlen($res_lien["Lien".$lang], PROJECT_CHARSET)*1.1;
		$longueur_champ = max($long_tmp,$longueur_champ);
	}

	if($longueur_champ < 70){
		$longueur_champ = 70;
	}

	$largeur_col = $longueur_champ * 6.4;
	$largeur_window = $largeur_col + 150;

	for($i=0;$i<count($langues);$i++) {
		$lang = $langues[$i];

?>
		<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>">
			<td width="50" bgcolor="<?php echo (in_array($lang,$langue))?"#FF9999":"#DFDFDF" ?>" >
				<font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b><?php echo $lang ?></b></font>
			</td>
			<td width='<?php echo $largeur_col ?>' bgcolor="<?php echo (in_array($lang,$langue))?"#FF9999":"#DFDFDF" ?>" id="test<?php echo $i ?>">
				<input name="Lien<?php echo $lang?>" size="<?php echo $longueur_champ ?>" type="text" value="<?php echo $res_lien["Lien".$lang] ; ?>">
				<input type="hidden" name="OldLien<?=$lang?>" value="<?=$res_lien["Lien".$lang]?>"/>
			</td>
		</tr>
<?php
	}
?>

<?php
// @popmodif OCL 24.07.2007 C'est dans cette partie que le contact par défaut est utilisé
// mais je n'ai pu retrouver aucun script qui utilise encore cette page avec cette condition
// remplie. Est-ce encore utilisé ? (apparamment on utilise plus que pour la table ProdDetailPress,
// les modifs pour ProdDetail étant fait en utilisant FicheSociete.php)
if( $table=="ProdDetail" ) {
?>
<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>" height="2"><td colspan="2"></td></tr>
<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>">
<td colspan="2"><input type="checkbox" name="avertir_annonceur"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b> Avertir l'annonceur :</b> </font><br><font face="Arial,helvetica,sans-serif" color="#000000" size="1"><?php echo getContactFullName($contact) . " - ". $contact["Email"] . " - ". $contact["Language"]  ; ?></font></td>
</tr>
<?php
}
?>
<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>" height="2"><td colspan="2"></td></tr>
<tr align="middle" bgColor="<?php echo $SITE_FGCOLOR ?>">
<td colspan="2"><input type="submit" name="valider_changement" value="Valider les changements"></td>
</tr>
</form>
</div>

<script language="javascript" type="text/javascript">
	window.resizeTo(<?php echo $largeur_window ?>,400);
</script>

</body>
</html>

<?php
}
else {
	die("ERROR : Produit ID ($prodid) et Table ($table) invalide...");
}

?>
