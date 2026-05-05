<?php
/**
 * created on : February 23, 2010
 * ~ BW ~
 */
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

class ViewUnitUsefullLink extends AbstractViewUnit {

	/**
	 * data needed for display such as title, description, etc
	 * @var array
	 */
	protected $_linkDetail;
	/**
	 * Image url
	 * @var string
	 */
	protected $_imageUrl;
	/**
	 *
	 * @var string
	 */
	protected $_admin;
	/**
	 * type of useful link
	 * @var string
	 */
	protected $_typeLink;
	/**
	 * language in which link information will be displayed
	 * @var string
	 */
	protected $_displayLanguage;
	/**
	 * true if there is translation
	 * @var boolean
	 */
	protected $_translationOk = false;
	/**
	 * true if there is any additional link
	 * @var boolean
	 */
	protected $_showAdditionalLink = false;
	/**
	 * Additional link
	 * @var string
	 */
	protected $_additionalLinkTranslation;


	public function __construct($language, $detail, $imageUrl, $admin, $type){
		$this->_language = $language;
		$this->_linkDetail = $detail;
		$this->_imageUrl = $imageUrl;
		$this->_admin = $admin;
		$this->_typeLink = $type;
		parent::__construct();
	}

	protected function getElementData(){
		//==========================================================================
		//							MANAGE DISPLAY LANGUAGE
		//==========================================================================
		if( $this->_linkDetail['_coef'.$this->_language] > 0 ){
			$this->_displayLanguage = $this->_language;
		}
		else{
			foreach(Application::getAllLanguage() as $language){
				if( $this->_linkDetail['_coef'.$language] > 0 ){
					$this->_displayLanguage = $language;
					$this->_translationOk = true;
					break;
				}
			}
		}
		if( !isset($this->_displayLanguage) && $this->_admin ){
			$this->_displayLanguage = $this->_language;
		}
		//=======================================================================================================================
		//												MANAGE ADDITIONAL LINK
		//=======================================================================================================================
		$this->_totalRowSpan = 2;
		if($this->_linkDetail['_libLinkRef2'.$this->_displayLanguage] && $this->_linkDetail['_linkRef2'.$this->_displayLanguage]){
			$this->_showAdditionalLink = true;
			$this->_totalRowSpan = 3;
			$this->_additionalLinkTranslation = $this->_linkDetail['_libLinkRef2'.$this->_displayLanguage];
			if($this->_additionalLinkTranslation == '524' || $this->_additionalLinkTranslation == '274'){
				$this->_additionalLinkTranslation = Translate($this->_additionalLinkTranslation,$this->_language);
			}
		}
	}

	protected function initHtmlContent() {
		$additionalClass = '';
		$red_border = '';
		if($this->_admin && $this->_typeLink != 'TradeShow'){
			if($this->_linkDetail['Online'] != '-1'){
				$additionalClass = ' offline';
			}

			if($this->_typeLink == "Web" && $this->_linkDetail['_coef'.$this->_language] == 0){
				$red_border = ' red-border';
			}
		}

		$html = '
				<div class="link-detail'.$additionalClass.$red_border.'">
					<table class="info">
						<tr>
							<td rowspan="'.$this->_totalRowSpan.'" class="logo">
								<a name="UL'.$this->_linkDetail['_linkID'].'" rel="'.LibUrl::getJsUrl($this->_linkDetail['_linkRef'.$this->_displayLanguage]).'">
									<img border="0" id="logo_'.$this->_linkDetail['_linkID'].'" alt="'.htmlentities($this->_linkDetail['_companyName'], ENT_COMPAT, PROJECT_CHARSET).'" src="'.$this->_imageUrl.'" />
								</a>
							</td>
							<td class="link-title" valign="top">
								<h2 id="title_'.$this->_linkDetail['_linkID'].'">'.str_replace(array('&','<br>'),array('&amp;','<br />'),$this->_linkDetail['_title'.$this->_displayLanguage]).'</h2>
							</td>
						</tr>
						<tr>
							<td class="link-desc" valign="top">
								<font>'.str_replace('&','&amp;',$this->_linkDetail['_description'.$this->_displayLanguage]).'</font>
							</td>
						</tr>';
		if($this->_showAdditionalLink){
			$html .= '
						<tr>
							<td class="align-left">
								<a target="_blank" href="'.str_replace("&","&amp;",$this->_linkDetail['_linkRef2'.$this->_displayLanguage]).'">
									<i>&nbsp;--&gt;'.$this->_additionalLinkTranslation.'</i>
								</a>
							</td>
						</tr>';
		}
		$html .= '
					</table>
					'.( ($this->_admin && $this->_typeLink != 'TradeShow') ? $this->_getAdminPartHtml() : '').'
				</div>';
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitUsefullLink.tpl.css');
	}

