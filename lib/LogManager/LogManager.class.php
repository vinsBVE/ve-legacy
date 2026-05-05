<?php
/**
 * class: LogManager
 * Description:
 * Une Facade qui gère nos logs
 *
 * Auteur:
 *	 Ordano Christophe aka (nosoucy) version 1.0 (05/08/2004)
 *
 * Revision:
 * _03/06/2005_
 *				- LogManager est soumis aux test unitaire see <TestOfLogManager>
 *				- Version du mail en HTML, possibilité de rajouter une trame + un logo (via fichier config)
 * _23/03/2006_
 *				- LogManager est soumis aux test unitaire see <TestOfLogManager>
 *				- Version du mail en HTML, possibilité de rajouter une trame + un logo (via fichier config)
 *
 */

/**
 * set LOGMANAGER_BASE
 */
define("LOGMANAGER_BASE", dirname(__FILE__) );

class LogManager {
    /**
     * chemin absolu de notre class
     * @var string
     */
    private $_classBaseDir  = LOGMANAGER_BASE;
    /**
     *  la version
     */
    private $_version = "0.1";
    /**
     * log des messages bruts
     */
    private $_msgBrut= false;
    /**
     * logfiles' directory
     */
    private $_logDir = null;
    private $_logDelayDir = null;

    /**
     * Instance du logger VeNg.
     *
     * @var LoggerWrapper
     */
    private $_loggerVeNg;

    /**
     * LogManager constructor
     */
    public function __construct(){
        $urlConf = $this->_classBaseDir."/conf/LogManager.conf.php";
        if( $this->_loadConfigFile( $urlConf ) == false ){
            trigger_error("LogManager> SOUCI AVEC LE CHARGEMENT DU NOTRE FICHIER DE CONFIG : $urlConf ");
        }
        else{
            $this->_initConfig();
        }
    }

    /* ---- Group: methodes privées ----- */

    /**
     * method : _loadConfigFile
     * Inclu notre fichier config
     * Parameter:
     *		 filePath(string)		- Le chemin du fichier de config
     */
    protected function _loadConfigFile( /*String*/ $filePath ){
        if(file_exists($filePath)){
            include_once($filePath);
            return true;
        }
        else{
            return false;
        }
    }

    /**
     * method: _initConfig
     * Utilisee pour loader nos variables de configuration et initialiser nos parametres
     */
    protected function _initConfig(){
        /**
         * Paramètres emails
         */
        $this->_emailArray      = $GLOBALS['lOGMANAGER_DEFAULT_EMAILS'];
        $this->_delay2sendArray = $GLOBALS['lOGMANAGER_DELAY2SEND_EMAILS'];
        $this->_titreMail       = $GLOBALS['TITRE_MAIL'];
        $this->_from  	        = mb_strtolower($GLOBALS['FROM'], PROJECT_CHARSET);
        /**
         *  l'url pour notre fichier de log.
         */
        $this->setLogDir($GLOBALS['LOGMANAGER_LOG_DIR'], "normal");
        $this->setLogDir($GLOBALS['LOGMANAGER_LOGDELAY_DIR'], "delay");
        /**
         * Paramètres du mail d'envoi (optionel)
         */
        $this->_logo            = $GLOBALS['LOGO'];
        $this->_contentTypeLogo = $GLOBALS['CONTENT_TYPE_LOGO'];
        $this->_mailHtml        = $GLOBALS['MAIL_HTML'];

        // Logger VENG qui écrit dans le fichier "/home/dirind/www/shared_veng/log/legacy.log" et envoie un email.
        $loggingService = Application::getIocComponent('LoggingService');
        $this->_loggerVeNg = $loggingService->getLogger('legacy.ErrorManager');
    }

    /**
     * method: _sendMail
     * Envoie notre message par mail
     */
    public function _sendMail( /*String*/$subject = "Mail sur un log", /*String*/$messageHtml = NULL, /*String*/$to = NULL ){
        if ( isset($messageHtml) && isset($to) ){
            $crlf    	  = "\n";
            $hdrs    	  = array(
								 'From'    => $this->_from,
								 'Subject' => $subject
            );

            // On fait le require_once ici parce que l'ioc n'est encore chargée chargé sinon.
            require_once Application::getPathBeginning() . '/restricted/EnvoiMail.class.php';
            $objMail = new EnvoiMail($crlf);
            if ( isset($this->_mailHtml) ){
                $messageHtml  = str_replace("§§messageHtml§§", $messageHtml, $this->_mailHtml);
            }
            if( isset($this->_contentTypeLogo) && isset($this->_logo) ){
                $arrImg = array(
                    'name' => $this->_logo,
                    'type' => $this->_contentTypeLogo
                );
                $objMail->AddPieceJointe($arrImg, FALSE, TRUE);
            }
            $objMail->setHTMLBody($messageHtml);
            $objMail->SetTo($to);
            $objMail->SetSubject($subject);
            $objMail->SetFrom($this->_from);
            $objMail->DoMailingMail();
        }
    }

