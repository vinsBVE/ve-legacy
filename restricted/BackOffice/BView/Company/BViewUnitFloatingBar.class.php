<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitCompanyMiscellaneous.class.php');
include_once Application::getPathBeginning() . '/restricted/string.inc.php';

/**
 * Creates the floating bar buttons in technical and outsourceur interface
 *
 */
class BViewUnitFloatingBar extends BView {

	private $company;

	public function __construct($company){
		parent::__construct();
		$this->includeFiles(__FILE__,true,true);
		$this->company = $company;
	}

	protected function renderBarButton($text,$action,$extended=""){
		if (mb_substr($action, -1, NULL, PROJECT_CHARSET) == ';') {
			 $action = 'onclick="javascript:'.$action.'"';
		}
		else{
			$action = 'href="'.$action.'"';
		}
		return '<a class="blue_button" '.$action.$extended.'>'.$text.'</a>';
	}

	protected function renderBarFlags(){
		$flags = '';
		foreach( Application::getAllLanguage() as $language ){
            $domain = make_url_site($language);
            $url = 'https://' . $domain . $_SERVER["REQUEST_URI"];

            // On modifie ou rajoute le paramètre de langue.
            $url = preg_replace("~(&l=\w+)+|$~", "&l=" . $language, $url, 1);

            $cookieDomain = str_replace("www", "", $domain);
            $flags .= $this->renderFlag($language, ' style="cursor:pointer; margin-top: -4px; margin-left:1px" onclick="location.href=\'' . $url . '\'"');
        }
		return $flags;
	}

