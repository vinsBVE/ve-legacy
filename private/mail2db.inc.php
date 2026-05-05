<?php
// Dépendance
include_once('/home/dirind/www/' . $SITE_NAME . '/restricted/FSProperty.php');
include_once('/home/dirind/www/' . $SITE_NAME . '/private/selectionSite.inc.php');
include_once('/home/dirind/www/' . $SITE_NAME . '/restricted/EnvoiMailRedactionType.class.php');

include_once("/home/dirind/www/".$SITE_NAME."/scripts/utils.fun.php");
include_once "/home/dirind/www/".$SITE_NAME."/private/statutcom.func.php";
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/logActionAnnonceurs.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/patch/Note.class.php");

/**
 * Fonctions utilities and settings for managing email in error
 */
// FROM ANNONCEUR
// - ID Dico 367 : request,demande ...
$mails_annonceurs = array();
$mails_annonceurs[] = array( Translate(367,"Fr") , "Dem=([0-9]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"En") , "Dem=([0-9]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"Es") , "Dem=([0-9]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"De") , "Dem=([0-9]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"It") , "Dem=([0-9]+)", "Demande");

$mails_annonceurs[] = array( Translate(367,"Fr") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"En") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"Es") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"De") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs[] = array( Translate(367,"It") , "RequestID=([0-9_]+)", "Demande");

$mails_annonceurs[] = array( "mail" , "Dem=([0-9]+)", "Demande");
$mails_annonceurs[] = array( "remail" , "Dem=([0-9]+)", "Demande");

// - infoprod
$mails_annonceurs[] = array( "infoprod" , "MLSoc=([0-9]+)", "Societe");

// - emails commerciaux
$sql= "
	SELECT
		`email`
	FROM
		common.SignatureVE
	WHERE
		`Profil` = 'commercial'
		OR `Profil` = 'commercial fidelisateur'
		";
$result = mysql_load_balanced_query($sql);
if($result===false) {
	echo("MYSQL Error: ".mysql_error());
}
else {
	$num =mysql_num_rows($result);
	if($num>0){
		while(list($email) = mysql_fetch_row($result)){
			if(preg_match('/([^\@]+)@/i',$email,$matches)){
				$mails_annonceurs[] = array($matches[1], "SocID=([0-9]+)", "Societe");
			}
		}
	}
}


$mails_annonceurs[] = array( "info" , "SocID=([0-9]+)", "Societe");
$mails_annonceurs[] = array( "newpress" , "SocID=([0-9]+)", "Societe");
$mails_annonceurs[] = array( "link" , "SocID=([0-9]+)", "Societe");

