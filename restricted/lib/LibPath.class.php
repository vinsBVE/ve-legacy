<?php
class LibPath {
	private function __construct() {}



	static public function listDirectory( $path, $recusive=false, $level = 0 ){
		$fileList=array();
	    $ignore = array( 'cgi-bin', '.', '..', '.svn' );
	    $dh = @opendir( $path );
	    while( false !== ( $file = readdir( $dh ) ) ){
	        if( !in_array( $file, $ignore ) ){
				$pathFile = $path.'/'.$file;
				if( is_dir( $pathFile ) ){
					$fileList[] = $pathFile.'/';
					if($recusive){
						$subPath = self::listDirectory($pathFile, $recusive, $filter, $level+1, $fileList);
						$fileList = array_merge($fileList, $subPath);
					}
				} else {
					$fileList[] = $pathFile;
				}
	        }
	    }
	    closedir( $dh );
	    return $fileList;
	}



	/**
	 * Return the base path.
	 *
	 * @TODO replace Application::getPathBeginning() occurrences by LibPath::getBasePath()
	 * @return string
	 */
	public static function getBasePath() {
		return Application::getPathBeginning();
	}

	// {{{ Pictures paths
	/**
	 * Return the path to an announce picture
	 *
	 * @param int    $id   Announce id
	 * @param string $size Picture size
	 * @param int    $i    Picture number
	 * @return string
	 */
	public static function getAdPicture($id, $size, $num) {
		return self::getBasePath().'/images_'.Application::getSiteId().'/annonces-'.$size.'/'.$id.'_'.$num.'.jpg';
	}

	/**
	 * retourne le sous-repertoire dans lequel sera l'element selon son id
	 *
	 * @static
	 * @param string $id
	 * @return string
	 */
    public static function getSousRepWithId($id) {
		$longueurID = mb_strlen($id, PROJECT_CHARSET);
		$nomSousRep = array();
		for($i=1; $i<3; $i++) {
			if($i <= $longueurID) {
				//on recupere le ieme dernier caractere (chiffre ou lettre) de l'id
				$sousRepSelonId = mb_strtolower(mb_substr($id, -$i, 1, PROJECT_CHARSET), PROJECT_CHARSET);
				if(!preg_match('/[0-9a-z]/', $sousRepSelonId)) {
					$sousRepSelonId = '0';
				}
			} else {
				$sousRepSelonId = '0';
			}
			$nomSousRep[] = $sousRepSelonId;
		}
		return implode('/', $nomSousRep);
	}

	// }}


	#####################################################################################################################
	#									ALL ELEMENT CLASSES PATH AND CONSTRUCTOR										#
	#####################################################################################################################


	/**
	 * Grab element path and constructor
	 * @param string $dirPath : Directory to be listed
	 * @param array $elementPathList : List of element path
	 * @param array $elementDetailList : List of element parent and constructor
	 */
	protected static function trackElementPathAndDetail($dirPath, &$elementPathList, &$elementDetailList){
		$directory = opendir($dirPath);
		while(($file = readdir($directory)) !== false){
			$path = $dirPath.'/'.$file;
			if(in_array($file, array('.', '..', '.svn'))){
				continue;
			}
			if(is_dir($path)){
				self::trackElementPathAndDetail($path, $elementPathList, $elementDetailList);
			}
			else{
				if(preg_match('/\/([^\/]+)\.class\.php/', $path, $match)){
					$lines = file($path);
					foreach($lines as $index => $line){
						if(preg_match('/class\s'.$match[1].'\sextends\s([^\s{]+)/', preg_replace('/(\s){1,}/', ' ', trim($line)), $matches)){
							$elementDetailList[$match[1]]['parent'] = trim($matches[1]);
						}
						if(preg_match('/function\s__construct([^\{]+)/', $line, $matches)){
							$elementDetailList[$match[1]]['constructor'] = str_replace(array('(',')','array'), array('','','array()'), trim($matches[1]));
						}
					}
					$elementPathList[$match[1]] = str_replace(Application::getPathBeginning(), '', $path);
				}
			}
		}
		closedir($directory);
	}

	/**
	 * Goal : grab exact constructor and call recursively function grabClassConstructor
	 *        if list of constructor parameters stated on parent(s) of current element class
	 * @param array $elementDetailList
	 * @param string $element, name of Element Class
	 * @param string $constructor, string of constructor parameters
	 */
	protected static function grabClassConstructor($elementDetailList, $element, &$constructor){
		if($elementDetailList[$element]['constructor'] === 'see parent'){
			self::grabClassConstructor($elementDetailList, $elementDetailList[$element]['parent'], $constructor);
		}
		else{
			$constructor = $elementDetailList[$element]['constructor'];
		}
	}

