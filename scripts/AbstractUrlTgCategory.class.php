<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");
include_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

abstract class AbstractUrlTgCategory extends UrlTg {

    /**
	 * @param string $key
	 * @param array $args
	 * @param string $l [optional]
	 * @return string
	 */
	public function get($key, $args = array(), $l = ''){
		$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(isset($args['catId'])){
			if(!Validator::isValidLanguage($l)){
				$l = Application::getLanguage();
			}
			if(!isset($args['catTitle'])){
				require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementCategoryClassName().'.class.php');
				$elementCategory = Application::createObject($this->_getElementCategoryClassName(), array($args['catId'], $l));
				if($elementCategory->isElementExistsInDB()){
					$args['catTitle'] = $elementCategory->getTitle();
				}
				else{
					$args = false;
				}
			}
			if(!empty($args)){
				$url = $this->_transform('/'.$this->_getSpecificUrlPart($l).'/'.  LibUrl::urlTextEncode(traitement_motcle($args['catTitle'], Application::getLanguage())).'-'.$args['catId'].'.html', $args);
			}
		}
		return $url;
    }

    /**
     * @return string
     */
    public function getContext(){
    	$args = $this->_applyPatchOnArgs($this->args);
        return '__Cat'.$args['catId'];
    }

    /**
     * @return array
     */
    public function getArgs4log(){
    	$args = $this->_applyPatchOnArgs($this->args);
        return array('cle_Cat_ID' => $args['catId']);
    }

    /**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
	    $args = $this->_applyPatchOnArgs($this->args);
		require_once(Application::getPathBeginning().'/restricted/lib/LibUrlChecker.class.php');
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementCategoryClassName().'.class.php');
		$elementCategory = Application::createObject($this->_getElementCategoryClassName(), array($args['catId'], Application::getLanguage()));
		$categoryExists = LibUrlChecker::checkCategoryExists($elementCategory, $args, $this->err_msg);
		if($categoryExists){
			$categoryIsOnline = LibUrlChecker::checkCategoryIsOnline($elementCategory, $args, $this->err_msg);
			if($categoryIsOnline){
				$httpStatus = false;
				$redirectionUrl = '';
			}
			else{
				$httpStatus = 410;
				$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
			}
		}
		else{
		    $httpStatus = 410;
			$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
		}
		return parent::_check($httpStatus, $redirectionUrl);
    }

		/**
	 * @return string
	 */
	abstract protected function _getElementCategoryClassName();

	/**
	 * @param string $language
	 * @return string
	 */
	abstract protected function _getSpecificUrlPart($language = false);

	/**
	 * @return string
	 */
	abstract protected function _getHomepageKey();

	/**
	 * TEMPORARY PATCH
	 * @param array $args
	 * @return array
	 */
	protected function _applyPatchOnArgs($args){
		if(isset($args['Cat'])){
			$args['catId'] = $args['Cat'];
			unset($args['Cat']);
		}
		if(isset($args['Title'])){
			$args['catTitle'] = $args['Title'];
			unset($args['Title']);
		}
		return $args;
	}
}
?>