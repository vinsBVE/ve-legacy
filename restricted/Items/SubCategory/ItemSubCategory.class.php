<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemSubCategory extends AbstractItem{

	public function getFieldList(){
		return array(
			'ID'		=> true,
			'SubCatFr' 	=> false,
			'SubCatEn' 	=> false,
			'SubCatEs' 	=> false,
			'SubCatDe' 	=> false,
			'SubCatIt' 	=> false,
			'DescriptionTechnique' => false,
                        'Visibilite' => false
		);
	}

	protected function getTableName(){
		return 'SousCat';
	}

	public function getSubCategoryId() {
		return $this->ID;
	}

	public function getSubCatName($language) {
		return $this->{'SubCat'.$language};
	}

	public function getDescription(){
		return $this->DescriptionTechnique;
	}

}
?>