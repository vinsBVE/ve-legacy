<?php
require_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/facture/InvoiceTool.class.php');
require_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/facture/mail_facture.fun.php');
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/PinPDF.class.php');
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/lib/PHPExec.class.php');
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/Items/Announcer/ItemAnnouncer.class.php');

/**
 * @addtotheme Invoicing and automated sending of invoice
 *
 * This class is not a representationnal object of "Facture" and "Facture_Multipaiement".
 * This class is used to generate PDF invoice and send it to the company.
 *
 * @TODO insert content of archiverMail in $this->mailArchiving
 */
class Invoicing {
    ////////////// Static attributes
    /**
     * $invoiceObj is an instance of InvoiceTool. It is just used for sendFeedback method.
     */
    public static $invoiceObj = null;

    ////////////// protected Attributes
    protected $invoiceID = 0; // NdeFacture
    protected $proposalID; // NumPF
    protected $language;
    protected $companyID; // RefFiche
    protected $companyPWD;
    protected $companyName;
    protected $recieverMail; // EnvoiFactureEMail
    protected $recieverName; // EnvoiFactureNomContact
    protected $recieverCopy; // Annonceurs.Email
    protected $commercialName; // AssoComFr
    protected $commercialMail; // AssoComFr email
    protected $invoiceCommercialMail; // SignatureVE email
    protected $commercialSignature; // AssoCom signature
    protected $price; // Prix
    protected $currency; // EUR | USD EruoDolar
    protected $paymentCount; // FrequencePaiement
    protected $level;
    protected $subscribingStartDate; // DateDebAbon
    protected $subscribingEndDate; // DateFinAbon
    protected $invoiceSendingDate; // DateEnvoiFacture
    protected $invoiceCreatedAt; // DateFacture
    protected $firstReminderSendDate; // DateRapFacture
    protected $secondReminderSendDate; // DateRapFacture_2
    protected $thirdReminderSendDate; // DateRapFacture_3
    protected $deadline; // DateButoir
    protected $displayPubCount; // NbAfich
    protected $nbProd;

    // specific attributes for mail
    protected $header = '';
    protected $object = '';
    protected $message = '';
    protected $joined = array();
    protected $contentMailType;

    // Specific attributes for mail copy
    protected $sendMailbox = 'accounts-department@';
    protected $saveMailbox = 'relance-facture@';
    protected $lawyerMail = 'avocat@virtual-expo.com';
    protected $copyMailbox = 'copiefacture@directindustry.com';

    // test
    protected $testMode = false;

    //counter
    protected $count_pdfErr = 0 ;
    //Check send
    protected $send = false;
    //Check fresh
    protected $previousID = 0;
    protected $stopSending = false;

    /**
     * Constructor
     */
    public function __construct($testMode=false) {
        if(is_null(self::$invoiceObj)) {
            self::$invoiceObj = new InvoiceTool();
        }
        if($testMode) {
            $testMode = mb_strtolower($testMode, PROJECT_CHARSET);
            switch($testMode) {
                case 'unittest':
                    $this->testMode = 'UnitTest';
                    break;
                case 'test':
                    $this->testMode = 'Test';
                    break;
                default:
                    $this->testMode = false;
            }
        }

        // init mailbox
        $this->saveMailbox .= make_fin_url('En');
        $this->sendMailbox .= make_fin_url('En');
    }

    /**
     * Run the process for invoice sending.
     * Returns true if the process succeed, false otherwise.
     * @return Boolean
     */
    public function process($proposalID) {
            if($proposalID!=$this->previousID){
                $this->stopSending = false;
                $this->previousID = $proposalID;
            }
        if(!$this->load(intval($proposalID))) {
            return false;
        }
        if($this->invoiceID == 0) {
            $this->sendFeedback('Numéro de facture invalide. ('.$this->invoiceID.'_'.$this->proposalID.')', 'logErreur', true);
            return false;
        }

        $this->sendFeedback('<b>- Facture N° '.$this->invoiceID.' (NumPF '.$this->proposalID.')</b>', 'logNormal', true);
        $this->sendFeedback('<b>- Ref fiche n°'.$this->companyID.'</b>', 'logNormal', true);

        try {
            $this->initMailDetails();
            $this->initJoined();
            if(!$this->stopSending){
                $this->sendMail();
            }
        }
        catch(Exception $e) {
            $this->sendFeedback($e->getMessage(), 'logErreur', true);
            $this->sendFeedback('LE MAIL NE SERA PAS ENVOYE - LE MAIL NE SERA PAS ENVOYE - LE MAIL NE SERA PAS ENVOYE', 'logErreur', true);
            $this->stopSending = TRUE;
        }
        if($this->stopSending){
            echo "Mail is not send";
            $this->sendFeedback('.:: FAILED ::. mail non envoyé !', 'logYoupi', true);
            return '';

        }else{
            echo "Mail send";
            $this->sendFeedback('.:: OK ::. mail envoyé !', 'logYoupi', true);
            $this->updateAfterSendingSuccess();
            return array(
                'proposalID' => $this->proposalID,
                'invoiceID' => $this->invoiceID,
                'level' => $this->level);
        }
    }

