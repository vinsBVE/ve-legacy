<?php
include_once(Application::getPathBeginning().'/lib/W3cValidator/AbstractW3cValidator.class.php');

class W3cXhtmlValidator extends AbstractW3cValidator {
	/**
	 * @var string
	 */
	private $_curlResult;
	/**
	 * @var int
	 */
	private $_warningCount = 0;
	
	/**
	 * @param string $content
	 */
	protected function _init($content){
		include_once(Application::getPathBeginning().'/lib/CurlHttpClient.class.php');
		$curlHttpClient = new CurlHttpClient();
		$curlHttpClient->setIncludeResponseHeaders(true);
		$curlHttpClient->storeCookies(Application::getPathBeginning().'/cookies.txt');
		$this->_curlResult = substr($curlHttpClient->sendPostData($this->getHost(), array('fragment' => utf8_encode($content))), 0, 512);
		if($this->_performMatchOnCurlResult('/X-W3C-Validator-Status: ([a-zA-Z]*)/') == 'Valid'){
			$this->_valid = true;
		}
		$errorMatch = $this->_performMatchOnCurlResult('/X-W3C-Validator-Errors: ([0-9]*)/');
		if($errorMatch !== false){
			$this->_errorCount = $errorMatch;
		}
		$warningMatch = $this->_performMatchOnCurlResult('/X-W3C-Validator-Warnings: ([0-9]*)/');
		if($warningMatch !== false){
			$this->_warningCount = $warningMatch;
		}
	}
	
	/**
	 * @param string $regexp
	 * @return 
	 */
	private function _performMatchOnCurlResult($regexp){
		$regexpMatch = false;
		if(preg_match($regexp, $this->_curlResult, $matches) > 0){
			if(isset($matches[1])){
				$regexpMatch = $matches[1];
			}
		}
		return $regexpMatch;
	}
	
	/**
	 * @return int 
	 */
	public function getWarningCount(){
		return $this->_warningCount;
	}
	
	/**
	 * @return string 
	 */
	public function getHost(){
		return 'http://validator.w3.org/check';
	}
}
?>