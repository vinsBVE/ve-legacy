<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemImageInfos extends AbstractItem {
	
	public function getFieldList(){
		return array(
			'type' 			=> false, // should be true ...
			'langue' 		=> false, // should be true ...
			'filename'      => false, // should be true ...
		 	'extension'		=> false,
			'W'				=> false,
			'H'				=> false,
			'RefElement'	=> true,
			'DateModif'		=> false,
			'DEBUG'			=> false,
			'ValidCrop'		=> false
		);
	}
	
	protected function getTableName(){
		return 'ImageInfos';
	}
	
	public function getImageType(){
		return $this->type;
	}
	
	public function getImageLanguage(){
		return $this->langue;
	}
	
	public function getImageFileName(){
		return $this->filename;
	}
	
	public function getImageExtension(){
		return $this->extension;
	}
	
	public function getImageWidth(){
		return $this->W;
	}
	
	public function getImageHeight(){
		return $this->H;
	}
	
	public function getProductID() {
		return $this->RefElement; 
	}
	
	public function getImageDateModified(){
		return $this->Datemodif;
	}
	
	public function getImageDebug(){
		return $this->DEBUG;
	}
	
	public function getImageValidCrop(){
		return $this->ValidCrop;
	}
	
	public function setImageType($type){
        $this->type = $type;
    }
    
	public function setImageLanguage($langue){
		$this->langue = $langue;
	}
	
	public function setImageFileName($filename){
		$this->filename = $filename;
	}
	
	public function setImageExtension($extension){
		$this->extension= $extension;
	}
	
	public function setImageWidth($W){
		$this->W = $W;
	}
	
	public function setImageHeight($H){
		$this->H= $H;
	}
	
	public function setProductID($RefElement) {
		$this->RefElement = $RefElement; 
	}
	
	public function setImageDateModified($Datemodif){
	 	$this->Datemodif = $Datemodif;
	}
	
	public function setImageDebug($debug){
		$this->DEBUG = $debug;
	}
	
	public function setImageValidCrop($ValidCrop){
		$this->ValidCrop = $ValidCrop;
	}
		
}
?>