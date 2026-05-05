<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/ItemException.php');
/** FILE restricted/Items/Abstract/AbstractItem.class.php
 * Parent class for database items
 * note: destruction now save the object, save() is quite useless
 */
abstract class AbstractItem{

	/**
	 * $table ~ name of the table in the database
	 * @see function AbstractItem::getTableName()
	 * @var string
	 */
	private $table;

	/**
	 * FIELDS
	 * @see function AbstractItem::getFieldList()
	 * @var associative arrays (field name => value/flag)
	 * All keys of the following arrays are field names from the database
	 * $fields  			boolean[]	~ tells if the field is primary key
	 * $initialValues 		mixed[] 	~ values used to create this item
	 * $fieldsValues 		mixed[]		~ field's values in memory
	 * $initializedFields 	boolean[]	~ tells whenever a field was initialized or not
	 * $modifiedFields 		boolean[]	~ tells whenever a field was modified or not
	 */
	private $fields;
	private $initialValues;
	private $fieldValues;
	private $initializedFields;
	private $modifiedFields = array();

	/**
	 * __construct()
	 * 	- 	retrieves the field names and table name
	 * 	-	gets the init data from $initialValues or if initialValues is an int it will load the object
	 * @param associative array (field_name => value) OR INT $initialValues
	 * @param string $fields, if initialValues is INT only, fields to select
	 */
	final public function __construct($initialValues = array(),$fields='*'){
		$this->fields = $this->getFieldList();
		$this->table = $this->getTableName();

		if( is_array($initialValues) ){
			$this->initialValues = $initialValues;
		}
		else{
			foreach( $this->fields as $field => $isKey ){
				if( $isKey ){
					$key = $field; // most probably 'ID'
					break;
				}
			}

			if(!is_numeric($initialValues)){
				$initialValues = '\'' . mysql_real_escape_string($initialValues) . '\'';
			}

			$sqlQuery = "
				SELECT ".$fields."
				FROM ".$this->table."
				WHERE ".$key." = ".$initialValues."
			";

			$query = self::query($sqlQuery);

			if(mysql_num_rows($query) < 0) {
				// record to log file that object was not properly loaded
				self::error('Falied to load '.get_class($this).'->initialValues :: ('.mysql_num_rows($query).' = '.$sqlQuery.') '.$initialValues.' does not exist in DB table "'.$this->table.'" column "'.$key.'"');
			}

			if( $info = mysql_fetch_assoc($query) ){
				$this->initialValues = $info;
			}
		}
	}

	/**
	 * getFieldList() returns the fields list
	 * keys are field names
	 * values are boolean, true if the field is a primary key
	 * @return associative array (field name => boolean)
	 * subclasses must override this function such as:
	 * protected public getFieldList(){
	 * 		return array(
	 * 			'id' => true,
	 * 			'name' => false,
	 * 			'field3' => false,
	 * 			...
	 * 		);
	 * }
	 */
	abstract protected function getFieldList();

	/**
	 * getTableName() returns the table's name that we will read and write in the database
	 * @return string, table name
	 * subclasses must override this function such as:
	 * protected function getTableName(){
	 * 		return 'Visitors'; // name of the table here
	 * }
	 */
	abstract protected function getTableName();

	/**
	 * isNew() tells whenever the object is new
	 * New objects will be inserted in the database instead of being updated
	 * @return boolean, true if new
	 */
	public function isNew(){ //TODO make a static function to create object instead of sending empty arrays......
		return (is_array($this->initialValues) && count($this->initialValues) == 0);
	}

	/**
	 * isEmpty() tells whenever the object has failed to load
	 * @return boolean, true if empty
	 */
	public function isEmpty(){
		return !isset($this->initialValues);
	}

	/**
	 * isField() tells if $attribute is a field's name in the database
	 * @param $attribute, field's name
	 * @return boolean, true if $attribute belongs to this item
	 */
	public function isField($attribute){
		return isset($this->fields[$attribute]);
	}

	/**
	 * isInitialized() tells whenever the attribute $attribute has been initialized or not
	 * @param string $attribute
	 * @return boolean, true if already initialized
	 */
	public function isInitialized($attribute){
		return (isset($this->initializedFields[$attribute]) && $this->initializedFields[$attribute]);
	}
	protected function setInitialized($attribute, $value = true){
		$this->initializedFields[$attribute] = $value;
	}
	public function initAll(){
		foreach( $this->fields as $field => $isKey ){
			$this->initializedFields[$field] = true;
		}
	}

