<?php
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/EnvoiMail.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/scripts/utils.fun.php";

/**
 * Class : EnvoiMailRedactionType extends EnvoiMail
 *  Type de rédactions concernées :
 *  - ErreurDemande (ReponServer, Spam, ErrorMail)
 *  - Renvoi de demande(s)
 *  .
 *
 * @name /restricted/EnvoiMailRedactionType.class.php
 */
class EnvoiMailRedactionType extends EnvoiMail
{

    var $Stat2Txt = FALSE;

    var $affichInfo = FALSE;

    /**
     * Constructeur des Redaction type, héritant de la classe EnvoiMail
     *
     * @param pointer sur l'outil de Debug $Debug
     * @param pointer(conseillé) sur la traduction littéraire du StatutCom $Stat2Txt
     * @param [option] booleen $infoRedaction (en cas d'envoi affiche l'étape rédaction )
     * @return EnvoiMailRedactionType
     */
    public function EnvoiMailRedactionType(&$Debug, &$Stat2Txt, $infoRedaction = FALSE)
    {
        $this->EnvoiMail($Debug);
        $this->Stat2Txt = $Stat2Txt;
        $this->affichInfo = $infoRedaction;
        $this->Debug = $Debug;
    }

    /**
     * Avec l'ID de la table SignatureVE
     * Retourne un tableau avec l'email utilisable et le lien en mailto
     *
     * @param string $asso nom de l'AssoCom ou de l'AssoTech
     * @return array( email , BaliseMailTo )
     */
    public function GetMailAsso($asso)
    {
        $qqq = "select email from common.SignatureVE where ID='" . $asso . "' limit 1";
        $rrr = mysql_load_balanced_query($qqq);
        if ($rrr && $ddd = mysql_fetch_assoc($rrr)) {
            $email = str_replace("§?web-com?§", make_fin_url("En"),
                                                             $ddd["email"]);
            $mailto = '<a href="mailto:' . $email . '">' . $email . '</a>';
        }
        return array($email, $mailto);
    }

    /**
     * Redige un mail pour AssoComm en cas de Reponse au Serveur de son Annonceur
     *
     * @param array sql $dd jointure Societe, Demande, mailerror_demande
     * @param array $destinataire LANG=> , MAIL=>...@...
     * @param [option] int $idSociete
     */
    public function SetRedactionErreurDivers($dd, $contact, $idSociete = FALSE)
    {
        if ($idSociete) {
            list( $mailAssoCom, $emailAssoCom ) = $this->GetMailAsso($dd['AssoCom']);
            $referenceSoc = "Ref " . $dd['sID'] . "-" . mb_substr($this->Stat2Txt[$dd['StatutCom']],
                                                               0, 1, PROJECT_CHARSET);
        } else {
            $mailAssoCom = $dd['MailCom'];
            $emailAssoCom = '<a href="mailto:' . $mailAssoCom . '">' . $mailAssoCom . '</a>';
            $referenceSoc = '----' . "\n";
        }
        $lgContact = $contact['LANG'];
        if (!$lgContact) {
            $lgContact = $dd['Langue'];
        }
        // les replace dans le translate
        $mailtodemande = '<a href="mailto:request@' . make_fin_url("En") . '">request@' . make_fin_url("En") . '</a>';
        if (!$this->to) {
            $this->SetTo($contact['MAIL']);
        }
        $this->SetFrom($mailAssoCom);
        $this->SetSubject(Translate(1139, $lgContact));
        $corps = Translate(1140, $lgContact);
        $corps = str_replace("%%mailtodemande%%", $mailtodemande, $corps);
        $corps = str_replace("%%liensDemandes%%", $liensDemandes, $corps);
        $corps = str_replace("%%referenceSoc%%", $referenceSoc, $corps);
        $corps = str_replace("%%emailAssoCom%%", $emailAssoCom, $corps);
        $corps = str_replace("\n", "<br>", $corps);
        $this->SetHTMLBody($corps);
        $this->SetFormat("HTML");
    }

}

?>
