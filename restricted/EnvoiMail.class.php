<?php
/**
 * Classe pour traiter la génération et l'envoi de mail
 * headers selon le format choisi
 * édition des pieces jointes
 * héritant des redactions types (MailErreur et Renvoi Demande)
 *
 * @name /restricted/EnvoiMail.class.php
 */
include Application::getPathBeginning() . '/scripts/utils.fun.php';
include_once Application::getPathBeginning() . '/private/statutcom.func.php';

require_once VE_COMMONS_PATH . '/beans/businessBeans/MailBean.class.php';
require_once VE_COMMONS_PATH . '/beans/businessBeans/MailAttachFileBean.class.php';

class EnvoiMail
{

    var $Debug;

    //contenu string
    var $to = false;  // Généralement les rédactions types ne redéfinissent pas un To si on en a deja un (cela permet de forcer le TO sur admin)

    var $toDebug = false;

    var $ccDebug = false;

    var $bccDebug = false;

    var $bccDebugApresFiltre = false;

    var $ccDebugApresFiltre = false;

    //proprietes optionnelles
    var $format = false;  // HTM(L) ou TXT ou HTMLTXT

    var $Html2Txt = false; // Si format TXT, faire ou pas html2txt du corps

    var $Txt2Html = false; // Si format HTML, faire ou pas \n => <br>

    var $doctype = "<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.0 Transitional//EN\">\n";

    var $idSoc = false;

    //complement headers
    var $bcc = false;

    /**
     * Contenu du header Content-Description:
     *
     * @var string
     */
    var $desc;

    /**
     * Contenu du header References:
     *
     * @var string
     */
    var $references;

    /**
     * Adresse pour le header Reply-To:.
     *
     * Si cette propriété reste vide, le Reply-To: sera mis à EnvoiMail::From
     * dans la méthode EnvoiMail::GetHeadersMail()
     *
     * @var string
     */
    var $replyTo;

    //piéces jointes
    var $piecesJointes; // tableau de piece jointe (array("nomFichier" => "typeMime",...))

    var $boundary = false;

    var $cid = false;

    /**
     * Objet de données nécessaire à l'envoi de mail.
     *
     * @var MailBean
     */
    var $_mailBean;

    /**
     * Service d'envoi de mail.
     *
     * @var MailService
     */
    var $_mailService;

    /**
     * Constructeur class EnvoiMail
     *  - instancie le contructeur parent Mail_mime
     *  - relie avec NoteDebug
     * .
     * @param array $ctrlf
     * @param array $Stat2Txt
     * @return EnvoiMail
     */
    function EnvoiMail($ctrlf = "\n", &$DebugSystem = null, $idSoc = false)
    {
        $this->Debug = $DebugSystem;
        $this->toDebug = _DEBUG_SUPPORT_ . make_fin_url();
        $this->idSoc = $idSoc;

        // BUG #16192: On change l'implémentation de l'envoi de mail.
        $this->_mailBean = new MailBean();
        $this->_mailService = Application::getIocComponent('MailService');
    }

    /**
     * Instancie le To
     *
     * @param string email $to
     *
     * @return TRUE (au cas ou...)
     */
    function SetTo($to)
    {
        $tabEmail = preg_split('/[,;]/', $to);
        if ('DEV' === Application::getContext()) {
            $this->toDebug = $this->toDebug ? $this->toDebug . ', ' . $to : $to;
        }

        foreach ($tabEmail as $email) {
            $this->_mailBean->addRecipient(trim($email));
        }

        return TRUE;
    }

    /**
     * Retourne le pointeur vers le destinataire (du mail) de la classe
     *
     * @return pointeur string (email)
     */
    function &GetTo()
    {
        return implode(',', $this->_mailBean->getRecipientsList()->toArray());
    }