    /**
     * To check if the invoice number (Proposal ID - NumPF) has already sent
     * Returns TRUE if it is sent; FALSE otherwise
     * @param Integer $proposalID - Proposal number (NumPF)
     * @return Boolean
     */
    public function dejaEnvoyee($proposalID, $typeFacture) {
        $sql = 'SELECT CASE WHEN F.DateRapFacture_4 IS NOT NULL THEN 5
                       WHEN F.DateRapFacture_3 IS NOT NULL THEN 4
                       WHEN F.DateRapFacture_2 IS NOT NULL THEN 3
                       WHEN F.DateRapFacture IS NOT NULL   THEN 2
                       WHEN F.DateEnvoiFacture IS NOT NULL THEN 1
                       ELSE 0 END AS level
                FROM ' . Application::getContextBean()->getPrefixDatabaseData() . '.Facture AS F
                WHERE F.NumPF = '.$proposalID;
        $res = mysql_load_balanced_query($sql);
        list($level) = mysql_fetch_array($res);

        if($typeFacture == 'Facture'){
            if($level > 0){
                return true;
            }
        }
        else if($typeFacture == 'RelanceGraduee'){
            if($level > 4){
                return true;
            }
        }
        else {
            return false;
        }
    }

    /**
     * Adds a message line in log file and print it if $echo is true;
     *
     * @param String $message
     * @param String $class[optional]
     * @param Boolean $echo[optional]
     */
    public function sendFeedback($message, $class='logNormal', $echo=false) {
        self::$invoiceObj->sendFeedback($message, $class, $echo);
    }

