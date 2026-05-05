<?php
BackOffice::includeBFile('BAjax/BAjax.class.php');
class BAjaxCategory extends BAjax{

	protected function getCategoryView(){
		BackOffice::includeBFile('BView/Category/BViewCategory.class.php');
		return new BViewCategory();
	}

	/**
	 *
	 * @param $allCategoriesReturn return all Categories if no selected subcategories
	 * @return unknown_type
	 */
	protected function getCategoryList($allCategoriesReturn = true){
		BackOffice::includeItem('Cat/ItemCatCollection.class.php');
		$categories = new ItemCatCollection();

		if( $selectedSubCategoriesID = $this->getParameter('selectedSubCategoriesID',true) ){
			$subCatIDs = array();
			foreach( explode(',',$selectedSubCategoriesID) as $subCatID ){
				$subCatIDs[$subCatID] = $subCatID;
			}
			return $categories->getCategoriesAssociatedToSubCats($subCatIDs);
		}

		if( $productID = $this->getParameter('productID',true) ){
			BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
			$product = new BClassProduct($productID);
			$subCatIDs = $product->getSubCatIDs();
			if(!empty($subCatIDs)){
				return $categories->getCategoriesAssociatedToSubCats($subCatIDs);
			}
		}

		if($allCategoriesReturn)
			return $categories->getAllCategories();
		else
			return array();
	}

	public function getSubCategories(){
		BackOffice::includeItem('SubCategory/ItemSubCategoryCollection.class.php');
		$collection = new ItemSubCategoryCollection();
		$subCats = $collection->getSubCategoriesByCatID($this->getParameter('categoryID'));
		$this->sendXML($this->getCategoryView()->renderSubCategories($this->getParameter('categoryID'),$subCats));
	}

    /**
     * @deprecated since DefParams
     */
	public function addCategoriesToKW(){
        throw new Exception('Cette fonctionnalité est obsolète et ne doit plus être utilsée.');
	}

	/**
	 * proposeCategories() returns a list of sub-categories that should be associated to this KW
     *
     * @deprecated since DefParams
	 */
	public function proposeCategoriesToKW(){
        throw new Exception('Cette fonctionnalité est obsolète et ne doit plus être utilsée.');
	}

}
?>