    /**
     * Set an email to the From (the sender) header
     * Retravaille le From pour qu'il ait l'aspet : "Mailing $site" <mailing@$site.com>
     * @param string $email The email address to use
     *
     * @return void
     * @access public
     */
    function SetFrom($email, $eraseLowerAndSpace = true)
    {
        if ($eraseLowerAndSpace) {
            $clean_emails = mb_strtolower(str_replace(array("\t", ' ',), '', $email), PROJECT_CHARSET);
        } else {
            $clean_emails = $email;
        }
        $clean_emails = str_replace('from:', '', $clean_emails);

        // On découpe les from s'il y en a plusieurs.
        $clean_emails = str_replace("\r\n", "\n", $clean_emails);
        $clean_emails = str_replace("\r", "\n", $clean_emails);
        do {
            $clean_emails_tmp = $clean_emails;
            $clean_emails = str_replace("\n\n", "\n", $clean_emails);
        } while ($clean_emails_tmp !== $clean_emails);

        $A_mails = explode("\n", $clean_emails);

        if (!is_array($A_mails)) {
            return;
        }

        $from = '';
        foreach ($A_mails as $mail) {
            // Le mail doit obligatoirement contenir le '@'
            if (mb_strpos($mail, '@', 0, PROJECT_CHARSET) === FALSE) {
                continue;
            }

            if (preg_match('/^.*<.*@.*>$/', $mail)) {
                $from .= $mail;
                continue;
            }
            $parts = explode('@', $mail);

            // Le serveur doit obligatoirement cotenir un '.'
            if (mb_strrpos($parts[1], '.', 0, PROJECT_CHARSET) === FALSE) {
                return;
            }

            $name = $parts[0];
            $site = mb_substr($parts[1], 0, mb_strrpos($parts[1], '.', 0, PROJECT_CHARSET), PROJECT_CHARSET);

            $from .= $name . ' ' . $site . ' <' . $mail . '>';
        }

        $this->_mailBean->setSender($from);
        $this->SetReplyTo($from);
    }

    /**
     * Retourne le poiteur vers le From (du mail) de la classe
     *
     * @return pointeur string (email)
     */
    function &GetFrom()
    {
        return $this->_mailBean->getSender();
    }

    /**
     * Adds a html part to the mail.
     *
     * @param string $data   either a string or the file name with the
     *                        contents
     * @param bool   $isfile a flag that determines whether $data is a
     *                        filename, or a string(false, default)
     *
     * @return void
     * @access public
     */
    function SetHTMLBody($data, $isfile = false)
    {
        //ajout pour indiqueer la redirection (le TO, CC, et BCC sont modifiés en DEV pour plus de sécurité)
        if (!$isfile && Application::getContext() == "DEV") {
            $ajout = '
			<div style="border:1px solid blue; color:blue; background-color:#DDDDFF; padding:20px;">
				<b><u>CE MAIL A ETE REDIRIGE</u></b> (car envoyé en CONTEXT=="DEV")<br />
				<b>Destinataire original:</b>' . $this->toDebug . '<br />
				' . ( $this->ccDebug ? '<b>CC original:</b>' . $this->ccDebug . '<br />' : '') . '
				' . ( $this->ccDebugApresFiltre ? '<b>CC corrigé:</b>' . $this->ccDebugApresFiltre . '<br />' : '') . '
				' . ( $this->bccDebug ? '<b>BCC original:</b>' . $this->bccDebug . '<br />' : '') . '
				' . ( $this->bccDebugApresFiltre ? '<b>BCC corrigé:</b>' . $this->bccDebugApresFiltre . '<br />' : '') . '
			</div>';
            $data = $ajout . $data;
        }

        $this->_mailBean->setContent($data);
    }

    /**
     * Retourne le pointeur vers le corps html (du mail) de la classe
     *
     * @return string
     */
    function &GetHTMLBody()
    {
        return $this->_mailBean->getContent();
    }

    /**
     * Accessor function to set the body text. Body text is used if
     * it's not an html mail being sent or else is used to fill the
     * text/plain part that emails clients who don't support
     * html should show.
     *
     * @param string $data   Either a string or
     *                        the file name with the contents
     * @param bool   $isfile If true the first param should be treated
     *                        as a file name, else as a string (default)
     * @param bool   $append If true the text or file is appended to
     *                        the existing body, else the old body is
     *                        overwritten
     *
     * @return void
     * @access public
     */
    function SetTXTBody($data, $isfile = false, $append = false)
    {
        if (!$isfile && !$append && Application::getContext() == "DEV") {
            $ajout = 'CE MAIL A ETE REDIRIGE (car envoyé en CONTEXT=="DEV") Destinataire original:' . $this->toDebug . '
			' . ( $this->ccDebug ? " CC original:" . $this->ccDebug : '') . '
			' . ( $this->ccDebugApresFiltre ? " CC corrigé:" . $this->ccDebugApresFiltre : '') . '
			' . ( $this->bccDebug ? " BCC original:" . $this->bccDebug : '') . '
			' . ( $this->bccDebugApresFiltre ? " BCC corrigé:" . $this->bccDebugApresFiltre : '');
            $data = $ajout . $data;
        }
        $this->_mailBean->setContent($data);
    }