	/**
	 * isModified() tells whenever the attribute $attribute has been modified or not
	 * @param string $attribute
	 * @return boolean, true if already modified
	 */
	public function isModified($attribute){
		return (isset($this->modifiedFields[$attribute]) && $this->modifiedFields[$attribute]);
	}
	protected function setModified($attribute, $value = true){
		$this->setInitialized($attribute);
		$this->modifiedFields[$attribute] = $value;
	}

	/**
	 * getModifications() returns fields which have been modified
	 * @return associative array (field_name => value)
	 */
	public function getModifications(){
		$modifications = array();
		foreach ($this->modifiedFields as $attribute => $modified) {
			if ($modified) {
				$modifications[$attribute] = $this->$attribute;
			}
		}
		return $modifications;
	}

	/**
	 * we override __get to control the access to the database fields
	 * This function will be called whenever we try to read an attribute which is not defined in the class
	 * if the value was not set yet we will try to take it from the initial value
	 */
	public function __get($attribute){
		if ($this->isField($attribute)) {
			if (!$this->isInitialized($attribute)) {
				if( is_array($this->initialValues) && array_key_exists($attribute,$this->initialValues) ){
					$this->fieldValues[$attribute] = $this->initialValues[$attribute];
					$this->setInitialized($attribute);
				}
				else{
					return null; //self::error(get_class($this).' :: The attribute "'.$attribute.'" has not been initialized');
				}
			}
		}
		else {
			self::error('The attribute "'.$attribute.'" is not a field in "'.get_class($this).'"');
		}
		return $this->fieldValues[$attribute];
	}

	/**
	 * we override __set to modify the modification flag
	 * This function will be called whenever we try to write an attribute which is not defined in the class
	 * such as $object->$attribute = $value
	 * @param string $attribute
	 * @param mixed $value
	 */
	public function __set($attribute, $value){
		if ($this->isField($attribute)) {
			if (!$this->isInitialized($attribute) || $value !== $this->__get($attribute)) {
				$this->fieldValues[$attribute] = $value;
				$this->setModified($attribute);
			}
		}
		else {
			self::error('The attribute "'.$attribute.'" is not a field in "'.get_class($this).'"');
		}
	}

	/**
	 * rollBackChanges() cancels all the changes made during the session (changes in memory)
	 * prevents to save unwanted date while destructing the object
	 * new objects won't be affected
	 */
	public function rollBackChanges(){
		$this->modifiedFields = array();
	}

	/**
	 * auto saving object
	 * note that this function makes save() useless
	 */
	function __destruct(){
		if( !$this->isEmpty() ){
			$this->save();
		}
	}

	/**
	 * save() saves the current item in the database
	 * @return int, affected rows (should be 1) or auto increment if insert
	 */
	public function save(){
		if ($this->isNew()) {
			return $this->insert();
		}
		else{
			return $this->update();
		}
	}

