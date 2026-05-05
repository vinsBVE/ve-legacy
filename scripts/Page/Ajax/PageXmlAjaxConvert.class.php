<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibConvert.class.php');

class PageXmlAjaxConvert extends AbstractPageXml {

	private $convertionFunction = false;
	private $givenValue = false;

	/**
	 * @var int
	 */
	public function init() {
		$this->convertionFunction = Application::getRequestParameterValue('convertionFunction');
		$this->givenValue = Application::getRequestParameterValue('givenValue');
	}

	/**
	 * @return string
	 */
	protected function _getDataTagContent(){
		$return = '?';
		if(function_exists($this->convertionFunction) && $this->givenValue!==false){
			$func = $this->convertionFunction;
			$return = $func($this->givenValue);
			
		}
		return $return;
	}
}
?>