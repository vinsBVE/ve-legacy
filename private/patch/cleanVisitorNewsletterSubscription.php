<?php
/**
 * Batch de nettoyage de la table AboOnLine :.
 * - Suppression des abonnements non liés aux visiteurs enregistrés.
 * - Suppression des doublons visiteurs (merge ListeAbo et ListeDesabo).
 * - Suppression des abonnements vide.
 *
 * exemple d'execution :
 * php /home/dirind/www/www/private/patch/cleanVisitorNewsletterSubscription.php di www
 *
 * @author Cédric Barbero
 */

/*******************************\
 * Récupération des paramètres *
\*******************************/
$SITE_ID = NULL;
$SITE_NAME = NULL;

if (TRUE === isset($argv[1])) {
    $SITE_ID = $argv[1];
}

if (TRUE === isset($argv[2])) {
    $SITE_NAME = $argv[2];
}

if (NULL === $SITE_ID || NULL === $SITE_NAME) {
    throw new Exception('Erreur dans les paramètres du batch.');
}

/**************************\
 * Inclusion des fichiers *
\**************************/
include_once '/home/dirind/www/www/scripts/CronEnvironnement.php';
include_once '/home/dirind/www/www/private/GestionLog.class.php';

/**********************************\
 * Création et initialisation log *
\**********************************/
// Création, initialisation des gestionnaires de log et d'erreur
$log = new GestionLog();
$log->init('cleanVisitorNewsletterSubscription_'.date("Ymd").'.log','Permanent', 'a+');
chmod($log->getFileFullPath(),0666);

// Suppression des abonnements non associés aux visiteurs.
$log->write(date("H:i:s")."\t Suppression des abonnements non associés aux visiteurs.\n");

$strDeleteQuery = 'DELETE
                       AboOnLine
                   FROM
                       AboOnLine
                   LEFT JOIN
                       RegisteredVisitor ON RegisteredVisitor.id = AboOnLine.Visiteur
                   WHERE
                       RegisteredVisitor.id IS NULL';

$log->write(date("H:i:s")."\t " . $strDeleteQuery . " \n");
$resDeleteQuery = mysql_load_balanced_query($strDeleteQuery);

if(!$resDeleteQuery){
    $log->write(date("H:i:s")."\t FAILED !!! \n");
    $log->close();
    exit;
}

// Récupération du nombre de visiteur à traiter.
$log->write(date("H:i:s")."\t Récupération du nombre de visiteur à traiter.\n");
$strSelectCountVisitorToTreat = 'SELECT
                                    COUNT(doublons.Visiteur)
                                 FROM
                                    (
                                        SELECT
                                            Visiteur
                                        FROM
                                            AboOnLine
                                        GROUP BY
                                            Visiteur
                                        HAVING
                                            COUNT(Visiteur) > 1
                                    ) as doublons';

$log->write(date("H:i:s")."\t " . $strSelectCountVisitorToTreat . " \n");
$resSelectCountVisitorToTreat = mysql_load_balanced_query($strSelectCountVisitorToTreat);

if(!$resSelectCountVisitorToTreat){
    $log->write(date("H:i:s")."\t FAILED !!! \n");
    $log->close();
    exit;
}

list($intTotalVisitorToTreat) = mysql_fetch_row($resSelectCountVisitorToTreat);
$log->write(date("H:i:s")."\t Nombre total de visiteur à traiter : " . $intTotalVisitorToTreat . " \n");

$intOffset = 0;

do {
    $log->write(date("H:i:s"). "\t Sélection des visiteurs à traiter [".$intOffset.",1000]. \n");
    $selectVisitorToTreatTpl = 'SELECT
                                    Visiteur
                                FROM
                                    AboOnLine
                                GROUP BY
                                    Visiteur
                                HAVING COUNT(Visiteur) > 1
                                LIMIT %d, 1000';

    $selectVisitorToTreat = sprintf($selectVisitorToTreatTpl, $intOffset);
    $log->write(date("H:i:s")."\t " . $selectVisitorToTreat . " \n");

    $resSelectVisitorToTreat = mysql_load_balanced_query($selectVisitorToTreat);

    if(!$resSelectVisitorToTreat){
        $log->write(date("H:i:s")."\t FAILED !!! \n");
        $log->close();
        exit;
    }

    while ($resSelectVisitorToTreat && $datasSelectVisitorToTreat = mysql_fetch_assoc($resSelectVisitorToTreat)) {
        try {
            mysql_load_balanced_query('START TRANSACTION');
            processVisitorAbo($log, (integer) $datasSelectVisitorToTreat["Visiteur"]);
            mysql_load_balanced_query('COMMIT');
        } catch (Exception $exc) {
            mysql_load_balanced_query('ROLLBACK');
            $log->close();
            exit;
        }
    }

    $intOffset += 1000;
} while ($intOffset < $intTotalVisitorToTreat);

