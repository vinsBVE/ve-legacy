<?php
if(!$SITE_ID) {
	$SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
	$SITE_NAME = $argv[2];
}
if(!$s && $argv[3]) {
	$s = $argv[3];
}
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSocieteComparaison/EnregistreModifStand.class.php");
$query="SELECT RefProduit as prod FROM ImageProdBrokenLinks LEFT JOIN Produit ON Produit.ID=ImageProdBrokenLinks.RefProduit  WHERE Produit.RefSociete='".$s."';";
$result=mysql_load_balanced_query($query);
$objRecModif = new EnregistreModifStand();
$listProduit=array();
while($result && $row=mysql_fetch_array($result)){
	$traitement = false;
	$src_dep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo/".$row['prod'].".jpg";
	$listProduit[$row['prod']]=true;
	//creation des images photo
	if(file_exists($src_dep)){
		$img = new DiPoPImageNe($src_dep);
		$img->save_images_produit($row['prod'],$modif);
		$traitement = true;
	}


    $src_dep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo/".$row['prod'].".png";
    if(file_exists($src_dep)){
            $img = new DiPoPImageNe($src_dep);
            $img->save_images_produit($row['prod'],$modif);
	$traitement = true;
    }


    $src_dep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo/".$row['prod'].".gif";
    if(file_exists($src_dep)){
            $img = new DiPoPImageNe($src_dep);
            $img->save_images_produit($row['prod'],$modif);
	$traitement = true;
    }


    $src_dep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo/".$row['prod'].".bmp";
    if(file_exists($src_dep)){
            $img = new DiPoPImageNe($src_dep);
            $img->save_images_produit($row['prod'],$modif);
	$traitement = true;
    }


	if($traitement == false){
		$src_b = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-b/".$row['prod']."Modification.jpg";
		$src_g = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-g/".$row['prod']."Modification.jpg";
		$src_p = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-p/".$row['prod']."Modification.jpg";
		$src_pp = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-pp/".$row['prod']."Modification.gif";
		$b_exists=file_exists($src_b);
		$g_exists=file_exists($src_g);
		$p_exists=file_exists($src_p);
		$pp_exists=file_exists($src_pp);
		if($b_exists && $g_exists && $p_exists && $pp_exists){
			// we try to restore with modification version if there is.
			$objRecModif->copyPhoto($row['prod']);
			$img = new DiPoPImageNe($src_dep);
			$img->save_images_produit($row['prod']);
			$src_b = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-b/".$row['prod'].".jpg";
			$src_g = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-g/".$row['prod'].".jpg";
			$src_p = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-p/".$row['prod'].".jpg";
			$src_pp = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-pp/".$row['prod'].".gif";
			$b_exists=file_exists($src_b);
			$g_exists=file_exists($src_g);
			$p_exists=file_exists($src_p);
			$pp_exists=file_exists($src_pp);
			if($b_exists && $g_exists && $p_exists && $pp_exists){
				$query="DELETE FROM ImageProdBrokenLinks WHERE RefProduit='".$row['prod']."';";
				mysql_load_balanced_query($query);
			}
			else if($b_exists || $g_exists || $p_exists || $pp_exists){
				$query="UPDATE ImageProdBrokenLinks SET pp='".(($pp_exists==true)?0:1)."',p='".(($p_exists==true)?0:1)."',b='".(($b_exists==true)?0:1)."',g='".(($g_exists==true)?0:1)."' WHERE RefProduit='".$_GET['prod']."';";
				mysql_load_balanced_query($query);
			}
			echo('On vient de traiter '.$prod.' avec succès.'."\n");
		}
		else{
			echo('Impossible de restaurer l\'image, il n\'y a pas assez de données permettant de faire une restauration.'."\n");
		}
	}
}
echo("\n");
?>