	/**
	 * update() saves all the modified fields in the database
	 * @return int, affected rows (should be 1)
	 */
	protected function update(){
		if( count($fields = $this->getModifications()) > 0 ){
			self::query("
				UPDATE ".$this->getTableName()."
				SET ".$this->sqlSet($fields)."
				WHERE ".$this->sqlSelectUnique().";
			");
			$this->modifiedFields = array();
			return mysql_affected_rows();
		}
	}

	/**
	 * insert() creates a new object in the database
	 * @return int, the new object ID (if any auto increment)
	 */
	protected function insert(){
		$fields = array();
		if( count($fields = $this->getModifications()) > 0 ){
			$results = self::query(array("
				INSERT INTO ".$this->getTableName()."
				 SET ".$this->sqlSet($fields)."
			","
				SELECT LAST_INSERT_ID() AS ID
			"));
			if( list($id) = mysql_fetch_array($results[1]) ){
				$this->initialValues = $fields; // hack, wont insert twice
				if( $id > 0 && count($fields = $this->getPrimaryKeys()) == 1 ){ // we assume AUTO_INCREMENT will be the key
					$this->initialValues[key($fields)] = $id;
				}
				return $id; // can return 0 if there is no auto increment.
			}
		}
		else{
			self::error("cannot insert empty object in ".$this->getTableName());
		}
	}

	/**
	 * delete() removes this object from the database
	 */
	public function delete($extend=''){
		self::query("
			DELETE FROM  ".$this->getTableName()."
			WHERE ".$this->sqlSelectUnique()."
			".$extend."
		");
		unset($this->initialValues); // hack, empty will return true and the object wont be saved
	}

	/**
	 * duplicate() creates a copy of the current object
	 * @return int, the duplicated object ID (if any auto increment)
	 */
	public function duplicate(){
		$replicatedFields = array();
		foreach( $this->fields as $field => $primary ){
			if( !$primary ){
				$replicatedFields[] = "`".$field."`";
			}
		}
		$fields = implode(', ', $replicatedFields);
		$results = self::query(array("
			INSERT INTO ".$this->getTableName()." (".$fields.")
			(SELECT ".$fields." FROM ".$this->getTableName()." WHERE ".$this->sqlSelectUnique().")
		","
			SELECT LAST_INSERT_ID() AS ID
		"));
		if( list($id) = mysql_fetch_array($results[1]) ){
			return $id;
		}
	}

	/**
	 * getPrimaryKeys() returns the primary keys and their value
	 * @return associative array (field name => value)
	 */
	public function getPrimaryKeys(){
		$fields = array();
		foreach( $this->fields as $field => $isKey ){
			if( $isKey ){
				$fields[$field] = $this->$field;
			}
		}
		return $fields;
	}

	/**
	 * getUniqueID() returns an unique ID for the current item
	 * @return string
	 */
	public function getUniqueID(){
		return implode('_',$this->getPrimaryKeys());
	}

	/**
	 * sqlSelectUnique() returns the sql to select a single item in the database
	 * @return SQL code ( WHERE )
	 * @example returns "field1 = 'value1' AND field2 = 'value2'"
	 */
	protected function sqlSelectUnique() {
		$selectQuery = array();
		foreach ($this->getPrimaryKeys() as $field => $value) {
			$selectQuery[] = "`".$field . "` = '" . mysql_real_escape_string($value) . "'";
		}
		return implode(' AND ', $selectQuery);
	}

	/**
	 * sqlSet() prepares a query string to update or insert modified fields in the database.
	 * @param optional associative array (field name => value), $fields
	 * @return SQL code ( SET )
	 * @example returns "field1 = 'value1', field2 = 'value2'" ...
	 */
	public function sqlSet($fields=null) {
		if( $fields == null ){
			$fields = $this->getModifications();
		}
		$setQuery = array();
		foreach ($fields as $field => $value) {
			$setQuery[]= "`" . $field . "` = '" . mysql_real_escape_string($value) . "'";
		}
		return implode(', ', $setQuery);
	}

	/**
	 * Multisetter
	 */
	public function setMultiFields($fields=array()){
		foreach($fields as $attribute => $value){
			if ($this->isField($attribute)) {
				if (!$this->isInitialized($attribute) || $value != $this->__get($attribute)) {
					$this->fieldValues[$attribute] = $value;
					$this->setModified($attribute);
				}
			}
			else {
				self::error('The attribute "'.$attribute.'" is not a field in "'.get_class($this).'"');
			}
		}
	}

	/**
	 * query() executes one or several MySQL queries
	 * will die if the query is not correct
	 * will execute several queries on the same server if the argument is an array
	 * @param string OR string[] $sql
	 * @return MySQL ressource
	 */
	static function query($sql)
    {
		if (BackOffice::useConsole()) {
			BackOffice::debug($sql,'sql');
		}

		if (is_array($sql)) {
			$response = mysql_onlast_balanced_query($sql);
		} else {
			$response = mysql_load_balanced_ALL_query($sql);
		}


		if ($noError = mysql_errno()) {
			if( is_array($sql) ){
				$sql = implode(',',$sql);
			}

			if(Application::getContext() == 'DEV'){
				self::error('SQL FAIL #'.$noError.' ('.mysql_error().')'.'
					'.$sql.'
				');
			} else {
				self::error('SQL FAIL #'.$noError);
			}

			$response = false;
		}
		return $response;
	}

	static function queryNumRows($sql){
		return mysql_num_rows(self::query($sql));
	}

	/**
	 * error() will die and print the message $message in <pre>
	 * @param string $message
	 */
	protected static function error($message){
		if(Application::getContext() == 'DEV'){
			echo '<pre>';
			debug_print_backtrace();
			echo '</pre>';
			die($message);
		}
		else {
			Application::getNoteDebug()->Comment($message."\n\n".implode("\n\n,\t", debug_backtrace()));
		}
	}

}
?>