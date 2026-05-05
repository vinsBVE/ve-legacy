<?php
include_once(Application::getPathBeginning()."/scripts/UrlSansTg.class.php");

/**
 * Manage URL without key
 */
class UrlScriptSansTg extends UrlSansTg {

	/**
	 * @return string
	 */
	public function getFilePathEnd() {
        return 'PageEmptyDefault.class.php';
    }

    protected function _check($httpStatus = false, $redirectionUrl = ''){
		if (Application::getUrl() == '/scripts/go_to_link.php'){
			return parent::_check($httpStatus, $redirectionUrl);
		}

    	//if we request a front office interface
    	if(!preg_match("/^\/(r|restricted|p|private|trad|tests)\/.*/", Application::getUrl())){
    		$keyList = array(	'accueil' 			=> 'www',
								'accueil_pdf' 		=> 'pdf',
								'accueil_ve' 		=> 'virtual-expo'
							);
			$urlKey = array_search(Application::getUrlBeginning(),$keyList);
			if($urlKey){
				$httpStatus = 404;
				$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($urlKey,false, Application::getLanguage());
			}
    	}
		return parent::_check($httpStatus, $redirectionUrl);
    }
}
?>