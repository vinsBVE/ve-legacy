<?php
/*
 * commands that is good for this script during the development
 * php -q -f /home/dirind/www/devf/private/mail2db.php TEST > /home/dirind/www/devf/mail2dblog.txt
 * rm -f /home/dirind/www/logs/mail2db.lock
 *
 * If argv [1] is set to "TEST", we'll play the script in debug mode
 * but with some changes in path in order to perform a series of tests "unit" above.
 * If argv [1] is the variable DEBUG and its value gives an extension
 * of the same name to lock file and log file.
 *
 * Notes:
 *  - To test this script must have root access
 * ( the task is run every hour by the root crontab from Elsewhere)
 * 00 * * * * /usr/bin/php -d max_execution_time=0 -f /home/dirind/www/devf/private/mail2db.php debug 2> /home/dirind/www/devf/mail2dblog.txt
 *
 *  - watch out the few parameters at the beggining of the script to test 'secure' in developmet
 */

/**
 * @addtotheme mailerror manage errors mail
 * @section mail2db Script analyse 'mail.error' mail box to save in database
 * <strong>Note: since 23.07.2007, di9 is also connected to filers. no need to
 * copy this file manually anymore.</strong>
 *
 * The script mail2db retrieves mail content in the inbox mail.error (on DI9)
 * and  treat them in the different email managemnt interface
 * (correction_mail_demande, correction_mail_divers...)
 *
 *
 * Get the params array from the mail (Action, Diagnostic-Code, From, Subject, Content-Description,
 * Date, To, X-Original-To), and all mail in log_txt
 *
 * A first stage filter to exclude mail:
 * - If the contents of the mail is empty
 * - If the From: Identifies not or has not been found
 * - If the To: field is an address "technical"
 * - If the mail contains an indication "out of office" (different forms tested ..)
 * - If the mail is a warning (not an error => Action Field: contains "delayed"
 * Or the message contains "THIS IS A WARNING MESSAGE")
 * - If the mail subject contains idDico 793 (monthly reports to advertisers)
 * .
 *
 * If the mail passes the first filter, then it goes to the treatment.
 * First, we look for the destination platform based on the fields From:, To: and X-Original-To:.
 * If the platform is not recognized, it assigns the default mail platform DirectIndustry.
 *
 * It then seeks to assign a "type"  to the mail (Application, Company or Visitor) using a standard method.
 * the first method that stops processing. In order:
 * - We make a search based on the fields From : and Content-Description:.
 *	We search for pairs of values corresponding A particular type. If a match is found, it extracts the identifier fields Content-Description:
 * (Id applications, company ID, mailing ID ... depending on the type recognized).
 * - We do the same search at this time based on the To: and Content-Description and research on the same couples
 * Values.
 * - The search for values based solely on the Content-Description: if it exists.
 * - Check if there is a string "Content-Description" in the content of the mail
 * - We launch a research database to see if you recognize the email address contained in the From:
 * In the Contact table and in the contact and press the table access Advertise for society.
 * - We launch another search in the database to see if reconnnait the email content in the field
 * From the Visitor table.
 * - The search for identifying application, society or visitor in the message body.
 * - We still search the contents of the mail in search of any email address so that we can recognize something.
 * .
 *
 * Once the type is recognized and identifiers is extracted, save them into database in the appropriate table.
 * The complete concerning information of the email will be stored in the corresponding interfaces later :
 * - / Private / correction_mail_divers.php for everything else.
 * .
 *
 * This happens for each match:
 * - Donot save the newsletter in the database (todo: save the bad address in log?)
 * - request to save the whole log and information in the database -> No error mail
 */

$limitMailsToTreat = FALSE;
// Récupération des paramètres.
if(isset($argv[1])) {
    $limitMailsToTreat = $argv[1];
}

include_once("MailVE.class.php");

// Pour encor plus de securité possible de commenter les lignes effectuant
// vraiment les deplacement / suppression mails (tagger par : // -- -- -- # xxx --- -- -- -- )
$SITE_ID = MailVE::SITE_ID;
$SITE_NAME = MailVE::$siteName;
// initialisation des paramètres d'execution du script.
MailVE::initParam($argv);

ob_start(); // pour récupérer le log avant d'avoir la fonction qui s'occupe d'ecrire le log

/**
 * on inclue CronEnvironnement qui s'occupe de faire les inclusions des scripts les plus utilisés
 * Translator, load_balancer, cookies.fun.php ...
 * + il instancie l'objet global qui ne l'est pas sinon quand on lance un script en ligne de commande
 */
