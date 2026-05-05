<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeItem('Company/ItemLabelSocieteRef.class.php');
include_once(Application::getPathBeginning().'/restricted/lecteurVideo.class.php');
/**
 * Creates the View for the Company
 * This includes Logo, Name, Group , Video Corporate, Site
 *
 */
class BViewUnitInfoSocietySimple extends BView {
	protected $_companyId = 0;
	protected $company;

    protected $_labelManager;

	/**customize no of col for get_HtmlRemarks
	 * @var int
	 */
	public $remark_col;
	/**specify additional method name that needs to be render.
	 * @var int
	 */
	public $renderAdditionalHtml;

	public function __construct($company) {
		parent::__construct();
		$this->ID = get_class($this);
		$this->company = $company;

		$this->lecteurVideo = new lecteurVideo('lecteurVideo');
		$this->lecteurVideo->nouvelleVideoAuthorise = true;
        $this->lecteurVideo->menuAjouter = true;
        $this->lecteurVideo->menuSupprimer = true;
		$this->videoCorporate = $this->company->getCorporateVideos();

		$this->renderAdditionalHtml = array();
		$this->remark_col =150;

        $iocManagerBackOfficeInstance = IOCManager::getContainerInstance();
        $this->_labelManager = $iocManagerBackOfficeInstance->getComponent('LabelManager');

		$this->includeFiles(__FILE__,true,true);

	}


	/**
	 * Main method
	 */
	public function getRenderedContent() {
		$html = '<div id="InfoSociety">';
		$html .= $this->lecteurVideo->getLecteurVideoBody();
		$html .= $this->getHtml_Info();
		$html .= $this->getHtml_Coordonnees();
		if(sizeof($this->renderAdditionalHtml)>0){
			foreach($this->renderAdditionalHtml as $methodName){
				$html .= $this->{$methodName}();
			}
		}
		$html .= '<br /><br /></div> <div style="clear:both;"></div>';

		return $html;
	}

	public function getHtml_Info(){
		$id_site   = Application::getSiteId();
		$soc       = $this->company->getCompanyID();
		$url_image = $this->company->getLogo();
		$action = "changeCompanyLogo('L$soc','logo');";

		$html='
<!-- getHtml_Logo() -->
<br />
<table style="margin: 16px 0px; border: 1px solid #BDBDBD; width: 100%;">
	<tr>
		<td style="text-align: center; vertical-align: middle;padding: 5px;" '.BView::getHelpZoneBalise('droiton', 'infosimglogo').'>
			<div '.$this->renderLogoOptions().'>
				'.$this->renderImage($url_image.'?'.rand(0,100),' id="img_L'.$soc.'"').'
			</div>
			<div style="font-size: 10px; color: #0000FF; cursor: pointer;" onclick="'.$action.'">['.Translate(668).']</div>
		</td>
		<td>
			'.$this->getHtmlCompanyIVPN().'
			<div '.BView::getHelpZoneBalise('droiton', 'infosimglogodrapeau').'>
				'.$this->renderFlag($this->company->getCompanyLanguage(),' style="margin:2px;"',true).'
			</div>
		</td>
		<td style="width: 600px;">'.$this->getHtml_Groupe().'</td>
		<td style="width: 200px; text-align: right;">'.$this->GetHtml_VideoCorporate().'
		</td>
	</tr>
</table>
<!-- /getHtml_Logo() -->
';
		return $html;

	}

	public function renderLogoOptions(){
		$style = 'border: 1px solid #BDBDBD;';
		if( !BackOffice::isClient() ){
			$style .= 'cursor:pointer;';
		}
		$options = ' id="companyLogo_'.$this->company->getCompanyID().'" style="'.$style.'"';
		if( !BackOffice::isClient() ){
			$options .= ' onclick="popup(\'/restricted/FicheSociete_ModifImageProduit.php?prod=L'.$this->company->getCompanyID().'&type_image=logo\');"';
		}
		if( BackOffice::isAdmin() || BackOffice::isOutSourcer() ){
			$options .= ' '.$this->renderContextMenu('imageRightClick',"$(this).find('img').attr('src').length > 0");
		}
		return $options;
	}

