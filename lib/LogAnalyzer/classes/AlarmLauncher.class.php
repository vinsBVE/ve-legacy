<?php
require_once(LOGA_BASEDIR . "File.class.php");

/**
 * ALARM LAUNCHER CLASS
 * AlarmLauncher.class.php
 *    - THIS CLASS IS ONLY USED FOR SINGLE LOG DATA ANALYSIS
 *
 * @author      Ben Zhang
 * @package
 * @copyright   Bysoft 2007
 */
class AlarmLauncher {
    /**
	 * Reference to File object
	 *
	 * @var File
	 * @private
	 */
    var $objFile;

    /**
	 * Array holding the simplified xml data
	 *
	 * @var array
	 * @private
	 */
    var $xmlParserHolder = array();

    /**
	 * The folder holding log alarm files
	 *
	 * @var string
	 * @private
	 */
    var $logAlarmDir = array();

    /**
	 * Padding length for each column displayed in log file
	 * @example : if we need outut file as csv file, then $padLength  = 0
	 *
	 * @var integer
	 */
    var $padLength  = 20;

    /**
	 * Padding string for each column displayed in log file. Default value is a space
	 *
	 * @var string
	 */
    var $padString  = ' ';

    /**
	 * Padding seperator for each column displayed in log file
	 * @example : If we need outut file as csv file, then $padSeparator  = ';'
	 *
	 * @var string
	 */
    var $padSeparator  = '|';

    /**
	 * Default subject for alarms of type=mail
	 *
	 * @var string
	 */
    var $strMailDefaultSubject  = 'Alert from LogAnalyzer';

    /**
	 * Header for alarms of type=mail
	 *
	 * @var string
	 */
    var $strMailHeader  = "From: technical@directindustry.com\nReply-To: technical@directindustry.com\nContent-type: text/html; charset=UTF-8\n";

    /**
	 * Content of alarms of type=mail
	 *
	 * @var array
	 */
    var $arrAlarmEmailContent = array();

    /**
     * Keep track of trigered alarms to initialise mail contents, dedouble values if necessary etc...
     * Contains an array of standard objects => array ( alarmIndex => StdClass).
     * Each object contains the following properties:
     * string obj->method : method for the alarm (mail or log).
     * boolean obj->dedouble: wether or not we need to dedouble values.
     * array obj->dedoublefields: list of fields to dedouble on.
     *
     * @var array
     */
    var $triggeredAlarms = array();

    /**
     * DataRecorder object used to save alarm to bdd if needed
     *
     * @var DataRecorder
     */
    var $dataRecorder = null;

    /**
	 * SET VALUE FOR $xmlParserHolder
	 *
	 * @param      value       string
     * @return     array
     * @access     public
     */
    function setXmlParserHolder( $value ) {
        $this->xmlParserHolder = $value;
    }

    /**
     * Sets the directory to save alarms of type=log
     *
     * @param string $path The directory path
     */
    function setLogAlarmDir ($path) {
        $this->logAlarmDir = $path;
    }

    /**
	 * GET VALUE FOR $arrAlarmEmailContent
	 *
     * @return     array
     * @access     public
     */
    function getArrAlarmEmailContent () {
        return $this->arrAlarmEmailContent;
    }

    /**
     * Reset this object keeping its current configuration
     * This method is needed to purge the mail content and the reminder of triggered alarms in case
     * we run an analysis on more than one log file.
     *
     */
    function reset() {
        $this->arrAlarmEmailContent = array();
        $this->triggeredAlarms = array();
    }


    /**
	 * PHP4 CONSTRUCTOR METHOD
	 *
	 */
    function AlarmLauncher() {}


    /**
     * Returns the X at the end of the 'CONFIGALERTESX' key name in the array
     *
     * @param string $configAlertKeyName The key
     * @return string The index
     */
    function getIndexFromKeyName($configAlertKeyName) {
        return str_replace('CONFIGALERTES', '', $configAlertKeyName);
    }