    /**
     * Loads data from data base. Returns true if data are loaded, false otherwise.
     *
     * @param Integer $proposalID - Proposal number (NumPF)
     * @return Boolean
     */
    protected function load($proposalID) {
        if($proposalID < 1) {
            $this->sendFeedback('Invalid NumPF : '.$proposalID, 'logErreur', true);
            return false;
        }
        $query = '
            SELECT
                F.NdeFacture AS invoiceID,
                F.NumPF AS proposalID,
                F.Language AS language,
                F.PaysFact AS invoiceCountry,

                A.RefFiche AS companyID,
                A.PWD AS companyPWD,
                A.NomSociete AS companyName,
                F.`SociétéFact` AS invoiceCompanyName,
                F.EnvoiFactureEMail AS recieverMail,
                F.EnvoiFactureNomContact AS recieverName,
                A.Email AS recieverCopy,

                A.AssoComFr AS commercialName,
                SVEA.email AS commercialMail,
                SVEF.email AS invoiceCommercialMail,
                SVEF.SignatureDetailHTM AS commercialSignature,

                F.Prix AS price,
                CASE WHEN F.EuroDolar = "USD" OR F.EuroDolar = "$" THEN "USD" ELSE "EUR" END AS currency,
                F.FrequencePaiement AS paymentCount,

                CASE WHEN F.DateRapFacture_3 IS NOT NULL THEN 4
                     WHEN F.DateRapFacture_2 IS NOT NULL THEN 3
                     WHEN F.DateRapFacture IS NOT NULL   THEN 2
                     WHEN F.DateEnvoiFacture IS NOT NULL THEN 1
                     ELSE 0 END AS level,

                F.DateDebAbon AS subscribingStartDate,
                F.DateFinAbon AS subscribingEndDate,
                F.DateEnvoiFacture AS invoiceSendingDate,
                F.DateFacture AS invoiceCreatedAt,
                F.DateRapFacture AS firstReminderSendDate,
                F.DateRapFacture_2 AS secondReminderSendDate,
                F.DateRapFacture_3 AS thirdReminderSendDate,
                FM.DateButoir AS deadline,

                F.NbAfich AS displayPubCount,
                CASE A.MailTxtHtm WHEN -1 THEN "TXT" ELSE "HTML" END AS contentMailType,
                F.NbProd AS nbProd
            FROM
                ' . Application::getContextBean()->getPrefixDatabaseData() . '.Facture AS F,
                common.SignatureVE AS SVEF,
                ' . Application::getContextBean()->getPrefixDatabaseData() . '.Facture_Multipaiement AS FM,
                ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs AS A,
                common.SignatureVE AS SVEA
            WHERE
                F.NumPF = '.$proposalID.'
                AND FM.NumPF = '.$proposalID.'
                AND FM.NumEcheance = 1
                AND A.RefFiche = F.RefFiche
                AND SVEF.ID = "Nawel"
                AND SVEA.ID = A.AssoComFr
            ORDER BY NULL';
        $result = mysql_load_balanced_query($query);
        if($result && ($row = mysql_fetch_assoc($result))) {
            $this->invoiceID = intval($row['invoiceID']);
            $this->proposalID = intval($row['proposalID']);
            $this->language = $row['language'];
            $this->invoiceCountry = $row['invoiceCountry'];
            $this->companyID = intval($row['companyID']);
            $this->companyPWD = $row['companyPWD'];
            $this->companyName = $row['companyName'];
            $this->invoiceCompanyName = $row['invoiceCompanyName'];
            $this->recieverMail = str_replace(';', ', ', $row['recieverMail']);
            $this->recieverName = $row['recieverName'];
            $this->recieverCopy = $row['recieverCopy'];
            $this->commercialName = $row['commercialName'];
            $this->commercialMail = $this->replaceMailAndSignatureVaribles($row['commercialMail']);
            $this->invoiceCommercialMail = $this->replaceMailAndSignatureVaribles($row['invoiceCommercialMail']);
            $this->commercialSignature = $this->replaceMailAndSignatureVaribles($row['commercialSignature']);
            $this->price = $row['price'];
            $this->currency = $row['currency'];
            $this->paymentCount = intval($row['paymentCount']);
            $this->level = intval($row['level']);
            $this->subscribingStartDate = $row['subscribingStartDate'];
            $this->subscribingEndDate = $row['subscribingEndDate'];
            $this->invoiceSendingDate = $row['invoiceSendingDate'];
            $this->invoiceCreatedAt = $row['invoiceCreatedAt'];
            $this->firstReminderSendDate = $row['firstReminderSendDate'];
            $this->secondReminderSendDate = $row['secondReminderSendDate'];
            $this->thirdReminderSendDate = $row['thirdReminderSendDate'];
            $this->deadline = $row['deadline'];
            $this->contentMailType = $row['contentMailType'];
            $this->displayPubCount = intval($row['displayPubCount']);
            $this->nbProd = intval($row['nbProd']);
            return true;
        }
        $this->sendFeedback('No line corresponding to NumPF '.$proposalID, 'logErreur', true);
        if(Application::getContext() == 'DEV') {
            $this->sendFeedback('ERROR ('.mysql_errno().') : '.mysql_error(), 'logNormal', true);
            $this->sendFeedback('<pre>'.$query.'</pre>', 'logNormal', true);
        }
        return false;
    }

