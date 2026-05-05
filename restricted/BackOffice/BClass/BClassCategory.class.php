<?php
BackOffice::includeBFile('BClass/BClass.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/Universe/ItemUniverseCollection.class.php');
/**
 * BClassUniverse
 */
class BClassCategory extends BClass{

	public function __construct($ID){
		parent::__construct(array('itCat'=>$ID));
	}

	public function getCategoryID(){
		return $this->itCat->getCatID();
	}

	public function getCatName($language){
		return $this->itCat->getCatName($language);
	}

	public function getIsLock(){
		return $this->itCat->getIsLock();
	}

	public function getDescription(){
		return $this->itCat->getDescription();
	}

	public function getAssoTech(){
		return $this->itCat->getAssoTech();
	}

}
?>