<?php
require_once("TableBdd.class.php");
/**
 * Classe chargée d'opérations élémentaires de selection sur la table ModifProduitStand
 */
class ModifProduitStand extends TableBdd
{
    /**
     * Nom de la table sur laquelle la classe opère
     * @private
     * @var string
     */
    var $table = "ModifProduitStand";

    /**
     * Constructeur
     * @public
     * @return &object
     */
    public function ModifProduitStand() {
        parent::TableBdd();
    }

    /**
     * Retourne la liste des produits modifiés et des nouveaux produits, pour une société.
     *
     * @param integer $s l'id de la societe
     *
     * @return &object array La liste des enregistrements retournés.
     */
    public function getListComparModifProduit($s) {

        // Vérification du parametre $s et convertion en integer si necessaire.
        if (FALSE === ParametersValidator::isNotNull($s)) {
            throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Le paramètre ne doit pas être NULL.');
        }

        if(TRUE !== ParametersValidator::isInteger($s)) {
            $s = TypeCaster::convertStringToInteger($s);
        }

        $productModification = Application::getIocComponent('ProductModificationDb');
        $retour = $productModification->getListComparModifProduit(Application::getContextBean(), $s);

        return $retour;
    }

    /**
     * Retourne la liste des produits modifiés et des nouveaux produits
     * @public
     * @return &object array la liste des enregistrements retournés.
     */
    public function getAllComparModifProduit() {
    	$query = "SELECT ModifProduitStand.*";

        $querySelect = '';
        $queryJoin = '';
        foreach (Application::getAllLanguage() as $language) {
            $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
            $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
            $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
                ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::SINGULAR . "'";
            $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
            $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
            $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
                ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::PLURAL . "'";
        }

    	// Récuperer les produit ou il y a eu des modifications seulement
    	$query .= $querySelect . "
        	FROM ModifProduitStand
        		INNER JOIN Produit ON Produit.ID = ModifProduitStand.ID
            LEFT JOIN Scenario
                ON Scenario.id = ModifProduitStand.scenarioId
        	" . $queryJoin . "
        	WHERE
            	ModifProduitStand.scenarioId IS NOT NULL
            	OR ModifProduitStand.Marque IS NOT NULL
            	OR ModifProduitStand.VisibleEnLigne IS NOT NULL
            	OR ModifProduitStand.Longueur IS NOT NULL
            	OR ModifProduitStand.ModifImage IS NOT NULL
            	OR ModifProduitStand.deleted IS NOT NULL
            	OR ModifProduitStand.RemarqueClient IS NOT NULL
        ";

        $res = mysql_load_balanced_cache_query($query) or die(mysql_error());
        $retour = array();
        if (is_resource($res)) {
            while ($obj= mysql_fetch_object($res)) {
                $retour[$obj->ID] = $obj;
            }
        }
        return $retour;
    }

    /**
     * Retourne la liste des nouveaux produits pour une societe
     * @public
     * @param integer $id id de la societe
     * @return &object array la liste des enregistrements retournés.
     */
    public function getNewProdBySoc($id) {
        $query = "SELECT * "
                . "FROM Produit p
                    WHERE p.scenarioId IS NULL AND p.RefSociete = $id;";
        $res = mysql_load_balanced_cache_query($query);
        $retour = array();
        if ( is_resource($res) ){
            while( $obj= mysql_fetch_object($res) ){
                $retour[$obj->ID] = $obj;
            }
        }
        return $retour;
    }

    /**
     * Efface les tuples ayants tous les champs "interessant" à null
     * @public
     * @return mysql result
     */
    public function deleteNullRow(){
        $query = "DELETE FROM " . $this->table
                . " WHERE scenarioId IS NULL "
                . "AND RefSousCat IS NULL "
                . "AND VisibleEnLigne IS NULL "
                . "AND ModifImage IS NULL "
                . "AND Marque IS NULL "
                . "AND deleted IS NULL";
        $res = mysql_load_balanced_cache_query($query);
        return $res;
    }

}

?>
