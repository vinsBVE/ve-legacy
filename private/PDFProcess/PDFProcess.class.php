<?php

ini_set( 'max_execution_time', 0 );

/**
 * Max waiting time for PDFExtractor result in seconds
 */
define( 'PDFPROCESS_BASE_WAIT', 120 );
define( 'PDFPROCESS_MAX_WAIT', 30 );
define( 'PDFPROCESS_LOG_FREQUENCY', 'Weekly' );

class PDFProcess {

    protected $ssh;
    protected $objGlobal;
    protected $resultPDF;
    protected $error;
    protected $logManager;
    protected $remote_paths;




    /**
     * Class constructor.
     */
     public function __construct() {
        global $__GLOB__;
        $this->objGlobal= $__GLOB__;
        $this->resultPDF= array();
        $this->remote_paths= array();
        $this->includePDFLib();
     }

    /**
     * Init class members : get PDF list and create a PoPSSH object
     * @param array $listPDF Array of IDPDF to process
     * @param array $sshConnexionData [OPTIONNAL] If provided use $sshConnexionData[host/user/pass/port] instead of popssh.const.php values
     */
     public function init($sshConnexionData=false) {

        // GestionLog
        $this->logManager = new GestionLog();
        if( !$this->logManager->init( '/PDFProcess/PDFProcess_'.date('Y-m-d').'-'.time().'.txt', PDFPROCESS_LOG_FREQUENCY, 'a') ) {
        	$this->error= "PDFProcess INIT ERROR : log init (".'/PDFProcess/PDFProcess_'.date('Y-m-d').'-'.time().'.txt'.")...";
            return false;
        }


        $this->resultPDF= array();

    	// Includes popssh default constants
        global $__GLOB__;
        include_once "/home/dirind/www/".$this->objGlobal->SITE_NAME()."/const/winssh.const.php";
        $ssh_host = WINPDF_HOST;
        $ssh_login= WINPDF_LOGIN;
        $ssh_pass = WINPDF_PASS;
        $ssh_port = WINPDF_PORT;
        $ssh_c_path = WINPDF_C_PATH;
        $ssh_c_winpath = WINPDF_C_WINPATH;
        $ssh_home = WINPDF_HOME;
        $ssh_winhome = WINPDF_WINHOME;
        $ssh_password_remover = WINPDF_PASSWD_REMOVER_PATH;
        $ssh_pdfextractor= WINPDF_PDFEXTRACTOR_PATH;

        if( is_array($sshConnexionData) ) {
            if( strlen($sshConnexionData['host'])>0) $ssh_host= $sshConnexionData['host'];
            if( strlen($sshConnexionData['login'])>0) $ssh_login= $sshConnexionData['login'];
            if( strlen($sshConnexionData['pass'])>0) $ssh_pass= $sshConnexionData['pass'];
            if( strlen($sshConnexionData['port'])>0) $ssh_port= $sshConnexionData['port'];
            if( strlen($sshConnexionData['c_path'])>0) $ssh_c_path= $sshConnexionData['c_path'];
            if( strlen($sshConnexionData['c_winpath'])>0) $ssh_c_winpath= $sshConnexionData['c_winpath'];
            if( strlen($sshConnexionData['home'])>0) $ssh_home= $sshConnexionData['home'];
            if( strlen($sshConnexionData['winhome'])>0) $ssh_winhome= $sshConnexionData['winhome'];
            if( strlen($sshConnexionData['password_remover'])>0) $ssh_password_remover= $sshConnexionData['password_remover'];
        }

        if( $this->initSSH( $ssh_host, $ssh_login, $ssh_pass, $ssh_port ) ) {
        	$this->error= $this->ssh->getError();
            $msg= "PDFProcess INIT ERROR : initSSH (".$this->error.")";
            $this->logManager->write( $msg );echo '**'.$this->error.'**';
            return false;
        }

        $this->remote_paths= array(
            'C_PATH' => $ssh_c_path,
            'C_WINPATH' => $ssh_c_winpath,
            'HOME_PATH' => $ssh_home,
            'HOME_WINPATH' => $ssh_winhome,
            'PASSWD_REMOVER' => $ssh_password_remover,
            'PDFEXTRACTOR' => $ssh_pdfextractor
        );

        return true;

     }

