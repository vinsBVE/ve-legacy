<?php
if(!$SITE_ID) {
	$SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
	$SITE_NAME = $argv[2];
}
if(!$NB_RECUP && $argv[3]) {
	$NB_RECUP = $argv[3];
}
else{
	$NB_RECUP = -1;
}

//define('NB_RECUP',10);
define('ONLY_IMG_INCOHERENTES',false);
define('TEST',false);

include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
$__GLOB__->AddNewVar('test_moulinette_retaillage',TEST);

	//$REPERTOIRE_IMG = "/home/virexp/dirind/common/images_".$SITE_ID."/photo-vo";
	//$REPERTOIRE_IMG_G = "/home/virexp/dirind/common/images_".$SITE_ID."/photo-g";
	//$URL_CAT_photo_fo = "https://".make_url_site_name('fr','img')."/images_".$SITE_ID."/photo-vo/";
	//$URL_CAT_photo_g = "https://".make_url_site_name('fr','img')."/images_".$SITE_ID."/photo-g/";
	$REPERTOIRE_IMG = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo";
	$REPERTOIRE_IMG_G = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-g";
	$URL_CAT_photo_fo = "https://".make_url_site('fr','img')."/images_".$SITE_ID."/photo-vo/";
	$URL_CAT_photo_g = "https://".make_url_site('fr','img')."/images_".$SITE_ID."/photo-g/";
	$CONNECT_OK = null;
	$LARGEUR = 0;
	$HAUTEUR = 0;
	$IMG_DATE_G = null;


	// Recupération en FTP des nom de fichiers images catalogues
	$list_ftp_fichiers = recup_fichiers();

	// rechercher tous les ID de la table SousCat
	$q = 'select I.W, I.H, I.RefElement, I.extension, P.RefSociete, P.MAJ
	from ImageInfos I, Produit P
	where I.type like \'%photo-g%\' and I.RefElement=P.ID and P.VisibleEnLigne=\'1\'
	ORDER BY P.MAJ DESC';

	$r = mysql_load_balanced_query($q);
	if($r){
		$total=mysql_num_rows($r);
		echo "$q => $total resultats\n";
		while($row = mysql_fetch_assoc($r)){

			// Si le fichier existe => Alors on recupère de l'information
			if (in_array($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'], $list_ftp_fichiers)){
				// Recupération des infos largeur et hauteur des images produits
				Infos_image( $URL_CAT_photo_fo.$row['RefElement'].'.'.$row['extension'] );
			    $analyse_vo=getimagesize($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'] );

				if(ONLY_IMG_INCOHERENTES){
					if($analyse_vo[0] == $LARGEUR && $analyse_vo[1] == $HAUTEUR) continue;
				}

				// recup la derniere mise à jour de l'image
				$tmp = $REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'];
				$DATE_IMG = $IMG_DATE_G[$tmp];

				// La photo existe
				if (($HAUTEUR!=35 || $LARGEUR!=50) && ($row['H']!=35 || $row['W']!=50)){
					if (($row['W'] != 0) && ($LARGEUR != 0)){
						$ratio_Modif = $HAUTEUR / $LARGEUR;
						$ratio_g = $row['H'] / $row['W'];
						// Pour des ratios egaux ou pas loin de l'être
						if ((($ratio_Modif == $ratio_g) || ( intval(abs($ratio_Modif-$ratio_g)*100)<1 )) && ($HAUTEUR!=$row['H'] && $LARGEUR!=$row['W']) && ($HAUTEUR>$row['H'] && $LARGEUR>$row['W']) && ($row['H']!=1000 && $row['W']!=1000) && ($HAUTEUR!=1000 && $LARGEUR!=1000)){
						  /*
						  echo '<tr><td>'.$compt.'</td><td>'.$DATE_IMG.'</td><td><a target="_blank" href="http://www.directindustry.fr?s='.$row['RefSociete'].'">'.$row['RefSociete'].'</a></td><td>'.$ratio_Modif.'</td><td>'.$ratio_g.'</td><td><a target="_blank" href="'.$URL_CAT_photo_fo.$row['RefElement'].'.'.$row['extension'].'">('.$LARGEUR.'x'.$HAUTEUR.')</a></td><td><a target="_blank" href="'.$URL_CAT_photo_g.$row['RefElement'].'.'.$row['extension'].'">('.$row['W'].'x'.$row['H'].')</a></td></tr>'."\r\n";
						  */

						  $analyse_g=getimagesize($REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'] );

						  echo "\n\n".$compt.' - '.$DATE_IMG.' - "'.$URL_CAT_photo_fo.$row['RefElement'].'.'.$row['extension'].'" : ('.$LARGEUR.'x'.$HAUTEUR.')'.' * '.$URL_CAT_photo_g.$row['RefElement'].'.'.$row['extension'].'">('.$row['W'].'x'.$row['H'].")\n";
						  echo "\t\t".$REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'].'" : ('.$analyse_vo[0].'x'.$analyse_vo[1].')'.' * '.$REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'].'">('.$analyse_g[0].'x'.$analyse_g[1].")\n";

						 // $urlVo = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$rep_image."-vo/".$prod.$ext_modif.".".$ext;
						  $urlVo = $REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
						  echo "\$urlVo = $urlVo \n";
						  $img = new DiPoPImageNe($urlVo);
						  $img->save_image_g_produit($row['RefElement']);
						  sleep(3);
						  $compt++;
						  if($compt>=$NB_RECUP && $NB_RECUP>0){
						  	echo "LA LIMITE DE $NB_RECUP IMAGES EST ATTEINTE\n";
							break;
						  }
						}
					}
					else{
						/*
						echo '<tr><td>Div. par zero</td><td>'.$DATE_IMG.'</td><td><a target="_blank" href="http://www.directindustry.fr?s='.$row['RefSociete'].'">'.$row['RefSociete'].'</a></td><td>&nbsp;</td><td>&nbsp;</td><td><a target="_blank" href="'.$URL_CAT_photo_fo.$row['RefElement'].'.'.$row['extension'].'">('.$LARGEUR.'x'.$HAUTEUR.')</a></td><td><a target="_blank" href="'.$URL_CAT_photo_g.$row['RefElement'].'.'.$row['extension'].'">('.$row['W'].'x'.$row['H'].')</a></td></tr><br>'."\r\n";
						*/
						echo "Div. par zero\n";
					}
				}
			}
		}//while
	}
	else{
		echo "$q => ".mysql_error()."\n";
	}

  //echo '</table>';

//}


// --------------------------------------------------------------------
// --- Fonctions
// --------------------------------------------------------------------

function recup_fichiers($nb_recup=-1)
{
  global $REPERTOIRE_IMG, $REPERTOIRE_IMG_G, $IMG_DATE_G, $SITE_LABEL;

  $ftp_server = 'ftp.' . strtolower($SITE_LABEL) . '.com';
  $ftp_user_name = 'virexp';
  $ftp_user_pass = 'PourTousLesBes0ins...';


  // Mise en place d'une connexion basique
  $conn_id = ftp_connect($ftp_server);
  if($conn_id == false){
  	echo "impossible de se connecter à $ftp_server\n";
  }
  // Identification avec un nom d'utilisateur et un mot de passe
  $login_result = ftp_login($conn_id, $ftp_user_name, $ftp_user_pass);
  if($conn_id == false){
  	echo "impossible de se connecter à $ftp_server en tant que $ftp_user_name@$ftp_user_pass \n";
  }
  // Récupération du contenu d'un dossier
  echo "recuperation du contenu de $REPERTOIRE_IMG\n";
  $contents = ftp_nlist($conn_id, $REPERTOIRE_IMG);

  // Pour chaque fichier on retourne la date de derniere modification
  echo "recuperation du contenu de $REPERTOIRE_IMG_G\n";
  $TMP = ftp_nlist($conn_id, $REPERTOIRE_IMG_G);
  if($nb_recup==-1){
  	$limit = count($TMP);
  }
  else{
	$limit = $nb_recup;
  }
  echo "$limit fichiers à récupérer\n";
  for($j=0;$j<$limit;$j++){
    $tmp = $TMP[$j];
    $IMG_DATE_G[$tmp] = date("Y-m-d H:i:s", ftp_mdtm($conn_id, $TMP[$j]));
  }

  // Fermeture de la connexion
  ftp_close($conn_id);

  //return $tmp;

  // retourne le tableau
  return $contents;
}


function Infos_image( $nom_image )
{
  global $LARGEUR, $HAUTEUR;
  $analyse=getimagesize($nom_image);
  $LARGEUR = $analyse[0];
  $HAUTEUR = $analyse[1];
}


?>
