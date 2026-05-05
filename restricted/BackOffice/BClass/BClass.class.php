<?php
/**
 * Parent class for business classes
 * @version 04-2010
 * @author mike
 */
BackOffice::includeItem("Abstract/AbstractItem.class.php");

abstract class BClass extends BackOffice {

	/**
	 * List of ID,PrimaryKey OR Item Objects
	 * @var int/Item[name] $items
	 * You must use the name of the Item with the suffix "it" as key
	 * 			AND the ID of the item or the actual Item as value
	 * note that if you replace the ID by an array it will create a new Item.
	 * Items are not declared, it will automatically retrieve these attributes with __get() defined later
	 * @example
	 * 	$items = array('itProduct'=>$id)
	 * 	$items = array('itProduct'=>new ItemProduct($id))
	 * 	$this->itProduct => will contain the ItemProduct which ID = $id
	 */
	private $items = array();

	/**
	 * __construct()
	 * @param int OR Item array [name] $items
	 */
	public function __construct($items){
		parent::__construct();
		$this->items = $items;
	}

	/**
	 * __get() will return the Item defined in $this->itemsID array
	 * will load or create the Item if it was not done yet (an ID was found)
	 * @param string $name
	 * @return Item
	 */
	public function __get($name){
		if( !isset($this->$name) && isset($this->items[$name]) ){
			if( is_object($this->items[$name]) && is_subclass_of(get_class($this->items[$name]),'AbstractItem') ){
				$this->$name = $this->items[$name];
			} else {
				$itemName = $this->getItemName($name);
				$className = 'Item'.$itemName;
				require_once Application::getPathBeginning() . '/restricted/Items/' . $itemName . '/' . $className . '.class.php';
				$this->$name = new $className($this->items[$name]);
			}

			if ($this->$name->isEmpty()) {
				$this->$name = FALSE;
			}
		}

		return $this->$name;
	}

	/**
	 * getItemName()
	 * @param string $name, attribute name
	 * @return ItemName (without the prefix Item)
	 */
	protected function getItemName($name){
		return mb_substr($name, 2, NULL, PROJECT_CHARSET);
	}

	public static function getEmptySubCat(){
		return 'e';
	}

	/**
	 * log() backups the actions made to the backoffice
	 * @param int $companyID
	 * @param string $elementType
	 * @param int $elementID
	 * @param string $action
	 * @param string $comment
	 * @param string $language
	 */
	protected function log($companyID,$elementType,$elementID,$action,$comment,$language='--'){
		logAction($companyID,$this->getProfil(),$elementType,$elementID,$action,$comment,$language);
	}

	protected function deleteLogAction($companyID,$elementID){
		deleteLogAction($companyID,$elementID);
	}

	protected function logActionBasedOnValue($fieldValue, $setValue, $companyID, $elementType,$elementID,$comment,$language='--'){
		$action = 'MODIFICATION';

		if(!empty($fieldValue) and empty($setValue)){
	    	$action = 'SUPPRESSION';
	    }
	    elseif(empty($fieldValue) and !empty($setValue)){
	    	$action = 'AJOUT';
	    }

	    logAction($companyID,$this->getProfil(),$elementType,$elementID,$action,ucfirst(strtolower($action)).$comment,$language);
	}
}
?>