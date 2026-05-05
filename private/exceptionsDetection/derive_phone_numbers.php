<?php
/**
 *  Dérives des numéros de téléphones.
 */

$notDigits 		= '[^0-9 ]';
$phoneFields 	= array('telephone4', 'telportable', 'telephonestandard', 'telephone5', 'telportable5', 'telephone6', 'telportable6');
$whereSql 		= '(' . implode(" REGEXP '" . $notDigits . "+') or (", $phoneFields) . " REGEXP '" . $notDigits . "+')";

/**
 * Fonction de mise à jour des numéraux telephones incorrectes.
 *
 * @param string $phoneFields Champs des téléphone dans la table Annonceurs.
 * @param string $cond        Condition de la requête.
 *
 * @return void
 */
function correctPhoneNumber($phoneFields, $cond)
{
    $notDigits 		= '[^0-9 ]';
    $pattern[0] 	= '/[\+\-\/\(\)\.\:\,\#]/';
    $pattern[1] 	= '/' . $notDigits . '/';
    $replacement[0] = ' ';
    $replacement[1] = ' ';

    $sql 	 = 'SELECT RefFiche, ' . implode(', ', $phoneFields) . ' FROM Annonceurs WHERE (' . $cond . ');';
    $results = mysql_load_balanced_query($sql);

    while ($info = mysql_fetch_assoc($results)) {
        $entered = FALSE;

        $requeteUpdate = 'UPDATE Annonceurs set ';
        foreach ($phoneFields as $p) {
            if (preg_match('/' . $notDigits . '/', $info[$p])) {
                if ($entered) {
                    $requeteUpdate .= ', ';
                }

                $newVal = trim(preg_replace($pattern, $replacement, $info[$p]));
                $newVal = preg_replace('/\s\s+/', ' ', $newVal);

                $requeteUpdate .= $p . "='" . $newVal . "'";
                $entered = TRUE;
            }
        }

        $requeteUpdate .= ' WHERE RefFiche=' . $info['RefFiche'];
        mysql_load_balanced_query($requeteUpdate);
    }
}

$id = 176;
$countError = 0;

$requeteDerive = 'SELECT count(*) as count_numbers FROM `Annonceurs` WHERE (' . $whereSql . ');';
$res = mysql_load_balanced_query($requeteDerive);

// On sait qu'on devrait avoir qu'un seul résultat.
$row = mysql_fetch_assoc($res);

echo '<div id="tdmsg_' . $id . '">';
    if ($res && FALSE !== $row) {
        $countError = $row['count_numbers'];
        echo '<span style="font-weight:bold;">' . $row['count_numbers'] . ' Résultats</span><br />';
        correctPhoneNumber($phoneFields, $whereSql);
    }

    echo '<form action="#ajax" name="action_' . $id . '" id="action_' . $id . '" method="post" />';
        echo '<table id="tab_result_' . $id . '" class="sortable" cellspacing="1" cellpadding="3">';

        if (FALSE === $row) {
            echo "<tr><th colspan='5' align='center'>Tout est OK</th></tr>";
        }

        echo '</table>';
    echo '</form>';
echo '</div>';

$ID = $id;
$requete_derive  = $requeteDerive;
include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derives_footer.inc.php';
?>
