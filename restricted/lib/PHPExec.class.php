<?php
/**
 * Class: PHPExec
 * Description: This class secures calls to the exec() function
 * 				by using inspection and validation techniques, and sending error information via e-mail.
 *
 * 				There are 3 static methods that handle the exec() function namely:
 * 				- run()
 * 				- detach()
 * 				- timeout()
 *
 * 				There are 4 methods that check and validate the parameters passed to this class.  The
 * 				parameteres are then logged to the $checkedParams variable when these methods are called.
 * 				Only the method escape() is found here, the rest are called from the Validator class.
 * 				The following are the methods that perform verification of the parameters:
 * 				- isValidID()
 * 				- isAbsoluteFilePath()
 * 				- escape()
 * 				- isValidLanguage()
 *
 * 				Error management is handled by the method notifyValidationError().  This method is
 * 				triggered when errors and problems are detected.  The logged parameters from the variable
 * 				$checkedParams are mailed along with the errors.
 *
 * 				Tests are found in files testPHPExecValidator.php and UnitTestPHPExec.class.php
 *
 * Date: Jul 8, 2009
 *
 */

include_once Application::getPathBeginning() . "/lib/LogManager/LogManager.class.php";
include_once Application::getPathBeginning() . "/scripts/Validator/Validator.class.php";

class PHPExec {

	/**
	 * Log parameters tested with Validator class. Also, to send a mail along with errors
	 * @var array
	 */
	public static $checkedParams = array();
	/**
	 * Variable to hold the LogManager class object
	 * @var object LogManager
	 */
	public static $logManager;
	/**
	 * The e-mail address to send the errors to
	 * @var string
	 */
	public static $mail="technical@directindustry.com";

	/**
	 * PHPExec class constructor
	 */
	function PHPExec(){
		self::setLogManager();
		//self::$mail = "technical@directindustry.com";
	}

	/**
	 * Method: run
	 * Description: This simply calls the exec() function
	 *
	 * @param string $cmd the command that will be executed
	 * @param array  &$out the result returned by the command
	 * @param int    &$err the status of the executed command
	 *
	 * @return $out the result returned by the command
	 */
	public static function run($cmd, &$out = array(), &$err = array()){
		$out2=exec($cmd,$out,$err);
		return $out2;
	}

	/**
	 * Method: detach
	 * Description: From another method named detacheExec(), this method
	 * 				changes the command and calls the exec() function
	 *
	 * @param string $cmd the command that will be executed
	 *
	 */
	public static function detach($cmd){
		if (preg_match("/\>/",$cmd)) {
			exec($cmd." &");
		}
		else {
			exec($cmd." >/dev/null &");
		}
	}

	/**
	 * Method: timeout
	 * Description: Coming from another method named exec_timeout, this method
	 * 				calls the exec() function that includes a timeout set to
	 * 				60 seconds by default
	 *
	 * @param string $cmd the command that will be executed
	 * @param array  &$out the result returned by the command
	 * @param int    &$err the status of the executed command
	 * @param int    $timeout duration of the command to finish
	 *
	 * @param bool returns true if exec finished within the time duration
	 */
	public static function timeout($cmd, &$out = false, &$err = false, $timeout = 60){
		$pipes=array();
		$descriptorspec = array(
		   0 => array("pipe", "r"),
		   1 => array("pipe", "w"),
		   2 => array("pipe", "w")
		);

		$date0 = time();
		$process = proc_open($cmd, $descriptorspec, $pipes);
		if(is_resource($process)){
			$statut_process = proc_get_status($process);
			while (is_resource($process)) {
				$date1 = time();
				$time = $date1 - $date0;
				if($time > $timeout){
					//process blocked
					fclose($pipes[0]);
					fclose($pipes[1]);
					fclose($pipes[2]);
					$err = "temps imparti ($timeout s) dépassé pour cette commande : $cmd \n";
					$nomFichierLogManager = '/home/dirind/www/logs/exec_timeout.log';
					$logManager = new LogManager();
	            	$logManager->setLogMsgBrut(true);
	            	$logManager->log("Exec_timeout : ".$err, 'WARNING', $nomFichierLogManager);
					$ppid = $statut_process['pid'];
					//on tue les fils
					$pids = preg_split('/\s+/', `ps -o pid --no-heading --ppid $ppid`);
					foreach($pids as $pid) {
						if(is_numeric($pid)) {
							//mais les petits fils d'abord
							$ss_pids = preg_split('/\s+/', `ps -o pid --no-heading --ppid $pid`);
							foreach($ss_pids as $ss_pid) {
								if(is_numeric($ss_pid)) {
									posix_kill($ss_pid, 9); //9 is the SIGKILL signal
								}
							}
							posix_kill($pid, 9); //9 is the SIGKILL signal
						}
					}

					$terminate = proc_terminate($process);
					return false;
					break;
				}
				else{
					$statut_process = proc_get_status($process);

					if($statut_process["pid"]){
						if($statut_process["running"]){
							sleep(1);
						}
						else{
							$out = stream_get_contents($pipes[1]);
							$err = stream_get_contents($pipes[2]);
							fclose($pipes[0]);
							fclose($pipes[1]);
							fclose($pipes[2]);
							proc_terminate($process);
							return true;
							break;
						}
					}
					else{
						$out = stream_get_contents($pipes[1]);
						$err = stream_get_contents($pipes[2]);
						fclose($pipes[0]);
						fclose($pipes[1]);
						fclose($pipes[2]);
						proc_terminate($process);
						//sleep(1);
						return false;
						break;
					}
				}
			}
		}
		return false;
	}

