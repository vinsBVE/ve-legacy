<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

class ItemVariable extends AbstractItem{

	public function getFieldList(){
		return array(
			'Cle'		=> true,
			'Valeur'	=> false
		);
	}

	protected function getTableName(){
		return Application::getContextBean()->getPrefixDatabaseData() . ".Variables";
	}

	public function getCle(){
		return $this->Cle;
	}
	public function setCle($value){
		$this->Cle = $value;
	}

	public function getValeur(){
		return $this->Valeur;
	}
	public function setValeur($value){
		$this->Valeur = $value;
	}

	protected function insert(){
		$sql = "INSERT INTO
					".$this->getTableName()."
				SET
					".$this->sqlSet()."
				ON DUPLICATE KEY UPDATE
					".$this->sqlSet()."
				";
		echo $sql . '<br />';
		if ( !self::query($sql) ) {
			throw new Exception('insert error for ItemVariable');
		}
		else {
			return true;
		}
	}

}
?>