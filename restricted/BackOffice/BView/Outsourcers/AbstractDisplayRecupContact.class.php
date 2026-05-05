<?php
include_once(Application::getPathBeginning()."/scripts/Country.fun.php");
include_once(Application::getPathBeginning()."/scripts/Translator.php");
include_once(Application::getPathBeginning()."/restricted/lib/LibDate.class.php");

abstract class AbstractDisplayRecupContact{

	protected $language;
	protected $userName;
	protected $profil;
	protected $tabLanguages = array('De','En','Es','Fr','It');
	protected $languagesString = array ('Allemand','Anglais','Espagnol','Français','Italien');
	protected $outsourcerSpokenLanguages;
	protected $AnnouncerCollection=null;
	protected $OutSourceur=null;

	public function __construct($language,$AnnouncerCollection,$OutSourceur){
		$this->AnnouncerCollection = $AnnouncerCollection;
		$this->OutSourceur = $OutSourceur;
		$this->language = $language;
		$this->userName = $_SESSION['userName'];
		$this->profil = $_SESSION['LDAPGroup'];
		if(is_object($this->OutSourceur) && ($this->profil=='supervisors' || $this->profil=='operators')){
			$this->outsourcerSpokenLanguages=$this->OutSourceur->getSpokenLanguages();
		}
		else{
			$this->outsourcerSpokenLanguages=array ('Fr','En','Es','De','It');
		}
		Application::getPage()->getCSM()->registerScriptFile('/scripts/win_utils.js');
		Application::getPage()->getCSM()->registerScriptFile('/restricted/positionFixed.js');
		Application::getPage()->getCSM()->registerScriptFile('/restricted/js/AbstractDisplayRecupContact.js');
		Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
		Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/ui/jquery.ui.js');
		Application::getPage()->getCSM()->registerCssFile('/restricted/css/AbstractDisplayRecupContact.css');
		Application::getPage()->getCSM()->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.all.css');
		Application::getPage()->getCSM()->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.theme.css');
		Application::getPage()->getCSM()->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.core.css');
		Application::getPage()->getCSM()->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.datepicker.css');
	}

	public function getProfil(){
		return $this->profil;
	}

	abstract protected function getStatusOptions($companyID,$status);
	abstract protected function getHiddenParameters($annonceurDetail,$indicatifTel);

	protected function remainOptionSelected($option,$dataCompared = false){
		if(!$dataCompared){
			if($option == $this->language){
				return ' selected="selected"';
			}
		}
		else{
			if($option == $dataCompared){
				return ' selected="selected"';
			}
		}
	}

	private function displayLanguageFilter(){
		$html = '
					<div class="filterTitle">
						Choisir une langue pour<br/>cette session de travail :<br/>
						<select id="filterLanguage" onchange="filterDataByLanguage(this.value)">';
		foreach( $this->outsourcerSpokenLanguages as $language){
			$index = array_search($language,$this->tabLanguages);
			$text = $this->languagesString[$index];
			$html .= '
							<option value="'.$language.'"'.$this->remainOptionSelected($language).'>'.$text.'</option>';
		}
		$html .= '
						</select>
						<form name="WorkshopLanguage" action="" method="post">
							<input type="hidden" id="language" name="language" value="" />
						</form>
					</div>';
		return $html;
	}

	private function displayInterfaceTitle($interfaceName){
		return '
					<div class="interfaceTitle">
						'.$interfaceName.' - ' . Application::getSiteLabel() . '
					</div>';
	}

	private function displayUserLogout(){
		return '
					<div class="user">
						<div style="color:#FFFFFF;">
							'.$this->userName.'
						</div>
						<br />
						<a href="/restricted/authentication.php" onclick="unlockAllLines(this.href,\''.$_SESSION['LDAPUser'].'\');return false;">Déconnexion</a>
					</div>';
	}

