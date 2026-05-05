<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemUniverse extends AbstractItem {

	public function getFieldList(){
		return array(
			'ID' 			=> true,
			'AssoTech' 		=> false,
			'MAJ'			=> false,
			'GroupeFr' 		=> false,
			'GroupeEn' 		=> false,
			'GroupeEs' 		=> false,
			'GroupeDe' 		=> false,
			'GroupeIt' 		=> false,
			'GroupeSingFr'	=> false,
			'GroupeSingEn'	=> false,
			'GroupeSingDe'	=> false,
			'GroupeSingEs'	=> false,
			'GroupeSingIt'	=> false,
		);
	}
	
	public function getTableName(){
		return 'GroupeCat';
	}
	
	public function getID(){
		return $this->ID;
	}

	public function setID($value){
		$this->ID = $value;
	}
	
	public function getOrder(){
		return $this->Ordre;
	}

	public function getMAJ(){
		return $this->MAJ;
	}

	public function getName($language){
		return $this->{'Groupe'.$language};
	}

	public function getNameSing(){
		return $this->{'GroupeSing'.$language};
	}

	public function getAssoTech(){
		return $this->AssoTech;
	}

}
?>