<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

class ItemCompany extends AbstractItem{

	public function getFieldList(){
		return array(
			 'ID'				=> true
			,'PWD'				=> false
			,'Nom'				=> false
			,'LabelSocieteRefId'=> false
			,'Web'				=> false
			,'WebTag'			=> false
			,'Groupe'			=> false
			,'IDGroup'			=> false
			,'Langue'			=> false
			,'StatutCom'		=> false
			,'RemarqueSociete' 	=> false
			,'MAJ'				=> false
			,'DateClient'		=> false

			,'AssoCom' 					=> false
			,'AssoTech' 				=> false
			,'NbProdMaxClient' 			=> false
			,'ListeZoneGeo' 			=> false
			,'LienCAD' 					=> false
			,'Coef'						=> false
			,'Derniere_Modif'			=> false
			,'IDPFrame'					=> false
			,'verrouillageSuggestion'	=> false

			,'LienFr'	=> false
			,'LienEn'	=> false
			,'LienDe'	=> false
			,'LienEs'	=> false
			,'LienIt'	=> false
		);
	}

	protected function getTableName(){
		return 'Societe';
	}

	public function getID(){
		return $this->ID;
	}

	public function getPassword(){
		return $this->PWD;
	}

	public function getName(){
		return $this->Nom;
	}

	/**
	 * /!\ Conserver ce champ en lecture seul sinon, il y a des risques de bugs
	 */
	public function getLabelSocieteRefId(){
	    return $this->LabelSocieteRefId;
	}

	public function getWeb(){
		return $this->Web;
	}

	public function getWebTag(){
		return $this->WebTag;
	}

	public function getGroup(){
		return $this->Groupe;
	}

	public function getIDGroup(){
		return $this->IDGroupe;
	}

	public function getLanguage(){
		return $this->Langue;
	}

	public function getStatutCom(){
		return $this->StatutCom;
	}

	public function getRemarqueSociete(){
		return $this->RemarqueSociete;
	}

	public function getCommercial(){
		return $this->AssoCom;
	}

	public function getTechnical(){
		return $this->AssoTech;
	}

	public function setID($value){
		$this->ID = $value;
	}

	public function setName($value){
		$this->Nom = $value;
	}

	public function setWeb($value){
		$this->Web = $value;
	}

	public function setWebTag($value){
		$this->WebTag = $value;
	}

	public function setGroup($value){
		$this->Groupe = $value;
	}

	public function setIDGroup($value){
		$this->IDGroupe = $value;
	}

	public function setLanguage($value){
		if (in_array($value,Application::getAllLanguage())) {
			$this->Langue = $value;
		}
		else {
			throw new Exception('la valeur du langage est invalide');
		}
	}

	public function setStatutCom($value){
		$this->StatutCom = $value;
	}

	public function setRemarqueSociete($value){
		$this->RemarqueSociete = $value;
	}

	public function getGeoZoneList(){
		return $this->ListeZoneGeo;
	}

	public function getMaxProductCustomer(){
		return $this->NbProdMaxClient;
	}

	public function setMaxProductCustomer($max){
		$this->NbProdMaxClient = $max;
	}

	public function getCADLink(){
		return $this->LienCAD;
	}

	public function setCADLink($value){
		$this->LienCAD = $value;
	}

	public function getRating(){
		return $this->Coef;
	}

	public function getLastModificationDate(){
		return $this->Derniere_Modif;
	}

	public function setLastModificationDate($date = 'now'){
		if( $date == 'now' ) {
			$this->Derniere_Modif = date("Y-m-d H:i:s");
		}
		else {
			$this->Derniere_Modif = $date;
		}
	}

	public function getValidClientDate(){
		return $this->DateClient;
	}

	public function setValidClientDate($date = 'now'){
		if( $date == 'now' ) {
			$this->DateClient = date("Y-m-d H:i:s");
		}
		else {
			$this->DateClient = $date;
		}
	}

	public function getFrame(){
		return $this->IDPFrame;
	}

	public function setFrame($useFrame){
		if( $useFrame ){
			$this->IDPFrame = 1;
		}
		else{
			$this->IDPFrame = 0;
		}
	}

	public function getIsLockedSuggestion(){
		return $this->verrouillageSuggestion;
	}

	public function setIsLockedSuggestion($isLocked){
		$this->verrouillageSuggestion = $isLocked;
	}
	
	public function getHTMLLink($language){
		return $this->{'Lien'.$language};
	}

	public function setHTMLLink($language,$value){
		$this->{'Lien'.$language} = $value;
	}

	public function getLastUpDate(){
		return $this->MAJ;
	}

	public function setLastUpDate($date = 'now'){
		if( $date == 'now' ) {
			$this->MAJ= date("Y-m-d H:i:s");
		}
		else {
			$this->MAJ = $date;
		}
	}

}
?>