	protected function includeJS() {
		parent::includeJS();
		$this->registerScriptFile('/scripts/View/ViewUnit/ViewUnitUsefullLink.js');
	}

	/**
	 * set the display language for link description
	 * @param $language string site language
	 */
	protected function _setLinkDetailLanguage($language){
		if( $this->_linkDetail['_coef'.$language] > 0 ){
			$this->_displayLanguage = $language;
		}
		else{
			foreach(Application::getAllLanguage() as $language){
				if( $this->_linkDetail['_coef'.$language] > 0 ){
					$this->_displayLanguage = $language;
					break;
				}
			}
		}
	}

	protected function _getAdminPartHtml(){
		$top_bottom_border = '';
		$right_border = '';
		if($this->_linkDetail['Online'] != '-1'){
			$top_bottom_border = ' off-top-bottom-border';
			$right_border = ' off-right-border';
		}

		$html = '
					<table class="info-admin">
						<tr>
							<td class="info-click'.$top_bottom_border.$right_border.'">
								<font color="#FF0000">';
		if($this->_linkDetail['NbClick-'.$this->_displayLanguage] > 0){
			$html .= '
									'.$this->_linkDetail['NbClick-'.$this->_displayLanguage].' hits entre le '
									.$this->_linkDetail['Premier'.$this->_displayLanguage].' et le '
									.$this->_linkDetail['Dernier'.$this->_displayLanguage];
		}
		else{
			$html .= '
									Aucun hit';
		}
		$html .= '
									<br />'.Application::getCountryPrimaryName($this->_linkDetail['ZoneGeo'],'Fr').' ('.$this->_linkDetail['ZoneGeo'].')
									<br />Traduit en ';
		foreach(Application::getAllLanguage() as $language){
			if($this->_linkDetail['_coef'.$language] > 0){
				if($this->_language == $language){
					$html .= '<u>';
				}
				$html .= $language;
				$this->_translationOk = true;
				if($this->_language == $language){
					$html .= '</u>';
				}
				$html .= '&nbsp;';
			}
		}
		if($this->_translationOk){
			if($this->_linkDetail['_coef'.$this->_language] == 0){
				$html .= '
									<br />&nbsp;=&gt;&nbsp;Pas de trad dans la langue du visiteur.';
				if($this->_typeLink != 'Web'){
					$html .= ' On affiche '.$this->_displayLanguage;
				}
			}
		}
		else{
			$html .= '<b>Rien !!!</b>
									<br />&nbsp;=&gt;&nbsp;On n\'affiche pas ce partenaire.';
		}
		$html .= '
								</font>
							</td>
							<td class="align-center'.$top_bottom_border.'">
								<input type="text" size="4" name="priorite['.$this->_linkDetail['_linkID'].']" value="'.$this->_linkDetail['Priorite'].'" />
								<input type="hidden" name="onoff_init['.$this->_linkDetail['_linkID'].']" value="'.$this->_linkDetail['Online'].'" />
								<select name="onoff['.$this->_linkDetail['_linkID'].']">
									<option value="-1" '.($this->_linkDetail['Online'] == -1 ? 'selected="selected"' : '').'>Online</option>
									<option value="0" '.($this->_linkDetail['Online'] == 0 ? 'selected="selected"' : '').'>Offline</option>
								</select>
								<input type="button" name="modify_'.$this->_linkDetail['_linkID'].'" value="Modify" class="button" />
								<input type="button" name="stats_'.$this->_linkDetail['_linkID'].'" value="Stats" class="button" />
							</td>
						</tr>';
		if($this->_linkDetail['AdOk']){
			$html .= '
						<tr>
							<td colspan="2" class="'.$top_bottom_border.'">
								<font size="1" color="#BB6666">
									Tirage: '.number_format($this->_linkDetail['Tirage'],0,' ','.').' exemplaires
									<br/>Prix proposé : '.$this->_linkDetail['PrixProposeEuro'].' Euro / '.$this->_linkDetail['PrixProposeDollar'].' Dollar
									<br />Prix officiel : '.$this->_linkDetail["PrixOfficielEuro"].' Euro / '.$this->_linkDetail['PrixOfficielDollar'].' Dollar
								</font>
							</td>
						</tr>';
		}
		$html .= '
					</table>';
		return $html;
	}

}
?>
