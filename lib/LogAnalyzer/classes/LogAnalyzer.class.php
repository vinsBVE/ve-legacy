<?php
require_once(APP_BASEDIR . "private/XMLParser.class.php");
require_once(LOGA_BASEDIR . "DataRecorder.class.php");
require_once(LOGA_BASEDIR . "AlarmLauncher.class.php");

/**
 * FILE PARSER CLASS
 * LogAnalyzer.class.php
 * 
 *
 * @author      Ben Zhang
 * @package     
 * @copyright   Bysoft 2007
 */
class LogAnalyzer
{
    /**
	 * INPUT FILE NAME
	 *
	 * @var string
	 */
    var $inputFile = array();

    /**
	 * TABLE NAME DEFINE
	 *
	 * @var string
	 */
    var $tableName = '';

    /**
	 * FIElDS VALUE
	 *
	 * @var array
	 */
    var $fieldsValue = array();

    /**
	 * XML PARSING RESULT CONTAINER.
	 *
	 * @var array
	 */
    var $xmlParserHolder = array();

    /**
	 * XML PARSER OJBECT
	 *
	 * @var XMLParser
	 */
    var $objXMLParser;

    /**
	 * DATA RECORDER OBJECT
	 *
	 * @var DataRecorder
	 */
    var $objDataRecorder;

    /**
	 * ALARM LAUNCHER OJBECT
	 *
	 * @var AlarmLauncher
	 */
    var $objAlarmLauncher;

    /**
	 * XML CONFIG FILE NAME
	 *
	 * @var string
	 */
    var $xmlConfigFile;

    /**
	 * SWITCHER: ENABLE/DISABLE TO OUTPUT BDD
	 *
	 * @var boolean
	 */
    var $bddOutput = false;

    /**
	 * SWITCHER: ENABLE/DISABLE TO OUTPUT XML
	 *
	 * @var boolean
	 */
    var $xmlOutput = false;

    /**
	 * SWITCHER: ENABLE/DISABLE TO OUTPUT PHP
	 *
	 * @var boolean
	 */
    var $phpOutput = false;


    /**
	 * SET VALUE FOR $inputFile
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setInputFile( $value )
    {
        $this->inputFile = $value;
    }

    /**
	 * SET VALUE FOR $tableName
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setTableName( $value )
    {
        $this->tableName = $value;
    }

    /**
   	 * SET VALUE FOR $fieldsValue WHICH HOLDING TABLE COLUMNS NAMES
   	 * 
	 * @param      value       array
     * @return     array
     * @access     public
     */
    function setFieldsValue( $value )
    {
        $this->fieldsValue = $value;
    }

    /**
   	 * SET VALUE FOR $xmlParserHolder
   	 * 
	 * @param      value       array
     * @return     array
     * @access     public
     */
    function setXmlParseHolder( $value )
    {
        $this->xmlParserHolder = $value;
    }

    /**
	 * SET VALUE FOR $xmlConfigFile
	 * 
	 * @param      value       string
     * @return     string
     * @access     private
     */
    function setXmlConfigFile( $value )
    {
        $this->xmlConfigFile = $value;
    }

    /**
	 * SET VALUE FOR $resultDirXml
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setResultDirXml( $value )
    {
        $this->objDataRecorder->resultDirXml = $value;
    }

    /**
	 * SET VALUE FOR $resultDirPhp
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setResultDirPhp( $value )
    {
        $this->objDataRecorder->resultDirPhp = $value;
    }

    /**
	 * SET VALUE FOR $resultFileNameXml
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setResultFileNameXml( $value )
    {
        $this->objDataRecorder->resultFileNameXml = $value;
    }

    /**
	 * SET VALUE FOR $resultFileNamePhp
	 * 
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setResultFileNamePhp( $value )
    {
        $this->objDataRecorder->resultFileNamePhp = $value;
    }

    /**
	 * SET true/false FOR ACTION TO RECORD DATA INTO DATABASE
	 * 
	 * @param      value       string
     * @return     boolean
     * @access     public
     */
    function setBddOutput( $value )
    {
        $this->bddOutput = $value;
    }

    /**
	 * SET true/false FOR ACTION TO RECORD DATA INTO XML FORMAT FILE
	 * 
	 * @param      value       string
     * @return     boolean
     * @access     public
     */
    function setXmlOutput( $value )
    {
        $this->xmlOutput = $value;
    }

    /**
	 * SET true/false FOR ACTION TO RECORD DATA INTO PHP FORMAT FILE
	 * 
	 * @param      value       string
     * @return     boolean
     * @access     public
     */
    function setPhpOutput( $value )
    {
        $this->phpOutput = $value;
    }

