<HTML>
<BODY>
<?php

include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
//copie l'image du produit passé en parmaetre (version -b) dans le dossier VO
//include("../private/DiPoPImageNe.class.php");

if($type_image == "part"){
	$rep_image = "logo";
}
else {
	$rep_image = $type_image;
}
if (!isset($ext_modif)) $ext_modif = "Modification";

echo $prod;

$basedir = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID;
$basedirtest = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$rep_image."-vo/";

$dir = opendir($basedirtest);

while($file = readdir($dir))
{
	if($type_image == "logo" || $type_image == "photo")
	{
		if(preg_match("/^".$prod.$ext_modif."\.([a-zA-Z]{3,4})$/",$file,$tok))
		{
			$vo = $file;
			$extension = $tok[1];
			break;
		}
	}
	else
	{
		if( preg_match("/^".$prod."\.([a-zA-Z]{3,4})$/", $file,$tok) ) 
		{
			$vo = $file;
			$extension = $tok[1];
			break;
		}
	}
}
closedir($dir);
rename($basedirtest.$vo,$basedirtest."_".$vo);
ftp_delete($basedirtest.$vo); 

if($type_image == "logo")
{
	$src = $basedir."/".$rep_image."-g/".$prod.$ext_modif.".gif";
	$dest_vo = $basedir."/".$rep_image."-vo/".$prod.$ext_modif.".gif";
}
else if($type_image == "photo")
{
	$src = $basedir."/".$rep_image."-b/".$prod.$ext_modif.".jpg";
	if(!file_exists($src))
	{
		$src = $basedir."/".$rep_image."-g/".$prod.$ext_modif.".jpg";
	}
	$dest_vo = $basedir."/".$rep_image."-vo/".$prod.$ext_modif.".jpg";
}
else if($type_image == "press")
{
	$src = $basedir."/".$rep_image."-b/".$prod.".jpg";
	if(!file_exists($src))
	{
		$src = $basedir."/".$rep_image."-g/".$prod.".jpg";
	}
	$dest_vo = $basedir."/".$rep_image."-vo/".$prod.".jpg";
}
else //cas part
{
	$src = $basedir."/".$rep_image."-g/".$prod.".gif";
	$dest_vo = $basedir."/".$rep_image."-vo/".$prod.".gif";
}

echo "<br>source: ".$src." <br>dest : ".$dest_vo;

$img = new DiPoPImageNe($src);

$img->save($dest_vo);

echo "OK ca c'est bien passé";

?>


<SCRIPT language="Javascript">
//window.close();
</SCRIPT>
</BODY>
</HTML>
