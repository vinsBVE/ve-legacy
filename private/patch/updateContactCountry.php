<?php
/**
 * Patch temporaire pour insérer uniquement des pays niveau 0 à partir des contacts insérés avec des zones intermédiaires (EX. USA...).
 * 
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 * @version $Id$
 */
if (FALSE === isset($SITE_ID) && TRUE === isset($argv[1])) {
    $SITE_ID = $argv[1];
}

if (FALSE === isset($SITE_NAME) && TRUE === isset($argv[2])) {
    $SITE_NAME = $argv[2];
}

// Définition de l'aide.
$help = <<< EOF
Usage: php updateContactCountry.php di www

EOF;

if (FALSE === isset($SITE_ID) || FALSE === isset($SITE_NAME)) {
    echo $help;
    die;
}

include_once '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
include_once("/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php");

$countriesList = array(
    # USA ZONES
    '70' => '8263 8272 8273 8287 8296 8303 8305 8309 8312 8264 8265 8267 8268 8274 8275 8289 8291 8294 8300 8307 8311 8314 8269 8270 8271 8282 8283 8284 8292 8293 8295 8301 8302 8308 8277 8280 8285 8298 8266 8276 8278 8279 8281 8286 8288 8290 8297 8299 8304 8306 8313',
    '8328' => '8263 8272 8273 8287 8296 8303 8305 8309 8312',
    '8329' => '8264 8265 8267 8268 8274 8275 8289 8291 8294 8300 8307 8311 8314',
    '8330' => '8269 8270 8271 8282 8283 8284 8292 8293 8295 8301 8302 8308',
    '8331' => '8277 8280 8285 8298',
    '8332' => '8266 8276 8278 8279 8281 8286 8288 8290 8297 8299 8304 8306 8313',

    # AFRICA AND MIDDLE EAST ZONES
    '393' => '14 65 99 100 103 107 112 116 158 163 204 219 230 8333 8339 8347 8377',
    '8321' => '6 64 118 133 216',
    '8322' => '27 38 45 57 78 80 88 117 129 137 151 152 191 193 212',
    '8323' => '61 71 109 179 197 198 207',
    '8324' => '41 51 77 159 208 8315 8319',
    '8325' => '3 10 34 124 146 147 232 233 8363 8371 8378 8379 8388',

    # LATIN AMERICA ZONES
    '396' => '26 56 59 87 94 139 150 164 187 8341 8342 8344 8346 8348 8349 8352 8353 8357 8359 8360 8361 8365 8366 8370 8376 8384 8385 8386 8387',
    '392' => '15 32 35 46 49 66 166 168 202 222 225 406 8355 8358',

    # EUROPE ZONES
    '397' => '60 75 102 155 200 8356',
    '398' => '37 69 96 115 120 171 177 221 231 394 395 404 405 408 409 410 8337 8338 8369',
    '389' => '7 19 25 48 68 76 82 101 104 130 167 174 178 201 8335 8340 8367 8368 8380 8393',
    
    # ASIA ZONES
    '8326' => '23 36 40 95 98 113 122 126 169 194 206 210 211 228 8320 8350 8372',
    '8327' => '47 55 97 106 144 149 161 401 402 403 8336 8345 8362 8364 8381 8383');

// Parcours de la liste des pays à mettre à jour.
$BR = "\n";

echo 'Début de la mise à jour: ' . date('Y-m-d H:m:i') . $BR;
foreach ($countriesList as $countryId => $strSubCountryList) {
    $arrSubCountryList = explode(' ', $strSubCountryList);
    echo 'Mise à jour de la zone "' . $countryId . '"' . $BR;
    
    // Sélection des contact à traiter pour un pays donné.
    $querySelect = '
                     SELECT
                         c.`ID` as contactId,
                         c.`RefSociete` as companyId
                     FROM
                         `Contact` c
                     INNER JOIN
                         `AssoContactPays` acp ON c.`ID` = acp.`RefContact`
                     WHERE
                         acp.`RefPays` = ' . $countryId;

    echo $querySelect . $BR;
    
    $result = mysql_load_balanced_query($querySelect);
        
    if (!$result) {
        echo 'ERREUR : ' . mysql_error() . $BR;
        continue;
    }
    
    while($row = mysql_fetch_assoc($result)) {
        // Pour chaque sous-pays, on vérifie qu'aucun autre contact de la société n'y est associé.
        foreach ($arrSubCountryList as $subCountryId) {
            $querySelect = '
                             SELECT
                                 COUNT(c.`ID`) as countContact
                             FROM
                                 `Contact` c
                             INNER JOIN
                                 `AssoContactPays` acp ON c.`ID` = acp.`RefContact`
                             WHERE
                                c.`RefSociete` = ' . $row['companyId'] . '
                                 AND acp.`RefPays` = ' . $subCountryId;
            
            $resultCountContactForCountry = mysql_load_balanced_query($querySelect);
        
            if (!$resultCountContactForCountry) {
                echo 'ERREUR : ' . mysql_error() . $BR;
                continue;
            }

            $rowResultCount = mysql_fetch_assoc($resultCountContactForCountry);

            // Si aucun contact pour la société courante n'est associé au sous-pays, on l'insère.
            if ('0' == $rowResultCount['countContact']) {
                $queryInsert = 'INSERT INTO AssoContactPays(`RefContact`, `RefPays`)
                                VALUES (' . $row['contactId'] . ', ' . $subCountryId . ');';
                
                echo $queryInsert . $BR;
                
                $resultInsert = mysql_load_balanced_query($queryInsert);
                if (!$resultInsert) {
                    echo 'Mise à jour échoué pour le contact "' . $row['contactId'] . ' dans la zone "' . $subCountryId . '" !' . mysql_error();
                }
            }
        }
    }
}
echo 'Fin de la mise à jour: ' . date('Y-m-d H:m:i') . $BR;
?>
