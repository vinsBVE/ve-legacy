<?php

class DisplayOutsourcerStatistic{
	
	private $tabLanguages = array ('En','Fr','It','De','Es');
	public $profil;
	protected $startDate;
	protected $endDate;
	protected $objOutsourcersCollection=null;
	protected $objAnnoncerOutsourcersCollection=null;
	/**
	 * this is an attribute that is null if we are not in a profil AdminVe
	 */
	protected $objOutsourceur=null;
	
	
	public function __construct($objAnnoncerOutsourcersCollection,$objOutsourcersCollection,$startDate,$endDate,$CSM=true){
		global $__GLOB__;
		$this->startDate=$startDate;
		$this->endDate=$endDate;
		$this->objOutsourcersCollection=$objOutsourcersCollection;
		$this->objAnnoncerOutsourcersCollection=$objAnnoncerOutsourcersCollection;
		$this->profil = $_SESSION['LDAPGroup'];
		if($this->profil=='supervisors'){
			$this->objOutsourceur=$objOutsourcersCollection->loadOneOutsourcer($_SESSION['LDAPUser']);
		}
		if($CSM==true){
			$__GLOB__->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
			$__GLOB__->getCSM()->registerScriptFile('/lib/calendar/calendar.js');
			$__GLOB__->getCSM()->registerScriptFile('/lib/calendar/lang/calendar-fr.js');
			$__GLOB__->getCSM()->registerScriptFile('/lib/calendar/calendar-setup.js');
			$__GLOB__->getCSM()->registerScriptFile('/restricted/js/OutsourcerCalendar.js');
			$__GLOB__->getCSM()->registerScriptFile('/restricted/js/OutsourcerStatistic.js');
			$__GLOB__->getCSM()->registerCssFile('/lib/calendar/css/calendar-win2k-1.css');
			$__GLOB__->getCSM()->registerCssFile('/restricted/css/OutsourcerStatistic.css');
		}
	}
	
	public function getProfil(){
		return $this->profil;
	}
	/**
	 * keep value selected if it is found in drop down list
	 * @param $value string value to be compared with
	 * @param $option string available options in drop down list
	 * @return string
	 */
	private function remainOptionSelected($value,$option){
		if($value === $option){
			return ' selected="selected"';
		}
		else{
			return '';
		}
	}
	/**
	 * keep checkbox checked
	 * @param $value string value of checkbox
	 * @return string
	 */
	private function remainElementChecked($value){
		if($value == '1'){
			$return=' checked="checked"';
		}
		else{
			$return='';
		}
		return $return;
	}
	
	private function determineEventHandler($showCalendar = false){
		switch($this->profil){
			case 'supervisors' || 'AdminVE'	:
									$eventHandler = 'onfocus="editContent(this.id);';
									if($showCalendar){
										$eventHandler .= 'return showCalendar(this.id, \'%d-%m-%Y\');';
									}
									$eventHandler .= '" onblur="displayContent(this.id);"';
									return $eventHandler;
									break;
			default				:
									return '';
									break;				
		}
	}
	
	public function displayDateFilter(){
		return '
		<div class="dateFilter">
			<span>From</span>
			<input type="text" id="start" onclick="return showCalendar(this.id, \'%d-%m-%Y\');" onkeydown="resetDate(this.id,event);" value="'.date('d-m-Y',strtotime($this->startDate)).'" />
			<input type="hidden" id="startBackup" value="'.date('d-m-Y',strtotime($this->startDate)).'" />
			<span>To</span>
			<input type="text" id="finish" onclick="return showCalendar(this.id, \'%d-%m-%Y\');" onkeydown="resetDate(this.id,event);" value="'.date('d-m-Y',strtotime($this->endDate)).'" />
			<input type="hidden" id="finishBackup" value="'.date('d-m-Y',strtotime($this->endDate)).'" />
			&nbsp;&nbsp;&nbsp;
			<input type="button" id="reset" value="Réinitialiser" onclick="resetStatistic();" />
		</div>';
	}
	
	private function displayOperatorList(){
		$addQuery="";
		if(!is_null($this->objOutsourceur)){
			$addQuery="WHERE Company='".$this->objOutsourceur->getCompany()."'";
		}
		$listOutsourcer = $this->objOutsourcersCollection->loadOutsourcersName($addQuery);
		$html = '
					<div style="width: 100%;text-align:left;margin-bottom:5px;">
						<select id="operator" style="width: 120px;" onchange="resetStatistic();">
							<option value="">Tous</option>';
		foreach($listOutsourcer as $id => $OutsourcerDetail){
			$html .= '
							<option value="'.$id.'">'.$OutsourcerDetail->getFirstName().' '.$OutsourcerDetail->getName().'</option>';
		}
		$html .= '
						</select>
					</div>';
		return $html;
	}
	
