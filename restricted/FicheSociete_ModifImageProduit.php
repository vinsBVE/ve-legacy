<?php
// Cette interface ne peut plus être utilisée pour les images produits.
if ('photo' == $type_image) {
    die(Translate(2533));
}

/**
 * Interface "Gestion des images" avec les boutons "recadrer", "apercu", "FromVO"
 * Variables d'entrée:
 * $prod, $s, $type_image,
 * $droit (utilisé pour différencier une image modifiée d'une image en ligne quand on vient de la comparaison)
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Utils.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_ImagePrepareModifs.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if(!hasOneRight($droit)){
	if(!($type_image=="salon" || $type_image=="part")){
		if( !has_right($s,$w,5) ) {
			header("Location: /");
			die("");
		}
	}
}
//*********************************************************************************
// MEGA CHANGEMENT : toutes les inits qui autrefois étaient réalisées ici
// sont désormais dans la fonction prepareImagesPourModifs
//*********************************************************************************
$settings = prepareImagesPourModifs($s,$prod,$type_image,$actionDirecte);
$prod = $settings['prod']; //$prod peut avoir changé si on nettoie le suffixe
if($actionDirecte=='1'){
    $paramActionDirecte = '&actionDirecte=1';
}
else{
    $paramActionDirecte = '';
}
$ext_moyen = "gif";
if($type_image != "logo" && $type_image != "part" && $type_image != 'salon' ){
	$ext_moyen = "jpg";
}
?>
<html>
<head>
	<title>Interface de modification des images</title>
	<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
	<script type="text/javascript" language="javascript" src="/scripts/win_utils.js"></script>
	<script type="text/javascript" language="javascript">
		function reload_image(idprod){
			var now = new Date();
			document.images["produit_grand"].src ='../images_<?=$SITE_ID?>/<?=$settings['repImage']?>-g/<?=$prod?><?=$settings['suffixe']?>.<?=$ext_moyen?>?' + now.getTime();
			document.images["produit_moyen"].src ='../images_<?=$SITE_ID?>/<?=$settings['repImage']?>-p/<?=$prod?><?=$settings['suffixe']?>.<?=$ext_moyen?>?' + now.getTime();
			document.images["produit_petit"].src ='../images_<?=$SITE_ID?>/<?=$settings['repImage']?>-pp/<?=$prod?><?=$settings['suffixe']?>.gif?' + now.getTime();
		}

		function Change_net(){
			var net_actuelle = document.forms["Produit"].elements["net"].value;
			if(net_actuelle){
				net_actuelle = net_actuelle.substring(1,document.forms["Produit"].elements["net"].value.length);
			}
			else{
				net_actuelle = 0;
			}
			if(net_actuelle<=90){
				net = parseInt(net_actuelle) + 10;
				document.forms["Produit"].elements["net"].value = "+"+net;
			}
			else{
				document.forms["Produit"].elements["net"].value = "+"+100;
			}
		}

		function Change_con(){
			var con_actuelle = document.forms["Produit"].elements["con"].value;
			if(con_actuelle){
				con_actuelle = con_actuelle.substring(1,document.forms["Produit"].elements["con"].value.length);
			}
			else{
				con_actuelle = 0;
			}
			if(con_actuelle<=90){
				con = parseInt(con_actuelle) + 10;
				document.forms["Produit"].elements["con"].value = "+"+con;
			}
			else{
				document.forms["Produit"].elements["con"].value = "+"+100;
			}
		}

		function Change_lum(){
			var lum_actuelle = document.forms["Produit"].elements["lum"].value;
			if(lum_actuelle){
			}
			else{
				lum_actuelle = 1.3;
			}

			if(lum_actuelle<2){
				lum = parseFloat(lum_actuelle)+0.1;
				lum_test = ""+lum;
				lum_test2 = lum_test.substring(0,3);
				document.forms["Produit"].elements["lum"].value = lum_test2;
			}
			else{
				document.forms["Produit"].elements["lum"].value = 2;
			}
		}

		function Change_neg(){
			if(!document.forms["Produit"].elements["neg"].value){
				document.forms["Produit"].elements["neg"].value = "ok";
			}
			else{
				document.forms["Produit"].elements["neg"].value = "";
			}

		}

		function Change_rot(){
			if(document.forms["Produit"].elements["rot"].value == "0" || !document.forms["Produit"].elements["rot"].value){
				rotation = 0;
				signe = 1;
			}
			else{
				var tmp_rotation = document.forms["Produit"].elements["rot"].value;
				rotation = parseInt(tmp_rotation.substring(1,tmp_rotation.legth));
				var signe_tmp = tmp_rotation.substring(0,1);
				if(signe_tmp == "+"){
					signe = 1;
				}
				else{
					signe = 2;
				}
			}

			if(rotation >= 0 && rotation<90 && signe == 1){
				rotation = rotation + 90;
				document.forms["Produit"].elements["rot"].value = "+" + rotation;
			}
			else if(rotation < 180 && rotation >= 90 && signe == 1){
				rotation = rotation + 90;
				document.forms["Produit"].elements["rot"].value = "+" + rotation;
			}
			else if(rotation >= 180 && signe==1){
				rotation = 90;
				signe = 2;
				document.forms["Produit"].elements["rot"].value = "-"+rotation;
			}
			else{
				document.forms["Produit"].elements["rot"].value = "0";
			}
		}

		function Apercu(taille){
			document.forms["Produit"].elements["modif"].value = taille;
			var net = document.forms["Produit"].elements["net"].value;
			var con = document.forms["Produit"].elements["con"].value;
			var lum = document.forms["Produit"].elements["lum"].value;
			var neg = document.forms["Produit"].elements["neg"].value;
			var rot = document.forms["Produit"].elements["rot"].value;
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				var ratio = document.forms['Produit'].elements['varie_taille'].value;
<?php
}
?>
			url = "FicheSociete_TraiteImageProduit.php?net="+net+"&con="+con+"&lum="+lum+"&neg="+neg+"&rot="+rot+"&prod=<?=$prod?>&apercu=1&type_image=<?=$type_image?>&droit=<?=$droit?>&profil=<?=$profil?><?=$paramActionDirecte?>";
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				url = url + "&retaille_ratio="+ratio;
<?php
}
?>
			var apercu = window.open(url,'apercu','toolsbar=no scrollbars=yes resizable=yes '+centered_param(800,700));
			apercu.focus();
		}

		function recadrer(){
			url = "FicheSociete_ImageProduitRecadrer.php?filename=<?=$settings['file_tmp']?>&todo=recadrer&prod=<?=$prod?>&ext=<?=$settings['recadrageFileExtension']?>&type_image=<?=$type_image?>&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&profil=<?=$profil?><?=$paramActionDirecte?>";
			var fenetre = window.open(url,"recadrer",'toolsbar=no scrollbars=yes resizable=yes '+centered_param(800,600));
			fenetre.focus();
		}


		function Modifier(taille){
			document.forms["Produit"].elements["type_modif"].value="retouche";
			document.forms["Produit"].elements["modif"].value = taille;
			document.forms["Produit"].submit();
		}

		function Valider(){
			//document.forms["Produit"].elements["modif"].value = taille;
			var net = document.forms["Produit"].elements["net"].value;
			var con = document.forms["Produit"].elements["con"].value;
			var lum = document.forms["Produit"].elements["lum"].value;
			var neg = document.forms["Produit"].elements["neg"].value;
			var rot = document.forms["Produit"].elements["rot"].value;
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				var ratio = document.forms['Produit'].elements['varie_taille'].value;
<?php
}
?>
			url = "FicheSociete_TraiteImageProduit.php?net="+net+"&con="+con+"&lum="+lum+"&neg="+neg+"&rot="+rot+"&prod=<?=$prod?>&type_image=<?=$type_image?>&droit=<?=$droit?>&profil=<?=$profil?>&s=<?=$s?><?=$paramActionDirecte?>";
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				url = url + "&retaille_ratio="+ratio;
<?php
}
?>
			var apercu = window.open(url,'apercu','toolsbar=no scroll=yes '+centered_param(800,700));
			apercu.focus();
		}

		function Fermer_fenetre(){
			if( window.opener.saved ){
				window.opener.saved("<?=$prod?>",'edit');
				window.opener.focus();
			}else{
				window.opener.reload_image("<?=$prod?>");
			}
		}

		function FromVO(extension){
			url = "FicheSociete_ChangeImage.php?prod=<?=$prod?>&compil=1&ext="+extension+"&type_image=<?=$type_image?>&taille_rep=fo&fromVO=1&s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?><?=$paramActionDirecte?>";
			var fenetre = window.open(url,'recadre_<?=$prod?>','toolsbar=no '+centered_param(400,200));
			fenetre.focus();
		}

		function ouvrir_photoshop(id_prod){
			//alert("je vais ouvrir la photo url: http://<?=$_SERVER['HTTP_HOST']?>/images_<?=$SITE_ID?>/photo-g/"+id_prod+".jpg");
			url = "C:\\Program Files\\Adobe\\Photoshop CS\\Photoshop.exe";
			window.location.href=url;

		}

		function save_vo(){
			var net = document.forms["Produit"].elements["net"].value;
			var con = document.forms["Produit"].elements["con"].value;
			var lum = document.forms["Produit"].elements["lum"].value;
			var neg = document.forms["Produit"].elements["neg"].value;
			var rot = document.forms["Produit"].elements["rot"].value;
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				var ratio = document.forms['Produit'].elements['varie_taille'].value;
<?php
}
?>

			url = "FicheSociete_TraiteImageProduit.php?net="+net+"&con="+con+"&lum="+lum+"&neg="+neg+"&rot="+rot+"&prod=<?=$prod?>&type_image=<?=$type_image?>&change_vo=1&droit=<?=$droit?>&profil=<?=$profil?>&actionDirecte=<?php echo $actionDirecte;?>";
<?php
if($type_image == "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
				url = url + "&retaille_ratio="+ratio;
<?php
}
?>
			var apercu = window.open(url,'apercu','toolsbar=no scroll=yes '+centered_param(800,600));
			apercu.focus();
		}

		function change_taille(valeur){
			var taille_change = document.forms['Produit'].elements['varie_taille'].value;
			if(valeur == "+"){
				taille_change = parseInt(taille_change)+10;
			}
			else{
				taille_change = parseInt(taille_change)-10;
			}
			document.forms['Produit'].elements['varie_taille'].value = taille_change;
		}


	</script>
</head>
<body onClose="Fermer_fenetre()" class="fondGris text_10" style="width:100%">
<?php
$__GLOB__->NoteDebug->Calque();
echo $__GLOB__->NoteDebug->Wiki('modif_image_produit', 2);
?>
<form name="Produit" action="FicheSociete_TraiteImageProduit.php" enctype="multipart/form-data" method="POST">
	<center>
		<h3>Gestion des images</h3>
		<table height="80%" valign="middle" align="center">
			<tr>
				<td>
					<table cellpadding="10">
						<tr>
							<td valign="middle" align="center">
								<table style="border:2px solid #C0C0C0">
									<tr>
										<td colspan="2" align="center"><input type="button" value="Recadrer" onClick="recadrer()" style="width:100%" /></td>
									</tr>
									<tr>
										<td align="right"><input type="button" value="Net" OnClick="Change_net()" style="width:40px" /></td>
										<td><input type="text" size="6" name="net" value="" /></td>
									</tr>
									<tr>
										<td align="right"><input type="button" value="Con" OnClick="Change_con()" style="width:40px" /></td>
										<td><input type="text" size="6" name="con" value="" /></td>
									</tr>
									<tr>
										<td align="right"><input type="button" value="Lum" onClick="Change_lum()" style="width:40px" /></td>
										<td><input type="text" size="6" name="lum" value="" /></td>
									</tr>
									<tr>
										<td align="right"><input type="button" value="Neg" onClick="Change_neg()" style="width:40px" /></td>
										<td><input type="text" size="6" name="neg" value=""></td>
									</tr>
									<tr>
										<td align="right"><input type="button" value="Rot" OnClick="Change_rot()" style="width:40px" /></td>
										<td><input type="text" size="6" name="rot" value=""/></td>
									</tr>
									<tr>
										<td colspan="2" align="center"><input type="button" value="Aperçu" OnClick="Apercu()"  style="width:100%" /></td>
									</tr>
<?php
$basedirtest = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$settings['repImage']."-vo/";
$dir = opendir($basedirtest);
while($file = readdir($dir)){
	if($type_image == "logo"){
		if(preg_match("/^".$prod.$settings['suffixe']."\.([A-Za-z]{3,4})$/",$file,$tok)){
			$ext = $tok[1];
			break;
		}
	}
	else if($type_image == "part" || $type_image == 'salon' ){
		if(preg_match("/^".$prod."\.([A-Za-z]{3,4})$/",$file,$tok)){
			$ext = $tok[1];
			break;
		}
	}
	else{
		if( preg_match("/^".$prod."\.([a-zA-Z]{3,4})$/", $file,$tok) ){
			$ext = $tok[1];
			break;
		}
	}
}
closedir($dir);
$basedir = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID;
$basedirAffichageImage = "https://".make_url_site('En',"www")."/images_".$SITE_ID;
if($type_image == "logo"){
	$num_image = $prod.$settings['suffixe'];
}
elseif ($type_image == "part" || $type_image == 'salon' ){
	$num_image = $prod;
}
else{
	$num_image = $prod;
}
$url_vo = $basedir."/".$settings['repImage']."-vo/".$num_image.".".$ext;
$fich_vo = $num_image.".".$ext;
$url_g = $basedir."/".$settings['repImage']."-g/".$num_image.".";
$url_g_afficheImage = $basedirAffichageImage."/".$settings['repImage']."-g/".$num_image.".".(($type_image=="logo" || $type_image=="part" || $type_image == 'salon')?"gif":"jpg");
$url_p = $basedir."/".$settings['repImage']."-p/".$num_image.".";
$url_p_afficheImage = $basedirAffichageImage."/".$settings['repImage']."-p/".$num_image.".";
if($type_image != "logo" && $type_image != "part" && $type_image != 'salon'){
	$url_p .= "jpg";
	$url_g .= "jpg";
	$fich_p = $num_image.".jpg";
	$fich_g = $num_image.".jpg";
	$url_p_afficheImage .= "jpg";
}
else{
	$url_p .= "gif";
	$url_g .= "gif";
	$fich_p = $num_image.".gif";
	$fich_g = $num_image.".gif";
	$url_p_afficheImage .= "gif";
}
$url_pp = $basedir."/".$settings['repImage']."-pp/".$num_image.".gif";
$fich_pp = $num_image.".gif";
$url_pp_afficheImage = $basedirAffichageImage."/".$settings['repImage']."-pp/".$num_image.".gif";
if(file_exists($url_vo)){
?>
									<tr>
										<td colspan="2" align="center"><input type="button" value="From VO" onClick="FromVO('<?=$ext?>')"  style="width:100%" /></td>
									</tr>
<?php
}
?>
								</table>
							</td>
							<td align="center" valign="bottom">
								<table cellpadding="20px" style="border:2px solid #C0C0C0">
									<tr>
										<td align="left" rowspan="2">
<?php
if(file_exists($url_g)){
	$poids = filesize($url_g);
	list($width_g, $height_g) = getimagesize($url_g);
?>
											<?=round($poids/1024)?>Ko - <?=$width_g?>x<?=$height_g?>
<?php
}
?>
											<br/>
											<img src="<?=$url_g_afficheImage?>" border="0" name="produit_grand" />
										</td>
										<td align="left" valign="top" >
<?php
if(file_exists($url_p)){
	$poids = filesize($url_p);
	list($width_p, $height_p) = getimagesize($url_p);
}
?>
											<?=round($poids/1024)?>Ko - <?=$width_p?>x<?=$height_p?>
											<br/>
											<img src="<?=$url_p_afficheImage?>" border="0" name="produit_moyen" />
										</td>
									</tr>
									<tr>
										<td align="left" valign="top">
<?php
if(file_exists($url_pp)){
	$poids = filesize($url_pp);
	list($width_pp, $height_pp) = getimagesize($url_pp);
}
?>
											<?=round($poids/1024)?>Ko - <?=$width_pp?>x<?=$height_pp?>
											<br/>
											<img src="<?=$url_pp_afficheImage?>" border="0" name="produit_petit" />
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td align="center" valign="top">
<?php
if($type_image ==  "logo" || $type_image == "part" || $type_image == 'salon' ){
?>
								<table>
									<tr>
										<td><input type="button" name="plus_taille" value="+" onClick="change_taille('+')" /></td>
										<td><input type="button" name="moins_taille" value="-" onClick="change_taille('-')" /></td>
										<td><input type="text" name="varie_taille" value="0" /></td>
									</tr>
								</table>
<?php
}
?>
								<table class="cadre2px" cellpadding="10">
									<tr>
										<td>
											<input type="button" value="ENREGISTRER" onClick="Valider()" />
											<input type="button" name="save" value="Enregistrer comme VO" onClick="save_vo()" />
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
<?php
if($type_image == "logo"){
	$identifiant = "IDLogo";
	$identif = "FileLogo";
	$image = $s;
}
else{
	$identifiant = "IDPress";
	$identif = "FilePress";
	$image = $prod;
}
?>
	</center>
	<input type="hidden" name="droit" value="<?=$droit?>" />
	<input type="hidden" name="profil" value="<?=$profil?>" />
	<input type="hidden" value="" name="modif" />
	<input type="hidden" value="<?=$prod?>" name="prod" />
	<input type="hidden" value="" name="type_modif" />
	<input type="hidden" name="type_image" value="<?=$type_image?>" />
</form>
<?php
$__GLOB__->NoteDebug->Affiche();
?>
</body>
</html>
