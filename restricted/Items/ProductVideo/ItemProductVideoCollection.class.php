<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/ProductVideo/ItemProductVideo.class.php');
class ItemProductVideoCollection extends AbstractItemCollection {

	/**
	 * getCorporateVideos() returns all the videos associated to the company $companyID
	 * note that the field idProduit is used as foreign key to the table Societe (companyID)
	 * @param int $companyID
	 * @return Collection of ProductVideo
	 */
	function getCorporateVideos($companyID){
		return $this->getItemsFromQuery("
			SELECT *
			FROM videoProduit
			WHERE idProduit = '".$companyID."' AND typeVideo = 'corporate';
		");
	}

	/**
	 * getProductVideo() returns the list of videos for each language associated to the product $productID
	 * @param int $productID
	 * @return ProductVideo[language], null if nothing is found
	 */
	public function getProductVideo($productID){
		$productID = (int)$productID;
		return $this->getItemsFromQuery("
			SELECT id, langue, statut, verif , extVR
			FROM videoProduit
			WHERE idProduit = '".$productID."' AND typeVideo = 'produit'
		");
	}

}
?>