	/**
	 * Method: escape
	 * Description: This method checks for forbidden characters in a string.
	 * 				When the characters are found, a mail is sent about the
	 * 				possibility of an attack or script error.
	 *
	 * @param string $string passed string to be checked for forbidden characters
	 *
	 * @return $output string can result from escapeshellarg() function
	 */
	public function escape($string){
		if( preg_match("/&&|\||;/",$string,$match) ){
			$output = escapeshellarg($string);
			$subject = "Warning: Attack or Script Error";
			$message = "Possible attack or script error found.";
			$message.= "<br/>Found: ".$match[0];
			$message.= "<br/><br/>From string: ".$output;
			self::sendMail($subject,$message,self::$mail);
			self::addToCheckedParams("escape(".$string.")",true);
		}
		else if( !is_null($string) ){
			$output = $string;
			self::addToCheckedParams("escape(".$string.")",false);
		}
		return $output;
	}

	/**
	 * Method: notifyValidationError
	 * Description: This method logs the file name and line number when the
	 * 				function debug_backtrace() is called.  These are sent along
	 * 				with the logged parameters stored in the $checkedParams
	 * 				variable.  Then, the $checkedParams variable is set to null
	 * 				to clear any logging statements.  Mail is sent through the
	 * 				LogManager class, calling the logArray() method.
	 */
	public static function notifyValidationError(){
		self::setLogManager();
		self::setMail();
		//save name of file and line number of the call
		$debug = debug_backtrace();
		foreach($debug as $arr){
			$debugFile[] = mb_substr(strrchr($arr["file"],"/"),1, NULL, PROJECT_CHARSET);
			$debugLine[] = $arr["line"];
		}
		$tmpDebug["File"] = $debugFile;
		$tmpDebug["Line"] = $debugLine;

		//return logged parameters
		//then clear variable of logged parameters.
		//mail is sent with $checkedParams contents when logArray() is called.
		$loggedParameters = self::$checkedParams;
		$tmpMail[] = self::$mail;
		$tmpArray["Parameters"] = self::$checkedParams;
		$tmpArray["DebugBackTrace"] = $tmpDebug;
		$tmpArray['POST'] = $_POST;
		$tmpArray['GET'] = $_GET;
		$tmpArray['COOKIES'] = $_COOKIE;

		self::$logManager->setMailForLevel("INFO",$tmpMail);
		$fromUrl = '';
		if($_SERVER['SCRIPT_URI']){
			$fromUrl = ' ('.$_SERVER['SCRIPT_URI'].')';
		}
		self::$logManager->logArray("PHPExec logged parameters".$fromUrl,$tmpArray);
		self::clearCheckedParams();
	}

	/**
	 * Method: getCheckedParams
	 * Description: returns the value of the variable $checkedParams
	 *
	 * @return $checkedParams returns the value of this variable
	 */
	public static function getCheckedParams(){
		return self::$checkedParams;
	}

	/**
	 * Method: clearCheckedParams
	 * Description: sets the variable $checkedParams to null
	 */
	public static function clearCheckedParams(){
		self::$checkedParams = null;
	}

	/**
	 * Method: setLogManager
	 * Description: instantiates the LogManager class if it does not exist
	 */
	public static function setLogManager(){
		if( !isset(self::$logManager)){
			self::$logManager = new LogManager();
		}
	}

	/**
	 * Method: getLogManager
	 * Description: returns the instance of LogManager class
	 */
	public static function getLogManager(){
		return self::$logManager;
	}

	/**
	 * Method: setMail
	 * Description: checks and sets an e-mail address
	 */
	 public static function setMail($email = false){
		if( $email==false ){
			self::$mail = "technical@directindustry.com";
		}
		else{
			self::$mail = $email;
		}
	 }

	/**
	 * Method: getMail
	 * Description: returns the value of $mail
	 */
	public static function getMail(){
		return self::$mail;
	}

	/**
	 * Method: sendMail
	 * Description: calls the _sendMail method of the LogManager class
	 *
	 * @params string $subject subject heading for the mail
	 * @params string $body message to be sent
	 * @params string $mail e-mail address to be sent
	 */
	public function sendMail($subject,$body,$mail){
		self::$logManager->_sendMail($subject,$body,$mail);
	}

	/**
	 * Method: addToCheckedParams
	 * Description: logs the function name and result of the function to $checkedParams
	 *
	 * @params string $key function name used as index to $checkedParams
	 * @params string $value result of the function used
	 */
	public static function addToCheckedParams($key,$value){
		self::$checkedParams[$key] = $value;
	}

	/**
	 * Method: isValidId
	 * Description: calls the method isValidID from Validator class then calls the method
	 * 				addToCheckedParams to log the result and method called
	 *
	 * @params int $ID value to be checked
	 *
	 * @return $result returns the result of the called method
	 */
	public static function isValidID($ID){
		$result = Validator::isValidID($ID);
		self::addToCheckedParams("isValidID(".$ID.")",$result);
		return $result;
	}

	/**
	 * Method: isValidAbsolutePath
	 * Description: calls the method isValidAbsolutePath from Validator class then
	 * 				calls the method addToCheckedParams to log the result and method called
	 *
	 * @params int $path value to be checked
	 *
	 * @return $result returns the result of the called method
	 */
	public static function isValidAbsolutePath($path){
		$result = Validator::isValidAbsolutePath($path);
		self::addToCheckedParams("isValidAbsolutePath(".$path.")",$result);
		return $result;
	}

	/**
	 * Method: isValidLanguage
	 * Description: calls the method isValidLanguage from Validator class then calls the method
	 * 				addToCheckedParams to log the result and method called
	 *
	 * @params int $language value to be checked
	 *
	 * @return $result returns the result of the called method
	 */
	public static function isValidLanguage($language){
		$result = Validator::isValidLanguage($language);
		self::addToCheckedParams("isValidLanguage(".$language.")",$result);
		return $result;
	}

}

?>
