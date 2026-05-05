<?php
/**
* Bandeau placé en haut des interfaces restricted et private, permet d'ajouter une couche supplémentaire de documentation
*
* html header used to add important information on the restricted and private interfaces
*
*/
class BackOfficeInterface{

	public $ID = false;
	public $script = false;
	public $parametre = false;
	public $title = false;
	public $description = false;
	public $useFrequency = false;
	public $manager = false;
	public $users = false;
	public $creationDate = false;
	public $updateDate = false;

	private $BOI_columns = array('ID', 'script', 'parametre', 'title', 'description', 'manager', 'users', 'useFrequency', 'creationDate', 'updateDate');

	private $BOI_useFrequencyValues = array('Daily'		=>'Quotidien',
											'Weekly'	=>'Hebdomadaire',
											'Monthly'	=>'Mensuel',
											'Quarter'	=>'Trimestriel',
											'Annual'	=>'Annuel');

	private $ajaxSavingScript = '/scripts/BackOfficeInterfaceEditable.php';
	private $initialized = false;
	private $objGlob = false;
	private $minHeight = 23; //pixel
	private $maxHeight = 350;//pixel

	private $devText = ''; // infos affichées en context de dev CONTEXT = dev
	/*
	* constructeur de la classe
	* @param string script: chemin du script associé à l'objet
	* @param string droit: parametres servant à la différencation de la doc. (ie. la FicheSociete n'est pas la même en $droit="ON" qu'en droit="stag")
	*/
	public function BackOfficeInterface($script, $parametre){
		global $__GLOB__;
		$this->objGlob = &$__GLOB__;
		$this->script = $script;
		$this->parametre = mb_strtolower($parametre, PROJECT_CHARSET);
		if($this->isVisible())	$this->load();

	}

	/*
	* "initFromBDD()" de la classe: interroge la table BackOfficeInformation pour avoir les données concernant l'interface et
	* appele les méthodes loadUsers et loadProfiles pour charger respectivement les données de AssoBOSignatureVE et AssoBOProfileVE
	*/
	public function load(){
		$txtError = false;
		if (mb_strlen($this->script, PROJECT_CHARSET)){
			$req = "	SELECT ID, title, description, manager, users, useFrequency, creationDate, updateDate
						FROM BackOfficeInformation
						WHERE script = '".$this->script."'
						  AND parametre = '".$this->parametre."';";
			$res = mysql_load_balanced_query($req);
			$nb = mysql_num_rows($res);
			if($nb){
				if($nb==1){
					$lig = mysql_fetch_assoc($res);
					$this->initialized = true;
					$this->ID = $lig['ID'];
					$this->title = $lig['title'];
					$this->description = $lig['description'];
					$this->manager = $lig['manager'];
					$this->users = $lig['users'];
					$this->useFrequency = $lig['useFrequency'];
					$this->creationDate = $lig['creationDate'];
					$this->updateDate = $lig['updateDate'];
				}
				else{
					$txtError = "Probleme d'intégrité de la base: le champs script de la table BackOfficeInformation doit etre unique";
				}
			}
			else{
				$this->initialized = false;

			}
		}
		else{
			$txtError = "Probleme a l'initialisation de l'objet BackOfficeInformation: le chemin de script donné est vide";
		}
		if($txtError) throw new Exception($txtError);
		return $this->initialized;
	}

	/*
	* enregistre les données contenues dans le tableau passé en parametre, en utilisant la tablea adéquat
	*/
	public function saveData($dataToSave){
		if(!$this->initialized){
			$req = "INSERT INTO BackOfficeInformation(`script`, `parametre`, `creationDate`)
					VALUES('".$this->script."', '".$this->parametre."', NOW())";
			mysql_load_balanced_query($req);
			$this->load();
		}
		//à priori on a qu'un passage car on actualise champs par champs avec le plugin editable
		reset($dataToSave);
		while(list($k, $v) = each($dataToSave)){
			//si on sauve un champs de la table BackOfficeInformation
			if(in_array($k, $this->BOI_columns)){
				//on met à jour ce champs
				$req = "UPDATE BackOfficeInformation
						SET `".$k."` = '".$v."'
						WHERE script = '".$this->script."' AND parametre = '".$this->parametre."';";
				mysql_load_balanced_query($req);
			}
		}
		$this->load();
	}

