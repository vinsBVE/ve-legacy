<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemVisitor extends AbstractItem {

	public function getFieldList(){
		return array(
			'ID'			=> true,
			'Societe'		=> false,
			'WebSociete'	=> false,
			'Pays'			=> false,
			'Email'			=> false,
			'Langue'		=> false,
			'Localisation'	=> false,
			'Service'		=> false,
			'Effectif'		=> false
		);
	}
	
	protected function getTableName(){
		return 'Visiteur';
	}
	
	public function getVisitorID() {
		return $this->ID; 
	}
	
	public function setVisitorID($value) {
		$this->ID = $value; 
	}
	
	public function getVisitorCompany() {
		return $this->Societe; 
	}

	public function getVisitorWebSite() {
		return $this->WebSociete; 
	}
	
	public function getVisitorCountry() {
		return $this->Pays; 
	}
	
	public function getEmail() {
		return $this->Email; 
	}
	
	public function setEmail($value) {
		$this->Email = $value; 
	}
	
	public function getLanguage() {
		return $this->Langue; 
	}
	
	public function setLanguage($value) {
		$this->Langue = $value; 
	}
	
	public function getLocalisation() {
		return $this->Localisation; 
	}
	
	public function setLocalisation($value) {
		$this->Localisation = $value; 
	}
	
	public function getService() {
		return($this->Service); 
	}
	
	public function setService($value) {
		$this->Service = $value; 
	}
	
	public function getEffectif() {
		return $this->Effectif; 
	}
	
	public function setEffectif($value) {
		$this->Effectif = $value; 
	}
	
	public function deleteVisit(){
		$return = true;
		for($i=0;$i<10;$i++){
			$tableVisites = LibTableVisite::getNomTableVisite($i, Application::getSiteId());
			$sql = "
					DELETE FROM ".$tableVisites."
					WHERE Visiteur = '".$this->getVisitorID()."';";
			$res = self::query($sql);
			$return = $return && $res;
			if($return === false){
				break;
			}
		}
		return $return;
	}
	
	public function updateFirstName($firstName, $signature=false){
		$sql = '
			REPLACE INTO
				'.$this->getTableName().'
			SET
				Prenom = "'.$firstName.'",
				'.($signature ? 'Log_save = "'.$signature.'",' : '').'
				ID = "'.$this->getVisitorID().'";';
		$res = self::query($sql);
		return (true && $res);
	}
	
}
?>