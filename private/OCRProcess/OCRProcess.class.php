<?php

include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/OCRProcess/OCRProcess.const.php';
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/lib/LibCataloguePDF.class.php');

class OCRProcess {

    protected $ssh;
    protected $objGlobal;
    protected $error;
    protected $logManager;
    protected $remote_paths;
	protected $listFiles = false;
	protected $listFilesInTMP = false;

    public function __construct() {
        global $__GLOB__;
        $this->objGlobal= $__GLOB__;
        $this->remote_paths= array();
        $this->listFiles= false;
    }

    public function init($sshConnexionData=false) {
        global $__GLOB__;
        // GestionLog
        $this->logManager = new GestionLog();
        if( !$this->logManager->init( '/OCRProcess/OCRProcess_'.date('Y-m-d').'-'.time().'.txt', 'Monthly', 'a+') ) {
            $this->error= "OCRProcess INIT ERROR : log init (".'/OCRProcess/'.time().'.txt'.")...";
            return false;
        }

        // Includes popssh default constants
        include_once "/home/dirind/www/".$this->objGlobal->SITE_NAME()."/const/winssh.const.php";
        $ssh_host = WINOCR_HOST;
        $ssh_login= WINOCR_LOGIN;
        $ssh_pass = WINOCR_PASS;
        $ssh_port = WINOCR_PORT;
        $ssh_c_path = WINOCR_C_PATH;
        $ssh_home = WINOCR_HOME;
        $ssh_ocr_base_path = WINOCR_BASE_PATH;

        if( is_array($sshConnexionData) ) {
            if( strlen($sshConnexionData['host'])>0) $ssh_host= $sshConnexionData['host'];
            if( strlen($sshConnexionData['login'])>0) $ssh_login= $sshConnexionData['login'];
            if( strlen($sshConnexionData['pass'])>0) $ssh_pass= $sshConnexionData['pass'];
            if( strlen($sshConnexionData['port'])>0) $ssh_port= $sshConnexionData['port'];
            if( strlen($sshConnexionData['home'])>0) $ssh_home= $sshConnexionData['home'];
            if( strlen($sshConnexionData['c_path'])>0) $ssh_c_path= $sshConnexionData['c_path'];
            if( strlen($sshConnexionData['ocr_base_path'])>0) $ssh_ocr_base_path= $sshConnexionData['ocr_base_path'];
        }

        if( $this->initSSH( $ssh_host, $ssh_login, $ssh_pass, $ssh_port ) ) {
            $this->error= $this->ssh->getError();
            $msg= "OCRProcess INIT ERROR : initSSH (".$this->error.")";
            $this->logManager->write( $msg );
            return false;
        }

        $this->remote_paths= array(
            'TMP_DIR' => $ssh_ocr_base_path.'/'.WINOCR_TMP_DIRNAME,
            'OUTPUT_DIR' => $ssh_ocr_base_path.'/'.WINOCR_SUCCESS_DIRNAME,
            'RETRY_DIR' => $ssh_ocr_base_path.'/'.WINOCR_RETRY_DIRNAME,
            'ERROR_DIR' => $ssh_ocr_base_path.'/'.WINOCR_ERROR_DIRNAME,
        );

        return true;
    }

    protected function initSSH($ssh_host, $ssh_login, $ssh_pass, $ssh_port) {
        include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/restricted/lib/PoPSSH.class.php';
        $this->ssh = new PoPSSH();
        $this->ssh->setAutoReconnect();
        return $this->ssh->openConnexion( $ssh_host, $ssh_login, $ssh_pass, $ssh_port );

    }


