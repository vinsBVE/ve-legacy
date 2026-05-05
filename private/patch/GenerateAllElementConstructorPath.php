<?php
/**
 * Created on : November 25, 2010
 * @author: Betti Wu
 * 
 * GOAL
 * create cache file :
 * # home/dirind/www/xxx/data_xx/ElementPathAndConstructorList.inc.php
 * content :
 * $elementList = array(
 * 		'ElementProduct' => array(
 * 									'path' => '/scripts/Element/ElementUnit/ElementProduct.class.php',
 * 									'constructor' => array(productId, language)
 * 							),
 * 		.......
 * );
 * 
 * 
 * RUN : php -q -f /home/dirind/www/devs/private/patch/GenerateAllElementConstructorPath.php ne devs
 */

	if( !isset($argv[1]) && !isset($argv[2]) ){
		die("Missing Parameters!!");
	}
	
	$SITE_ID 			= $argv[1];
	$SITE_NAME 			= $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");

########################################################################################################################################
#												FUNCTION NEEDED TO RUN TASK															   #
########################################################################################################################################

	/**
	 * Grab element path and constructor
	 * @param string $dirPath : Directory to be listed
	 * @param array $elementPathList : List of element path
	 * @param array $elementDetailList : List of element parent and constructor
	 */
	function trackElementPathAndDetail($dirPath, &$elementPathList, &$elementDetailList){
		$directory = opendir($dirPath);
		while(($file = readdir($directory)) !== false){
			$path = $dirPath.'/'.$file;
			if(in_array($file, array('.', '..'))){
				continue;
			}
			if(is_dir($path)){
				trackElementPathAndDetail($path, $elementPathList, $elementDetailList);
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

	function grabClassConstructor($elementDetailList, $element, &$constructor){
		if($elementDetailList[$element]['constructor'] === 'see parent'){
			grabClassConstructor($elementDetailList, $elementDetailList[$element]['parent'], $constructor);
		}
		else{
			$constructor = $elementDetailList[$element]['constructor'];
		}
	}
	
########################################################################################################################################
#														TASK RUNNING 																   #
########################################################################################################################################
	
	// Grab path & constructor
	$elementPathList = array();
	$elementDetailList = array();
	$dirPath = Application::getPathBeginning().'/scripts/Element';
	trackElementPathAndDetail($dirPath, $elementPathList, $elementDetailList);
	
	// Grab exact constructor for each Element
	$elementConstructor = array();
	foreach($elementDetailList as $elementName => $detail){
		if(!isset($detail['constructor'])){
			$elementDetailList[$elementName]['constructor'] = 'see parent';
		}
		grabClassConstructor($elementDetailList, $elementName, $elementDetailList[$elementName]['constructor']);
		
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
	$filePointer = fopen(Application::getPathBeginning().'/data_'.$SITE_ID.'/ElementPathAndConstructorList.inc.php', 'w+');
	fwrite($filePointer, "<?php\n\n\$elementList = array(\n");
	foreach($elementPathList as $elementName => $path){
		$arrayContent[] = "\t'$elementName' => array('path' => '$path', 'constructor' => $elementConstructor[$elementName])";
	}
	fwrite($filePointer, implode(",\n", $arrayContent));
	fwrite($filePointer, "\n);\n\n?>");
	fclose($filePointer);
?>