    /**
     * Returns error string
     * @return string
     */
    public function getError() {
        return $this->error;
    }

     /**
      * Launch global process
      */
     public function process($listPDF) {
        if( !is_array($listPDF) ) return true;

        $msg= "********** PDFProcess **********";
        $msg.= "\n\nInput PDF array : " . var_export($listPDF, true) . "\n\n";
        $this->logManager->write( $msg, true );

        // Process each PDF successively
        foreach( $listPDF as $curPDF ) {
            $stopProcess= false;
            $msg= "==========  Processing : ".implode( " || ", $curPDF )." ==========\n";
            // Transform input array into formated data
            $PDFData= $this->formatInputData( $curPDF );
            $msg.= "PDFData : " . var_export($PDFData, true) . "\n\n";
            $this->logManager->write( $msg );

            // Create local directories if not found
            if( !file_exists( $PDFData['localVODir']) ) {
            	if( !mkdir($PDFData['localVODir'],0777) ) {
            		$this->logManager->write( "** Unable to create local VO directory (".$PDFData['localVODir'].") ... ABORD **", true);
                    $this->error= "Unable to create local VO directory : ".$PDFData['localVODir'];
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'INIT';
                    $PDFData['ERROR_STRING']= $this->getError();
                    $stopProcess= true;
            	}
                else {
                    $this->logManager->write("> local VO directory missing. Creation OK\n", true);
                }
            }

            if( !file_exists( $PDFData['localPagesDir']) ) {
                if( !mkdir($PDFData['localPagesDir'],0777) ) {
                    $this->logManager->write( "** Unable to create local pages directory (".$PDFData['localPagesDir'].") ... ABORD **", true);
                    $this->error= "Unable to create local pages directory : ".$PDFData['localPagesDir'];
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'INIT';
                    $PDFData['ERROR_STRING']= $this->getError();
                    $stopProcess= true;
                }
                else {
                    $this->logManager->write("> local pages directory missing. Creation OK\n", true);
                }
            }


            // Upload PDF on Windows server
            if( !$stopProcess ) {
                $this->logManager->write( "> VO UPLOAD : ", true );
                if( !$this->uploadPDF($PDFData) ) {
                    $this->logManager->write( "> VO UPLOAD ERROR (".$this->getError().") \n" );
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'UPLOAD';
                    $PDFData['ERROR_STRING']= $this->getError();
                    $stopProcess= true;
                    $this->logManager->write( "ERROR");
                }
                else {
                    $this->logManager->write( "OK" );
                }
            }


            // Disable PDF password if exists
            if( !$stopProcess ) {
                $this->logManager->write( "> VO DECRYPT : ", true );
                if( !$this->decryptPDF($PDFData) ) {
                    $this->logManager->write( "> VO DECRYPT ERROR (".$this->getError().") \n" );
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'DECRYPT';
                    $PDFData['ERROR_STRING']= $this->getError();
                    $stopProcess= true;
                    $this->logManager->write( "ERROR");
                }
                else {
                    $this->logManager->write( "OK" );
                }
            }


            // Launch PDFExtractor
            if( !$stopProcess ) {
                $tmpTime= time();
                $this->logManager->write( "> LAUNCH PDFExtractor (time = $tmpTime) : ", true );
                if( !$this->launchPDFExtractor($PDFData, $PDFExtractor_logFile, $PDFExtractor_errorFile) ) {
                    $this->logManager->write( "> PDFExtractor ERROR (".$this->getError().") \n" );
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'PDFEXTRACTOR';
                    $PDFData['ERROR_STRING']= $this->getError()."\nError file content : ".$this->ssh->fileContents($PDFExtractor_errorFile);

                    $stopProcess= true;
                    $this->logManager->write( "FINISHED ERROR (".(time() - $tmpTime)." sec)", true);
                    // Write PDFExtractor logfile & error file contents
                    $this->logManager->write( "> PDFExtractor logFile content : \n".$this->ssh->fileContents($PDFExtractor_logFile)."\n\n");
                    $this->logManager->write( "> PDFExtractor errorFile content : \n".$this->ssh->fileContents($PDFExtractor_errorFile)."\n\n");
                }
                else {
                    $this->logManager->write( "FINISHED OK (".(time() - $tmpTime)." sec)", true );
                }
            }

            // Write PDFExtractor logfile & error file contents
            //$this->logManager->write( "> PDFExtractor logFile content : \n".$this->ssh->fileContents($PDFExtractor_logFile)."\n\n");


            // Download PDFExtractor result files
            if( !$stopProcess ) {
               $tmpTime= time();
                $this->logManager->write( "> DOWNLOAD (time = $tmpTime) : ", true );
                if( !$this->downloadPDFFile($PDFData) ) {
                    $PDFData['ERROR_STATUS']= 1;
                    $PDFData['ERROR_STATE']= 'DOWNLOAD';
                    $PDFData['ERROR_STRING']= $this->getError();

                    // Cleans local pages files
                    $cmdCleanLocalFiles= "rm -f ".$PDFData['localPagesDir'].'/'.$PDFData['ID'].'_*';
                    include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/restricted/lib/PHPExec.class.php';
                    PHPExec::run( $cmdCleanLocalFiles );
                    $this->logManager->write( "ERROR (".(time() - $tmpTime)." sec)");
                }
                else {
                    $this->logManager->write( "OK (".(time() - $tmpTime)." sec)" );
                }

            }

            // Adds PDFData main keys to member resultPDF array
            $this->updatePDFData( $PDFData );

            // Cleans remote dir
            if( !$this->cleanRemoteFiles( $PDFData ) ) {
                $this->logManager->write( "> CLEAN ERROR : remote files not deleted (".$this->getError().")", true );
            }
            else {
                $this->logManager->write( "> REMOTE FILES CLEAN OK", true );
            }


            $this->logManager->write( "PDF processed. Result :\n" . var_export($this->resultPDF[$PDFData['ID']], true) . "\n", true);

			$this->logManager->write( "\n\n==================================================\n\n\n");

        }

        $this->postProcess();
        return true;
     }