	/**
	 * Create cache file : /home/dirind/www/xxx/data_xx/ElementPathAndConstructorList.inc.php which look like
	 *                     $elementList = array(
	 *                     		elementClassName1 => array( 'path' => xxx, 'constructor' => array(parameters) ),
	 *                     		elementClassName2 => array( 'path' => xxx, 'constructor' => array(parameters) ),
	 *                     		....
	 *                     )
	 */
	protected static function createElementPathAndConstructorListCache(){
		// Grab path & constructor
		$elementPathList = array();
		$elementDetailList = array();
		$dirPath = Application::getPathBeginning().'/scripts/Element';
		self::trackElementPathAndDetail($dirPath, $elementPathList, $elementDetailList);

		// Grab exact constructor for each Element
		$elementConstructor = array();
		foreach($elementDetailList as $elementName => $detail){
			if(!isset($detail['constructor'])){
				$elementDetailList[$elementName]['constructor'] = 'see parent';
			}
			self::grabClassConstructor($elementDetailList, $elementName, $elementDetailList[$elementName]['constructor']);

			$arrayParams = array();
			$splittedConstructor = explode(',', $elementDetailList[$elementName]['constructor']);
			foreach($splittedConstructor as $index => $parameter){
				$parameter = str_replace('$', '', trim($parameter));
				if(preg_match('/([^=]+)[\s=]{1,}(.*)/', $parameter, $match)){
					$arrayParams[] = "'$match[1]'  => $match[2]";
				}
				else{
					$arrayParams[] = "'$parameter' => 'mainParam'";
				}
			}
			$elementConstructor[$elementName] = "array(".implode(', ', $arrayParams).")";
		}

		// Create cache
		$arrayContent = array();
		$filePointer = fopen(Application::getPathBeginning().'/data_'.Application::getSiteId().'/ElementPathAndConstructorList.inc.php', 'w+');
		fwrite($filePointer, "<?php\n\n\$elementList = array(\n");
		foreach($elementPathList as $elementName => $path){
			$arrayContent[] = "\t'$elementName' => array('path' => '$path', 'constructor' => $elementConstructor[$elementName])";
		}
		fwrite($filePointer, implode(",\n", $arrayContent));
		fwrite($filePointer, "\n);\n\n?>");
		fclose($filePointer);
	}

	/**
	 * Grab Element Class path and constructor
	 *
	 * RULE :
	 * # Create cache file if it doesn't exist
	 * # If cache file exists, get the time different between Element script and cache file
	 * # If Element is not found in array in the cache file or cache file is less up-to-date compared to Element script,
	 *   cache file will be deleted and recursively call to the same function
	 * # Otherwise, return array of path and constructor
	 *
	 * @param string $className, name of Element Class
	 * @return array ['path' => xxx, 'constructor' => array(parameters)]
	 */
	public static function getElementClassPathAndConstructor($className, $justRefreshed = false){
		$cacheFile = Application::getPathBeginning().'/data_'.Application::getSiteId().'/ElementPathAndConstructorList.inc.php';
		// Create cache if it doesn't exist
		if(!file_exists($cacheFile)){
			self::createElementPathAndConstructorListCache();
		}

		include($cacheFile);
		$isElementExist = false;
		$isFreshCacheFile = true;
		if(isset($elementList[$className])){
			$isElementExist = true;
			/*
			 * Check time different between cache file and element script
			 * (-) : means Element script is more up-to-date rather than cache file
			 * (+) : means cache file is more up-to-date rather than Element script
			 */
			$elementClassUpdatedTime = filemtime(Application::getPathBeginning().$elementList[$className]['path']);
			$cacheUpdatedTime = filemtime($cacheFile);

			$elementClassUpdatedTime = mktime(date('H', $elementClassUpdatedTime),date('i', $elementClassUpdatedTime),date('s', $elementClassUpdatedTime),date('m', $elementClassUpdatedTime),date('d', $elementClassUpdatedTime),date('Y', $elementClassUpdatedTime));
			$cacheUpdatedTime = mktime(date('H', $cacheUpdatedTime),date('i', $cacheUpdatedTime),date('s', $cacheUpdatedTime),date('m', $cacheUpdatedTime),date('d', $cacheUpdatedTime),date('Y', $cacheUpdatedTime));

			$differenceInSecond = ($cacheUpdatedTime - $elementClassUpdatedTime);

			if($differenceInSecond < 0){
				$isFreshCacheFile = false;
			}
		}

		if($isElementExist && $isFreshCacheFile){
			return $elementList[$className];
		}
		else{
			// avoid looping forever
			if($justRefreshed){
				return false;
			}
			unlink($cacheFile);
			return self::getElementClassPathAndConstructor($className, true);
		}
	}

}