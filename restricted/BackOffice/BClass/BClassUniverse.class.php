<?php
BackOffice::includeBFile('BClass/BClass.class.php');
BackOffice::includeItem("Cat/ItemCatCollection.class.php");

class BClassUniverse extends BClass{

	public function __construct($universeItem){
		parent::__construct(array('itUniverse'=>$universeItem));
	}

	public function getCategories(){
		$collection = new ItemCatCollection();
		$categories = array();
		foreach( $collection->getCatergoriesFromUniverse($this->itUniverse->getID(),BackOffice::isClient()) as $categoryItem ){
			$categories[] = $categoryItem;
		}
		return $categories;
		
	}

	public function getName($language){
		return $this->itUniverse->getName($language);
	}

}
?>