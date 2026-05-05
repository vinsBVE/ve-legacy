<?php
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");

$q = "select Societe.Nom,SignatureVE.email,Societe.StatutCom from Societe left join common.SignatureVE on SignatureVE.ID = Societe.AssoCom where Societe.ID='".$s."' ";
$r = mysql_load_balanced_query($q);
if( $r && $d = mysql_fetch_assoc($r)){
	$NomSociete = $d["Nom"];
	$email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$d["email"]);
	$statutcom = $d["StatutCom"];
}

if(applique_degrade($statutcom)){
	$iddico = 503;
}
else{
	$iddico = 664;
}
$html = Translate($iddico);
$html = str_replace("%%nom_societe%%", htmlentities($NomSociete, ENT_COMPAT, PROJECT_CHARSET), $html);
$html = str_replace("%%email_commercial%%", $email_commercial, $html);
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> ... </TITLE>
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">

<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
</HEAD>
<BODY bgcolor="<?= $SITE_BGCOLOR ?>" cellspacing="0" cellpadding="0" topmargin="0" leftmargin="0" marginheight="0" marginwidth="0">
<table width="100%" height="100%" cellspacing="0" cellpadding="0">
	<tr><td align="center" valign="middle">
		<table width="90%" bordercolor="<?= $SITE_FGCOLOR ?>" border="1" cellspacing="0" cellpadding="0">
		<tr bgcolor="#FFFFFF"><td align="center" valign="middle">
			<table>
    			<tr><td align='center'><img src="http://<?php echo make_url_site($l,"IMG");?>/images_<?=$SITE_ID?>/2ai/logo-about.gif"></td></tr>
    			<tr bgcolor="#FFFFFF"><td><?=$html?></td></tr>
			</table>
		</td></tr>
		</table>
	</td></tr>
</table>
</BODY>
</HTML>
