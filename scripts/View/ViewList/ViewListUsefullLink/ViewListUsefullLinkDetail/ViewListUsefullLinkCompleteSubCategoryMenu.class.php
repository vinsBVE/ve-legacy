<?php
/**
 * Created on : March 8, 2010
 * ~ BW ~
 * => Manage display of right block menu for Useful Link detail page
 * => block menu contains list of sub group and total items count for each sub group
 *    ( TradeShow, Web, Press, Course*)
 *    * : for NauticExpo only
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

class ViewListUsefullLinkCompleteSubCategoryMenu  extends AbstractViewList {

	protected $_listUsefulLinkType = array();
	/**
	 * ID of visitor's current location (country)
	 * @var string
	 */
	protected $_countryId;
	/**
	 * Sub category id for current page
	 * @var string
	 */
	protected $_currentSubCategoryId;
	/**
	 * language requested, stated on interface url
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

	public function __construct ( $language, $countryId, $currentSubCategoryId, $requestedLanguage=false, $co=false, $admin=false ) {
		$this->_language = $language;
		$this->_countryId = $countryId;
		$this->_currentSubCategoryId = $currentSubCategoryId;
		$this->_requestedLanguage = $requestedLanguage;
		$this->_co = $co;
		$this->_admin = $admin;
		parent::__construct();
	}

	protected function getElementData() {
		if( !$this->_admin ){
			$this->_listUsefulLinkType[] = 'TradeShow';
		}
		$this->_listUsefulLinkType = array_merge($this->_listUsefulLinkType,array('Web','Press'));
		if( Application::getSiteId() == 'ne' && $this->_admin ){
			$this->_listUsefulLinkType[] = 'Course';
		}
	}

	public function getHeader() {
		$additionalClass = '';
		if($this->_admin){
			$additionalClass = 'admin';
		}
		return '
			<div class="right-menu '.$additionalClass.'">';
	}

	public function getFooter() {
		return '
			</div>';
	}

	public function getBody() {
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/ViewListUsefullLinkSubCategoryMenu.class.php');

		$html = '';
		foreach( $this->_listUsefulLinkType as $type ){
			$viewListUsefullLinkSubCategoryMenu = Application::createObject( 'ViewListUsefullLinkSubCategoryMenu', array( $this->_language, $this->_countryId, $this->_currentSubCategoryId, $this->_requestedLanguage, $type, $this->_co, $this->_admin ) );
			$html .= $viewListUsefullLinkSubCategoryMenu->getRenderedContent();
		}
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/ViewListUsefullLinkCompleteSubCategoryMenu.tpl.css');
	}
}

?>