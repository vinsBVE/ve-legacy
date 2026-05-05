<?php

require_once('/home/dirind/www/www/restricted/libFun.inc.php');
include_once('/home/dirind/www/www/const/application.const.php');
require_once('/home/dirind/www/www/restricted/lib/PHPExec.class.php');
require_once('/home/dirind/www/www/scripts/Validator/Validator.class.php');
require_once('/home/dirind/www/www/restricted/lib/LibPath.class.php');
/**
 *
 * Goal of this class is to manage Elements cache rebuild AND the dependencies
 * Few rules to follow:
 *   - the class can't be instanciated, it's more a list of functions + some persistent arguments along the script execution
 *   - All methods must be protected except rebuildXXX methods and "tools" methods, that are called as static method
 *   - LibCache must contains for each kind of Element:
 *      - one public static method, named as "rebuildCache_ElementClassName"
 *      - one public static method, named as "rebuildCache_ElementClassName"
 *
 * @author Vincent
 *
 */
class LibCache {

	protected static $_debugMode = -1;
	protected static $_errors = array();
	protected static $_showLog = FALSE;

	######################################
	#          TOOLS FUNCTIONS           #
	######################################

	/**
	 * Force showing log message
	 */
	public static function enableLogMessage(){
		self::$_showLog = true;
	}

	/**
	 * Hide log message
	 */
	public static function disableLogMessage(){
		self::$_showLog = false;
	}

	/**
	 * Check if inputted argv contains correct manadatory argv
	 * @param array $argvInput
	 * @param array $mandatoryArgv
	 * @return array of parameters
	 */
	public static function parseAndCheckCliArguments($mainArgv, $arrayConstructor){

		// parse main argv
		$argvList = array();
		foreach($mainArgv as $argv){
			$splittedArgv = explode('=', $argv);

			if(preg_match('/^array\[(.*)\]/', $splittedArgv[1], $match)){
				$arrayKeyValueList = explode(',', $match[1]);
				$splittedArgv[1] = 'array(';

				$ctr = 0;
				foreach($arrayKeyValueList as $arrayKeyValue)
				{
					list($key, $value) = explode(':', $arrayKeyValue);
					$splittedArgv[1] .= $key.'=>'.$value;

					$ctr++;
					if(count($arrayKeyValueList) > $ctr)
					{
						$splittedArgv[1] .= ',';
					}
				}
				$splittedArgv[1] .= ')';
				$splittedArgv[1] = str_replace(array(':','[',']'), array('=>','(',')'), $splittedArgv[1]);
			}

			if(is_null($splittedArgv[1]) or $splittedArgv[1]=='NULL'){
				$splittedArgv[1]='NULL';
			}elseif (is_numeric($splittedArgv[1])){
				//do nothing
			}elseif (empty($splittedArgv[1])){
				$splittedArgv[1] = '""';
			}else{
				$splittedArgv[1] = '"'.$splittedArgv[1].'"';
			}

			if(preg_match('/^array\((.*)\)/', $splittedArgv[1])===FALSE)
			{
				$splittedArgv[1] = '\''.$splittedArgv[1].'\'';
			}

			$argvList[] = $splittedArgv[1];
		}

		if(is_array($arrayConstructor) && !empty($arrayConstructor)){
			// check how many mandatory paramaters
			$optionalParameters = array_diff(array_values($arrayConstructor), array('mainParam'));
			$totalMainParams = count($arrayConstructor) - count($optionalParameters);
			// check if parameters are complete
			if( count($argvList) < $totalMainParams ){
				throw new Exception('Parameters incomplete.');
			}
			else {
				$parameter = array();
				$index = 0;
                $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
				foreach($arrayConstructor as $constructor => $value){
					if (isset($argvList[$index])) {
                        $key = $textCleaningHelper->ucFirst($constructor);
						$parameter[$key] = $argvList[$index];
					}
					$index++;
				}
			}
		}
		else{
//			LogManager::backtrace();
			throw new Exception('Class name is not registered. Please check if class name is valid.');
		}

		return $parameter;
	}

	/**
	 * Store the initial value of DEBUG -
	 */
	public static function saveCacheMode(){
		self::$_debugMode = Application::getRequestParameterValue('DEBUG');
	}

	/**
	 * Force DEBUG=1
	 */
	public static function forceCacheMode(){
		Application::setDebug(true);
	}

	/**
	 * Reset DEBUG to it's initial value
	 */
	public static function resetCacheMode(){
		Application::setDebug(null);
	}

