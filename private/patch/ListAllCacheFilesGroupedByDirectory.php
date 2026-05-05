<?php
/**
 * Created on : July 15, 2010
 * ~ BW ~
 *
 * List all cache files, grouped by directory,  for each date.
 * It will be looked like :
 * Elementxxx
 * Array
 * (
 * 		[dd-mm-yyyy] => count of files,
 * 		[dd-mm-yyyy] => count of files
 * )
 *
 * Ex : php -q -f /home/dirind/www/devs/private/patch/ListAllCacheFilesGroupedByDirectory.php ne devs
 */
	if( !isset($argv[1]) && !isset($argv[2]) ){
		die('Incomplete parameters !!');
	}

	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];

	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");

	//==================================================================================================================================
	//											LIST ALL FILES IN DIRECTORY
	//==================================================================================================================================
	function scan_directory_recursively($directory, & $directoryTree){
		if (mb_substr($directory, -1, NULL, PROJECT_CHARSET) == '/' ){
			$directory = mb_substr($directory, 0, -1, PROJECT_CHARSET);
		}
		if( !file_exists($directory) || !is_dir($directory) ){
			return false;
		}
		elseif( is_readable($directory) ){
			$dirList = opendir($directory);
			while( $file = readdir($dirList) ){
				if( $file != '.' && $file != '..' ){
					$path = $directory.'/'.$file;
					if( is_readable($path) ){
						if(is_dir($path)){
							scan_directory_recursively($path, $directoryTree);
						}
						elseif(is_file($path)){
							$lastModifiedDate = date('d-m-Y' ,filemtime($path));
							$directoryTree[$lastModifiedDate]['count']++;
							//$directoryTree[$lastModifiedDate][] = $path;
						}
					}
				}
			}
			closedir($dirList);
			return true;
		}
		else{
			return false;
		}
	}


	//==================================================================================================================================
	//														CRON ACTION
	//==================================================================================================================================
	$directoryList = array();

	$directoryPath = '/home/dirind/www/'.$SITE_NAME.'/cache_'.$SITE_ID;
	if( is_dir($directoryPath) ){
		if( $dir = opendir($directoryPath) ){
			while (($file = readdir($dir)) !== false ){
				if( is_dir($directoryPath.'/'.$file) && preg_match('/^Element(.*)/', $file) ){
					$directoryTree = array();
					if( scan_directory_recursively($directoryPath.'/'.$file, $directoryTree) ){
						ksort($directoryTree);
						foreach($directoryTree as $date => $data){
							$directoryTree[$date] = $data['count'];
							unset($data['count']);
						}
						$directoryList[$file] = $directoryTree;
						echo "\n".$file."\n";
                            var_export($directoryList[$file]);
						echo "\n";
					}
				}
			}
		}
		closedir($dir);
	}

?>