    /**
     * method: _log
     * Stock infos dans un fichier de log
     *
     * Parameters:
     *	msg(String)			- Le message à afficher dans notre fichier log
     *	filePath(String)	- Le chemin de notre fichier de log
     */
    public function _log( /*String*/ $msg , $filePath = NULL ){
        if ( isset($filePath) && !empty($filePath)  ){
            $existaitDeja = file_exists($filePath);
            $fp = @fopen($filePath, "a+");
            if ( $fp ){
                fwrite($fp, $msg);
                fclose($fp);

                if (!$existaitDeja) {
                    chmod($filePath,0666);
                }

                return 1;
            }
            else{
                return 0;
            }
        }
        else{
            return 0;
        }
    }

    /**
     * method: _getLastTimeByLevel
     * Retourne le dernier timestamp enregistré pour le niveau d'alerte et la période en cours
     */
    protected function _getLastTimeByLevel( /*String*/ $level = NULL ) {
        $fileTime = $this->getLogDir("delay")."/delay2send.time";
        $fileContenu = array();
        $verrou = false;
        if(file_exists($fileTime)){
            $fileContenu = file($fileTime);
        }
        $timeByLevel = array();
        if(count($fileContenu) > 0) {
            foreach($fileContenu as $key => $line) {
                $line = trim($line);
                $tab = explode("=", $line);
                if($tab[0] != "" && $tab[1] != "") {
                    $timeByLevel[$tab[0]] = $tab[1];
                }
            }
        }
        $now = time();
        $delai = $this->getDelayByLevel($level);
        $debut = floor($now / ($delai * 60)) * ($delai * 60);
        if(!isset($timeByLevel[$level]) || (isset($timeByLevel[$level]) && $timeByLevel[$level] < $debut)) {
            $timeByLevel[$level] = "$debut";
            $fp = fopen($fileTime, 'w+');
            if(is_resource($fp)){
                foreach($timeByLevel as $niveau => $temps) {
                    fwrite($fp, $niveau."=".$temps."\n");
                }
                fclose($fp);
                @chmod($fileTime, 0777);
            }
        }

        $ret = $timeByLevel[$level];
        return $ret;
    }

    /* ---- Group: methodes publiques ----- */

    /**
     * method: log()
     * Ecriture de notre message dans notre fichier log
     *
     * Parameters:
     *	msg(String) 			- Message à logger
     *  level(String) 			- Niveau de debugg
   	 *  fileName(String)		- Le nom du fichier de log
   	 *  sendMail(Boolean) 		- Indique si l'on doit envoyer un mail ou non
   	 *
   	 *
   	 * Description:
   	 * 	Log dans le fichier passe en params notre msg (si pas de fichier alors $fileName = "DEFAULT")
   	 *  En fonction du niveau on alerte par mail (niveau que vous avez mis dans le fichier <LogManager.conf.php>
   	 *
   	 */
    public function log( $msg, $level = "INFO", $fileName = "DEFAULT" , $sendMail = TRUE){
        //formatage du message si on msgBrut est a false
        if(!$this->_msgBrut) {
            $msg  = "#".date("Y-m-d H:i:s")." # ". Application::getVisitorIp() . " | ".$_SERVER['HTTP_USER_AGENT']." # $level # $msg #\n";
        }
        $date = date("Ymd");

        // On log dans un fichier specifique ou dans le fichier par defaut
        if ($fileName != "DEFAULT") {
            $this->_log(strip_tags($msg), $fileName );
        } else {
            $f = "debug_$date.log";
            $this->_log(strip_tags($msg) , $f);
        }

        // En fonction du niveau d'alerte on mail
        if (isset($this->_emailArray[$level]) && count($this->_emailArray[$level]) > 0) {
            $subject = $this->_titreMail." : ".$level;
            $to = implode(", ", $this->_emailArray[$level]);

            $message = $msg;
            $message = str_replace("\"", "'", $message);

            /*
             * fonctionnement :
             * si pas de fichier de log pour la période définie pour le niveau :
             *   - création du fichier de log
             *   - envoie de l'alerte par mail
             *   - lancement en tache de fond du process qui se reveillera à la fin de la période, pour checker si d'autres alertes loguées
             *
             * sinon on logue l'alerte
             *
             */
            /* le mail est envoyé sans délai */
            if($this->getDelayByLevel($level) == 0 && $sendMail) {
                $this->_sendMail($subject, $message, $to);
            }
            /* on logue le message en fonction du niveau, du temps d'envoi et de l'adresse "to" */
            else {
                $lastTime = $this->_getLastTimeByLevel($level);
                foreach($this->_emailArray[$level] as $key => $mail) {
                    $fileLogMail = $level."_".$lastTime."_".$mail;
                    if(!file_exists($this->getLogDir("delay")."/".$fileLogMail)) {
                        $message = "Alertes dans le fichier '".$this->getLogDir("delay")."/".$fileLogMail."'.<br><br>".$message;

                        if($sendMail) {
                            $this->_sendMail($subject, $message, $mail);
                        }
                        touch($this->getLogDir("delay")."/".$fileLogMail);
                        chmod($this->getLogDir("delay")."/".$fileLogMail, 0770);

                    }
                    $this->_log("\"".trim($subject)."\";\"".trim($message)."\"\n", $this->getLogDir("delay")."/".$fileLogMail);
                }
            }
        }
    }

