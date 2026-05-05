<?php
include_once('/home/dirind/www/'.$SITE_NAME.'/lib/cron/LogFile.class.php');

class LockFile extends LogFile {
	
	/**
	 * @param string $name
	 */
	public function __construct($name){
		parent::__construct($name, 'Lock', false);
	}
	
	public function __destruct(){
		parent::__destruct();
	}
}
?>