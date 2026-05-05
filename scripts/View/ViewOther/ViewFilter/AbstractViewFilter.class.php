<?php
require_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

abstract class AbstractViewFilter extends AbstractView {
	/**
	 * @var string
	 */
	protected $_filterId;
	/**
	 * @var string
	 */
	protected $_label;
	/**
	 * @var string
	 */
	protected $_postFormName;
	/**
	 * @var string
	 */
	protected $_defaultActionUrl;
	
	/**
	 * @param string $filterId
	 * @param string $label
	 * @param string $postFormName
	 * @param string $defaultActionUrl [optional]
	 */
	public function __construct($filterId, $label, $postFormName, $defaultActionUrl = false){
		$this->_filterId = $filterId;
		$this->_label = $label;
		$this->_postFormName = $postFormName;
		$this->_defaultActionUrl = $defaultActionUrl;
	}
}
?>