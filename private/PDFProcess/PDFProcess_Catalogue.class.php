<?php
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/PDFProcess/PDFProcess.class.php';
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/flushWebService.fun.php';
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/lib/cron/CronLogger.class.php';
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/lib/PHPExec.class.php';
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/lib/LibCache.class.php';
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/scripts/utils.fun.php');

class PDFProcess_Catalogue extends PDFProcess
{

    function __construct() {
        parent::__construct();
    }

    protected function getPDFUniqueID( $PDFData ) {
        return $PDFData['IDPDF'];
    }

    protected function getPDFSourceFile( $PDFData ) {
        return LibCataloguePDF::getVO( $PDFData['IDPDF'], $PDFData['IDSoc'] );
    }

    protected function getPDFOutputDir( $PDFData ) {
        return LibCataloguePDF::getFilesDir( $PDFData['IDPDF'], $PDFData['IDSoc'] );
    }

    protected function getPDFLangue( $PDFData ) {
    	return $PDFData['Langue'];
    }

    protected function getPDFNumberOfProcessLaunch( $PDFData ) {
    	return $PDFData['NumberOfProcessLaunch'];
	}

    /**
     * includes PDF specific lib
     * MUST be extended
     */
    protected function includePDFLib() {
        global $__GLOB__;
        // Includes CataloguePDF static lib class
        include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/restricted/lib/LibCataloguePDF.class.php';
    }

    /**
     * Fill resultPDF with post processing needed infos
     * @return void
     */
    protected function updatePDFData($PDFData) {
        // Fills main infos
        $myPDFInfo= array(
            'NonUpdatedInfo' => array (
                'IDSociete' => $PDFData['initialData']['IDSoc'],
                'Langue' => $PDFData['Langue'],
            ),
            'PDF' => array(
                'ModDate' => date("Y-m-d H:i:s",strtotime($PDFData['info']['ModDate'])),
                'Pages' => $PDFData['info']['Pages'],
                'PageSize' => $PDFData['info']['Page size'],
                'FileSize' => (preg_match("/([0-9]+)/",$PDFData['info']['File size'],$matches))?$matches[1]:0,
                'Version' => $PDFData['info']['PDF version'],
                'Encrypted' => (mb_substr($PDFData['info']['Encrypted'], 0, 2, PROJECT_CHARSET)=='no')?0:1,
                'NumberOfProcessLaunch' => intval($PDFData['NumberOfProcessLaunch'])
                ),
        );

        // Error status
        if( $PDFData['ERROR_STATUS'] == 1 ) {
            $myPDFInfo['PDF']['PDFStatus']= "Error";
            $myPDFInfo['PDF']['ErrorDetail']= addslashes($PDFData['ERROR_STATE'].' : '.$PDFData['ERROR_STRING']);
        }
        else {
            $myPDFInfo['PDF']['PDFStatus']= "OK";
            $myPDFInfo['PDF']['ErrorDetail']= '';

            // PDFDetails table data
            $myPDFInfo['PDFDetails']= array('');
            for( $page= 1; $page<=$PDFData['info']['Pages']; $page++ ) {
                $txtFile= $PDFData['localPagesDir'].'/'.$PDFData['ID'].'_'.$page.'.txt';
                if( file_exists( $txtFile ) ) $myPDFInfo['PDFDetails'][$page]= trim(file_get_contents( $txtFile ));
                else $myPDFInfo['PDFDetails'][$page]= '';
            }

        }

        $this->resultPDF[$PDFData['ID']]= $myPDFInfo;

    }