    /**
     * Retourne le pointeur vers le corps texte (du mail) de la classe
     *
     * @return string
     */
    function &GetTXTBody()
    {
        return $this->_mailBean->getContent();
    }

    /**
     * Sets the Subject header
     *
     * @param string $subject String to set the subject to.
     *
     * @return void
     * @access public
     */
    function SetSubject($subject)
    {
        if (Application::getContext() == "DEV") {
            $subject = $subject . ' (Destinataire original:' . $this->toDebug . ')';
        }

        $this->_mailBean->setSubject($subject);
    }

    /**
     * Retourne le pointeur vers l'objet (du mail) de la classe
     *
     * @return pointeur string
     */
    function &GetSubject()
    {
        return $this->_mailBean->getSubject();
    }

    /**
     * Instancie le doctype de la partie html du corps du mail
     *
     * @param string $mondoctype
     */
    function SetDoctype($mondoctype)
    {
        $this->doctype = $mondoctype;
    }

    /**
     * Instancie le format du mail
     *
     * @param string $format : Texte , HTM ou HTML
     */
    function SetFormat($format)
    {
        $format = mb_strtoupper($format, PROJECT_CHARSET);
        if (($format == "TXT") || ($format == "HTM") || ($format == "HTML") || ($format == "XHTML") || ($format == "HTMLTXT")) {
            if ($format == "XHTML") {
                $this->doctype = "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">";
            }
            $this->format = $format;
            return true;
        }
        return false;
    }

    /**
     * Retourne le pointeur vers le Format (du mail) de la classe
     *
     * @return pointeur string
     */
    function &GetFormat()
    {
        return $this->format;
    }

    /**
     * Instancie le Content-Description dans le header du mail
     *
     * @param string $desc
     */
    function SetContentDescription($desc)
    {
        $this->_mailBean->addAdditionnalHeader('Content-Description', $desc);
    }

    /**
     * Enregistre le contenu du header References:
     *
     * @param string $referencesString
     */
    function SetReferences($referencesString)
    {
        $this->_mailBean->addAdditionnalHeader('References', $referencesString);
    }

    /**
     * Enregistre le contenu du header References:
     *
     * @param string $referencesString
     */
    function SetInfosTestsUnitaires($referencesString)
    {
        $this->_mailBean->addAdditionnalHeader('InfosTestsUnitaires', $referencesString);
    }

    /**
     * Enregistre l'adresse Reply-To.
     * Cette méthode n'a besoin d'être utilisé que si on veut que Reply-To soit différent
     * de l'adresse From. Sinon, les deux champs seront les même (voir EnvoiMail::GetHeadersMail() )
     *
     * @param string $address
     */
    function SetReplyTo($address)
    {
        $this->_mailBean->setReplyTo($address);
    }

    /**
     * Retourne l'adresse Reply-To.
     *
     * On retourne la propriété EnvoiMail::replyTo si elle existe, sinon EnvoiMail::from
     */
    function &GetReplyTo()
    {
        return $this->_mailBean->getReplyTo();
    }

    /**
     * Enregistre l'adresse Return-Path.
     *
     * @param string $address
     */
    function SetReturnPath($address)
    {
        $this->_mailBean->setReturnPath($address);
    }

    /**
     * Retourne l'adresse Return-Path.
     *
     */
    function &GetReturnPath()
    {
        return $this->_mailBean->setReturnPath();
    }

    /**
     * Instancie le cid à true ou false
     *
     * @param bool $val
     */
    function SetCid($val)
    {
        $this->cid = $val;
    }

    /**
     * Retourne la valeur du cid (true ou false)
     *
     * @return bool
     */
    function &GetCid()
    {
        return $this->cid;
    }

    /**
     * Retourne les pointeurs vers les informations complétes du mail pour edition
     *
     * @return array ( To , From , Sujet , Corps , Format )
     */
    function GetContenu()
    {
        return array($this->GetTo(), $this->GetFrom(), $this->GetSubject(), $this->GetHTMLBody(),
            $this->GetFormat());
    }

