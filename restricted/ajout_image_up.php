<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_GestionImages.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");


$waitSearch = new waitSearch();
?>
<html>
<head>
	<title>Change image</title>
	<?=$waitSearch->getHtmlHead()?>
	<script type="text/javascript">
	function ferme_page(){
		adresse = window.opener.document.location.href;
		if( adresse.indexOf("FicheSociete_ModifImageProduit.php") >= 0 || adresse.indexOf("FicheSociete.php")>=0){
<?php
if($from){
?>
				window.opener.document.location.reload();
				window.opener.window.opener.reload_image("<?=$prod?>","<?=$type_image?>");
<?php
}
else{
?>
				window.opener.reload_image("<?=$prod?>","<?=$type_image?>");
<?php
}
?>
		}
		else{	
			window.opener.reload_image("<?=$prod?>","<?=$type_image?>");
		}
	}
	</script>
</head>
<body>
<?php
$url_img = "";
$ferme_page = true;
echo $waitSearch->getHtmlBody();
$decoupe = preg_split("/\./",$_FILES['file_image']['name']);
$nb_mots = count($decoupe);
$extension = $decoupe[$nb_mots-1];
$nom_img = $decoupe[$nb_mots-2];
$vo = charge_image_vo("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/parution/parution-g",$nom_img,$_FILES['file_image'],$extension,$url_img);
if($vo){
	echo "<!--le chargement s'est bien passé-->";
	$img = new DiPoPImageNe("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/parution/parution-g/".$_FILES['file_image']['name']);
	$img->retailler_wh(62, 85);
	$img->save("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/parution/parution-p/".$_FILES['file_image']['name'], $qualite="80", $back="#FFFFFF");
}
else{
	echo '
		<center>
			<font color="red" size="4"><u><b>'.Translate(1534).'</b></u></font><br />
			'.Translate(1535).'	
		</center>';
	if($_FILES['file_image']["error"] == 4){
		echo '<center><font color="red" size="4"><u><b>'.Translate(1536).'</b></u></font></center>';
	}
	elseif ($_FILES['file_image']["error"] != 4){
		PHPExec::run("df -h",$res); //Execute command
		if($_FILES['file_image']["error"] > 0){
			echo '<center><font color="red" size="4"><u><b>'.Translate(1534).'</b></u></font></center>';
		}
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'Espace disque insuffisant pour transfert d\'images';
        $html       = null;
        $text       = "Il y a eu un probleme lors du transfert d'images pour l'image:".$_FILES['file_image']['name']." => ".$_FILES['file_image']['tmp_name']." !! \n HTTP_POST_FILES : \n".implode("\n",$_FILES['file_image'])." Surement un probleme d'espace disque sur ".PHPExec::run("hostname")."\n".implode("\n",$res);
        $moreheader = NULL;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
	$ferme_page = false;
}
if(!$vo || !file_exists($vo)){
	echo "<br>Une erreur s'est produite lors du chargement verifiez l'url...";
	$ferme_page = false;
}
if($ferme_page == true) {
?>
	<script type="text/javascript">
		opener=self;
		self.close();
	</script>
<?php
}
else {
?>
	<script type="text/javascript">
			hide_waitsearch();
	</script>
<?php
}
?>
</body>
</html>
