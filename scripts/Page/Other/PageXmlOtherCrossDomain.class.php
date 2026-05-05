<?php
/*
 * Implementation of CrossDomain.xml needed by Flash based and Cross Site security
 * purposes. This page is not Ajax but it is XML (by way of Header) so we assign it to Other Pages
 *
 */
require_once (Application::getPathBeginning () . '/scripts/Page/AbstractPageXml.class.php');
class PageXmlOtherCrossDomain extends AbstractPageXml{

	/* main (required) */
	public function getRenderedContent(){
		$render = '<!DOCTYPE cross-domain-policy
		 SYSTEM "http://www.macromedia.com/xml/dtds/cross-domain-policy.dtd">'."\n". //line breaks are important
		$this->_getXmlBody();
		$this->sendHttpHeaders();
		return $render;
	}

	/* static data - Maintain tab and line ending formatting*/
	protected function _getXmlBody(){
		$xmlBody = '<cross-domain-policy>'."\n\t".
		'<allow-access-from domain="*.directindustry.com" />'."\n\t".
		'<allow-access-from domain="*.directindustry.fr" />'."\n\t".
		'<allow-access-from domain="*.directindustry.es" />'."\n\t".
		'<allow-access-from domain="*.directindustry.de" />'."\n\t".
		'<allow-access-from domain="*.directindustry.it" />'."\n\t".
	    '<allow-access-from domain="*.archiexpo.com" />'."\n\t".
	        '<allow-access-from domain="*.archiexpo.fr" />'."\n\t".
	        '<allow-access-from domain="*.archiexpo.es" />'."\n\t".
	        '<allow-access-from domain="*.archiexpo.de" />'."\n\t".
	        '<allow-access-from domain="*.archiexpo.it" />'."\n\t".
	        '<allow-access-from domain="*.nauticexpo.com" />'."\n\t".
	        '<allow-access-from domain="*.nauticexpo.fr" />'."\n\t".
	        '<allow-access-from domain="*.nauticexpo.es" />'."\n\t".
	        '<allow-access-from domain="*.nauticexpo.de" />'."\n\t".
	        '<allow-access-from domain="*.nauticexpo.it" />'."\n".
	        '</cross-domain-policy>';
		return $xmlBody;
	}

}

?>