    /**
     * Send PDF file to OCR
     * @return array Format : array[0]= number of success array[1]= number of errors
     */
    public function sendWaitingPDFToOCR() {
        $this->logManager->write( "*** sendWaitingPDFToOCR() ***", true );
        // Checks number of files in the OCR tmp directory
        $cmd= "ls ".$this->remote_paths['TMP_DIR'].'/'.$this->objGlobal->SITE_ID().'_* 2>/dev/null | wc -l';
        $nbFiles= intval(trim($this->ssh->execCommand( $cmd )));


        $this->logManager->write( "RETOUR DU COMPTAGE DE TMP_DIR (cmd=$cmd) Nb res : $nbFiles\n", true);
        if( $nbFiles >= OCRPROCESS_TMPDIR_MAX_CAPACITY ) {
        	$this->logManager->write( "Found $nbFiles files in OCR tmp dir, limit is ".OCRPROCESS_TMPDIR_MAX_CAPACITY.". No more files to send.\n", true );
            return 0;
        }

        $query= "
SELECT d.ID as DetailID, d.IDPDF as PdfID, d.Page as DetailPage, p.IDSociete as PdfSoc
FROM PDFDetails d
INNER JOIN PDF p on d.IDPDF=p.ID
WHERE `TextProcessed`=0 AND OCRMsg='None'
ORDER BY p.DateUploadPDF ASC
LIMIT 0,".OCRPROCESS_SEND_PDF_LIMIT;
        $res= mysql_load_balanced_query( $query );
        if( !$res ) {
            $this->logManager->write( "Query ERROR : $query\n", true);
            return -1;
        }
        $result= 0;

        $this->logManager->write( "List of files to send to OCR : \n  - ID Societe / ID PDF / Page > local file > remote file\n", true );

        while( $curPDF = mysql_fetch_assoc( $res ) ) {
        	$localPDF= $this->getLocalFile( $this->objGlobal->SITE_ID(), $curPDF['PdfSoc'], $curPDF['PdfID'], $curPDF['DetailPage'], 'pdf' );
            $OCRfilename= $this->getOCRFileName( $this->objGlobal->SITE_ID(), $curPDF['PdfSoc'], $curPDF['PdfID'], $curPDF['DetailPage'], 'pdf' );
            $this->logManager->write("  - ".$curPDF['PdfSoc']." / ".$curPDF['PdfID'].' / '.$curPDF['DetailPage'].' > '.$localPDF.' > '.$OCRfilename."\n" );
            if( $this->ssh->sendFile($localPDF,$this->remote_paths['TMP_DIR'].'/'.$OCRfilename ) ) {
            	$queryUp= "UPDATE PDFDetails SET OCRMsg='PDF_Sent' WHERE ID=".$curPDF['DetailID'];
                $resUp= mysql_load_balanced_query( $queryUp );
                if( !$resUp ) {
                	$this->logManager->write( "ERROR : sendWaitingPDFToOCR : file uploaded but DB update failed : " . var_export($curPDF, true) . "\n" );
                }
            }
            else {
                    $queryUp= "UPDATE PDFDetails SET Search='', Indexation='OCR', OCRMsg='Error', TextProcessed=1 WHERE ID=".$curPDF['DetailID'];
			        $resUp= mysql_load_balanced_query( $queryUp );

			        $this->logManager->write( "ERROR : sendWaitingPDFToOCR : file upload failed : " . var_export($curPDF, true)."\n" );

			        if( !$resUp ) {
			        	$this->logManager->write( "ERROR : sendWaitingPDFToOCR : file upload failed and DB update failed : " . var_export($curPDF, true) . "\n" );
			        }
            }
            $result++;
        }

        return $result;

    }

    /**
     * Check for error resulted files on OCR server
     */
    public function checkErrorFiles() {

    	$cmd= "ls ".$this->remote_paths['ERROR_DIR'].'/'.$this->objGlobal->SITE_ID().'_* 2>/dev/null';
        $list= trim($this->ssh->execCommand( $cmd ));
        $listFiles= explode( "\n", $list );

        $this->logManager->write( "*** checkErrorFiles() ***\n", true );

        if( trim($list) == '' || !is_array( $listFiles) ) return 0;

        if( count( $listFiles ) > 0 ) {
        	$this->logManager->write( "> Found ".count( $listFiles )." files in error. :\n", true );
        }

        $nbFiles= count( $listFiles );
        foreach( $listFiles as $file ) {
            $file= basename( $file );
            if( $file)
            $this->logManager->write( "- $file | " );
            $info= $this->getInfoFromFilename( $file );
            if( $info == false ) {
                $this->logManager->write( "ERROR : Unable to get info from filename\n" );
                continue;
            }


            if( !$this->setPDFInError($info['site_id'], $info['idSoc'], $info['idpdf'], $info['page']) ) {
                $this->logManager->write(' '.$this->getError());
            }
            else $this->logManager->write(' DB update OK ');

             // Delete remote text file
            $this->ssh->execCommand( "rm -f ".$this->remote_paths['ERROR_DIR'].'/'.$file );
            if( $this->ssh->fileExists( $this->remote_paths['ERROR_DIR'].'/'.$file ) ) {
                $this->logManager->write( " Download of error file OK but delete of the remote file failed : ".$this->remote_paths['ERROR_DIR'].'/'.$file."\n");
            }
            else $this->logManager->write(" Remote file cleaned.\n");
        }

        return $nbFiles;

    }