	/**
	 * force onDelete = true
	 */
	public static function forceNoInitMode(){
		Application::setOnDelete(true);
	}

	/**
	 * reset onDelete
	 */
	public static function resetNoInitMode(){
		Application::setOnDelete(false);
	}

	/**
	 * Error management
	 */
	public static function appendException($message, $exception=false){
		echo '[ERROR]: '.$message."\n";
		self::$_errors[] = array($message, $exception);
	}

	/**
	 * Basic log function
	 */
	public static function log($msg, $newline=false, $level=0){

		if(self::$_showLog){
			$offset = str_repeat('   ', $level);
			if($newline){
				echo "\n";
			}
			echo $offset.$msg.' ';
		}
	}

	/**
	 * TODO
	 * @param String $method    The kind of report
	 */
	public function reportErrors($method='text'){
		switch ($method){
			case 'email':

			break;

			default:
				echo 'Invalid reporting type ('.$method.'), "text" chosen'."\n";
			case 'text':

			break;
		}

	}

	/**
	 *
	 * An abstraction method to exec the cache scripts and mostly manage the output of thoses scripts
	 * @param String $_cmd The cache command to launch
	 */
    public static function _execCacheCommand($_cmd){
		$out = false;
		$err = false;
		PHPExec::run($_cmd, $out, $err);
		$return = array(
			'error' 	=> false,
			'return'	=> ''
		);
		if(!$err){
    		$return['error'] = false;
    		$return['return'] = end($out);
    	}else{
    		$return['error'] = true;
    		$return['return'] = $out;
    	}
    	return $return;
    }


	/**
	 * Remove duplication on multi-dimensional array
	 * @param array $listOfArrayParameter
	 * @return unique array
	 */
	protected static function removeDuplication($listOfArrayParameter){
		$return = $listOfArrayParameter;
		if(is_array($listOfArrayParameter) && !empty($listOfArrayParameter)){
			$uniqueParameter = array();
			$uniqueIndexList = array();

			foreach($listOfArrayParameter as $index => $arrayParameter){
				$parameterValues = array_values($arrayParameter);
				foreach($parameterValues as $i => $value){
					if(is_array($value)){
						$parameterValues[$i] = implode(', ', array_values($value));
					}
				}

				$parameterInString = implode(', ', $parameterValues);
				if(array_search($parameterInString, $uniqueParameter) === false){
					$uniqueParameter[] = $parameterInString;
					$uniqueIndexList[] = $index;
				}
			}

			unset($uniqueParameter);

			$return = array();
			foreach($listOfArrayParameter as $index => $arrayParameter){
				if(array_search($index, $uniqueIndexList) !== false){
					$return[] = $arrayParameter;
				}
			}
		}
		return $return;
	}

	/**
	 * Get language
	 * @param array $parameter
	 * @return array
	 */
	protected static function getCacheLanguage($parameter){
		if(array_key_exists('language', $parameter)){
			if($parameter['language'] === true){
				$languagesArray = Application::getAllLanguage();
			}
			else{
				$languagesArray = array($parameter['language']);
			}
		}
		if(!is_array($languagesArray)) {
			$languagesArray = array();
		}
		return $languagesArray;
	}

	/**
	 * Delete cache file for all languages
	 * @param string $elementClassName
	 * @param array $classParameter
	 * @param bool $deleteDependenciesCache
	 */
	public static function deleteElementCache($elementClassName, $classParameter, $deleteDependenciesCache=false){
		self::log('deleteCache_'.$elementClassName, true);
		$classParameter = self::removeDuplication($classParameter);
		$elementDetail = LibPath::getElementClassPathAndConstructor($elementClassName);
		include_once(Application::getPathBeginning().$elementDetail['path']);

		$total = count($classParameter);
		foreach($classParameter as $index => $parameter){
			if(is_array($parameter) && !empty($parameter)){
    			if(count($parameter) == 1){
    				$ID = '[language]';
    			}
    			else{
    				if(key($parameter) == 'language'){
    					next($parameter);
    				}
    				$ID = $parameter[key($parameter)];
    				reset($parameter);
    			}
    		}
    		self::log('#'.str_pad($ID, 10, ' ').'    -    '.++$index.' / '.$total, true);

    		$languagesArray = self::getCacheLanguage($parameter);
    		// delete element cache for all languages
    		foreach ($languagesArray as $language){
    			self::log($language, false, 0);
    			self::forceNoInitMode();
				$parameter['language'] = $language;
				eval('$objElement = new '.$elementClassName.'('.implode(",", array_values($parameter)).');');
				$cacheFilePath = $objElement->getCacheFilePath();
				@unlink($cacheFilePath);
				self::resetNoInitMode();
    		}
		}
		self::log('deleteCache_'.$elementClassName.' [DONE]', true);
	}


