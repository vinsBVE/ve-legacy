<?php
/**
 * utilisation
 * php -q -f /home/dirind/www/www/private/ResetSocieteTest/ResetSocieteTest.cron.php di www
 *
 * 3 paramètres le SITE_ID, le SITE_NAME et le DEBUG
 * mettre DEBUG en 3eme argument force l'affichage des commandes en prod
 */
$cron = true;
if(!isset($__GLOB__)) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
}

$verbose = ($__GLOB__->CONTEXT() == 'DEV') || (isset($argv[3]) && ($argv[3] == 'DEBUG'));

function devEcho($str) {
	global $verbose, $cron;
	if(!$verbose) return '';
	// saut de ligne
	$bl = ($cron ? '' : '<br/>')."\n";
	if(is_array($str)) $str = implode($bl, $str);
	echo $str.$bl;
}

require('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/ResetSocieteTest/SocieteTest.'.$__GLOB__->SITE_ID().'.php');
require_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/DiPoPImageNe.class.php');
require_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/lib/LibCache.class.php');
require_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/GestionLog.class.php');
if(isset($Societe)) {
    $intSiteId = BatchContextManagerImpl::getSiteId(Application::getSiteId());
    $imageProcessingManager = Application::getImageProcessingManagerInstance();

    // On récupère la liste des produits associés à la société afin de supprimer les images.
    $strQuerySelect = 'SELECT
                           `ID`
                       FROM
                           `Produit`
                       WHERE
                           `RefSociete` = %1$d';

    $strQuerySelect = sprintf($strQuerySelect, (integer) $Societe['ID']);

    $arrResult = mysql_load_balanced_query($strQuerySelect);

    while ($arrResult && $arrData = mysql_fetch_assoc($arrResult)) {
        $imageProcessingManager->deleteImagesByElementId($intSiteId, $arrData['ID'], 'product');
    }

    // On nettoie les differentes presences de la societe (produits, salon, ...)
    $sqlClean = array(
    	'DELETE FROM ModifProduitStand WHERE RefSociete = '.$Societe['ID'],
    	'DELETE FROM ModifSocieteStand WHERE ID = '.$Societe['ID'],
        'DELETE FROM IdpTextRewritingSource WHERE productId = '.$Produit['ID'],
        'DELETE FROM IdpTextRewritingHistory WHERE productId = '.$Produit['ID'],
        'DELETE FROM ProductSuggestion WHERE productId = '.$Produit['ID'],
        'DELETE FROM ProductPrice WHERE productId ='.$Produit['ID'],
    	'DELETE FROM Produit WHERE RefSociete = '.$Societe['ID'],
    	'DELETE
            pgn.*
         FROM
            ProductGroupName pgn
         INNER JOIN
            ProductGroup pg on pgn.groupId = pg.ID
         WHERE pg.CompanyID = '.$Societe['ID'],
    	'DELETE FROM ProductGroup WHERE CompanyID = '.$Societe['ID'],
    	'DELETE FROM SalonParticipation WHERE RefSociete = '.$Societe['ID'],
    	'DELETE FROM PDFDetails WHERE PDFDetails.IDPDF IN (SELECT ID FROM PDF WHERE PDF.IDSociete = '.$Societe['ID'].')',
    	'DELETE FROM PDF WHERE IDSociete = '.$Societe['ID'],
    	'DELETE FROM AvailableGeolocByCompany WHERE companyId = '.$Societe['ID']
    );

    devEcho('Nettoyage des differentes entrées liées à la société '.$Societe['ID']);
    devEcho($sqlClean);

    $fields = array();
    $values = array();

    //we read the name AssoTech in order not to change
    $sqlAssoTech = 'SELECT AssoTech FROM Societe WHERE ID = ' . $Societe['ID'] . ' LIMIT 1';
    $resultAssoTech = mysql_load_balanced_query($sqlAssoTech);
    if($resultAssoTech && ($assoTech = mysql_fetch_assoc($resultAssoTech))) {
    	$Societe['AssoTech'] = $assoTech['AssoTech'];
    }

    // On traite les valeurs de la societe pour l'insertion en base
    foreach($Societe as $field => $value) {
    	$fields['Societe'][] = '`'.$field.'`';
    	if(is_null($value)) $values['Societe'][] = 'NULL';
    	elseif(is_int($value)) $values['Societe'][] = intval($value);
    	else $values['Societe'][] = '"'.addslashes($value).'"';

    }
    // insert values of company's associated countries into database
    foreach($AvailableGeolocByCompany as $field => $value){
    	$fields['AvailableGeolocByCompany'][] = '`'.$field.'`';
    	if(is_null($value)) $values['AvailableGeolocByCompany'][] = 'NULL';
    	elseif(is_int($value)) $values['AvailableGeolocByCompany'][] = intval($value);
    	else $values['AvailableGeolocByCompany'][] = '"'.addslashes($value).'"';
    }
    // On traite les valeurs du produit pour l'insertion en base
    foreach($Produit as $field => $value) {
    	$fields['Produit'][] = '`'.$field.'`';
    	if(is_null($value)) $values['Produit'][] = 'NULL';
    	elseif(is_int($value)) $values['Produit'][] = intval($value);
    	else $values['Produit'][] = '"'.addslashes($value).'"';
    }

    // On traite les valeurs des groupes de produit pour l'insertion en base
    foreach($ProductGroup as $field => $value) {
    	$fields['ProductGroup'][] = '`'.$field.'`';
    	if(is_null($value)) $values['ProductGroup'][] = 'NULL';
    	elseif(is_int($value)) $values['ProductGroup'][] = intval($value);
    	else $values['ProductGroup'][] = '"'.addslashes($value).'"';
    }

    // On traite les valeurs des noms de groupe de produit pour l'insertion en base
    foreach($ProductGroupName as $field => $value) {
    	$fields['ProductGroupName'][] = '`'.$field.'`';
    	if(is_null($value)) $values['ProductGroupName'][] = 'NULL';
    	elseif(is_int($value)) $values['ProductGroupName'][] = intval($value);
    	else $values['ProductGroupName'][] = '"'.addslashes($value).'"';
    }
    // On traite les valeurs du produit pour l'insertion en base
    foreach($ProductGroupOrder as $field => $value) {
    	$fields['ProductGroupOrder'][] = '`'.$field.'`';
    	if(is_null($value)) $values['ProductGroupOrder'][] = 'NULL';
    	elseif(is_int($value)) $values['ProductGroupOrder'][] = intval($value);
    	else $values['ProductGroupOrder'][] = '"'.addslashes($value).'"';
    }
    // On traite les valeurs de la participation à un salon pour l'insertion en base
    $sqlIdSalon = 'SELECT ID FROM Salon WHERE online = -1 AND dateFin >= "'.date('Y-m-d H:i:s').'" AND zoneGeo = 8318 ORDER BY RAND() LIMIT 1';
    $resultIdSalon = mysql_load_balanced_query($sqlIdSalon);
    if($resultIdSalon && ($idSalon = mysql_fetch_assoc($resultIdSalon))) {
    	$Salon['idSalon'] = intval($idSalon['ID']);
    }
    foreach($Salon as $field => $value) {
    	$fields['Salon'][] = '`'.$field.'`';
    	if(is_null($value)) $values['Salon'][] = 'NULL';
    	elseif(is_int($value)) $values['Salon'][] = intval($value);
    	else $values['Salon'][] = '"'.addslashes($value).'"';
    }

    // S'il y a une société de test à reseter.
    if (TRUE === isset($fields['Societe'])) {
        $sqlInsert = array('REPLACE INTO Societe ('.implode(', ', $fields['Societe']).') VALUES ('.implode(', ', $values['Societe']).')');

        if (TRUE === isset($fields['AvailableGeolocByCompany'])) {
            $sqlInsert[] = 'REPLACE INTO AvailableGeolocByCompany ('.implode(', ', $fields['AvailableGeolocByCompany']).') VALUES ('.implode(', ', $values['AvailableGeolocByCompany']).')';
        }

        if (TRUE === isset($fields['Produit'])) {
            $sqlInsert[] = 'REPLACE INTO Produit ('.implode(', ', $fields['Produit']).') VALUES ('.implode(', ', $values['Produit']).')';
        }

        if (TRUE === isset($fields['ProductGroup'])) {
            $sqlInsert[] = 'REPLACE INTO ProductGroup ('.implode(', ', $fields['ProductGroup']).') VALUES ('.implode(', ', $values['ProductGroup']).')';
        }

        if (TRUE === isset($fields['ProductGroupName'])) {
            $sqlInsert[] = 'REPLACE INTO ProductGroupName ('.implode(', ', $fields['ProductGroupName']).') VALUES ('.implode(', ', $values['ProductGroupName']).')';
        }

        if (TRUE === isset($fields['ProductGroupOrder'])) {
            $sqlInsert[] = 'REPLACE INTO ProductGroupOrder ('.implode(', ', $fields['ProductGroupOrder']).') VALUES ('.implode(', ', $values['ProductGroupOrder']).')';
        }

        if (TRUE === isset($fields['Salon'])) {
            $sqlInsert[] = 'REPLACE INTO SalonParticipation ('.implode(', ', $fields['Salon']).') VALUES ('.implode(', ', $values['Salon']).')';
        }

        devEcho('Re-insertion des entrées dans les différentes tables');
        devEcho($sqlInsert);

        mysql_onlast_balanced_query($sqlClean);
        mysql_onlast_balanced_query($sqlInsert);

        $fields = array();
        $values = array();
        foreach($PDF as $field => $value) {
            $fields['PDF'][] = '`'.$field.'`';
            if(is_null($value)) $values['PDF'][] = 'NULL';
            elseif(is_int($value)) $values['PDF'][] = intval($value);
            else $values['PDF'][] = '"'.addslashes($value).'"';
        }
        foreach($PDFDetails as $field => $value) {
            $fields['PDFDetails'][] = '`'.$field.'`';
            if(is_null($value)) $values['PDFDetails'][] = 'NULL';
            elseif(is_int($value)) $values['PDFDetails'][] = intval($value);
            else $values['PDFDetails'][] = '"'.addslashes($value).'"';
        }

        if (isset($PDF) && isset($PDFDetails)) {
            $sqlInsert = array(
                'REPLACE INTO PDF ('.implode(', ', $fields['PDF']).') VALUES ('.implode(', ', $values['PDF']).')',
                'REPLACE INTO PDFDetails ('.implode(', ', $fields['PDFDetails']).') VALUES ('.implode(', ', $values['PDFDetails']).')'
            );
        }

        devEcho('Insertion des entrées PDF');
        devEcho($sqlInsert);

        mysql_onlast_balanced_query($sqlInsert);
    }
}

// On met les societés de test offline pour les différents portails.
if( isset($tabSocieteOffline) && count($tabSocieteOffline) > 0 ) {
    foreach ($tabSocieteOffline as $offlineSocieteId) {
        $selectStatutOfSociete = 'SELECT `StatutCom` FROM `Societe` WHERE `ID` = %d';
        $selectStatutOfSociete = sprintf($selectStatutOfSociete,$offlineSocieteId);
        $resultStatutOfSociete = mysql_load_balanced_query($selectStatutOfSociete);

        if($resultStatutOfSociete) {
            $rowStatutOfSociete = mysql_fetch_assoc($resultStatutOfSociete);

            if(0 >= $rowStatutOfSociete['StatutCom']) {
                continue;
            }

            $updateSetToOfflineSociete = 'UPDATE `Societe` SET `StatutCom` = -1 WHERE `ID` = %d';
            $updateSetToOfflineSociete = sprintf($updateSetToOfflineSociete,$offlineSocieteId);
            $resultSetToOfflineSociete = mysql_load_balanced_query($updateSetToOfflineSociete);
        }
    }

}
?>
