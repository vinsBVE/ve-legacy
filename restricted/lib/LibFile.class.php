<?php
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
class LibFile{
	/**
	 * Convenience class for reading, writing, deleting and appending to files.
	 * 
	 */
	
	/**
	 * filename
	 * @var string
	 * @access public
	 */
	var $name = null;

	/**
	 * path property
	 * Current file's absolute path
	 * 
	 * @var mixed null
	 * @access public
	 */
	var $path = null;
	
	/**
	 * Place holder.
	 * @param string $path
	 * @param boolean $create
	 * @param integer $mode
	 * @return boolean
	 */
	function __construct($path, $create = false, $mode = 0755) {
	 	if (!is_dir($path)) {
	 	$this->name = basename($path);
	 	$this->path = $path;
	 	}
	 	$this->pwd();
	 	if (!$this->exists()) {
	 		return false;
	 		// We would add file creation call here if needed by checking $create == true
	 	}
	 }
	
	/**
	 * Function: Delete a file if it exists
	 * @return boolean Success
	 * @access public
	 */
	public function delete(){
		
		if($this->exists()){
			return unlink($this->path);
			
		}
		return false;
	}
	
	/**
	 * Returns true if File Exists
	 * 
	 * @return boolean trie if it exists otherwise false
	 * @access public
	 */
	public function exists(){
		return(file_exists($this->path) && is_file($this->path));
	}
	
/**
 * Return current path. Can be used to replace PHPExec classes for "future" directory operations.
 * @return string Current path
 * @access public
 */	
 	public function pwd() {
		return $this->path;
	}

/**
 * Use shell; php_exec system call to run find command with options and delete files. 
 * @param string $path Directory root to begin searching from. Default PWD.
 * @param string $options string
 * @return empty string on success or error messsage.
 * 
 */	
	public static function multipleDelete($path = './', $options = null){
		$_prepareStatement = null;
		if($options !== null){
		$_prepareStatement = 'find '.trim($path).' '.trim($options).' -print0 | xargs -0 rm -f';
		}
		else{
			$_prepareStatement = 'find '.trim($path).' -print0 | xargs -0 rm -f';
		}
		$output = PHPExec::run($_prepareStatement);
		return $output;
	}
}

?>