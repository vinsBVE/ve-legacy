<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");

$tools = new OutilsDeModification();
$waitSearch = new waitSearch("Traitement des images en cours... Veuillez patienter");
$ext_modif="Modification";
?>
<html>
<head>
	<title>Traitement des images</title>
	<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
	<script type="text/javascript">
		function fermer(){
			try{
				if( window.opener.window.opener.saved ){
					window.opener.window.opener.focus();
					window.opener.window.opener.saved("<?=$prod?>",'edit');
				}
				else{
					window.opener.window.opener.location.reload();
				}
				window.opener.close();
				window.close();
			}
			catch(e){
				try{
					window.opener.location.reload();
					window.close();
				}
				catch(e){

				}
			}
		}

		function fermer_this(){
			window.close();
		}
	</script>
	<?=$waitSearch->getHtmlHead()?>
</head>
<body class="fondGris text_gris_10">
<?php
	echo $waitSearch->getHtmlBody();
	if ($apercu) {
		echo $waitSearch->sortir("préparation de l\'apperçu..."); flush();
	}
	flush();
	//LLE 2007/03/23 Script utilisé pour enregistrer les images modifiées via l'outil de retouche d'image
	//il y a 4 types principaux d'images retaillables : des images de communiqués de presse, des logos de société, des images produits et des logo attachés aux partenaires
	//pour acceder à l'interface des partenaires : https://admin.directindustry.com/restricted/modifier_part_form.php?idcom=5&todo=voir_com&AssoComFr=Nathalie
	if($type_image == "part"){
		$rep_image = "parution/parution";
	}
	else{
		$rep_image = $type_image;
	}
	if($type_image == "press" || $type_image == "part"){
		$rad_image = $prod;
	}
	else{
		//en droit=on on veut modifier les logos directement
		if ($type_image == "logo" && droit_di($droit) && !$tools->isModified('Societe',$s,'ModifLogo')){
			$suffixe = "";
		}
		else{
			$suffixe = "Modification";
			if (!$profil){
				$profil = 'ON';
			}
			elseif($type_image=='logo'){
				//mise à jour de la table modifSocieteStand
				$champs = array('ModifLogo'=>'1');
				$tools->majModifSocieteStand($s, $champs, $profil);
			}
		}
		$rad_image = $prod.$suffixe;
	}
	$basedir = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID;
	$isValidPath = PHPExec::isValidAbsolutePath($basedir);
	$net = preg_replace("/ /","",$net);
	$ext_moyen = "jpg";
	if($type_image == "logo" || $type_image=="part"){
		$ext_moyen = "gif";
		$src_g = $basedir."/".$rep_image."-g/".$rad_image.".gif";
	}
	else{
		$src_b = $basedir."/".$rep_image."-b/".$rad_image.".jpg";
		$src_g = $basedir."/".$rep_image."-g/".$rad_image.".jpg";
	}
	$src_p = $basedir."/".$rep_image."-p/".$rad_image.".".$ext_moyen;
	$src_pp = $basedir."/".$rep_image."-pp/".$rad_image.".gif";
	if(file_exists($src_b)){
		$img_b = new DiPopImageNe($src_b);
	}
	else{
		$img_b = false;
	}
	$img_g = new DiPopImageNe($src_g);
	$img_p = new DiPopImageNe($src_p);
	$img_pp= new DiPopImageNe($src_pp);
	if($apercu){
		switch ($type_image){
			case "logo":
				$dest_p = $basedir."/".$rep_image."-p/tmp/".$rad_image.".gif";
				$dest_pp = $basedir."/".$rep_image."-pp/tmp/".$rad_image.".gif";
				$dest_g = $basedir."/".$rep_image."-g/tmp/".$rad_image.".gif";
				break;
			case "press":
				$dest_b = $basedir."/".$rep_image."-b/".$prod.".apercu.jpg";
				$dest_g = $basedir."/".$rep_image."-g/".$prod.".apercu.jpg";
				$dest_p = $basedir."/".$rep_image."-p/".$prod.".apercu.jpg";
				$dest_pp = $basedir."/".$rep_image."-pp/".$prod.".apercu.gif";
				break;
			case "part":
				$dest_g = $basedir."/".$rep_image."-g/".$prod.".apercu.gif";
				$dest_p = $basedir."/".$rep_image."-p/".$prod.".apercu.gif";
				$dest_pp = $basedir."/".$rep_image."-pp/".$prod.".apercu.gif";
				break;
			default:
				die("Erreur dans le type de fichier - votre correspondant n'est pas disponible");
		}
	}
	else{
		switch ($type_image){
			case "logo":
				$dest_p = $basedir."/".$rep_image."-p/".$rad_image.".gif";
				$dest_pp = $basedir."/".$rep_image."-pp/".$rad_image.".gif";
				$dest_g = $basedir."/".$rep_image."-g/".$rad_image.".gif";
				$dest_p_ligne = $basedir."/".$rep_image."-p/".$prod.".gif";
				$dest_pp_ligne = $basedir."/".$rep_image."-pp/".$prod.".gif";
				$dest_g_ligne = $basedir."/".$rep_image."-g/".$prod.".gif";
				break;
			case "press":
				$dest_b = $basedir."/".$rep_image."-b/".$prod.".jpg";
				$dest_g = $basedir."/".$rep_image."-g/".$prod.".jpg";
				$dest_p = $basedir."/".$rep_image."-p/".$prod.".jpg";
				$dest_pp = $basedir."/".$rep_image."-pp/".$prod.".gif";
				break;
			case "part":
				$dest_g = $basedir."/".$rep_image."-g/".$prod.".gif";
				$dest_p = $basedir."/".$rep_image."-p/".$prod.".gif";
				$dest_pp = $basedir."/".$rep_image."-pp/".$prod.".gif";
				break;
			default:
				die("Erreur dans le type de fichier - votre correspondant n'est pas disponible");
		}
	}
	$out = '';
	if($net){
		if($img_b){
			$img_b->change_nettete($net);
		}
		$img_g->change_nettete($net);
		$img_p->change_nettete($net);
		$img_pp->change_nettete($net);
		$out.=' netteté:'.trim($net);
	}
	if($con){
		if($img_b){
			$img_b->change_contraste($con);
		}
		$img_g->change_contraste($con);
		$img_p->change_contraste($con);
		$img_pp->change_contraste($con);
		$out.=' contraste:'.trim($con);
	}
	if($lum){
		if($img_b){
			$img_b->change_luminosite($lum);
		}
		$img_g->change_luminosite($lum);
		$img_p->change_luminosite($lum);
		$img_pp->change_luminosite($lum);
		$out.=' luminosite:'.trim($lum);
	}
	if($neg){
		if($img_b){
			$img_b->change_negatif();
		}
		$img_g->change_negatif();
		$img_p->change_negatif();
		$img_pp->change_negatif();
		$out.=' negatif:'.trim($neg) ;
	}
	if($rot){
		if($img_b){
			$img_b->change_rotation($rot);
		}
		$img_g->change_rotation($rot);
		$img_p->change_rotation($rot);
		$img_pp->change_rotation($rot);
		$out.=' rotation:'.trim($rot);
	}
	if($retaille_ratio){
		$ratio_taille = 1;
		if($retaille_ratio!=0){
			$ratio_taille = 1+($retaille_ratio/100);
		}
		if($type_image == "logo"){
			$param2 = 1;
		}
		else{
			$param2 = 0;
		}
		$img_g->retailler_ratio($ratio_taille,$param2);
		$img_p->retailler_ratio($ratio_taille,$param2);
		$img_pp->retailler_ratio($ratio_taille,$param2);
		$out.=' retaille:'.trim($retaille_ratio);
	}
	if ($out!='') {
		echo $waitSearch->sortir($out); flush();
	}
	flush();
	if($img_b){
		$img_b->save($dest_b);
		if($apercu){
			list($wS,$hS) = getimagesize($src_b);
			$sizeS = round(filesize($src_b)/1024) . "ko";
			list($wD,$hD) = getimagesize($dest_b);
			$sizeD = round(filesize($dest_b)/1024) . "ko";
			echo "
				<table border=0 style='font-size:10px;font-family:verdana' align='center'>
					<tr>
						<td>
							<a href='/images_".$SITE_ID."/".$rep_image."-b/".$rad_image.".jpg'>$sizeS - $wS x $hS</a>
						</td>
						<td valign='middle'>-&gt;</td>
						<td>";
			if($type_image == "press"){
				echo "
							<a href='/images_".$SITE_ID."/".$rep_image."-b/".$prod.".apercu.jpg' target='_blank'>
								$sizeD - $wD x $hD
							</a>";
			}
			else if($type_image == "photo"){
				echo "
							<a href='/images_".$SITE_ID."/".$rep_image."-b/tmp/".$rad_image.".jpg' target='_blank'>
								$sizeD - $wD x $hD
							</a>";
			}
			echo "
						</td>
					</tr>
				</table><br>";

		}
	}
	else{
		echo "\tB/  <font color='red'>Pas d'image big. <br></font>\n";
	}
	flush();
	if(file_exists($src_g)){
		$img_g->save($dest_g);
		if($apercu){
			if($type_image=="press" || $type_image == "part"){
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-g/'.$prod.'.'.$ext_moyen;
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-g/'.$prod.'.apercu.'.$ext_moyen;
			}
			else{
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-g/'.$rad_image.'.'.$ext_moyen;
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-g/tmp/'.$rad_image.'.'.$ext_moyen;
			}
			afficheImage($src_pp, $dest_pp, $urlGauche, $urlDroite);
		}
		else{
			if($type_image == "logo" && droit_di($droit)){
				//on copie les nouvelles images en version "ligne"
				if( $isValidPath ){
					$img_g->copy_image($dest_g, $dest_g_ligne);
				}
				else{
					PHPExec::notifyValidationError(); //Send an e-mail with errors
				}
			}
		}
	}
	else{
		echo "\tG/  <font color='red'>Pas d'image grande. '$src_g'<br></font>\n";
	}

	if(file_exists($src_p)){
		$img_p->save($dest_p);
		if($apercu){
			if($type_image=="press" || $type_image == "part"){
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-p/'.$prod.'.'.$ext_moyen;
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-p/'.$prod.'.apercu.'.$ext_moyen;
			}
			else{
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-p/'.$rad_image.'.'.$ext_moyen;
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-p/tmp/'.$rad_image.'.'.$ext_moyen;
			}
			afficheImage($src_pp, $dest_pp, $urlGauche, $urlDroite);
		}
		else{
			if($type_image == "logo" || $type_image == "part"){
				$logo_p = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$rep_image."-p/".$rad_image.".gif";
				if($CONTEXT != "DEV"){
					$type_export="logo";
					if($type_image == "part"){
						$type_export="part";
					}
				}
			}
			if($type_image == "logo" && droit_di($droit)){
				//on copie les nouvelles images en version "ligne"
				if( $isValidPath ){
					$img_p->copy_image($dest_p, $dest_p_ligne);
				}
				else{
					PHPExec::notifyValidationError(); //Send an e-mail with errors
				}
			}
		}
	}
	else{
		echo "\tP/  <font color='red'>Pas d'image petite. '$src_p'<br></font>\n";
	}
	if(file_exists($src_pp)){
		$img_pp->save($dest_pp);
		if($apercu){
			if($type_image=="press" || $type_image == "part"){
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-pp/'.$prod.'.gif';
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-pp/'.$prod.'.apercu.gif';
			}
			else{
				$urlGauche = '/images_'.$SITE_ID.'/'.$rep_image.'-pp/'.$rad_image.'.gif';
				$urlDroite = '/images_'.$SITE_ID.'/'.$rep_image.'-pp/tmp/'.$rad_image.'.gif';
			}
			afficheImage($src_pp, $dest_pp, $urlGauche, $urlDroite);
		}
		else{
			if($type_image == "logo" && droit_di($droit)){
				//on copie les nouvelles images en version "ligne"
				if( $isValidPath ){
					$img_pp->copy_image($dest_pp, $dest_pp_ligne);
				}
				else{
					PHPExec::notifyValidationError(); //Send an e-mail with errors
				}
			}
		}
	}
	else{
		echo "\tPP/  <font color='red'>Pas d'image toute petite (pp). '$src_pp'<br></font>\n";
	}
	flush();
	echo "<!--change_vo".$change_vo."-->";
	if($change_vo == 1){
		include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_ChangeVO.php");
	}
	if(!$apercu){
?>
		<script type="text/javascript">fermer();</script>
<?php
	}
	echo $waitSearch->cacher();
?>
</body>
</html>
<?php

function afficheImage($src, $dest, $urlGauche, $urlDroite){
	list($wS,$hS) = getimagesize($src);
	$sizeS = round(filesize($src)/1024)."ko";
	list($wD,$hD) = getimagesize($dest);
	$sizeD = round(filesize($dest)/1024)."ko";
	echo '
		<table border="0" style="font-size:10px;font-family:verdana" align="center">
			<tr>
				<td align="center">
					'.$sizeS.' - '.$wS.' x '.$hS.'</a>
				</td>
				<td valign="middle" rowspan="2">-&gt;</td>
				<td align="center">
					'.$sizeD.' - '.$wD.' x '.$hD.'</a>
				</td>
			</tr>
			<tr>
				<td align="right">
					<img src="'.$urlGauche.'">
				</td>
				<td align="left">
					<img src="'.$urlDroite.'">
				</td>
			</tr>
		</table>
		<br>';
	flush();
}
?>
