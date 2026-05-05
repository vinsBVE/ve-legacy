<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/AbstractViewUnitProduct.class.php');
/** AbstractViewUnitThumbnail CLASS
 * @author MDZ
 * @version 2009-10-20
 */
abstract class AbstractViewUnitThumbnail extends AbstractViewUnitProduct{

	/**
	 * $source ~ url to the thumbnail
	 * @var string / url
	 */
	protected $source;

	/**
	 * $text ~ text around the thumbnail
	 * @var string
	 */
	protected $_title;

	/**
	 * $logo ~ url to the logo, if any, otherwise getLogo() will just return empty
	 * @var string / url
	 */
	protected $_logo;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    protected $_textCleaningHelper;

	public function __construct($argList){
		parent::__construct($argList);
		$this->_title = isset($argList['_title']) ? $argList['_title'] : '';
		$this->source = '';
		if(isset($argList['_logo'])) {
			$this->_logo = $argList['_logo'];
		}
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	}

	protected function getUniqueID() {} //TODO


	/**
	 * initHtmlContent() returns the thumbnail picture
	 * @see scripts/View/AbstractView#initHtmlContent()
	 * @return HTML
	 */
	protected function initHtmlContent() {
		return '<img  class="picture" src="'.$this->getSource().'" alt="'.$this->_title.'" />'; //TODO any link?
	}

	/**
	 * getLogo() returns the HTML for the logo, only if logo was set in getElementData()
	 * @return HTML
	 */
	protected function getLogo(){
		if( $this->_logo ){
			return '
				<div>
					<img  class="picture" src="'.$this->_logo.'" alt="'.$this->_logo.'" />
				</div>
			';
		}
		return '';
	}

	abstract protected function getSource();

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.tpl.css');
	}
}
?>