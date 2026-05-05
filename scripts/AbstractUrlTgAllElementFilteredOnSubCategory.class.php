<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

abstract class AbstractUrlTgAllElementFilteredOnSubCategory extends UrlTg {

	const MAX_ELEMENT_TO_DISPLAY_PER_PAGE = 30;

	/**
	 * @param string $key
	 * @param array $args [optional]
	 * @param string $l [optional]
	 * @return string
	 */
	public function get($key, $args = array(), $l = ''){
		$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(isset($args['subcatId'])){
			if(!Validator::isValidLanguage($l)){
				$l = Application::getLanguage();
			}
			if(!isset($args['catId']) || !isset($args['catTitle']) || !isset($args['subcatTitle'])){
				require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementSubCategoryClassName().'.class.php');
				$elementSubCategory = Application::createObject($this->_getElementSubCategoryClassName(), array($args['subcatId'], $l));
				if($elementSubCategory->isElementExistsInDB()){
					$args['catId'] 		 = $elementSubCategory->getFirstCategoryId();
					$args['catTitle'] 	 = $elementSubCategory->getFirstCategoryTitle();
					$args['subcatTitle'] = $elementSubCategory->getTitle();
				}
				else{
					$args = false;
				}
			}
			if(!empty($args)){
				$url = $this->_transform('/'.$this->_getSpecificUrlPart($l).'/'.LibUrl::urlTextEncode( traitement_motcle($args['catTitle'], Application::getLanguage()) ).'/'.LibUrl::urlTextEncode( traitement_motcle($args['subcatTitle'], Application::getLanguage()) ).'-'.$args['catId'].'-'.$args['subcatId'].'.html' , $args);
			}
		}
		return $url;
	}

	/**
	 * @theme retourne un tableau de valeur pour logger les visiteurs
	 * @return array
	 */
	public function getArgs4log(){
		$args = $this->_applyPatchOnArgs($this->args);
		return array('cle_TabRecherche_Texte' => $args['catId']);
	}

	/**
	 * @return string
	 */
	public function getContext(){
		$args = $this->_applyPatchOnArgs($this->args);
		return '__Cat'.$args['catId'];
	}

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
        $args = $this->_applyPatchOnArgs($this->args);
		require_once(Application::getPathBeginning().'/restricted/lib/LibUrlChecker.class.php');
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementSubCategoryClassName().'.class.php');
		$elementSubCategory = Application::createObject($this->_getElementSubCategoryClassName(), array($args['subcatId'], Application::getLanguage()));
		$subCategoryExists = LibUrlChecker::checkSubCategoryExists($elementSubCategory, $args, $this->err_msg);
		if($subCategoryExists){
            if('recherche_cat_prodvideo' !== $this->key){
                $kwRefServiceImpl = Application::getIocComponent('KwRefService');
                $kwRefId = $kwRefServiceImpl->findKwRefIdBySubCatId(WebContextManagerImpl::getSiteBean(), (int)$elementSubCategory->getId(), Application::getLanguage());
                if (NULL !== $kwRefId) {
                    $shortKwRefBean = $kwRefServiceImpl->getKwRefSingByIdAndLang($kwRefId, WebContextManagerImpl::getSiteBean(),
                                                                                WebContextManagerImpl::getLanguage());
                    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref', array('MotCle' => $shortKwRefBean->getLabel(),'MotCleKWRefID' => (int)$kwRefId), Application::getLanguage());
                    HTTPStatus(301, $redirectionUrl);
                }
            }

			$subCategoryIsOnline = LibUrlChecker::checkSubCategoryIsOnline($elementSubCategory, $args, $this->err_msg);
			if($subCategoryIsOnline){
				require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementCategoryClassName().'.class.php');
				$elementCategory = Application::createObject($this->_getElementCategoryClassName(), array($args['catId'], Application::getLanguage()));
				$categoryIsOk = (LibUrlChecker::checkCategoryExists($elementCategory, $args, $this->err_msg) && LibUrlChecker::checkCategoryIsOnline($elementCategory, $args, $this->err_msg));
				if($categoryIsOk){
					$httpStatus = false;
					$redirectionUrl = '';
				}
				else{
					$httpStatus = 301;
					$args['catId'] 		 = $elementSubCategory->getFirstCategoryId();
					$args['catTitle'] 	 = $elementSubCategory->getFirstCategoryTitle();
					$args['subcatTitle'] = $elementSubCategory->getTitle();
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key, $args);
				}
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
	 * @return string
	 */
	abstract protected function _getElementSubCategoryClassName();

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
	 * @return instance of class ElementListxxx
	 */
	abstract protected function _getElementList();

	/**
	 * @return instance of class ViewListxxx
	 * @param $elementListResultSetGroupedByCompany instance of class ElementListxxx
	 */
	abstract protected function _getViewList($elementListResultSet);

	/**
	 * get number of displayable pages
	 * @return int
	 */
	public function getNbElem(){
		$elementListResultSet = $this->_getElementList();
		$viewListResultSet = $this->_getViewList($elementListResultSet);
		return $viewListResultSet->getTotalPages();
	}

	/**
	 * TEMPORARY PATCH
	 * @param array $args
	 * @return array
	 */
	protected function _applyPatchOnArgs($args){
		if(isset($args['Cat'])){
			$args['subcatId'] = $args['Cat'];
			unset($args['Cat']);
		}
		if(isset($args['CatID'])){
			$args['catId'] = $args['CatID'];
			unset($args['CatID']);
		}
		return $args;
	}
}
?>