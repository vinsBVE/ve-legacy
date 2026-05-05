<?php
/**
 * Created on : March 6, 2010
 * ~ BW ~
 * => Manage display for Useful link home page ( group = 'Course' )
 * => Admin mode ( Nautic Expo only )
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.class.php');

class ViewListUsefullLinkCourseGroup extends AbstractViewListUsefullLinkGroup {

	public function __construct($language, $countryId, $requestedLanguage=false, $co=false, $admin=false){
		parent::__construct('Course', $language, $countryId, $requestedLanguage, $co, $admin);
	}
	
	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/ViewListUsefullLinkCourseGroup.tpl.css');
	}
	
}
?>