	public function displayInterfaceHeader($interfaceName){
		return '
		<table id="interfaceHead" class="tabWidth">
			<tr>
				<td style="width:350px;" valign="top">
					'.$this->displayLanguageFilter().'
				</td>
				<td>
					'.$this->displayInterfaceTitle($interfaceName).'
				</td>
				<td>
					'.$this->displayUserLogout().'
				</td>
			</tr>
		</table>';
	}

	public function displayMobileTableHeader(){
		$htmlMobileTable = '
		<div id="mobileHeader" style="width:100%">
			<table class="tabWidth header">
				<tr>
					<td style="width:58px;">Sélection</td>
					<td style="width:100px;#width:106px;">Zone</td>
					<td style="width:232px;">Société</td>
					<td style="width:372px;">Contact</td>
					<td style="width:440px;">Statut</td>
					<td style="width:91px;">Action</td>
				</tr>
			</table>
		</div>
		<br style="clear:all;"/>';

		return $htmlMobileTable;
	}

	private function getFontStyle($timeZone, & $localTime){
		$localTime = LibDate::getLocalTime($timeZone);
		if(preg_match("/^([0-9]+)h([0-9]+)/",$localTime,$match)){
			$fontStyle = '';
			if( $match[1] < 9 || $match[1] > 17){
				$fontStyle = ' style="color: red;"';
			}
		}
		return $fontStyle;
	}

	public function getCivilityOptions($language,$civility=false){
		$html = '';
		if($language != 'Es'){
			foreach (array(320,256) as $idDico){
				$translation = Translate($idDico,$language);
				$html .= '
								<option value="'.$translation.'"'.($civility ? $this->remainOptionSelected($translation,$civility) : '').'>'.$translation.'</option>';
			}
		}
		if($language == 'Es'){
			$html .= '
							<option value="Sr."'.($civility ? $this->remainOptionSelected("Sr.",$civility) : '').'>Sr.</option>
    						<option value="Sra."'.($civility ? $this->remainOptionSelected("Sra.",$civility) : '').'>Sra.</option>';
		}
		return $html;
	}

	private function getLanguageOptions($lang){
		$html = '';
		foreach($this->tabLanguages as $language){
			$remainSelected = '';
			if($language == $lang){
				$remainSelected = ' selected="selected"';
			}
			$html .= '
    						<option value="'.$language.'"'.$remainSelected.'>'.$language.'</option>';
		}
		return $html;
	}

	private function getActionButtons($companyID){
		switch($this->profil){
			case 'operators'	:
				return '
					<input type="button" id="Enregistrer_'.$companyID.'" value="Enregistrer" class="button" onclick="saveRecupContactLine(\''.$companyID.'\');" disabled="disabled"/>';
				break;
			case 'supervisors' or 'AdminVE'	:
				return '
					<input type="button" id="Valider_'.$companyID.'" value="Valider" class="button validQualif" onclick="validateRecupContactLine(\''.$companyID.'\');" disabled="disabled"/>
					<input type="button" id="Annuler_'.$companyID.'" value="Annuler" class="button annulQualif" onclick="cancelUpdatedInformation(\''.$companyID.'\');" disabled="disabled"/>';
				break;
			default	:
				break;
		}
	}

	protected function getBackupLine($annonceurDetail){
		$backupData['TelephoneStandard'] = str_replace($annonceurDetail->getIndicatifTel()." ","",$annonceurDetail->getPhone());
		$backupData['EmailGeneral'] = $annonceurDetail->getEmail();
		$backupData['MrMme4'] = $annonceurDetail->getMainContactGender();
		$backupData['Language'] = $annonceurDetail->getLanguage();
		$backupData['Prenom4'] = $annonceurDetail->getMainContactFirstName();
		$backupData['Nom4'] = $annonceurDetail->getMainContactLastName();
		$backupData['Fontion4'] = $annonceurDetail->getMainContactPosition();
		$backupData['Telephone4'] = $annonceurDetail->getMainContactPhone();
		$backupData['Email'] = $annonceurDetail->getMainContactEmail();
		$backupData['Remark'] = $annonceurDetail->getRemark();
		foreach($backupData as $index => $data){
			if(!isset($data)){
				$backupData[$index] = "";
			}
		}
		if (mb_strlen($annonceurDetail->getOldContactDetail(), PROJECT_CHARSET) == 0) {
			return array(urlencode(serialize($backupData)),true);
		}
		else{
			return array($annonceurDetail->getOldContactDetail(),false);
		}
	}

