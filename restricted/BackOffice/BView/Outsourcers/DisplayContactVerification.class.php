<?php
BackOffice::includeBFile('BView/Outsourcers/AbstractDisplayRecupContact.class.php');

class DisplayContactVerification extends AbstractDisplayRecupContact{

	public function __construct($language,$AnnouncerCollection,$OutSourceur){
		parent::__construct($language,$AnnouncerCollection,$OutSourceur);
		Application::getPage()->getCSM()->registerScriptFile('/restricted/js/DisplayContactVerification.js');
		Application::getPage()->getCSM()->registerHeadComplement('','
		<title>Outsourceurs Contact Verification</title>');
		Application::getPage()->getCSM()->registerEndEval("DisplayContactVerificationEnd",'
			start_resteDansEcran("mobileHeader", "vertical", 0, 70, "contactList");
			$("#ConfirmContactDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				autoOpen: false
			});
			$("#UpdateContactDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				autoOpen: false
			});
			$("#NewContactDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				autoOpen: false
			});
			$("#BadStatusDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				bgiframe: true,
				autoOpen: false,
				buttons: {
					Ok: function() {
						$(this).dialog(\'close\');
					}
				}
			});
			$("#KoSelectLineDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				bgiframe: true,
				autoOpen: false,
				buttons: {
					Ok: function() {
						$(this).dialog(\'close\');
					}
				}
			});
			$("#KoAlreadySelectLineDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				bgiframe: true,
				autoOpen: false,
				buttons: {
					Ok: function() {
						$(this).dialog(\'close\');
					}
				}
			});
			$("#KoRestoreErrorDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				bgiframe: true,
				autoOpen: false,
				buttons: {
					Ok: function() {
						$(this).dialog(\'close\');
					}
				}
			});
		');
		if($this->profil == 'supervisors' || $this->profil =='AdminVE' ){
			Application::getPage()->getCSM()->registerEndEval("DisplayContactVerificationEnd2",'
            		getLockedLineList("Verification","'.$language.'");');
		}
	}
	/**
	 * List of available Status 
	 */
	protected function getStatusOptions($companyID,$status){
		$html = '
						<select id="status_'.$companyID.'" disabled="disabled">
							<option value="AVerifier"'.$this->remainOptionSelected("AVerifier",$status).'>AVerifier</option>
							<option value="ConfirmContact"'.$this->remainOptionSelected("ConfirmContact",$status).'>ConfirmContact</option>
							<option value="EchecVerif"'.$this->remainOptionSelected("EchecVerif",$status).'>EchecVerif</option>
    						<option value="UpdateContact"'.$this->remainOptionSelected("UpdateContact",$status).'>UpdateContact</option>
    						<option value="NewContact"'.$this->remainOptionSelected("NewContact",$status).'>NewContact</option>';
		switch($this->profil){
			case 'operators'	:
				$html .= '
    						<option value="Rappel"'.$this->remainOptionSelected("RAPPEL",$status).'>Rappel</option>';
				break;	
			case 'supervisors' or 'AdminVE'	:
				break;
			default	:
				break;
		}
		$html .= '
						</select>';
		return $html;
	}
	
	protected function getHiddenParameters($annonceurDetail,$indicatifTel){
		$backup=$this->getBackupLine($annonceurDetail);
		$backupToSave=$backup[0];
		$oldDatas=unserialize(urldecode($backupToSave));
		
		$html = '
			<input type="hidden" id="generalTel_'.$annonceurDetail->getAnnouncerID().'" value="'.str_replace($indicatifTel." ","",$annonceurDetail->getPhone()).'" />
			<input type="hidden" id="generalEmail_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getEmail().'" />
			<input type="hidden" id="personCivility_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactGender().'" />
			<input type="hidden" id="personLanguage_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getLanguage().'" />
			<input type="hidden" id="personFirstName_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactFirstName().'" />
			<input type="hidden" id="personName_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactLastName().'" />
			<input type="hidden" id="personPosition_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactPosition().'" />
			<input type="hidden" id="personTel_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactPhone().'" />
			<input type="hidden" id="personEmail_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getMainContactEmail().'" />
			<input type="hidden" id="AssoTech_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getTechnician().'" />
			<input type="hidden" id="AssoComFr_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getCommercial().'" />
			<input type="hidden" id="StatuTech_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getStatuTech().'" />';
		
		return $html;
	}
	
	public function displayDialogMessage(){
		return '
		<div id="ConfirmContactDialog" title="Erreur de status" class="myDialog">
       			Vous avez modifié des données du contact. Les statuts possibles sont UpdateContact ou NewContact
      	</div>
      	<div id="UpdateContactDialog" class="myDialog">
       		Les informations du contact doivent changées pour utiliser ce statut.<br/>
       		Vous ne pouvez pas modifier la civilité, le nom ou le prénom pour utiliser ce statut, si c\'est le cas, utilisez le statut "NewContact".
      	</div>
      	<div id="NewContactDialog" class="myDialog">
			Les informations du contact n\'ont pas changé. Le statut possible est UpdateContact.<br/>
       		Pour utiliser ce status, vous devez modifier la civilité ou le nom ou le prénom.
		</div>
      	<div id="KoSelectLineDialog" title="Error" class="myDialog">
			Un problème est survenu, vous ne pouvez sélectionner cette ligne maintenant.
		</div>
      	<div id="BadStatusDialog" title="Error" class="myDialog">
			Merci de sélectionner un autre statut.
		</div>
      	<div id="KoRestoreErrorDialog" title="Error" class="myDialog">
			Impossible de restaurer les anciennes informations. Merci de réessayer ultérieurement.
		</div>
      	<div id="KoAlreadySelectLineDialog" title="Error" class="myDialog">
			La ligne est déjà sélectionnée par une autre personne, vous ne pouvez pas la sélectionner maintenant.
		</div>';
	}
	/**
	 * Magical function : return a string when we write echo(object)
	 * @return string source code of interface
	 */
	public function __toString(){
		try{
			$listAnnoncers = $this->AnnouncerCollection->getItems();
			//--------------------------------------- SORT DATA BASED ON LOCALTIME DESC ---------------------------------------
			$sortedAnnoncers = array();
			foreach($listAnnoncers as $index => $annoncers) {
				$localTime = LibDate::getLocalTime($annoncers->getTrueTimeZone(),"H:i");
				$sortedAnnoncers[$index] = $localTime;
			}
			arsort($sortedAnnoncers);
			$return='
			'.$this->displayInterfaceHeader('VerifContact').'
			'.$this->displayMobileTableHeader().'
			<br />
			<table id="contactList" class="tabWidth">';
			foreach($sortedAnnoncers as $index => $localTime) {
				$return.=$this->displayContactDetail($listAnnoncers[$index]);
			}
			$return.='
			</table>
			<div id="stopScroll"></div>
			<div style="height:50px;"></div>
			<div id="lockedList" style="position:relative"></div>
			'.$this->displayDialogMessage();
			return $return;
		}
		catch (Exception $e){
			return $e->getMessage();
		}
	}
}
?>