    /**
     * Initialize SSH protocol transfert object
     */
    protected function initSSH($ssh_host, $ssh_login, $ssh_pass, $ssh_port) {
        include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/restricted/lib/PoPSSH.class.php';
        $this->ssh = new PoPSSH();
        $this->ssh->setAutoReconnect();

        return $this->ssh->openConnexion( $ssh_host, $ssh_login, $ssh_pass, $ssh_port );

    }

    /**
     * Returns PDF unique ID from param
     * MUST be extended
     */
    protected function getPDFUniqueID( $PDFData ) { return false; }

    /**
     * Returns PDF VO file from param
     * MUST be extended
     */
    protected function getPDFSourceFile( $PDFData ) { return false; }

    /**
     * Returns PDF page files directory from param
     * MUST be extended
     */
    protected function getPDFOutputDir( $PDFData ) { return false; }

    /**
     * Returns PDF language from param
     * MUST be extended
     */
    protected function getPDFLangue( $PDFData ) { return false; }

    /**
     * Returns PDF Number Of ProcessLaunch from param
     * MUST be extended
     */
    protected function getPDFNumberOfProcessLaunch( $PDFData ) { return false; }

    /**
     * includes PDF specific lib
     * MUST be extended
     */
    protected function includePDFLib() { return false; }

    /**
     * Initialize PDF array
     */
    protected function formatInputData( $data ) {
        $ret= array(
            'ID' => $this->getPDFUniqueID( $data ),
            'ERROR_STATUS' => 0,
            'ERROR_STATE' => '',
            'ERROR_STRING' => '',
            'VO' => basename($this->getPDFSourceFile( $data )),
            'localVODir' => dirname($this->getPDFSourceFile( $data )),
            'localPagesDir' => $this->getPDFOutputDir( $data ),
            'remoteDir' => 'PDFProcess_input/'.$this->getPDFUniqueID( $data ),
            'Langue' => $this->getPDFLangue( $data ),
			'NumberOfProcessLaunch' => $this->getPDFNumberOfProcessLaunch( $data ),
            'initialData' => $data,
        );
        // Lance pdfinfo pour récupérer les infos supplémentaires
        $info = "/usr/bin/pdfinfo '".$ret['localVODir'].'/'.$ret['VO']."' 2> /dev/null";
        $pdf_infos = array();
        $out = array(); $err = "";
        exec($info,$out,$err);
        if( is_array( $out ) ) {
            for($i=0;$i<count($out);$i++){
                if(preg_match("/([^:]+):(.*)/",$out[$i],$matches)){
                    $pdf_infos[trim($matches[1])] = trim($matches[2]);
                }
            }
        }
        $ret['info']= $pdf_infos;
        return $ret;
      }

