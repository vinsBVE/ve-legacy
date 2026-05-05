<?php
$siteName = NULL;

try {
    // On vérivie si le siteName est passé en paramètre.
    if(FALSE === isset($argv[1])) {
        throw new Exception('Le siteName n\'est pas défini');
    }

    $strSiteName = $argv[1];

    // Récuperation du siteId en fonction du siteName.
    switch ($strSiteName) {
        case 'di':
            $intSiteId = 1;
            break;
        case 'ae':
            $intSiteId = 2;
            break;
        case 'ne':
            $intSiteId = 3;
            break;
        case 'me':
            $intSiteId = 4;
            break;
        default:
            throw new Exception('Aucun intSiteId ne correspond au strSiteName suivant : ' . $strSiteName);
            break;
    }

    // Instance de connexion à la BDD./*10.80.31.11*/
    $mysqli = new mysqli('10.80.31.10', 'dieu', 'ueid', 'common');

    // On met à jour les ordres dans la table ImageElement.
    $strQuery = 'UPDATE
                    `common`.`ImageElement`
                 SET
                    `order` = 1
                 WHERE
                    `siteId` = %1$d
                    AND `businessTypeId` = 1
                    AND `mainPicture` = 1';

    $strQuery = sprintf($strQuery, $intSiteId);

    // Execution de la requête.
    $result = $mysqli->query($strQuery);

    if (FALSE === $result) {
        throw new Exception('La requête suivante ne \'est pas exécutée : ' . $strQuery);
    }

    unset($result);
    unset($strQuery);

    $strQuery = 'UPDATE
                    `common`.`ImageElement`
                 SET
                    `order` = 0
                 WHERE
                    `siteId` = %1$d
                    AND `businessTypeId` = 1
                    AND `mainPicture` = 0';

    $strQuery = sprintf($strQuery, $intSiteId);

    // Execution de la requête.
    $result = $mysqli->query($strQuery);

    if (FALSE === $result) {
        throw new Exception('La requête suivante ne \'est pas exécutée : ' . $strQuery);
    }

    unset($result);
    unset($strQuery);

    // On sélectionne les images à traiter.
    $strSelectQuery = 'SELECT
                           `id`,
                           `elementId`
                       FROM
                           `common`.`ImageElement`
                       WHERE
                           `siteId` = %1$d
                           AND `businessTypeId` = 1
                           AND `order` = 0
                           LIMIT 1';

    $strSelectQuery = sprintf($strSelectQuery, $intSiteId);

    $hasRow = TRUE;

    do {
        // On execute la requête.
        $objSelectResult = $mysqli->query($strSelectQuery);

        // On vérifie si l'on a des résultats.
        if (!$objSelectResult instanceof mysqli_result || $objSelectResult->num_rows < 1) {
            $hasRow = FALSE;
            continue;
        }

        // On récupère les données.
        $arrDatas = $objSelectResult->fetch_assoc();
        unset($objSelectResult);

        $intImageId = (integer) $arrDatas['id'];
        $intElementId = (integer) $arrDatas['elementId'];
        unset($arrDatas);

        // On sélectionne l'ordre max.
        $strSelectOrderQuery = 'SELECT
                                    MAX(`order`) as `orderImage`
                                FROM
                                    `common`.`ImageElement`
                                WHERE
                                    `siteId` = %1$d
                                    AND `businessTypeId` = 1
                                    AND elementId = %2$d';


        $strSelectOrderQuery = sprintf($strSelectOrderQuery,
                                                            $intSiteId,
                                                            $intElementId);

        // On execute la requête.
        $objSelectOrderResult = $mysqli->query($strSelectOrderQuery);

        if (!$objSelectOrderResult instanceof mysqli_result || $objSelectOrderResult->num_rows < 1) {
            continue;
        }

        // On récupère les données.
        $arrOrderDatas = $objSelectOrderResult->fetch_assoc();

        $intOrder = (integer) $arrOrderDatas['orderImage'];

        unset($objSelectOrderResult);
        unset($strSelectOrderQuery);
        unset($arrOrderDatas);

        // On sélectionne les enregistrements en base.
        $strUpdateQuery = 'UPDATE
                               `common`.`ImageElement`
                           SET
                               `order` = %1$d
                           WHERE
                               `id` = %2$d';

        $strUpdateQuery = sprintf($strUpdateQuery,
                                                  $intOrder + 1,
                                                  $intImageId);

        // On execute la requête.
        $objUpdateOrderResult = $mysqli->query($strUpdateQuery);

        if (FALSE === $objUpdateOrderResult) {
            throw new Exception('La requête suivante ne \'est pas exécutée : ' . $strUpdateQuery);
        }

        unset($objUpdateOrderResult);
        unset($strUpdateQuery);
    } while (TRUE === $hasRow);

    // On met à jour les produits en cours de modifications.
    $strSelectModifiedProducts = 'SELECT
                                    `ID`,
                                    `ModifImage`,
                                    `DeleteImage`
                                  FROM
                                      `%1$s`.`ModifProduitStand`
                                  WHERE
                                      `ModifImage` IS NOT NULL';

    $strSelectModifiedProducts = sprintf($strSelectModifiedProducts,
                                                                    $strSiteName);

    // On execute la requête.
    $objSelectModifiedProductsResult = $mysqli->query($strSelectModifiedProducts);

    // On vérifie si l'on a des résultats.
    if (!$objSelectModifiedProductsResult instanceof mysqli_result || $objSelectModifiedProductsResult->num_rows < 1) {
        exit;
    }

    // On parcours les enregistrements.
    while($arrDatas = $objSelectModifiedProductsResult->fetch_assoc()) {
        $intElementId = (integer) $arrDatas['ID'];
        $intModifiedImageId = (integer) $arrDatas['ModifImage'];
        $intDeletedImageId = (integer) $arrDatas['DeleteImage'];

        // On sélectionne toutes les images associé au produit.
        $strQuerySelectImages = 'SELECT
                                     `id`,
                                     `order`
                                 FROM
                                     `common`.`ImageElement`
                                 WHERE
                                    `siteId` = %1$d
                                    AND `businessTypeId` = 1
                                    AND elementId = %2$d
                                    ORDER BY
                                        `order` ASC';

        $strQuerySelectImages = sprintf($strQuerySelectImages,
                                                              $intSiteId,
                                                              $intElementId);

        // On execute la requête.
        $objSelectImagesResult = $mysqli->query($strQuerySelectImages);

        // On vérifie si l'on a des résultats.
        if (!$objSelectImagesResult instanceof mysqli_result || $objSelectImagesResult->num_rows < 1) {
            continue;
        }

        $arrImages = array();

        while ($arrImagesDatas = $objSelectImagesResult->fetch_assoc()) {
            $intOrder = (integer) $arrImagesDatas['order'];
            $arrImages[$intOrder] = (integer) $arrImagesDatas['id'];
        }

        unset($objSelectImagesResult);
        unset($arrImagesDatas);
        unset($strQuerySelectImages);

        if (0 !== $intDeletedImageId && $intDeletedImageId === $arrImages[1]) {
            unset($arrImages[1]);
        }

        $intNewOrder = 0;

        $arrSortOrder = array();

        foreach ($arrImages as $intOrderValue => $intImageId) {
            if ($intModifiedImageId === $intImageId) {
                $arrSortOrder[0] = $intImageId;
                continue;
            }

            $intNewOrder++;
            $arrSortOrder[$intNewOrder] = $intImageId;
        }

        unset($arrImages);

        // On ordonne le tableau.
        ksort($arrSortOrder);

        // On met à jour le champs 'OrderImage' de la table ModifProductStand.
        $strQueryUpdateModifiedProduct = 'UPDATE
                                              `%1$s`.`ModifProduitStand`
                                          SET
                                              `OrderImage` = \'%2$s\'
                                          WHERE
                                              `ID` = %3$d';

        $strQueryUpdateModifiedProduct = sprintf($strQueryUpdateModifiedProduct,
                                                                                $strSiteName,
                                                                                serialize($arrSortOrder),
                                                                                $intElementId);

        // On execute la requête.
        $objUpdateModifiedProductResult = $mysqli->query($strQueryUpdateModifiedProduct);

        // On vérifie si l'on a des résultats.
        if (FALSE === $objUpdateModifiedProductResult) {
            throw new Exception('La requête suivante ne \'est pas exécutée : ' . $strQueryUpdateModifiedProduct);
        }

        unset($objSelectImagesResult);
        unset($strQueryUpdateModifiedProduct);
    }

    // Fin.
    exit;
} catch (Exception $e) {
    $strTo = 'dev-error-prod@virtual-expo.com';
    $strSubject = "[$siteName] Erreur sur la mise à jour des ordres des images";
    $strMessage = "Une erreur s\'est produite.\n
        Exception reçue : " . $e->getMessage() . "\n";

    mail($strTo, $strSubject, $strMessage);
    throw $e;
}
?>
