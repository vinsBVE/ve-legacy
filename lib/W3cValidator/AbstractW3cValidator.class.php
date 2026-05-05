<?php

abstract class AbstractW3cValidator {
	/**
	 * @var bool
	 */
	protected $_valid = false;
	/**
	 * @var int
	 */
	protected $_errorCount = 0;
	
	/**
	 * @param string $content
	 */
	public function __construct($content){
		$this->_init($content);
	}
	
	/**
	 * @param string $content
	 */
	protected abstract function _init($content);
	
	/**
	 * @return bool
	 */
	public function isValid(){
		return $this->_valid;
	}
	
	/**
	 * @return int
	 */
	public function getErrorsCount(){
		return $this->_errorCount;
	}
	
	/**
	 * @return string 
	 */
	public abstract function getHost();
}
?>