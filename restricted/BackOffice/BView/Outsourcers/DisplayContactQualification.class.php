<?php
BackOffice::includeBFile('BView/Outsourcers/AbstractDisplayRecupContact.class.php');
/**
 * View to display Outsourcer Contact Qualification interface.
 * Need to have an object ItemAnnouncerCollection and an object ItemOutsourcer
 */
class DisplayContactQualification extends AbstractDisplayRecupContact{
	
	public function __construct($language,$AnnouncerCollection,$OutSourceur){
		parent::__construct($language,$AnnouncerCollection,$OutSourceur);
		Application::getPage()->getCSM()->registerScriptFile('/restricted/js/DisplayContactQualification.js');
		Application::getPage()->getCSM()->registerHeadComplement('','
		<title>Outsourceurs Contacts Qualification</title>');
		Application::getPage()->getCSM()->registerEndEval("DisplayContactQualificationEnd",'
			start_resteDansEcran("mobileHeader", "vertical", 0, 70, "contactList");
			$("#OkQualifDialog").dialog({
				resizeable: false,
				modal: true,
				width: 400,
				autoOpen: false,
				bgiframe: true,
				buttons: {
					Ok: function() {
						$(this).dialog(\'close\');
					}
				}
			});
			$("#QualifDeptDialog").dialog({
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
			$("#KoIncompleteDataDialog").dialog({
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
			$("#KoATraiterDialog").dialog({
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
		if($this->profil == 'supervisors' || $this->profil == 'AdminVE' ){
			Application::getPage()->getCSM()->registerEndEval("DisplayContactQualificationEnd2",'
            		getLockedLineList("Qualification","'.$language.'");');
		}
	}
	/**
	 * List of available Status 
	 */
	protected function getStatusOptions($companyID,$status){
		$html = '
						<select id="status_'.$companyID.'" disabled="disabled">
							<option value="Atraiter"'.$this->remainOptionSelected("Atraiter",$status).'>Atraiter</option>
							<option value="OkQualif"'.$this->remainOptionSelected("OkQualif",$status).'>OkQualif</option>
							<option value="EchecQualif"'.$this->remainOptionSelected("EchecQualif",$status).'>EchecQualif</option>
    						<option value="QualifDept"'.$this->remainOptionSelected("QualifDept",$status).'>QualifDept</option>';
		if($this->profil == 'operators'){
			$html .= '<option value="Rappel"'.$this->remainOptionSelected("RAPPEL",$status).'>Rappel</option>';
		}
		$html .= '</select>';
		
		return $html;
	}
	
	protected function getHiddenParameters($annonceurDetail,$indicatifTel){
		return '
			<input type="hidden" id="AssoTech_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getTechnician().'" />
			<input type="hidden" id="AssoComFr_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getCommercial().'" />
			<input type="hidden" id="StatuTech_'.$annonceurDetail->getAnnouncerID().'" value="'.$annonceurDetail->getStatuTech().'" />';
	}
	/**
	 * Dialog Box when there is an error
	 */
	public function displayDialogMessage(){
		return '
		<div id="KoATraiterDialog" title="Error" class="myDialog">
			Il faut changer le statut avant d\'enregistrer
      	</div>
		<div id="OkQualifDialog" title="Missing informations" class="myDialog">
       		Merci de renseigner la civilité, le nom, l\'email et le téléphone du contact.
      	</div>
      	<div id="QualifDeptDialog" title="Missing informations" class="myDialog">
       		Merci de renseigner la civilité et le nom du contact, ainsi que le type de département (à saisir dans le champ « titre » en mettant par exemple service marketing) et les tél et email de ce département (à saisir respectivement dans les champs « tél » et « email » de la colonne Contact)
      	</div>
      	<div id="KoIncompleteDataDialog" title="Error" class="myDialog">
			Il manque des données.
		</div>
      	<div id="KoSelectLineDialog" title="Error" class="myDialog">
			Un problème est survenu, vous ne pouvez sélectionner cette ligne maintenant.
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
			'.$this->displayInterfaceHeader('QualifContact').'
			'.$this->displayMobileTableHeader().'
			<br />
			<table id="contactList" class="tabWidth">';
			foreach($sortedAnnoncers as $index => $localTime) {
				$return.=$this->displayContactDetail($listAnnoncers[$index]);
			}
			$return .= '
			</table>
			<div id="stopScroll"></div>
			<div style="height:50px;"></div>
			<div id="lockedList" style="position:relative"></div>
			'.$this->displayDialogMessage();
			return $return;
		}
		catch(Exception $e){
			return $e->getMessage();
		}
	}
}
?>