    /**
     * Send a PDF to windows server for PDFExtractor
     */
    protected function uploadPDF($PDFData) {

        // Create remote dir
        $this->ssh->execCommand( 'mkdir '.$PDFData['remoteDir'] );
        if( !$this->ssh->fileExists( $PDFData['remoteDir']) ) {
        	$this->error= 'mkdir '.$PDFData['remoteDir']." : Remote dir creation error (".$this->ssh->getError().")";
            return false;
        }

        // Send VO on windows server
        $localFile = $PDFData['localVODir'].'/'.$PDFData['VO'];
        $remoteFile = $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['VO'];

        $sendReturn = $this->ssh->sendFile($localFile ,  $remoteFile);
        if(!$sendReturn or !$this->ssh->fileExists($PDFData['remoteDir'].'/'.$PDFData['VO'])) {
        	$this->error= "VO upload transfert error (".$this->ssh->getError().")";
            return false;
        }
       return true;
    }

    /**
     * Remove password from crypted PDF if needed. Returns true on a non crypted file
     */
    protected function decryptPDF($PDFData) {

        // Returns true on a non crypted file
        if( isset( $PDFData['info']['Encrypted']) && $PDFData['info']['Encrypted'] == 'no') return true;

        $sourceFile= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['VO'];
        $destFile= $sourceFile;
        $logFile= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'].'/pdfDecrypt.log';

        $commandLine= $this->remote_paths['C_PATH'].$this->remote_paths['PASSWD_REMOVER']." -i $sourceFile -o $destFile -l $logFile ";

        $retour= $this->ssh->execCommand( $commandLine );

        // Opens pdfDecrypt logfile and check last line
        $logFileLastLine= addslashes(trim( $this->ssh->execCommand( "tail -1 $logFile" )));

        $ret= preg_match( '/file succeed\.$/', $logFileLastLine );
        if( !$ret ) $this->error= "pdfDecrypt Error (".$logFileLastLine.")";
        return $ret;
    }