// Suppression des abonnements non associés aux visiteurs.
$log->write(date("H:i:s")."\t Suppression des visiteurs sans abonnements.\n");

$strDeleteQuery = 'DELETE
                   FROM
                       AboOnLine
                   WHERE
                       TRIM(ListeAbo) = \'\'';

$log->write(date("H:i:s")."\t " . $strDeleteQuery . " \n");
$resDeleteQuery = mysql_load_balanced_query($strDeleteQuery);

if(!$resDeleteQuery){
    $log->write(date("H:i:s")."\t FAILED !!! \n");
    $log->close();
    exit;
}

$log->write(date("H:i:s")."\t Fin du script !!! \n");
$log->close();
exit;

function processVisitorAbo($log, $intVisitorId) {
    $log->write(date("H:i:s")."\t Traitement du visiteur d'id [" . $intVisitorId . "] \n");

    $mapAboVisitor = new Map();
    $mapDesAboVisitor = new Map();

    // Sélection des abonnements.
    $log->write(date("H:i:s")."\t Sélection des abonnements. \n");
    $selectAboFromVisitorTpl = 'SELECT
                                   ListeAbo,
                                   ListeDesabo,
                                   DateAbo,
                                   DateDesabo
                                FROM
                                   AboOnLine
                                WHERE
                                   Visiteur = %d
                                ORDER BY
                                    MAJ ASC';

    $selectAboFromVisitor = sprintf($selectAboFromVisitorTpl, $intVisitorId);

    $log->write(date("H:i:s")."\t " . $selectAboFromVisitor . " \n");

    $resSelectAboFromVisitor = mysql_load_balanced_query($selectAboFromVisitor);

    if(!$resSelectAboFromVisitor){
        $log->write(date("H:i:s")."\t FAILED !!! \n");
        throw new Exception('Erreur dans le batch.');
    }

    while ($resSelectAboFromVisitor && $datasSelectAboFromVisitor = mysql_fetch_assoc($resSelectAboFromVisitor)) {
        $arrListAbo = array();
        $arrListDesAbo = array();
        $dateAbo = $datasSelectAboFromVisitor['DateAbo'];
        $dateDesabo = $datasSelectAboFromVisitor['DateDesabo'];
        $listAbo = trim($datasSelectAboFromVisitor['ListeAbo']);
        $listDesabo = trim($datasSelectAboFromVisitor['ListeDesabo']);

        if (FALSE === empty($listAbo)) {
            $arrListAbo = explode(',', $datasSelectAboFromVisitor['ListeAbo']);
        }

        foreach ($arrListAbo as $key => $abo) {
            $mapAboVisitor->add($abo, 1);
        }

        if (FALSE === empty($listDesabo)) {
            $arrListDesAbo = explode(',', $datasSelectAboFromVisitor['ListeDesabo']);
        }

        foreach ($arrListDesAbo as $key => $desabo) {
            $mapDesAboVisitor->add($desabo, 1);
        }
    }

    // Suppression des abonnements du visiteur.
    $log->write(date("H:i:s")."\t Suppression des abonnements. \n");
    $deleteAboFromVisitorTpl = 'DELETE
                                FROM
                                   AboOnLine
                                WHERE
                                   Visiteur = %d';

    $deleteAboFromVisitor = sprintf($deleteAboFromVisitorTpl, $intVisitorId);

    $log->write(date("H:i:s")."\t " . $deleteAboFromVisitor . " \n");

    $resDeleteAboFromVisitor = mysql_load_balanced_query($deleteAboFromVisitor);

    if(!$resDeleteAboFromVisitor){
        $log->write(date("H:i:s")."\t FAILED !!! \n");
        throw new Exception('Erreur dans le batch.');
    }

    // Merge des abonnements et des désabonnements.
    foreach ($mapDesAboVisitor as $abo => $value) {
        $mapAboVisitor->removeByKey($abo);
    }

    // Insertions des abonnements.
    $log->write(date("H:i:s")."\t Insertions des abonnements. \n");
    $insertAboFromVisitorTpl = 'INSERT INTO
                                   AboOnLine
                                   (Visiteur, ListeAbo, DateAbo, ListeDesabo, DateDesabo)
                                VALUES
                                   (%1$d, \'%2$s\', \'%3$s\', \'%4$s\', \'%5$s\')';

    $insertAboFromVisitor = sprintf($insertAboFromVisitorTpl,
                                    $intVisitorId,
                                    implode(',', $mapAboVisitor->keys()),
                                    $dateAbo,
                                    implode(',', $mapDesAboVisitor->keys()),
                                    $dateDesabo);

    $log->write(date("H:i:s")."\t " . $insertAboFromVisitor . " \n");

    $resInsertAboFromVisitor = mysql_load_balanced_query($insertAboFromVisitor);

    if(!$resInsertAboFromVisitor){
        $log->write(date("H:i:s")."\t FAILED !!! \n");
        throw new Exception('Erreur dans le batch.');
    }
}
?>