	/*
	 * Transform unique parameters list to list of parameters
	 */
	public static function sanitizeParameters($classParametersArray){
		if($classParametersArray){
			$ok = true;
			$keys = array_keys($classParametersArray);
			foreach($keys as $k){
				if(!is_int($k)){
					$ok = false;
					break;
				}
			}
			if(!$ok){
				$classParametersArray = array($classParametersArray);
			}
		}
    	$classParametersArray = self::removeDuplication($classParametersArray);
    	if(!$classParametersArray){
    		$classParametersArray = array(array());
    	}

    	return $classParametersArray;
	}


	/**
	 * Rebuild cache for all languages and its dependent cache(s)
	 * @param string $elementClassName
	 * @param array $classParametersArray
	 * @param bool $rebuildDependenciesCache, if true, dependent cache(s) will also be rebuilt
	 */
    public static function rebuildElementCache($elementClassName, $classParametersArray=false, $rebuildDependenciesCache=true, $classHistoryCall=array(), $level=0){
		$time_start = microtime(true);
    	//Store all the previously rebuilded classes, to avoid circular references such as ElementProduct->ElementKW->ElementProduct->....
    	if(!in_array($elementClassName, $classHistoryCall)){
	    	$classHistoryCall[] = $elementClassName;
			self::log('rebuildCache_'.$elementClassName, true, $level);
			//$classParameter is supposed to be an array of constructors
			$classParametersArray = self::sanitizeParameters($classParametersArray);

	    	//The amount of object to rebuild
	    	$total = count($classParametersArray);
	    	$objectDependencies = array();

	    	//Rebuild each Object
	    	foreach($classParametersArray as $index => $parameters){
				//For log purpose
	    		if(is_array($parameters) && !empty($parameters)){
	    			if(count($parameters) == 1){
	    				$ID = '[language]';
	    			}
	    			else{
	    				if(key($parameters) == 'language'){
	    					next($parameters);
	    				}
	    				$ID = $parameters[key($parameters)];
	    				reset($parameters);
	    			}
	    		}
	    		self::log('#'.str_pad($ID, 10, ' ').'    -    '.++$index.' / '.$total, true, $level);


	    		//Special trick to rebuild Object in all languages if "language" parameter is set to true
	    		$languagesArray = self::getCacheLanguage($parameters);
	     		foreach ($languagesArray as $language){
	    			self::log($language, false, 0);
	    			$parameters['language'] = $language;
	    			//fill array with all sub object to rebuild
	    			$tmpDependencies = unserialize(self::cacheElement($elementClassName, $parameters));
					if(is_array($tmpDependencies) and count($tmpDependencies)){
		    			foreach($tmpDependencies as $tmpClassName=>$tmpParameters){
							if(!isset($objectDependencies[$tmpClassName])){
								$objectDependencies[$tmpClassName] = array();
							}
							$tmpParameters = self::sanitizeParameters($tmpParameters);
							$objectDependencies[$tmpClassName] = array_merge_recursive($objectDependencies[$tmpClassName], $tmpParameters);
			    		}
					}
				}
	    	}

	    	//Foreach dependents Elements, rebuildCache (+ passing the history)
	    	if($rebuildDependenciesCache and count($objectDependencies)){
	    		foreach ($objectDependencies as $dependencieElementClassName => $dependencieClassParametersArray){
	    			self::rebuildElementCache($dependencieElementClassName, $dependencieClassParametersArray, $rebuildDependenciesCache, $classHistoryCall, $level+1);
	    		}
	    	}
	    	$time_taken = microtime(true) - $time_start;
    	    self::log('rebuildCache_'.$elementClassName.' [DONE in '.$time_taken.' seconds]', true, $level);


    	}else{
    		self::log('rebuildCache_'.$elementClassName.' [ABORDED - Already in history call]', true, $level);

    	}

    }