    /**
     * Executes PDFExtractor on Windows server and check output
     * @param array $PDFData PDF data array
     * @param string $logFilePath Path to PDFExtractor log file (to write it in the global log file)
     * @param string $errorFilePath Path to PDFExtractor log file (to write it in the global log file)
     * @return boolean
     */
    protected function launchPDFExtractor($PDFData, &$logFilePath, &$errorFilePath) {

        $sourceFile= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['VO'];
        $destDir= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'];
        $errorFile= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'].'/PDFExtractor.error';
        $logFile= $this->remote_paths['C_WINPATH'].$this->remote_paths['HOME_WINPATH'].'/'.$PDFData['remoteDir'].'/PDFExtractor.error';
        $logFilePath= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/PDFExtractor.log';
        $errorFilePath= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/PDFExtractor.error';
        $defaultErrorFile= $this->remote_paths['HOME_PATH'].'/PDFExtractor_lock/PDFExtractor.error.txt';

        $commandLine= $this->remote_paths['C_WINPATH'].$this->remote_paths['PDFEXTRACTOR']." -i $sourceFile -id ".$PDFData['ID']." -o $destDir -e $errorFile ";

        // Create lock file with PDFExtractor command line inside
        $lockFile= $this->remote_paths['HOME_PATH'].'/PDFExtractor_lock/PDFExtractor.lock.txt';
        if( $this->ssh->fileExists( $lockFile ) ) {
            $this->logManager->write( "Found a lock file before creating it... Call to killPDFExtractor...", true );
        	$this->killPDFExtractorProcess();
        }
        $cmdWriteLockFile= "echo '$commandLine' > $lockFile";
        $retour= $this->ssh->execCommand( $cmdWriteLockFile );
        sleep(10);
        // Wait for PDFExtractor end
        $startProcessTime = time();
    	$timeLimit= time() + PDFPROCESS_BASE_WAIT + (PDFPROCESS_MAX_WAIT * $PDFData['info']['Pages'] );
        $lockFile= $this->remote_paths['HOME_PATH'].'/PDFExtractor_lock/PDFExtractor.lock.txt';
        $this->logManager->write( "Time is ".time()."(".date('Y-m-d H:i:s').") limit is $timeLimit (".date('Y-m-d H:i:s', $timeLimit).")", true);
        $startLockFileContent = $this->ssh->fileContents($lockFile);
        preg_match("#\-id ([0-9]{1,20}) \-o#", $startLockFileContent, $out);


        // Scans for the lockFile existence every 5 seconds until time limit
        // on laisse 3 essais au cas ou la connexion SSH serait coupée
        $nbTry = 3;
        while( $nbTry > 0 && time() < $timeLimit ) {
        	 sleep( 5 );
             $this->logManager->write( "\n\t\t\t... ".time()." ...($nbTry) Limit is ".$timeLimit.' Time left : '.( $timeLimit -time()));
        	 if (!$this->ssh->fileExists( $lockFile )) {
        	 	$nbTry--;
        	 }
		}

        $this->logManager->write( "Sortie de la boucle : time=".time()." Fichier lock=".($this->ssh->fileExists( $lockFile )?'Trouvé (content='.$this->ssh->fileContents($lockFile).')':'Absent'), true);

        // if time limit reached, returns false
        if ( $this->ssh->fileExists( $lockFile ) ) {
        	$endLockFileContent = $this->ssh->fileContents($lockFile);
        	preg_match("#\-id ([0-9]{1,20}) \-o#", $endLockFileContent, $out2);
            $this->error= "PDFExtractor lock file : time limit reached (StartTime:".$startProcessTime.", MaxCalculedTime:".$timeLimit.", CurrentTime:".time().") - (StartLockFileContent: [".$out[1]."] EndLockFileContent: [".$out2[1]."])";
            $this->killPDFExtractorProcess();
            return false;
        }
		$this->logManager->write("Time limit not reached... \n", true);
        // Analyze PDFExtractor : if no error file found, checks the .bat default output else checks error file size
        if( !$this->ssh->fileExists( $errorFile ) ) {
        	$this->logManager->write("Change error file, use $defaultErrorFile... \n", true);
            $errorFile= $defaultErrorFile;
            $errorFilePath= $defaultErrorFile;
        }


        // If PDFExtractor failed, some result files (exept txt files which are optinnals) should miss
        // Count PDFExtractor result files
        $baseFile= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['ID'].'_';
        $this->logManager->write("Before PDF count \n", true);
        $nbResultPDF= intval($this->ssh->execCommand( "ls -l ".$baseFile.'[0-9]*.pdf | wc -l' ));
        $this->logManager->write("Before JPG count \n", true);
        $nbResultJPG= intval($this->ssh->execCommand( "ls -l ".$baseFile.'*.jpg | wc -l' ));
		$this->logManager->write("Out of counts : $nbResultPDF PDFs $nbResultJPG JPGs \n", true);
        if( $nbResultPDF != $PDFData['info']['Pages'] || $nbResultJPG < ( $PDFData['info']['Pages'] * 2 ) ) {
        	$this->error= "PDFExtractor ERROR : expected files missing : $nbResultPDF / ".$PDFData['info']['Pages']." PDF | $nbResultJPG / ".$PDFData['info']['Pages']." JPG";
            $this->killPDFExtractorProcess();
            return false;
        }
		$this->logManager->write("PDFExtractor OK : call to killPDFExtractor and return true \n", true);
        $this->killPDFExtractorProcess();
        return true;
    }


