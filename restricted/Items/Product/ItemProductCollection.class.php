<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/Product/ItemProduct.class.php');

class ItemProductCollection extends AbstractItemCollection {

	/**
	 * getCompanyProductIDsPerGroup()
	 * @param int $groupID
	 * @return int[id]
	 */
	public function getCompanyProductIDsPerGroup($groupID){
		$groupID= (int)$groupID;
		if(empty($groupID))
			return array();

		return $this->getIDsFromQuery("
			SELECT p.ID
			FROM Produit p
			INNER JOIN ProductGroupOrder pgo ON pgo.ProductID = p.ID
			WHERE pgo.GroupID = ".$groupID."
		");
	}

	/**
	 * emptyIDPs() blanks all IDP fields $fields for the company $companyID
	 * @param int $companyID
	 * @param string[] $fields array('IDPTexteFr','IDPLienFr',...) Link/Text + Language
	 * @return true if anything was blanked
	 */
	public static function emptyIDPs($companyID,$fields){
        $empty = array();
        foreach( $fields as $field ){
            $empty[] = $field." = '' ";
        }
        if( count($empty) > 0 ){
	        self::query("
	        	UPDATE Produit
	        	SET ".implode(',',$empty)."
	        	WHERE RefSociete = '".$companyID."'
	        ");
	        return true;
        }
        return false;
	}

	/**
	 * getProductsID() returns company's products
	 * Important Note: need to take changes in ModifProduitStand as first priority
	 * Test scenario: 1) adding New Product 2) change keyword definition  3) deleted product
	 * @param int $companyID
	 * @return int[id]
	 */
	public function getProductsID($companyID, $excludeDeleted = false, $excludeOffline = false){
		$tableJoinCondition = array();
		$filter = array('companyID'=> "p.RefSociete = '".$companyID."'");

		if($excludeDeleted){
			$filter['deleted'] = "m.deleted IS NULL";
		}

		if($excludeOffline){
			$filter['visble'] = "COALESCE(m.VisibleEnLigne, p.VisibleEnLigne) != '0'";
		}

		$query = '
			SELECT p.ID
			FROM Produit p
			LEFT JOIN ModifProduitStand m ON m.ID = p.ID
			'.implode(" ", $tableJoinCondition).'
			WHERE '.implode(" AND ", $filter).'
		';

	    return $this->getIDsFromQuery($query);
	}

	/**
	 * getProductsModifiedID() returns company's products
	 * Important Note: need to take changes in ModifProduitStand as first priority
	 * Test scenario: 1) adding New Product 2) change keyword definition  3) deleted product
	 * @param int $companyID
	 * @return int[id]
	 */
	public function getProductsModifiedID($companyID, $excludeDeleted = false, $excludeOffline = false){
		$tableJoinCondition = array();
		$filter = array('companyID'=> "p.RefSociete = '".$companyID."'");

		if($excludeDeleted){
			$filter['deleted'] = "m.deleted IS NULL";
		}

		if($excludeOffline){
			$filter['visble'] = "COALESCE(m.VisibleEnLigne, p.VisibleEnLigne) != '0'";
		}

		$query = '
			SELECT p.ID
			FROM Produit p
			INNER JOIN ModifProduitStand m ON m.ID = p.ID
			'.implode(" ", $tableJoinCondition).'
			WHERE '.implode(" AND ", $filter).'
		';

	    return $this->getIDsFromQuery($query);
	}

	/**
	 * getOnlineProductsID() returns company's products which are online
	 * @param int $companyID
	 * @return int[id]
	 */
	public function getOnlineProductsID($companyID){
		return $this->getProductsID($companyID, true, true);
	}

	/**
	 * getOnlineProductsModifiedID() returns company's products which are online and modified
	 * @param int $companyID
	 * @return int[id]
	 */
	public function getOnlineProductsModifiedID($companyID){
		return $this->getProductsModifiedID($companyID, true, true);
	}
	/**
	 * getProductsForScenarioComparision() ?
	 * @param int $companyID
	 */
	public function getProductsForScenarioComparision($companyID) {
		return $this->getIDsFromQuery("
			SELECT p.ID
            FROM Produit p
            LEFT JOIN ModifProduitStand m ON m.ID = p.ID
            WHERE
                p.RefSociete = '".$companyID."'
                AND (
                    p.VisibleEnLigne != '0'
                    OR 	m.VisibleEnLigne != '0'
                    OR 	p.scenarioId IS NULL
                )
                AND (
                    IF (m.scenarioId IS NULL,
                        IF (m.deleted IS NULL, 1, 0)
                        , 1) = 1
                )
		");
	}

	public function getProductsCanceled($companyID){
		return $this->getIDsFromQuery("
			SELECT p.ID
			FROM Produit p
			LEFT JOIN ModifProduitStand m ON p.ID=m.ID
			WHERE p.RefSociete = '".$companyID."'
			  AND p.scenarioId IS NULL
			  AND (m.scenarioId IS NULL OR m.deleted = 1)
			  AND (DATE_ADD( m.DateDerniereModif, INTERVAL 1 HOUR ) IS NULL OR DATE_ADD( m.DateDerniereModif, INTERVAL 1 HOUR ) < CURRENT_TIMESTAMP())
		");
	}

	/**
	 * deleteNewProducts() cleans up while closing the New product frame
	 * @param int $companyID
	 */
	public static function deleteNewProducts($companyID){
		self::query("
			DELETE p
			FROM Produit p, ModifProduitStand m
			WHERE p.RefSociete = '".$companyID."'
			  AND p.ID = m.ID
			  AND p.scenarioId IS NULL
		");
	}

	/**
	 * get ids of non deleted and visble product with populated english idp link
	 * @param int $companyID
     *
     * @deprecated
	 */
	public static function getProductIDsWithFilledEngIDPLink($companyID){
		return self::getIDsFromQuery("
   			SELECT
            	p.ID
        	FROM
				Produit p
				LEFT JOIN ModifProduitStand mps ON p.ID = mps.ID
 			WHERE
            	COALESCE(mps.VisibleEnLigne, p.VisibleEnLigne) in ('1','-1')
				AND mps.deleted IS NULL
				AND p.IDPLienEn!='' AND p.IDPLienEn IS NOT NULL
				AND p.RefSociete = ".$companyID
		);
	}

	/**
	 * get ids of non deleted and visble product with populated english idp text
	 * @param int $companyID
     *
     * @deprecated since version DefParam
	 */
	public static function getProductIDsWithFilledEngIDPText($companyID){
		return self::getIDsFromQuery("
   			SELECT
            	p.ID
        	FROM
				Produit p
				LEFT JOIN ModifProduitStand mps ON p.ID = mps.ID
 			WHERE
            	COALESCE(mps.VisibleEnLigne, p.VisibleEnLigne) in ('1','-1')
				AND mps.deleted IS NULL
				AND IDPTexteEn!='' AND IDPTexteEn IS NOT NULL
				AND p.RefSociete = ".$companyID
		);
	}

}
?>