	public function getRenderedContent(){
		$helpStyle = array("padding"=>"2px", "margin"=>"1px", "position"=>"relative");
		$helpClass = array('inlineClass');
		// List of available buttons
		$button_empty= '&nbsp;';
		$button_delete= $this->renderBarButton(Translate(1985),"deleteProducts(getCheckedProducts());");
		$button_top= BView::getHelpZoneDivWrapper($this->renderBarButton('TOP',"#top"), $helpClass, 'droiton','infosbarrelientop',$helpStyle);
		$button_last= BView::getHelpZoneDivWrapper($this->renderBarButton('PROD',"#lastProduct"), $helpClass, 'droiton','infosbarrelienprod',$helpStyle);
		$button_flags= $this->renderBarFlags();
		$button_changeGroup= $this->renderBarButton(Translate(1986),"moveToGroup();");
		$nbProd='';
		if( BackOffice::isOutSourcer() ){
			$misc = new BViewUnitCompanyMiscellaneous($this->company);
			$button_clientSite .= $this->renderBarButton('Site Client',"http://".$this->company->getWebSite(),' target="_blank"');
			$button_recup = $misc->getCancelChangesButton();
			$button_access = 'RefFiche '.$this->company->getCompanyID();
			$button_finalSave = $this->renderBarButton(Translate(720),"prior_to_saveCompanyInfo(3);",' style="padding: 0 16px;"');
			$button_info = $this->renderBarButton('INFO',"popup('/restricted/InterfaceHelp.php?procedure=outsourcer',960,800);");
			$assocat_info = 'AssoCat : '.$this->company->getAssoCat();
			//display nb of online & offline products
			$total_products = $this->company->getProductsCount(true);
	    	$online_products = sizeof($this->company->getOnlineProductsID());
	    	$offline_products = $total_products-$online_products;
	    	$nbProd.='<div class="buttonGroup">
	    				Number of products presented<br/>
	       				<span style="color:#008000;" id="nbrOn">'.$online_products.' on </span>';
			if($offline_products > 0){
			  $nbProd.='<span style="color:#FF0000;" id="nbrOff">&nbsp;&nbsp;&nbsp;'.$offline_products.' off</span>';
			}
			$nbProd.='</div>';
			$button_FlushMedia = '';

		}
		else if( BackOffice::isAdmin() ){
			$button_www= $this->renderBarButton('WWW',"/?s=".$this->company->getCompanyID(),' target="_blank"');
			$button_KWS = BView::getHelpZoneDivWrapper($this->renderBarButton('KWS',"#gestion_kws"), $helpClass, 'droiton','infosbarrelienkws',$helpStyle);
			$button_clientSite= $this->renderBarButton('Client',"?s=".$this->company->getCompanyID()."&w=".$this->getPassword(true),' target="_blank"');
			$button_access = $this->renderBarButton('Access: '.$this->company->getCompanyID(),"vbscript: OuvreAccess('".$this->getUser()."','".$this->company->getCompanyID()."');");
			$button_finalSave= $this->renderBarButton(Translate(436),"prior_to_saveCompanyInfo(2);",' style="padding: 1px 32px;"');
			$button_lastUpdate= '<input type="checkbox" id="majDateBox" checked="checked">'.Translate(1671);
			$button_MAJ2010= $this->company->getLastContentUpdateDate(true).'&nbsp;'.'<input type="checkbox" id="maj2010Box"'.$this->getMAJ2010Status().'>MAJ full';
			$MajDateHelpZone = BView::getHelpZoneDivWrapper("$button_lastUpdate $button_MAJ2010", $helpClass, 'droiton','infosbarrecheckmaj',$helpStyle);
			$button_FSMail= $this->renderBarButton('ED + Mail',"prior_to_saveCompanyInfo(0);");
			$button_FSMail = BView::getHelpZoneDivWrapper($button_FSMail, $helpClass, 'droiton','infosbarreboutonedmail',$helpStyle);
			$button_FlushMedia = $this->renderBarButton('Flush Media',"flushMedia(".$this->company->getCompanyID().");");
			$button_FlushMedia = BView::getHelpZoneDivWrapper($button_FlushMedia, $helpClass, 'droiton','infosbarreboutonedflush',$helpStyle);
		}

		//place helpzone
		$button_access = BView::getHelpZoneDivWrapper($button_access, $helpClass, 'droiton','infosbarrelienid',$helpStyle);
		$button_flags = BView::getHelpZoneDivWrapper($button_flags, $helpClass, 'droiton','infosbarreliendrapeau',$helpStyle);
		if( $button_www ){
			$button_www = BView::getHelpZoneDivWrapper($button_www, $helpClass, 'droiton','infosbarrelienwww',$helpStyle);
		}
		$button_clientSite = BView::getHelpZoneDivWrapper($button_clientSite, $helpClass, 'droiton','infosbarrelienclient',$helpStyle);

		$buttonGroups= array(
		 	'links' => array(
				"$button_top$button_last$button_KWS",
				"$button_flags",
			),
			'checkboxAction' => array(
				"$button_info $button_empty",
				"$button_changeGroup $button_delete",
			),

			'clientManagement' => array(
				"$button_access",
				"$button_www $button_clientSite",
			),

			'saveButtons' => array(
				"$MajDateHelpZone $assocat_info",
				"$button_finalSave $button_FSMail $button_FlushMedia",
			),
		);
		$buttons = '';
		foreach( $buttonGroups as $group ) {
			$buttons .= '<div class="buttonGroup">
				'.implode($group,'<br/>').'
				</div>
			';
		}
		return  '
			<div id="floatingBar">
					'.$nbProd.'
				<div class="buttons-container" style="width:1000px;">
					'.$buttons.'
				</div>
				<div id="specialChars">
					' . getSpecialCharactersExtended() . '
				</div>
				<span class="specialCharsButton">
					'.BView::getHelpZoneDivWrapper($this->renderBarButton(Translate(1989),"$('#specialChars').toggle();"), $helpClass, 'droiton','infoscaractspeciaux',$helpStyle).'
				</span>
			</div>
		';
	}

	protected function getMAJ2010Status(){
		if( $this->company->getMAJ2010() ) {
			return ' checked="checked" disabled="disabled"';
		}
		return '';
	}

	public function renderGroupSelection(){
		$html = '';
		$groups = new ItemProductGroupCollection();

        // On récupère la langue courante.
        $lang = WebContextManagerImpl::getLanguage();

		foreach( $groups->getCompanyGroups($this->company->getCompanyID()) as $group ){
            // Par défaut on prend l'anglais.
            $groupName = $group->getNameEn();
            // Mais si la langue courante est disponible, on l'utilise.
            if (method_exists($group, 'getName' . $lang) && NULL !== $group->{'getName' . $lang}()) {
                $groupName = $group->{'getName' . $lang}();
            }

			$html .= '
				<div class="blue_button" onclick="moveToGroup('.$group->getID().');">
					' . $groupName . '
				</div>
			';
		}
		return '
			<div style="width:370px;" class="groupSelection">
				<div style="text-align: left;">
					'.Translate(1988).':
				</div>
				'.$html.'
			</div>
		';
	}

}
?>
