<!-- Entete de page -->

<?php
	//Fichier de la classe LOG
	require_once("class/TestRequete.class.php");
	require_once("class/FichierLog.class.php");
	require_once("class/Fichier.class.php");
	include("parametres.php");

	//les constantes à utiliser
	$SITE_BGCOLOR = "#3246C8";
    $SITE_FGCOLOR = "#FF9600";
	$SITE_FONTCOLOR = "#FFFFFF";

	//demerrage de la session
	session_start();
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Document sans nom</title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">

<!-- Feuilles de styles -->
<style type="text/css">
<?php
	include("css/global.css.php");
?>
</style>

<!-- Fichier Javascript -->
<script src="js/TestRequete.js" type="text/javascript" ></script>

</head>
<body bgcolor="<?php echo $SITE_BGCOLOR;?>">
<table width="100%"  border="0">
  <tr>
    <td height="83" bgcolor="<?php echo $SITE_FGCOLOR;?>"><div align="center"><font color="<?php echo $SITE_FONTCOLOR;?>">INTERFACE TEST POPFACTORY </font></div></td>
  </tr>
  <tr>
    <td height="10" bgcolor="<?php echo $SITE_FGCOLOR;?>"><div align="center">- <a href="frmTestRequete.php">Verification requete</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="frmTestRequete.php">- Exécution requete</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="interface.php">- Consulter LOG</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="logErreur.php">- Log d'erreur</a></div></td>
  </tr>
  <tr>
    <td height="372"><!-- on devra placer ici les contenus -->