    /**
     * Initializes joined attributes.
     *
     * @exception ErrorException
     */
    protected function initJoined() {
        $this->joined = array();

        $basePath = '/home/dirind/www/'.Application::getSiteName().'/data_'.Application::getSiteId().'/facture-pdf/';
        $baseName = Application::getSiteId().'-'.$this->proposalID.'-'.$this->invoiceID;
        $minPDFFileSize = 10 * 1024; // 10Ko

        $originalPDF  = $basePath.'relances_'.Application::getSiteId().'/factureInitiale/'.$baseName.'.pdf';
        $facsimilePDF = $basePath.'relances_'.Application::getSiteId().'/niveau1/'.$baseName.'.pdf';
        $joinedPDF    = $this->replaceVaribles($basePath.'factures_'.Application::getSiteId().'/'.Translate(948, $this->language).'_§NdeFacture§.pdf');

        $rmCmd = 'rm -f '.$basePath.'factures_'.Application::getSiteId().'/*';
        $rmAdd = '`find '.$basePath.'tmp -mtime +1 -type f`';
        PHPExec::run($rmCmd.' '.$rmAdd);
        $this->sendFeedback($rmCmd, 'logNormal', true);

        if($this->level == 0) {
            try {
                $this->generatePDFFile($originalPDF);
            }
            catch(Exception $e) {
                throw $e;
            }
            if(!is_file($originalPDF) || !copy($originalPDF, $joinedPDF)) {
                throw new ErrorException('Récupération impossible: fichier '.$originalPDF.' (NumPF='.$this->proposalID.')', 1, E_USER_WARNING);
            }
            $this->sendFeedback('Ajout de piece jointe OK! ('.$joinedPDF.')', 'logYoupi', true);
            $this->joined[$joinedPDF] = 'application/pdf';
        }
        else {
            // if $facsimilePDF don't exist or size < 10Ko we try to regenerate it.
            if(($this->level == 1) || !is_file($facsimilePDF) || (filesize($facsimilePDF) < $minPDFFileSize)) {
                if($this->level > 1) {
                    $this->sendFeedback('La copie de la facture est absente.', 'logErreur', true);
                    $this->sendFeedback('Tentative de re-création de la copie.', 'logInquiet', true);
                }
                try {
                    $this->generatePDFFile($facsimilePDF, true);
                }
                catch(Exception $e) {
                    throw $e;
                }
            }
            if(!copy($facsimilePDF, $joinedPDF)) {
                throw new ErrorException('Récupération impossible: fichier '.$originalPDF.' (NumPF='.$this->proposalID.')', 1, E_USER_WARNING);
            }
            $this->sendFeedback('Ajout de piece jointe OK! ('.$joinedPDF.')', 'logYoupi', true);
            $this->joined[$joinedPDF] = 'application/pdf';

            // for level > 1, joins EML file.
            if(!$this->testMode && ($this->level > 1)) {
                $EMLFile   = $basePath.'relances_'.Application::getSiteId().'/niveau'.($this->level-1).'/'.$baseName.'.eml';
                $joinedEML = $basePath.'factures_'.Application::getSiteId().'/Reminder'.($this->level-1).'.eml';
                if(!is_file($EMLFile)) {
                    $this->sendFeedback('Récupération impossible: fichier '.$EMLFile.' (NumPF='.$this->proposalID.')', 'logErreur', true);
                }
                if(!is_file($EMLFile) || !copy($EMLFile, $joinedEML)) {
                    throw new ErrorException('Récupération impossible: fichier '.$EMLFile.' (NumPF='.$this->proposalID.')', 1, E_USER_WARNING);
                }
                $this->sendFeedback('Ajout de piece jointe OK! ('.$joinedEML.')', 'logYoupi', true);
                $this->joined[$joinedEML] = 'application/octet-stream';
            }
            // for the last level we join RTF file.
            if($this->level == 4) {
                $l = 'En';
                if($this->language == 'Fr') {
                    $l = 'Fr';
                }
                $originalRTF = $basePath.'relances_'.Application::getSiteId().'/niveau4/'.$baseName.'.rtf';
                $joinedRTF   = $basePath.'factures_'.Application::getSiteId().'/'.'Injonction.rtf';

                generateInjunction(dirname(dirname($originalRTF)), $this->proposalID, $this->invoiceID, $this->language, $this);
                if(!is_file($originalRTF) || !copy($originalRTF, $joinedRTF)) {
                    throw new ErrorException('RTF file copying failled !', 1, E_USER_WARNING);
                }
                $this->sendFeedback('Ajout de piece jointe OK! ('.$joinedRTF.')', 'logYoupi', true);
                $this->joined[$joinedRTF] = 'application/rtf';
            }
        }
    }

    /**
     * Returns an ID of MessageMailTable.
     * this method is out of Invoicing::initMailDetails() for TU.
     * @return String
     */
    protected function determineMessageMailId() {
        $messageMailID = 'Envoie_facture_unique';
        if($this->level > 0) {
            $messageMailID = 'FactRelance'.$this->level;
        }
        elseif($this->paymentCount > 1) {
            $messageMailID = 'Envoie_facture_Multi';
        }
        return $messageMailID;
    }

