<?php
/**
 * DAO de gestion des produits.
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Classe ProductDao.
 */
class ProductDao
{

     /**
     * Met tous les produits dans groupe offline.
     *
     * @return void
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function updateProductWithoutGroupOffline()
    {
        $directQuery = '
            UPDATE
                `Produit` p
            LEFT JOIN
                `ProductGroupOrder` pgo ON p.`ID` = pgo.`ProductID`
            SET
                p.`VisibleEnLigne` = "0"
            WHERE
                pgo.`GroupID` IS NULL;';

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('MySQL ERROR:' . mysql_error() . '.');
        }
    }

    /**
     * Récupère la liste des Id de société avec des produits sans groupe.
     *
     * @param integer $companyId ID de la company courante (facultatif).
     *
     * @return array
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function findCompanyListWithProductsWithoutGroup($companyId = NULL)
    {
        $companyCondition = '';
        if (NULL !== $companyId) {
            $intCompanyId = TypeCaster::toInteger($companyId);
            $companyCondition = sprintf(' AND p.RefSociete = %d', $intCompanyId);
        }
        $directQuery = '
            SELECT
                COUNT(p.`ID`) AS "nbProducts",
                p.`RefSociete` AS "companyId"
            FROM
                `Produit` p
            WHERE
                p.`ID` NOT IN (
                    select pgo.`ProductID` FROM `ProductGroupOrder` pgo
                ) '.
                $companyCondition . '
            GROUP BY
                p.RefSociete;';

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('MySQL ERROR:' . mysql_error() . '.');
        }

        $arrCompanyList = array();
        while ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
            $arrCompanyList[] = $row;
        }

        return $arrCompanyList;
    }

    /**
     * Cherche et retourne la liste des ID produits sans groupe pour une société.
     *
     * @param integer $companyId ID de la société.
     *
     * @return array
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function findProductIdListWithoutGroupForCompanyId($companyId)
    {
        $intCompanyId = TypeCaster::toInteger($companyId);
        $directQueryTpl = '
            SELECT
                p.`ID`
            FROM
                `Produit` p
            LEFT JOIN
                `ProductGroupOrder` pgo ON p.`ID` = pgo.`ProductID`
            WHERE
                pgo.`GroupID` is NULL
                AND p.`RefSociete` = %d;';

        $directQuery = sprintf($directQueryTpl, $intCompanyId);
        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('MySQL ERROR:' . mysql_error() . '.');
        }

        $arrProductList = array();
        while ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
            $arrProductList[] = $row['ID'];
        }

        return $arrProductList;
    }

}
?>
