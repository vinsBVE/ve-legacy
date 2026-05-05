<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
class ItemProductModificationCollection extends AbstractItemCollection {

	/**
	 * getDeletedProductIDs() returns the list of deleted products awaiting validation for the company $companyID
	 * @param int $companyID
	 * @return int[id]
	 */
	static public function getDeletedProductIDs($companyID){
		return self::getIDsFromQuery("
			SELECT ID
			FROM ModifProduitStand
			WHERE RefSociete = ".$companyID." AND deleted = 1
		");
	}

	/**
	 * getProductModifications() returns the date and the profil of modifications for the company $companyID
	 * @param int $companyID
	 * @param optional string $selection, extends WHERE clause
	 * @return ItemProductModification[id]
	 */
	public function getProductModifications($companyID,$selection=''){
		return $this->getItemsFromQuery("
			SELECT ID, Profil, Date
			FROM ModifProduitStand
			WHERE RefSociete = '".$companyID."' ".$selection."
			ORDER BY Date DESC;
		");
	}

	/**
	 * cancelChanges() rollbacks all the changes on products for the company $companyID
	 * @param int $companyID
	 */
	static public function cancelChanges($companyID){
		self::query("
			DELETE
			FROM  ModifProduitStand
			WHERE RefSociete='".$companyID."'
		");
	}
}
?>