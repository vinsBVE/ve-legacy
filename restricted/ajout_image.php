<?php
/*
* Permet d'attacher une image pour l'interface parution de presse
* param passé à l'url :
* type_image = pub pour les parutions
* type_image = art pour les articles
*/
error_reporting(E_ALL);
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
if($droit) {
?>
<html>
<head>
	<title><?=$SITE_LABEL?></title>
	<script language="Javascript">
	function hide_fiche()
	{
		if(document.layers)
		{							// NN4
			document.choix_photo.visibility="visible";
		}
		if(document.all)
		{								// IE
			document.all.choix_photo.style.visibility="visible";
		}
		if(!document.all && document.getElementById)
		{	// NN6
			document.getElementById("choix_photo").style.visibility="visible";
		}
	}
	
	function montre_waitsearch()
	{
		if(document.layers)
		{							// NN4
			document.waitsearch.visibility="hidden";
		}
		if(document.all)
		{								// IE
			document.all.waitsearch.style.visibility="hidden";
		}
		if(!document.all && document.getElementById)
		{	// NN6
			document.getElementById("waitsearch").style.visibility="hidden";
		}
		hide_fiche();
	}
	
	function charge_image()
	{
		if(document.forms["ajout_image"].elements["file_image"].value)
		{
			//window.resizeTo(600,400);
			//montre_waitsearch();
			if(document.layers)
				document.choix_photo.style.visibility = "hidden";
			if(document.all)
				document.all.choix_photo.style.visibility = "hidden";
			if(!document.all && document.getElementById)
				document.getElementById("choix_photo").style.visibility = "hidden";
			
			document.forms["ajout_image"].elements["page_source"].value=1;
			document.forms["ajout_image"].submit();
			
			if(document.layers)
				document.attente.style.visibility = "visile";
			if(document.all)
				document.all.attente.style.visibility="visible";
			if(!document.all && document.getElementById)
				document.getElementById("attente").style.visibility = "visible";
		}
	}
	</script>
	<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
</head>

<body bgcolor="">
	<div id="choix_photo" style="visibility:visible">
		<form name="ajout_image" action="ajout_image_up.php" method="post" enctype="multipart/form-data">
		<table border="0" width="100%" bgcolor="<?=$SITE_FGCOLOR?>" bordercolor="white">
			<tr>
				<td colspan="4" align="center" width="100%" bgcolor="<?=$SITE_FGCOLOR?>"><FONT color="White"><i>
					<?="Attacher l'image"?></i></FONT>
				</td>
				</tr>
			<tr>
				<td colspan="4" align="center" bgcolor="<?=$SITE_FGCOLOR?>">
					<input type="file" name="file_image" onKeyPress="if(event.keycode == 13) { charge_image();}">
				</td>
			</tr>
			<tr >
				<td colspan="4" align="center" ><font color="White">
					<?="Image à fournir au format JPG ou GIF ou TIF ou BMP"?></FONT>
				</td>
			</tr>
				<td align="center" colspan="4">
					<input type="button" value="<?="Charger la photo"?>" onClick="charge_image()">
					<INPUT type="hidden" name="page_source" value="">
					<input type="hidden" name="type_image" value="<?=$type_image?>">
					<input type="hidden" name="prod" value="">
					<INPUT type="hidden" name="droit" value="<?=$droit?>">
				</td>
			</tr>
		</table>
		</form>
	</div>
	<div id="attente" style="visibility:hidden; position:absolute; left:0px; top:0px; width:100% ; height:100% ;  z-index:2; border: 0px none #000000 " >
		<table border="0" width="100%" height="100%">
		  <tr>
			<td width="100%" height="100%"><p align="center" valign="middle"><small><font face="Arial" color='#0000FF'><?="Enregistrement en cours... Veuillez patienter"?></font></small></p><p align="center"><img src="http://www.directindustry.com/images_<?=$SITE_ID?>/2ai/wait.gif"></p>
			</td>
		  </tr>
		</table>
	</div>
</body>
</html>
<?php
}
?>
