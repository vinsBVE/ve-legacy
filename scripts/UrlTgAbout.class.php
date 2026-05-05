<?php
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

/**
 * Manage URL with key: about
 */

class UrlTgAbout extends UrlTg {

	 /**
     * @param string $key
     * @param array $args [optional]
     * @param string $l [optional]
     * return string
     */
    public function get($key, $args = array(), $l = ''){
		if(empty($l)){
			$l = Application::getLanguage();
		}
        switch($key){
            case 'aboutIndex':
                return '/about.html';
			case 'aboutExhibitOnVe':
				return '/exhibit_on_'.mb_strtolower(Application::getSiteLabel(), PROJECT_CHARSET).'.html';;
			case 'termsIndex':
                return '/terms.html';
			case 'mySpace':
                return '/myspace/secure/account';
            default :
                return false;
        }
    }

    /**
	 * @return string
	 */
	public function getFilePathEnd(){
        // On doit conserver cette satanéé méthode afin de pouvoir construire les autres url liées à cette stratégie codée avec les pieds (POPFACTORY == "dette technique" => TRUE).
        // Sinon ça fait une FATAL ERREUR sur les dernières pages front restantes :-(
        return false;
    }

 	/**
     * @return string
     */
    public function getContext(){
        $ar_context = array(
	        'aboutIndex'					=>  '2ai',
        	'aboutContactUs'				=>  '2ai',
        	'aboutExhibitOnVe'				=>  '2ai',
            'termsIndex'                    =>  '2ai'
        );
        return isset($ar_context[$this->objUrl->getKey()]) ? $ar_context[$this->objUrl->getKey()] : false;
    }

}
?>