	/**
	 *
	 * @param $annonceurDetail ItemAnnouncer
	 * NewContactDetail should have
	 * MrMme4, Prenom4, Nom4, Fonction4, Telephone4, Email
	 * @return unknown_type
	 */
	public function getNewContact($annonceurDetail){
		return(unserialize(strip_tags($annonceurDetail->getNewContactDetail())));
	}

	public function displayContactDetail($annonceurDetail){
		//issue 2908
		$contact['MrMme4'] = $annonceurDetail->getMainContactGender();
		$contact['Prenom4'] = stripslashes($annonceurDetail->getMainContactFirstName());
		$contact['Nom4'] = stripslashes($annonceurDetail->getMainContactLastName());
		$contact['Telephone4'] = $annonceurDetail->getMainContactPhone();
		$contact['Email'] = $annonceurDetail->getMainContactEmail();
		$contact['Fontion4'] = htmlspecialchars($annonceurDetail->getMainContactPosition(), ENT_QUOTES, PROJECT_CHARSET);

		if($annonceurDetail->getStatus()=='NewContact'){
			$contact = $this->getNewContact($annonceurDetail);
		}

		$companyID = $annonceurDetail->getAnnouncerID();
		$fontstyle =
		$html = '
			<tr id="tr_'.$companyID.'" '.(($annonceurDetail->getLockStatus()!=0)?'disabled="disabled"':'').'>
				<td class="fix selection">
					<input type="checkbox" '.(($annonceurDetail->getLockStatus()!=0)?'disabled="disabled"':'').' value="" id="selectLine_'.$companyID.'" onchange="processLine(this,\''.$companyID.'\',\''.$_SESSION['LDAPUser'].'\');return false;" onclick="changefocus();" class="checkQualif"/>
				</td>
				<td class="fix zone">
					<span>
						'.getFullCountryName((int)($annonceurDetail->getCountryID()),"Fr").'
					</span>
					<br />
					<span'.$this->getFontStyle($annonceurDetail->getTrueTimeZone(),$localTime).'>
						'.$localTime.'
					</span>
				</td>
				<td class="editable company">
					<div>
						<a href="http://'.$annonceurDetail->getWebSite().'" target="_blank">'.htmlspecialchars($annonceurDetail->getCompanyName(),ENT_QUOTES, PROJECT_CHARSET).'</a>
						<br />
						<span>
							Tél: + '.$annonceurDetail->getIndicatifTel().'
							<input type="hidden" id="IndicatifTel_'.$companyID.'" value="'.$annonceurDetail->getIndicatifTel().'" disabled="disabled"/>
						</span>
						<input type="text" id="companyTel_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeC" value="'.str_replace($annonceurDetail->getIndicatifTel()." ","",$annonceurDetail->getPhone()).'" disabled="disabled"/>
						<br />
						<span>Email: </span>
						<input type="text" id="companyEmail_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeD" value="'.$annonceurDetail->getEmail().'" disabled="disabled"/>
					</div>
				</td>
				<td class="editable contact">
					<div style="width:135px;margin-left: 10px;">
						<div id="div_civility_'.$companyID.'">
							<select id="civility_'.$companyID.'" disabled="disabled">
								'.$this->getCivilityOptions($annonceurDetail->getLanguage(),$contact['MrMme4'] ).'
							</select>
						</div>
						<select id="contactLanguage_'.$companyID.'" onchange="changeCivility(this.value,\''.$companyID.'\')" disabled="disabled">
							'.$this->getLanguageOptions($annonceurDetail->getLanguage()).'
						</select>
						<br />
						<span>
							Prénom:
						</span>
						<input type="text" id="firstName_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeA" value="'.$contact['Prenom4'].'" disabled="disabled"/>
						<br />
						<span>
							Nom:
						</span>
						<input type="text" id="name_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeB" value="'.$contact['Nom4'].'" disabled="disabled"/>
					</div>
					<div style="width:195px;">
						<span>
							Titre:
						</span>
						<input type="text" id="position_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeD" value="'.$contact['Fontion4'].'" disabled="disabled"/>
						<br />
						<span>
							Tél:
						</span>
						<input type="text" id="personalTel_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeE" value="'.$contact['Telephone4'].'" disabled="disabled"/>
						<br />
						<span>
							Email:
						</span>
						<input type="text" id="personalEmail_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" class="userInput typeD" value="'.$contact['Email'].'" disabled="disabled"/>
					</div>
				</td>
				<td class="editable status">
					<div class="statusTime">
						'.$this->getStatusOptions($companyID,$annonceurDetail->getStatus()).'
						<br />';
		if($this->profil!='operators'){
			$html .= '
						<span>
							'.$annonceurDetail->getOutsourcer().'
						</span>';
		}
		$backup=$this->getBackupLine($annonceurDetail);
		$backupToSave=$backup[0];
		//print_r($backupToSave);
		$decodeBackUpToSave = unserialize(urldecode($backupToSave));
		if($decodeBackUpToSave)
			$displayBackupDatas=implode(", ",$decodeBackUpToSave);
		else
			$displayBackupDatas = $backupToSave;
		$save=$backup[1];
		$displayable='';
		if(($this->profil!='operators')){
			$displayable='
						<div style="overflow-y:auto;">
							<div style="display:block;overflow-y:auto;">
								<span>Ancien Contact: </span>
								<span id="DisplaybackUp_'.$companyID.'">'.$displayBackupDatas.'</span>
							</div>
						</div>';
		}
		$html .= '
					</div>
					<div class="remark">
						<div class="label" style="width:100%">Remarque: </div>
						<textarea style="width:268px;height:26px;" class="userInput" id="remark_'.$companyID.'" onfocus="getFocus(this);" onblur="loseFocus(this);" disabled="disabled">'.htmlspecialchars($annonceurDetail->getRemark(),ENT_QUOTES, PROJECT_CHARSET).'</textarea>
						<br />
						'.$displayable.'
						<span id="backUp_'.$companyID.'" style="display:none;">'.$backupToSave.'</span>
						<input type="hidden" id="saveBackUp_'.$companyID.'" value="'.( $save ? '1' : '0' ).'" />
					</div>
				</td>
				<td class="fix action">
					'.$this->getHiddenParameters($annonceurDetail,$annonceurDetail->getIndicatifTel()).'
					'.$this->getActionButtons($companyID).'
				</td>
			</tr>';
		return $html;
	}
	/**
	 * Display a simple list of locked company
	 */
	static public function DisplayLockedLineList($res){
		$html = '
<table id="lockedLineList" style="width:400px;border-collapse: collapse;text-align:center;">
	<tr style="background-color: #A9A9A9;height: 30px;">
		<td style="width: 300px;border: 1px solid #808080;font-weight: bold;">Société</td>
					<td style="width: 100px;border: 1px solid #808080;font-weight: bold;">Action</td>
	</tr>';
		while($row = mysql_fetch_assoc($res)){
			$html .='
	<tr id="lock_'.$row['RefFiche'].'" style="background-color: #DCDCDC;">
		<td style="width: 300px;border: 1px solid #808080;">' . $row['NomSociete'] . '</td>
		<td style="width: 100px;border: 1px solid #808080;"><input type="button" value="Unlock" onclick="unlockLine(\''.$row['RefFiche'].'\')" /></td>
	</tr>';
		}
	$html .= '
</table>';
		return $html;
	}
}
?>