    /**
     * Post processing : update DBs
     */
    protected function postProcess() {

        if( !is_array( $this->resultPDF ) || count( $this->resultPDF ) == 0 ){
        	$this->logManager->write("PDFProcess result is empty", true);
        	return false;
        }

        $this->logManager->write( "*** START OF POST PROCESS ***\n\n", true);

        $updatePDFRequests= array();
        $csvPDFDetails= array();
        $makeCacheCmd= array();

        // Initialise le SQLImport pour les PDFDetail
        global $__GLOB__, $SITE_NAME, $SITE_ID, $notes;
        include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/lib/SQLClass/SQLImport.class.php';
        $sqlImport = new SQLImport( "PDFDetails", $this->objGlobal->SITE_ID());
		$sqlImport->setOnDuplicateEntryStrategy('REPLACE');

		$IDPDFtoFlush = array();
        $makeCacheCmdParameters = array();
        foreach( $this->resultPDF as $IDPDF => $data ) {
			//NumberOfProcessLaunch incrementation ( ticket #4109 )
			if(isset($data['PDF']['NumberOfProcessLaunch'])) $data['PDF']['NumberOfProcessLaunch'] = intval($data['PDF']['NumberOfProcessLaunch'])+1;

            // Get RecoLgStatut & RecoLgLog
            if( $data['PDF']['PDFStatus'] == "OK" ) {
                include_once '/home/dirind/www/'.$this->objGlobal->SITE_NAME().'/restricted/lib/LibCataloguePDF.class.php';
                global $SITE_NAME, $SITE_ID;
                list($data['PDF']['RecoLgStatut'],$data['PDF']['RecoLgLog']) = LibCataloguePDF::detectPDFLanguage($IDPDF, $data['NonUpdatedInfo']['IDSociete'], $data['NonUpdatedInfo']['Langue'], $data['PDF']['Pages']);
                $data['PDF']['RecoLgStatut']= addslashes($data['PDF']['RecoLgStatut']);
                $data['PDF']['RecoLgLog']= addslashes($data['PDF']['RecoLgLog']);
                $this->logManager->write( 'IdPdf:['.$IDPDF.'] IdSoc:['.$data['NonUpdatedInfo']['IDSociete'].'] Langue:['.$data['NonUpdatedInfo']['Langue'].'] NbPages:['.$data['PDF']['Pages'].'] ==> pdf_reco_lg result : '.$data['PDF']['RecoLgStatut'].' / '.$data['PDF']['RecoLgLog'], true);
            }

            // PDF table
            $PDF_line= "UPDATE PDF SET ";
            $separator= '';
            foreach( $data['PDF'] as $curField => $curValue ) {
                $PDF_line.= $separator.$curField." = '".$curValue."'";
                $separator= ', ';
            }
            $PDF_line.= " WHERE ID=".$IDPDF;
            $updatePDFRequests[]= $PDF_line;

            // Adds PDFDetails only if no error
            if( $data['PDF']['PDFStatus'] == "OK" ) {

            	 for( $page=1; $page<=$data['PDF']['Pages']; $page++ ) {
                    // Process text
                    if( strlen($data['PDFDetails'][$page]) > 0) {
                        $data['PDFDetails'][$page] = preg_replace( "/<\s*\/?\s*\w.*?>/is", "", $$data['PDFDetails'][$page] );
                    }

                    $PDFDetails_line= array( 'IDPDF' => $IDPDF, 'Page' => $page, 'Search' => $data['PDFDetails'][$page], 'textProcessed' => (strlen($data['PDFDetails'][$page]) > 0)?'1':'0', 'Indexation' => 'PDFExtractor', 'OCRStatut' => 'None', 'PageCount' => strlen($data['PDFDetails'][$page]));
                    $csvPDFDetails[]= $PDFDetails_line;
                }

            	$this->logManager->write( "Flush des images du PDF : ".$IDPDF, true);
				flushImage(LibCataloguePDF::getFilesDir($IDPDF, $data['NonUpdatedInfo']['IDSociete']).'/'.$IDPDF.'_*');
 	        	$makeCacheCmdParameters[] = array('IDPDF'=>$IDPDF, 'language'=>true);

 	        	// Si le pdf passe "en ligne", il faut mettre à jour les caches des pages de la societe.
 	        	updateForceFlushFlag($data['NonUpdatedInfo']['IDSociete'],$SITE_ID);
            }


        }

        $isDataImported = $sqlImport->importData($csvPDFDetails, array( 'IDPDF', 'Page', 'Search', 'textProcessed', 'Indexation', 'OCRStatut', 'PageCount' ) );

		// Execute les updates sur PDF
        if($isDataImported){
	        $this->logManager->write("> PDF TABLE REQUESTS : \n", true);
	        foreach( $updatePDFRequests as $query ) {
			    $res= mysql_load_balanced_query( $query );
	            $this->logManager->write( "- $query \n" );
	        }
        }

        if( is_array( $makeCacheCmdParameters ) && count( $makeCacheCmdParameters ) > 0 ) {
            $this->logManager->write("Call to LibCache::rebuildElementCache: \n", true);
        	LibCache::rebuildElementCache('ElementCatalog', $makeCacheCmdParameters);
        }
        $this->logManager->write( "*** END OF POST PROCESS ***\n\n", true);
    }

    /**
     * Process text before storing it in DB
     * @param string $text
     * @param string $langue
     * @param string $remplacement_accent
     * @return string
     */
    protected function textProcess( $text, $langue, $remplacement_accent = true ) {
    	$text = traitement_motcle( $text, $langue, $remplacement_accent);
    	return $this->cleanPDFOutputText($text);
    }

    /**
     *
     * Fonction de nettoyage de la partie HTML restantes dans le texte des PDFs.
     * @todo déporter les méthodes de nettoyages dans une classe "tools".
     * @param string $text
     */
    public function cleanPDFOutputText( $text ) {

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

}
?>