    /**
     * Retourne les pointeurs vers les informations du mail pret à l'envoi sous form de tableau
     *
     * @param booleen $avecPJ [option] defaut=true (permet de forcer)
     * @param booleen $avecBCC [option] defaut=true (permet de forcer)
     * @param mixed $contentOnly Contenu des headers supplémentaires pour le mail ou false
     * @return array(TO,SUJET, HEAD, BODY);
     */
    function GetMail($avecPJ = true, $avecBCC = true, $contentOnly = false)
    {
        return array("TO" => $this->getTo(), "SUJET" => $this->getSubject(), "HEAD" => $this->getHeadersMail($avecPJ,
                                                                                                             $avecBCC,
                                                                                                             $contentOnly),
            "BODY" => $this->getBodyMail($avecPJ));
    }

    /**
     * Faire l'envoi du mail
     *
     * @param booleen 	$_TEST_ si CONTEXT=="DEV" (envoi au testeur)
     * @param mixed 	$specifiedMailServer FALSE si on ne veut pas spécifier un serveur de mail particulier,
     * 										 sinon, tableau associatif des paramètres SMTP voulus, cf. documentation
     * 										 Pear Mail:factory(), {@link http://pear.php.net/manual/en/package.mail.mail.factory.php}
     *
     *
     * @return boolean TRUE si le mail a été envoyé sans erreurs.
     */
    function DoMailingMail($_TEST_ = false, $specifiedMailServerParams = FALSE)
    {
        $mail = NULL;
        $retour = FALSE;

        //filtre sur l'idSociété
        if ($this->idSoc && isEssaiDefinitif($this->idSoc)) {
            // Perle #PopFactory xD.
            return 'bloquéCarEssaiDéfinitif';
        }

        try {
            $this->_mailService->send($this->_mailBean, PROJECT_CHARSET);
            return TRUE;
        } catch (Exception $exc) {
            $message = "[EnvoiMail] Une erreur est survenue lors de l\'envoi du mail :\n
              Site: " . Application::getSiteId() . "\n
              Exception reçue : " . $exc->getMessage() . "\n
              StackTrace : " . $exc->getTraceAsString() . "\n
              MailBean: " . var_export($this->_mailBean, TRUE) . "\n";

            $logManager = Application::getLogManagerInstance();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);
        }

