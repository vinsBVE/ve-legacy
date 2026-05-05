<?php
/** 
* @theme Fiche Societe Client
*
* Message apres enregistrement par le client
*
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
$divArr = new divArrondie(array('principale'));
$divArr->setDegrade('principale', true);
$langue_choisie = $_COOKIE["l"];
$sql = "UPDATE Societe SET DateClient = NOW() WHERE ID = '".$s."'";
mysql_load_balanced_query($sql);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<title><?=$SITE_LABEL?></title>
<?php
	echo $divArr->getHtmlHead();
?>
	<link rel="stylesheet" href="FicheSociete_Style.css" type="text/css" /> 
</head>
<body bgcolor="<?php echo $SITE_BGCOLOR;?>"  style="margin:0px;">
	<div id="principale"style="margin:20px; padding:20px;" >
<?php
if($idDico=="1188"){
	echo Translate(1188,$langue_choisie);
}
else{
	echo Translate(723,$langue_choisie)."<br/>".Translate(673,$langue_choisie);
}
?>
	</div>	
</body>
</html>