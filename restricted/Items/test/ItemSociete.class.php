<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

class ItemSociete extends AbstractItem{

	public function getFieldList(){
		return array(
			'ID'		=> true,
			'Nom'		=> false,
			'Web'		=> false,
			'WebTag'	=> false,
			'Langue'	=> false,
			'StatutCom'	=> false
		);
	}

	protected function getTableName(){
		return 'Societe';
	}

	public function getID(){
		return $this->ID;
	}

	public function getName(){
		return $this->Nom;
	}	
	
	public function getWeb(){
		return $this->Web;
	}	

	public function getWebTag(){
		return $this->WebTag;
	}

	public function getLanguage(){
		return $this->Langue;
	}	

	public function getStatutCom(){
		return $this->StatutCom;
	}	

	/*
	 * FONCTION OU LA POSE DE FLAG PERMET DE CALCULER (OU RE-CALCULER) LA VALEUR QU'EN CAS DE BESOIN 
	 * 
	public function getXXX(){
		if(!$this->getFlag('XXX')){
			$this->XXX = ...;
			$this->setFlag('XXX');
		}
		return $this->XXX;
	}
	*/

	//------------------------------------------- METHODES SET
	/*
	 * Les propriété de la classe n'étant pas déclarées séparément mais dans le tableau attributesFromFields[]
	 * leur initialisation doit forcément passer par une méthode set sous peine de lever une exception
	 */

	public function setID($value){
		$this->ID = $value;
	}
	
	public function setName($value){
		$this->Nom = $value;
		$this->setWebTag($this->getName().' - '.$this->getLanguage());
	}

	public function setWeb($value){
		$this->Web = $value;
	}

	public function setWebTag($value){
		$this->WebTag = $value;
	}

	public function setLanguage($value){
		if (in_array($value, Application::getAllLanguage())) {
			$this->Language = $value;
			$this->setWebTag($this->getName().' - '.$this->getLanguage());
		}
		else {
			throw new Exception('la valeur du langage est invalide');
		}
	}
	
	public function setStatutCom($value){
		$this->StatutCom = $value;
	}
	
}
?>
