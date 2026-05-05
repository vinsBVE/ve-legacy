<?php
/**
 * created on : March 3, 2010
 * ~ BW ~
 * => Manage display for Useful link detail page
 * => on URL, param 'type' = 'All' ( search engine )
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.class.php');

class ViewListUsefullLinkAllDetail extends AbstractViewListUsefullLinkDetail {

	public function __construct($language, $countryId, $subGroupId, $requestedLanguage=false, $co=false, $admin=false, $filter_aff=false, $searchString=false){
		parent::__construct('All', $language, $countryId, $subGroupId, $requestedLanguage, $co, $admin, $filter_aff, $searchString);
	}

	protected function _getGroupNameHtml(){
		return '
					<h1 class="sub-group-name">' . $this->_textCleaningHelper->ucFirst(mb_strtolower($this->_searchKey, PROJECT_CHARSET)) . '</h1>';
	}

}

?>