    /**
     * Send PDF file to OCR
     * @return array Format : array[0]= number of success array[1]= number of errors
     */
    public function checkNeededImages() {
        $cmd= "ls ".$this->remote_paths['RETRY_DIR'].'/'.$this->objGlobal->SITE_ID().'_* 2>/dev/null';
        $list= trim($this->ssh->execCommand( $cmd ));
        $listFiles= explode( "\n", $list );

        $this->logManager->write( "*** checkNeededImages() ***", true );
        if( trim($list) == '' || !is_array( $listFiles) ) {
            $this->logManager->write( "No PDF found in ".$this->remote_paths['RETRY_DIR']."\n", true);
            return 0;
        }

        $nbFiles= count( $listFiles );

        $this->logManager->write( "Found need JPG files : \n", true);
        foreach( $listFiles as $file ) {

            $file= basename( $file );
            if( $file == '.' || $file == '..' ) continue;
            $this->logManager->write( "- $file | ");
        	$info= $this->getInfoFromFilename( $file );
            if( $info == false ) {
                $this->logManager->write( "ERROR : Unable to get info from filename\n" );
                continue;
            }

            if( !$this->sendJPGToOCR($info['site_id'], $info['idSoc'], $info['idpdf'], $info['page']) ) {
            	$this->logManager->write($this->getError());
            }
            $this->ssh->execCommand( 'rm -f '.$this->remote_paths['RETRY_DIR'].'/'.$file );
            if( $this->ssh->fileExists( $this->remote_paths['RETRY_DIR'].'/'.$file ) ) {
                $this->logManager->write( "Envoi d'une image sur OCR mais suppression impossible du pdf\n" );
            }
            else $this->logManager->write( " OK \n");

        }
        return $nbFiles;
    }

    /**
     * Upload JPG image on OCR server then update the db (OCRMsg='JPG_Sent')
     */
    protected function sendJPGToOCR($siteID, $IDSoc, $IDPDF, $Page) {

        $idSoc= (int)$idSoc;
        $IDPDF= (int)$IDPDF;
        $Page= (int)$Page;

        $imgFile= $this->getLocalFile( $siteID, $IDSoc, $IDPDF, $Page , 'jpg' );
        if( !file_exists( $imgFile ) ) {
        	$this->error= "sendJPGToOCR error : unable to get local img file : $imgFile / getLocalFile( $siteID, $IDSoc, $IDPDF, $Page , 'jpg' )";
            return false;
        }

        if( !$this->ssh->sendFile( $imgFile, $this->remote_paths['TMP_DIR'].'/'.$this->getOCRFileName($siteID, $IDSoc, $IDPDF, $Page, 'jpg')) ) {
            $this->error= "sendJPGToOCR error : sending img file (".$this->ssh->getError().")";
            return false;
        }

        // Update PDFDetails.OCRStatus
        $query= "UPDATE PDFDetails SET OCRMsg='JPG_Sent' WHERE IDPDF=".$IDPDF.' AND Page='.$Page;
        $res= mysql_load_balanced_query( $query );
    	if( !$res ) {
    		$this->logManager->write( "sendJPGToOCR($siteID, $IDSoc, $IDPDF, $Page) : query error ($query)");
            return false;
    	}
        return true;
    }

    public function getError() {
        return $this->error;
    }

    protected function setPDFInError($siteID,$idSoc,$idPDF,$page) {
        $localFile= $this->getLocalFile( $siteID, $idSoc, $idPDF, $page, 'txt' );

        // Creates an empty text file
        $fd= fopen( $localFile, 'w+' );
        if( !$fd ) {
            $this->logManager->write("ERROR : Unable to create an empty txt file ($localFile)... ");
        }
        else {
            fclose( $fd );
            $this->logManager->write("Created an empty txt file ($localFile)... ");
        }

        $queryUp= "UPDATE PDFDetails SET Search='', Indexation='OCR', OCRMsg='Error', TextProcessed=1 WHERE IDPDF=".$idPDF." AND Page=".$page;
        $resUp= mysql_load_balanced_query( $queryUp );
        if( !$resUp ) {
        	$this->logManager->write("ERROR : Update query error.. ");
            $this->error= "Update query error : $queryUp ";
            return false;
        }
        return true;
    }

