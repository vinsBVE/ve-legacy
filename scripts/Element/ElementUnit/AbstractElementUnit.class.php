<?php
require_once(Application::getPathBeginning().'/scripts/Element/AbstractElement.class.php');

abstract class AbstractElementUnit extends AbstractElement {
	/**
	 * @var bool
	 */
	protected $_isElementExistsInDB = false;
	/**
	 * @var bool
	 */
	protected $_isOnline = false;

	/**
	 * @return bool
	 */
	public function isElementExistsInDB(){
		return $this->_isElementExistsInDB;
	}

	/**
	 * @return bool
	 */
	public function isOnline(){
		return $this->_isOnline;
	}

	protected function _isEmptyWord($word) {
		$word = trim($word);
		if($word!='' and $word!='-') {
			return false;
		}
		return true;
	}

	/**
	 * @param int SINGULAR or PLURAL
	 * @return string text/title/name of an element which depends on the parameter
	 */
	public function getTitleByForm($form) {
		include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');

		if($form == SINGULAR) {
			return $this->getSingular();
		} elseif($form == PLURAL) {
			return $this->getPlural();
		}
	}

	abstract protected function getSingular();

	abstract protected function getPlural();
}
?>