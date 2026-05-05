<?php
$langue_choisie = $_COOKIE["l"];
include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_NiveauKWRef.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitSearch = new waitSearch("Récupération des informations en cours... Veuillez patienter");
?>
<html>
<head>
	<title>Validation des modifications multiples</title>
	<?=$waitSearch->getHtmlHead("window.close()");?>
</head>
<body>
<?php
echo $waitSearch->getHtmlBody(); 
flush();
if($type_action == "modif"){
	foreach ($sel_kws as $KWRef){
		$sql_modif = "
			UPDATE KWRef 
			SET FrPl='".mysql_real_escape_string(${"Fr_Pl_$KWRef"})."', 
				EnPl='".mysql_real_escape_string(${"En_Pl_$KWRef"})."', 
				DePl='".mysql_real_escape_string(${"De_Pl_$KWRef"})."',
				EsPl='".mysql_real_escape_string(${"Es_Pl_$KWRef"})."', 
				ItPl='".mysql_real_escape_string(${"It_Pl_$KWRef"})."', 
				FrSing='".mysql_real_escape_string(${"Fr_Sg_$KWRef"})."', 
				EnSing='".mysql_real_escape_string(${"En_Sg_$KWRef"})."', 
				DeSing='".mysql_real_escape_string(${"De_Sg_$KWRef"})."', 
				EsSing='".mysql_real_escape_string(${"Es_Sg_$KWRef"})."', 
				ItSing='".mysql_real_escape_string(${"It_Sg_$KWRef"})."'
			WHERE ID='$KWRef'";
		$res_modif = mysql_load_balanced_query($sql_modif);
	}
}
?>
<script type="text/javaScript">
window.opener.focus();
window.opener.document.getElementById("form_recherche").submit(); 
</script>
<?=$waitSearch->cacher();?>
</body>
</html>