	protected function readListFiles($remotePaths) {
	    $cmd= "ls ".$remotePaths.'/'.$this->objGlobal->SITE_ID().'_* 2>/dev/null';
        $list= trim($this->ssh->execCommand( $cmd ));
        if($list!='') {
        	return explode( "\n", $list );
        }
        else {
        	return false;
        }
	}

	public function getListFiles(){
		if( $this->listFiles===false){
			$this->listFiles = $this->readListFiles($this->remote_paths['OUTPUT_DIR']);
		}
		return $this->listFiles;
	}

	public function getListFilesInTMP(){
		if( $this->listFilesInTMP===false){
			$this->listFilesInTMP = $this->readListFiles($this->remote_paths['TMP_DIR']);
		}
		return $this->listFilesInTMP;
	}

	public function extractListIdPdf($list){
		$tab = array();
		foreach($list as $url){
			if(preg_match('/\/cygdrive\/c\/www\/winOCR\/WinOCR_success\/'.$this->objGlobal->SITE_ID().'_s[0-9]+_c([0-9]+)_p[0-9]+.htm/', $url, $matches)){
				$tab[$matches[1]]['IDPDF'] = $matches[1];
				$tab[$matches[1]]['launchDate'] = date('Y/m/d H:i:s');
			}
		}
		return $tab;
	}

    /**
     * Downloads successfully processed files and updates db ()
     */
    public function downloadOCRProcessed() {
		$listFiles=$this->getListFiles();
        $this->logManager->write( "*** downloadOCRProcessed() ***\n", true );

        if(!is_array($listFiles) || !count($listFiles)) {
            $this->logManager->write( "No processed file found.\n", true);
            return 0;
        }


        $nbFilesOK= 0;
        //Liste des IDPdf qui ont été traité
        $treatedPdfList = array();
        foreach( $listFiles as $file ) {
            $file= basename( $file );
            $this->logManager->write( "- $file | " );
            $info= $this->getInfoFromFilename( $file );
            $updateRecoLgStatut = false;
            if( $info == false ) {
                $this->logManager->write( "ERROR Unable to get info from filename\n" );
                continue;
            }

            $localFile= $this->getLocalFile( $info['site_id'], $info['idSoc'], $info['idpdf'], $info['page'], 'txt' );

            // Download text file
            if( !$this->ssh->getFile($this->remote_paths['OUTPUT_DIR'].'/'.$file, $localFile) ) {
            	$this->logManager->write($this->ssh->getError().".. ");
            	$this->logManager->write( "ERROR Download of text file failed ($localFile)\n" );
                continue;
            }
            // On indique si l'on doit mettre à jour le champs RecoLgStatut et RecoLgLog de la table PDF ou non
			if(!array_key_exists($info['idpdf'], $treatedPdfList)){
			    $treatedPdfList[$info['idpdf']] = true;
			    $updateRecoLgStatut = true;
			}

            // Post Process file : cleans text and updates DB
            if( !$this->postProcessDownloadedFile( $localFile, $info, $updateRecoLgStatut ) ) {
            	$this->logManager->write( "postProcessDownloadedFile($localFile, \$info= array(site_id => ".$info['site_id'].", idSoc => ".$info['idSoc'].", idpdf => ".$info['idpdf'].", page => ".$info['page'].") ) ERROR : ".$this->getError()."\n");
                continue;
            }

             // Delete remote text file
            $this->ssh->execCommand( "rm -f ".$this->remote_paths['OUTPUT_DIR'].'/'.$file );
            if( $this->ssh->fileExists( $this->remote_paths['OUTPUT_DIR'].'/'.$file ) ) {
                $this->logManager->write( "Download of text file OK but delete of the remote file failed : ".$this->remote_paths['OUTPUT_DIR'].'/'.$file."\n" );
            }
            else {
            	$this->logManager->write( "DOWNLOAD OK\n");
                $nbFilesOK++;
            }
        }
        return $nbFilesOK;
    }


