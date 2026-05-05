<?php
/**
 * created on : February 24, 2010
 * ~ BW ~
 * => Manage display of Useful Link home page ( group = 'Web' )
 * => Admin & Public mode
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.class.php');

class ViewListUsefullLinkWebGroup extends AbstractViewListUsefullLinkGroup {
	
	public function __construct($language, $countryId, $requestedLanguage=false, $co=false, $admin=false){
		parent::__construct('Web', $language, $countryId, $requestedLanguage, $co, $admin);
	}

}
?>