	public function displayProductionStatistic(){
		$dataStatistic = $this->objAnnoncerOutsourcersCollection->loadDataOutsourcerStatistic($this->startDate,$this->endDate);
		return '
					<table id="StatProduction">
						<tr class="mainHeader first">
							<td colspan="4">QualifContact</td>
							<td colspan="5">VerifContact</td>
							<td>TotalProduction</td>
						</tr>
						<tr class="subHeader second">
							<td>OkQualif</td>
							<td>QualifDept</td>
							<td>EchecQualif</td>
							<td class="subTotal">TotalQualif</td>
							<td>ConfirmContact</td>
							<td>UpdateContact</td>
							<td>NewContact</td>
							<td>EchecVerif</td>
							<td class="subTotal">TotalVerif</td>
							<td class="total">Qualif/Verif</td>
						</tr>
						<tr class="third">
							<td>'.$dataStatistic['NbOkQualif'].'</td>
							<td>'.$dataStatistic['NbQualifDept'].'</td>
							<td>'.$dataStatistic['NbEchecQualif'].'</td>
							<td class="subTotal">'.$dataStatistic['TotalQualif'].'</td>
							<td>'.$dataStatistic['NbConfirmContact'].'</td>
							<td>'.$dataStatistic['NbUpdateContact'].'</td>
							<td>'.$dataStatistic['NbNewContact'].'</td>
							<td>'.$dataStatistic['NbEchecVerif'].'</td>
							<td class="subTotal">'.$dataStatistic['TotalVerif'].'</td>
							<td class="total">'.$dataStatistic['TotalProduction'].'</td>
						</tr>
					</table>';
	}
	
	public function displayOperatorsHistoryHeader(){
		$colspan = 4;
		if($this->profil == "AdminVE"){
			$colspan = 5;
		}
		$html = '
					<tr class="mainHeader main">
						<td colspan="'.$colspan.'">Détails personnels</td>
						<td colspan="3">Accès aux interfaces</td>
						<td colspan="5">Langues pratiquées</td>
						<td colspan="4" style="border-right:1px solid #000000;">Collaboration VirtualExpo</td>
						<td></td>
					</tr>
					<tr class="subHeader sub">
						<td>Prénom</td>
						<td>Nom</td>
						<td>Né(e) le</td>';
		if($this->profil =="AdminVE"){
			$html .= '
						<td>Adresse mail</td>
						<td class="right">Société</td>';
		}
		if($this->profil == "supervisors" ){
			$html .= '
						<td class="right">Adresse mail</td>';
		}
		$html .= '
						<td>Profil</td>
						<td>Mot de passe</td>
						<td class="right">Activation</td>';
		foreach($this->tabLanguages as $index => $language){
			$addClass = '';
			if($index == count($this->tabLanguages) - 1){
				$addClass = ' class="right"';
			}
			$html .= '
						<td'.$addClass.'>'.$language.'</td>';
		}
		$html .= '
						<td>% Temps</td>
						<td>Date début</td>
						<td>Date fin</td>
						<td>Motif de fin</td>
						<td></td>
					</tr>';
		return $html;
	}
	
	private function displayEmailAndCompany($index,$email,$company){
		switch($this->profil){
			case 'supervisors'	:
				return '
						<td class="right">
							<input type="text" id="email_'.$index.'" value="'.$email.'" class="email saved" '.$this->determineEventHandler().' />
							<input type="hidden" id="emailBackup_'.$index.'" value="'.$email.'" />
							<input type="hidden" id="company_'.$index.'" value="'.$company.'" />
							<input type="hidden" id="companyBackup_'.$index.'" value="'.$company.'" />
						</td>';
				break;
			case 'AdminVE'		:
				return '
						<td>
							<input type="text" id="email_'.$index.'" value="'.$email.'" class="email saved" '.$this->determineEventHandler().' />
							<input type="hidden" id="emailBackup_'.$index.'" value="'.$email.'" />
						</td>
						<td class="right">
							<input type="text" id="company_'.$index.'" value="'.$company.'" class="company saved" '.$this->determineEventHandler().' />
							<input type="hidden" id="companyBackup_'.$index.'" value="'.$company.'" />
						</td>';
				break;
			default				:
				return '';
				break;				
		}
	}
	
