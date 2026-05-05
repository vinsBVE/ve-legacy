<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/Cat/ItemCat.class.php');
class ItemCatCollection extends AbstractItemCollection {

	public $onlineCatOnly = false;//if true, set online filter

	function loadAllCategories(){
		return self::getItemsFromQuery("SELECT * FROM Cat");
	}

    public function getCategoriesAssociatedToScenarioId($scenarioId = NULL) {
        // Si le scenarion est NULL, on ne peut pas chercher les cat/sous-cat associées.
        if (NULL === $scenarioId) {
            return array();
        }

        $where = " WHERE ScenarioSubCat.scenarioId  = " . $scenarioId . " ";
        $inner = " INNER JOIN ScenarioSubCat ON ScenarioSubCat.subCatId = LienCatSousCat.RefSousCat ";
        return $this->getCategoriesAndSubCategoriesList($where, $inner);
    }

	public function getCategoriesAssociatedToSubCats($subCatIDs){
		return $this->getCategoriesAndSubCategoriesList(" WHERE SousCat.ID IN (".implode(',',$subCatIDs).") ");
	}

	/**
	 * getCategoriesAndSubCategoriesList() returns a list of categories with their subcategories
	 * we can filter the result with $where
	 * @param string $where
	 * @example $where = 'WHERE CatID = AA'
	 */
	public function getCategoriesAndSubCategoriesList($where = "", $join = "", $orderBy = "") {
		$language = Application::getLanguage();
		if($this->onlineCatOnly){
			$where = $where.($where==""?" WHERE ":" AND ")." Cat.Verrouille != '1' ";
		}

		$q_categories = self::query("
			SELECT DISTINCT
				LienCatSousCat.RefCat 		AS catID,
				Cat.Cat" . $language . " 		AS CatName,
				SousCat.ID 					AS subCatID,
				SousCat.SubCat" . $language . "	AS subCatName
			FROM SousCat
			INNER JOIN LienCatSousCat ON LienCatSousCat.RefSousCat = SousCat.ID
			INNER JOIN Cat ON Cat.ID = LienCatSousCat.RefCat
			 " . $join
			. $where
			. $orderBy
		);

		while (list($CatID, $CatName, $SubCatID, $SubCatName) = mysql_fetch_array($q_categories)) {
			if (!($category = $this->getItemByUniqueID($CatID))) {
				$category = new ItemCat(array('ID' => $CatID, 'Cat' . $language => $CatName));
				$this->addItem($category);
			}
			$category->addSubCategory(new ItemSubCategory(array('ID' => $SubCatID, 'SubCat'. $language => $SubCatName)));
		}
		return $this->getItems();
	}

	/**
	 * getAllCategories() returns all the categories that the user can read (droit/rights)
	 * @param array $selectedCategories
	 * @return array ItemCategory
	 */
	public function getAllCategories($selectedCategories=array()){
		//Ticket 2897
        $this->getCategoriesAndSubCategoriesList("",""," ORDER BY Cat.Ordre ASC, LienCatSousCat.Ordre ASC");
		foreach( $this->getItems() as $category ){ // removing non selected category
			if( !isset($selectedCategories[$category->getCatID()]) ){
				$category->initSubCategories(true);
			}
		}
		return $this->getItems();
	}

	public function getAssociatedCategoriesToSubCategory($subCatID){
		$subCatID = (int)$subCatID;

		$q_categories = self::query("
			SELECT
				Cat.ID 									  AS CatID,
				Cat.Cat" . Application::getLanguage() . " AS CatName,
				Cat.Visibilite 							  AS Visibilite,
				Cat.Verrouille 							  AS Verrouille
			FROM Cat
			INNER JOIN LienCatSousCat ON Cat.ID = LienCatSousCat.RefCat
			INNER JOIN SousCat ON SousCat.ID = LienCatSousCat.RefSousCat
			WHERE SousCat.ID = " . $subCatID . "
		");

		while (list($CatID, $CatName, $Visibilite, $Verrouille) = mysql_fetch_array($q_categories)) {
			$this->addItem(new ItemCat(array('ID' => $CatID, 'Cat' . Application::getLanguage() => $CatName, 'Visibilite' => $Visibilite, 'Verrouille' => $Verrouille)));
		}

		return $this->getItems();
	}

	/**
	 * getCatergoriesFromUniverse() returns the list of categories which are inside the Universe $universeID
	 * Note: For visibilitie, needs to do a bitwise AND
	 * @param $universeID
	 * @param $isCustomer
	 */
	function getCatergoriesFromUniverse($universeID, $isCustomer) {
		$universeID = (int)$universeID;

		$where = "WHERE Cat.IDGroupe = " . $universeID . " AND Cat.Visibilite & 1>0";
        if ($isCustomer) {
        	$where .= " AND Verrouille != '1' ";
        }

		return $this->getItemsFromQuery("
			SELECT *
			FROM Cat
			" . $where . "
			ORDER BY Cat.Ordre ASC
		");
	}

}
?>