<?php
BackOffice::includeBFile('BView/BView.class.php');
include_once(Application::getPathBeginning().'/private/statutcom.func.php');
include_once(Application::getPathBeginning().'/private/statutcom.inc.php');
include_once(Application::getPathBeginning().'/scripts/See.inc.php');
include_once(Application::getPathBeginning().'/restricted/BackOffice/BPage/BPage.class.php');

class BViewUnitBackOfficeMenu extends BView {
	protected $company;

	public function __construct($company) {
		parent::__construct();
		$this->includeFiles(__FILE__,false,true);
		$this->ID = get_class($this);
		$this->company = $company;
		$this->init();
		global $s, $w, $droit;
		$this->csm->registerStartEval('restricte_header', '
			function open_societe(s){
				var societe_win = window.open("/?f=1&s="+s+"&l='.Application::getLanguage().'", "societe");
				societe_win.focus();
			}
			function go_to_page(new_page){
                document.location="/restricted/"+new_page+".php?s='.$s.'&w='.(($w=='presslink')?$w2ai:$w).((isset($droit)&&($droit!=""))?'&droit='.$droit:'').'";
			}
		');
		//Alert  when there is client modification
		if( BackOffice::isCommercial() || BackOffice::isOutSourcer() ){
			$this->csm->registerStartEval('BViewUnitBackOfficeMenu.testclick','
				function testClic(){
					alert("Des modifications ont été entamées. Veuillez faire valider ces modifications pour débloquer la fiche");
				}
			');
		}
	}

	protected function init() {
		// initialization
		$this->TABLE_PUB = Application::getRequestParameterValue('TABLE_PUB');
		$this->page_id = "FicheSociete";
		$this->statutCom = $this->company->getStatus();
		$this->NomSociete = $this->company->getName();
	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function getRenderedContent() {
		$html = '<div id="bomenu">';
		$html.= '
	            <!-- getHtml_MenuInterfaces() -->
				<table class="infozoneClient" style="width:635px;">
					<tr>
						<td style="line-height:16px;text-align:justify;">
							'.Translate(2337,Application::getLanguage()).'
						</td>
					</tr>
				</table>
				<!-- /getHtml_MenuInterfaces() -->'
				.$this->getHtml_Manufacturer()
				.$this->getHtml_cadreAlerteClient()
			    .$this->getHtmlModificationStatus()
				.$this->getHtml_TitreListe()
				.'</div>';
		return $html;
	}

	/**
		 1- Gestion des produits
		 2- Gestion des catalogues
		 3- Gestion des communiqués
		 4- Gestion des salons
		 5- Gestion des demandes
		 6- Gestion des bannières
		 7- Statistiques
	*/
	public function getHtml_Menu(){
		global $s, $w, $droit;
		$l =Application::getLanguage();
		$page_id = $this->page_id;
		$SITE_FGCOLOR =  Application::getSiteFgColor();
		$SITE_LABEL = Application::getSiteLabel();
		$SITE_ID = Application::getSiteId();
		//initialisations diverses:
		//menu
		$PAGE_ID_TO_DICO = BPage::getItemMenu($this->TABLE_PUB);

		$html='
			<table style="width:750px;border:0px" cellspacing="0" cellpadding="15">
				<tr>
    				<td style="width:160px;">
        				<table cellspacing="0" cellpadding="0" style="border:0px;">
        					<tr>
        						<td>
            						<a href="/" target="_blank">
            							'.$this->renderImage('2ai/logo.gif').'
            						</a>
        						</td>
        					</tr>
        					<tr>
        						<td>
								'
								.SeeThisIn($l,$s,$w,$page_id,"1px solid #FFFFFF",$droit,"&amp;TABLE_PUB=".$this->TABLE_PUB).
								'
								</td>
							</tr>
        				</table>
					</td>
					<td align="center">
						<table cellpadding="0" cellspacing="1" style="border:0px;font-family:arial;font-size:13px;color:#FFFFFF;">
			';

		$html .= BPage::getHTMLMenu($page_id, $this->TABLE_PUB);
				$html.='
						</table>
							<!-- fin menu restricted -->
    			</td>
    			<td width="10">
        			<!-- logo societe -->
        			<table cellspacing="0" cellpadding="0" style="background-color:#FFFFFF;border:0px;">
        			<tr>
						<td>'.$this->renderImage('2ai/arond-4.gif',' style="width:7px;height:7px"').'</td>
						<td></td>
						<td>'.$this->renderImage('2ai/arond-1.gif',' style="width:7px;height:7px"').'</td>
					</tr>
        			<tr>
						<td></td>
						<td>
							<table style="border:0px" cellspacing="0" cellpadding="7">
								<tr>
									<td>
										<a href="javascript:open_societe(\''.$s.'\');">
											'.$this->renderImage('logo-p/L'.$s.'.gif').'
										</a>
									</td>
								</tr>
							</table>
						</td>
						<td></td>
					</tr>
        			<tr>
						<td>'.$this->renderImage('2ai/arond-3.gif',' style="width:7px;height:7px"').'</td>
						<td></td>
						<td>'.$this->renderImage('2ai/arond-2.gif',' style="width:7px;height:7px"').'</td>
					</tr>
        			</table>
        			<!-- fin logo societe -->
    			</td>
		</tr>
	</table>
	<br /><br />
	<div style="font-size:16px; font-weight:bold; color:#FFFFFF;">
	'.Translate($PAGE_ID_TO_DICO[$page_id]).'
	</div>
	<br />
	';

		return $html;
	}

	public function getHtml_Manufacturer(){

		$html = '';
		if (0 <> $this->company->getExclusMAJAutomatique() && !BackOffice::isClient()){
			$html =  '
				<div style="width:81%;background-color:#E20001;padding:5px 5px;">
        				<p style="text-align:center;color:#FFFFFF;font-weight: bold;">'.Translate(2559,$this->l).'</p>
				</div>
				<br />
			';
		}
		if($this->company->getJobType()=="Fabricant/Revendeur") {
			if(BackOffice::isClient()){
				$html .= '
					<div style="width:81%;">
        				<p style="text-align:justify;color:#FFFFFF;font-weight: bold;">
							'.Translate(1755,Application::getLanguage()).'
						</p>
					</div>
					<br />
					';
			}else{
				$html .='
					<div style="width:81%;background-color:#E20001;padding:5px 5px;">
        				<p style="text-align:center;color:#FFFFFF;font-weight: bold;">'.Translate(1756,$this->l).'</p>
					</div>
					<br />
					';
			}
		}

		return $html;
	}

	/**
	 * Affiche un message d'alerte indiquant au client qu'il a fait des modifs qui ne sont pas encore validées par di
	 */
	public function getHtml_cadreAlerteClient(){
		$modifiedByUser = $this->company->isModificationByUser();
		if (BackOffice::isClient() && $modifiedByUser!== -1 && $modifiedByUser){
			$display = "";
		}
		else{
			$display = "display:none;";

		}
		return '
            <!-- getHtml_cadreAlerteClient() -->
            <div id="await_validate" style="'.$display.'">
            	<table style="width:50%;border:2px white solid;">
                	<tr>
                    	<td style="text-align:center;color:#FFFFFF;">'.Translate(763,Application::getLanguage()).'</td>
                	</tr>
            	</table>
            	<br/>
            </div>
            <!-- /getHtml_cadreAlerteClient() -->';

	}

    /**
     * Returns the html code displayed through alerts in case of change in the schedule For Stag and Commercial
     */
    function getHtmlModificationStatus(){

        $out = '
            <table id="etat_fiche_technique" style="width:60%;">
				<tr><td>&nbsp;</td></tr>
			</table>';
        if(BackOffice::isCommercial()||BackOffice::isOutSourcer())
        	return $out;
        else
        	return '';
    }

    /**Returns html code that
	 * 	current user :admin, red -> modified by other users, green ->modifed by admin
     *	current user : outsourceur or stag , red->modifed by client, green ->modifed by admin
     * @param $s
     * @param $w
     * @param $result
     * @return unknown_type
     */
    function getHtmlModificationDetail($s, $w, &$result){
    	$profile = '';
		$firstModifUser = '';
		$isModified = $this->company->getModificationBy($profile, $firstModifUser);
		$html = '';
		if (!$isModified){
			$result = "0__";	//no modification
		}
		elseif ($profile=='ON'|| $profile=='INTERNE'){
			$result = '1_ON_'.$firstModifUser;
			//modification by techinical user
			if(BackOffice::isAdmin()){
				$html = "<td id='modification_technical' style=\"background-color:green;text-align:center;\">
							<a
								href='FicheSocieteComparaison/index.php?s=".$s."&w=".$w."&droit=on'
								style='font-size:16px; color:yellow; text-decoration:none;'>
								Modifications (technic. ".$firstModifUser.") à valider<br> ou à passer en ligne<br>
								<br><b><u>Attention</u> le client, les stagaires et les commerciaux sont bloqués!</b>
							</a>
							<br><br>
							<a href='FicheSocieteComparaison/index.php?s=".$s."&w=".$w."&droit=on'
								style='font-size:12px; color:yellow;'>
									acceder à l'interface de comparaison
							</a></td>";
			}else if(BackOffice::isCommercial()||BackOffice::isOutSourcer()){
				$html = "<td id='modification_technical'  style='height:20px;background-color:green;text-align:center;border: 3px solid yellow;'>
							<span style='font-size:16px; color:yellow;'>
								Modifications (technic. ".$firstModifUser.")
								à valider ou à passer en ligne.<br><br><b><u>ATTENTION</u> cette fiche et celle du client sont bloqué</b>
							</span></td>";
			}
		}
		else{
			$result = '2_'.$profile.'_'.$firstModifUser;
				//modification by other user
			if(BackOffice::isAdmin()){
				$html = "<td id='modification_technical'  style=\"background-color:red;text-align:center;\"><a href='FicheSocieteComparaison/index.php?s=".$s."&w=".$w."&droit=on'
								style='font-size:16px; color:yellow; text-decoration:none;'>
									<b>Modifications ( ".$profile." ".$firstModifUser." ) à valider ou à passer en ligne.</b>
							</a></td>";
			}else if($profile == 'CLIENT' && (BackOffice::isCommercial()||BackOffice::isOutSourcer())){
					$html = "<td id='modification_technical' style='height:20px;background-color:red;text-align:center;border: 3px solid yellow;'><span style='font-size:16px; color:yellow;'>
								<b>Modifications ( ".$profile." ".$firstModifUser." ) à valider ou à passer en ligne
								<br>avant de continuer à modifier</b>
							</span></td>";
			}
		}

		return $html;
    }


	public function getHtml_TitreListe(){
		return '
        <!-- getHtml_TitreListe() -->
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
            <tr><td style="text-align:left;color:#FFFFFF;font-style:italic;">'.Translate(475,Application::getLanguage()).'</td></tr>
        </table>
        <!-- /getHtml_TitreListe() -->';

	}

}
?>
