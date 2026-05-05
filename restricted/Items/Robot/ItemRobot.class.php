<?php
/**
 * Created on: November 10, 2010
 * ~ BW ~
 */
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemRobot extends AbstractItem {

	public function getFieldList(){
		return array(
			'IDV'		=> false,
			'IP'		=> false,
			'UAString'	=> false
		);
	}
	
	protected function getTableName(){
		return 'Robots';
	}

	public function setVisitorID($value) {
		$this->IDV = $value; 
	}
	
	public function getVisitorID() {
		return $this->IDV; 
	}
		
	public function setVisitorIP($value) {
		$this->IP = $value; 
	}
	
	public function getVisitorIP() {
		return $this->IP; 
	}
	
	public function setVisitorUserAgent($value) {
		$this->UAString = $value; 
	}
	
	public function getVisitorUserAgent() {
		return $this->UAString; 
	}

	public function removeVisitorFromRobotList($IDVs){
		self::query("
			DELETE FROM `".$this->getTableName()."`
			WHERE IDV IN (".implode(',', $IDVs).")
		");
	}
}
?>