<?php
/*
 * Save cron job activity in log file like that:
 * '2009-12-01 18:10:05|TransformLogHisto.php|STOP'
 * 
 */

include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');

class CronJobSpy {
	
	private $spyScriptName;
	private $spyStopped;
	private $spyJobName;
	
	public function __construct($job='I') {
		global $SITE_NAME, $SITE_ID;
		$this->siteName = $SITE_NAME;
		$this->siteId = $SITE_ID;
		
		include_once('/home/dirind/www/'.$this->siteName.'/lib/cron/CronJobSpy.conf.php');
		$this->spyExcludeScriptForSpy = $excludeScriptForSpy;
		
		$scriptPath = explode('/', $_SERVER["SCRIPT_NAME"]);
		$this->spyScriptName = str_replace('.php', '', end($scriptPath)) ;
		
		$this->spyStopped = false;
		$this->spyJobName = $this->spyScriptName.'#'.$job.'#'.time();
		$this->startJob();
	}

	public function __destruct() {
		if (!$this->spyStopped) {
			$this->stopJob();
		} 
	}
	
	private function startJob(){
		$this->_writeJobLog('S');
	}

	public function stopJob(){
		$this->_writeJobLog('E');
		$this->spyStopped = true;
	}
	
	private function logTrace($activity) {
		return time() . '|' . $this->spyJobName . '|' . $activity . "\n";
	}
	
	private function _writeJobLog($activity) {
		if (!in_array($this->spyScriptName, $this->spyExcludeScriptForSpy)) {
			
			$logDirPath = '/home/dirind/www/logs/'.$this->siteId.'/' . $this->siteName . '/Monthly/cronLog';
			if (!is_dir($logDirPath)) {
				mkdir($logDirPath);
				chmod($logDirPath, 0777);
			}
			
			$logFilePath = $logDirPath . '/cronOfTheMonth_' . date('Ym') . '.txt';
			file_put_contents($logFilePath, $this->logTrace($activity), FILE_APPEND);
		}
	}
}
?>