    /**
     * Rebuild element by running cron : /restricted/lib/Cache/cacheElement.php
     * @param string $elementClassName
     * @param array $classParameter
     * @return serialized array
     */
    public static function cacheElement($elementClassName, $classParameter){
    	$command = 'php -q -f '.'/home/dirind/www/www/restricted/lib/Cache/cacheElement.php';
    	// manage parameters
    	$infoParam = array();
    	$infoParam2 = array();
    	$parameters = Application::getSiteId().' '.Application::getSiteName().' className='.$elementClassName;
    	foreach($classParameter as $key => $value){
    		if(is_array($value)){
    			$arrContent = array();
    			foreach($value as $index => $val){
    				$arrContent[] = "\'$index\':$val";
    			}
    			$parameters .= ' '.$key.'=array['.implode(',', $arrContent).']';
    			$infoParam2[] = ' '.$key.'=array['.implode(',', $arrContent).']';
    			$infoParam[] = 'array('.implode(', ', $arrContent).')';
    		}
    		elseif(is_null($value)){
    			$parameters .= ' '.$key.'=NULL';
    			$infoParam2[] = ' '.$key.'=NULL';
    			$infoParam[] = $value;
    		}else{
    			$parameters .= ' '.$key.'='.$value;
    			$infoParam2[] = ' '.$key.'='.$value;
    			$infoParam[] = $value;
    		}
    	}

    	// execute command
    	$command .= ' '.$parameters;
		$resultArray = self::_execCacheCommand($command);
		if(!$resultArray['error']){
			$return = $resultArray['return'];
		}else{
			$return = false;
			$elementDetail = LibPath::getElementClassPathAndConstructor($elementClassName);
			$parameters = self::parseAndCheckCliArguments($infoParam2, $elementDetail['constructor']);
			self::appendException('Error while processing '.$elementClassName.'('.implode(', ',$parameters).'): '."\n".implode("\n", $resultArray['return']));
		}
		return $return;
    }

    protected static function rebuildCacheDependency($elementClassName, $relatedElementList){
    	self::log(">>>> rebuildCache_".$elementClassName."Dependencies", true, $level);
    	if($relatedElementList){

    		$count = 1;
    		$total = count($relatedElementList);
    		$arrOutput = array();
    		foreach($relatedElementList as $className => $constructorList){
    			self::log('     '.$count.' / '.$total.' '.$className, true, $level);
    			foreach($constructorList as $constructor){
    				$dependenciesReturn = unserialize( self::cacheElement($className, $constructor));
    				if(is_array($dependenciesReturn)){
    					foreach ($dependenciesReturn as $dependencieClassName => $dependenciesConstructorParams){
    						if(!isset($arrOutput[$dependencieClassName])){
    							$arrOutput[$dependencieClassName] = array();
    						}
    						$arrOutput[$dependencieClassName]= array_merge($arrOutput[$dependencieClassName],$dependenciesConstructorParams);
    					}
    				}
    			}
    			$count++;
    		}
    	}
    	self::log(">>>> rebuildCache_".$elementClassName."Dependencies [DONE]", true, $level);
		return $arrOutput;
    }

	/**
	 * Clears the cache of a product by its ID and returns the command line
	 * result in an array.
	 *
	 * @param Integer $id - Product ID
	 * @param String|False $lang[optional] - Specific language to clear
	 * @return Array - the result returned by the command
	 */
	public static function clearCacheProduct($id, $lang=false) {
		global $__GLOB__;
		$elementsToRemove = '/home/dirind/www/'.Application::getSiteName().'/cache_'.Application::getSiteId().'/ElementProduct*/*/'.LibPath::getSousRepWithId($id).'/'.$id.'.inc.php';
		if(mb_strlen($lang, PROJECT_CHARSET)) {
			$elementsToRemove = str_replace('*/*', '*/'.$lang, $elementsToRemove);
		}
		$cmd = 'rm -f '.$elementsToRemove;
		$out = array();
		return PHPExec::run($cmd, $out);
	}

	public static function clearCacheCompanyProduct($id, $lang=false) {
		global $__GLOB__;
		$elementsToRemove = '/home/dirind/www/'.Application::getSiteName().'/cache_'.Application::getSiteId().'/ElementListCompanyProduct*/*/'.LibPath::getSousRepWithId($id).'/'.$id.'.inc.php';
		if(mb_strlen($lang, PROJECT_CHARSET)) {
			$elementsToRemove = str_replace('*/*', '*/'.$lang, $elementsToRemove);
		}
		$cmd = 'rm -f '.$elementsToRemove;
		$out = array();
		return PHPExec::run($cmd, $out);
	}

}
?>
