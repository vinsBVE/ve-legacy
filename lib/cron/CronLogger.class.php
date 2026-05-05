<?php
/**
 * Log cache process into database
 * @author Pop-dev-4
 */
class CronLogger {
	/**
	 * @var int
	 */
	protected $_processID;
	/**
	 * @var int
	 */
	protected $_parentProcessID;
	/**
	 * @var int
	 */
	protected $_groupProcessID;


	public function __construct($groupProcessID = false){
		$this->_processID = posix_getpid();
		$this->_parentProcessID = posix_getppid();
		$this->_groupProcessID = posix_getpgrp();
		if($groupProcessID){
			$this->_groupProcessID = $groupProcessID;
		}
	}

	public function log($parameters = array()){
		/*
		 * Ticket Redmine #2250 - Tache d'archivage et de suppression de données en base
		 * 
		$sql = '
				INSERT INTO
					`CronLog`
				SET
						`LogTime` =  NOW(),
						`ProcessID` = "'.$this->_processID.'",
						`ParentProcessID` = "'.$this->_parentProcessID.'",
						`GroupProcessID` = "'.$this->_groupProcessID.'",
						`CronTask` = "'.basename($_SERVER["SCRIPT_NAME"]).'";';
		$result = mysql_load_balanced_query($sql);
		$cronLogID = mysql_insert_id();
		if($cronLogID){
			$insertedValues = array();
			foreach($parameters as $key => $value){
				$insertedValues[] = '
							('.$cronLogID.', "'.$key.'", '.$value.')';
			}
			$sqlInsert = '
						INSERT INTO
							`CronLogParameter`
							(`CronLogID`, `ParameterName`, `ParameterValue`)
						VALUES'.
							implode(',', $insertedValues);
			$result = mysql_load_balanced_query($sqlInsert);
		}
		*/
	}
}
?>
