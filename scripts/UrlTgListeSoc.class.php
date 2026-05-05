<?php
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

/**
 * Manage URL with key : liste_soc
 */
class UrlTgListeSoc extends UrlTg {

	const MAX_ELEMENT_TO_DISPLAY_PER_PAGE = 49;
    /**
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     * @return string
     */
    public function get($key, $args = array(), $l = ''){
    	$url = false;
        if(empty($l)){
        	$l = Application::getLanguage();
        }
        if(!empty($args['Lettre'])){
            $url = $this->_transform('/soc-'.$args['Lettre'].'.html', $args);
        }
        return $url;
    }

    /**
     * @return string
     */
	public function getFilePathEnd() {
		return 'List/PagesListCompanies.class.php';
	}

    /**
     * @return string
     */
    public function getContext(){
        return 'AccueilSoc';
    }

    /**
     * @return array
     */
    public function getArgs(){
        return array('1' => 'Lettre');
    }

}
?>