    /**
     * Initializes mail content.
     */
    protected function initMailDetails() {
        $this->header = '';
        $this->message = '';
        // Mail Details
        $mailLanguage = $this->language;
        if($this->level == 4) {
            $mailLanguage = 'Fr';
        }

        $messageMailId = $this->determineMessageMailId();
        $this->sendFeedback('Id du texte utilisé pour le mail : '.$messageMailId, 'logNormal', true);

        $query = '
            SELECT
                `Objet-'.$mailLanguage.'` AS object,
                `TexteHTM-'.$mailLanguage.'` AS corps
            FROM common.MessageMail
            WHERE
                Nom = "'.$messageMailId.'"';
        if(!($result = mysql_load_balanced_query($query)) || !mysql_num_rows($result)) {
            throw new ErrorException('Loads mail details failed !', 1, E_USER_WARNING);
        }
        $mail = mysql_fetch_assoc($result);

        // Mail object
        $this->object = $this->replaceVaribles($mail['object'] . "- N°§NdeFacture§");

        // Mail content
        $message = $this->replaceVaribles($mail['corps']);
        if($this->testMode == 'Test') {
            $message = '<i>To du mail '.$this->recieverMail.'<br/>To remplacé par '.$this->copyMailbox.'</i><br/><br/>'.$message;
        }
        if($this->level > 0) {
            $this->message = '<div style="font-family: arial; font-size:12px">'.$message.'</div>';
        }
        else {
            $this->message = '<div style="font-family: arial; font-size:12px">'.
                                $message.'<br/><br/>'.
                                $this->commercialSignature.'</div>';
        }
        $suffixForDev = (Application::getContext() == 'DEV' ? '-dev' : '');
        if($this->contentMailType=="TXT"){
            $this->message .= "\n".'&lt;!--{'.Application::getSiteId().'-'.$this->proposalID.'-'.$this->invoiceID.$suffixForDev.'}--&gt;'."\n";
        }else{
            $this->message .= "\n".'<!--{'.Application::getSiteId().'-'.$this->proposalID.'-'.$this->invoiceID.$suffixForDev.'}-->'."\n";
        }

        // Mail header
        if($this->level > 0) {
            $factureMail = '';
            if($this->commercialMail != $this->invoiceCommercialMail){
                $factureMail = ', '.$this->invoiceCommercialMail;
            }
            $headerArray = array(
                'Reply-To'    => $this->sendMailbox,
                'Bcc'         => $this->saveMailbox . ', ' . $this->sendMailbox,
                'From'        => $this->sendMailbox,
                'Return-Path' => $this->sendMailbox
            );

            // CF. #13888 on met le commercial de la facture en copy que pour la 3ème relance.
            if(3 === $this->level) {
                $headerArray['Cc'] = $this->commercialMail;
            } elseif(4 === $this->level) {
                $this->recieverMail = $this->lawyerMail;
                unset($headerArray['Cc']);
            }

            // On met le contact principal en copy dès la 1ère relance - cf. #16947.
            if (ParametersValidator::isArrayKeyExist('Cc',$headerArray)
                && ParametersValidator::isNotEmpty($headerArray['Cc'])) {
                $headerArray['Cc'] .= ', ' . $this->recieverCopy;
            } else {
                $headerArray['Cc'] = $this->recieverCopy;
            }
        } else {
            $headerArray = array(
                'Reply-To'    => $this->sendMailbox,
                'Bcc'         => $this->copyMailbox,
                'From'        => $this->sendMailbox,
                'Return-Path' => $this->sendMailbox
            );
        }
        if($this->testMode == 'Test') {
            $this->recieverMail = $this->copyMailbox;
            unset($headerArray['Cc']);
            unset($headerArray['Bcc']);
            $this->sendFeedback('<b>TEST modification du destinataire : '.$this->recieverMail.'</b>', 'logNormal', true);
        }
        foreach($headerArray as $detail => $value) {
            $this->header .= $detail.': '.$value."\n";
        }
    }

