<?php
/**
 * Implementation of design pattern Observer  
 * http://en.wikipedia.org/wiki/Observer_pattern
 */
class FatalErrorHandler implements SplSubject, IteratorAggregate {
	/**
	 * Object SplObjectStorage that contains FatalErrorHandler subject (listener)
	 */
	private $_observers = array();
	/**
	 * Application context : httpd (apache) or cli (command line => crontask)
	 */
	private $_applicationContext ='httpd';
	/**
	 * Script that caused fatal error.
	 */
	private $_wrongScript='';
	/**
	 * a preformated error message with information on error.
	 */
	private $_errorMessage='';
	/**
	 * Using of SplObjectStorage because, it's more practice (when we use attach or detach, SplObjectStorage verify
	 * that object is unique)
	 */
    public function __construct(){
		$this->_observers = new SplObjectStorage();
    }
	/**
	 * Add an observer
	 * @param SplObserver $obs implement interface SplObserver
	 * @return FatalErrorHandler $this
	 */
	public function attach(SplObserver $obs){
		$this->_observers->attach($obs);
		return $this;
	}
	/**
	 * Remove an observer
	 * @param SplObserver $obs implement interface SplObserver
	 * @return FatalErrorHandler $this
	 */
	public function detach(SplObserver $obs){
		$this->_observers->detach($obs);
		return $this;
	}
	/**
	 * notify all observers
	 */
	public function notify(){
		foreach ($this as $observer) {
			try{
				$observer->update($this);
			}
			catch(Exception $e){
				die($e->getMessage());
			}
		}
	}
	/**
	 * when we do foreach on object of type ShutdownHandler, we retrieve _observers and we do foreach only on observers
	 * and not on all attributes.
	 */
	public function getIterator(){
		return $this->_observers;
	}
	/**
	 * method that is called to catch fatal error.
	 */
	public function FatalErrorCatcher(){
		$mylastError = error_get_last();
		if (empty($mylastError) || !isset($mylastError['type'])) {
			return;
		}
		if ($mylastError['type'] !== E_ERROR && $mylastError['type'] !== E_PARSE && $mylastError['type'] !== E_COMPILE_ERROR) {
			return;
		}
		if (php_sapi_name() == 'cli') {
			$this->_wrongScript = $_SERVER['USER'].'@'.$_SERVER['HOSTNAME'].' '.$_SERVER['SCRIPT_FILENAME'];
			$this->_applicationContext = 'cli';
		}
		else {
			$this->_wrongScript = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
			$this->_applicationContext = 'httpd';
		}
		$this->_errorMessage = 'PHP Fatal error catched: ' . $mylastError['message'] . ' in ' . $mylastError['file'] . ':::' . $mylastError['line'];
		$this->notify();
	}
	/**
	 * @return string accessor at _applicationContext : cli or httpd
	 */
	public function getApplicationContext(){
		return $this->_applicationContext;
	}
	/**
	 * @return string accessor at _errorMessage : message, with line and text on error.
	 */
	public function getErrorMessage(){
		return $this->_errorMessage;
	}
	/**
	 * @return string accessor at _wrongScript : name of script called that generate error.
	 */
	public function getWrongScript(){
		return $this->_wrongScript;
	}
}
?>