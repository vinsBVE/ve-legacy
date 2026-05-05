<?php
include_once Application::getPathBeginning() . "/restricted/lib/LibCache.class.php";
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';

class LibCataloguePDF {

    public static $initialized = false;                 // La classe a été initialisée?


    public function __construct() {}

    /**
     * Returns VO File of a given IDPDF
     * @param int $IDPDF PDF Id
     * @param int $IDSoc Society ID of the PDF
     * @return string
     */
    static function getVO( $IDPDF, $IDSoc ) {
        return Application::getPathBeginning().'/pdf/vo_'.Application::getSiteId().'/'.$IDSoc.'/'.$IDPDF.'_VO.pdf';
    }

    /**
     * Returns VO directory of a given society
     * @param int $IDSoc Society ID of the PDF
     * @return string
     */
     static function getVODir( $IDSoc ) {
        return Application::getPathBeginning().'/pdf/vo_'.Application::getSiteId().'/'.$IDSoc;
    }

    /**
     * Returns files directory of a given IDPDF (which contains pages images, pdf and txt files)
     * @param int $IDPDF PDF Id
     * @param int $IDSoc Society ID of the PDF
     * @return string
     */
     static function getFilesDir( $IDPDF, $IDSoc ) {
        return Application::getPathBeginning().'/pdf/repository_'.Application::getSiteId().'/'.$IDSoc;
    }

    static function getBigImageFile( $IDPDF, $IDSoc, $page ) {
        return Application::getPathBeginning().'/pdf/repository_'.Application::getSiteId().'/'.$IDSoc.'/'.$IDPDF.'_'.$page.'b.jpg';
    }

    static function getTextFile( $IDPDF, $IDSoc, $page ) {
        return Application::getPathBeginning().'/pdf/repository_'.Application::getSiteId().'/'.$IDSoc.'/'.$IDPDF.'_'.$page.'.txt';
    }

    public static function getTextFileContent($idSociete, $idPdf, $page){
        $return = false;
        $file = self::getTextFile( $idPdf, $idSociete, $page);
        if(file_exists($file)) $return = self::cleanOCROutputText(file_get_contents($file), true);
        return $return;
    }

    public static function cleanOCROutputText($text, $removeAllHtmlTag = false){
        ////nettoyage des caractères de mise en page
        $text = str_replace(array("\n", "\r", "\t"), ' ', $text);

        //récupération (si besoin) du contenu du body
        if(preg_match('/^.*< *body[^>]*>(.*)< *\/ *body.*$/mi', $text, $matches)){
            $text = $matches[1];
        }

        // Suppression de toutes les balises or presentation basique
        $acceptedTags= array();
        if(!$removeAllHtmlTag){
            $acceptedTags = array( 'h1', 'h2', 'h3', 'h4', 'b', 'strong' );
        }
        $text= strip_tags( $text, '<'.implode('><', $acceptedTags).'>' );
        if(!$removeAllHtmlTag){
            // Nettoyage des style et autres attributs dangereux des balises ci-dessus
            $regexp = array('/<\s*(\/?)\s*('.implode('|',$acceptedTags).')[^>]*>/mis', '/\s{2,}/');
            $replac = array('<\\1\\2>', ' ');
            $text= preg_replace( $regexp, $replac, $text );
        }
        $text= preg_replace( '/\s+/', ' ', $text );
        return trim($text);
    }

