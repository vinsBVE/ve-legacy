<?php
/**
* @theme Fiche Societe
* Ajout d'un produit pour interface client
*
* @param : $s = id de la societe
* @param : $w = mot de passe de la societe
* @param : $param_new = 1 => on ajoute un nouveau produit a la demande du client ; = 2 => on ajoute un nouveau produit car fiche vide!
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
$droit = (isset($droit) ? $droit : '');
//construction / initialisation
$divArr = new divArrondie(array('divAlerte'));
$divArr->setDegrade('divAlerte',true);
$tools = new OutilsDeModification();
//on regarde si le nombre max de produits n'est pas atteint avant d'en rajouter un...
$nb_max_produit = $tools->getNbMaxProd($s);
//on regarde le nombre de produit du client (sans oublier ceux qui sont ajoutés mais pas validés!)
$nb_prod = $tools->getNbProd($s);

// unlimited products count for subscribers.
$unlimited = !droit_client($droit);

//si le nombre de produits du client est inférieur au nombre maximum et que le client est abonné:
if($unlimited || ($nb_prod<$nb_max_produit)){
		//on ne crée pas le produit tout de suite (au cas où l'utilisateur n'aille pas jusqu'au bout)
		if ($nb_prod == 0) {
			$idNewProd = "nouveauEtPremier";
		}
		else{
			$idNewProd = "nouveau";
		}
	echo '
<html>
	<head>
		<script language="javascript">
			if(window.opener) {
				window.focus();
			}else{
				document.location.href = "FicheSociete.php?s='.$s.'&w='.$w.'&droit='.$droit.'";
			}
		</script>
	</head>

	<body>
	</body>
</html>';
}
else{
	//le client a atteint le nombre max de produits => on le lui signale
	echo '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<link rel="stylesheet" href="/restricted/FicheSociete_Style.css" type="text/css">
		<script language="javascript" type="text/javascript">
			window.resizeTo(600,250);
			window.moveTo((screen.width/2)-300,(screen.height/2) - 75);
		</script>
		'.$divArr->getHtmlHead().'
	</head>

	<body bgcolor="'.$SITE_BGCOLOR.'" style="margin:0px">
		<div id="divAlerte" style="position:absolute; text-align:center; width:90%; height:80%; top:10%; left:5%; background-color:#FFFFFF">
			<table height="100%"  ><tr ><td border="1px" valing="middle" style="padding:15px;" >
				'.Translate(1023).'
				<br><br>
				<input type="button" onClick="window.close()" value="'.Translate(998).'" />
			</td></tr></table>
		</div>
	</body>

</html>';
}
?>
