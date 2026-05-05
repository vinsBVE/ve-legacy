<?php
/**
 * created on : February 24, 2010
 * ~ BW ~
 * => Manage display of Useful Link home page ( group = 'Press' )
 * => Admin & Public mode
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.class.php');

class ViewListUsefullLinkPressGroup extends AbstractViewListUsefullLinkGroup {

	public function __construct($language, $countryId, $requestedLanguage=false, $co=false, $admin=false){
		parent::__construct('Press', $language, $countryId, $requestedLanguage, $co, $admin);
	}
	
	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkPressGroup.tpl.css');
	}
	
}
?>