    static function updateVerif($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            $q = "update PDF set MAJ=MAJ, isVerified=1 where ID in ('".join("','",$tabIdPdf)."') ";
            $r = mysql_load_balanced_query($q);
        }
    }

    static function updateTitle($tabIdPdf, $title='No title'){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            $q = "UPDATE PDF SET MAJ=MAJ, Title='".$title."' where ID  in ('".join("','",$tabIdPdf)."')";
            $r = mysql_load_balanced_query($q);
            $objectsParams = array();
            foreach($tabIdPdf as $idpdf){
                $objectsParams[] = array('IDPDF'=>$idpdf, 'language'=>true);
            }
        }
    }

    static function updateStatusATraiter($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            $pdfIds         = join("','", $tabIdPdf);
            $findPdfQuery   = sprintf("Select `ID`, `Name`, `IDSociete`, `Langue`, `Title`, `PDFStatus`, `ModDate`, `Pages`, `PageSize`, `FileSize`, `Version`, `Encrypted`, `PageUn`, `PageCouv`,
                                `PDFOk`, `IDRegroup`, `Ordre`, `RecoLgStatut`, `RecoLgLog`, `MAJ`, `DateCreation`, `DateUploadPDF`, `DateVerif`, `FaitParCommercial`, `Colorspace`, `HiddenText`,
                                `Infos`, `MoreInfos`, `OCROk`, `Recompilation_globale`, `ErrorDetail`, `NumberOfProcessLaunch`, `IDCatalog`
                                FROM PDF WHERE ID IN ('%s');", $pdfIds);
            $recordSets = mysql_load_balanced_query($findPdfQuery);
            while($recordSet = mysql_fetch_assoc($recordSets)) {
                try {
                    $maj              = new Datetime();
                    $pdf_vo           = Application::getPathBeginning()."/pdf/vo_".Application::getSiteId()."/".$recordSet['IDSociete']."/".$recordSet['ID']."_VO.pdf";
                    $pdf_vo_retreated = Application::getPathBeginning()."/pdf/vo_".Application::getSiteId()."_retreated/".$recordSet['IDSociete']."/".$recordSet['ID']."_VO.pdf";

                    if (!file_exists($pdf_vo)) {
                        if (!file_exists($pdf_vo_retreated)) {
                            if ($recordSet['PDFStatus'] !== 'OK') {
                                throw new Exception('Vo non trouvée');
                            }
                        } else {
                            if (!copy($pdf_vo_retreated, $pdf_vo)) {
                                if ($recordSet['PDFStatus'] !== 'OK') {
                                    throw new Exception('Vo non trouvée');
                                }
                            }
                        }
                    }

                    $recordSet = self::updatePDFInfo($pdf_vo, $recordSet);
                    if (!$recordSet) {
                        throw new Exception('Problème lors de mise à jour des infos pdf');
                    }

                    self::updatePDFSourceAndPDFDetails($recordSet);
                    $maj = new Datetime();

                    $status = PDFStatusEnum::ONLINE;
                    if ($recordSet['PDFStatus'] !== PDFStatusEnum::ONLINE) {
                        $status = PDFStatusEnum::AWAITING_PROCESS;
                    }

                    $updatePDFStatus = sprintf("UPDATE PDF
                            SET MAJ='%s', PDFStatus='%s', Infos='%s', NumberOfProcessLaunch=NumberOfProcessLaunch+1, ErrorDetail=''
                            WHERE ID = %d;", $maj->format('Y-m-d H:i:s'), $status, 'Traitement depuis la VO', (int)$recordSet['ID']);


                    mysql_load_balanced_query($updatePDFStatus);
                    if (mysql_affected_rows() < 1) {
                        throw new Exception('Erreur lors de la Mise à jour du status du pdf');
                    }

                    $filename   = sha1($recordSet['ID'].microtime());
                    $pdf_copy   = Application::getPathBeginning()."/pdf/vo_".Application::getSiteId()."/".$recordSet['IDSociete']."/".$filename.".pdf";
                    if(file_exists($pdf_copy)) {
                        $unlink = unlink($pdf_copy);
                    }

                    $cmd = sprintf('qpdf --stream-data=preserve --decrypt %s %s', $pdf_vo, $pdf_copy);
                    exec($cmd);
                    if (!is_file($pdf_copy)) {
                        throw new Exception(sprintf('probleme lors de l\'execution de la commande %s', $cmd));
                    }

                    if (FALSE === rename($pdf_copy, $pdf_vo)) {
                        throw new Exception(sprintf('Erreur lors de la tentative de renomage du fichier PDF %s', $pdf_copy));
                    }


                    if (!chown($pdf_vo, FileRightsEnum::USER_NAME)) {
                        throw new Exception(sprintf('Erreur lors de la tentative changement d\'utilisateur sur le fichier des PDFSource %s', $pdf_vo));
                    }

                    if (!chgrp($pdf_vo, FileRightsEnum::USER_GROUP)) {
                        throw new Exception(sprintf('Erreur lors de la tentative changement de groupe sur le fichier des PDFSource %s', $pdf_vo));
                    }

                    if (!chmod($pdf_vo, FileRightsEnum::FILE_MODE)) {
                        throw new Exception(sprintf('Erreur lors de la tentative changement de droit sur le fichier des PDFSource %s', $pdf_vo));
                    }

                } catch (Exception $e) {
                     $updatePDF = sprintf("update PDF set MAJ='%s', ErrorDetail='%s' , PDFStatus = 'Error', Recompilation_globale=0 where ID = %d", $maj->format('Y-m-d H:i:s'), mysql_real_escape_string($e->getMessage()), (int)$recordSet['ID']);
                     mysql_load_balanced_query($updatePDF);
                     if (mysql_affected_rows() < 1) {
                         throw new Exception('Erreur lors de la Mise à jour du status "Error" du pdf');
                     }
                    echo $e->getMessage();
                }
            }
        }
    }

   /**
    * Mise a jour des infos du pdf.
    *
    **/
    static function updatePDFInfo($file, $recordSet)
    {
        $maj = new Datetime();
        PHPExec::timeout("pdfinfo '" . $file . "'", $outInfo, $errInfo, 600);
        if (!empty($errInfo)) {
            throw new Exception('Erreur lors de la récupération des infos du pdf sur le fichier' . $file . print_r($errInfo, true));
        }

        $datas = array();
        $results = explode(PHP_EOL, $outInfo);
        foreach ($results as $result) {
            $data = explode(':', $result, 2);
            if (2 === count($data)) {
                $datas[str_replace(' ', '-', $data[0])] = trim($data[1]);
            }
        }

        $recordSet['Encrypted']  = $datas['Encrypted'] == 'no' ? 0 : 1;
        $recordSet['Name']       = $datas['Title'];
        $recordSet['PageSize']   = $datas['Page-size'];
        $recordSet['Pages']      = (int) $datas['Pages'];
        $recordSet['Version']    = $datas['PDF-version'];
        $recordSet['Colorspace'] = 'RGB';
        $recordSet['FileSize']   = $datas['File-size'];

        $updatePDFInfo = sprintf("UPDATE PDF SET MAJ='%s', Name='%s', Encrypted=%d, PageSize = '%s', Pages=%d, Colorspace='%s',
                                    Version='%s', FileSize=%d WHERE ID = %d;",
                                    $maj->format('Y-m-d H:i:s'), mysql_real_escape_string($recordSet['Name']), $recordSet['Encrypted'], mysql_real_escape_string($recordSet['PageSize']), $recordSet['Pages'], $recordSet['Colorspace'], $recordSet['Version'], $recordSet['FileSize'], $recordSet['ID'] );

        mysql_load_balanced_query($updatePDFInfo);
        if (mysql_affected_rows() < 1) {
            throw new Exception('Erreur lors de la mise à jour des infos du pdf');
        }

        return $recordSet;
    }


   /**
    * Mise a jour de la table des sources et insertion des pages si besoin.
    *
    **/
    static function updatePDFSourceAndPDFDetails($recordSet)
    {
        $maj = new Datetime();
        try {
            mysql_query('SET AUTOCOMMIT=0');
            mysql_query('START TRANSACTION');
            $deletePdfSourceQuery = 'Delete PDFSource from PDFSource where PdfId=' . $recordSet['ID'];
            mysql_load_balanced_query($deletePdfSourceQuery);
            $pages = (int)$recordSet['Pages'];
            for ($i = 1; $i <= $pages; $i++) {
                $insertPdfDetailsQuery = sprintf('INSERT INTO PDFDetails (`IDPDF`, `Page`, `Search`, `Indexation`, `MAJ`, `OCRStatut`, `TextProcessed`, `OCRMsg`, `PageCount`) VALUES ( %d, %d, \'%s\', \'%s\', \'%s\', %d, %d, \'%s\', %d )
                    on duplicate key update `Search` = \'%3$s\', `Indexation` = \'%4$s\', `MAJ` = \'%5$s\', `OCRStatut` = \'%6$s\', `TextProcessed` = \'%7$s\', `OCRMsg` = \'%8$s\', `PageCount` = \'%9$d\';',
                                $recordSet['ID'],
                                $i,
                                '',
                                'NULL',
                                $maj->format('Y-m-d H:i:s'),
                                0,
                                0,
                                'NONE',
                                $pages);

                mysql_load_balanced_query($insertPdfDetailsQuery);
                if (mysql_affected_rows() < 1) {
                    throw new Exception('Erreur lors de la tentative insertion des PDFDetails');
                }

                $pdfDetailsId = mysql_insert_id();

                $insertPdfPageInPDFSourceQuery = sprintf('INSERT INTO PDFSource (`Type`, `Site`, `PdfId`, `RefId`, `DateSourceLastMod`, `DateProcessLastAction`, `Status`)
                    VALUES (\'%s\', \'%s\', %d, %d, \'%s\', \'%s\', \'%s\')
                    on duplicate key update `Type` = \'%1$s\', `Site` = \'%2$s\', `PdfId` = \'%3$d\', `RefId` = \'%4$d\', `DateSourceLastMod` = \'%5$s\', `DateProcessLastAction` = \'%6$s\',  `Status` =  \'%7$s\';',
                                    'PDFDetails',
                                    Application::getSiteId(),
                                    $recordSet['ID'],
                                    $pdfDetailsId,
                                    $maj->format('Y-m-d H:i:s'),
                                    '0000-00-00 00:00:00',
                                    'toJpg');

                mysql_load_balanced_query($insertPdfPageInPDFSourceQuery);
                if (mysql_affected_rows() < 1) {
                    throw new Exception('Erreur lors de la tentative insertion des PDFSource');
                }
            }
            mysql_query('COMMIT');
            mysql_query('SET AUTOCOMMIT=1');
        } catch (Exception $e) {
            mysql_query('ROLLBACK');
            throw $e;
        }

        RETURN TRUE;
    }

    static function updateStatusATraiterParPDFPrinter($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            $q = "update PDF set MAJ=MAJ, PDFStatus = 'AwaitingProcess', Infos='', Recompilation_globale=0 where ID in ('".join("','",$tabIdPdf)."')";
            $r = mysql_load_balanced_query($q);
        }
    }
    static function updateStatusASupprimer($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            include_once "/home/dirind/www/".Application::getSiteName()."/restricted/PDFList.fun.php";
            foreach($tabIdPdf as $idpdf){
                $sql = "SELECT    Societe.ID,
                                Societe.PWD
                        FROM PDF
                        INNER JOIN Societe ON Societe.ID = PDF.IDSociete
                        WHERE PDF.ID = '".$idpdf."' ";
                $rows = mysql_load_balanced_query($sql);
                list($idSoc, $pwdSoc) = mysql_fetch_array($rows);
                PDFDelete( $idpdf, $idSoc, $pwdSoc, "INTERNE");
                $deletePdfSourceQuery = 'Delete PDFSource from PDFSource where PdfId=' . $idpdf;
                mysql_load_balanced_query($deletePdfSourceQuery);

            }
        }
    }
    static function updateStatusEnErreur($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            $q_statut = "select ID FROM PDF WHERE PDFStatus = 'AwaitingProcess'";
            $r_statut = mysql_load_balanced_query($q_statut);
            $debloque=false;
            if( $r_statut ) {
                $nb_en_cours = mysql_num_rows($r_statut);
                if($nb_en_cours == 1){
                    if($d_statut = mysql_fetch_assoc($r_statut)){
                        if(in_array($d_statut["ID"],$tabIdPdf)){
                            $debloque=true;
                        }
                    }
                }
            }
            $q = "update PDF set MAJ=MAJ, PDFStatus = 'Error', Recompilation_globale=0 where ID in ('".join("','",$tabIdPdf)."')";
            $r = mysql_load_balanced_query($q);
            $objectsParams = array();
            foreach($tabIdPdf as $idpdf){
                $objectsParams[] = array('IDPDF'=>$idpdf, 'language'=>true);
            }
            if($debloque){
                $flock = "/home/dirind/www/logs/".Application::getSiteId()."/PDFAddBotLog/".Application::getSiteName()."_PDFAddBot_".Application::getSiteId().".lock";
                $cmd = "rm -f $flock";
                exec($cmd);
            }
        }
    }

    static function unlock(){
        $flock = "/home/dirind/www/logs/".Application::getSiteId()."/PDFAddBotLog/".Application::getSiteName()."_PDFAddBot_".Application::getSiteId().".lock";
        $cmd = "rm -f $flock";
        exec($cmd);
    }

    static function updateStatusOnLine($tabIdPdf){
        if(is_array($tabIdPdf) && count($tabIdPdf)) {
            foreach ($tabIdPdf as $pdfId) {
                try {
                  $insertToCheckPdf = "INSERT INTO `di`.`PDFSource` ( `Type`, `Site`, `PdfId`, `RefId`, `DateSourceLastMod`, `DateProcessLastAction`, `JobId`, `Fails`, `Status`)
                                       VALUES ( 'PDF', '" . Application::getSiteName() . "', " .$pdfId. ", " .$pdfId. ", '0000-00-00 00:00:00', '0000-00-00 00:00:00', 'NULL', 0, 'toCheck');";
                  $r = mysql_load_balanced_query($insertToCheckPdf);
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
            }
        }
    }

    static function traiterPagesBlanches(){
        $cmd = "php -q -f ".Application::getPathBeginning()."/private/PDF2PDF_images_pages_defectueuses.php '".Application::getSiteId()."' '".Application::getSiteName()."' 'pages_blanches' >/dev/null 2>&1 &";
        exec($cmd);
        usleep(500000);
    }

    static function traiterHauteurInf1000($tabIdPdf){
        $cmd = "php -q -f ".Application::getPathBeginning()."/private/PDF2PDF_images_pages_defectueuses.php '".Application::getSiteId()."' '".Application::getSiteName()."' 'hauteur_inf_1000' >/dev/null 2>&1 &";
        exec($cmd);
        usleep(500000);
    }

    static function detecterPdfNoJpeg($tabIdPdf){
        $cmd = "php -q -f ".Application::getPathBeginning()."/private/detecter_pdf_no_jpg.php '".Application::getSiteId()."' '".Application::getSiteName()."' >/dev/null 2>&1 &";
        exec($cmd);
        usleep(500000);
    }

    /**
     * Launch language detection on a PDF and returns the main language of the texts
     * Replacement of restricted/PDFListRecoLg.fun.php::pdf_reco_lg function
     * @paramp int $idpdf ID of the PDF
     */
    static function detectPDFLanguage($idpdf,$idsociete,$langue,$nbpages,$echantillon_nb_pages_max=10,$min_page_word=10){

        //global $SITE_ID, $SITE_NAME, $notes;
        $sample_txt = "";
        $nbpage_echantillon = 0;
        for($j=1;$j<=$nbpages;$j++){
            $pdf_txt = self::getTextFile( $idpdf, $idsociete, $j);//"/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$idsociete."/".$idpdf."_".$j.".txt";
            //if($fp_2) fwrite($fp_2,"\$pdf_txt = $pdf_txt\n");
            //echo "<br>>>$pdf_txt<br>";
            if(file_exists($pdf_txt)){
                $tmp = file($pdf_txt);
                $tmp = join(" ",$tmp);
                if( str_word_count($tmp) > $min_page_word ) {
                    $sample_txt .= " ".$tmp;
                    if((++$nbpage_echantillon)>=$echantillon_nb_pages_max) break;
                }
            }
        }

        $reco_lg_log = "";
        $reco_lg_statut = "";
        $lg_log ="";

        $sample_txt = trim($sample_txt);
        $detectLog= '';

        //if( str_word_count($echantillon_txt) > (min($nbpage_echantillon,$echantillon_nb_pages_max)*$min_page_word) ){

        if( str_word_count($sample_txt) > $min_page_word ) {
            include_once(Application::getPathBeginning().'/restricted/lib/LibLanguage.class.php');
            $result= LibLanguage::detectLanguage( $sample_txt );
            if( !$result || !is_array( $result ) || count( $result ) == 0 ) return false;
            //$reco_lg_str .= $omit_list[$al]. " (".round($aratio*100)."%)<br />";

            // Search of acceptable languages //

            // Get the ratio of the most present language. Acceptable languages algorithm is based on this value
            $highestRatio= max( array_values( $result ));
            $minRatioOKCoef= ($highestRatio >= 20*1.08)?1.08:0.99;

            // We have to set a minimum score under which we can say "this text page have no language"
            if( $highestRatio < 10 )
                @mail("technical-debug@".make_fin_url(), "Reconnaissance de langue PDF", "Nous avons trouvé un PDF avec un score maximum trop bas.\nIDPDF : $idpdf, IDSOCIETE : $idsociete, LANGUE : $langue");


            // Accetable languages array
            $acceptableLanguages= array();


            $ratioLeft = array_sum( array_values( $result ) );

            foreach( $result as $lang => $currentRatio ) {
                // Sets the minimum value for the current language to be acceptable
                $minRatioOK= $minRatioOKCoef * ( $ratioLeft / ( 5 - count( $acceptableLanguages) ) );

                if( $currentRatio >= $minRatioOK ) {
                    $acceptableLanguages[$lang]= round($currentRatio);
                    $ratioLeft -= $currentRatio;

                }
            }

            if( isset($acceptableLanguages[$langue]) && $acceptableLanguages[$langue] > 0 ) {
                // si la langue que le gars a mis fait partie de mes langues proches, c'est ok
                $reco_lg_statut = "LangueOK";
            }
            else{
                // sinon, c'est balot
                $reco_lg_statut = "LangueNOK";
            }

            foreach( $acceptableLanguages as $lg => $value ) {
                $detectLog.= $lg.' ('.round($value).'%)<br />';
            }
        }
        else{
            $reco_lg_statut = "PasDeTexte";
            $reco_lg_str = "";
        }
        $reco_lg_log = serialize(array( 'stats' => $acceptableLanguages, 'str' => $detectLog));
        $reco_lg_log = var_export( array( 'stats' => var_export($acceptableLanguages,true), 'str' => $detectLog), true);
        // FIN RECONNAISSANCE DE LANGUE
        return array($reco_lg_statut, $reco_lg_log);
    }
}
?>