include_once("/home/dirind/www/www/scripts/CronEnvironnement.php");
include_once ("/home/dirind/www/www/private/checkMail.php");
$NoteDebug->Affiche = true;
$NoteDebug->DirectActif( 2 );
include_once("/home/dirind/www/www/restricted/libFun.inc.php");
// @popmodif OCL 04.07.2007 Les fonctions sont maintenant dans une librairie externe pour pouvoir tester
// plus facilement.
include_once("/home/dirind/www/www/private/mail2db.inc.php");
// definition de la variable $erreurs (libellé a exclure)
include("/home/dirind/www/www/private/ErreurMailType.const.php");
include_once "/home/dirind/www/www/restricted/EnvoiMailRedactionType.class.php";
include_once "/home/dirind/www/www/lib/mail/Imap.class.php";

//on regarde si le process est bloqué par un fichier de lock et si c'est normal
$locked = isLockedProcess(MailVE::$LOCK_FILE_PATH);
if(0 == $locked || 2 == $locked ) {
    writeOutput("Le fichier de lock est présent : erreur lock => $locked");
    exit;
}
// Je pose un fichier de lock
makeLock(MailVE::$LOCK_FILE_PATH); //    # xxx décommenter / modifier en dev

// cette fonction écrit à la suite dans le fichier de log du jour.
writeOutput(ob_get_clean());

// Tableau de compteurs selon le traitement de chaque mail
$nbMail = array(
    'isOutOfOffice'=>0,
    'warning'=>0,
    'isMonthlyReport'=>0,
    'isNewsLetter'=>0,
    'isUnknownPostfix'=>0,
    'isSubjectOk'=>0,
    'isValidMail'=>0,
    'isSentToMailServer'=>0,
    'isTechnicalError'=>0,
    'traitement_mail'=>0,
    'noBody'=>0,
    'global'=>0,
    'demPasReconnues'=>0
    );

// Nom des 'champs' du header mail à extraire pour l'analyse de chaque mail
$parametresAExtraire = array("Action","Diagnostic-Code","From","Subject","Content-Description","Date","To", "X-Original-To","Reply-To");

// Création d'un objet Imap
$imap = new Imap('mail.error');

// Initialisation de l'objet
if( !$imap->init() ) {
    writeOutput($imap->getImapError());
    exit;
}

