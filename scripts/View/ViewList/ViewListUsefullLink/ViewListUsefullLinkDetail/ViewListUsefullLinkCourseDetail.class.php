<?php
/**
 * created on : March 5, 2010
 * ~ BW ~
 * => Manage display for Useful link detail page
 * => on URL, param 'type' = 'Course' ( for NauticExpo only )
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.class.php');

class ViewListUsefullLinkCourseDetail extends AbstractViewListUsefullLinkDetail {
	
	public function __construct($language, $countryId, $subGroupId, $requestedLanguage=false, $co=false, $admin=false, $filter_aff=false){
		parent::__construct('Course',$language, $countryId, $subGroupId, $requestedLanguage, $co, $admin, $filter_aff);
	}

}

?>