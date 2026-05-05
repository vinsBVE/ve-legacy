<?php
/**
 * DAO de gestion des ordre de groupe pour les produits.
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Classe ProductGroupOrderDao.
 */
class ProductGroupOrderDao
{

    /**
     * Insère des produits sans groupe d'une société dans le groupe par temporaire.
     *
     * @param integer $companyId ID de la société.
     * @param integer $productId ID du produit.
     * @param integer $groupId   ID du groupe temporaire.
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function insertProductGroupOrderForProductWihoutGroup($productId, $groupId)
    {
        $intProductId = TypeCaster::toInteger($productId);
        $intGroupId = TypeCaster::toInteger($groupId);

        // Ajout du groupe temporaire.
        $directQueryTpl = '
            INSERT INTO
                `ProductGroupOrder` (`GroupID`, `ProductID`, `ProductOrder`)
            SELECT
                    %1$d, %2$d, IFNULL(MAX(pgo.`ProductOrder`) +1, 1)
            FROM
                `ProductGroupOrder` pgo
            WHERE
                pgo.`GroupID` = %1$d;';

        $directQuery = sprintf(
            $directQueryTpl,
            $intGroupId,
            $intProductId
        );

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('L\'ajout du produit "' . $productId . '" dans le groupe "' . $groupId . '" a échoué (ERROR:' . mysql_error() . ').');
        }
    }

}

?>
