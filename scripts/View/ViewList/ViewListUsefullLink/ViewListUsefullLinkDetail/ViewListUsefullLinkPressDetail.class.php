<?php
/**
 * created on : February 27, 2010
 * ~ BW ~
 * => Manage display for Useful link detail page
 * => on URL, param 'type' = 'Press'
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.class.php');

class ViewListUsefullLinkPressDetail extends AbstractViewListUsefullLinkDetail {
	
	public function __construct($language, $countryId, $subGroupId, $requestedLanguage=false, $co=false, $admin=false, $filter_aff=false){
		parent::__construct('Press',$language, $countryId, $subGroupId, $requestedLanguage, $co, $admin, $filter_aff);
	}

}

?>