<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include("/home/dirind/www/".$SITE_NAME."/private/find_broken_links_avertir.fun.php");

//Comparaison pour le logAction
$langues = array('En', 'De', 'Fr', 'Es', 'It');
foreach($langues as $l){
	$new_eval = 'Lien'.$l;
	$old_eval = 'OldLien'.$l;
	$new = $$new_eval;
	$old = $$old_eval;
	if($new != $old){
		if(empty($old)){
			$type_modif = 'AJOUT';
		}elseif(empty($new)){
			$type_modif = 'SUPPRESSION';
		}else{
			$type_modif = 'MODIFICATION';
		}
		logAction($socid, 'INTERNE', 'LIEN_PRESS', $prodid, $type_modif, ucfirst(mb_strtolower($type_modif, PROJECT_CHARSET)).' du lien du communiqué de presse du produit '.$prodid.' depuis l\'interface des liens cassés: <code>'.$new.'</code> pour la langue '.$l, $l);
	}

}

//Mise a jour
$query_maj = "update ".$table." set LienFr='".$LienFr."',  LienEn='".$LienEn."', LienEs='".$LienEs."', LienDe='".$LienDe."', LienIt='".$LienIt."' where RefProduit='".$prodid."' limit 1 ";
if( $table=="ProdDetail" ) {
	$sql_maj = mysql_load_balanced_ALL_query($query_maj);
}
else{
	$sql_maj = mysql_load_balanced_query($query_maj);
}

if ($avertir_annonceur == "on") {
	$prodids = array("$prodid");
	$langues["$prodid"] = $langue;
	send_mail($socid, $prodids, $langues, $table);
}
?>

<html>
<head>
	<title>Récap modif lien produit</title>

</head>
<body bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
<br>
<br>
<div align="center" valign="middle">

<table border="0" cellspacing="1" cellpadding="5" width="500" bgColor="#FFFFFF">
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td colspan="2"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b>Récap des modifications des liens produit détail</b></font></td>
</tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td width="50"  bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b>Fr</b></font></td>
<td width="450"  bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo $LienFr ; ?></b></font></td>
</tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td width="50"  bgcolor="#EEEEEE"><font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b>En</b></font></td>
<td width="450" bgcolor="#EEEEEE"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo $LienEn ; ?></b></font></td>
</tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td width="50"  bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b>Es</b></font></td>
<td width="450" bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo $LienEs ; ?></b></font></td>
</tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td width="50"  bgcolor="#EEEEEE"><font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b>De</b></font></td>
<td width="450" bgcolor="#EEEEEE"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo $LienDe ; ?></b></font></td>
</tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td width="50"  bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2">Lien<b>It</b></font></td>
<td width="450" bgcolor="#DFDFDF"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo $LienIt ; ?></b></font></td>
</tr>
<? if( $table=="ProdDetail" ) { ?>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>" height="2"><td colspan="2"></td></tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td colspan="2"><font face="Arial,helvetica,sans-serif" color="#000000" size="2"><b><?php echo ($avertir_annonceur=="on")?"L'annonceur a été averti":"Vous n'avez pas souhaité avertir l'annonceur"; ?> </b> </font></td>
</tr>
<? } ?>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>" height="2"><td colspan="2"></td></tr>
<tr align="middle" bgColor="<?= $SITE_FGCOLOR ?>">
<td colspan="2"><a href="javascript:window.close();"><font face="Arial,helvetica,sans-serif" color="#0000FF" size="2"><b>[Fermer la fenêtre]</b></font></a></td>
</tr>
</div>

</body>
</html>