    /**
	 * Set up the folder that holding log alarm files
	 * 
	 * @param string $path The path to save the alarms of type=log
     * @public
     */
    function setLogAlarmDir($path) {
        $this->objAlarmLauncher->setLogAlarmDir($path);
    }


    /**
	 * PHP4 Constructor method. Create instances of XMLParser, DataRecorder and AlarmLauncher
	 * and parses the xml configuration file to get config info
	 *
	 * @param string $xmlConfigFile
	 * @param string $logFile
	 * @return  LogAnalyzer
	 * @public
	 */	
    function LogAnalyzer($xmlConfigFile, $logFile='') {

        if (!$xmlConfigFile) {
            die('Can\'t create a LogAnlyzer object with no xml config file => Exiting !' . "\n");
        }
        $this->setXmlConfigFile($xmlConfigFile);

        if (!empty($logFile)) {
            $this->setInputFile($logFile);
        }

        // INITIALIZATION OBJECTS
        $this->objXMLParser = &$this->createXmlParser();
        $this->objDataRecorder = &$this->createDataRecorder();
        $this->objAlarmLauncher = &$this->createAlarmLauncher(); 

        // Read configuration file
        $this->getXmlConfigSimpleArray();
        // PASS THE XML CONFIG ARRAY FOR ALARM LAUNCHER CLASS USAGE
        $this->objAlarmLauncher->setXmlParserHolder($this->xmlParserHolder);
    }
    
    /**
     * Creates an xml parser for configuration file analysis
     * 
     * This method is needed so that we can mock the XMLParser when testing
     * the log analyzer
     * 
     * @return XMLParser
     * @protected
     */
    function &createXmlParser() {
        $parser = new XMLParser();
        return $parser;
    }
    
    /**
     * Creates a dataRecorder for saving data in database if needed
     * 
     * This method is needed so that we can mock the DataRecorder when testing
     * the log analyzer
     * 
     * @return DataRecorder
     * @protected
     */
    function &createDataRecorder() {
        $recorder = new DataRecorder();
        return $recorder;
    }
    
    /**
     * Creates an alarm launcher for configuring and launching alarms
     * 
     * This method is needed so that we can mock the AlarmLauncher when testing
     * the log analyzer
     * 
     * @return AlarmLauncher
     * @protected
     */
    function &createAlarmLauncher() {
        $launcher = new AlarmLauncher();
        return $launcher;
    }


    /**
	 * GET THE STATISTICS FROM THE FILE MANAGER
	 *
	 * @param string $file
	 * @return array
	 */
    function logfileStats($file)
    {
        $fname = basename($file);
        $fsize = filesize($file);
        $fpath = pathinfo($file);

        return array('filesize' => $fsize, 'filename' => $fname, 'filepath' => $fpath);
    }


