<?php
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/BClass.class.php';

abstract class BClassModifiable extends BClass {

	protected $name; // item name
	protected $nameModif; // itemModification name

	/**
	 * __construct() will automatically fill the ItemsID with the main Item and its modification version
	 * @example itCompany + itCompanyModification
	 * @param string $name
	 * @param int $ID
	 * @param int[name] $IDs, additional Items to prepare
	 */
	public function __construct($name, $ID, $IDs = array())
    {
		$this->name = $name;
		$this->nameModif = $name . 'Modification';
		parent::__construct(array_merge(array(
                $this->name     		=> $ID,
                $this->nameModif		=> $ID
			), $IDs)
		);
	}

	/**
	 * get() gets the data from the modification table wherever the company has been modified,
	 * otherwise it will get the data from the item itself
	 * @param string $function, function name $this->get-functionname-();
	 * @param string optional $name, parameter $this->get-functionname-($name);
	 * @return mixed $value
	 */
	protected function get($function, $name = NULL)
    {
		$function = 'get' . $function;

		if (!$this->{$this->nameModif} || is_null($value = $this->{$this->nameModif}->$function($name))) {
			if (!$this->{$this->name} || is_null($value = $this->{$this->name}->$function($name))) {
				return NULL;
			}
		}

		return $value;
	}

	/**
	 *
	 * CHeck if a field has been modified
	 * @param string $fieldName
	 * @return boolean
	 */
	public function isModifiedField( $fieldName ) {
		if( $this->{$this->nameModif} && !is_null($this->{$this->nameModif}->$fieldName) ) return true;
		return false;
	}

	/**
	 * set() sets the data to the modification table
	 * if there is no record in the modification table for this item, we will create a new one
	 * @param string $function, function name $this->set-functionname-();
	 * @param string optional $name, parameter $this->set-functionname-($name);
	 * @param mixed $value
	 */
	protected function set($function, $value, $name = NULL)
    {
		$function = 'set' . $function;
		if (!$this->{$this->nameModif}) {
			$this->initModification();
		}

		if (isset($name)) {
			$this->{$this->nameModif}->$function($value, $name);
		} else {
			$this->{$this->nameModif}->$function($value);
		}
	}

	protected function initModification(){
		$className = 'Item'.$this->getItemName($this->name).'Modification';
		$this->{$this->nameModif} = new $className();
		$this->{$this->nameModif}->setID($this->{$this->name}->getID());
		$this->{$this->nameModif}->setProfil(BackOffice::getPermission());
		$this->{$this->nameModif}->setfirstModifUser(Application::getCookieValue('VE_USER'));
	}
}
?>