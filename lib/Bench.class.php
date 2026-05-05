<?php
/**
 * Bench class provide timers and memory usage bench
 */
class Bench {
	/**
	 * @var array
	 */
	private static $startedTimers = array();
	/**
	 * @var array
	 */
	private static $startedMemoryBenchs = array();
	
	/**
	 * Bench is a static class and it must not be instanciated
	 */
	private function __construct(){}
	
	/**
	 * Start a new timer. Return false if it has already been started, else true.
	 * @param string $timerName
	 * @return bool
	 */
	public static function startTimer($timerName){
		$isTimerStarted = false;
		if(!isset(self::$startedTimers[$timerName])){
			self::$startedTimers[$timerName] = microtime(true);
			$isTimerStarted = true;
		}
		return $isTimerStarted;
	}
	
	/**
	 * Get the current timer value. Return false if the timer hasn't been started.
	 * @param string $timerName
	 * @return float
	 */
	public static function getTimer($timerName){
		$currentValue = false;
		if(isset(self::$startedTimers[$timerName])){
			$currentValue = microtime(true) - self::$startedTimers[$timerName];
		}
		return $currentValue;
	}
	
	/**
	 * Stop the timer. Return false if it hasn't been started, else return the current timer value.
	 * @param string $timerName
	 * @return float
	 */
	public static function stopTimer($timerName){
		$lastValue = false;
		if(isset(self::$startedTimers[$timerName])){
			$lastValue = self::getTimer($timerName);
			//unset(self::$startedTimers[$timerName]);
		}
		return $lastValue;
	}
	
	/**
	 * Start a new memory bench. Return false if it has already been started, else true.
	 * @param string $memoryBenchName
	 * @return bool
	 */
	public static function startMemoryBench($memoryBenchName){
		$isMemoryBenchStarted = false;
		if(!isset(self::$startedMemoryBenchs[$memoryBenchName])){
			self::$startedMemoryBenchs[$memoryBenchName] = memory_get_usage(true);
			$isMemoryBenchStarted = true;
		}
		return $isMemoryBenchStarted;
	}
	
	/**
	 * Get the current memory bench value. Return false if it hasn't been started.
	 * @param string $memoryBenchName
	 * @return float
	 */
	public static function getMemoryBench($memoryBenchName){
		$currentValue = false;
		if(isset(self::$startedMemoryBenchs[$memoryBenchName])){
			$currentValue = memory_get_usage(true) - self::$startedMemoryBenchs[$memoryBenchName];
		}
		return $currentValue;
	}
	
	/**
	 * Stop the memory bench. Return false if it hasn't been started, else return the current value.
	 * @param string $memoryBenchName
	 * @return float
	 */
	public static function stopMemoryBench($memoryBenchName){
		$lastValue = false;
		if(isset(self::$startedMemoryBenchs[$memoryBenchName])){
			$lastValue = self::getMemoryBench($memoryBenchName);
			//unset(self::$startedMemoryBenchs[$memoryBenchName]);
		}
		return $lastValue;
	}
}
?>