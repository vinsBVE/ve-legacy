<?php
/**
 * created : March 2, 2010
 * ~ BW ~
 *  => Manage display for Useful link home page ( All Groups : Web,Press and Course* )
 *  => Admin mode
 *  => * : for NauticExpo only
 */
require_once (Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

class ViewListUsefullLinkAllGroupAdmin extends AbstractViewList{
	
	/**
	 * ID of visitor's current location (country)
	 * @var string
	 */
	protected $_countryId;
	/**
	 * language requested as parameter on url
	 * @var string
	 */
	protected $_requestedLanguage;
	/**
	 * 
	 * @var string
	 */
	protected $_co;
	/**
	 * 
	 * @var string
	 */
	protected $_admin;
	
	public function __construct($language, $countryId, $requestedLanguage, $co, $admin){
		parent::__construct();
		if($requestedLanguage){
			$this->_language = $requestedLanguage;
		}
		else{
			$this->_language = $language;
		}
		$this->_countryId = $countryId;
		$this->_co = $co;
		$this->_admin = $admin;
	}
	
	protected function getElementData(){}
	
	public function getHeader() {
		return '
				<div class="introduction">
					<h2>Admin Partenaire</h2>
					<span><br/>NB: Les textes, tableaux et autres indications en rouge, n\'apparaissent pas sur le site.</span>
					<input type="hidden" value="'.date("zyw").'" />
				</div>
				<div class="universes-list">';
	}
	
	public function getBody(){	
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkWebGroup.class.php');
		$usefullLinkWeb = Application::createObject('ViewListUsefullLinkWebGroup', array($this->_language, $this->_countryId, $this->_requestedLanguage, $this->_co, $this->_admin));

		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkPressGroup.class.php');
		$usefullLinkPress = Application::createObject('ViewListUsefullLinkPressGroup', array($this->_language, $this->_countryId, $this->_requestedLanguage, $this->_co, $this->_admin));
		
		$html = '
					<div class="admin-tradeShow">
						<a href="https://'.make_url_site($this->_language).'/private/salon/adminSalon.php">Accéder à la gestion des salons</a>
					</div>
					'.$usefullLinkWeb->getRenderedContent().
					$usefullLinkPress->getRenderedContent();
		if( Application::getSiteId() == 'ne' ){
			require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkCourseGroup.class.php');
			$usefullLinkCourse = Application::createObject('ViewListUsefullLinkCourseGroup', array($this->_language, $this->_countryId, $this->_requestedLanguage, $this->_co, $this->_admin));
			$html .= $usefullLinkCourse->getRenderedContent();
		}
		
		return $html;
	}
	
	public function getFooter() {
		return '
				</div>';
	}
	
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkAllGroupAdmin.tpl.css');
	}
	
	public function getCreateLinkHtml(){
		return '
		<div class="create-link">
			<div class="create-link-title">
				'.Translate(401,$this->_language).'
			</div>
			<div class="create-link-desc">
				'.str_replace(array('align="left"','l=','c='),array('align="justify"','l='.$this->_language,'c='.$this->_countryId),Translate(402,$this->_language)).'</font>
			</div>
		</div>';
	}
	
    public function getSystranLinkHtml(){
		return '
		<div style="clear:both"></div>
		<div align="center">'.Translate(2232).' <a rel="'.LibUrl::getJsUrl('http://www.systransoft.com/').'" target="_blank"><img src="'.LibUrl::getBaseUrl('img', $this->_language).'/logo_systran.gif"></a></div>';
	}
}

?>