	/**
	 * Input field Company website and Visible Link
	 */
	public function getHtml_Coordonnees(){
        $site_soc = htmlentities(stripslashes($this->company->getWebSite()), ENT_COMPAT, PROJECT_CHARSET);
        $id_site = Application::getSiteId();
        $lien_visible = htmlentities(stripslashes($this->company->getVisibleLink()), ENT_COMPAT, PROJECT_CHARSET);
        $language = Application::getLanguage();
        $html = '';

        $html .= '
		<!-- getHtml_Coordonnees() -->
		<div style="padding: 16px 4px;">
			<div style="float: left;">
				<div '.BView::getHelpZoneBalise('droiton', 'infosliensiteweb').'>
					<span style="color:blue; padding: 0px 5px;">'.Translate(291,$language).'</span>
					<input style=" margin: 0 5px;" type="text" value="'.$site_soc.'" name="company_WebSite" id="company_WebSite" onkeypress="keypress_enter(event, this);" onblur="set_data(this);" size="50" />
					'.$this->renderButton16('search',' onclick="open_link(\'company_WebSite\');"').'
					</br>'.$this->getHtml_SiteWebFlags().'
				</div>
			</div>';

        if (FALSE === BackOffice::isClient()) {
            $html .= '
                <div style="float: right;">
                    <div '.BView::getHelpZoneBalise('droiton', 'infoslienvisible').'>
                        <span style="color:gray; padding: 0px 5px;">'.Translate(1685,$language).'</span>
                        <input type="text" value="'.$lien_visible.'" id="company_VisibleLink" name="company_VisibleLink" onkeypress="keypress_enter(event, this);" onblur="set_data(this);" size="35" />
                    </div>
                </div>';
        }

        $html .= '
        </div>
        <!-- /getHtml_Coordonnees() -->';

		return $html;
	}

        /**
	 * Affiche les drapeaux selon les langues du site de l'annonceur
	 * @return string
	 */
	function getHtml_SiteWebFlags(){
            if (FALSE === BackOffice::isClient()) {
                $html = $this->displaySiteWebFlag();
            } else {
                foreach($this->getOrderedLanguages(TRUE) as $langue){
                    if($this->company->getHaveWebSite($langue)==-1){
                    $html.= $this->renderFlag($langue,' style="margin: 0px 5px;"',true);
                    }
                }
            }
            return $html;
	}

         /**
	 * Affiche tout les drapeaux et permet la selection de la langue.
	 * @return string
	 */
	private function displaySiteWebFlag(){
            foreach($this->getOrderedLanguages(TRUE) as $langue){
                if($this->company->getHaveWebSite($langue)==-1){
                    $html.= '<input class="flagBox" id="'.$langue.'" type="checkbox" name="flagBox" checked=true style="margin-left: 20px" onclick="checkBoxFlag(this, id);">';
                } else {
                    $html.= '<input class="flagBox" id="'.$langue.'" type="checkbox" name="flagBox" style="margin-left: 20px" onclick="checkBoxFlag(this, id);">';
                }
                $html.= $this->renderFlag($langue,' style="margin: 1px 3px;"',true);
            }
	    return $html;
	}

	/**
	 * Display the Company Name and group and division
	 */
	public function getHtml_Groupe(){
		$nom_soc = str_replace('"','&quot;',(stripslashes($this->company->getName())));
		$groupe = str_replace('"','&quot;',(stripslashes($this->company->getGroup())));
		$itemLabelSocieteRef = new ItemLabelSocieteRef($this->company->getLabelSocieteRefId());
		$labelSocieteRef = str_replace('"','&quot;',(stripslashes($itemLabelSocieteRef->getLabel())));
		$s = $this->company->getCompanyID();
		$w = Application::getRequestParameterValue('w');

		$html = '<!-- getHtml_Groupe() -->
				<table style="border-collapse:separate;border-spacing:0pt 10pt;height:60px;">
					<tr>
                    	<td style="float:right;color:blue;padding: 5px; font-weight:bold;">
                    		<div '.BView::getHelpZoneBalise('droiton', 'infosliennomsociete').'>
                    			<strong>'.Translate(111,Application::getLanguage()).'</strong>
                    		</div>
                    	</td>
                    	<td>
                        	<input type="text" value="'.$nom_soc.'" name="company_Name" id="company_Name" onkeypress="keypress_enter(event, this);" onblur="set_data(this);" size="65">
						</td>
						'.$this->getHtmlCompanyLocation().'
                    </tr>
                    <tr>
						<td style="float:right;color:blue;padding: 3px;">
							<div '.BView::getHelpZoneBalise('droiton', 'infosliengroupesociete').'>
                        	'.Translate(167,Application::getLanguage()).'
                        	</div>
                    	</td>
                    	<td>
                            <input type="text" value="'.$groupe.'" name="company_Group" id="company_Group" onkeypress="keypress_enter(event, this);" onblur="set_data(this);" size="65">
                        </td>
                    </tr>';

                    if (TRUE === BackOffice::isAdmin() ^ TRUE === BackOffice::isOutSourcer()) {
            $html .= '<tr>
                                    <td style="float:right;color:blue;padding: 3px;">LabelSocieteRef</td>
                                    <td><input type="text" style="width:90%" value="'.$labelSocieteRef.'" name="labelSocieteRef_label" id="labelSocieteRef_label" size="65"  onkeypress="keypress_enter(event, this);"><a href="#" onclick="set_data(document.getElementById(\'labelSocieteRef_label\'));return false;" style="border:solid 1px #CCC;padding:1px 3px;color:#000;font-size:10px;text-decoration:none;float:right;">Save</a></td>
                                </tr>';

                        $kwrefSocieteService = Application::getIocComponent('KwRefSocieteService');
                        $siteName = Application::getSiteId();
                        $labelSocieteRefList = $kwrefSocieteService->getLabelSocieteRefList($siteName);
                        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
            $this->csm->registerHeadVar('HeadGlobalJsVar_labelSocieteRef_Autocomplete', $textCleaningHelper->jsonEncode($labelSocieteRefList->toArray()),FALSE);
                    }else{
                        $this->csm->registerHeadVar('HeadGlobalJsVar_labelSocieteRef_Autocomplete',NULL);
                    }

                    $html .= $this->getHtmlDivision().'
				</table>
                <!-- /getHtml_Groupe() -->';
		return $html;
	}

