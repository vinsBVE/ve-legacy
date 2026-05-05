<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
class ItemProductGroupOrderCollection extends AbstractItemCollection {

	//Left Join Produit to check existance of Product
	static public function getProductIDs($groupID){
		$groupID= (int)$groupID;
		if(empty($groupID))
			return array();

		return self::getIDsFromQuery("
			SELECT
                ProductID
			FROM
                ProductGroup pg,
                ProductGroupOrder pgo
			LEFT JOIN Produit p
                ON p.ID = pgo.ProductID
			LEFT JOIN ModifProduitStand mps
                ON p.ID = mps.ID
			WHERE
                GroupID = " . $groupID . "
                AND pg.ID = pgo.GroupID
                AND p.ID IS NOT NULL
                AND p.RefSociete = pg.companyID
            ORDER BY pgo.ProductOrder ASC
		");
	}

}
?>