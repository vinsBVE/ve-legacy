<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/SubCategory/ItemSubCategoryCollection.class.php');
class ItemCat extends AbstractItem {
	
	private $subCategories;
	
	public function getFieldList(){
		return array(
			'ID' 			=> true,
			'AssoTech' 		=> false,
			'CatFr' 		=> false,
			'CatEn' 		=> false,
			'CatEs' 		=> false,
			'CatDe' 		=> false,
			'CatIt' 		=> false,
			'Visibilite'	=> false,
			'Verrouille'	=> false,			
			'DescriptionTechnique' =>false
		);
	}
	
	protected function getTableName(){
		return 'Cat';
	}
	
	public function getCatID() {
		return $this->ID; 
	}

	public function getCatName($language) {
		return $this->{'Cat'.$language}; 
	}
	
	public function getIsLock(){
		return $this->Verrouille; 
	}
	
	public function getVisibilite(){
		return $this->Visibilite; 
	}
	
	public function getAssoTech(){
		return $this->AssoTech;
	}
	
	public function getDescription(){
		return $this->DescriptionTechnique;
	}
	
	/**
	 * addSubCategory() adds a subcategory to this object
	 * not meant to be saved in the database
	 * @param ItemSubCategory $subCateogry
	 */
	public function addSubCategory($subCateogry){
		$this->initSubCategories()->addItem($subCateogry);
	}
	
	/**
	 * getSubCategories() returns the list of subcategories set for this object
	 * @return ItemSubCategoryCollection
	 */
	public function getSubCategories(){
		return $this->initSubCategories()->getItems();
	}
	
	/**
	 * initSubCategories() creates the collection item for subcategories
	 * @param optional boolean $reset, force to reset if existing
	 * @return ItemSubCategoryCollection
	 */
	public function initSubCategories($reset=false){
		if( !$this->subCategories || $reset ){
			$this->subCategories = new ItemSubCategoryCollection();
		}
		return $this->subCategories;
	}
	
}
?>