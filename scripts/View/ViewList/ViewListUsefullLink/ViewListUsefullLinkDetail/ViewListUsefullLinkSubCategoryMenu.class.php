<?php
/**
 * Created on : March 8, 2010
 * ~ BW ~
 * => Manage display of single sub category menu on the right of the page
 * => Appliable for single group only
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewListSubCategoryMenuBlock.class.php');

class ViewListUsefullLinkSubCategoryMenu extends AbstractViewListSubCategoryMenuBlock {

	/**
	 * ID of visitor's current location (country)
	 * @var string
	 */
	protected $_countryId;
	/**
	 * language requested, stated on interface url
	 * @var string
	 */
	protected $_requestedLanguage;
	/**
	 * Type of link
	 * @var string
	 */
	protected $_typeLink;
	/**
	 *
	 * @var string
	 */
	protected $_co;
	/**
	 * Detail for admin
	 * @var string
	 */
	protected $_admin;
	/**
	 * All type of useful link
	 * @var array
	 */
	protected $_allTypes;


	public function __construct( $language, $countryId, $currentSubCategoryId, $requestedLanguage, $type, $co, $admin ) {
		$this->_countryId = $countryId;
		$this->_requestedLanguage = $requestedLanguage;
		$this->_typeLink = $type;
		$this->_co = $co;
		$this->_admin = $admin;
		$this->_allTypes = array("TradeShow" => 501, "Press" => 502, "Web" => 500);
		if(Application::getSiteId() == 'ne'){
			$this->_allTypes['Course'] = 647;
		}
	}

	protected function _getSubCategoryURLReference($subCategoryId) {
		return 'https://'.make_url_site($this->_language);
	}

	protected function _getMenuBlockTitle() {
		return Translate( $this->_allTypes[$this->_typeLink], $this->_language );
	}
}

?>