    /**
     * parse le nom d'un fichier et en deduit les infos de traitement : site_id idpdf page ocr_force (deja passé dans l'ocr)
     * @param string $fichier File name
     * @param string $extension Can be regexp to match file extension
     * @return array Array keys : site_id idSoc idpdf page ocr_force / false if dont match
     */
    public function getInfoFromFilename($fichier,$extention="\w+"){

        $return = array();
        $match=array();
        $regexp = '/^(ae|di|ne|me)_s(\d+)_c(\d+)_p(\d+)(_ocr)?\.'.$extention.'$/';
        if(preg_match($regexp,$fichier,$match)){
            $site_id    = $match[1];
            $idSoc      = $match[2];
            $idpdf      = $match[3];
            $page       = $match[4];
            if(count($match)==6){
                $ocr_force  = $match[5];
                $return["ocr_force"] = true;
            }
            else{
                $ocr_force  = false;
                $return["ocr_force"] = false;
            }
            $return["site_id"]  = $site_id;
            $return['idSoc']    = $idSoc;
            $return["idpdf"]    = $idpdf;
            $return["page"]     = $page;
            return $return;
        }

        return false;
    }

    public function getLocalFile( $siteID, $idSoc, $IDPDF, $page, $type ) {

        if( empty( $siteID ) || empty( $idSoc ) || empty( $IDPDF ) || empty( $page ) ) return false;

        switch( $type ) {
        	case 'jpg':
                $extension= 'b.jpg';
                break;
            case 'pdf':
                $extension= '.pdf';
                break;
            case 'txt':
                $extension= '.txt';
                break;
            default:
                return false;
        }


        return '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/pdf/repository_'.$siteID.'/'.$idSoc.'/'.$IDPDF.'_'.$page.$extension;
    }


    protected function getOCRFileName( $siteID, $idSoc, $IDPDF, $page, $ext='pdf', $ocr=false ) {
    	$ret= $siteID.'_s'.$idSoc.'_c'.$IDPDF.'_p'.$page;
        if( $ocr ) $ret.= '_ocr';

        $ret.= '.'.$ext;
        return $ret;
    }

    /**
     * Cleans downloaded text file from html non pertinent content and update DB
     */
    protected function postProcessDownloadedFile($file, $PDFData, $updateRecoLgStatut = false) {

        if( !file_exists( $file ) ) {
            $this->error= "Unable to find local text file";
            return false;
        }

        $text= file_get_contents( $file );
        // cleans OCR output file contents
        $text= $this->cleanOCROutputText( $text );
        file_put_contents( $file, $text );

        // To call traitement_motcle we must have the language of the PDF
        $queryPDF= "SELECT Langue, Pages as TotalPages FROM PDF WHERE ID=".$PDFData['idpdf'];
        $resPDF= mysql_load_balanced_query( $queryPDF );
        if( !$resPDF ) {
        	$this->error= "Language select query error : $queryPDF";
            return false;
        }
        $PDFtab= mysql_fetch_assoc( $resPDF );
        $text= traitement_motcle($text, $PDFtab['Langue']);


        $query= "UPDATE PDFDetails SET Search=' ".mysql_real_escape_string($text)." ', Indexation='OCR', TextProcessed=1, OCRMsg='OK' WHERE IDPDF=".$PDFData['idpdf'].' AND Page='.$PDFData['page'];
        $res= mysql_load_balanced_query( $query );
        if( !$res ) {
        	$this->error= "Query update failed ($query)";
            return false;
        }
        // On Met à jour le champs RecoLgStatut et RecoLgLog de la table PDF
	    // Permet de savoir si le pdf contient du texte ou non et si la langue dans laquelle il a été uploadé est celle du contenu ou non
        if($updateRecoLgStatut){
            list($reco_lg_statut,$reco_lg_log) = LibCataloguePDF::detectPDFLanguage($PDFData['idpdf'], $PDFData['idSoc'], $PDFtab['Langue'], $PDFtab['TotalPages']);
            $queryUpPdf = "UPDATE PDF set RecoLgStatut=\"".$reco_lg_statut."\", RecoLgLog=\"".$reco_lg_log."\" WHERE ID='".$PDFData['idpdf']."'";
            $resUpPdf   = mysql_load_balanced_query($queryUpPdf);
            if(!$resUpPdf){
                $this->logManager->write( "ERROR : PDF RecoLgStatut : Query update failed : ".$queryUpPdf."\n" );
            }
        }

        return true;
    }

