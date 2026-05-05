<?php
/**
 *
 * Contains static functions used to determine whether the current user has read/write access for a specific folder/directory
 *
 */

class FileAccessPermission {
	protected $authorized_path 	= array('/home/dirind/www/logs/');
	protected $site_ids 		= array("di", "ne", "ae","me","ag","ar");
	protected $site_names 		= array("www", "dev[a-zA-Z0-9]*");
	
	const FILE_NOT_EXIST		= 2;
	const AUTHORIZED_FILE		= 1;
	const UNAUTHORIZED_FILE		= -1;
	
    
    /**
    * Checks if the current user has write permission for a specific document.
    *
    * @param $f       Document to check
    *
    * @return boolean true if the current user has document write permission, false otherwise and set $_SESSION["errorMessage"]
    */  
    function hasDocumentWritePermission($f) { return false; }

    /**
    * Checks if the current user has read permission for a specific
    * document
    *
    * @param $oFolder     Document object to check
    *
    * @return int : 1 if the user has document write permission, 2 if file doesn't exist, -1 otherwise and set $_SESSION["errorMessage"]
    */
    function hasDocumentReadPermission($f) {
		if(!is_file($f)) return self::FILE_NOT_EXIST;
		
		foreach($this->authorized_path as $a) {
			foreach($this->site_ids as $si) {
				foreach($this->site_names as $sn) {
					$path = str_replace("/", "\/", $a.$si.'/').$sn."\/";
					if($ret = preg_match('/'.$path.'(.*)/', $f)) {
						return self::AUTHORIZED_FILE;
					}
				}
			}
		}
		return self::UNAUTHORIZED_FILE;
    }
    
    /**
    * Checks if the current user has write permission for a specific folder
    *   
    * @param $oFolder     Folder object to check
    *
    * @return boolean true if the user has folder write permission, false otherwise and set $_SESSION["errorMessage"]
    */
    function hasFolderWritePermission($f) { return false; }
    
    
    /**
    * Checks if the current user has read permission for a specific folder
    *
    * @param $oFolder     Folder object to check
    *
    * @return boolean true if the user has folder write permission, false otherwise and set $_SESSION["errorMessage"]
    */
    function hasFolderReadPermission($f) { return false; }
}