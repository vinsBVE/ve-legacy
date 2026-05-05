<?php

/*
 * This class allows manipulating a collection of objects from the business logic layer
 */

include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/Outsourcer/ItemOutsourcer.class.php');
include_once(Application::getPathBeginning()."/lib/SQLClass/SQLImport.class.php");

class ItemOutsourcerCollection extends AbstractItemCollection {
	/**
	 * Insert data into table 'OutsourcerHistory'
	 * @param $outsourcerHistory array data to be inserted
	 * @return int total inserted rows
	 */
	public function insertNewOutsourcerHistoryDetails($outsourcerHistory){
		global $SITE_LABEL;
		foreach($outsourcerHistory as $index => $historyDetail ){
			foreach($historyDetail as $field => $value){
				if(mb_strlen($value, PROJECT_CHARSET) == 0){
					if($field == 'Temps'){
						$outsourcerHistory[$index][$field] = 0;
					}
					else{
						$outsourcerHistory[$index][$field] = NULL;
					}
				}
				else{
					if(in_array($field,array("Birthday","BeginDate","EndDate"))){
						$outsourcerHistory[$index][$field] = date('Y-m-d',strtotime($value));
					}
					else{
						$outsourcerHistory[$index][$field] = rawurldecode($value);
					}
				}
			}
		}
		$databaseName = "common";
		$SQLImport = new SQLImport("OutsourcerHistory",$databaseName);
		$SQLImport->importData($outsourcerHistory,array("ID","FirstName","Name","Birthday","Email","Company","Profil","Password","ActiveStatus","En","Fr","It","De","Es","Temps","BeginDate","EndDate","TerminationReason"));
		return mysql_affected_rows();
	}

	/**
	 * Update table 'OutsourcerHistory'
	 * @param $outsourcerHistory array data to be updated
	 * @return int total updated rows
	 */
	public function updateExistingOutsourcerHistoryDetails($outsourcerHistory){
		global $SITE_LABEL;
		$updatedRows = 0;
		foreach( $outsourcerHistory as $index => $historyDetail ){
			$id = $historyDetail['ID'];
			foreach( $historyDetail as $field => $value ){
				if($field != 'ID'){
					if(mb_strlen($value, PROJECT_CHARSET) == 0){
						$update[] = $field." = NULL";
					}
					else{
						if(in_array($field,array("Birthday","BeginDate","EndDate"))){
							$value = date('Y-m-d',strtotime($value));
						}
						$update[] = $field." = '".$value."'";
					}
				}
			}
			$sql = "
					UPDATE
							common.OutsourcerHistory
					SET
							".implode(",\n\t\t\t\t\t\t\t",$update)."
					WHERE
							ID = '".$id."'";
			$result = self::query($sql);
			if(mysql_affected_rows() > 0){
				$updatedRows++;
			}
		}
		return $updatedRows;
	}

	/**
	 * Retrieve all data of table OutsourcerHistory and save it into object
	 * @return false when query execution failed or no result
	 * 		   otherwise return array of object ItemOutsourcer
	 */
	public function loadCompleteOutsourcerHistory($queryCondition=""){
		global $SITE_LABEL;
		return $this->getItemsFromQuery("
			SELECT *
			FROM common.OutsourcerHistory ".$queryCondition.";
		");
	}

	/**
	 * Retrieve all Outsourcer name detail
	 * @return false when query execution failed or no result
	 * 		   otherwise return array of object ItemOutsourcer
	 */
	public function loadOutsourcersName($queryCondition=""){
		global $SITE_LABEL;
		return $this->getItemsFromQuery("
			SELECT
					ID,
					FirstName,
					Name
			FROM
					common.OutsourcerHistory ".$queryCondition.";
		");
	}

	/**
	 * Select languages spoken by particular outsourcer
	 * @param $outsourcerID string ID of Outsourcer
	 * @return false when query execution failed or no result
	 *         otherwise return array of selection result
	 */
	public function getOutsourcerLanguages($outsourcerID){
		global $SITE_LABEL;
		$sql = "SELECT
						En, Fr, It, De, Es
				FROM
						common.OutsourcerHistory
				WHERE
						ID = '".$outsourcerID."';";
		$res = self::query($sql);
		return mysql_fetch_assoc($res);
	}
	/**
	 * Select a particular Outsourcer
	 * @param $outsourcerID string ID of Outsourcer
	 * @return false when query execution failed or no result
	 *         otherwise return array of selection result
	 */
	public function loadOneOutsourcer($outsourcerID){
		global $SITE_LABEL;
		$sql = "SELECT
						*
				FROM
						common.OutsourcerHistory
				WHERE
						ID = '".$outsourcerID."' LIMIT 1;";
		$res = self::query($sql);
		$row = mysql_fetch_assoc($res);
        return new ItemOutsourcer($row);
	}
}
?>