foreach ($imap->getImapMails() as $key => $imapMail) {
    if( FALSE === $limitMailsToTreat || $nbMail['global'] <= $limitMailsToTreat ) {

        if( FALSE === $imap->saveTemporyImapMail($imapMail->msgno) ) {
            writeOutput("Erreur lors de la création du fichier temporaire");
            continue;
        }

        $nbMail['global']++;
        $from = "";
        $params = array();
        $haveError = false;
        $contentDesc = null;
        $objMail = MailVE::getInstance();
        $log_txt = $objMail->fetch($imap->getImapTemporyFile());
        $structure = $objMail->getStructure();
        $b = $objMail->getBody();

        if( empty($b) ) {
            writeOutput('$structure->body vide '."\n");
            $nbMail['noBody']++;
        }

        $haveError = $objMail->haveError($erreurs);
        $from = $objMail->getFromOrigine();
        $params = $objMail->extractField();
        $params['currentMail'] = $imap->getImapTemporyFile();
        $doAllCheck = true;
        $demandeDetected = $objMail->getdemande();

        if($demandeDetected!=null) {
            $doAllCheck = false;
            writeOutput('-*- $doAllCheck passé à FALSE -> on a detecté une Demande on squiz les autres reconnaissances');
            writeOutput('Content of "References" param: '.$params['References']);
        }

        // A priori il y a peu (pas ?) de raison de pas avoir de $log_txt
        if ($log_txt && !preg_match("/technical([-di]?)@(directindustry|nauticexpo|archiexpo)\.(com|fr|es|it|de)/",$params['To'])) {
            // si out of office, on considère que le mail est arrivé donc on bataille pas...
            if($doAllCheck && isOutOfOffice($log_txt) ) {
                writeOutput("^^ Out of Office/reponse auto : pas d'enregistrement dans la base");
                $mailTraite = true;// (unlink) haveError et traité.
                $haveError = true;
                $nbMail['isOutOfOffice']++;
            }
            // On ne s'occupe pas des Warnings
            elseif ($doAllCheck &&  isset($params["Action"]) && isWarning($params["Action"], $log_txt, $params['Subject']) ) {
                writeOutput("^^ Warning : pas d'enregistrement dans la base");
                $mailTraite = true;
                $haveError = true;
                $nbMail['warning']++;
            }
            // On laisse tomber les retours liés au rapports mensuels
            elseif ($doAllCheck && isMonthlyReport($params['Subject'])) {
                writeOutput("^^  Retour de rapport mensuel: pas d'enregistrement dans la base");
                $mailTraite = true;
                $haveError = true;
                $nbMail['isMonthlyReport']++;
            }
            // On laisse tomber les retours de newsLetter
            elseif ($doAllCheck && isNewsLetter($params['Subject'], $log_txt)) {
                writeOutput("^^ Retour d'une newsLetter: pas d'enregistrement dans la base");
                // et surtout on l'efface (unlink) en tout cas c comme ça que ça se passais avec ancien traitement.
                $mailTraite = true;
                $haveError = true; // comme ça on est sur qu'elle va être effacer directe
                $nbMail['isNewsLetter']++;
            }
            elseif($doAllCheck && ($excludedWord = verifSubject($params['Subject']) ) ) {
                writeOutput("^^ le sujet contient des expressions connues à exclure");
                writeOutput("Excluded Word : ".$excludedWord);
                $mailTraite = true;
                $haveError = true;
                $nbMail['isSubjectOk']++;
                $nbMail['traitement_mail']++;

            }
            // from inutilisables
            elseif ($doAllCheck &&  !isValidMail($params['From'], FALSE) ) {
                writeOutput('^^ '.$params['From']."  -> Format de mail invalide dans le From: pas d'enregistrement dans la base");
                $mailTraite = true;
                $haveError = true;
                $nbMail['isValidMail']++;
            }
            // traitement du mail
            else {
                $langues = array("Fr","En","De","Es","It");
                $find = FALSE;
                $errorType = FALSE;
                // Search the word "demande" in all languages
                foreach( $langues as $lang ) {
                    $lib = Translate(367,$lang);
                    if (mb_strpos($params['To'], $lib, 0, PROJECT_CHARSET) !== FALSE || mb_strpos($params['X-Original-To'], $lib, 0, PROJECT_CHARSET) !== FALSE) {
                        $find = true;
    	                writeOutput('Request ('.$lib.') appears in the "To" or the "X-Original-To"'."\n");
                        break;
                    }
                }
                if( $find ) {
                    writeOutput("ServerResponse - To: ".$params['To']." -- X_Original_To: ".$params['X-Original-To']);
                    if(!empty($params['Content-Description']) ){
                        writeOutput($params['Content-Description']);
                    }
                    $errorType = "ServerResponse";
                    $nbMail['isSentToMailServer']++;
                }
                else if( isDetectedAsSpam($params) ) {
                    writeOutput("Request detected as SPAM - To : ".$params['To']." , X-Original-To : ".$params['X-Original-To']);
                    $errorType = "SPAM";
                    $nbMail['demPasReconnues']++;
                }
                else {
                    writeOutput("Others - MailError");
                    $errorType = "MailError";
                }

                ob_start();
                $mailTraite = traitement_mail($from, $log_txt, $params, $errorType);
                writeOutput(ob_get_clean());
                if($mailTraite) {
                    writeOutput("^^ Le mail $currentMail est traité\n");
                }
                else {
                    writeOutput("^^! Le mail $currentMail n'a pas été traité\n");
                    if(!$doAllCheck) $nbMail['demPasReconnues']++;
                }
                writeOutput("_ Apres traitement_mail()\n");
                $nbMail['traitement_mail']++;
            }
        }
        else{
            writeOutput("^^! Problème pour récupérer le contenu du message ou mail adressé à 'technical...@...'\n");
        }
        // On archive le mail
        if( FALSE === $imap->archiveImapMails($imapMail->uid) ) {
            writeOutput("Erreur lors de l'archivage du mail");
            writeOutput( $imap->getImapError() );
        }
        // On supprime le fichier temporaire en local
        if( FALSE === $imap->deleteTemporyImapMail() ) {
            writeOutput("Erreur lors de la suppression du fichier temporaire");
        }
    }
}

// Fermeture de la connexion Imap
$imap->close();

writeOutput("\n\n*** ".$nbMail['global']." mails traités ! ***\n\n");
writeOutput("Il y a eu : ".$nbMail['noBody']." mails dont on a pas extraits le contenu.\n\n");
writeOutput(" \t\t demande pas reconnues \t-->\t ".$nbMail['demPasReconnues']."\n");
writeOutput(" \t\t isOutOfOffice \t-->\t ".$nbMail['isOutOfOffice']."\n");
writeOutput(" \t\t warning \t--> ".$nbMail['warning']."\n");
writeOutput(" \t\t isMonthlyReport \t-->\t ".$nbMail['isMonthlyReport']."\n");
writeOutput(" \t\t isNewsLetter \t-->\t ".$nbMail['isNewsLetter']."\n");
writeOutput(" \t\t isUnknownPostfix \t-->\t ".$nbMail['isUnknownPostfix']."\n");
writeOutput(" \t\t isSubjectOk \t-->\t ".$nbMail['isSubjectOk']."\n");
writeOutput(" \t\t isValidMail \t-->\t ".$nbMail['isValidMail']."\n");
writeOutput(" \t\t isSentToMailServer \t-->\t ".$nbMail['isSentToMailServer']."\n");
writeOutput(" \t\t isTechnicalError \t-->\t ".$nbMail['isTechnicalError']."\n");
writeOutput(" \t\t traitement_mail \t-->\t ".$nbMail['traitement_mail']."\n");

// Suppression du fichier de lock
unlink(MailVE::$LOCK_FILE_PATH);
exit;
?>
