<?php
require_once(LOGA_BASEDIR . "File.class.php");
require_once(LOGA_BASEDIR . "SqlUtility.class.php");

/**
 * Record the data
 * DataRecorder.class.php
 *
 *
 * @author      Ben Zhang
 * @package
 * @copyright   Bysoft 2007
 */
class DataRecorder
{
    /**
	 * OBJECT FILE
	 *
	 * @var object objFile
	 */
    var $objFile;

    /**
	 * OBJECT SQLUTILITY
	 *
	 * @var object objSqlUtility
	 */
    var $objSqlUtility;

    /**
     * XML DIRECTORY WHERE XML FILE LOCATED
     *
     * @var string resultDirXml
     */
    var $resultDirXml = './results/xml/';

    /**
     * XML FILE NAME
     *
     * @var string resultDirXml
     */
    var $resultFileNameXml = '';

    /**
     * PHP DIRECTORY WHERE PHP FILE LOCATED
     *
     * @var string resultDirPhp
     */
    var $resultDirPhp = './results/php/';

    /**
     * PHP FILE NAME
     *
     * @var string resultDirXml
     */
    var $resultFileNamePhp = '';


    /**
	 * SET VALUE FOR $resultDirXml
	 *
	 * @param      value       string
     * @return     string
     * @access     public
     */
    function setResultDirXml( $value )
    {
       $this->resultDirXml = $value;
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
       $this->resultDirPhp = $value;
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
       $this->resultFileNameXml = $value;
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
       $this->resultFileNamePhp = $value;
    }

    /**
	 * PHP4 Constructor method
	 *
	 * @param   void
	 * @return  void
	 * @access  public
	 */
    function DataRecorder()
    {
        $this->objSqlUtility = new SqlUtility();
    }

    /**
     * SAVE DATA INTO DATABASE
     *
     * @return   boolean
     */
    function saveAsBdd( $strTableName, $arrDataInfo, $fieldsValue = array() )
    {

        // MATCH THE RESULTS TO THE KEYS
        //    - FROM XML CONFIG
        //    - OR FROM MANUAL DEFINED ARRAY
        if (!empty($fieldsValue)){
            $arrDataInfo = $this->arrayCombine( $fieldsValue, $arrDataInfo );
        }

        $sqlInsertData = $this->objSqlUtility->GenerateAddSql( $strTableName, $arrDataInfo );
        if ( $sqlInsertData != '')
        {
            mysql_load_balanced_query( $sqlInsertData );
        }

    }

    /**
     * SAVE DATA INTO XML FILE
     *
     * @return   boolean
     */
    function saveAsXml( $arrLogInfo )
    {

        $xmlContent = "    <RESULT>" . "\n";
        foreach ( $arrLogInfo as $key => $value )
        {
            $xmlContent .= "         <" . $key . ">" . $value . "</" . $key . ">" . "\n";
        }
        $xmlContent .= "    </RESULT>" . "\n";

        $this->objFile = new File( $this->resultDirXml . $this->resultFileNameXml );
        $this->objFile->append( $xmlContent );
    }

    /**
     * WRITE XML HEADER INTO XML CONTENT
     * @return null
     */
    function saveAsXmlHeader()
    {
        $xmlContent  = "<?xml version=\"1.0\" encoding=\"" . PROJECT_CHARSET . "\"?>" ."\n";
        $xmlContent .= "<RESULTANALYSE>" . "\n";
        $xmlContent .= "    <LOGFILE>" . $this->resultFileNameXml . "</LOGFILE>" . "\n";

        $this->objFile = new File( $this->resultDirXml . $this->resultFileNameXml );
        $this->objFile->putContents( $xmlContent );
    }

    /**
     * WRITE XML FOOTER INTO XML CONTENT
     * @return null
     */
    function saveAsXmlFooter()
    {
        $xmlContent = "</RESULTANALYSE>";

        $this->objFile = new File( $this->resultDirXml . $this->resultFileNameXml );
        $this->objFile->append( $xmlContent );
    }

    /**
     * SAVE DATA INTO PHP FILE
     *
     * @return   boolean
     */
    function saveAsPhpFile( $arrDataInfo )
    {

        /*
        <?php
        $tabResAnalyse = array(
            array("DOMAINE"=>"www.test.com","URL"=>"/prod/test.html"),
            array("DOMAINE"=>"www.test.fr","URL"=>"/soc/test2.html"),
        );
        ?>
        */
        $phpContent = '    array(';
        foreach ( $arrDataInfo as $key => $value )
        {
            $phpContent .= "\"" . $key . "\"=>\"" . addslashes($value) . "\", ";
        }

        $phpContent .= ")," . "\n";

        $this->objFile = new File( $this->resultDirPhp . $this->resultFileNamePhp );
        $this->objFile->append( $phpContent );

    }

    /**
     * SAVE DATA INTO PHP FILE HEADER PART
     * @return null
     *
     */
    function saveAsPhpFileHeader()
    {
        $phpContent  = "<?php" . "\n";
        $phpContent .= "\$tabResAnalyse = array(" . "\n";

        $this->objFile = new File( $this->resultDirPhp . $this->resultFileNamePhp );
        $this->objFile->putContents( $phpContent );
    }

    /**
     * SAVE DATA INTO PHP FILE HEADER PART
     * @return null
     *
     */
    function saveAsPhpFileFooter()
    {
        $phpContent  = ");" . "\n";
        $phpContent .= "?>" . "\n";

        $this->objFile = new File( $this->resultDirPhp . $this->resultFileNamePhp );
        $this->objFile->append( $phpContent );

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
	function arrayCombine( $keys, $values )
    {
      if ( count($keys) != count($values) )
       return null;

      $keys = array_values($keys);
      $values = array_values($values);

      foreach( $keys as $index => $key )
         $newarray[$key] = $values[$index];

      return $newarray;
    }
}
?>