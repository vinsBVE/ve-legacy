<?php
/**
 * Cron new_bm.
 *
 * php -q -d max_execution_time=0 -f /home/dirind/www/www/private/new_bm_cron.php di www
 */
if (!isset($SITE_ID) && isset($argv[1])) {
    $SITE_ID = $argv[1];
}

if (!isset($SITE_NAME) && isset($argv[2])) {
    $SITE_NAME = $argv[2];
}

if (!isset($SITE_ID) && !isset($SITE_NAME)) {
    die('Vous devez passer au moins l\'id et le nom du site');
}

include_once '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/new_bm_cron_inc.php';

$base = $__GLOB__->SITE_LABEL() . 'Donnees';
$bmRef = array();
$bmCom = array();
$sql = getSql('condition', $base);
$resc = mysql_load_balanced_query($sql);

// Manager commercial par défaut.
$assoCom = 'Chef' . mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET);

if ($resc && mysql_num_rows($resc)) {
    while ($rescz = mysql_fetch_object($resc)) {
        $lang = $rescz->Language;
        $bmRef[] = $rescz->RefFiche;
        // Using RefFiche, We search for last commercial Business manager for these RefFiche.
        $sql = getSql('lastCom', $base, $rescz->RefFiche, $lang);
        $resa = mysql_load_balanced_query($sql);
        // If results returned we will store for update later, else go on to step 2.
        if (mysql_num_rows($resa)) {
            $resaz = mysql_fetch_object($resa);
            $bmCom[] = $resaz->AssoCom;
            echo "Last Commercial user " . $resaz->AssoCom . " found in step 1\n";
        } else {
            // Step 2, randomly select a Business manager of the language and less number of Exhibitor ID.
            // A temporary table Ran which contain the data of the given conditions is created.
            // Select from a random row of the temporary table.
            $sql = getSql('randCom', $base, '', $lang);
            $resb = mysql_load_balanced_query($sql);
            if ($resb) {
                $rsql = 'SELECT * FROM ' . $base . '.Ran HAVING MIN(Nb)';
                $rsq = mysql_load_balanced_query($rsql);
                if (mysql_num_rows($rsq)) {
                    $rsqz = mysql_fetch_object($rsq);
                    $leastRef = $rsqz->Nb;
                    $dsql = 'SELECT * FROM ' . $base . '.Ran HAVING Nb =' . $leastRef . ' ORDER BY ROUND((RAND()*1000),0) LIMIT 1';
                    $dsq = mysql_load_balanced_query($dsql);
                    if (mysql_num_rows($dsq)) {
                        $dsqz = mysql_fetch_object($dsq);
                        $bmCom[] = $dsqz->ID;
                    }

                    echo "Found Random BM " . $dsqz->ID . " in step 2\n";
                }
            }

            $sqlDrop = 'DROP TABLE ' . $base . '.Ran';
            mysql_load_balanced_query($sqlDrop);
        }
    }

    $max = count($bmCom);
    for ($i = 0; $i < $max; $i++) {
        $sqlupdate = 'UPDATE ' . $base . '.Annonceurs SET AssoComFr =\'' . $assoCom . '\' WHERE RefFiche = ' . $bmRef[$i];
        $esql = mysql_load_balanced_query($sqlupdate);
        echo $sqlupdate . "\n";

        if (!$esql) {
            echo "Cannot update\n";
            echo "Reason : " . mysql_error() . "\n";
        } else {
            $sqlActionCo = 'UPDATE
                                ' . $base . '.`Action co`
                            SET
                                IdentifCom = \'' . $assoCom . '\'
                            WHERE
                                RefFiche=\'' . $bmRef[$i] . '\'
                                AND Validation = 0;';
            $dsql = mysql_load_balanced_query($sqlActionCo);
            $addAcResult = FALSE;

            if ($dsql) {
                // Evolution #15795.
                // Ajout d'une actionCo ouverte au moment de la bascule vers le nouveau commerciale ou chef.
                $title = 'ANCIEN NON REABO DES FIDELISATEURS';
                $dActionCo = date('Y-m-d');
                $commentaire = $assoCom . ' ' . $dActionCo . ' - Cette fiche est un ancien non réabo des fidélisateurs, il est temps de repasser à l\'attaque';
                $hActionCo = '1899-12-30 10:00:00';

                $addActionCo = 'INSERT INTO '
                        . $base . '.`Action co`'
                        . ' (RefFiche, Titre, IdentifCom, Comentaires, Validation, DateActionCo, heureActionCo, priority, Notification)'
                    . ' VALUES'
                        . ' (' . $bmRef[$i] . ', \'' . $title . '\', \'' . $assoCom . '\', \'' . addslashes($commentaire) . '\', 0, \'' . $dActionCo . '\', \'' . $hActionCo . '\', 0, 0 );';
                $addAcResult = mysql_load_balanced_query($addActionCo);
            }

            if ($dsql && $addAcResult) {
                echo "Update of Annonceurs and Update to action co is completed with success\n";
            } else {
                echo "Update of Annonceurs complete with success, Update to action co FAIL\n";
                echo "Reason : " . mysql_error() . "\n";
            }

        }
    }

    echo 'success';
} else {
    echo "\nAucune modification à apporter\n\n";
}

?>
