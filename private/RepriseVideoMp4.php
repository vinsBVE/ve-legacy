<?php
/**
 * Script lancé en ligne de commande, va retraite les vidéos MP4.
 *
 * Cette tache est lancer à la demande, normalement une seule fois par site.
 * actions :
 *  - execution de qt-faststart pour passé le META en debut de fichier
 *  - recuperation des info des vo qui on étaits perud pour ces videos

 *
 * @param string  $SITE_ID di, ne, ou ae
 * @param string  $SITE_NAME www

 * @example php -q -f /home/dirind/www/www/private/RepriseVideoMp4.php di www > logVideo.log
 *
 *
 * @sa RepriseVideoVideo.php
 *
*/

/*
 * Recuperation des paramettres.
*/

if (!isset($SITE_ID) && $argv[1]) {
    $SITE_ID = $argv[1];
}

if (!isset($SITE_NAME) && $argv[2]) {
    $SITE_NAME = $argv[2];
}

/*
 * Inclusions des fichiers
*/

if (!$SITE_ID || !$SITE_NAME) {
    die("Le script ne peut pas être executé sans SITE_ID ou SITE_NAME ....\n");
}

    include '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
    include_once('/home/dirind/www/' . $SITE_NAME . '/restricted/traitementVideo.class.php');
    include_once('/home/dirind/www/' . $SITE_NAME . '/restricted/BackOffice/BackOffice.class.php');
    include_once('/home/dirind/www/' . $SITE_NAME . '/restricted/lib/PHPExec.class.php');


/*
 * Variables
*/

$dirVo = '/home/dirind/www/' . $SITE_NAME . '/video_' . $SITE_ID . '/video-vo';
$dirVr = '/home/dirind/www/' . $SITE_NAME . '/video_' . $SITE_ID . '/videos';


echo '============  Debut de traitement : ' . $SITE_ID . ' =====================' . "\n";


/*
 * Boucle de traitement
*/

// Tableau des id video presents dans le repertoire videos.
$tabFile = array_diff(scandir($dirVr), array('.', '..'));
echo '============ Nbr de video dans le repertoire ' . count($tabFile) . ' ========' . "\n";
// Initialisation des compteurs.
 $out=$err='';
foreach ($tabFile as $file) {
    $tmp = explode('.', $file);
    $ext = array_pop($tmp);
    $id = implode('', $tmp);

    // Deplacer le META en debut de fichier pour les video mp4.
    if ('mp4' == $ext) {
      // renommer le fichier existant.
      $nameMp4 = $dirVr . '/' . $id . '.mp4';
      $nameTmp = $dirVr . '/' . $id . '-tmp.mp4';
      PHPExec::run('mv ' . $nameMp4 . ' ' .$nameTmp  , $out, $err);
      if (0 != $err) {
            throw new Exception('Impossible de renommer la video mp4 ' . $nameMp4 . "\n");
       }

      // Deplacer les META
      PHPExec::run('qt-faststart  ' . $nameTmp . ' ' .$nameMp4  , $out, $err);
      if (0 != $err) {
            throw new Exception('Impossible de deplacer les META de  ' . $nameMp4 . "\n");
      }
      if (file_exists($nameMp4)) {
          // Suppression du fichier tmp
          PHPExec::run('rm -f   ' . $nameTmp , $out, $err);
          if (0 != $err) {
                 throw new Exception('Impossible de supprimer le fichier tmp  ' . $nameTmp . "\n");
            }
     } else {
         // renommer le fichier existant qui contient déjà les META en haut.
         PHPExec::run('mv ' . $nameTmp . ' ' .$nameMp4  , $out, $err);
         if (0 != $err) {
              throw new Exception('Impossible de renommer la video mp4 ' . $nameMp4 . "\n");
         }

     }

       // Mise à jour des info VO dans la table videoProduit.
       /* Recherche de l'exention de la vo */
       $queryVideo = 'SELECT  extVO , dureeVO  FROM videoProduit
                        WHERE id = '.$id ;
        $rep = mysql_load_balanced_query($queryVideo);

        if ($rep) {
           $lig = mysql_fetch_assoc($rep);
           $extVo= $lig['extVO'];
           $dureeVO= $lig['dureeVO'];
           if ("" == $extVo) {
            echo 'Cet Id ' . $id . 'n\'existe est pas dans la base table \n';
            continue;
           }
        }

        if ( NULL != $dureeVO ) {
            continue;
        } else {
            // Recherche des infos sur la VO.
            $nameVO = $dirVo . '/' . $id . '.' .$extVo;
            $infoVO = traitementVideo::getInfos($nameVO);
            // Mise à jour de la table videoProduit
            $sql = "UPDATE videoProduit
                    SET dureeVO 	= '".$infoVO['duration']."',
                        debitVO 	= '".$infoVO['bitrate']."',
                        widthVO  	= ".$infoVO['video']['dimension']['w'].",
                        heightVO 	= ".$infoVO['video']['dimension']['h'].",
                        dateMAJ = 'NOW()'
                    WHERE id = ".$id ;
             mysql_load_balanced_query($sql);
        }
    }
}

echo '============  Fin de traitement :=============================' . "\n";
