<?php
require_once (Application::getPathBeginning () . '/scripts/Page/AbstractPageXml.class.php');
require_once(Application::getPathBeginning()."/scripts/load_balancer.php");

class PageXmlAjaxSearchEngine extends AbstractPageXml {
	/**
	 * @var int
	 */
	protected $_searchValue;
	/**
	 * @var array
	 */
	protected $_searchType;
	/**
	 * @var string
	 */
	protected $_cleanedSearchValue;

	public function init() {
		if (Application::isSetRequestParameter ( 'searchValue' )) {
			$this->_searchValue = Application::getRequestParameterValue ( 'searchValue' );
		}
		if (Application::isSetRequestParameter ( 'searchType' )) {
			$this->_searchType = Application::getRequestParameterValue ( 'searchType' );
		}
		if (Application::isSetRequestParameter ( 'cleanedSearchValue' )) {
			$this->_cleanedSearchValue = Application::getRequestParameterValue ( 'cleanedSearchValue' );
		switch ($this->_searchType){
			case 'cataloges':
                            $type = 'PDF';
                            $cle = 'recherchePDF';
                            break;
			case 'exhibitors':
                            $type = 'Exh';
                            $cle = 'recherche';
                            break;
			case 'products':
                            $type = 'Prod';
                            $cle = 'recherche';
                            break;
			case 'ads':
                            $type = 'Ads';
                            $cle = 'recherche';
                            break;
			case 'videos':
                            $type = 'Vdo';
                            $cle = 'recherche_prodvideo';
                            break;
			default:
				$type = false;
                    }
		}
	}

	/**
	 * @return string
	 */
	protected function _getDataTagContent() {
            return true;
	}

}
?>