    /**
     * Method: logArray
     *
     * Description:
     * Ecrit un array dans notre fichier de log
     *
     * Parameters:
     * 		msg(String)			- Message à afficher
     *		array(Array)		- Notre tableau
     * 		level(String)		- Niveau d'erreur (INFO, DEBUG, WARNING, FATAL)
     *
     *
     * Usage:
     * (code)
     * // Trés utile pour recevoir un array dans sa boite mail.
     * $this->logDataArray("Tableau de stats.", array("id" => 2, "value" => 5), "WARNING");
     * (end)
     */
    public function logArray ( /*String*/ $msg, /*Array*/ $array = NULL, /*String*/ $level = "INFO", $fileName = "DEFAULT" ){
        if ( !isset($array) && !is_array($array) ){
            $this->_log("_logDataArray n'a pas recu de tableau", "WARNING");
        } else {
            $r = var_export($array ,TRUE);
            $this->log($msg." \n\r $r", $level, $fileName );
        }
    }

    /**
     * Method: setLogMsgBrut()
     * Définit l'enregistrement du message de log : brut ou formaté
     */
    public function setLogMsgBrut( $brut = false  ){
        $this->_msgBrut = $brut;
    }

    /**
     * Method: setLogDir()
     * Définit le répertoire de destination des fichiers de logs
     */
    public function setLogDir( $dir = NULL, $type = "normal"){
        if(isset($dir)){
            if(!file_exists($dir)){
                mkdir($dir, 0777, true);
            }
            if(is_dir($dir) && is_writable($dir)){
                switch($type) {
                    case "normal": $this->_logDir = $dir; break;
                    case "delay": $this->_logDelayDir = $dir; break;
                    default: break;
                }
            }
        }
    }

    /**
     * Method: getLogDir()
     * Retourne le répertoire de destination des fichiers de logs
     */
    public function getLogDir($type = "normal"){
        $ret = $this->_logDir;
        switch($type) {
            case "delay": $ret = $this->_logDelayDir; break;
            default: break;
        }
        return $ret;
    }

    /**
     * Method: setMailForLevel()
     * Defini les boites mails qui seront notifier en cas d'alertes
     */
    public function setMailForLevel( /*String*/ $level = NULL, /*Array*/ $mesMails = NULL   ){
        if ( isset($level) && isset($mesMails) && is_array($mesMails) ){
            $this->_emailArray[$level] = $mesMails;
        }
    }

    /**
     * Method: getMailForLevel()
     * Renvoi les boites mails qui seront notifier en cas d'alertes en fonction de level passé
     */
    public function getMailForLevel( /*String*/ $level = NULL   ){
        $mesMails = $this->_emailArray[$level];
        if ( isset($mesMails) ){
            return $mesMails;
        }
    }

    /**
     * Method: getDelayForLevel()
     * Renvoi le délai d'envoi différé pour le level passé
     */
    public function getDelayByLevel( /*String*/ $level = NULL ) {
        return (isset($this->_delay2sendArray[$level]) ? $this->_delay2sendArray[$level] : 0);
    }

    /**
     * Method: getLevelWidthDelay()
     * Retourne un tableau des levels avec leur délai, dont l'envoi du mail est différé
     */
    public function getLevelWidthDelay() {
        return (isset($this->_delay2sendArray) ? $this->_delay2sendArray : NULL);
    }

    /**
     * getVersion
     * return the version
     */
    public function getVersion(){
        return $this->_version;
    }

