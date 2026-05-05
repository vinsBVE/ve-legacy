<?php
/**
 *
 * Script pour la correction du problème d'encodage sur n'importe quel champs de n'importe quelle table.
 * lancement php /home/dirind/www/www/private/cleanSpecialCharsDataBase.php SITE_ID TABLE_NAME COLUMN_NAME PRIMARY_KEY COUNT_ROWS
 *
 * @example php /home/dirind/www/www/private/cleanSpecialCharsDataBase.php ae Produit IDPTexteFr ID 1
 */
if (TRUE === isset($argv[1]) && TRUE === isset($argv[2]) && TRUE === isset($argv[3]) && TRUE === isset($argv[4]) ){
    $strTableName  = $argv[2];
    $strColumnName = $argv[3];
    $strPrimaryKey = $argv[4];
} else {
    echo ' AIDE D\'EXECUTION DU BATCH :

            - SITE_ID     : le site id "ae, me, di, ne, ag, ar" (Obligatoire)
            - TABLE_NAME  : la table en question (Obligatoire)
            - COLUMN_NAME : la colonne à modifiée (Obligatoire)
            - PRIMARY_KEY : la clé primaire de la table (Obligatoire)
            - COUNT_ROWS  : si vous voulez juste le nombre d\'enregistrement qui vont être modifier (optionnel)
                            il prend la valeur 0 si vous voulez le désactiver sinon la valeur 1 valeur par defaut.
    ';
    echo "\n";
    die;
}

if(FALSE === isset($SITE_ID) && TRUE === isset($argv[1])) {
    $SITE_ID = $argv[1];
}

if(FALSE === isset($SITE_NAME)) {
	$SITE_NAME = 'www';
}

$strCount = '1';
if (TRUE === isset($argv[5])) {
    $strCount = $argv[5];
}


//inclusions générales
include_once '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
include_once(Application::getPathBeginning() . '/restricted/lib/LibString.class.php');

$strSpecialChar  = '8C';
$arrSpecialChars = array(
        '60', 'A5', '25', 'B1', 'A7', '5E', 'BF', 'BB', 'AB',
        'BC', '89', '83', 'B4', '40', 'B2', 'B3', 'B0', 'AE',
        'A9', '9C', '80', 'F7', 'C6', 'E6', '92', '81', '84',
        '82', '93', '94', '95', '2c', '85', '99'
);

// Afficher le nombre d'enregistrement qui seront affectés.
if('1' == $strCount){

    $tplQuerySelect = '
        SELECT COUNT(*) FROM %2$s.%3$s
        WHERE %1$s != \'\'
        AND (
                %1$s LIKE CONCAT(\'%%\', x\'%4$s\', \'%%\')

    ';

    $strQuerySelect = sprintf($tplQuerySelect, $strColumnName, $SITE_ID, $strTableName,  $strSpecialChar );

    $tplQuerySelectWhere = '';
    foreach ($arrSpecialChars as $specialChar) {
        $tplQuerySelectWhere = '
            OR %1$s LIKE CONCAT(\'%%\',x\'%2$s\' , \'%%\')
        ';
        $strQuerySelectWhere .= sprintf($tplQuerySelectWhere, $strColumnName,  $specialChar );
    }

    $strQuerySelect .= $strQuerySelectWhere . ');';

    $resultSelect = mysql_load_balanced_query($strQuerySelect);

    $intNbrRows   = mysql_fetch_row($resultSelect);
    echo sprintf('Le nombre d\'enregistrement qui seront affectés est : %d', $intNbrRows[0]) . "\n";
    die;

}
else {
    $tplQuerySelect = '
        SELECT %1$s, %2$s FROM %3$s.%4$s
        WHERE %2$s != \'\'
        AND (
                %2$s LIKE CONCAT(\'%%\', x\'%5$s\', \'%%\')

    ';

    $strQuerySelect = sprintf($tplQuerySelect, $strPrimaryKey, $strColumnName, $SITE_ID, $strTableName,  $strSpecialChar );

    $tplQuerySelectWhere = '';
    foreach ($arrSpecialChars as $specialChar) {
        $strQuerySelectWhere = '
            OR %1$s LIKE CONCAT(\'%%\',x\'%2$s\' , \'%%\')
        ';
        $tplQuerySelectWhere .= sprintf($strQuerySelectWhere, $strColumnName,  $specialChar );
    }

    $strQuerySelect .= $tplQuerySelectWhere . ');';

    $resultSelect = mysql_load_balanced_query($strQuerySelect);

    if(FALSE !== $resultSelect){
        while ($row = mysql_fetch_row($resultSelect)){
            try {
                // Debut transaction
                mysql_load_balanced_query('BEGIN');

                $tplQueryUpdate = '
                    UPDATE %1$s.%2$s
                    SET %3$s = \'%4$s\'
                    WHERE %5$s = %6$s;
                ';

                $strQueryUpdate = sprintf($tplQueryUpdate, $SITE_ID, $strTableName, $strColumnName, $row['1'], $strPrimaryKey, $row['0']);
                $resultUpdate = mysql_load_balanced_query($strQueryUpdate);

                if(FALSE !== $resultUpdate){
                    // Commiter le lot de requetes update
                    mysql_load_balanced_query('COMMIT');
                }

            } catch (Exception $e) {
                // On rollback les requêtes SQL en cas d'erreurs.
                mysql_load_balanced_query('ROLLBACK');
            }
        }
}
}
