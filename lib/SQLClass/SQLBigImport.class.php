<?php
include_once(Application::getPathBeginning().'/lib/SQLClass/SQLImport.class.php');
/**
 * Permet de réaliser un import SQL trés important dans une table spécifié
 * PB : les indexs sont enlévé avant import puis réplacé après => trés long !
 */
class SQLBigImport extends SQLImport{
    
	/**
	 * Surcharge de cette méthode pour faire un pre / post traitement à l'import
	 * @return bool
	 */
	protected function processImport(){
		//On désactive les clefs
		$ressource = false;
		if($this->disableIndexKeys()){
			//On importe
			$ressource = parent::processImport();
			//On réactive les clefs
			$this->enableIndexKeys();
		}
		return $ressource;
	}
}
?>