    /**
     * Run alarm trigger
     * - Get one or more conditions from xml config file
     * - If alert is triggerred, then:
     *  - save triggerred information into logfile
     *  - or re-group information and send email which defined in xml config file
     *  .
     * .
     *
     * @param array $arrLogInfo Information captured from log file
     */
    function runAlarmTrigger($arrLogInfo) {


        foreach ($this->xmlParserHolder as $cfgType => $arrCfgContent) {
            // WE ONLY TAKE DATA WITH "CONFIGALERTES"
            if (mb_substr_count($cfgType, 'CONFIGALERTES', PROJECT_CHARSET) != 0) {

                // Index of alarm we are running
                $alarmIndex = $this->getIndexFromKeyName($cfgType);

                // Get operator for conditions and initialise some values
                $strOperator = $arrCfgContent['OPERATOR'];
                $operatorClauses = array();
                $boolAlarmTrigger = false;

                // Loop on each condition
                foreach ($arrCfgContent['OPERATORELEMENT'] as $arrEachOpeElement) {
                    // We have a classical operator (==, <= etc.)
                    if (mb_strtolower(trim($arrEachOpeElement['OPERATOR']), PROJECT_CHARSET) != 'regexp') {
                        $newClause = '(\'' . trim($arrLogInfo[$arrEachOpeElement['FIELDNAME']]) . '\'' . $arrEachOpeElement['OPERATOR']  . '\'' . trim($arrEachOpeElement['VALUE']) . '\')';
                    }
                    // We have a regexp operator
                    else {
                        $newClause = '( preg_match(\'' . trim($arrEachOpeElement['VALUE']) . '\' ,\'' . trim($arrLogInfo[$arrEachOpeElement['FIELDNAME']]) . '\'))';
                    }
                    $operatorClauses[] = $newClause;
                }

                // EVALUATE A STRING AS PHP CODE
                @eval("\$boolAlarmTrigger = (" . join(' ' . $strOperator . ' ', $operatorClauses) . ");");

                // THE ALARM TRIGGER IS ACTIVED
                if ($boolAlarmTrigger == true) {
                    $this->saveAlarm($alarmIndex, $arrCfgContent['ACTION'], $arrLogInfo);
                } // END IF

                // Increment alarm
                $alarmIndex++;
            } // END IF
        } // END FOREACH
    }

    /**
     * Send mails with collected info for all mail alarms
     *
     */
    function sendAlarmEmail() {
        // We process only if array is not empty
        if (!empty($this->arrAlarmEmailContent)) {
            // Loop on each collected alarm
            foreach ($this->arrAlarmEmailContent as $alarmIndex => $alarmData) {
                // Say this is firs email line.
                $firstLine = true;
                // Get mail info and initialise content (in an html table)
                $strEmailTo = $alarmData['email'];
                $subject = $alarmData['subject'];
                $loguedValues = $alarmData['logValues'];
                $mailContent = "<html>\n\t<head>\n\t\t<title>" . $subject . "</title>\n\t</head>\n\t<body>\n\t\t<table width=\"100%\" border=\"1\">\n";

                // Loop on each stored values in the array
                foreach ($loguedValues AS $logLine) {
                    // If this is the first line, add a header line to the table
                    if ($firstLine) {
                        $mailContent .= $this->formatHtmlTableLineFromArray(array_keys($logLine), true);
                        $firstLine = false;
                    }
                    // Add a line of data to the table
                    $mailContent .= $this->formatHtmlTableLineFromArray($logLine);

                }

                // Close the html table
                $mailContent .= "\n\t\t</table>\n\t</body>\n</html>";

                // and finaly... Send the formatedmail.
                require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
                $to         = $strEmailTo;
                $subject    = $subject;
                $html       = $mailContent;
                $txt        = null;
                $moreheader = $headers;
                $format     = 'HTML';
                mail_htmltxt($to, $subject, $html , $txt, $moreheader, $format);
            }
        }
    }

    /**
     * Returns an html table line (tr) with each element of the $array in a cell (td)
     *
     * @param array $array The values to put in tabular format
     * @param boolean $head Put the values in header cells (th) rather than normal (td)
     */
    function formatHtmlTableLineFromArray($array, $head=false) {
        $cellTag = 'td';
        if ($head) {
            $cellTag = 'th';
        }
        return "\t\t\t<tr>\n\t\t\t\t<" . $cellTag . ">\n\t\t\t\t\t" . join("\n\t\t\t\t</" . $cellTag . ">\n\t\t\t\t<" . $cellTag . ">\n\t\t\t\t\t", $array) . "\n\t\t\t\t</" . $cellTag . ">\n\t\t\t</tr>\n";
    }

