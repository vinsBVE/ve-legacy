<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/ItemException.php');
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
abstract class AbstractItemCollection{
	
	/**
	 * List of Items
	 * @var AbstractItem
	 */
	private $Items = array();
	
	/**
	 * initialization flag
	 * @var boolean
	 */
	protected $Initialized = false;
	
	public $AddWithUniqueID = true;
	
	/*
	 * sqlFields() returns SQL select list extracted from the array $fields
	 */
	protected function sqlFields($fields) {
		if(!is_array($fields) || count($fields) < 1){
			throw new ItemException('Please fill the fields wanted in the SQL request');
		}
		else {
			return implode(', ', $fields);
		}
	}
	
	/**
	 * init() ?
	 */
	protected function init(){
		if($this->Initialized){
			throw new ItemException('The collection has already been set');
		}else{
			$this->Initialized = true;
		}
	}
	
	/**
	 * addItem() adds the Item $ItemObject to the collection
	 * @param AbstractItem $ItemObject
	 */
	public function addItem($ItemObject){
		if($this->AddWithUniqueID)
			$this->Items[$ItemObject->getUniqueID()] = $ItemObject;
		else
			$this->Items[] = $ItemObject;
	}

	/**
	 * Vérifie si l'item existe dans la collection.
	 * 
	 * @param integer $id ID de l'item
	 * 
	 * @return boolean
	 */
    public function hasItem($id)
    {
        return array_key_exists($id, $this->Items);
    }
	
	/**
	 * getItemByUniqueID() returns the item described by its ID $UniqueID
	 * @param string $UniqueID
	 * @return AbstractItem
	 */
	public function getItemByUniqueID($UniqueID){
		return $this->Items[$UniqueID];
	}

	/**
	 * getItemsCount() returns the amount of items in the collection
	 * @return int
	 */
	public function getItemsCount(){
		return count($this->Items);
	}

	/**
	 * getItems() returns the list of objects
	 * @return array
	 */
	public function getItems(){
		return $this->Items;
	}
	
	
	/**
	 * getItemsFromQuery() returns a list of objects returned by the query $query
	 * @param string $query
	 * @return Item[id]
	 */
	protected function getItemsFromQuery($query){
		$items = self::query($query);
		$class = str_replace('Collection','',get_class($this));
		while( $item = mysql_fetch_assoc($items)){
			$this->addItem(new $class($item));
		}
		return $this->getItems();
	}
	
	/**
	 * getIDsFromQuery() gets a list of ID returned by the query $query
	 * @param string $query
	 * @param optional boolean $uniqueId, if true will remove all duplicated objects
	 * @return int[id]
	 */
	protected static function getIDsFromQuery($query, $uniqueId = true){	
		$ids = self::query($query);
		$list = array();
		while( list($id) = mysql_fetch_array($ids)){
			if($uniqueId){
				$list[$id] = $id;
			}
			else{
				$list[] = $id;
			}
		}
		return $list;
	}
	
	protected static function query($sql){
		return AbstractItem::query($sql);
	}
	
	protected static function getIDsListFromQuery($query){
		$list = self::getIDsFromQuery($query);
		if( count($list) ){
			return implode(',',$list);
		}
		return "NULL";
	}
		
}

?>