    /**
     * Updates after mail sending success
     * @return
     */
    protected function updateAfterSendingSuccess() {
        echo("YEAHHHHHHH");
        if($this->testMode == 'Test') {
            $this->sendFeedback('<b>En mode TEST pas de mise à jour de la base.</b>', 'logNormal', true);
            return true;
        }
        else {
            if($this->level == 0) {
                $query = $this->updateAfterSendingSuccessForLevelZero();
            }
            else {
                echo("YEAHHHHHHH2");
                $query = $this->updateAfterSendingSuccessForLevelNonZero();
            }
            return mysql_load_balanced_query($query) == true;
        }
    }

    /**
     * Updates after mail sending success for level 0.
     * Returns the to update Facture table.
     * @return String
     */
    protected function updateAfterSendingSuccessForLevelZero() {
        $toDay = date('Y-m-d').' 00:00:00';
        $this->invoiceSendingDate = $toDay;
        $commercialID = $this->commercialName;
        if($this->testMode == 'UnitTest') {
            $commercialID = 'Cedric en TEST ('.$this->commercialName.')';
            $this->sendFeedback('<b>Ligne d&#039;Action co au nom de "'.$commercialID.'"</b>', 'logNormal', true);
        }
        // "Action co" for subscription
        if($this->price > 0) {
            insertActionCo($this->companyID, $commercialID, $this->subscribingEndDate, $this->displayPubCount,$this->nbProd, $this->invoiceSendingDate);
        }

        if(strtotime($this->invoiceCreatedAt) < strtotime($toDay)) {
            $this->invoiceCreatedAt = $toDay;
        }
        $query = '
            UPDATE Facture
            SET
                DateEnvoiFacture = "'.$this->invoiceSendingDate.'",
                DateFacture = "'.$this->invoiceCreatedAt.'"
            WHERE
                NumPF = '.$this->proposalID;
        return $query;
    }

    /**
     * Updates after mail sending success for level > 0.
     * Returns the to update Facture table.
     * @return String
     */
    protected function updateAfterSendingSuccessForLevelNonZero() {
        $commercialID = $this->commercialName;
        if($this->testMode == 'UnitTest') {
            $commercialID = 'Cedric en TEST ('.$this->commercialName.')';
            $this->sendFeedback('<b>Ligne d&#039;Action co au nom de "'.$commercialID.'"</b>', 'logNormal', true);
        }
        insertCRForCommercialRelaunch($this->companyID, $this->level, $commercialID);
        if(!$this->testMode && ($this->level == 3)) { // goOffline And Retire
            $customer = new ItemAnnouncer($this->companyID);
            $customer->setResubscribeFailureReason('Facture en non paiement');
            $customer->setCompanyStatus('Retiré');
            $customer->setIsOnline(false);
            $customer->save();

            // On ajoute l'action co en base.
            $today = getdate();
            $date = date('Y-m-d', mktime(0,0,0, $today['mon'], $today['mday']+5, $today['year']));
            $strComment = 'Si facture toujours impayée suite à mise en demeure, appeler client pour connaître ses intentions.' .
                         'Aucune souplesse sans accord préalable chef d\'équipe.';

            $arrActionCo = array(
                "RefFiche"      => $this->companyID,
                "Titre"         => 'APPEL RELANCE PAIEMENT',
                "Comentaires"   => $strComment,
                "DateActionCo"  => $date." 00:00:00",
                "IdentifCom"    => $assocom,
                "Validation"    => $validation,
                "priority"      => "0",
                "DoMail"        => "T"
            );
            insert($arrActionCo);

            //Ajout d'un HistoStatuCom après la 3e relance : ISS#2234
            $insertHisto = "Insert into HistoStatuCom ( RefFiche, Date, StatuCom ) Values(".$this->companyID.", Now(), 'Retiré');";
            mysql_load_balanced_query($insertHisto);

            // On désactive les bannières pour les relances niveaux 3.
            $this->_disableBanners();
        }
        $reminderFieldToUpdate = 'DateRapFacture'.($this->level > 1 ? '_'.$this->level : '');
        $query = '
            UPDATE Facture
            SET
                '.$reminderFieldToUpdate.' = "'.date('Y-m-d').' 00:00:00",
                NonReaboAssoCom = AssoCom,
                NonReabo = "RetardPaiement"
            WHERE
                NumPF = '.$this->proposalID;
        return $query;
    }

