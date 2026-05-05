<?php

BackOffice::includeBFile('BPage/BPage.class.php');
include_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewDetail/ViewDetailProductBack.class.php');
include_once(Application::getPathBeginning()."/restricted/waitSearch.class.php");
include_once(Application::getPathBeginning()."/restricted/restricted_auth.fun.php");

/**
 * Preview Product on Frontend
 *
 */
class BPageProduct_Preview extends BPage{

	protected function getTitle(){
		return 'Preview';
	}
	 protected function getBody() {
        Application::getPage()->getCSM()->registerScriptFile('/scripts/responsive/header.js');
        Application::getPage()->getCSM()->registerScriptFile('/scripts/View/ViewOther/ViewHeader.js');

	 	$idprod = Application::getRequestParameterValue('idprod');
		$lg = Application::getRequestParameterValue('l');
		$currentIDP = stripSlashes(str_replace("\r\n", "<br />", Application::getRequestParameterValue('currentIDP')));
		$lgDem = Application::getRequestParameterValue('lgDem');
	 	$objVisuel = new ViewDetailProductBack($idprod, $lg, $currentIDP, $lgDem);
		return $objVisuel->getRenderedContent();
	 }

}
?>
