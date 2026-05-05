<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemCompanyModification extends AbstractItem{

	public function getFieldList(){
		return array(
			'ID'				=> true,
			'ModifLogo'			=> false,
			'Web'				=> false,
			'WebTag'			=> false,
			'Groupe'			=> false,
			'Nom'				=> false,
			'LienCAD'			=> false,
			'RemarqueSociete'	=> false,
			'LienFr'			=> false,
			'LienEn'			=> false,
			'LienDe'			=> false,
			'LienEs'			=> false,
			'LienIt'			=> false,
			'IDPFrame'			=> false,
			'MailModifFiche'	=> false,
			'NomModifFiche'		=> false,
			'Date'				=> false,
			'DateDerniereModif'	=> false,
			'Profil'			=> false,
			'firstModifUser'	=> false
		);
	}

	protected function getTableName(){
		return 'ModifSocieteStand';
	}

	/**
	 * Overwrite AbstractItem
	 * auto saving object
	 * note that this function makes save() useless
	 */
	function __destruct(){
		if(count($this->getModifications())>0)
			$this->setLastModificationDate('now');
		parent::__destruct();
	}

	public function getID(){
		return $this->ID;
	}

	public function setID($value){
		$this->ID = $value;
	}

	public function getLogoModified(){
		return $this->ModifLogo;
	}

	public function setLogoModified($value){
		if( $value ){
			$this->ModifLogo = 1;
		}
		else{
			$this->ModifLogo = 0;
		}
	}

	public function getWeb(){
		return $this->Web;
	}

	public function setWeb($value){
		$this->Web = $value;
	}

	public function getWebTag(){
		return $this->WebTag;
	}

	public function setWebTag($value){
		$this->WebTag = $value;
	}

	public function getGroup(){
		return $this->Groupe;
	}

	public function setGroup($value){
		$this->Groupe = $value;
	}

	public function getName(){
		return $this->Nom;
	}

	public function setName($value){
		$this->Nom = $value;
	}

	public function getCADLink(){
		return $this->LienCAD;
	}

	public function setCADLink($value){
		$this->LienCAD = $value;
	}

	public function getRemarqueSociete(){
		return $this->RemarqueSociete;
	}

	public function setRemarqueSociete($value){
		$this->RemarqueSociete = $value;
	}

	/**
	 * @param $language
	 * @param $type takes {Doc, Devis, Ou, Tel}
	 */
	public function getLink($language, $type){
		return $this->{'Link'.$type.$language};
	}

	public function setLink($language, $type, $value){
		$this->{'Link'.$type.$language} = $value;
	}


	public function getHTMLLink($language){
		return $this->{'Lien'.$language};
	}

	public function setHTMLLink($language,$value){
		$this->{'Lien'.$language} = $value;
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

	public function getMailModifFiche(){
		return $this->MailModifFiche;
	}

	public function setMailModifFiche($value){
		$this->MailModifFiche = $value;
	}

	public function getNomModifFiche(){
		return $this->NomModifFiche;
	}

	public function setNomModifFiche($value){
		$this->NomModifFiche = $value;
	}

	public function getDate(){
		return $this->Date;
	}

	public function setDate($date = 'now'){
		if( $date == 'now' ) {
			$this->Date= date("Y-m-d H:i:s");
		}
		else {
			$this->Date = $date;
		}
	}

	public function getLastModificationDate(){
		return $this->DateDerniereModif;
	}

	public function setLastModificationDate($date = 'now'){
		if( $date == 'now' ) {
			$this->DateDerniereModif= date("Y-m-d H:i:s");
		}
		else {
			$this->DateDerniereModif = $date;
		}
	}

	public function getProfil(){
		return $this->Profil;
	}

	public function setProfil($value){
		$this->Profil = $value;
	}

	public function getfirstModifUser(){
		return $this->firstModifUser;
	}

	public function setfirstModifUser($value){
		$this->firstModifUser = $value;
	}

}
?>