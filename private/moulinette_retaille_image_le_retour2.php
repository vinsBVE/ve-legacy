<?php
if(!$SITE_ID) {
	$SITE_ID = $argv[1];
}
if(!$SITE_NAME) {
	$SITE_NAME = $argv[2];
}

$NB_RECUP = -1;
$ID_PROD = 0;


$tab_params = array('NB_RECUP','ID_PROD');
if($argv){
	$nbArgs = count($argv);
	for($i=2;$i<$nbArgs;$i++){
		if(in_array($argv[$i],$tab_params)){
			${$argv[$i]} = $argv[$i+1];
		}
	}
}

echo "\$NB_RECUP = $NB_RECUP \n";
echo "\$ID_PROD  = $ID_PROD \n";

//define('NB_RECUP',10);
define('ONLY_IMG_INCOHERENTES',false);
define('TEST',false);

define('DATE_MIN',gmmktime(0, 0, 0, 2, 17, 2009));
define('DATE_MAX',gmmktime(0, 0, 0, 3, 1, 2009));


include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
$__GLOB__->AddNewVar('test_moulinette_retaillage',TEST);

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
	from
		ImageInfos I, Produit P
	where
		I.type like \'%photo-g%\' and I.RefElement=P.ID and P.VisibleEnLigne=\'1\'';
	if($ID_PROD)  $q .= ' AND P.ID = '.$ID_PROD;
	$q .= ' ORDER BY P.MAJ DESC';

	$r = mysql_load_balanced_query($q);
	if($r){
		$total=mysql_num_rows($r);
		echo "$q => $total resultats\n";
		while($row = mysql_fetch_assoc($r)){

			if( is_file($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension']) && !is_file($URL_CAT_photo_fo.'/'.$row['RefElement'].'.'.$row['extension']) ){
				$date_modif = filemtime($REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension']);
                $compt++;

                $urlVo = $REPERTOIRE_IMG.'/'.$row['RefElement'].'.'.$row['extension'];
                $img = new DiPoPImageNe($urlVo);

               $img->saveImageInBDD($urlVo);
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

  $ftp_server = 'ftp.'.strtolower($SITE_LABEL).'.com';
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