	/*
	* charge les différents scripts et styles dans le client script manager de l'objet global
	*/
	public function loadHeader(){

		// Temporary patch to use different jquery files on front and backoffice
		$patchJQueryBackOffice= '';

		$this->objGlob->getCSM()->registerStyle('BackOfficeInterface::loadHeader.css', '#menuInterface{ height:'.$this->minHeight.'px; }');
		$this->objGlob->getCSM()->registerCSSFile('/scripts/traitement_global/BackOfficeInterface.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.core.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.tabs.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.theme.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.dialog.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.slider.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.resizable.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.accordion.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.datepicker.css');
		$this->objGlob->getCSM()->registerCSSFile('/lib/jquery/themes/backoffice/ui.progressbar.css');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/jquery'.$patchJQueryBackOffice.'.ui.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.tabs'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.core'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.dialog'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.sortable'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.resizable'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/ui'.$patchJQueryBackOffice.'/ui.datepicker'.$patchJQueryBackOffice.'.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
		$this->objGlob->getCSM()->registerScriptFile('/lib/jquery/plugins/jquery.jeditable.js');

		//préparation des données
		$tmp = array();
		foreach($this->BOI_useFrequencyValues as $k=>$v) $tmp[]="'$k':'$v'";
		$dataFrequency = "{".implode(', ', $tmp)."}";

		$params = 'action=editionDesChamps&script='.$this->script.'&parametre='.$this->parametre;
		$js = '
		function addZero(v){ return ((v<10) ? "0" : "") + v; }

		$(
			function () {

				var helpDisabledMsg = "Cette interface ne comporte pas les options d\'affichage de l\'aide\n(veuillez vérifier les droits: certaines interface en mode client n\'ont pas ces fonctionnalitées)";

				// hellZone managment
				$("#bullesBandeau")
					.toggle(
						function(){
							if(typeof HeadGlobalJsVar_useNewHelpzone =="undefined" || !HeadGlobalJsVar_useNewHelpzone){
								if(typeof afficherBulles!="undefined") afficherBulles();
									else alert(helpDisabledMsg);
							}else{
								if(!helpshow)
									$(\'.helpzone_show\').showhelpzone()
							}
						},
						function(){
							if(typeof HeadGlobalJsVar_useNewHelpzone=="undefined" || !HeadGlobalJsVar_useNewHelpzone){
								if(typeof cacherBulles!="undefined") cacherBulles();
								else alert(helpDisabledMsg);
							}else{
								$(\'.helpzone_show\').showhelpzone({destroy:true})
							}
						}
					)
					.css("cursor", "pointer");

				// le toggle "+d\'info" pour agrandir/diminuer le bandeau de titre
				$("#toggleInterface")
					.toggle(
						function(){
							$("#cacheQuandReduit").css("display", "block");
							$("#menuInterface").css("height", "'.$this->maxHeight.'px");
							$("#toggleInterface").html("- réduire");
						},
						function(){
							$("#cacheQuandReduit").css("display", "none");
							$("#menuInterface").css("height", "'.$this->minHeight.'px");
							$("#toggleInterface").html("+ d\'infos");
						}
					);

				// les champs éditable (on a pas une seule classe éditable, car dans ce cas, tous les champs de la même classe s\'éditent d\'un coup)
				$("#title")
					.editable(
						"'.$this->ajaxSavingScript.'?'.$params.'",
						{	type : "text",
							indicator : "Enregistrement en cours...",
							tooltip : "Cliquer pour modifier le titre de l\'interface...",
							submit : "OK",
							cssclass : "styleTextEditable"
						}
					);
				$("#description")
					.editable(
						"'.$this->ajaxSavingScript.'?'.$params.'",
						{	type : "textarea",
							indicator : "Enregistrement en cours...",
							tooltip : "Cliquer pour modifier la description de l\'interface...",
							submit : "OK",
							cssclass : "styleTextEditable",
							rows : "18",
							callback : 	function(value, settings) {
											var html = value.replace(/\n/g, "<br />");
											$("#description").html(html);
										},
							data: 	function(value, settings) {
										var retval = value.replace(/<br[\s\/]?>/gi, "\n");
										return retval;
									}

						}
					);
				$("#manager")
					.editable(
						"'.$this->ajaxSavingScript.'?'.$params.'",
						{	indicator : "Enregistrement en cours...",
							type : "text",
							submit : "OK",
							tooltip : "Cliquer ici pour éditer...",
							cssclass : "styleTextEditable",
							width : 200,
							height : 20
						}
					);
				$("#users")
					.editable(
						"'.$this->ajaxSavingScript.'?'.$params.'",
						{	indicator : "Enregistrement en cours...",
							type : "text",
							submit : "OK",
							tooltip : "Cliquer ici pour éditer...",
							cssclass : "styleTextEditable",
							width : 200,
							height : 20
						}
					);

				$("#useFrequency")
					.editable(
						"'.$this->ajaxSavingScript.'?'.$params.'",
						{	data : "'.$dataFrequency.'",
							indicator : "Enregistrement en cours...",
							type : "select",
							submit : "OK",
							cssclass : "styleTextEditable"
						}
					);

			}
		)


		function setDatePickerFor(elemId){
			$("#"+elemId+"Picker")
				.datepicker(
					{
						monthNames : ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Decembre"],
						monthNamesShort : ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Decembre"],
						dayNames : ["Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi", "Dimanche" ],
						dayNamesShort : ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim" ],
						dayNamesMin : ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim" ],
						onSelect : 	function(txt, inst){
										$("#"+elemId+"Picker").hide();
										var html = 	$.ajax(
														{
															url: "'.$this->ajaxSavingScript.'?'.$params.'&id="+elemId+"&value="+txt,
															async: false
														}
													).responseText;
										$("#"+elemId+"").html(html);
									},
						altFormat : "yy-mm-dd",
						dateFormat : "yy-mm-dd"
					}
				)
		}
		';
		$this->objGlob->getCSM()->registerStartEval('BackOfficeInterface::loadHeader.js', $js);
	}

	public function selectGoodDoctype(){
		$html='<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">';
		$xhtml='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">';
		if(($this->script=='/restricted/OutsourcersContactQualification.php')
			|| ($this->script=='/restricted/OutsourcersContactVerification.php')
			|| ($this->script=='/restricted/OutsourcerStatistic.php')){
				return $xhtml;
		}
		else{
			return $html;
		}
	}

	public function __toString(){
	    if( !$this->initialized || ( '/restricted/PDFList.php' == $this->script )  || ( '/restricted/FicheSociete.php' == $this->script && ( stripos($this->parametre, 'commercial') || stripos($this->parametre, 'stag') ) ) ) return '';
		$texteSupplementaire = ''; //$this->getDevText();
		return '
		<div id="menuInterface">
			<div style="vertical-align:bottom;">
				<div id="title" style="float:left">'.$this->getTitle().'</div>
				<div id="toggleInterface" style="float:left; margin-left:20px; 	cursor:pointer;"  class="discretText">+ d\'infos</div>
				<div 	style="float:left; margin-left:20px; cursor:pointer; padding-left:20px; border-left:1px solid #7D84B9;"
						class="discretText"
						onclick="document.location=\'/private/admin_index.php\';">
					Revenir à l\'acceuil
				</div>
				<div id="boutonsInterface" style="float:right">
					<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/help.jpg" alt="iOnOff" id="bullesBandeau"/>
					<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/wiki_pop.jpg" alt="wikiPop" id="wikiBandeau"/>
				</div>
				<div style="clear:both"></div>
			</div>

			<div id="cacheQuandReduit" style="display:none; margin-top:5px;">

				'.$texteSupplementaire.'

				<div id="description" style="float:left">'.str_replace("\n", "<br />", $this->getDescription()).'</div>

				<div id="infosInterface" style="float:right">
					Responsable :
					<span id="manager" class="spanModifiable">'.$this->getManager().'</span><br />
					Utilisateurs :
					<span id="users" class="spanModifiable">'.$this->getUsers().'</span><br />
					Fréquence d\'utilisations :
					<span id="useFrequency" class="spanModifiable">'.$this->getUseFrequency().'</span><br />
					Date de création :
					<span id="creationDate" class="spanModifiable">'.$this->getCreationDate().'</span><br />
					<div id="creationDatePicker" style="display:none; margin:0px; width:10px;"></div>
					Date de mise à jour :
					<span id="updateDate" class="spanModifiable">'.$this->getUpdateDate().'</span><br />
					<div id="updateDatePicker" style="display:none; margin:0px; width:10px"></div>
				</div>
				<div style="clear:both"></div>
			</div>

		</div>
		<div id="sepMenuInterface" style="padding-top:'.$this->getMinHeight().'px;margin:10px;">&nbsp;</div>
		';
	}
	/*				<div id="description" style="float:left">'.str_replace("\n", "<br />", $this->getDescription()).'</div>
*/
	public function getMinHeight(){ return $this->minHeight; }
	public function getMaxHeight(){ return $this->maxHeight; }
	public function getTitle(){ return $this->title;}
	public function getDescription(){ return $this->description;}
	public function getUseFrequency(){ return $this->useFrequency ? $this->BOI_useFrequencyValues[$this->useFrequency] : false;}
	public function getManager(){ return $this->manager;}
	public function getUsers(){ return $this->users;}
	public function getCreationDate(){
		return ($this->creationDate ? mb_substr($this->creationDate, 0, 10, PROJECT_CHARSET) : 'AAAA-MM-JJ');;
	}
	public function getUpdateDate(){
		return ($this->updateDate ? mb_substr($this->updateDate, 0, 10, PROJECT_CHARSET) : 'AAAA-MM-JJ');;

	}

	private function isVisible(){
		$return = true;
		if(		($this->script=='/restricted/FicheSociete.php' && $this->parametre=='droit=')
			||	($this->script=='/restricted/PDFList.php' && $this->parametre=='droit=')
			||  ($this->script=='/restricted/productBackOffice.php' && $this->parametre=='droit=')
			|| ($this->script=='/restricted/OutsourcersContactQualification.php')
			|| ($this->script=='/restricted/OutsourcersContactVerification.php')
			|| ($this->script=='/restricted/OutsourcerStatistic.php')
		){
			$return = false;
		}
		return $return;
	}

	public function hasHTMLOutput(){
		return TRUE;
	}

	public static function determineParam($script, $array){

		$return = false;
		$script = str_replace(array('/r/', '/p/') , array('/restricted/', '/private/'), $script);
		switch($script){
			case '/restricted/PDFList.php' :
			case '/restricted/FicheSociete.php' :
			case '/restricted/productBackOffice.php' :
		}
		return $return;
	}

	private function getDevText(){
		$return = '';
		if (mb_strtoupper($this->objGlob->CONTEXT(), PROJECT_CHARSET) == 'DEV') {
			$return = '
			<span class="discretText">
				<b>Informations visibles en context de developpement uniquement:</b><br />
				script = "'.$this->script.'"<br />
				parametre = "'.$this->parametre.'"<br />
			</span>';
		}
		return $return;
	}

}
//BackOfficeInterface::main();
?>
