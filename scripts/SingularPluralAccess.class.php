<?php
/**
 * A class that access scripts/singularPluralConfig.php
 */
class SingularPluralAccess {

	/**
	 * A function that checks if keyword in url should be singular
	 */
	public static function isUrlSingular($urlKey='') {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
		
		if(in_array($urlKey, array_keys($singularPluralConfig))) {
			return ($singularPluralConfig[$urlKey]['url']==SINGULAR)?true:false;
		}
		else {
			return ($singularPluralConfig['default']['url']==SINGULAR)?true:false;
		}
	}
	
	/**
	 * A function that checks if keyword in page title should be singular
	 */
	public static function isPageTitleSingular($urlKey='') {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
		
		if(in_array($urlKey, array_keys($singularPluralConfig))) {
			return ($singularPluralConfig[$urlKey]['pagetitle']==SINGULAR)?true:false;
		}
		else {
			return ($singularPluralConfig['default']['pagetitle']==SINGULAR)?true:false;
		}		
	}
	
	/**
	 * A function that checks if keyword in breadcrumb should be singular
	 */
	public static function isBreadcrumbSingular($urlKey='') {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
		
		if(in_array($urlKey, array_keys($singularPluralConfig))) {
			return ($singularPluralConfig[$urlKey]['breadcrumb']==SINGULAR)?true:false;
		}
		else {
			return ($singularPluralConfig['default']['breadcrumb']==SINGULAR)?true:false;
		}
	}
	
	/**
	 * A function that checks if keyword in header or H1/H2/H3/H4 or Hx should be singular
	 */
	public static function isHxSingular($urlKey='') {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
		
		if(in_array($urlKey, array_keys($singularPluralConfig))) {
			return ($singularPluralConfig[$urlKey]['hx']==SINGULAR)?true:false;
		}
		else {
			return ($singularPluralConfig['default']['hx']==SINGULAR)?true:false;
		}
	}
	
	/**
	* returns the form of the element name or title
	* @return int
	*/
	public static function getForm($place, $urlKey) {
		if(self::isSingular($place, $urlKey)) {
			return SINGULAR;
		}
		return PLURAL;
	}
	
	/**
	* checks if the title/name should be singular or plural
	* @return bool
	*/
	public static function isSingular($place, $urlKey) {
		switch($place) {
			case 'URL':
				return self::isUrlSingular($urlKey);
				break;
			case 'TITLE':
				return self::isPageTitleSingular($urlKey);
				break;
			case 'BREADCRUMB':
				return self::isBreadcrumbSingular($urlKey);
				break;
			case 'HX':
				return self::isHxSingular($urlKey);
				break;
			default:
				return false;
		}
	}
	
	/**
	 * A function that checks if the setting is set in config or a default value
	 */
	public static function isConfigDefault($urlKey) {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
		return (!in_array($urlKey, array_keys($singularPluralConfig)));
	}
}