    /**
     * Save triggerred information into log file
     *
     * @param array $arrLogInfo The info captured from the log file
     * @param string $strLogFileName Name of the file to save to (in path AlarmLauncher::logAlarmDir)
     */
    function saveAlarmLogFile($arrLogInfo, $strLogFileName) {

        if (!empty($arrLogInfo)) {

            // GET FULL PATH OF LOG FILE
            $strFullLogPath = $this->logAlarmDir . $strLogFileName;

            // FILE OBJECT
            $this->objFile = new File( $strFullLogPath );

            // 1. CHECK THE CONTENT TO KNOW WHETHER THIS FILE IS NEW FILE
            //    IF IT IS NEW FILE, THEN WE ADD TOKENS AS TITLE
            // -----------------------------------------------------------------
            if ( trim( $this->objFile->getContents()) == '' )
            {
                $strLogFileTitle = $this->getAlarmContentFirstLine( $arrLogInfo );
                $this->objFile->putContents( $strLogFileTitle );
            }

            // 2. ADD ONE LINE INFORMATION INTO LOG FILE
            // -----------------------------------------------------------------
            $strLogFileContentOneLine = $this->getAlarmContentByLine( $arrLogInfo );
            $this->objFile->append( $strLogFileContentOneLine );

        }// END IF

    }

    /**
     * Save the alarm info once the alarm has been triggered
     *
     * If the given alarm was never triggered yet, save some information first, especially dedouble
     * information if any. Then add the line of info to the alarm, taking care of dedoubling if needed
     *
     * @param int $alarmIndex Index of this alarm (global index log and email included, see AlarmLauncher::runAlarmTrigger())
     * @param array $alarmInfo Configuration info for the alarm
     * @param array $arrLogInfo Log info to save
     */
    function saveAlarm($alarmIndex, $alarmInfo, $arrLogInfo) {

        // Store some info about the alarm if alarm was never triggered yet.
        if (!array_key_exists($alarmIndex, $this->triggeredAlarms)) {
            $currentTriggeredAlarm = new stdClass();
            // Set type of alarm
            $currentTriggeredAlarm->method = mb_strtolower($alarmInfo['METHOD'], PROJECT_CHARSET);
            // See if we have a dedouble option, store it and initialise matched values
            // if the config dedouble fields look ok.
            $currentTriggeredAlarm->dedouble = false;
            if (array_key_exists('DEDOUBLE', $alarmInfo['OPTIONS'])) {
                $currentTriggeredAlarm->dedoubleFields = array();
                foreach ($alarmInfo['OPTIONS']['DEDOUBLE'] as $dedoubleFieldName) {
                    $currentTriggeredAlarm->dedoubleFields[] = $dedoubleFieldName;
                }
                if (!empty($currentTriggeredAlarm->dedoubleFields)) {
                    $currentTriggeredAlarm->dedouble = true;
                    $currentTriggeredAlarm->storedSingles = array();
                }
            }
            $this->triggeredAlarms[$alarmIndex] = $currentTriggeredAlarm;

            // Then we initialise mail content if alarm is of type mail.
            if ($currentTriggeredAlarm->method == 'mail') {
                $this->initialiseEmailAlarm($alarmIndex, $alarmInfo);
            }
        }

        // Shortcut to current triggered alarm
        // !!!! Only use to read values !!!
        // use the full path to property ($this->triggeredAlarms[$alarmIndex])
        // for storing additionnal values !!!!
        $triggerInfo = $this->triggeredAlarms[$alarmIndex];

        // See if we should care about dedoubling and check if needed.
        if ($triggerInfo->dedouble) {
            // Calculate md5 for the dedoubling info
            $dedoubleValue = $this->getDedoubleValue($arrLogInfo, $triggerInfo->dedoubleFields);
            // If we never stored that value, add it to the stored value
            if (!in_array($dedoubleValue, $triggerInfo->storedSingles)) {
                $this->triggeredAlarms[$alarmIndex]->storedSingles[] = $dedoubleValue;
            }
            // If we already stored that value, just exit the method here
            else {
                return;
            }
        }

        // Save the info depending on the alarm type. Save an email (only one)
        switch ($triggerInfo->method) {
            case 'mail':
                $this->saveAlarmMail($arrLogInfo, $alarmIndex);
                break;

            case 'log':
                $this->saveAlarmLogFile($arrLogInfo, trim($alarmInfo['VALUE']));
                break;

            case 'bdd':
                $this->saveAlarmBdd($arrLogInfo, trim($alarmInfo['VALUE']));
                break;

            default:
                static $mailSent = array();
                if (!in_array($triggerInfo->method, $mailSent)) {

                    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
                    $to         = _SUPPORT_MAIL_;
                    $subject    = 'Type inconnu pour une alarme';
                    $html       = null;
                    $txt        = __FILE__ . ' ligne ' . __LINE__ . ': type inconnu pour une alarme => ' . $triggerInfo->method;
                    $moreheader = null;
                    $format     = 'TXT';
                    mail_htmltxt($to, $subject, $html , $txt, $moreheader, $format);
                    $mailSent[] = $triggerInfo->method;
                }
                break;
        }
    }