	public function getHtmlDivision(){
		return '';
	}

	public function getHtmlCompanyLocation(){
		return '';
	}

	public function getHtmlCompanyGroupNumber(){
		return '';
	}

	public function getHtmlCompanyIVPN(){
		return '';
	}

	/**
	 * @theme Ecrit le code html présentant les videos corporates de la société par langue
	 * Redéfinie pour droit=ON
	 */
	function GetHtml_VideoCorporate() {
		$s = $this->company->getCompanyID();
		$videoOk = '2ai/video-ok.gif';
		$videoNo = '2ai/video-no.gif';
		$videoTr = '2ai/video-tr.gif';
		$src = null;

		$html='
<!-- GetHtml_VideoCorporate() -->
<div '.BView::getHelpZoneBalise('droiton', 'infosvideocorporate').'>
<table cellpadding="0" cellspacing="0" border="0"
	style="text-align: right; height: 125px;">
	<tr>
		<td colspan="2" style="text-align: center; font-size: 10px; color: #999999; font-weight: bold;">'.Translate(1343,$this->_language).'</td>
	</tr>';

	$lg_array=array("Fr"=>"1211","En"=>"1212","De"=>"1213","Es"=>"1214","It"=>"1215");
	foreach ($this->getOrderedLanguages(TRUE) as $langue_cours){
		if(!isset($this->videoCorporate[$langue_cours])|| $this->videoCorporate[$langue_cours]->getID()==null){
			$src = $videoNo;
			$messageVideo = $this->lecteurVideo->getLibelleAction('');
			$onClick = "lectureVideo(-1,".$s.",'".$langue_cours."','corporate','');";
		}
		else{
			if( $this->videoCorporate[$langue_cours]->getStatus() == '1' || $this->videoCorporate[$langue_cours]->getStatus() == '0' ){
				$messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]->getID());
				$onClick = "lectureVideo(".$this->videoCorporate[$langue_cours]->getID().",".$s.",'".$langue_cours."','corporate' ,'".$this->videoCorporate[$langue_cours]->getExtVR()."' );";
				if($this->videoCorporate[$langue_cours]->getStatus()=='1'){
					$src = $videoOk;
				}
				else{
					$src = $videoNo;
				}
			}
			else{
				$messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]->getID());
				$onClick = "";
				$src = $videoTr;
			}
		}
		if( $onClick != "" ){
			$onClick = ' onclick="ifCanEditCompany(function(){'.$onClick.'});" ';
		}
		$html.='
	<tr>
		<td style="text-align: center; vertical-align: middle;">
			'.$this->renderFlag($langue_cours,'',true).'
			'.$this->renderImage($src,' id="video_corporate_'.$langue_cours.'" value="Video" '.$onClick.' style="cursor: pointer;" title="'.$messageVideo.'"').'
       </td>
	</tr>
	';

	}
$html.='</table>
</div>
<!-- /GetHtml_VideoCorporate() -->';

	return $html;
	}

	/**
	 * Display Textarea of Company remark
	 */
    public function getHtml_Remark(){
        $RemarqueSociete = htmlentities(stripslashes($this->company->getNote()), ENT_COMPAT, PROJECT_CHARSET);
        $html= '
            <!-- getHtml_Remark() -->
                <div '.BView::getHelpZoneBalise('droiton', 'infosstagremarque').'>
                    <div style="color: blue; text-align: right; height: 20px;">
                        &nbsp;
                    </div>
                    <span>'.Translate(1995,Application::getLanguage()).'</span><br/>
                    <span >
                        <textarea
                            style="margin: 16px 0px; width: 100%;"
                            name="company_Note"
                            id="company_Note"
                            cols="'.$this->remark_col.'"
                            rows="4"
                            onblur="set_data(this);"
                        >' . html_entity_decode($RemarqueSociete, ENT_COMPAT, PROJECT_CHARSET) . '</textarea>
                    </span>
                </div>
            <!-- /getHtml_Remark() -->';
       return $html;
    }

}
?>