    /**
	 * Parses the xml config file and store result in LogAnalyzer::xmlParserHolder
	 *
	 * @private
	 */
    function getXmlConfigSimpleArray() {
        // 1. PARSE ORIGINAL XML FILE INTO ARRAY
        // ---------------------------------------------------------------------
        $tmpXmlParserHolder = $this->objXMLParser->parseFile( $this->xmlConfigFile );
        $arrListExpression = $tmpXmlParserHolder['_ELEMENTS'][0]['_ELEMENTS'][0]['_ELEMENTS'];
        $arrTidyListToken = array();
        foreach ( $arrListExpression as $arrExpression ) {
            $arrListToken = $arrExpression['_ELEMENTS'][1]['_ELEMENTS'];

            $arrTmpTokenInfo = array();
            foreach ( $arrListToken as $arrToken ) {
                $arrTmpTokenInfo[] = array(
                $arrToken['_ELEMENTS'][0]['_NAME'] => $arrToken['_ELEMENTS'][0]['_DATA'],
                $arrToken['_ELEMENTS'][1]['_NAME'] => $arrToken['_ELEMENTS'][1]['_DATA']
                );
            } // END FOREACH

            $arrTidyListToken[] = array(
            $arrExpression['_ELEMENTS'][0]['_NAME'] => $arrExpression['_ELEMENTS'][0]['_DATA'],
            $arrExpression['_ELEMENTS'][1]['_NAME'] => $arrTmpTokenInfo
            );

        } // END FOREACH

        // =====================================================================
        $this->xmlParserHolder = array_merge(
        $this->xmlParserHolder,
        array('CONFIGANALYSE'=>$arrTidyListToken)
        );
        // =====================================================================


        // 2. WE MAKE SIMPLE ARRAY FOR ALARM CONIFG
        // ---------------------------------------------------------------------

        if ( $tmpXmlParserHolder['_ELEMENTS'][0]['_ELEMENTS'][1]['_NAME'] == 'CONFIGALERTES' ) {

            $tmpArrAlermCong = $tmpXmlParserHolder['_ELEMENTS'][0]['_ELEMENTS'][1]['_ELEMENTS'];

            $intLoop = 0;
            foreach ($tmpArrAlermCong as $eachArrAlermConf) {

                // MAKE SURE THIS IS ALERTE CONFIG DATA
                if ($eachArrAlermConf['_NAME'] == 'ALERTE') {

                    // At this stage, we need to identify if we have a single condition
                    // or several conditions grouped in an operator element
                    // ---------------------------------------------------------

                    // If the first element is not <COND> we have an operator (AND, OR, XOR....)
                    // and the conditions are listed inside.
                    if ($eachArrAlermConf['_ELEMENTS'][0]['_NAME'] != 'COND') {
                        $strOperator = $eachArrAlermConf['_ELEMENTS'][0]['_NAME'];
                        $tmpArrOperatorElement = $eachArrAlermConf['_ELEMENTS'][0]['_ELEMENTS'];
                    }
                    // Else we have a single condition and no operator
                    else {
                        $strOperator           = '';
                        $tmpArrOperatorElement = $eachArrAlermConf['_ELEMENTS'];
                    }

                    $arrTidyOperatorElement0 = array();
                    foreach ($tmpArrOperatorElement as $eachTmpArrOperatorElement) {
                        if ($eachTmpArrOperatorElement['_NAME'] == 'COND') {
                            $arrTidyOperatorElement0[] = array(
                            'FIELDNAME'  => $eachTmpArrOperatorElement['_ELEMENTS'][0]['_DATA'],
                            'OPERATOR'   => $eachTmpArrOperatorElement['_ELEMENTS'][1]['_DATA'],
                            'VALUE'      => $eachTmpArrOperatorElement['_ELEMENTS'][2]['_DATA']
                            );
                        }
                    }

                    // Get the options for the action if any
                    $options = array();
                    if (array_key_exists(3, $eachArrAlermConf['_ELEMENTS']) AND $eachArrAlermConf['_ELEMENTS'][3]['_NAME'] == 'OPTIONS') {
                        foreach ($eachArrAlermConf['_ELEMENTS'][3]['_ELEMENTS'] as $optionData) {
                            if ($optionData['_NAME'] != 'DEDOUBLE') {
                                $options[$optionData['_NAME']] = $optionData['_DATA'];
                            }
                            else {
                                foreach ($optionData['_ELEMENTS'] as $fieldInfo) {
                                    $dedoubleFiels[] = $fieldInfo['_DATA'];
                                }
                                $options[$optionData['_NAME']] = $dedoubleFiels;
                            }

                        }
                    }

                    $arrTidyOperatorElement = array(
                    'OPERATOR'         => $strOperator,
                    'OPERATORELEMENT'  => $arrTidyOperatorElement0,
                    'ACTION'    => array(
                    'METHOD' => $eachArrAlermConf['_ELEMENTS'][1]['_DATA'],
                    'VALUE'  => $eachArrAlermConf['_ELEMENTS'][2]['_DATA'],
                    'OPTIONS' => $options
                    )
                    );

                    // =====================================================
                    $this->xmlParserHolder = array_merge(
                    $this->xmlParserHolder,
                    array('CONFIGALERTES'.$intLoop =>$arrTidyOperatorElement)
                    );
                    // =====================================================
                }
                $intLoop ++;
            } // END FOREACH
        } // END STEP3 IF CLAUSE


        // 4. WE PUT THEN ALL TOGETHER AND PUT IT INTO $xmlParserHolder
        // THIS STEP WAS DONE IN ABOVE 3 STPES
        // ---------------------------------------------------------------------

    }

    /**
     * Writes needed output result file headers
     *
     * @private
     */
    function outputHeaders() {
        // xml output
        if ($this->xmlOutput == true) {
            $this->objDataRecorder->saveAsXmlHeader();
        }
        // php output
        if ($this->phpOutput == true) {
            $this->objDataRecorder->saveAsPhpFileHeader();
        }
    }