    /**
     * Initialise an email alarm if it was never yet triggered
     *
     * @param int $alarmIndex Global alarm index (including mail and log alarms)
     * @param array $alarmInfo Configuration info for the alarm
     * @private
     */
    function initialiseEmailAlarm($alarmIndex, $alarmInfo) {
        $this->arrAlarmEmailContent[$alarmIndex]['email'] = $alarmInfo['VALUE'];
        if (array_key_exists('SUBJECT', $alarmInfo['OPTIONS'])) {
            $subject = $alarmInfo['OPTIONS']['SUBJECT'];
        }
        else {
            $subject = $this->strMailDefaultSubject;
        }
        $this->arrAlarmEmailContent[$alarmIndex]['subject'] = $subject;
        $this->arrAlarmEmailContent[$alarmIndex]['logValues'] = array();
    }

    /**
     * Save content of email alarm for later use
     *
     * @param array $arrLogInfo Log info to save
     * @param int $alarmIndex Index of this alarm (global index log and email included, see AlarmLauncher::runAlarmTrigger()

     */
    function saveAlarmMail($arrLogInfo, $alarmIndex) {
        $this->arrAlarmEmailContent[$alarmIndex]['logValues'][] = $arrLogInfo;
    }

    /**
     * Save alarm content to a bdd table
     *
     *
     * @param array $arrLogInfo Log info to save
     * @param string $tableName Table name
     */
    function saveAlarmBdd($arrLogInfo, $tableName) {
        // Initialise a dataRecorder if we don't have one yet
        if (is_null($this->dataRecorder)) {
            $this->dataRecorder = new DataRecorder();
        }
        $this->dataRecorder->saveAsBdd($tableName, $arrLogInfo);
    }

    /**
     * Given an array of fieldname/value pairs and an array of fieldNames to dedouble,
     * return the md5 computation of the concatenation of each values of the dedouble fields.
     *
     * @param array $logInfo Field name / value pairs
     * @param array $dedoubleFields List of fields to take into accounts ($logInfo keys)
     * @return string md5 hash of the concatenation of $dedoubleFields values in $logInfo
     * @private
     */
    function getDedoubleValue($logInfo, $dedoubleFields) {
        $value = '';
        foreach ($dedoubleFields as $fieldName) {
            $value .= $logInfo[$fieldName];
        }
        return md5($value);
    }

    /**
     * Have new file, and put at beginning of log file
     *
     * @param array $arrLogInfo The information captured from the log file
     * @return string  $strTokenOuput
     */
    function getAlarmContentFirstLine($arrLogInfo) {
        $strTokenOuput = '';

        foreach ($arrLogInfo as $token => $value) {
            $strTokenOuput .= str_pad($token, $this->padLength , $this->padString) . $this->padSeparator;
        }

        return $strTokenOuput . "\n";
    }

    /**
     * SAVE DATA INTO LOG FILE CONTENT WITH SINGLE LINE
     *
     * @return string  $strValueOutput
     */
    function getAlarmContentByLine($arrLogInfo) {
        $strValueOutput = '';

        foreach ( $arrLogInfo as $token => $value ) {
            $strValueOutput .= str_pad($value, $this->padLength , $this->padString) . $this->padSeparator;
        }

        return $strValueOutput . "\n";
    }
}
?>