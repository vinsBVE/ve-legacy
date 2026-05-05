<?php
/**
 * Script lancé en ligne de commande, va retraite les vidéos original.
 *
 * Cette tache est lancer à la demande, normalement une seule fois par site.
 * actions :
 *  - nettoyage de la table videoProduit
 *  - nettoye les repertoire video-vo et videos
 *  - re-encodé tous les videos de vo en mp4
 *
 * @param string  $SITE_ID di, ne, ou ae
 * @param string  $SITE_NAME www
 * @param integer $TRAITEMENT trait ou test,si trait mise à jour de la bdd et des répertoire sinon test pas d'update de la bdd ni des repertoires vo et Vr
 * traitement = 0 test = 1
 *
 * @example php -q -f /home/dirind/www/www/private/RetraiterVideo.php di www 0 > logVideo.log
 *
 *
 * @sa RetraiteVideo.php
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

if (!isset($TRAITEMENT) && $argv[3]) {
    $TRAITEMENT = $argv[3];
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

$dirVo = '/home/dirind/www/' . $SITE_NAME . '/video_' . $SITE_ID . '/video-vo/';
$dirVr = '/home/dirind/www/' . $SITE_NAME . '/video_' . $SITE_ID . '/videos/';
$dirThb = '/home/dirind/www/' . $SITE_NAME . '/video_' . $SITE_ID . '/video-thb/';

echo '============  Debut de traitement : ' . $SITE_ID . ' =====================' . "\n";

//================================================================================
// Suppression des videos qui ne sont plus attacher à un produit ou à une sociéte.
//================================================================================

// Nb de video dans la base.
$queryNbProduit = 'SELECT count(*) FROM videoProduit';
$resNbVideo = mysql_load_balanced_query($queryNbProduit);
$nbVideo = mysql_fetch_row($resNbVideo);

// Nb de video sans produit.
$queryNbProduitSupp = "SELECT count(*) FROM videoProduit WHERE typeVideo =  'produit'
And iDProduit not in (Select distinct ID from Produit )  order by id";
$resNbProduitSupp = mysql_load_balanced_query($queryNbProduitSupp);
$nbProduitSupp = mysql_fetch_row($resNbProduitSupp);

// Nb de video sans sociéte.
$queryNbSocieteSupp = "SELECT count(*) FROM videoProduit WHERE typeVideo =  'corporate'
And iDProduit not in (Select distinct ID from Societe )  order by id";
$resNbSocieteSupp = mysql_load_balanced_query($queryNbSocieteSupp);
$nbSocieteSupp = mysql_fetch_row($resNbSocieteSupp);

// Recherche des video produit plus attacher à un produit.
$queryProduit = "SELECT id, idProduit FROM videoProduit  WHERE typeVideo =  'produit'
And iDProduit not in (Select distinct ID from Produit )  order by id";
$tabVideoProduitSupp = mysql_load_balanced_query($queryProduit);

// Recherche des video corporate plus attacher à une sociéte.
$querySociete = "SELECT id, idProduit FROM videoProduit  WHERE typeVideo =  'corporate'
And iDProduit not in (Select distinct ID from Societe )  order by id";
$tabVideoSocieteSupp = mysql_load_balanced_query($querySociete);



echo '============  Nb de video Total : ' . $nbVideo[0] . ' =======' . "\n";

/*
 * Boucle de traitement
*/

if (0 == $TRAITEMENT) {
    // Boucle sur les id videos à supprimer
    echo '============  Traitement des video sans produit : ' . $nbProduitSupp[0] . '  =====================' . "\n";
    while ($row = mysql_fetch_array($tabVideoProduitSupp)) {
        try {
            mysql_query('START TRANSACTION');
            // Nettoyage bdd.
            $queryDelete = "DELETE FROM videoProduit  WHERE typeVideo =  'produit' and  id = " . $row['id'];
            mysql_load_balanced_query($queryDelete);
            // Nettoyage repertoire.
            $nameVo = $dirVo . '/' . $row['id'] .  '.*';
            PHPExec::run('rm -f ' . $nameVo, $out, $err);
            if (0 !== $err) {
                throw new Exception('Impossible de supprimer la video original ' . $nameVo . "\n");
            }

            $nameVr = $dirVr . '/' . $row['id'] .  '.*';
            PHPExec::run('rm -f ' . $nameVr, $out, $err);
           if (0 !== $err) {
                throw new Exception('Impossible de supprimer la video ré encodé' . $nameVr . "\n");
           }

            $nameThb = $dirThb . '/' . $row['id'] .  '.jpg';
            PHPExec::run('rm -f ' . $nameThb, $out, $err);
           if (0 !== $err) {
                throw new Exception('Impossible de supprimer la vignette de la video ' . $nameThb . "\n");
           }

            echo 'La video ' . $row['id'] . 'n\'est plus attacher à un produit => on l\'a supprimée' . "\n";
            mysql_query('COMMIT');
        } catch (Exception $e) {
            echo 'Rollback :' . $e;
            mysql_query('ROLLBACK');
            die();
        }
    }

    echo '============  Traitement des video sans sociéte : ' . $nbSocieteSupp[0] . ' =====================' . "\n";
    while ($row = mysql_fetch_array($tabVideoSocieteSupp)) {
        echo $row['id'];
        try {
            mysql_query('START TRANSACTION');
            // Nettoyage bdd.
            $queryDeleteSoc = "DELETE FROM videoProduit  WHERE typeVideo = 'corporate' and id = " . $row['id'];
            mysql_load_balanced_query($queryDeleteSoc);
            // Nettoyage repertoire.
            $nameVo = $dirVo . '/' . $row['id'] .  '.*';

            PHPExec::run('rm -f ' . $nameVo, $out, $err);
            if (0 !== $err) {
                throw new Exception('Impossible de supprimer la video original ' . $nameVo);
            }

            $nameVr = $dirVr . '/' . $row['id'] . '.*';

            PHPExec::run('rm -f ' . $nameVr, $out, $err);
           if (0 !== $err) {
                throw new Exception('Impossible de supprimer la video ré encodé' . $nameVr . "\n");
           }

            $nameThb = $dirThb . '/' . $row['id'] . '.jpg';

            PHPExec::run('rm -f ' . $nameThb, $out, $err);
            if (0 !== $err) {
                throw new Exception('Impossible de supprimer la vignette de la video ' . $nameThb . "\n");
            }

            echo 'La video ' . $row['id'] . 'n\'est plus attacher à une sociéte  => on l\'a supprimée' . "\n";
            mysql_query('COMMIT');
        } catch (Exception $e) {
            mysql_query('ROLLBACK');
            echo 'Rollback :' . $e;
            die();
        }
    }
} else {
    echo '============  Traitement des video sans produit :' . $nbProduitSupp[0] . '=====================' . "\n";
    echo '============  Traitement des video sans sociéte :' . $nbSocieteSupp[0] . '=====================' . "\n";
 }

