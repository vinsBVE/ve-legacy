<?php
/**
 * Updates LogActionAnnonceur table if the statuTech field is not filled right (or has '?' value).
 * Get the actual exhibitor's StatutTech in Annonceurs table and update LogActionAnnonceur using this value.
 *
 * php -f /home/dirind/www/www/private/patch/EmptyStatutechRepair.php di www forReal
 */

/**
 * If not running in a command line.
 */
if (!is_resource(STDOUT)) {
    die('This script is designed to run from the command line. Stop.' . "\n");
}

$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];

$cronEnvFile = '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
if (file_exists($cronEnvFile)) {
    require_once($cronEnvFile);
}
else {
    die("Impossible to include environnement cron (" . $cronEnvFile . "). It might miss the site_name\n");
}
require_once('/home/dirind/www/' . $SITE_NAME . '/scripts/Loc.fun.php');

/**
 * Considering we're in debug by default unless you pass the argument "forReal"
 *
 */
define('DEBUG', !$argv[3] OR $argv[3] != 'forReal');

/**
 * Debug limit selection
 */
define('DEBUG_LIMIT', 10);

/**
 * Query update.
 */
define('UPDATE_KEY_QUERY', 'UPDATE '.$SITE_ID.'.LogActionAnnonceur SET statuTech = "%1$s" WHERE IDSociete = "%2$s" AND statuTech = "%3$s"');

function getUpdateKeyQuery ($rowObject) {
    $annStatutech = remove_accents(mb_strtolower($rowObject->annStatutech, PROJECT_CHARSET));
	$annStatutech = (trim($rowObject->annStatutech)!='')? $annStatutech : '------';
    $updateKeyQuery = sprintf(UPDATE_KEY_QUERY, $annStatutech, $rowObject->IDSociete, $rowObject->logStatutech);
    return $updateKeyQuery;
}


if (DEBUG) {
    echo "In debug mode.\n";
}
else {
    echo "Running on production mode\n";
}

echo "\n\n";

echo "---------------------------------\n";
echo "  REPAIR OF EMPTY STATUTECH\n";
echo "---------------------------------\n";
echo "\n";

$missingRepairableKeyQuery = "SELECT
	LogActionAnnonceur.IDSociete,
	LogActionAnnonceur.statuTech logStatutech,
	Annonceurs.statuTech annStatutech
FROM
	".$SITE_ID.".LogActionAnnonceur
	LEFT JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON LogActionAnnonceur.IDSociete=Annonceurs.RefFiche
WHERE
	LogActionAnnonceur.statuTech='?'
GROUP BY LogActionAnnonceur.IDSociete, LogActionAnnonceur.statuTech
ORDER BY IDSociete ";
if (DEBUG) {
    $missingRepairableKeyQuery .= " LIMIT " . DEBUG_LIMIT;
}
echo $missingRepairableKeyQuery . ";\n";

$missingRepairableKeyResult = mysql_load_balanced_query($missingRepairableKeyQuery);
if ($missingRepairableKeyResult) {
    $repairableKeysNb = mysql_num_rows($missingRepairableKeyResult);
    echo "Updating " . $repairableKeysNb . " rows.\n";
    if ($repairableKeysNb > 0) {
        while ($rowToFix = mysql_fetch_object($missingRepairableKeyResult)) {
            $updateQuery = getUpdateKeyQuery($rowToFix);
            echo $updateQuery . "\n";
            if (!DEBUG) {
                if (mysql_load_balanced_query($updateQuery)) {
                    echo "=> Update completed\n";
                }
                else {
                    echo "=> !!!!! Error: " . mysql_error() . "\n";
                }
            }
        }
    }
}
else {
    echo "Error selecting: " . mysql_error() . "\n";
}
?>
