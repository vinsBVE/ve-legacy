<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

class ItemOutsourcer extends AbstractItem {

	public function getFieldList(){
		return array(
			'ID' 				=> 	true,
			'FirstName'			=> 	false,
			'Name'				=> 	false,
			'Birthday'			=> 	false,
			'Email'				=> 	false,
			'Company'			=> 	false,
			'Profil'			=> 	false,
			'Password'			=> 	false,
			'ActiveStatus'		=> 	false,
			'En'				=> 	false,
			'Fr'				=> 	false,
			'It'				=> 	false,
			'De'				=> 	false,
			'Es'				=> 	false,
			'Temps'				=> 	false,
			'BeginDate'			=> 	false,
			'EndDate'			=> 	false,
			'TerminationReason'	=> 	false
		);
	}

	protected function getTableName(){
		return 'common.OutsourcerHistory';
	}

	//------------------------------------------- METHODES GET------------------------------------------

	public function getOutsoucerID() {
		return $this->ID;
	}

	public function getFirstName() {
		return $this->FirstName;
	}

	public function getName() {
		return $this->Name;
	}

	public function getBirthday() {
		return $this->Birthday;
	}

	public function getEmail() {
		return $this->Email;
	}

	public function getCompany() {
		return $this->Company;
	}

	public function getProfil() {
		return $this->Profil;
	}

	public function getPassword() {
		return $this->Password;
	}

	public function getActiveStatus() {
		return $this->ActiveStatus;
	}

	public function getSpokenLanguage($language) {
		return $this->{$language};
	}

	public function getTemps() {
		return $this->Temps;
	}

	public function getBeginDate() {
		return $this->BeginDate;
	}

	public function getEndDate() {
		return $this->EndDate;
	}

	public function getTerminationReason() {
		return $this->TerminationReason;
	}
	public function getDefaultLanguage(){
		foreach(ApplicationConst::$LangArray as $lg){
			if($this->{$lg}==1){
				return $lg;
			}
		}
	}
	/**
	 * return a unsort array with all languages spoken by outsourceur
	 * @return array languages spoken by outsourceur
	 */
	public function getSpokenLanguages(){
		$result=array();
		foreach(ApplicationConst::$LangArray as $lg){
			if($this->{$lg}==1){
				$result[]=$lg;
			}
		}
		return $result;
	}

}
?>