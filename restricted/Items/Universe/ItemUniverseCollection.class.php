<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/Universe/ItemUniverse.class.php');
class ItemUniverseCollection extends AbstractItemCollection {

	/**
	 * getAllUniverses() returns all the Universes
	 */
	function getAllUniverses(){
		return $this->getItemsFromQuery("
			SELECT * 
			FROM GroupeCat 
			ORDER BY GroupeCat.Ordre ASC
		");
	}

}
?>