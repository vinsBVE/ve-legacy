<?php
require_once(Application::getPathBeginning().'/restricted/FicheSociete_KWRef.func.php');
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemKWRef extends AbstractItem{
	
	protected function getFieldList(){
		return array(
			'ID'					=>	true,
			'FrPl'					=>	false,
			'EnPl'					=>	false,
			'DePl'					=>	false,
			'ItPl'					=>	false,
			'EsPl'					=>	false,
			'FrSing'				=>	false,
			'EnSing'				=>	false,
			'DeSing'				=>	false,
			'ItSing'				=>	false,
			'EsSing'				=>	false,
			'NivRefFr'				=>	false,
			'NivRefEn'				=>	false,
			'NivRefDe'				=>	false,
			'NivRefIt'				=>	false,
			'NivRefEs'				=>	false,
			'RemarqueTradFr'		=>	false,
			'RemarqueTradEn'		=>	false,
			'RemarqueTradDe'		=>	false,
			'RemarqueTradIt'		=>	false,
			'RemarqueTradEs'		=>	false
		);
	}
	
	protected function getTableName(){
		return 'KWRef';
	}
	
	public function getKWRefID(){
		return $this->ID; 
	}
	
	public function getPlural($language) {
		return $this->{$language.'Pl'}; 
	}
	
	public function getSingular($language) {
		return $this->{$language.'Sing'}; 
	}
	
	public function getTranslationNote($language) {
		return $this->{'RemarqueTrad'.$language}; 
	}

	public function getLevel($language){
		return $this->{'NivRef'.$language};
	}
	
	public function setLevel($language,$value){
		return $this->{'NivRef'.$language} = $value;
	}
	
	/**
	 * isCertified() indicates if the reference has been verified for the language $language
	 * @param string $language
	 * @return boolean
	 */
	public function isCertified($language){
		 return ( strtolower($this->getTranslationNote($language)) == 'ok' );
	}
	
	/**
	 * isValidating() indicates if the reference is awaiting verification for the language $language
	 * @param string $language
	 * @return boolean
	 */
	public function isValidating($language){
		 return ( strtolower($this->getTranslationNote($language)) == 'verif' );
	}
	
	/**
	 * isInKW() indicates if the reference is related to the text $kw_text for the language $language
	 * @param string $kw_text, singular
	 * @param string $language
	 * @return boolean
	 */
	public function isInKW($kw_text, $language){
		//clean and import, delete FicheSociete_KWRef.func.php included above
		return KWRef_dans_KW(
			$this->getSingular($language),
			$kw_text, 
			$language
		); 
	}
	
}
?>