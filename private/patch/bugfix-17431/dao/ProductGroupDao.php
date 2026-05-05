<?php
/**
 * Description of ProductGroupDao.
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Classe ProductGroupDao.
 */
class ProductGroupDao
{

    /**
     * Cherche et retourne l'ID du groupe temporaire de la société.
     *
     * @param integer $companyId ID de la société.
     *
     * @return integer
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function findTemporaryGroupForCompanyId($companyId)
    {
        $intCompanyId = TypeCaster::toInteger($companyId);

        $directQueryTpl = '
            SELECT
                pg.`ID`
            FROM
                `ProductGroup` pg
            INNER JOIN
                `ProductGroupName` pgn on pgn.`groupId` = pg.`ID`
            WHERE
                pg.`CompanyID` = %d
                AND pg.`isGenericGroupName` = %d
                AND pgn.`groupLanguage` = %s
                AND pgn.`groupName` = %s;
            ';

        $directQuery = sprintf(
            $directQueryTpl,
            $intCompanyId,
            1,
            '\'En\'',
            '\'EXPLOITATION_GROUP\''
        );

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('MySQL ERROR:' . mysql_error() . '.');
        }

        $resultObject = mysql_fetch_object($result);
        if (FALSE === $resultObject) {
            return NULL;
        }

        return $resultObject->ID;
    }

    /**
     * Ajoute un groupe temporaire pour une société.
     *
     * @param integer $companyId ID de la société.
     *
     * @return integer
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function insertTemporaryGroupForCompanyId($companyId)
    {
        $intCompanyId = TypeCaster::toInteger($companyId);

        // Ajout du groupe temporaire.
        $directQueryTpl = '
            INSERT INTO
                `ProductGroup` (`ID`, `Name`, `CompanyId`, `GroupOrder`,
                              `groupStatus`, `UrlCustomerGroup`, `isGenericGroupName`)
            SELECT
                %1$s, %2$s, %3$d, MAX(`GroupOrder`),
                %4$s, %5$s, %6$d
            FROM
                `ProductGroup`
            WHERE
                `CompanyId` = %3$d;
            ';

        $directQuery = sprintf(
            $directQueryTpl,
            'NULL',
            '\'EXPLOITATION_GROUP\'',
            $intCompanyId,
            '\'INITIAL_STATUS\'',
            '\'\'',
            1
        );

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('L\'ajout du groupe temporaire à échoué pour la société "' . $companyId . '" (ERROR:' . mysql_error() . ').');
        }

        $intNewGroupId  = mysql_insert_id();

        // Ajout du nom du groupe temporaire.
        $this->_insertTemporaryGroupName($intNewGroupId);

        return $intNewGroupId;
    }

    /**
     * Ajoute un nom de groupe temporaire en anglais.
     *
     * @param integer $intGroupId ID du groupe.
     *
     * @throws Exception En cas d'erreur SQL.
     */
    private function _insertTemporaryGroupName($intGroupId)
    {
        // Ajout du groupe temporaire.
        $directQueryTpl = '
            INSERT INTO
                `ProductGroupName` (`id`, `groupId`, `groupLanguage`, `groupName`)
            VALUES
                (NULL, %d, %s, %s);
            ';

        $directQuery = sprintf(
            $directQueryTpl,
            $intGroupId,
            '\'EN\'',
            '\'EXPLOITATION_GROUP\''
        );

        $result = mysql_load_balanced_query($directQuery);
        if (FALSE === $result) {
            throw new Exception('L\'ajout du nom de groupe temporaire à échoué pour le groupe "' . $intGroupId . '" (ERROR:' . mysql_error() . ').');
        }
    }

}
?>