//==============================================================================
// Suppression des videos mal uploader.
//   video qui on un id en base mais pas de fichier dans le reperoire video-vo
//   et inversement.
//==============================================================================
/*
 * Recherche des videos tirées dans l'ordre apha.
*/

$queryVideo = 'SELECT  id  FROM videoProduit
				ORDER BY CAST( id AS CHAR )';
$tabVideo = mysql_load_balanced_query($queryVideo);
// Tableau des id video presents dans la table.
while ($row = mysql_fetch_assoc($tabVideo)) {
    $tabTab[$row['id']] = $row['id'];
};
// Tableau des id video presents dans le repertoire video-vo.
$tabFile = array_diff(scandir($dirVo), array('.', '..'));

echo '============ Nbr de video dans la base : ' . count($tabTab) . ' =============' . "\n";
echo '============ Nbr de video dans le repertoire ' . count($tabFile) . ' ========' . "\n";
// Initialisation des compteurs.
$nbVideoConvert = 0;
$nbVideoMp4Convert = 0;
$nbPbVideo = 0;
$nbVideoVrOnly = 0;
foreach ($tabFile as $file) {
    $tmp = explode('.', $file);
    $ext = array_pop($tmp);
    $id = implode('', $tmp);
    if ($tabTab[$id]) {
        unset($tabTab[$id]);
        $nameVrMp4 = $dirVr . '/' . $id . '.mp4';
        if (file_exists($nameVrMp4)) {
            $nbVideoMp4Convert++;
            continue;
        }

        if (0 == $TRAITEMENT) {
            $video = new traitementVideo($id, TRUE);
            if ($video->saveVr(TRUE)) {
                $nbVideoConvert++;
            } else {
                $nbPbVideo++;
                echo 'video non convertie '.$id . "/n";
            }

            flush();
        } else {
            $nbVideoConvert++;
        }
    } else {
        if (0 == $TRAITEMENT) {

            $nameVo = $dirVo . '/' . $file;
            PHPExec::run('rm -f ' . $nameVo, $out, $err);
            if (0 != $err) {
                  throw new Exception('Impossible de supprimer la video original ' . $nameVo . "\n");
             }


            $nameVr = $dirVr . '/' . $id . '.*';
            PHPExec::run('rm -f ' . $nameVr, $out, $err);
            if (0 != $err) {
                throw new Exception('Impossible de supprimer la video ré encodé' . $nameVr . "\n");
            }

            $nameThb = $dirThb . '/' . $id . '.jpg';
            PHPExec::run('rm -f ' . $nameThb, $out, $err);
            if (0 != $err) {
                throw new Exception('Impossible de supprimer la vignette ' . $nameThb . "\n");
            }
        }
    }
}

echo 'Il y a ' . count($tabTab) . ' presente dans la table mais sans fichiers dans le repertoire video vo :' . "\n";
// Recherche des videos encodés.
foreach ($tabTab as $id) {
    // Recherche les videos encodés en flv et suppression.
    $nameVrOnly = $dirVr . '/' . $id . '.flv';
    if (file_exists($nameVrOnly)) {
        PHPExec::run('rm -f ' . $nameVr, $out, $err);
        if (0 !== $err) {
            throw new Exception('Impossible de supprimer la video ré encodé' . $nameVr . "\n");
        }

        $nameThb = $dirThb . '/' . $id . '.jpg';
        if (file_exists($nameThb)) {
            PHPExec::run('rm -f ' . $nameThb, $out, $err);
            if (0 !== $err) {
                throw new Exception('Impossible de supprimer la vignette ' . $nameThb . "\n");
            }
        }
    }


    if (0 == $TRAITEMENT) {
        // Nettoyage de la bdd.
        $queryDelete = 'DELETE FROM videoProduit  WHERE  id = ' . $id;
        mysql_load_balanced_query($queryDelete);
    }
}

echo '== Nbr de video convertie  ' . $nbVideoConvert . ' =================' . "\n";
echo '== Nbr de video non convertie :             =================' . "\n";
echo '==    car déjà en Mp4             : ' .  $nbVideoMp4Convert . '  ===' . "\n";
echo '==    car probléme de converstion : ' .  $nbPbVideo . ' ===========' . "\n";
echo '== Video encodé sans video Original : ' . $nbVideoVrOnly  . ' =======' . "\n";
echo '============  Fin de traitement :=============================' . "\n";
