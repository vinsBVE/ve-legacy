<?php
/**
* petite pop-up affichant le message informant que la modification demandée est impossible
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
$divArr = new divArrondie(array('divAlerte'));
$divArr->setDegrade('divAlerte',true);

if($type=='modifInterdite'){

	//requete de récupération du nom de la société et du mail commercial
	$sql_email = "
		SELECT SignatureVE.email, Societe.Nom
		FROM common.SignatureVE
		INNER JOIN Societe ON Societe.AssoCom = SignatureVE.ID
		WHERE Societe.ID='".$s."'";
	$res_email = mysql_load_balanced_query($sql_email);
	list($email_commercial, $nomSoc) = mysql_fetch_array($res_email);
	$titreFenetre = $nomSoc;
	//mail commercial par defaut
	if( !$email_commercial) {
		$email_commercial = "info@".make_fin_url("En");
	}
	else{
		$email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$email_commercial);
	}
	//corps du pop up
	$html = Translate(1271, $l); //testof à débloquer quand VE aura rempli les iddico
	$html = str_replace("%%nom_societe%%", htmlentities(stripslashes(rawurldecode($nomSoc)), ENT_QUOTES, PROJECT_CHARSET), $html);
	$html = str_replace("%%email_commercial%%", $email_commercial, $html);
	//arf pas beau du tout, mais pour avoir un code à peu pres propre
	$html = str_replace("<font size=\"2\">", "", $html);
	$html = str_replace("</font>", "", $html);
	$html = str_replace("<br>", "", $html);
	//derniere retouche
	$html = stripslashes($html);
	$html = trim($html);

}
elseif($type=='nbMaxProdAtteint'){

	$titreFenetre = $SITE_LABEL;
	//corps du pop up
	$html = Translate($idDico, $l); //testof à débloquer quand VE aura rempli les iddico
	$html = str_replace("%%NbProduitAbonnement%%", '<b>'.$nbDef.'</b>', $html);

}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
		<link href="/scripts/global.css.php" rel="stylesheet" type="text/css">
		<title><?=$nomSoc?></title>
		<?php
			echo $divArr->getHtmlHead();
		?>
	</head>

	<body bgcolor="<?php echo $SITE_BGCOLOR;?>" style="margin:0px">
		<div id='divAlerte' style="position:absolute; width:90%; height:80%; top:10%; left:5%; background-color:#FFFFFF">
			<table height="100%"  ><tr ><td border="1px" valing="middle" style="padding:15px;" ><?=$html?></td></tr></table>
		</div>
	</body>

</html>