// Content-Description typique des mails annonceurs
$mails_annonceurs_typic = array();
$mails_annonceurs_typic[] = array( Translate(367,"Fr") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs_typic[] = array( Translate(367,"En") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs_typic[] = array( Translate(367,"Es") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs_typic[] = array( Translate(367,"De") , "RequestID=([0-9_]+)", "Demande");
$mails_annonceurs_typic[] = array( Translate(367,"It") , "RequestID=([0-9_]+)", "Demande");

// ajouté comme ça ici pour pouvoir lancer des tests sur les fonctions de ce fichier
include_once("MailVE.class.php");
/**
 * Inclusion du fichier généré des sujets de messages à exclure
 * (n'est pas versionné dans SVN...)
 */
include_once "/home/dirind/www/".$SITE_NAME."/private/correction_mail_divers.nettoie.inc.php";

/**
 * Return the identifier of the mail platform if it has been recognized (di, ae or ne).
 * FALSE otherwise.
 *
 * @param string $emailString
 * @return string La plateforme du mail si reconnue (di, ae, ne) ou FALSE
 */
function getMailPlatform($emailString) {
    // Par défaut on retournera false
    $mailPlatform = false;
    // On met le string en minuscule avant traitement
    $emailString = mb_strtolower($emailString, PROJECT_CHARSET);
    // On tente de reconnaitre un domaine en .com
    if (preg_match("/@([\w-]*)\.(com|fr|es|de|it)/i", $emailString, $matches)) {
        // Si le domaine fait partie de ceux qu'on connais, on retourne
        // la plateforme correspondante.
        $matchedDomain = $matches[1];
        $possiblePlatformDomain = array(
        'direct-industry' => 'di',
        'directindustry' => 'di',
        'nautic-expo' => 'ne',
        'nauticexpo' => 'ne',
        'archi-expo' => 'ae',
        'archiexpo' => 'ae',
        'mecical-expo' => 'me',
        'medicalexpo' => 'me'
        );
        if (array_key_exists($matchedDomain, $possiblePlatformDomain)) {
            $mailPlatform = $possiblePlatformDomain[$matchedDomain];
        }
    }
    return $mailPlatform;
}

/**
 * Try to detect if the mail is a warning
 *
 * @param string $action
 * @param string $content
 * @return boolean TRUE s'il s'agit d'un warning.
 */
// exemple de ce qu'on peut trouver:
// Subject: Warning: message 1IYgqj-00076x-R1 delayed 24 hours
/*
Auto-Submitted: auto-replied
From: Mail Delivery System <Mailer-Daemon@server.hostingwiththebest.com>
To: mail.error@directindustry.com
Subject: Warning: message 1IXwDA-0003bl-8T delayed 72 hours

?? -> delivery status notification  -> Mail Delivery System ??
 */
function isWarning($action, $content, $subject='') {
    // @todo A ameliorer sur le principe de isMonthlyReport
    if( $action == "delayed" || stristr($content,"THIS IS A WARNING MESSAGE")) {
        return TRUE;
    }
    else {
        if(!empty($subject)){
            if ( stristr($subject,"warning") && stristr($subject,"delayed") )
                return TRUE;
        }
        return FALSE;
    }
}

/**
 * Sometimes mail systems are parametered to exclude our request emails.
 * This function verifies whether this is the case, if the email has been sent back to us because of anti-spam program
 *  */
function isDetectedAsSpam($params) {
	if(stristr($params['Subject'],"SPAM")) {
		writeOutput("Request detected as a SPAM");
		return true;
	}

	return false;
}


/**
 * Essaye de detecter si le contenu d'un mail indique qu'il sagit d'une réponse auto
 * indiquant que le destinataire est absent du bureau.
 *
 * @param string $subject Le sujet à vérifier
 * @return boolean TRUE s'il s'agit d'une reponse auto indiquant une abscence du destinataire.
 */
function isOutOfOffice($subject) {
    $subject = mb_strtolower($subject, PROJECT_CHARSET);
    // @todo A ameliorer sur le principe de isMonthlyReport
    //// away from the office, not in the office, nicht im Büro ... .. .. ....
    if( stristr($subject,"out of office")
                    || stristr($subject,"out of the office")
                        || stristr($subject,"out_of_office") ) {
        return TRUE;
    }
    else {
     return FALSE;
    }
}

/**
 * Vérifie le sujet d'un mail pour savoir s'il s'agit d'un rapport mensuel
 *
 * @param string $subject Le sujet à vérifier
 * @return boolean TRUE s'il s'agit d'un sujet Rapport Mensuel, FALSE sinon.
 */
function isMonthlyReport($subject) {
    // On déclare les expression à vérifier en statique
    // pour ne pas reconstruire l'array à chaque appel de fonction
    // ATTENTION: ca fonctionne parce que cet idDico est le même sur tous les sites.
    static $checks;
    if (is_null($checks)) {
        foreach (array('En', 'Fr', 'De', 'Es', 'It') as $lang) {
            $checks[] = Translate(793, $lang);
        }
    }

    // On vérifie si on trouve une des expressions localisée dans le sujet
    // (vérification sans tenir compte de la casse) et on retourne TRUE dès qu'on
    // a une correspondance
    foreach ($checks as $check) {
        if (preg_match('/' . $check . '/i', $subject)) {
            return true;
        }
    }

    // par défaut, on retourne FALSE
    return false;
}

/**
 * Vérifie si le mail n'est pas un retour de newLetter.
 * @todo ajouter une verif sur le "content-description" (DemID=...)
 * @param string $subject Sujet du mail extrait.
 * @param string $log_txt Contenu complet du mail si besoin.
 *
 * @deprecated since ticket #17191
 */
function isNewsLetter($subject, $log_txt) {
    // Méthode qui semble inutile et qui utilisait la table "Dico".
    return false;
}

/**
 * This function will identify if the email address is sent to the server's email.
 * Then label it as ServerResponse.  If it is an invalid mail, label it as MailError
 *
 * @param string $mailRecipient the email address of the recipient
 */
function checkSentToMail($mailRecipient){
	$siteArray = array("di", "ae", "ne","me");
	$result = false;
	if( !isValidMail($mailRecipient, FALSE) ){
		$result = "MailError";
	}
	else{
		foreach($siteArray as $siteId){
			if( preg_match("/@".make_fin_url("En", $siteId)."/", $mailRecipient) == 1 ){
				$result = "ServerResponse";
			}
		}
	}
	writeOutput("-- mailRecipient - ".$mailRecipient." - result : ".$result);
	return $result;
}


/**
 * Identifie la plateforme concernée par un mail à partir
 * d'une adresse from, to et xOriginalTo (dans l'ordre). Retourne la plateforme
 * di par défaut si rien n'a été trouvé
 *
 * @param string $from Email From:
 * @param string $to Email To:
 * @param sring $xOriginalTo Email X-Original-To:
 * @return string L'identifiant de la plateforme mail (di par défaut sinon ne ou ae)
 */
function identifyMailPlatform($from, $to, $xOriginalTo) {
    // On initialise la plateform à false pour pouvoir tester qu'on en a bien une au final.
    // et mettre di par défaut.
    $nedi = false;

    // Je cherche dans le champ From:
    if (!$nedi and !empty($from)) {
        if ($nedi = getMailPlatform($from)) {
            if(!preg_match('/mailer-daemon/i', $from)) { //check if email is not from mailer-daemon
        		writeOutput("_ J'ai un from = " . $nedi . " :  $from");
            }
            else {
            	$nedi = false;
            }
        }
    }
    // Je n'ai rien trouvé dans le From je cherche dans le To:
    if (!$nedi and !empty($to)) {
        if ($nedi = getMailPlatform($to)) {
            writeOutput("_ J'ai un to = " . $nedi . " :  $to");
        }
    }
    // Rien dans le le To: non plus, je cherche dans le X-Original-To :
    if (!$nedi and !empty($xOriginalTo)) {
        if ($nedi = getMailPlatform($xOriginalTo)) {
            writeOutput("_ J'ai un X-Original-To = " . $nedi  . " :  $xOriginalTo");
        }
    }
    // Toujours rien, je dis que c'est di par défaut
    if (!$nedi) {
        writeOutput("_ L'identifiant de la plateforme mail n'a pas été retrouvé -> di par défaut\n");
        $nedi = "di";
    }
    return $nedi;
}
/**
 * Verification que le sujet n'est pas avec des intitulés connu et supprimable
 *
 *******************************************************************************
 * NOTE : C'est une mauvaise idée de mettre dans la liste des sujet a exclure "spam", exemple :
 * 'Spam message detected by SoftScan in: "DirectIndustry --- Demande de devis - ISOBOX (France)'
 * On laisse passer une demande de devis.
 * Problème déjà expliqué à VE qui ajoute librement les sujets à exclure ...
 *******************************************************************************
 * @param string $sujet
 * @return booleen
 */
function verifSubject($sujet) {
    $sujet = mb_strtolower($sujet, PROJECT_CHARSET);
    // Référence globale au sujets définis dans le fichier généré ci-dessus.
    global $excluSubject;
    foreach( $excluSubject as $exclu ) {
        if (stristr($sujet,$exclu)!==false ) {
            return $exclu;
        }
    }
    return false;
}

/**
 *
 * Verifies that a string provided in param is not found in table
 * expression to exclude him as provided in param
 *
 * @param string $exp
 * @param array $arExclu
 * @return boolean
 */
function excludeExp($exp,$arExclu) {
    if (is_array($arExclu)) {
        foreach ($arExclu AS $searchExp){
            if(stristr($exp, $searchExp) !== false){
                return TRUE;
            }
        }
    }
    return FALSE;
}

/**
 * Retourne TRUE si le mail présente au moins une caractéristique justifiant sa suppression.
 * le From n'est pas utilisable ou est suspect (domaine directindustry mais mail inconnu de postfix)
 * on peut y ajouter des exclusions de sujet ...
 * FALSE sinon.
 * Utilisé dans /private/correction_mail_divers.php
 * @param array $data informations issue de la base
 * @param array $params informations issue de MailDecode depuis le log memorisé en base.
 * @return bolean
 */
function mail2Delete($data,$params) {
    global $logSupp;
    if ( !$data['From'] || mb_strlen($data['From'], PROJECT_CHARSET)<3
        || !isValidMail($data['From'],FALSE) || !isValidMail($params['From'],FALSE) ) {
        $logSupp['From']['nb']++;
        $logSupp['From']['log'][] = 'From (bdd) : '.$data['From'].'  From (decode) : '.$params['From'];
        return TRUE;
    }
    if ( verifSubject($params['Subject']) ) {
        $logSupp['Subject']['nb']++;
        $logSupp['Subject']['log'][] = $params['Subject'];
        return TRUE;
    }

    // ce fonction est aussi appellée depuis correction_mail_divers et certaine news letter s'y retouve pour le moment laisser ce filtre ici en "double".
    if ( isUnknownPostfix($data['From'],'quiet')
        ||isUnknownPostfix($params['From'],'quiet')
        ||isUnknownPostfix($params['To'],'quiet') ) {
        $logSupp['PostFix']['nb']++;
        $logSupp['PostFix']['log'][] = 'From (bdd) : '.$data['From'].'  From / To (decode) : '.$params['From'].' // '.$params['To'];
        return TRUE;
    }
    // ce fonction est aussi appellée depuis correction_mail_divers et certaine news letter s'y retouve pour le moment laisser ce filtre ici en "double".
    if ( isNewsLetter($params['Subject'], $data['Log'])
        || isNewsLetter($data['Subject'], $data['Log']) ) {
        $logSupp['News']['nb']++;
        $logSupp['News']['log'][] = 'bdd : '.$data['Subject']."\ndecode : ".$params['Subject'];
        return TRUE;
    }
    return FALSE;
}

/**
 * Viewing the contents of the mail and determines if it is a mistake on Demand, on Company, or various ...
 * Retourne TRUE if the type of mail has been recognized and treated, FALSE otherwise.
 *
 * @param string $from : qui a envoyé le mail
 * @param string $log : le contenu du mail
 * @param array $params : parametres du mail
 * @return boolean
 *
 */
function traitement_mail($from, $log, $params, $errorType = false) {
    // @todo kes ke c a koi sa sere: global $stats
    // $mails_annonceurs, $mails_annonceurs_typic can be returned by MailVE
    // we get  Application::getQueryTest() otherwise (objGlobal??)
    // et on peut mettre le nom du fichier + son path complet dans param... et hop plus de global pourries !!
    global $mails_annonceurs, $mails_annonceurs_typic;

    getMailFromString($from);

    getMailFromString($params['From']);

    // Tables of Company Contact
    $tables_societe[] = "SELECT RefSociete FROM %%nedi%%.Contact WHERE Email LIKE '%%%email%%%' ORDER BY RefSociete ASC LIMIT 1" ;
    // @popmodif OCL 13.07.2006 The press contact is now in the table Advertisers
    $tables_societe[] = "SELECT RefFiche FROM %%nediLabel%%Donnees.Annonceurs WHERE ContactPresseNom != '' AND ContactPresseEmail != '' AND ContactPresseEmail LIKE '%%%email%%%' ORDER BY RefFiche ASC LIMIT 1";

    writeOutput("_ traitement_mail($from, \$log, \$params)\n");

    // It cleans the elements we have
    $params['From'] = mb_strtolower($params['From'], PROJECT_CHARSET);
    $params['To'] = mb_strtolower($params['To'], PROJECT_CHARSET);
    $params['X-Original-To'] = mb_strtolower($params['X-Original-To'], PROJECT_CHARSET);
    // Detects the right site ( returns di if it cannot be recognized)
    $nedi = identifyMailPlatform($params['From'], $params['To'], $params['X-Original-To']);

    writeOutput("_ From: " . $params["From"] . " To: " . $params["To"] . " Content-Description: ".$params["Content-Description"]." / nedi = " . $nedi . "");

    $type = "";

    //look if we can recognize the mail from "content" and "from"
    if( isset($params["From"]) && isset($params["Content-Description"]) ){
        if( strstr($params["Content-Description"], "=3D") !== false ) {
            $params["Content-Description"] = str_replace("=3D","=",$params["Content-Description"]);
        }

        writeOutput("_ > ===== TEST From ==== \n");

        writeOutput("_ \t mail_annonceurs\n");
        //look all mail annonceurs to see if there is a match
        for($i=0;$i<count($mails_annonceurs);$i++){
            list($m_from,$m_content,$m_table) = $mails_annonceurs[$i];
            if( strstr($params["From"],$m_from) && preg_match("/" . $m_content . "/",$params["Content-Description"],$regs) ){
                $type = $m_table;
                if (mb_strpos($regs[1], "_", 0, PROJECT_CHARSET) !== FALSE) {
                    $groupIDs = $regs[1];
                    $tmp = explode('_',$groupIDs);
                    $id = $tmp[0];
                } else $id = $regs[1];
                writeOutput("_ trouvé : $id ...\n");
                break;
            }
        }

        writeOutput("_ < ===== TEST From $type $id ==== \n");

    }

    //we did not recognize the mail, we look at To and content
    if( !$type && isset($params["To"]) && isset($params["Content-Description"]) ){
        if( strstr($params["Content-Description"], "=3D") !== false ) {
            $params["Content-Description"] = str_replace("=3D","=",$params["Content-Description"]);
        }

        writeOutput("_ > ===== TEST To ==== \n");

        writeOutput("_ \t mail_annonceurs\n");
       //look in the mails annonceurs  parametre
        for($i=0;$i<count($mails_annonceurs);$i++){
            list($m_from,$m_content,$m_table) = $mails_annonceurs[$i];
            if( strstr($params["To"],$m_from) && preg_match("/" . $m_content . "/",$params["Content-Description"],$regs) ){
                $type = $m_table;
                if (mb_strpos($regs[1], "_", 0, PROJECT_CHARSET) !== FALSE) {
                    $groupIDs = $regs[1];
                    $tmp = explode('_',$groupIDs);
                    $id = $tmp[0];
                }else $id = $regs[1];
                writeOutput("_ trouvé : $id ...\n");
                break;
            }
        }

        writeOutput("_ < ===== TEST To $type $id ==== \n");
    }

    //The search for values solely from the Content-Description:
    if(!$type){
        writeOutput("_ > ==== TEST Typic ==== \n");
        if(!empty($params["Content-Description"])){
            //regarde dans les mails annonceurs paramétrés
            for($i=0;$i<count($mails_annonceurs_typic);$i++){
                if( strstr($params["Content-Description"], "=3D") !== false ) {
                    $params["Content-Description"] = str_replace("=3D","=",$params["Content-Description"]);
                }
                list($m_from,$m_content,$m_table) = $mails_annonceurs_typic[$i];
                writeOutput('_ '.$m_content." dans ".$params["Content-Description"]."\n");
                if( preg_match("/" . $m_content . "/",$params["Content-Description"],$regs) ){
                    $type = $m_table;
                    if (!is_numeric($regs[1]) && mb_strpos($regs[1], "_", 0, PROJECT_CHARSET) !== FALSE) {
                        $groupIDs = $regs[1];
                        $tmp = explode('_',$groupIDs);
                        $id = $tmp[0];
                    } else $id = $regs[1];
                    writeOutput("_ trouvé : $id ...\n");
                    break;
                }
            }
        }

        if(!$type){
            for($i=0;$i<count($mails_annonceurs_typic);$i++){
                list($m_from,$m_content,$m_table) = $mails_annonceurs_typic[$i];
                writeOutput("_ Content-Description: $m_content dans log \n");

                if( preg_match("/Content-Description: " . $m_content . "\n/",$log,$regs) ){
                    $type = $m_table;
                    if (!is_numeric($regs[1]) && mb_strpos($regs[1], "_", 0, PROJECT_CHARSET) !== FALSE) {
                        $groupIDs = $regs[1];
                        $tmp = explode('_',$groupIDs);
                        $id = $tmp[0];
                    } else $id = $regs[1];
                    writeOutput("_ trouvé : $id ...\n");
                    break;
                }
            }
            if($type)writeOutput("mails_annonceurs_typic -> type : $type");
        }
        writeOutput("_ < ==== TEST Typic $type $id : $groupIDs ===== \n");
    }

    selection_site($nedi, MailVE::$siteName);

    writeOutput("_ avant changement BDD: ".getArrayOnALineString(Application::getQueryTest()->tabHostsSql)."\n");
    Application::getQueryTest()->setTabHosts($nedi);
    Application::getQueryTest()->setParamConnexion($nedi,Application::getQueryTest()->pwdBdd);
    writeOutput("_ apres changement BDD: ".getArrayOnALineString(Application::getQueryTest()->tabHostsSql)."\n");

    ///////////////////////////////////
    // if we still get nothing , we will test params[Form] from $tables
    //////////////////////////////////

    // on vérifie que cela vaut le coup de déranger la base
    $okFrom = verifEmail($params['From']);

    writeOutput("^^ type : ".$type);
    if(!$type){
        // Nothing yet : surely a server reply without a copy of our mail
        $logLigne = explode("\n",quoted_printable_decode( $log ) );
        writeOutput("_ Toujours rien : on fouille tout \n");
        // determining the language
        foreach( $logLigne as $ligne ) {
            if( preg_match("/.+?Language[ :\"<]+?([a-zA-Z]{2})/",$ligne, $tok) ){
                $params['LANG'] = ucfirst($tok[1]);
                $lgMail = $params['LANG'];
            }
        }
        $langues = array("Fr","En","De","Es","It");
        if(!$lgMail){
            foreach( $langues as $lang ){
                $dicoFrom = Translate(367,$lang);
                if(preg_match("/" . $dicoFrom . "@" . mb_strtolower(MailVE::SITE_LABEL, PROJECT_CHARSET) . "\.com/", $data['Log'], $tok)) {
                    $params['LANG'] = $lang;
                    break;
                }
            }
        }

        $CONTACT = false;
        $SOCIETE = false;
        $domainePossible = array();
        $mailPossible = array();

        foreach( $logLigne as $ligne ) {

            // un email connu
            if( preg_match("/(From|To|Reply-To|Sender|Delivered-To)[ :\"a-zA-Z0-9]+?<([a-zA-Z0-9-_\.]+)@([a-zA-Z0-9-_\.]+)>/",$ligne, $tok) ){
                if( verifEmail($tok[2]."@".$tok[3])){
                    $mailPossible[] = $tok[2]."@".$tok[3];
                    if(!$params['From']) $params['From'] = $tok[2]."@".$tok[3];
                }
            }

            if(!$from){

                //	un domaine de societe
                if( preg_match("/(From|To|Reply-To)([ :\"<]+?)([a-zA-Z0-9-_\.]+)\.([a-zA-Z]{2,4})^[@\.a-zA-Z0-9]+/",$ligne, $tok) ){
                    if( verifEmail("test@".$tok[3].".".$tok[4]) ){
                        $domainePossible[] = $tok[3].".".$tok[4];
                    }
                }

                //	n'importe quel mail
                if( preg_match("/([a-zA-Z0-9-_\.]+)@([a-zA-Z0-9-_\.]+)\.([a-zA-Z]{2,4})/",$ligne, $tok) ) {
                    $tmpDom = $tok[2].".".$tok[3];
                    $tmpEmail = $tok[1]."@".$tmpDom;
                    if( verifEmail($tmpEmail)){
                        $mailPossible[] = $tmpEmail;
                        if(!$params['From']) $params['From'] = $tmpEmail;
                    }
                }
            }
        }
        $domainePossible = array_unique($domainePossible);
        $mailPossible = array_unique($mailPossible);

        writeOutput( "_ \t - mail possible : \n");
        writeOutput(var_export($mailPossible,true));
        writeOutput("_ \t - domaine possible : \n");
        writeOutput(var_export($domainePossible,true));

        //  Est ce que nous reconnaissons un mail
        $sql = false;
        if( count($mailPossible) ){
            writeOutput("_ Exploitation des emails récoltés ");
            $do = false;
            foreach( $mailPossible as $email ){
                if(!empty($email) ) {
                    $email = str_replace(" ","",$email);
                    $sql.= $do." Email LIKE '%".$email."%' ";
                    $do = " OR ";
                }
            }
            if($sql){
                $sql = "
                SELECT RefSociete , Email , Langue
                FROM Contact
                WHERE ( ".$sql.")";
                $rrr = mysql_load_balanced_query($sql);
                if($rrr && mysql_num_rows($rrr) ){
                    $nbContact = mysql_num_rows($rrr);
                    while( list(  $idS , $contact , $lgContact ) = mysql_fetch_array($rrr) ){
                        if($nbContact>1)
                        if($lgContact==$params['LANG']) $SOCIETE[] = $idS;

                        $CONTACT[] = str_replace(" ","",$contact);
                    }
                }
            }
        }

        if( !$SOCIETE ){
            $sql = false;
            if( count($domainePossible) ){
                writeOutput("_ Exploitation des domaines récoltés ");
                $do = false;
                foreach( $domainePossible as $dom ){
                    if(!empty($dom) ) {
                        $sql.= $do." Web LIKE '%".$dom."%' ";
                        $do = " OR ";
                    }
                }
                if($sql){
                    $sql = "
                    Select ID , Langue
                    From Societe
                    Where ( ".$sql." ) ";
                    $rrr = mysql_load_balanced_query($sql);
                    if($rrr){
                        $nb = mysql_num_rows($rrr);
                        if($nb){
                            while( list(  $idS , $lS ) = mysql_fetch_array($rrr) ){
                                if($nb>1&&$lgMail){
                                    if( $lS == $params['LANG'] ) $SOCIETE[] = $idS;
                                }else $SOCIETE[] = $idS;
                            }
                        }
                    }
                }
            }
        }
        //The expeditor of the original email is searched in  all possible fields of Annonceurs table
    	if( !$SOCIETE ){
            $sql = false;
            if( count($mailPossible) ){
                writeOutput("_ Exploitation des domaines récoltés ");
	            $do = false;
	            $field_arr = array (
	            	'Email',
					'Email5',
					'Email6',
					'EmailGeneral',
					'ContactPresseEmail',
					'ContactTechniqueEmail',
					'ContactPrincipalReroutEmail'
	            );
	            foreach( $mailPossible as $email ){
	                if(!empty($email) ) {
	                    $email = str_replace(" ","",$email);
	                    foreach ($field_arr as $field){
		                    $sql.= $do." ".$field." LIKE '%".$email."%' ";
		                    $do = " OR ";
	                    }
	                }
	            }
	            // coalesce function:  if more than one commercial can be associated to an annoucer, take the first that comes.
	            if($sql){
	                $sql = "
	                SELECT COALESCE( ".join(',',$field_arr).") as Email
	                FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	                WHERE ( ".$sql.")";
	                $rrr = mysql_load_balanced_query($sql);
	                if($rrr && mysql_num_rows($rrr) ){
	                	$type ="Demande";
	                    $nbContact = mysql_num_rows($rrr);
	                    while( list(  $contact  ) = mysql_fetch_array($rrr) ){
	                        $CONTACT[] = str_replace(" ","",$contact);
	                    }
	                }
	            }
            }
        }

        if($CONTACT){
            writeOutput("_ on a trouvé des mails\n");
            $from = join(",",$CONTACT);
        }
        if($SOCIETE){
            $idsoc = false;
            foreach($SOCIETE as $soc){
                if($soc){
                    $idsoc[] = $soc;
                }
            }
            if($idsoc){
                writeOutput("_ on a des IDSociete du à un nom de domaine ou un email contact \n");
                $params['SOCIETE'] = join(',',$idsoc);
            }
        }
    }

    $type = "Divers";
    writeOutput("values id : ".$id." , type : ".$type.", currentMail : ".$params['currentMail']);

    $done = gerer_mailerror_divers($from, $log, $params, $nedi);
    if( !isset($done) ) {
        return FALSE;
    }elseif($done){
        return TRUE;
    }
}

/**
 * Verification if the email is not ours ...
 * @popmodif OCL 31.08.2007 ... make sure it contain at least one @
 * in order to not bother the following processing
 * Note: explode() returns the original string if it is not array
 *
 * @param string $email
 * @return booleen
 */
function verifEmail($email) {
    if (strstr($email, '@')) {
        $tmp = explode('@',$email);
        if (mb_strpos(mb_strtolower($email, PROJECT_CHARSET), mb_strtolower(MailVE::SITE_LABEL, PROJECT_CHARSET), 0, PROJECT_CHARSET) === FALSE && !mb_stristr($tmp[0], "mailer-daemon", 0, PROJECT_CHARSET)) {
            return true;
        }
    }
    return false;
}

/**
 * Manage error mail diversity
 *
 * @param string $from = mail from
 * @param string $log_txt = mail content for log
 * @param array $params = parametres of mail
 * @param string $nedi = Portal concerned by the mail
 *
 */
function gerer_mailerror_divers($from, $log_txt, $params,$nedi) {
    writeOutput("^^ gerer_mailerror_divers($from, log_txt, $params,$nedi)\n");

    if(!$params['SOCIETE']) {
        $params['SOCIETE']=false;
    }

    //on met le mail dans la table mailerror_divers
    $t = strtotime($params["Date"]);
    $date = date("YmdHis", $t);
    $q = "INSERT INTO ".$nedi.".mailerror_divers(`From`, FromOrig, Log, Diagnostic, `Date`, Subject , IDSociete) VALUES ('".addslashes(str_replace("=20","",$from))."', '".addslashes(str_replace("=20","",$params["From"]))."', '".addslashes( urlencode($log_txt) )."', '".addslashes(quoted_printable_decode($params["Diagnostic-Code"]))."' , '$date', '".addslashes(quoted_printable_decode($params["Subject"]))."' , '".$params['SOCIETE']."' ) ";
    writeOutput("^^\non met le mail dans la table mailerror_divers\n");

    //selection_site($nedi);
    selection_site($nedi, MailVE::$siteName);

    writeOutput("_ avant changement BDD: ".getArrayOnALineString(Application::getQueryTest()->tabHostsSql)."\n");
    Application::getQueryTest()->setTabHosts($nedi);
    Application::getQueryTest()->setParamConnexion($nedi,Application::getQueryTest()->pwdBdd);
    writeOutput("_ apres changement BDD: ".getArrayOnALineString(Application::getQueryTest()->tabHostsSql)."\n");

    $r = mysql_load_balanced_query($q);


    if($r) {
        return true;
    }
    else {
        return false;
    }
}

/**
 * Vérifie si une adresse mailto correspond à celle du contact principal données en référence.
 * Chacune des adresses peut contenir une liste séparée par des point virgules (ou des virgule
 * pour les cas ou ca n'a pas été réparé).
 * La fonction retourne TRUE si les adresses sont identiques ou si au moins une des adresse $mailedTo
 * est contenue dans l'adresse $defaultContactMail
 *
 * @popmodif OCL 18.09.2007. Demande orale de Christophe Campuzan: on ne dit que c'est un contact
 * principal <strong>QUE</strong> si on a un match <u>exact</u> sur le mail...
 * (sinon on passe en contact principal des contacts secondaires ou un des mail du principal est en copie).
 * Note: le test UnitTestMail2dbLibrary::testContactIsPrincipalIfMailListOverlap() a été commenté pour
 * passer avec ce changement. Penser à le remettre en route en cas de retour arrière.
 *
 * @param string $mailedTo L'adresse réelle de destination du mail
 * @param string $defaultContactMail L'adresse déclarée pour le contact principal de reroutage
 * @return boolean
 */
function isPrincipalContact($mailedTo, $defaultContactMail) {
    $isPrincipal = false;

    // On regarde en premier lieu s'il y a égalité et on s'arrete la si c'est le cas.
    if ($defaultContactMail == $mailedTo) {
        $isPrincipal = true;
    }

    return $isPrincipal;
}

/**
 * Ecrit les sorties du script.
 *
 * @param string $txt
 * @return boolean succès
 *
 */
function writeOutput($txt='') {
    // Pointeur statique vers le fichier de log
    static $fp;

    if(is_null($fp)) {
        $fp = @fopen(MailVE::$BASE_LOG_PATH.MailVE::$LOG_FILE,'a');
        if($fp){ // en test unitaire utilisateur != root erreur d'accès
            fwrite($fp, 'Début du traitement: ' . date('d/m/Y - H:m:s') . "\n");
        }
    }
    if(is_null($txt)&&$fp) {
        fclose($fp);
    }
    // Sinon on traite le message
    else {
        if($fp){
            fwrite($fp, $txt . "\n");
        }
    }

}

function getArrayOnALineString($array) {
	$returnStr="";$firstone=true;
	foreach($array as $key => $value) {
		if($firstone) {
			$firstone=false;
		}
		else {
			$returnStr.=",";
		}
		$returnStr.="[".$key."] => ".$value;
	}
	return($returnStr);
}

?>