	private function displayMenuProfil($index,$profil){
		return '
						<select id="profil_'.$index.'" class="saved" onfocus="editSelect(this.id);" onblur="displaySelect(this.id);" >
							<option value="operators"'.$this->remainOptionSelected($profil,"operators").'>opérateur</option>
							<option value="supervisors"'.$this->remainOptionSelected($profil,"supervisors").'>superviseur</option>
						</select>
						<input type="hidden" id="profilBackup_'.$index.'" value="'.$profil.'" />';
	}
	
	private function displayOperatorLanguages($index,$outsourcerDetail){
		$html = '';
		foreach($this->tabLanguages as $i => $language){
			$addClass = ' class="language';
			if($i == count($this->tabLanguages)- 1){
				$addClass .= ' right';
			}
			$addClass .= '"';
			$html .= '
						<td'.$addClass.'>
							<select id="'.$language.'_'.$index.'" class="saved" onfocus="editSelect(this.id);" onblur="displaySelect(this.id);" >
								<option value="1"'.$this->remainOptionSelected($outsourcerDetail->getSpokenLanguage($language),"1").'>oui</option>
								<option value="0"'.$this->remainOptionSelected($outsourcerDetail->getSpokenLanguage($language),"0").'>non</option>
							</select>
							<input type="hidden" id="'.$language.'Backup_'.$index.'" value="'.$outsourcerDetail->getSpokenLanguage($language).'" />
						</td>';
		}
		return $html;
	}
	
	public function displayOperatorsHistoryContent($index,$outsourcerDetail){

		$dateBegin=$outsourcerDetail->getBeginDate();
		if(!empty($dateBegin)){
			$dateBegin=date('d-m-Y',strtotime($dateBegin));
		}
		$EndDate=$outsourcerDetail->getEndDate();
		if(!empty($EndDate)){
			$EndDate=date('d-m-Y',strtotime($EndDate));
		}
		$dateBirthday=$outsourcerDetail->getBirthday();
		if(!empty($dateBirthday)){
			$dateBirthday=date('d-m-Y',strtotime($dateBirthday));
		}
		return '
					<tr class="content saved" id="row_'.$index.'">
						<td>
							<input type="text" id="firstName_'.$index.'" class="nameDetail saved" value="'.$outsourcerDetail->getFirstName().'" readonly="readonly" />
							<input type="hidden" id="firstNameBackup_'.$index.'" value="'.$outsourcerDetail->getFirstName().'" />
						</td>
						<td>
							<input type="text" id="name_'.$index.'" class="nameDetail saved" value="'.$outsourcerDetail->getName().'" readonly="readonly" />
							<input type="hidden" id="nameBackup_'.$index.'" value="'.$outsourcerDetail->getName().'" />
						</td>
						<td>
							<input type="text" id="birthday_'.$index.'" class="date saved" value="'.$dateBirthday.'" onkeydown="resetDate(this.id,event);" '.$this->determineEventHandler(true).' />
							<input type="hidden" id="birthdayBackup_'.$index.'" value="'.$dateBirthday.'" />
						</td>
						'.$this->displayEmailAndCompany($index,$outsourcerDetail->getEmail(),$outsourcerDetail->getCompany()).'
						<td class="profil">
							'.$this->displayMenuProfil($index,$outsourcerDetail->getProfil()).'
						</td>
						<td>
							<input type="text" id="password_'.$index.'" class="password saved" value="'.$outsourcerDetail->getPassword().'" '.$this->determineEventHandler().' />
							<input type="hidden" id="passwordBackup_'.$index.'" value="'.$outsourcerDetail->getPassword().'" />
						</td>
						<td class="right activation">
							<input type="checkbox" id="activation_'.$index.'" '.$this->remainElementChecked($outsourcerDetail->getActiveStatus()).' value="'.$outsourcerDetail->getActiveStatus().'" onclick="changeActivation(this);" />
							<input type="hidden" id="activationBackup_'.$index.'" value="'.$outsourcerDetail->getActiveStatus().'" />
							<span>activé</span>
						</td>
						'.$this->displayOperatorLanguages($index,$outsourcerDetail).'
						<td>
							<input type="text" id="temps_'.$index.'" class="temps saved" value="'.( ($outsourcerDetail->getTemps()>0) ? $outsourcerDetail->getTemps().'%' : '' ).'" '.$this->determineEventHandler().' />
							<input type="hidden" id="tempsBackup_'.$index.'" value="'.( ($outsourcerDetail->getTemps()>0) ? $outsourcerDetail->getTemps() : '' ).'" />
						</td>
						<td>
							<input type="text" id="begin_'.$index.'" class="date saved" value="'.$dateBegin.'"  onkeydown="resetDate(this.id,event);" '.$this->determineEventHandler(true).' />
							<input type="hidden" id="beginBackup_'.$index.'" value="'.$dateBegin.'" />
						</td>
						<td>
							<input type="text" id="end_'.$index.'" class="date saved" value="'.$EndDate.'" onkeydown="resetDate(this.id,event);" '.$this->determineEventHandler(true).' />
							<input type="hidden" id="endBackup_'.$index.'" value="'.$EndDate.'" />
						</td>
						<td>
							<input type="text" id="motive_'.$index.'" class="motive saved" value="'.$outsourcerDetail->getTerminationReason().'" '.$this->determineEventHandler().' />
							<input type="hidden" id="motiveBackup_'.$index.'" value="'.$outsourcerDetail->getTerminationReason().'" />
						</td>
						<td>
						</td>
					</tr>';
	}
	
