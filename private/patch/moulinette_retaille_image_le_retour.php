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
	$REPERTOIRE_IMG_B = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-b";
	$URL_CAT_photo_fo = "https://".make_url_site('fr','img')."/images_".$SITE_ID."/photo-vo/";
	$URL_CAT_photo_g = "https://".make_url_site('fr','img')."/images_".$SITE_ID."/photo-g/";
	$URL_CAT_photo_b = "https://".make_url_site('fr','img')."/images_".$SITE_ID."/photo-b/";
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
		$comp++;
		while($row = mysql_fetch_assoc($r)){

			// Si le fichier existe => Alors on recupère de l'information
			if (!in_array($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'], $list_ftp_fichiers['vo'])){

				if(in_array($REPERTOIRE_IMG_B.'/'.$row['RefElement'].'.'.$row['extension'], $list_ftp_fichiers['b'])){
					//$analyse_b=getimagesize($REPERTOIRE_IMG_B.'/'.$row['RefElement'].'.'.$row['extension'] );

					$cmd = "cp ".$REPERTOIRE_IMG_B.'/'.$row['RefElement'].'.'.$row['extension']." ".$REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
					if( $__GLOB__->GetVar('test_moulinette_retaillage') != true ) {
						exec($cmd,$out,$err);
						echo "CMD cp ".$cmd." " . var_export($out,true) . " ".$err."\n";
					}
					else{
						echo $cmd."\n";
					}

					$urlVo = $REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
					echo "\$urlVo = $urlVo \n";
					$img = new DiPoPImageNe($urlVo);
					$img->save_image_g_produit($row['RefElement']);
					$img->save_image_pp_produit($row['RefElement']);
					$img->save_image_p_produit($row['RefElement']);
					sleep(3);
					$compt++;

				}
				elseif(in_array($REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'], $list_ftp_fichiers['g'])){
					//$analyse_g=getimagesize($REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'] );
					$cmd = "cp ".$REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension']." ".$REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
					if( $__GLOB__->GetVar('test_moulinette_retaillage') != true ) {
						exec($cmd,$out,$err);
						echo " CMD cp ".$cmd." " . var_export($out,true) . " ".$err."\n";
					}
					else{
						echo $cmd."\n";
					}

					$urlVo = $REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
					echo "\$urlVo = $urlVo \n";
					$img = new DiPoPImageNe($urlVo);
					$img->save_image_b_produit($row['RefElement']);
					$img->save_image_pp_produit($row['RefElement']);
					$img->save_image_p_produit($row['RefElement']);
					sleep(3);
					$compt++;
				}
				else{
					 echo "AUCUNE IMAGE DISPO (ni dans images-g, ni dans images-b) pour le produit ".$row['RefElement']." \n";
				}
			}
			else{
				 $analyse_vo = getimagesize($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'] );
				 $analyse_g  = getimagesize($REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'] );

				 $largeur_vo = $analyse_vo[0];
				 $hauteur_vo = $analyse_vo[1];

				 $ratio_g = $row['H'] / $row['W'];
				 $ratio_vo = $hauteur_vo / $largeur_vo;

				 if ( (($ratio_vo == $ratio_g) || ( intval(abs($ratio_vo-$ratio_g)*100)<1 )) && ($hauteur_vo>$row['H'] && $largeur_vo>$row['W']) && ($row['H']!=1000 && $row['W']!=1000) ){

					$cmd = "cp ".$REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension']." ".$REPERTOIRE_IMG_G.'/'.$row['RefElement'].'.'.$row['extension'];
					if( $__GLOB__->GetVar('test_moulinette_retaillage') != true ) {
						exec($cmd,$out,$err);
						echo "CMD cp ".$cmd." " . var_export($out,true) . " ".$err."\n";
					}
					else{
						echo $cmd."\n";
					}
					$compt++;
				}
			}

			if($compt>=$NB_RECUP && $NB_RECUP>0){
				echo "LA LIMITE DE $NB_RECUP IMAGES EST ATTEINTE\n";
				break;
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
  global $REPERTOIRE_IMG, $REPERTOIRE_IMG_G, $REPERTOIRE_IMG_B, $IMG_DATE_G, $SITE_LABEL;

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
  $contents_vo = ftp_nlist($conn_id, $REPERTOIRE_IMG);

  // Pour chaque fichier on retourne la date de derniere modification
  echo "recuperation du contenu de $REPERTOIRE_IMG_G\n";
  $contents_g = ftp_nlist($conn_id, $REPERTOIRE_IMG_G);

   // Pour chaque fichier on retourne la date de derniere modification
  echo "recuperation du contenu de $REPERTOIRE_IMG_B\n";
  $contents_b = ftp_nlist($conn_id, $REPERTOIRE_IMG_B);

  // Fermeture de la connexion
  ftp_close($conn_id);

  // retourne le tableau
  //return $contents;

  $tab_return = array("vo" => $contents_vo, "g" => $contents_g, "b" => $contents_b);
  return $tab_return;
}


function Infos_image( $nom_image )
{
  global $LARGEUR, $HAUTEUR;
  $analyse=getimagesize($nom_image);
  $LARGEUR = $analyse[0];
  $HAUTEUR = $analyse[1];
}


?>
