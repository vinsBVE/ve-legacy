<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/select_video.inc.php");
$debUrl = '/home/dirind/www/'.$SITE_NAME;

if($action=="suppNoProd"){
	if($param!=''){
		foreach($param as $video){
			$tmp = explode('.',$video);
			$id[] = $tmp[0];
			supprimerFichierVideo($video);
		}
		$sql = "DELETE FROM videoProduit WHERE ID IN('".implode("', '",$id)."');";
		mysql_load_balanced_query($sql);
	}
	header('Location: select_video_verification.php');
}
elseif($action=="suppNoId"){
	if($param!=''){
		foreach($param as $video){
			supprimerFichierVideo($video);
		}
	}
	header('Location: select_video_verification.php');
}
elseif($action=="corrigerBase"){
	if($param!=''){
		$tmp = explode('_',$param);
		$id = $tmp[0];
		$ext= $tmp[1];
		$sql = "UPDATE videoProduit SET `extVO` = '".$ext."' WHERE ID='".$id."';";
		mysql_load_balanced_query($sql);

	}
	header('Location: select_video_verification.php');
}
elseif($action=="dedoublonneVideo"){

	if($param!=''){
		//echo "<br>nb:".count($param);
		foreach($param as $video){
			$sql = "DELETE FROM videoProduit WHERE ID = '$video';";
			mysql_load_balanced_query($sql);
		}
	}
	header('Location: select_video_verification.php');
}
elseif($action=="supprimerDoublon"){

	if($param!=''){
		$sql = "DELETE FROM videoProduit WHERE ID = '$param';";
		mysql_load_balanced_query($sql);
	}
	header('Location: select_video_verification.php');
}
elseif($action=="remplacerLesFlvParVo"){

	if($param!=''){
		//echo "<br>nb:".count($param);
		foreach($param as $idVideo){
			copy ("$debUrl/video_$SITE_ID/video-vo/$idVideo.flv", "$debUrl/video_$SITE_ID/video-flv/$idVideo.flv");
		}
	}
	header('Location: select_video_verification.php');
}
elseif($action=="remplacerFlvParVo"){

	if($param!=''){
		copy("$debUrl/video_$SITE_ID/video-vo/$param.flv", "$debUrl/video_$SITE_ID/video-flv/$param.flv");
	}
	header('Location: select_video_verification.php');
}
else{

	// Inclusion du lecteur video si on en a besoin.
	include_once("$debUrl/restricted/traitementVideo.class.php");
	include_once("$debUrl/restricted/lecteurVideo.class.php");
    include_once("$debUrl/restricted/nifty/divArrondie.class.php");

	$lecteur = new lecteurVideo('lecteurVideo');
	$divArr = new divArrondie(array('noVo', 'noId', 'noId2', 'noProd', 'doublonVideo', 'toutPiti', 'toutGros', 'flvPlusGros'));

	?>
	<html>
	<head>
		<title>VIDEO</title>
		<link href="/scripts/global.css.php" rel="stylesheet" type="text/css">
		<?=$lecteur->getHEAD()?>
		<?=$divArr->getHtmlHead();?>
	</head>
	<body bgcolor="#BABABA">
	<?=$lecteur->getLecteurVideoBody()?>



	<?php
	//1//
	//récupération	des id et extention videos
	$sql = "
			SELECT v.ID, v.extVO, v.idProduit, v.langue
			FROM videoProduit v
			INNER JOIN Produit p ON v.idProduit=p.ID
			WHERE v.typeVideo = 'produit';";
	$outNoVo = "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outNoVo.= mysql_num_rows($res)." videos au total<br>";
	$cptNoVo = 0;
	$tmp = '';
	while($lig = mysql_fetch_assoc($res)){
		if(!file_exists("../video_$SITE_ID/video-vo/".$lig['ID'].".".$lig['extVO'])){
			$hidNoVo.= "<input type='hidden' name='param[]' value='".$lig['ID'].".".$lig['extVO']."'>\n";
			$tmp.= "<a 	".$lecteur->getOnClick($lig['ID'], $lig["idProduit"], $lig["langue"])." >
						".$lig['ID'].".".$lig['extVO']."
					</a>&nbsp;\n";
			$cptNoVo++;
		}
	}
	$outNoVo.= $cptNoVo." videos sans fichiers<br>";
	$outNoVo.= $tmp;
	?>



	<?php
	//2//
	//récupération	des id et extention videos
	$outNoId2= "";
	$outNoId = "";
	$adresse = "../video_$SITE_ID/video-vo/";
	$adresseflv = "../video_$SITE_ID/video-flv/";
	$dossier = opendir($adresse);
	$cptNbFich = 0;
	$cptNbMauvaisExt = 0;
	$cptNbSansEntree = 0;
	$outTmp='';
	$outTmp2='';
	while ($fichier = readdir($dossier)){
		if ($fichier!="." && $fichier!=".." && mb_strpos($fichier, '.deleted', 0, PROJECT_CHARSET) === false) {
			$cptNbFich++;
			$tmp = explode('.',$fichier);
			$ext = array_pop($tmp);
			$id = implode('',$tmp);
			$sql = "
				SELECT v.ID, v.extVO, v.idProduit, v.langue
				FROM videoProduit v
				WHERE v.ID='".$id."'";
			$res = mysql_load_balanced_query($sql);
			$extDiff = '';
			$lig='';
			if(mysql_num_rows($res)!=0){
				$lig = mysql_fetch_assoc($res);
				if($ext!=$lig['extVO']){
					$outTmp2.= "<a href='".$adresse.$id.".".$ext."' style='width:65px'>$id.$ext</a>
								<a style='width:150px;' href='?action=suppNoId&param[]=".$id.".".$ext."'>
									(supprimer $id.$ext)
								</a>";
					if(file_exists($adresseflv.$id.".flv")){
						$outTmp2.= " - <a 	style='width:75px'
											".$lecteur->getOnClick($id, $lig["idProduit"], $lig["langue"]).">
											voir le flv
										</a> - ";
					}
					else{
						$outTmp2.= " - <span style='width:75px; color:red;'>pas de flv</span> - ";
					}
					$outTmp2.= "<span style='width:100px;' >(".$lig['extVO']." en base)</span> - ";
					$outTmp2.= "<a 	style='width:100px;'
									href='?action=corrigerBase&param=".$id."_".$ext."' >corriger la base</a>";
					$autreExtensions = getAutresExtensions($id,$ext);
					foreach($autreExtensions as $autresExt){
						$outTmp2.= " - <a style='width:70px;' href='".$adresse.$id.".".$autresExt."'>
											$id.$autresExt
										</a>";
					}
					$outTmp2.= "<br>";
					$cptNbMauvaisExt++;
				}
			}
			else{
				$hidNoId.= "<input type='hidden' name='param[]' value='".$id.".".$ext."'>\n";
				$outTmp.= "<a href='".$adresse.$fichier."' target='_blank'>".$fichier." </a>&nbsp;\n ";
				$cptNbSansEntree++;
			}
		}
	}
	$outNoId.= $cptNbFich." Fichiers au total<br>";
	$outNoId2.= $cptNbFich." Fichiers au total<br>";
	$outNoId.= $cptNbSansEntree." Fichiers sans correspondances en base<br>";
	$outNoId.= $outTmp."<br>";
	$outNoId2.= $cptNbMauvaisExt." Fichiers avec une extension différent de celle de la base<br>";
	$outNoId2.= $outTmp2;
	closedir($dossier);
	?>



	<?php
	//récupération	Videos sans produit associé
	$sql = "
		SELECT v.ID, v.extVO, 1 as requete
		FROM videoProduit v
		WHERE v.idProduit='0'
		  AND v.typeVideo = 'produit'
	UNION
		SELECT v.ID, v.extVO, 2 as requete
		FROM videoProduit v
		WHERE v.typeVideo = 'produit'
		  AND v.idProduit NOT IN (SELECT ID FROM Produit);";
	$outNoProd= "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outNoProd.= mysql_num_rows($res)." videos<br>";
	while($lig = mysql_fetch_assoc($res)){
		$hidNoProd.= "<input type='hidden' name='param[]' value='".$lig['ID'].".".$lig['extVO']."'>\n";
		$outNoProd.= "	<a href='../video_$SITE_ID/video-vo/".$lig['ID'].".".$lig['extVO']."'>
							".$lig['ID'].".".$lig['extVO'].($lig['requete']=='1' ? '*' : '')."
						</a>&nbsp;\n";
	}
	?>




	<?
	//doublons de video
	$sql = "SELECT p.refSociete, v.idProduit, v.langue, count(v.id) as nb
			FROM videoProduit v
			INNER JOIN Produit p ON v.idProduit=p.ID
			WHERE v.typeVideo = 'produit'
			GROUP BY v.idProduit, v.langue
			HAVING nb>1
			ORDER BY p.refSociete ASC, nb DESC;
			";
	$outDoublonVideo = "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outDoublonVideo.= mysql_num_rows($res)." doublons au total<br>";
	$cptVideo = 0;
	$cptDoublonVideo = 0;
	$cptDoublonVideoIdentiques = 0;
	$tmp = '<table border="0" width="100%"><tr  bgcolor="#DDDDDD"><td>Société</td><td>produit</td><td>langue</td><td width="*">Nombre de video</td></tr>';
	while($lig = mysql_fetch_assoc($res)){
		$sql2 = "
				SELECT v.id, v.idProduit, v.langue
				FROM videoProduit v
				WHERE v.typeVideo = 'produit' AND v.idProduit = '".$lig['idProduit']."' and v.langue='".$lig['langue']."'
				";
		$res2 = mysql_load_balanced_query($sql2);
		$tmp2 = '';
		$taille = 0;
		$premierPassage = true;
		$taillesIdentiques = true;
		while($lig2 = mysql_fetch_assoc($res2)){
			$taille = filesize("../video_$SITE_ID/video-flv/".$lig2['id'].".flv");
			if ($premierPassage) {
				$memTaille = $taille;
			}
			else{
				if($taillesIdentiques)
					if ($memTaille == $taille){
						$taillesIdentiques = true;
					}
					else{
						$taillesIdentiques = false;
					}
			}
			$tmp2.=" -
					<a ".$lecteur->getOnClick($lig2["id"], $lig2["idProduit"], $lig2["langue"]).">
						voir
					</a>
					|
					<a href=\"?action=supprimerDoublon&param=".$lig2["id"]."\">
						supprimer
					</a>
					(".$lig2["id"].".flv ".$taille.")
					";
			if($taillesIdentiques){
				if (!$premierPassage) $hidDoublonVideo.= "<input type='hidden' name='param[]' value='".$lig2["id"]."'>\n";
				$cptDoublonVideoIdentiques++;
			}
			else{
				$cptDoublonVideo++;
			}
			$premierPassage = false;
			$cptVideo++;
		}
		if(!$taillesIdentiques){
			$tmp2.= "<span style='color:red'>Problème de taille</span>";
		}
		$tmp.= "<tr>
		<td>".$lig['refSociete']."</td>
		<td>".$lig['idProduit']."</td>
		<td>".$lig['langue']."</td>
		<td>".$lig['nb'].$tmp2."</td>
		</tr>";
	}
	$tmp.= "</table>";
	$outDoublonVideo.= "<br>identiques: $cptDoublonVideoIdentiques, différentes: $cptDoublonVideo, total: $cptVideo";
	$outDoublonVideo.= $tmp;
	?>



	<?php
	//flv online tout petits
	if(!$tailleTouPiti) $tailleTouPiti = 100;
	$sql = "
		SELECT v.ID, v.idProduit, v.langue
		FROM videoProduit v
		INNER JOIN Produit p ON v.idProduit=p.ID
		WHERE v.statut = 1
		  AND v.typeVideo = 'produit';";
	$outTouPiti = "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outTouPiti.= mysql_num_rows($res)." videos au total<br>";
	$cptTouPiti = 0;
	$tmp = '';
	while($lig = mysql_fetch_assoc($res)){
		$taille = sprintf("%u", filesize("$debUrl/video_$SITE_ID/video-flv/".$lig['ID'].".flv"));
		if($taille<$tailleTouPiti*1024){
			$infos = traitementVideo::getInfos("$debUrl/video_$SITE_ID/video-flv/".$lig['ID'].".flv");
			$tmp.= "<br><a 	".$lecteur->getOnClick($lig['ID'], $lig["idProduit"], $lig["langue"])." >
						video ".$lig['ID']." taille:".humanReadableFileSize($taille)."
					</a>&nbsp;\n(".$infos['video']['dimension']['w']."x".$infos['video']['dimension']['h'].")";
			$cptTouPiti++;
		}
	}
	$outTouPiti.= $cptTouPiti." videos dont la taille est inferieure à ".($tailleTouPiti)."Ko<br>";
	$outTouPiti.= ' <a href="?tailleTouPiti=10">10Ko</a> -';
	$outTouPiti.= ' <a href="?tailleTouPiti=100">100Ko</a> -';
	$outTouPiti.= ' <a href="?tailleTouPiti=500">500K0</a> -';
	$outTouPiti.= ' <a href="?tailleTouPiti=1024">1Mo</a> -';
	$outTouPiti.= ' <a href="?tailleTouPiti=10240">10Mo</a> -';
	$outTouPiti.= $tmp;
	?>



	<?php
	//flv online tout grands
	if(!$tailleTouGros) $tailleTouGros = 50;
	$sql = "
		SELECT v.ID, v.idProduit, v.langue
		FROM videoProduit v
		INNER JOIN Produit p ON v.idProduit=p.ID
		WHERE v.statut = 1 AND v.typeVideo = 'produit';";
	$outTouGros = "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outTouGros.= mysql_num_rows($res)." videos au total<br>";
	$cptTouGros = 0;
	$tmp = '';
	while($lig = mysql_fetch_assoc($res)){
		$taille = sprintf("%u", filesize("../video_$SITE_ID/video-flv/".$lig['ID'].".flv"));
		if($taille>$tailleTouGros*1024*1024){
			$infos = traitementVideo::getInfos("$debUrl/video_$SITE_ID/video-flv/".$lig['ID'].".flv");
			$tmp.= "<br><a 	".$lecteur->getOnClick($lig['ID'], $lig["idProduit"], $lig["langue"])." >
						video ".$lig['ID']." taille:".humanReadableFileSize($taille)."
					</a>&nbsp;\n(".$infos['video']['dimension']['w']."x".$infos['video']['dimension']['h'].")";
			$cptTouGros++;
		}
	}
	$outTouGros.= $cptTouGros." videos dont la taille est superieure à ".($tailleTouGros)."Mo<br>";
	$outTouGros.= ' <a href="?tailleTouGros=10">10Mo</a> -';
	$outTouGros.= ' <a href="?tailleTouGros=25">25Mo</a> -';
	$outTouGros.= ' <a href="?tailleTouGros=50">50Mo</a> -';
	$outTouGros.= ' <a href="?tailleTouGros=100">100Mo</a> -';
	$outTouGros.= ' <a href="?tailleTouGros=1024">1Go</a> -';

	$outTouGros.= $tmp;
	?>




	<?php
	//flv plus gros que les flv originaux
	$sql = "
		SELECT v.ID, v.idProduit, v.langue
		FROM videoProduit v
		INNER JOIN Produit p ON v.idProduit=p.ID
		WHERE v.statut = 1
		  AND v.extVO LIKE 'flv'
		  AND v.typeVideo = 'produit';";
	$outOrigFlv = "<i>$sql</i><br>";
	$res = mysql_load_balanced_query($sql);
	$outOrigFlv.= mysql_num_rows($res)." videos originales au format flv<br>";
	$cptOrigFlvPlusGros = 0;
	$totalEconomie = 0;
	$tmp="<table cellpadding='0' cellspacing='0'>";
	while($lig = mysql_fetch_assoc($res)){
		$tailleVo = sprintf("%u", filesize("$debUrl/video_$SITE_ID/video-vo/".$lig['ID'].".flv"));
		$infosVo = traitementVideo::getInfos("$debUrl/video_$SITE_ID/video-vo/".$lig['ID'].".flv");
		$tailleFlv= sprintf("%u", filesize("$debUrl/video_$SITE_ID/video-flv/".$lig['ID'].".flv"));
		$infosFlv = traitementVideo::getInfos("$debUrl/video_$SITE_ID/video-flv/".$lig['ID'].".flv");

		if($infosVo['video']['dimension']){
			$w = $infosVo['video']['dimension']['w'];
			$h = $infosVo['video']['dimension']['h'];
		}
		$tailleCadre = traitementVideo::getDimEncadrement($w, $h, 480, 360);
		$w = $tailleCadre["w"];
		$h = $tailleCadre["h"];

		if($tailleVo<$tailleFlv || $tousLesFlv=='1'){
			$totalEconomie += ($tailleFlv - $tailleVo);
			$hidOrigFlv.= "";
			$tmp.= "<tr>
					<td>
					<input type='checkbox' name='param[]' value='".$lig['ID']."' checked=\"checked\">\n
					<a 	".$lecteur->getOnClick($lig['ID'], $lig["idProduit"], $lig["langue"])." >
						video traitée ".$lig['ID']."
						taille:".humanReadableFileSize($tailleFlv)."
						(".$infosFlv['video']['dimension']['w']."x".$infosFlv['video']['dimension']['h'].")
					</a>
					</td><td> -
					<a 	style='cursor:pointer;' onClick=\"lectureFlvOriginal('".$lig["ID"]."', '".$lig["idProduit"]."', '".$lig["langue"]."');\">
						video originale ".$lig['ID']."
						taille:".humanReadableFileSize($tailleVo)."
						(".$infosVo['video']['dimension']['w']."x".$infosVo['video']['dimension']['h'].") ($w x $h)

					</a>
					</td><td> -
					<a href=\"?action=remplacerFlvParVo&param=".$lig["ID"]."\">
						remplacer la video traitée par la vo
					</a>
					</td></tr>
					";
			$cptOrigFlvPlusGros++;
		}
	}
	$tmp.="</table>";
	$outOrigFlv.= $cptOrigFlvPlusGros." videos dont originale est plus petite que la taille du flv traité (option &tousLesFlv=1 pour ne pas considérer la taille)<br>";
	$outOrigFlv.= humanReadableFileSize($totalEconomie)." économisable<br>";
	$outOrigFlv.= $tmp;
	?>









	<h2>
		VIDEO - Integrite base<=>Fichiers
	</h2>
	<br>

	<div id="noVo" style="padding:25px;background-color:#FFAAAA;">
		<form action="" method="POST">
		<b>idVideo sans fichier:</b>
		<?=$outNoVo?>
		<?=$hidNoVo?>
		</form>
	</div>

	<br>

	<div id="noId" style="padding:25px;background-color:#FFAAAA;">
		<form action="?action=suppNoId" method="POST">
		<b>fichier sans idVideo:</b><br>
		<?=$outNoId?>
		<?=$hidNoId?>
		<br><input type="submit" value="supprimer la VO">
		</form>
	</div>

	<br>

	<div id="noId2" style="padding:25px;background-color:#FFAAAA;">
		<b>fichiers avec une extension différente:</b><br>
		<?=$outNoId2?>
	</div>

	<br>

	<div id="noProd" style="padding:25px;background-color:#FFAAAA;">
		<form action="?action=suppNoProd" method="POST">
		<b>Videos sans produit associé:</b>
		<?=$outNoProd?>
		<?=$hidNoProd?>
		<br><input type="submit" value="supprimer les entrées, et supprimer la VO">
		</form>
	</div>

	<br>

	<div id="doublonVideo" style="padding:25px;background-color:#FFAAAA;">
		<form action="?action=dedoublonneVideo" method="POST">
		<b>Videos doublon:</b>
		<?=$outDoublonVideo?>
		<?=$hidDoublonVideo?>
		<br><input type="submit" value="dédoublonner">
		</form>
	</div>

	<br>

	<div id="toutPiti" style="padding:25px;background-color:#FFEEAA;">
		<form action="" method="POST">
		<b>flv online tout petits !</b>
		<?=$outTouPiti?>
		</form>
	</div>

	<br>

	<div id="toutGros" style="padding:25px;background-color:#FFEEAA;">
		<form action="" method="POST">
		<b>flv online tout Gros !</b>
		<?=$outTouGros?>
		</form>
	</div>

	<br>

	<div id="flvPlusGros" style="padding:25px;background-color:#FFEEAA;">
		<form action="?action=remplacerLesFlvParVo" method="POST">
		<b>flv online plus gros que l'original !</b>
		<?=$outOrigFlv?>
		<?=$hidOrigFlv?>
		<br><input type="submit" value="tout remplacer">
		</form>
	</div>

	</body>
	<?php
}

?>