    /**
     * Stores parsed data from into the confgured formats
     * 
     * @param array $arrLogInfo The data extracted from the logFile Analysis
     * @private
     */
    function outputStore($arrLogInfo) {
        // 1. DATABASE
        if ($this->bddOutput == true) {
            $this->objDataRecorder->saveAsBdd($this->tableName, $arrLogInfo, $this->fieldsValue);
        }

        // 2. XML FILE
        if ( $this->xmlOutput == true ) {
            $this->objDataRecorder->saveAsXml($arrLogInfo);
        }

        // 3. PHP FILE
        if ($this->phpOutput == true) {
            $this->objDataRecorder->saveAsPhpFile($arrLogInfo);
        }
    }

    /**
     * Writes needed output result file footers
     *
     */
    function outputFooters() {
        // WRITE XML FOOTER PART
        if ( $this->xmlOutput == true ) {
            $this->objDataRecorder->saveAsXmlFooter();
        }
        // WRITE PHP FOOTER PART
        if ( $this->phpOutput == true ) {
            $this->objDataRecorder->saveAsPhpFileFooter();
        }
    }

    /**
	 * CORE FUNCTION TO RUN PARSING LOG FILE
	 * THE OBJECT NEEDED: 
	 * - LogAnalyzer::objDataRecorder
	 * - LogAnalyzer::objAlarmLauncher
	 * .
	 */
    function parseFile() {

        // Open a file handle on the log file
        $handle = @fopen ($this->inputFile, "r");

        // We launch the parsing only if file was found and correctly opened
        if (is_resource($handle)) {
            // Write output file headers if needed
            $this->outputHeaders();

            // LOOP THE FILE LINE BY LINE
            while (!feof ($handle) && true) {
                $strResource = trim(fgets($handle));

                $arrLogInfo = array();
                $atLeastOneMatchFound = false;
                // START TO DO ANALYSIS IF THE STRING IS NOT EMPTY
                if ($strResource != '') {

                    // PICK UP 'CONFIGANALYSE' PART, THEN CHECK FOR EACH EXPRESSION
                    foreach ($this->xmlParserHolder['CONFIGANALYSE'] as $arrExpressionList) {
                        // GET REGULAR EXPRESSION
                        $strRegExp = trim($arrExpressionList['REGEXP']);

                        // PERFORM A REGULAR EXPRESSION MATCH AND STORE RESULT IF MATCH
                        @preg_match_all( $strRegExp, $strResource, $arrResult , PREG_SET_ORDER );

                        // LOOP TOKEN LIST, AND GENERATE FIELD VALUES
                        foreach ($arrExpressionList['LISTTOKEN'] as $arrToken) {
                            if (!empty($arrResult)) {
                                if (isset($arrResult[0][$arrToken['INDICE']])) {
                                    // We signify we found one match at least so we can insert a line
                                    // in result output(s) and run alarm triggers
                                    $atLeastOneMatchFound = true;
                                    $arrLogInfo[ $arrToken['NOMCHAMP'] ] = $arrResult[0][$arrToken['INDICE']];
                                }
                                else{
                                    $arrLogInfo[$arrToken['NOMCHAMP']] = '';
                                }

                            }
                            else {
                                $arrLogInfo[ $arrToken['NOMCHAMP'] ] = '';
                            } // END IF
                        } // END FOREACH
                    } // END FOREACH

                    // We follow on with processing only if data is not empty
                    if ($atLeastOneMatchFound) {
                        // LAUNCH ALARMS
                        // -------------------------------------------------------------
                        $this->objAlarmLauncher->runAlarmTrigger($arrLogInfo);


                        // USING DataRecorder TO RECORD DATA INTO DIFFERENT FORMAT
                        // -------------------------------------------------------------
                        $this->outputStore($arrLogInfo);
                        // -------------------------------------------------------------
                    }

                } // END IF
            }// END FOREACH

            fclose($handle);

            $this->outputFooters();


            // FINALLY, WE SEND EMAIL
            // ---------------------------------------------------------------------
            // All mail sending delegated to the alarm launcher.
            $this->objAlarmLauncher->sendAlarmEmail();

            // Reset LogAnalyzer::objAlarmLauncher so that it is ready for a new parsing.
            $this->objAlarmLauncher->reset();
        }
    }

    /**
	 * MATCH TWO ARRAYS
	 *   - KEY     : FIRST ARRAY'S VALUE
	 *   - VALUE   : SECOND ARRAY'S VALUE
	 *
     * @param array $keys
     * @param array $values
     * @return array
	 */
    function arrayCombine($keys, $values) {
        if (count($keys) != count($values)) {
            return null;
        }

        $keys = array_values($keys);
        $values = array_values($values);

        foreach ($keys as $index => $key) {
            $newArray[$key] = $values[$index];
        }

        return $newArray;
    }
}
?>