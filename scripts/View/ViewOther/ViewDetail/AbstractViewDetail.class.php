<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/AbstractView.class.php');
/**
 * @created 15-Oct-2009 2:32:32 PM
 */
class AbstractViewDetail extends AbstractView {

	protected $_title;
	protected $_titleEn;
	protected $_titleTranslation;
	protected $_translation;
	protected $_descriptionNoJS;
	protected $_descriptionJS;
	protected $_titleJS;
	protected $_titleNoJS;
	protected $_buttonJS;
	protected $_description;
	protected $_descriptionEn;

	protected function getFirstNotNullText($values) {
		foreach($values as $value) {
			if(mb_strlen($value, PROJECT_CHARSET) > 0)	{
				return $value;
			}
		}
		return '';
	}

	/**
	 * View needs datas and this methods is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {

		$this->_titleJS = $this->getFirstNotNullText(array($this->_title,$this->_titleEn));
		$this->_titleNoJS = $this->getFirstNotNullText(array($this->_title,$this->_titleTranslation));
		$this->_descriptionJS = $this->getFirstNotNullText(array($this->_description, $this->_descriptionEn));
		$this->_descriptionNoJS = $this->getFirstNotNullText(array($this->_description,$this->_translation, $this->_descriptionEn));
		$this->_buttonJS = ($this->_descriptionJS != $this->_descriptionNoJS && mb_strlen($this->_descriptionNoJS, PROJECT_CHARSET) > 0);

		if (mb_strlen($this->_descriptionJS, PROJECT_CHARSET) == 0) {
			//Add lines so jScrollPane works fine on empty fields
			$this->_descriptionJS = "<br /><br /><br /><br /><br /><br /><br/>";
		}

		#2643 - fix js error, when our website is translated by Google Translate
		$this->_onGoogleTranslate = false;
		if( Application::isSetServerVariable('HTTP_ORIGIN') && preg_match('/http:\/\/translate\.google(.*)/', Application::getServerValue('HTTP_ORIGIN')) ){
			$this->_onGoogleTranslate = true;
		}

	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
	}
	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID() {
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewDetail/AbstractViewDetail.tpl.css');
	}


}
?>