        return FALSE;
    }

    /**
     * Ajoute une pièce jointe
     *
     * @param array $pj  un tableau representant la pièce jointe
     * 					 array("name"=>...,"type"=>...[,"data"=>...]);
     * @param string $pj_basedir  le chemin de la piece jointe
     * 							   vide si la
     * @param bool $isdata  true si les données de la pj sont passé en paramètre ("data"=>...)
     * 					    false sinon
     * @param bool $enc  type d'encodage de la piece jointe, 'base64' par défaut
     * @param bool $disposition  inline ou attachement
     *
     */
    function AddPieceJointe($pj, $pj_basedir, $isdata = false, $enc = 'base64', $disposition = "attachment")
    {
        if ($pj_basedir) {
            if (mb_substr($pj_basedir, mb_strlen($pj_basedir, PROJECT_CHARSET) - 1, NULL, PROJECT_CHARSET) != '/') {
                $pj_basedir = $pj_basedir . '/';
            }
        }

        if (!$isdata) {
            list($f, $mime) = each($pj);
            $pj['name'] = $f;
            $pj['type'] = $mime;
            $pj['data'] = null;
        }

        if (!$pj_basedir) {
            $pj['pathname'] = $pj['name'];
        } else {
            $pj['pathname'] = $pj_basedir . $pj['name'];
        }

        $mailAttachFileBean = new MailAttachFileBean();
        $mailAttachFileBean->setFileName($pj['name']);
        $mailAttachFileBean->setFileType($pj['type']);
        $mailAttachFileBean->setFileContent(file_get_contents($pj['pathname']));
        $this->_mailBean->addAttachedFile($mailAttachFileBean);
    }

    /**
     * Ajoute un tableau de pièce jointe dont le chemin commun est $pjs_basedir
     *
     * @param array $pjs
     * @param string $pjs_basedir
     */
    function AddPiecesJointes($pjs, $pjs_basedir)
    {
        foreach ($pjs as $f => $type) {
            $pj = array($f => $type);
            $this->AddPieceJointe($pj, $pjs_basedir);
        }
    }

    /**
     * Récupération d'une piece jointe
     *
     * @param int $num [option]
     * @return array( type , name , data )
     */
    function &GetPieceJointe($num = false)
    {
        $attachedFileList = $this->_mailBean->getAttachedFileList();
        $mailAttachFileBean = $attachedFileList->get($num);
        if (FALSE === $mailAttachFileBean instanceof MailAttachFileBean) {
            return FALSE;
        }

        return array(
            'type' => $mailAttachFileBean->getFileType(),
            'name' => $mailAttachFileBean->getFileName(),
            'data' => $mailAttachFileBean->getFileContent()
        );
    }

    /**
     * Add an email to the Cc (carbon copy) header
     * (multiple calls to this method are allowed)
     *
     * @param string $email The email direction to add
     *
     * @return TRUE (au cas ou...)
     * @access public
     */
    function AddCc($email)
    {
        $tabEmail = preg_split('/[,;]/', $email);

        //si on est en DEV on vire tous les CC qui ne font pas parti des CC authorisé
        if (Application::getContext() == "DEV") {
            $ccAcceptesEnDev = array(); //CC AUTHORISES
            foreach ($ccAcceptesEnDev as $mailCC) {
                if (FALSE !== in_array($mailCC, $tabEmail)) {
                    $tabEmail[] = $mailCC;
                }
            }
            $this->ccDebug = $this->ccDebug ? $this->ccDebug . ', ' . $email : $email;
            $this->ccDebugApresFiltre = $this->ccDebugApresFiltre ? $this->ccDebugApresFiltre . ', ' . $email : $email;
        }

        foreach ($tabEmail as $email) {
            $this->_mailBean->addCopyRecipient(trim($email));
        }
    }

    /**
     * Add an email to the Bcc (blank carbon copy) header
     * (multiple calls to this method are allowed)
     *
     * @param string $email The email direction to add
     *
     * @return TRUE (au cas ou...)
     * @access public
     */
    function AddBcc($email)
    {
        $tabEmail = preg_split('/[,;]/', $email);

        //si on est en DEV on vire tous les BCC qui ne font pas parti des BCC authorisé
        if (Application::getContext() == "DEV") {
            $bccAcceptesEnDev = array(//BCC AUTHORISES
                'relance-facture@' . make_fin_url("En")
            );

            foreach ($bccAcceptesEnDev as $mailBCC) {
                if (FALSE !== in_array($mailBCC, $tabEmail)) {
                    $tabEmail[] = $mailBCC;
                }
            }

            $this->bccDebug = $this->bccDebug ? $this->bccDebug . ', ' . $email : $email;
            $this->bccDebugApresFiltre = $this->bccDebugApresFiltre ? $this->bccDebugApresFiltre . ', ' . $email : $email;
        }

        foreach ($tabEmail as $email) {
            $this->_mailBean->addHiddenCopyRecipient(trim($email));
        }
    }

    /**
     * Récupération d'une piece jointe
     *
     * @param int $num [option]
     * @return array( type , name , data )
     *
     * @deprecated since version #16192
     */
    function &GetPieceJointeCid($num = false)
    {
        return FALSE;
    }

    /**
     * Since the PHP send function requires you to specifiy
     * recipients (To: header) separately from the other
     * headers, the To: header is not properly encoded.
     * To fix this, you can use this public method to
     * encode your recipients before sending to the send
     * function
     *
     * @param string $recipients A comma-delimited list of recipients.
     *
     * @return string Encoded data.
     * @access public
     *
     * @deprecated since version #16192
     */
    public function EncodeRecipients($recipients)
    {
        return $recipients;
    }

    /**
     * Encodes a header as per RFC2047.
     *
     * @param array $input  The header data to encode.
     * @param array $params Extra build parameters.
     *
     * @return array Encoded data
     * @access private
     *
     * @deprecated since version #16192
     */
    private function _EncodeHeaders(array $input, array $params = array())
    {
        return FALSE;
    }

    /**
     * Set the object's end-of-line and define the constant if applicable.
     *
     * @param string $eol End Of Line sequence.
     *
     * @return void
     * @access private
     *
     * @deprecated since version #16192
     */
    private function _SetEOL($eol)
    {
    }

}

?>
