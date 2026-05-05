<?php
/**
 * created : March 1, 2010
 * ~ BW ~
 *  => Manage display for Useful link home page ( All Groups : TradeShow, Web, and Press )
 *  => Public mode
 */
require_once (Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

class ViewListUsefullLinkAllGroup extends AbstractViewList{
	
	/**
	 * ID of visitor's current location (country)
	 * @var string
	 */
	protected $_countryId;
	
	public function __construct($language, $countryId){
		parent::__construct();
		$this->_language = $language;
		$this->_countryId = $countryId;
	}
	
	protected function getElementData(){}
	
	public function getHeader() {
		return '
			<div class="introduction">
				<h2>'.Translate(1037,$this->_language).'</h2>
				<span>'.Translate(528,$this->_language).'</span>
			</div>
			<div class="universes-list">';
	}
	
	public function getBody(){
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkTradeShowGroup.class.php');
		$usefullLinkTradeShow = Application::createObject('ViewListUsefullLinkTradeShowGroup', array($this->_language, $this->_countryId));
		
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkWebGroup.class.php');
		$usefullLinkWeb = Application::createObject('ViewListUsefullLinkWebGroup', array($this->_language, $this->_countryId));

		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkPressGroup.class.php');
		$usefullLinkPress = Application::createObject('ViewListUsefullLinkPressGroup', array($this->_language, $this->_countryId));
		
		return 	$usefullLinkTradeShow->getRenderedContent().
				$usefullLinkWeb->getRenderedContent().
				$usefullLinkPress->getRenderedContent();
	}
	
	public function getFooter() {
		return '
			</div>
			';
	}
	
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkAllGroup.tpl.css');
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