<?php
include_once('/home/dirind/www/www/scripts/time_func.php');
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

/**
 * CronJob
 * Abstract class which provide some basic useful tools to use in a CRON job
 */
abstract class CronJob {
	/**
	 * @var string
	 */
	protected $_name;
	/**
	 * @var int
	 */
	protected $_currentPid;
	/**
	 * @var int
	 */
	protected $_startTime;
	/**
	 * @var LockFile
	 */
	protected $_lockFile;
	/**
	 * @var LogFile
	 */
	protected $_logFile;
	/**
	 * @var bool
	 */
	protected $_showDebug;
	/**
	 * Daily : d-M-y-h
     * Weekly : d-M-y
     * Monthly: M-y
     * Permanent: d-M-y (won't ever be deleted, so let save it's creation date)
	 * @var frequency date
	 */
	protected $_frequency;

	/**
	 * @param string $name
	 * @param bool $showDebug [optional]
	 */
	public function __construct($showDebug = false){
		$this->_showDebug = $showDebug;
		$this->_currentPid = getmypid();
		$this->_startTime = date('d/m/Y H:i:s');
		global $SITE_NAME;
		require_once('/home/dirind/www/'.$SITE_NAME.'/lib/cron/LockFile.class.php');
		$this->_lockFile = new LockFile($this->_name.'.lock');
		$this->_initLog();
		if($this->_isLocked()){
			// si le process ne tourne plus mais qu'il existe un fichier de lock
			if(!$this->_isAlreadyRunning()){
				$this->_sendAlertMail();
				$this->_unlock();
			}
		}
	}

	public function __destruct(){
	    // on libère les ressources à la destruction de l'objet si ce n'a pas été fait
		$this->_lockFile->close();
		$this->_logFile->close();
	}

	/**
	 * Execute the job (method must be redefined)
	 */
	abstract public function execute();

	/**
	 * Return true if the job is locked, else false
	 * @return bool
	 */
	protected function _isLocked(){
		//Lock file check
		return file_exists($this->_lockFile->getPath());
	}

	/**
	 * Lock the job
	 */
	protected function _lock(){
		//creation du ficher de lock
		$this->_lockFile->init('w');
		$this->_lockFile->write($this->_currentPid);
		$this->_lockFile->close();
	}

	/**
	 * Unlock the job
	 */
	protected function _unlock(){
		// on tente de fermer le fichier si ce n'est pas fait
	    $this->_lockFile->close();

		//on supprime le fichier
		unlink($this->_lockFile->getPath());
	}

	/**
	 * Return true if the job is already running, else false
	 * @return bool
	 */
	protected function _isAlreadyRunning(){
		$isRunning = false;
		if($this->_isLocked()){
			$previousPid = exec('cat '.$this->_lockFile->getPath());
			$command = 'ps h -p '.$previousPid.' 2> /dev/null';
			$commandResult = array();
			exec($command,$commandResult);
			if(!empty($commandResult)){
				$isRunning = true;
			}
		}
		return $isRunning;
	}

	/**
	 * Initialise the log file
	 * By default the log file name is the same as the job name
	 * @param string $fileName [optional]
	 * @param string $frequency [optional]
	 * @param string $mode [optional]
	 * @param string $subPath [optional]
	 */
	protected function _initLog($subPath = false){
		$mode = 'a';
		switch($this->_frequency){
			case 'Daily':
				$fileName = $this->_name.'_'.date('d-M-y h').'.log';
				break;
			case 'Weekly':
				$fileName = $this->_name.'_'.date('d-M-y').'.log';
				break;
			case 'Monthly':
				$fileName = $this->_name.'_'.date('M-y').'.log';
				break;
			case 'Permanent':
				$fileName = $this->_name.'_'.date('d-M-y').'.log';
				break;
		}

		global $SITE_NAME;
		require_once('/home/dirind/www/'.$SITE_NAME.'/lib/cron/LogFile.class.php');
		$this->_logFile = new LogFile($fileName, $this->_frequency, $subPath);
		$this->_logFile->init($mode);
	}

	/**
	 * Write into log file
	 * @param string $content
	 */
	public function writeLog($content){
		$this->_logFile->write($content);
		if($this->_showDebug){
			echo $content;
		}
	}

	/**
	 * Send the alert mail
	 */
	public function _sendAlertMail(){
		$to = 'technical@'.make_fin_url();
		$subject = 'ATTENTION : '.$this->_name.' Problème sur un fichier de lock';
		$this->writeLog($subject."\n");
		$content = "ATTENTION : " . $this->_name . " est verrouillé par un fichier de lock,\n" .
		            "mais le process lié n'existe plus...\n" .
		            "Le script ne s'est pas arrêté  correctement, il faut investiguer.\n" .
					"Lock file : ".$this->_lockFile->getPath()."\n".
					"Log file : ".$this->_logFile->getPath()."\n".
					"Script file : ".$_SERVER['SCRIPT_FILENAME']."\n\n".
					"Le script a été lancé à ".$this->_startTime."\n";
		$moreheader = 'From:'.$this->_name.'@'.make_fin_url()."\n";
		global $SITE_NAME;
		require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
		if(mail_htmltxt($to, $subject, '', $content, $moreheader) === false){
			$this->writeLog('Sending alert mail to '.$to." failed\n");
		}
		else{
			$this->writeLog("Alert mail sended\n");
		}
	}

	public function _setName($name){
		$this->_name = $name;
	}

	public function _setFrequency($frequency){
		$this->_frequency = $frequency;
	}
}
?>
