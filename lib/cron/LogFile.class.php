<?php

class LogFile {
	/**
	 * @var string
	 */
	protected $_name;
	/**
	 * @var string
	 */
	protected $_path;
	/**
	 * @var string
	 */
	protected $_frequency;
	/**
	 * @var string
	 */
	protected $_pathEnd;
	/**
	 * @var GestionLog
	 */
	protected $_gestionLog;
	
	/**
	 * @param string $name
	 * @param string $frequency
	 * @param string $subPath [optional]
	 */
	public function __construct($name, $frequency, $subPath = false){
		$this->_name = $name;
		$this->_frequency = $frequency;
		global $SITE_NAME;
		require_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');
		$this->_gestionLog = new GestionLog();
		$this->_pathEnd = '';
		if($subPath !== false){
			$this->_pathEnd = '/'.$subPath.'/';
			$this->_pathEnd = str_replace('//', '/', $this->_pathEnd);
		}
		$this->_pathEnd .= $this->_name;
		$this->_path = $this->_gestionLog->generateFileFullPath($this->_pathEnd, $this->_frequency);
	}
	
	public function __destruct(){
		$this->close();
	}
	
	/**
	 * @param string $mode
	 */
	public function init($mode){
		$this->_gestionLog->init($this->_pathEnd, $this->_frequency, $mode);
	}
	
	/**
	 * @param string $content
	 */
	public function write($content){
		$this->_gestionLog->write($content);
	}
	
	public function close(){
		$this->_gestionLog->close();
	}
	
	/**
	 * @return string
	 */
	public function getName(){
		return $this->_name;
	}
	
	/**
	 * @return string
	 */
	public function getPath(){
		return $this->_path;
	}
}
?>