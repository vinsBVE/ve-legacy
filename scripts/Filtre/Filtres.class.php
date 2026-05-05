<?
/** Classe de description des filtres **/

class Filtres{
	
	var $default;
	var $name;
	var $columns;
	var $type;
	var $not_in_having;
	var $active;
	var $table;
	
	function Filtres($nomInput,$nomChamp,$valDefaut,$typeInput){
		$this->default 	= $valDefaut;
		$this->name 	= $nomInput;
		$this->columns 	= $nomChamp;
		$this->type 	= $typeInput;
		
		$this->not_in_having = false;
		$this->active = true;
		
		$this->table = false;
	}	
	
	function notHaving(){
		$this->not_in_having = true;
	}
	function isInHaving(){
		return !$this->not_in_having;
	}
	
	function filtreActive($val){
		$this->active = $val;
	}
	
	function isActive(){
		return $this->active;
	}
	
	function getName(){
		return $this->name;
	}
	
	function getColumns(){
		return $this->columns;
	}
	
	function getValue(){
		return $this->default;
	}
		
	function setTable($nomTable){
		$this->table = $nomTable;
	}
	
	function getTable(){
		return $this->table;
	}
		
}?>