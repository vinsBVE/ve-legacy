<?php
/**
 * Created on: November 10, 2010
 * ~ BW ~
 */
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemVisitorInformation extends AbstractItem {

	public function getFieldList(){
		return array(
			'IDV'				=> true,
			'VisInfIp'			=> false,
			'VisInfUserAgent'	=> false,
			'DetectBy'			=> false
		);
	}
	
	protected function getTableName(){
		return 'VisitorInformation';
	}

	public function setVisitorID($value) {
		$this->IDV = $value; 
	}
	
	public function getVisitorID() {
		return $this->IDV; 
	}
		
	public function setVisitorIP($value) {
		$this->VisInfIp = $value; 
	}
	
	public function getVisitorIP() {
		return $this->VisInfIp; 
	}
	
	public function setVisitorUserAgent($value) {
		$this->VisInfUserAgent = $value; 
	}
	
	public function getVisitorUserAgent() {
		return $this->VisInfUserAgent; 
	}
	
	public function setVisitorDetectionMethod($value) {
		$this->DetectBy = $value; 
	}
	
	public function getVisitorDetectionMethod() {
		return $this->DetectBy; 
	}
	

	public function addNewVisitorInformation(){
		self::query("
			REPLACE INTO `".$this->getTableName()."`
			SET ".$this->sqlSet($fields).";
		");
	}
}
?>