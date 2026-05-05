<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemAnnouncer extends AbstractItem{

	protected $TimeZone=null;
	protected $IndicatifTel=null;


	public function getFieldList(){
		return array(
			'RefFiche'					=> true
			,'DerniereMAJContenu' 		=> false
			,'DateDemandeMAJ'			=> false
			,'PR'						=> false
			,'MAJ2010' 					=> false
			,'ConfirResCom' 			=> false
			,'PublicationWeb'			=> false
			,'NomSociete' 				=> false
			,'StatuCom' 				=> false
			,'Language' 				=> false
			,'RefPaysMM' 				=> false
			,'CatDef' 					=> false
			,'SiteWeb' 					=> false
			,'EmailGeneral' 			=> false
			,'TelephoneStandard' 		=> false
			,'TZ' 						=> false
			,'CP' 						=> false
			,'AssoComFr' 				=> false
			,'AssoTech'					=> false
			,'StatutsDappel' 			=> false
			,'dossier' 					=> false
			,'resubscribeFailureReason' => false
			,'URLNews' 					=> false
			,'DateURLNews'				=> false
			,'URLSalon' 				=> false
			,'DateURLSalon' 			=> false
			,'StatuTech' 				=> false
			,'MrMme4' 					=> false
			,'Fontion4' 				=> false
			,'Prenom4' 					=> false
			,'Nom4' 					=> false
			,'Email' 					=> false
			,'Telephone4' 				=> false
			,'TelPortable' 				=> false
			,'Fax4' 					=> false

			,'ContactTechniqueMrMme' 	=> false
			,'ContactTechniquePrenom' 	=> false
			,'ContactTechniqueEmail' 	=> false
			,'ContactTechniqueNom' 		=> false

			,'ContactPresseEmail' 		=> false
			,'ContactPresseLanguage' 	=> false
			,'ContactPresseMailTxtHtm' 	=> false
			,'ContactPresseMAJ' 		=> false
			,'ContactPresseMrMme' 		=> false
			,'ContactPresseNom' 		=> false
			,'ContactPressePrenom' 		=> false
			,'ContactPresseTelephone' 	=> false

			,'ContactRetrievalNote'		=> false
			,'Remark'					=> false
			,'OldContactDetail'			=> false
			,'NewContactDetail'			=> false
			,'RappelActivatedDate'		=> false
			,'RecallCounter'			=> false
			,'Outsourcer'				=> false
			,'LockStatus'				=> false

			,'ServiceImpossibleIDPLien' => false
			,'ServiceImpossibleIDPTexte'=> false
			,'ServiceImpossiblePDF'		=> false
			,'ServiceImpossibleGima'	=> false
			,'ServiceImpossibleVideo'	=> false
			,'ServiceImpossibleContactUs'=>false
			,'ServiceImpossibleOuAcheter'=>false

			,'NbDePDF'					=> false
			,'NbDePresse'				=> false
			,'NbDeProd'					=> false
			,'NbDeVideo'				=> false
			,'NbDeSalon'    			=> false
			,'NbDeIDP'					=> false
			,'NbDeIDPTxt'  			    => false
			,'NbGrandePhoto'			=> false
			,'division'					=> false

			,'Prenom4'					=> false
			,'Email'					=> false
			,'MailTxtHtm'				=> false
			,'exlureMailingMail'		=> false
			,'Telephone4'				=> false

			,'SiteWebFr' 	=> false
			,'SiteWebDe' 	=> false
			,'SiteWebEn' 	=> false
			,'SiteWebIt' 	=> false
			,'SiteWebEs' 	=> false
			,'SiteWebZh' 	=> false
			,'SiteWebJa' 	=> false
			,'SiteWebPt' 	=> false
			,'SiteWebRu' 	=> false

			,'CptGroup' 	=> false
			,'SocPrioritaire' 	=> false

			,'FabriRevend' => false
			,ExclusMAJAutomatique => false

		);
	}

	protected function getTableName(){
		return Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs';
	}

	public function getAnnouncerID(){
		return $this->RefFiche;
	}

	public function setAnnouncerID($id){
		$this->RefFiche = $id;
	}

	public function getCompanyName(){
		return $this->NomSociete;
	}

	public function setCompanyName($name){
		$this->NomSociete = $name;
	}

	public function getJobType(){
		return $this->FabriRevend;
	}

	public function setJobType($value){
		$this->FabriRevend = $value;
	}

	public function getExclusMAJAutomatique(){
		return $this->ExclusMAJAutomatique;
	}

	public function setExclusMAJAutomatique($value){
		$this->ExclusMAJAutomatique = $value;
	}

	public function getLanguage(){
		return $this->Language;
	}

	public function getCountryID(){
		return $this->RefPaysMM;
	}

	public function getCategoryName(){
		return $this->CatDef;
	}

	public function getWebSite(){
		return $this->SiteWeb;
	}

	public function getHaveWebSite($language){
		return $this->{'SiteWeb'.$language};
	}

	/**
	 * setHaveWebSite() sets whenever the website for the language $language exists or not
	 * @param string $language
	 * @param boolean $have true if the website exists for the language $language
	 * $have must be true or false, will be -1 in the database if true...
	 */
	public function setHaveWebSite($language,$have){
		if( $have ){
			$this->{'SiteWeb'.$language} = -1;
		}else{
			$this->{'SiteWeb'.$language} = 0;
		}
	}

	public function getEmail(){
		return $this->EmailGeneral;
	}

	public function getPhone(){
		return $this->TelephoneStandard;
	}

	public function getTimeZone(){
		return $this->TZ;
	}

	public function getTrueTimeZone(){
		return $this->TimeZone;
	}

	public function getIndicatifTel(){
		return $this->IndicatifTel;
	}

	public function getPostalCode(){
		return $this->CP;
	}

	public function getCommercial(){
		return $this->AssoComFr;
	}

	public function getTechnician(){
		return $this->AssoTech;
	}

	public function getStatus(){
		return $this->StatutsDappel;
	}

	public function getFolder(){
		return $this->dossier;
	}

	public function setFolder($dossier){
	    $this->dossier = $dossier;
	}

	public function getAnnouncerPageRank(){
		return $this->PR;
	}

	public function setAnnouncerPageRank($value){
		$this->PR = $value;
	}
	public function getMAJ2010(){
		return ($this->MAJ2010 == 1);
	}

	public function setMAJ2010($value) {
		if( $value ){
			$this->MAJ2010 = 1;
		}
		else{
			$this->MAJ2010 = 0;
		}
	}

	public function setLastContentUpdateDate($date='now') {
		if( $date == 'now' ) {
			$this->DerniereMAJContenu = date("Y-m-d H:i:s");
		}
		else {
			$this->DerniereMAJContenu = $date;
		}
	}

	public function getLastContentUpdateDate() {
		return $this->DerniereMAJContenu;
	}

	public function getConfirmationDate(){
		return $this->ConfirResCom;
	}

	public function setConfirmationDate($date='now'){
		if( $date == 'now' ) {
			$this->ConfirResCom = date('Y-m-d')." 00:00:00";
		}
		else{
			$this->ConfirResCom = $date;
		}
	}

	public function setExhibitionURL($url){
		$this->URLSalon = $url;
	}

	public function getExhibitionURL(){
		return $this->URLSalon;
	}

	public function setExhibitionURLDate($date='now'){
		if( $date == 'now' ) {
			$this->DateURLSalon = date("Y-m-d H:i:s");
		}
		else {
			$this->DateURLSalon = $date;
		}
	}

	public function setNewsURL($url){
		$this->URLNews = $url;
	}

	public function getNewsURL(){
		return $this->URLNews;
	}

	public function setNewsURLDate($date='now'){
		if( $date == 'now' ) {
			$this->DateURLNews = date("Y-m-d H:i:s");
		}
		else {
			$this->DateURLNews = $date;
		}
	}

	public function setResubscribeFailureReason($val){
		$this->resubscribeFailureReason = $val;
	}

	public function getIsOnline(){
		return $this->PublicationWeb;
	}

	public function setIsOnline($online){
		if( $online ){
			$this->PublicationWeb = '-1';
		}
		else{
			$this->PublicationWeb = '0';
		}
	}

	public function getCompanyStatus(){
		return $this->StatuCom;
		}

	public function setCompanyStatus($state){
		$this->StatuCom = $state;
	}

	/*
	 * main contact (Mr 4 ...)
	 */

	public function getMainContactGender(){
		return $this->MrMme4;
	}

	public function getMainContactFirstName(){
		return $this->Prenom4;
	}

	public function setMainContactFirstName($firstname){
		$this->Prenom4 = $firstname;
	}

	public function getMainContactLastName(){
		return $this->Nom4;
	}

	public function setMainContactLastName($lastname){
		$this->Nom4 = $lastname;
	}

	public function getMainContactEmail(){
		return $this->Email;
	}

	public function setMainContactEmail($email){
		$this->Email = $email;
	}

	public function getMainContactPosition(){
		return $this->Fontion4;
	}

	public function getMainContactPhone(){
		return $this->Telephone4;
	}

	public function getMainContactMobilePhone(){
		return $this->TelPortable;
	}

	public function getMainContactFax(){
		return $this->Fax4;
	}

	/*
	 * Technical contact
	 */

	public function getTechnicalContactEmail(){
		return $this->ContactTechniqueEmail;
	}

	public function getTechnicalContactGender(){
		return $this->ContactTechniqueMrMme;
	}

	public function getTechnicalContactFirstName(){
		return $this->ContactTechniquePrenom;
	}

	public function getTechnicalContactLastName(){
		return $this->ContactTechniqueNom;
	}

	/*
	 * News contact
	 */

	public function getNewsContactEmail(){
		return $this->ContactPresseEmail;
	}

	public function getNewsContactLanguage(){
		return $this->ContactPresseLanguage;
	}

	public function getNewsContactEmailFormat(){
		if($this->ContactPresseMailTxtHtm==0){
	    	return "HTML";
	    }
	    elseif($this->ContactPresseMailTxtHtm==-1){
	    	return "TXT";
	    }
	}

	public function getNewsContactMAJ(){
		return $this->ContactPresseMAJ;
	}

	public function getNewsContactGender(){
		return $this->ContactPresseMrMme;
	}

	public function getNewsContactLastName(){
		return $this->ContactPresseNom;
	}

	public function getNewsContactFirstName(){
		return $this->ContactPressePrenom;
	}

	public function getNewsContactPhone(){
		return $this->ContactPresseTelephone;
	}

	public function getContactRetrievalNote(){
		return $this->ContactRetrievalNote;
	}
	public function getRemark(){
		return $this->Remark;
	}
	public function getOldContactDetail(){
		return $this->OldContactDetail;
	}
	public function getNewContactDetail(){
		return $this->NewContactDetail;
	}
	public function setTrueTimeZone($TimeZone){
		$this->TimeZone=$TimeZone;
	}
	public function setIndicatifTel($IndicatifTel){
		$this->IndicatifTel=$IndicatifTel;
	}
	public function getOutsourcer(){
		return $this->Outsourcer;
	}
	public function setLockStatus($lockStatus){
		$this->LockStatus=$lockStatus;
	}
	public function getLockStatus(){
		return $this->LockStatus;
	}

	public function setServiceImpossibleIDPLien($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleIDPLien = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleIDPLien = $date;
		}
	}

	public function setRecallCounter($recallCounter){
		$this->RecallCounter=$recallCounter;
	}
	public function getRecallCounter(){
		return $this->RecallCounter;
	}
	/**
	 * retrieveAnnouncer() gets an announcer from its ID/RefFiche
	 * @param int $refFiche
	 * @return ItemAnnouncer
	 */
	static public function retrieveAnnouncer($refFiche) {
		$result = self::query("
			SELECT *
			FROM " . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs'."
			WHERE RefFiche = '".$refFiche."'
		");
		return new ItemAnnouncer(mysql_fetch_array($result));
	}

	public function getServiceImpossibleIDPLien(){
		return $this->ServiceImpossibleIDPLien;
	}

	public function setServiceImpossibleIDPTexte($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleIDPTexte = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleIDPTexte = $date;
		}
	}
	public function getServiceImpossibleIDPTexte(){
		return $this->ServiceImpossibleIDPTexte;
	}

	public function setServiceImpossiblePDF($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossiblePDF = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossiblePDF= $date;
		}
	}
	public function getServiceImpossiblePDF(){
		return $this->ServiceImpossiblePDF;
	}

	public function setServiceImpossibleGima($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleGima = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleGima= $date;
		}
	}

	public function getServiceImpossibleGima(){
		return $this->ServiceImpossibleGima;
	}
	public function setServiceImpossibleVideo($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleVideo = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleVideo= $date;
		}
	}

	public function getServiceImpossibleVideo(){
		return $this->ServiceImpossibleVideo;
	}

	public function setServiceImpossibleContactUs($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleContactUs = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleContactUs= $date;
		}
	}

	public function getServiceImpossibleContactUs(){
		return $this->ServiceImpossibleContactUs;
	}

	public function setServiceImpossibleOuAcheter($date = 'now'){
		if( $date == 'now' ) {
			$this->ServiceImpossibleOuAcheter = date("Y-m-d H:i:s");
		}
		else {
			$this->ServiceImpossibleOuAcheter= $date;
		}
	}

	public function getServiceImpossibleOuAcheter(){
		return $this->ServiceImpossibleOuAcheter;
	}

	public function getDivision(){
		return $this->division;
	}

	public function setDivision($name){
		$this->division = $name;
	}

	public function getProductsCount(){
		return $this->NbDeProd;
	}

	public function getPDFsCount(){
		return $this->NbDePDF;
	}

	public function getNewsCount(){
		return $this->NbDePresse;
	}

	public function getContactName(){
		return $this->Prenom4;
	}

	public function getContactEmail(){
		return $this->Email;
	}

	public function getContactEmailFormat(){
		if($this->MailTxtHtm==0){
	    	return "HTML";
	    }
	    elseif($this->MailTxtHtm==-1){
	    	return "TXT";
	    }
	}

	public function getNoNewsMail(){
		return $this->exlureMailingMail;
	}

	public function getNewsPhone(){
		return $this->Telephone4;
	}

	public function getCompaniesInGroupCount(){
		return $this->CptGroup;
	}

	public function getIVPNStatus(){
		return $this->SocPrioritaire;
	}

	public function getSalonCount(){
		return $this->NbDeSalon;
	}

	public function getIDPLinkCount(){
		return $this->NbDeIDP;
	}

	public function getIDPTxtCount(){
		return $this->NbDeIDPTxt;
	}

	public function getPhotosCount(){
		return $this->NbGrandePhoto;
	}

	public function getVideoCount(){
		return $this->NbDeVideo;
	}

	public function getStatuTech(){
		return $this->StatuTech;
	}

	public function setStatuTech($statuTech){
	    if($statuTech) {
	        $this->StatuTech = $statuTech;
	    }
	}

	public function getDateDemandeMAJ() {
		return $this->DateDemandeMAJ;
	}
}
?>