    /**
     * Generate PDF file.
     *
     * @param Boolean $facSimile[optional] - If it's the original or copy.
     * @param object $paper[optional]
     * @param Boolean $verbose[optional]
     * @return
     */
    protected function generatePDFFile($filePath, $facSimile=false, $paper=false, $verbose=false) {
        $this->sendFeedback('Génération '.($facSimile ? 'de la copie ' : '').'de la facture n°'.$this->invoiceID.'...', 'logNormal', true);
        if(!preg_match('/relances_[a-z]{2}\/(factureInitiale|niveau[0-9])\/[a-z]{2}-[0-9]+-[0-9]+\.pdf$/', $filePath)) {
            throw new ErrorException('Bad file path.', 1, E_USER_WARNING);
        }

        $url = 'https://'.make_url_site($this->language, 'admin');
        $url .= '/restricted/facture.php?s='.$this->companyID.'&w='.$this->companyPWD.'&NdeFacture='.$this->invoiceID.'&l='.$this->language.($facSimile ? '&copie=copie' : '').($paper ? $paper : '');

        $tmpPath = '/home/dirind/www/'.Application::getSiteName().'/data_'.Application::getSiteId().'/facture-pdf/tmp/';
        $tmpName = 'Invoice-'.time().'.pdf';
        $PinPDF = new PinPDF($this->language);
        $PinPDF->setVerbose($verbose);
        $PinPDF->addTodo($url, $tmpName, $tmpPath);
        $resultInfo = $PinPDF->curlPin();
        if(!is_array($resultInfo) || !isset($resultInfo['liste_pdf']) || ($resultInfo['liste_pdf'][0]['GENERATION'] != 'ok') || ($resultInfo['liste_pdf'][0]['COPIE'] != 'ok')) {
            throw new ErrorException('Erreur lors de la génération du PDF (retour inattendu de PinPDF).', 1, E_USER_WARNING);
        }
        $content = file_get_contents($tmpPath.$tmpName);
        if (!preg_match('~%%EOF\s*$~', $content)){
            // corrupted PDF
            $this->count_pdfErr += 1;
            $this->sendFeedback('Generates a corrupted PDF.', 'logErreur', true);
            $this->stopSending = true;
        }
        if($this->count_pdfErr == 2 && !$send){
            mail_htmltxt("technical@directindustry.com", "PDF Error", "Detected a corrupted PDF.", "From:facture_pdf@".make_fin_url()."\r\n");
            $send = true;
        }
        $attemptCount = 0;
        while(!is_file($tmpPath.$tmpName) && ($attemptCount++ < 3)) {
            sleep(3);
        }


        if(!copy($tmpPath.$tmpName, $filePath)) {
            throw new ErrorException('Erreur lors de la récupération du fichier PDF (problème lors de la copie).', 1, E_USER_WARNING);
        }
        chmod($filePath, 0666);
        if(filesize($filePath) < (10*1024)) {
            @unlink($filePath);
            throw new ErrorException('Le fichier généré semble trop petit ('.filesize($filePath).' < 10Ko).', 1, E_USER_WARNING);
        }
        return true;
    }

    protected function sendMail() {
        if(!mail_htmltxt($this->recieverMail, $this->object, $this->message, '', $this->header, $this->contentMailType, $this->joined, '', false)) {
            $this->stopSending = FALSE;
            throw new ErrorException('Erreur lors de l&#039;envoi du mail. ('.$this->invoiceID.'_'.$this->proposalID.')', 1, E_USER_WARNING);
            return false;
        }
        return true;
    }