    static function backtrace(){
        $output .= '<html>
		<head>
		</head>
		<body>';
        $output .= "<div style='text-align: left; font-family: monospace;'>\n";
        $output .= "<b>Context:</b><br />\n";
        $output .= "&nbsp;&nbsp;&nbsp;<b>URL:</b> https://".Application::getServerValue('HTTP_HOST').Application::getServerValue('REQUEST_URI')."<br />\n";
        $output .= "&nbsp;&nbsp;&nbsp;<b>REFERER:</b> https://".Application::getServerValue('HTTP_REFERER')."<br />\n";
        $output .= "&nbsp;&nbsp;&nbsp;<b>SCRIPT:</b>".Application::getServerValue('SCRIPT_FILENAME')."<br />\n";
        $output .= "<br/><br/>";
        $output .= "<b>Backtrace:</b><br />\n";
        $backtrace = array_reverse(debug_backtrace(), true);
        foreach ($backtrace as $x=>$bt) {
            $args = '';
            foreach ($bt['args'] as $a) {
                if (!empty($args)) {
                    $args .= ', ';
                }
                $args.= self::colorObject($a);

            }
            $output .= "<br />\n";
            $output .= "<b>file:</b> #{$bt['line']} - <span style='color:green'>{$bt['file']}</span><br />\n";
            $output .= "<b>call:</b> <span style='color:orange'>{$bt['class']}</span>{$bt['type']}{$bt['function']}($args);<br />\n";
            if(count($bt['args'])){
                $output .= '<b >detailed args</b>:<br/>'."\n";
                $output .= "<pre id='details_".$x."'>" . var_export($bt['args'], true) . "</pre>";
            }
            $output .= '<hr/>';
        }
        $output .= "</div></body></html>\n";
        return $output;
    }

    static function colorObject($object, $cut=64){
        switch (gettype($object)) {
            case 'integer':
            case 'double':
                $output = $object;
                break;
            case 'string':
                if($cut){
                    $object = htmlspecialchars(mb_substr($object, 0, $cut, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET).((mb_strlen($object, PROJECT_CHARSET) > $cut) ? '...' : '');
                }else{
                    $object = htmlspecialchars($object, ENT_COMPAT, PROJECT_CHARSET);
                }
                $output = '<span style="color:blue">'.$object.'</span>';
                break;
            case 'array':
                $output = str_replace('array (', '<span style="color:red">array</span>(', var_export($object, true));
                $output = '<span style="color:red">array</span>(<br/>';
                foreach($object as $k=>$v){
                    $output.='&nbsp;&nbsp;&nbsp;&nbsp;'.self::colorObject($k).' => '.self::colorObject($v).'<br/>';
                }
                $output .= ')';
                break;
            case 'object':
                $output = 'Object(<span style="color:orange">'.get_class($object).'</span>)';
                break;
            case 'resource':
                $output = 'Resource('.strstr($object, '#').')';
                break;
            case 'boolean':
                $output = '<span style="color:red;font-weight:bolder">'.($object ? 'true' : 'false').'</span>';
                break;
            case 'NULL':
                $output = '<span style="color:red">NULL</span>';
                break;
            default:
                $output = 'Unknown';
        }
        return $output;
    }

    public function logBackTrace($msg='', $level = "INFO", $fileName = "DEFAULT" ){
        $this->setLogMsgBrut(false);
        $message = self::backtrace();
        $this->log('<h1>'.$msg.'</h1>'.$message."\n", $level, $fileName);
    }

    /**
     * Log des exceptions.
     *
     * @param string    $strFileLogName Nom du fichier de log.
     * @param Exception $exception      L'exception à logger.
     */
    public function logStackTrace($strFileLogName, Exception $exception)
    {
        $strFileLogPath = '/home/dirind/www/logs/' . Application::getSiteId() . '/' . Application::getSiteName() . '/interface/' . $strFileLogName . '.log';

        $strException = var_export($exception, TRUE);

        $fp = fopen( $strFileLogPath, 'a+');

		if($fp) {
			// Ecriture des stacks trace dans le log
    		fwrite($fp,
    			"===============================================================\n" .
    			$strException . "\n\n" .
    			date("Y/m/d H:i") ."\n" .
                "OBJET GLOBAL:" .
                "-------------" .
                "- SCRIPT_URI = " . Application::getScriptUri() .
                "- QUERY_STRING = " . Application::getQueryString() .
    			"- REFERER = " . $_SERVER['HTTP_REFERER'] .
    			"===============================================================\n"
    		);

    		// Fermer le fichier
    		fclose($fp);
		}
    }

    /**
     * Log et envoie un email via le logger veng.
     *
     * @param string $level   Niveau de log (Provient de la classe LogLevels).
     * @param string $message Message à logger.
     *
     * @return void
     */
    public function logAndSendEmail($level, $message)
    {
        $this->_loggerVeNg->log($level, $message);
    }
}
?>