	public function __toString(){
		$return='';
		$addQuery="";
		if(!is_null($this->objOutsourceur)){
			$addQuery="WHERE Company='".$this->objOutsourceur->getCompany()."'";
		}
		$dataOutsourcer = $this->objOutsourcersCollection->loadCompleteOutsourcerHistory($addQuery);
		$totalOutsourcer = count($dataOutsourcer);
		$return.='
<div style="width:1250px;text-align:left;">
	'.$this->displayDateFilter().'
	<div class="user">
		<div style="color:#FFFFFF;">
			'.$_SESSION['userName'].'
		</div>
		<br />
		<a href="/restricted/authentication.php">Déconnexion</a></div>
		<br /><br /><br /><br />
		<p class="tableTitle">Stats Production - Outsourcer</p>
		'.$this->displayOperatorList().'
		'.$this->displayProductionStatistic().'<br/>
		<br /><br />
		<p class="tableTitle">Historique Opérateurs</p>
	<div id="tableWrapper" style="text-align:center;width:100%;">
		<table id="operatorHistory" class="history editable">
			'.$this->displayOperatorsHistoryHeader();
		$index = 0;
		if($totalOutsourcer != 0){
			foreach($dataOutsourcer as $id => $outsourcerDetail){
				$return.=$this->displayOperatorsHistoryContent($index,$outsourcerDetail);
				$index++;
			}
		}
		$return.='
		</table>
		<br /><br />
	</div>
	<input type="button" value="Enregistrer" onclick="updateAndSaveOutsourcerHistory();" /><span id="labelinfoNew" style="margin-left:20px;"></span><span id="labelinfoUpdate" style="margin-left:20px;"></span>';
		if($this->profil == "AdminVE"){
			$return.='
		<div style="text-align: left;">
			<a href="#" onclick="createNewOperator();">Ajouter un nouvel opérateur</a>
		</div>';
		}
		$return.='
		<br /><br />
		<input type="hidden" id="totalSavedLine" value="'.$totalOutsourcer.'" />
		<div id="print"></div>
	<script type="text/javascript">
		_canShowCalendar = true;
		'.(($totalOutsourcer == 0)?'createNewOperator();':'').'
	</script>
</div>';
		return $return;	
	}
	/**
	 * For ajax call
	 */
	public function displayBlockHistoryOnly(){
		$return='';
		$addQuery="";
		if(!is_null($this->objOutsourceur)){
			$addQuery="WHERE Company='".$this->objOutsourceur->getCompany()."'";
		}
		$dataOutsourcer = $this->objOutsourcersCollection->loadCompleteOutsourcerHistory($addQuery);
		$totalOutsourcer = count($dataOutsourcer);
		$return.='
		<table id="operatorHistory" class="history editable">
			'.$this->displayOperatorsHistoryHeader();
		$index = 0;
		if($totalOutsourcer != 0){
			foreach($dataOutsourcer as $id => $outsourcerDetail){
				$return.=$this->displayOperatorsHistoryContent($index,$outsourcerDetail);
				$index++;
			}
		}
		$return.='
		</table>';
		return $return;	
	}
}
?>
