<?php
require_once Application::getPathBeginning() . '/scripts/AbstractClass.class.php';

abstract class AbstractElement extends AbstractClass {
	/**
	 * Cache file extension
	 * @var string
	 */
	protected $_typeFile = 'inc.php';

	public function __construct() {
		if ($this->_checkArgumentsIntegrity()) {
			parent::__construct(get_class($this), $this->ID, $this->_language, '');
		} else {
			if(Application::getContext() == 'DEV'){
				throw new Exception('Invalid arguments : Please check ' . get_class($this) . ' arguments list !');
			} else {
				//@todo sendMail...
			}
		}
	}

	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		require_once Application::getPathBeginning() . '/scripts/Validator/Validator.class.php';
		return (!is_null($this->ID) && Validator::isValidLanguage($this->_language));
	}

	/**
	 * @return string
	 */
	public function getLanguage(){
		return $this->_language;
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}
}
?>