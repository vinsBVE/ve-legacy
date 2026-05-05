<?php
/**
 * Implementation of design pattern Observer  
 * http://en.wikipedia.org/wiki/Observer_pattern
 */
class ShutdownHandler implements SplSubject, Countable, IteratorAggregate {
	/**
	 * pattern singleton : unique instance
	 */
    protected static $_instance;
	/**
	 * list with listeners on FatalErrorHandler subject
	 */
	private $_observers = array();
	/**
	 * Using SplObjectStorage because it's more practice
	 */
    protected function __construct(){
		$this->_observers = new SplObjectStorage();
    }
    /**
     * singleton pattern
	 * @return ShutdownHandler instance alredy created or create an instance if not already created
     */
	public static function getInstance(){
		if(self::$_instance == null) {
			self::$_instance = new self;
		}
		return self::$_instance;
    }
	/**
	 * Add an observer
	 * @param SplObserver $obs implement interface SplObserver
	 * @return ShutdownHandler $this
	 */
	public function attach(SplObserver $obs){
		$this->_observers->attach($obs);
		return $this;
	}
	/**
	 * Remove an observer
	 * @param SplObserver $obs implement interface SplObserver
	 * @return ShutdownHandler $this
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
	 * to know number of observers
	 * @return int count of observers
	 */
	public function count(){
		return count($this->_observers);
	}
	/**
	 * to start service (attach method notify with event "shutdown")
	 * @return ShutdownHandler $this
	 */
	public function start(){
		register_shutdown_function(array($this,'notify'));
		return $this;
	}
}
?>