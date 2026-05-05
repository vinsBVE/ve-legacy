<?php
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
/**
 * A very simple listener, to send a mail with error message when there is a fatal error.
 */
class FatalErrorMailSenderObserver implements SplObserver{
	private $_to;
	public function __construct($to){
		$this->_to = (string)$to;
	}
	public function update(SplSubject $errorHandler){
		$updateDatabase=false;
		$sendAMail=true;
		$IDLogFatalError=null;
		$message=$errorHandler->getErrorMessage();
		$hash=md5($message);
		$queryExist="SELECT IDLogFatalError,AlreadySendedLogFatalError FROM LogFatalError WHERE HashLogFatalError='".$hash."';";
		$resultE=mysql_load_balanced_query($queryExist);
		if($resultE && $row=mysql_fetch_array($resultE)){
			if($row['AlreadySendedLogFatalError']==0){
				$updateDatabase=true;
				$IDLogFatalError=$row['IDLogFatalError'];
			}
			else{
				$sendAMail=false;
			}
		}
		$subject = 'Signalement d\'une erreur fatale provoquée ';
		$message='';
		if($errorHandler->getApplicationContext()=='httpd'){
			$subject .='par un accès a une page web';
		}
		else if ($errorHandler->getApplicationContext()=='cli'){
			$subject .='par un script en ligne de commande';
		}
		else{
			$subject .='dans un contexte inconnu';
		}
		$wrongScript=$errorHandler->getWrongScript();
		if(!empty($_SERVER['HTTP_REFERER'])){
			$message.="\n".'On a un referer : '.$_SERVER['HTTP_REFERER']."\n\n";
		}
		if(!empty($wrongScript)){
			$message.="\n".'Origine de l\'erreur : '.$wrongScript."\n\n";
		}
		$message.='Erreur : '.$errorHandler->getErrorMessage();
		$message.="\n\n";
		$message.="\$_SERVER:\n";
		$message.=print_r($_SERVER, 1);
		$message.="\n\n";
		$message.="\$argv:";
		$message.=print_r($argv, 1);

		if($sendAMail==true){
			include_once(Application::getPathBeginning().'/lib/LogManager/LogManager.class.php');
			$monLogger = new LogManager();
			$monLogger->setLogMsgBrut(true);
			$monLogger->log($message, "ERROR");
			
			if($updateDatabase==true && !is_null($IDLogFatalError)){
				$queryUpdate="UPDATE LogFatalError SET AlreadySendedLogFatalError=1 WHERE IDLogFatalError=".$IDLogFatalError.";";
				$resultU=mysql_load_balanced_query($queryUpdate);
			}
		}
	}
}
?>
