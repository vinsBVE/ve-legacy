<?php
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

/**
 * Manage all AJAX URLs
 */
class UrlTgAjax extends UrlTg {

	/**
	 * @param string $key
	 * @param array $args [optional]
	 * @param string $l [optional]
	 * @return string
	 */
    public function get($key, $args = array(), $l = ''){
        return $this->_transform('/ajax/'.$key.'.xml', array());
    }

	/**
	 * @return string
	 */
	public function getFilePathEnd(){
        return 'Ajax/PageXml' . ucfirst($this->key) . '.class.php';
    }

	protected function checkRequestUri(){
		//Deactivated because there's no getPrefix for ajax URL.
	}
}
?>