    public function cleanOCROutputText( $text ) {

		//nettoyage des caractères de mise en page
		$text = str_replace(array("\n", "\r", "\t"), ' ', $text);

		//récupération (si besoin) du contenu du body
		if(preg_match('/^.*< *body[^>]*>(.*)< *\/ *body.*$/mi', $text, $matches)){
			$text = $matches[1];
		}

        // Suppression de toutes les balises or presentation basique
		$acceptedTags= array( 'h1', 'h2', 'h3', 'h4', 'b', 'strong' );
        $text= strip_tags( $text, '<'.implode( '><', $acceptedTags).'>' );

        // Nettoyage des style et autres attributs dangereux des balises ci-dessus
        $regexp = array('/<\s*(\/?)\s*('.implode('|',$acceptedTags).')[^>]*>/mis', '/\s{2,}/');
		$replac = array('<\\1\\2>', ' ');
        $text= preg_replace( $regexp, $replac, $text );

    	return trim($text);
    }

    /**
     * Verifie si des pages de PDF sont dans un état transitionnel de l'OCR (PDF_Sent ou JPG_Sent) depuis trop longtemps
     */
    public function deblocOCRFile( $dayDelay=2 ) {

        $dayDelay= (int)$dayDelay;
        if( empty( $dayDelay ) ) return -1;

        $this->logManager->write( "*** deblocOCRFile() ***\n", true );

        $timeStamp= date( 'Y-m-d H:i:s', strtotime( "- $dayDelay day"));

        $queryFrom= " FROM PDFDetails";
    	$queryWhere= " WHERE
							PDFDetails.TextProcessed=0
							AND
							(
								PDFDetails.OCRMsg='JPG_Sent'
								OR
								PDFDetails.OCRMsg='PDF_Sent'
							)
							AND
							PDFDetails.MAJ < '$timeStamp'";


        $queryCount= "SELECT count(*)".$queryFrom.$queryWhere;
        $resCount= mysql_load_balanced_query( $queryCount );
        if( !$resCount ) {
        	$this->logManager->write( "deblocOCRFile : query count error ($queryCount)");
            return -1;
        }

        $count= mysql_fetch_array( $resCount );
        if( (int)$count[0] == 0 ) {
            $this->logManager->write( "\nNo blocked file found.\n");
            return 0;
        }
        else $this->logManager->write( "\nFound ".$count[0]." files in blocked state : \n");

        $queryFrom.= "
                        LEFT JOIN PDF ON PDF.ID=PDFDetails.IDPDF
                    ";

        $queryGet= "SELECT PDFDetails.IDPDF, PDFDetails.Page, PDFDetails.OCRMsg, PDF.IDSociete ".$queryFrom.$queryWhere;
        $resGet= mysql_load_balanced_query( $queryGet );

         if( !$resGet ) {
            $this->logManager->write( "deblocOCRFile : query select error ($queryCount)");
            return -1;
        }

        while( $curPDF = mysql_fetch_assoc($resGet) ) {
            //
        	if( $curPDF['OCRMsg'] == 'PDF_Sent' ) {
                $this->logManager->write( "- ".$curPDF['ID']." : trying to send JPG file... ");
        		if( !$this->sendJPGToOCR($this->objGlobal->SITE_ID(), $curPDF['IDSociete'], $curPDF['IDPDF'], $curPDF['Page']) ) {
                    $this->logManager->write( " sendJPGToOCR Error : ".$this->error."\n");
                }
                else $this->logManager->write( "OK\n");
        	}
            elseif( $curPDF['OCRMsg'] == 'JPG_Sent' ) {
                $this->logManager->write( "- ".$curPDF['ID']." : trying to set PDF in error... ");
                if( !$this->setPDFInError($this->objGlobal->SITE_ID(), $curPDF['IDSociete'], $curPDF['IDPDF'], $curPDF['Page']) ) {
                    $this->logManager->write( " setPDFInError Error : ".$this->error."\n");
                }
                else $this->logManager->write( "OK\n");

            }

        }

    }

    public function getLogFilePath() {
    	return $this->logManager->getFileFullPath();
    }

}
?>