    /**
     * Returns string variables replace by values. In html content variables are
     * like §var_name§ and in rtf file content like \\\'a7var_name\\\'a7.
     *
     * @param String $txt - the text to treat.
     * @return String
     */
    protected function replaceVaribles($txt) {
        $refInterne = mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET) . $this->companyID . '/' . mb_substr(mb_strtoupper($this->commercialName, PROJECT_CHARSET), 0, 3, PROJECT_CHARSET) . '/' . $this->invoiceID;
        $dateFormat = 'm/d/Y';
        if(($this->language != 'En') || ($this->language != 'USD')) {
            $dateFormat = 'd/m/Y';
        }
        $txt = str_replace(array('§NdeFacture§', '\\\'a7NdeFacture\\\'a7'), $this->invoiceID, $txt);
        $txt = str_replace(array('§RefInterne§', '\\\'a7RefInterne\\\'a7'), $refInterne, $txt);
        $txt = str_replace(array('§?SiteName?§', '\\\'a7?SiteName?\\\'a7'), Application::getSiteLabel(), $txt);
        $txt = str_replace(array('§contact_principal§', '\\\'a7contact_principal\\\'a7'), '§MrMme4§ §Prenom4§ §Nom4§', $txt);
        $txt = str_replace(array('§MrMme4§', '\\\'a7MrMme4\\\'a7'), '', $txt);
        $txt = str_replace(array('§Prenom4§', '\\\'a7Prenom4\\\'a7'), '', $txt);
        $txt = str_replace(array('§Nom4§', '\\\'a7Nom4\\\'a7'), $this->recieverName, $txt);
        $txt = str_replace(array('§NomSociete§', '\\\'a7NomSociete\\\'a7'), $this->companyName, $txt);
        $txt = str_replace(array('§SociétéFact§', '\\\'a7Soci\\\'e9t\\\'e9Fact\\\'a7'), $this->invoiceCompanyName, $txt);
        $txt = str_replace(array('§EnvoiFactureNomContact§', '\\\'a7EnvoiFactureNomContact\\\'a7'), $this->recieverName, $txt);
        $txt = str_replace(array('§Pays§', '§PaysFact§', '\\\'a7Pays\\\'a7', '\\\'a7PaysFact\\\'a7'), $this->invoiceCountry, $txt);
        $txt = str_replace(array('§DateDuJour§', '\\\'a7DateDuJour\\\'a7'), date('d/m/Y'), $txt);
        $txt = str_replace(array('§DateButoir§', '\\\'a7DateButoir\\\'a7'), date($dateFormat, strtotime($this->deadline)), $txt);
        $txt = str_replace(array('§DateEnvoiFacture§', '\\\'a7DateEnvoiFacture\\\'a7'), date($dateFormat, strtotime($this->invoiceSendingDate)), $txt);
        $txt = str_replace(array('§DateRapFacture§', '\\\'a7DateRapFacture\\\'a7'), date($dateFormat, strtotime($this->firstReminderSendDate)), $txt);
        $txt = str_replace(array('§DateRapFacture_2§', '\\\'a7DateRapFacture_2\\\'a7'), date($dateFormat, strtotime($this->secondReminderSendDate)), $txt);
        $txt = str_replace(array('§DateRapFacture_3§', '\\\'a7DateRapFacture_3\\\'a7'), date($dateFormat, strtotime($this->thirdReminderSendDate)), $txt);
        $txt = trim($txt);
        return $txt;
    }

    /**
     * Returns string variables replace by values. In html content variables are
     * like §var_name§ and in rtf file content like \\\'a7var_name\\\'a7.
     *
     * @param String $txt - the text to treat.
     * @return String
     */
    protected function replaceMailAndSignatureVaribles($str) {
        $search = array(
            '§?web-com?§' => make_fin_url('En'),
            '§?web?§' => make_fin_url($this->language),
            '§?ParaMin?§' => Application::getSiteId());
        $str = str_replace(array_keys($search), array_values($search), $str);
        return $str;
    }

    /**
     * Désactive les bannières de la société.
     *
     * @return void
     */
    private function _disableBanners()
    {
        $insertQueryTpl = 'INSERT INTO
                                common.AdsSourceTable (`orderId`,`action`,`DateLastMod`)
                           SELECT
                                AdsOrder.id, "toPause", NOW()
                            FROM
                                common.AdsOrder
                            INNER JOIN
                                common.AdsCompany ON AdsCompany.id = AdsOrder.adsCompanyId
                            INNER JOIN
                                common.Site ON Site.id = AdsOrder.siteId
                            WHERE
                                Site.name = "%s"
                                AND AdsOrder.dfpStatus IN ("Online","Offline")
                                AND AdsCompany.veCompanyId = %d;';

        $insertQuery = sprintf($insertQueryTpl, Application::getSiteId(), $this->companyID);
        mysql_load_balanced_query($insertQuery);
        $this->sendFeedback('Désactivation des campagnes pour la société n°' . $this->companyID, 'logNormal', TRUE);
    }

}

?>
