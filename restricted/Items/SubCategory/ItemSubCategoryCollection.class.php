<?php

/*
 * This class allows manipulating a collection of objects from the business logic layer
 *
 * Business logic layer, also know as domain layer, is where the applicative logic resides in a project.
 */

include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/SubCategory/ItemSubCategory.class.php');

class ItemSubCategoryCollection extends AbstractItemCollection
{

    function getSubCategoriesByRefCat($catID) {
        return self::query("
        	SELECT
				SousCat.*, LienCatSousCat.*, Cat.AssoTech
			FROM
				SousCat, LienCatSousCat, Cat
			WHERE
				Cat.ID = LienCatSousCat.RefCat AND
				SousCat.ID = LienCatSousCat.RefSousCat AND
				LienCatSousCat.RefCat='".$catID."'
			ORDER BY LienCatSousCat.Ordre ASC
		");
    }

	/**
	 * getSubCategoriesByCatID() returns the list of the subcategory associated to the cat $catID
	 * same as getSubCategoriesByRefCat but for the current language in one object
	 * @param int $catID
	 * @return ItemCat
	 */
	public function getSubCategoriesByCatID($catID){
		$language = Application::getLanguage();
		$subCategories = array();
		$subcats = $this->getSubCategoriesByRefCat($catID);
		while( $row = mysql_fetch_assoc($subcats) ){
			$subCategories[$row['ID']] = $row['ID'];
			$this->addItem(new ItemSubCategory(array('ID'=>$row['ID'],'SubCat'.$language=>$row['SubCat'.$language])));
		}
		return $this->getItems();
	}

}
?>