    /**
     * Download PDFExtractor result files from WIndows server
     */
    protected function downloadPDFFile($PDFData) {

        // Optimzed VO download
        //$optimizedVO= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['ID'].'.pdf';
        //$this->ssh->getFile($optimizedVO,$PDFData['localVODir'].'/'.$PDFData['ID'].'.pdf');

        // List of page files extensions
        $listPageFilesExtension= array( '.pdf', '.jpg', 'b.jpg', 'm.jpg', '.txt');


        // Get pages files
        for($i=1; $i<=$PDFData['info']['Pages']; $i++) {

            $remotePageFile_name= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'].'/'.$PDFData['ID'].'_'.$i;
            $localPageFile_name= $PDFData['localPagesDir'].'/'.$PDFData['ID'].'_'.$i;


            // Get each file for the current page
            foreach( $listPageFilesExtension as $ext ) {

               if(file_exists($localPageFile_name.$ext))
               {
               		unlink( $localPageFile_name.$ext );
               }
               if( $ext != '.txt' || $this->ssh->fileExists( $remotePageFile_name.$ext ) ) {
                    $this->ssh->getFile($remotePageFile_name.$ext, $localPageFile_name.$ext);
                    $this->logManager->write( "Downloading remote $remotePageFile_name$ext to local $localPageFile_name$ext ... ", true );
                    if( file_exists( $localPageFile_name.$ext ) ) {
                    	$this->logManager->write( " OK\n" );
                        // Set permissions on the file for further applications like pages rotation
                        @chmod($localPageFile_name.$ext, 0777);
                    }
                    else {
                        sleep(1);
                        $this->ssh->getFile($remotePageFile_name.$ext, $localPageFile_name.$ext);
                        if( file_exists( $localPageFile_name.$ext ) ) {
                            $this->logManager->write( " OK\n" );
                        }
                        else {
                            $this->logManager->write( " ERROR !" );
                            $this->error= "Unable to download remote $remotePageFile_name$ext to local $localPageFile_name$ext\n";
                            return false;
                        }
                   }
               }
               else if($ext != '.txt')
               {
					$this->logManager->write( $remotePageFile_name.$ext.' does not exist!'."\n" );
               }
           }
       }

        $this->logManager->write( "\n" );
        return true;

    }

    /**
     * Fill resultPDF with post processing needed infos
     * Must be extended
     * @return void
     */
    protected function updatePDFData($PDFData) { return false; }

    /**
     * Cleans remote PDF directory
     * @return boolean
     */
    protected function cleanRemoteFiles( $PDFData ) {

        $remoteDir= $this->remote_paths['HOME_PATH'].'/'.$PDFData['remoteDir'];
        if( $this->ssh->fileExists( $remoteDir ) ) {
    	   $result= $this->ssh->execCommand( "rm -rf ".$remoteDir);
        }
        if( $this->ssh->fileExists( $remoteDir ) ) {
        	$this->error= "Command rm -rf ".$remoteDir." : ".$result;
            return false;
        }
        return true;
    }

    /**
     * Kills PDFExtractor process if blocked : creates a file checked by a cron to kill PDFExtractor processus and wait for the file suppression
     *
     */
    protected function killPDFExtractorProcess() {
        $this->logManager->write( "** Call to killPDFExtractor **", true);
        $killFile= $this->remote_paths['HOME_PATH'].'/PDFExtractor_lock/killPDFExtractor.txt';
    	$this->ssh->execCommand("echo 1 > $killFile");

        // Cron is launched every minutes
        $timeLimit= time() + 60;
        $this->logManager->write( " Time limit is $timeLimit\n");

        // Wait for file suppression by the cron
        while( $this->ssh->fileExists( $killFile ) && time() < $timeLimit ) {
            $this->logManager->write( "        ** killPDFExtactor loop : ".time()." (".($timeLimit - time())." left) **\n");
        	sleep( 3 );
        }
        $this->logManager->write( "** killPDFExtractor out of loop\n", true);
        // If file exists after time limit, try a last sleep(5)
        if( $this->ssh->fileExists( $killFile ) ) {
            $this->logManager->write("** killPDFExtractor : file exists... trying to sleep 5 **", true);
        	sleep(5);
        }

        $return= !$this->ssh->fileExists( $killFile );
        $this->logManager->write("** killPDFExtractor returns ".($return?'true':'false')." **\n", true);
        return $return;
    }

    /**
     * Post processing : update DBs
     * MUST be extended
     */
    protected function postProcess() { return false; }

    /**
     * Return filepath of the class logFile
     */
    public function getLogFilePath() {
        return $this->logManager->getFileFullPath();
    }


}
?>
