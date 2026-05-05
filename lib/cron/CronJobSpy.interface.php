<?php
/*
 * 2009-12-14 06:14:09|testlaurent.php|START
 */

error_reporting(E_ALL);
ini_set("display_errors", 1);

include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/lib/cron/CronJobSpy.conf.php');

/*
 * change date format
 * 2009-12-14 00:00:00 to Nov 28 2009 09:00:00
 */
function adaptDateFormat($timestampEvent) {
	return date("M d Y H:i:s", $timestampEvent); 
}

function calculteDateStart($dateEvent) {
	return substr($dateEvent,0,-8) . ' 00:00:00';
}

function calculteDateStop($dateEvent) {
	return date("M d Y H:i:s");
}

function isDuration($eventAction) {
	if (array_key_exists('S',$eventAction)) {
		if (array_key_exists('E',$eventAction)) {
			if (abs($eventAction['E'] - $eventAction['S']) > 60) {
				return true;
			}
			else {
				return false;
			}
		}
		else {
			return false;
		}
	}
	else {
		return false;
	}
}

$arrayLog = array();

$_log = new GestionLog();
$logFilePath = 'cronLog/cronOfTheMonth_' . date('Ym') . '.txt';
$completeLogFilePath = $_log->generateFileFullPath($logFilePath, 'Monthly');

// read file log
$linesLog = file($completeLogFilePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);


// create array log
foreach($linesLog as $lineLog) {
	
	@list($dateLog, $scriptLog, $actionLog) = @explode('|', $lineLog);
	@list($nameScriptLog, $jobScriptLog, $idScriptLog) = @explode('#', $scriptLog);

	$arrayLog[$nameScriptLog][$jobScriptLog][$idScriptLog][$actionLog] = preg_replace("/[^0-9]/", "", $dateLog);

}

$xml = '<data>';

$trackNum = 1;

foreach($arrayLog as $scriptName => $eventLogList) {
	
	if (!in_array($scriptName, $excludeScriptForSpy)) {
		
		$oldTitleTime = 0;
		
		foreach($eventLogList as $eventName => $eventLog) {
			
			$countTitle = 0;
			
			if ($eventName == 'I') {
				$eventName = $scriptName;
			}
			else {
				$eventName = $scriptName . '(' . $eventName . ')';
			}
	
			foreach($eventLog as $eventAction) {

				$noStart = false;
				$noStop = false;
				
				if (!array_key_exists('S',$eventAction) && array_key_exists('E',$eventAction)) {
					$eventAction['S'] = $eventAction['E'] - 61;
					$noStart = true;
				}
	
				if (!array_key_exists('E',$eventAction) && array_key_exists('S',$eventAction)) {
					$eventAction['E'] = $eventAction['S'] + 61;
					$noStop = true;
				}

				if (isDuration($eventAction)) {

					$xml .= '
			<event ';
	
					if (array_key_exists('S',$eventAction)) {
						$xml .= '
						start="'.adaptDateFormat($eventAction['S']).' GMT"';		// S: start
					}
					else {
						$xml .= '
						start="'.calculteDateStart(adaptDateFormat($eventAction['E'])).' GMT"';		//E: end
					}
	
					if ($noStart) {
						$xml .= '
			         color="red"';
					} else if ($noStop) {
						$xml .= '
			         color="orange"';
					}

					$xml .= '
				end="'.adaptDateFormat($eventAction['E']).' GMT"';			//E: end
					$xml .= '
		         isDuration="true"';
				
					if ($oldTitleTime < $eventAction['S']-3600) {
						$xml .= '			
			         title="'.$eventName.'"';
						$oldTitleTime = $eventAction['S'];
					}
				
						$xml .= '
			         trackNum="'.$trackNum.'"
			         >script: '.$eventName;

			        if ($noStart) {
						$xml .= ' (manque le log du start)';
					} else if ($noStop) {
						$xml .= ' (manque le log du stop)';
					}
			         
					$xml .= '
			</event>
		';
				}
				$countTitle++;
			}
			$trackNum++;

		}
	}
}
$xml .= '</data>';

// output
Header("content-type: application/xml");
echo $xml;
?>
