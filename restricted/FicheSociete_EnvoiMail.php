<?php
/**
 * @addtogroup correction_mail_demande
 * @section envoi_mail L'envoi du mail
 * Pour gérer les envois de mails nécessitant des entrées en base de l'action
 *  - précise un from au nom du responsable teckos si le from est vide ( vincent.gerard si NE , sinon christophe.campuzan )
 *  - Défini les detinataires des copies
 *  - Met à jour les synchro access correspondants au type de mail
 *  - Plusieurs type de mails :
 *    - ErreurSpam	:
 *      - venant de l'interface correction mail
 *      - insert une ligne de synchro access dans `Action co` au titre "SOCIETE EN ERREUR MAIL" au nom de l'assoTech
 *      - place les logs des demandes en erreur en piéce jointes
 *      - destiné au teckos
 *      .
 *    - RenvoiDemande :
 *      - venant de l'interface correction mail
 *      - fait un renvoi (2°chance avant ErreurMail) des demandes ( une à une et en recréant les mails multi-Demandes)
 *      - mets les mailerror_demande.status=2
 *      - En environnement de developpement, le To: est forcé à un testeur (actu : thomas.faure@popfactory.fr)
 *      .
 * 	  - ErreurMail :
 *      - venant de l'interface correction mail
 *      - insert une ligne de synchro access dans `Action co` au titre "ERREUR MAIL DEMANDE (SPAM)" au nom de l'assoCom
 *      - place les logs en piéce jointes
 *      - destiné au commercial
 *      .
 *    - ReponServer :
 *      - venant de l'interface correction mail
 *      - insert une ligne de synchro access dans `Action co` au titre "ANNONCEUR REPOND AU SERVEUR" au nom de l'assoCom
 *      - place les logs en piéce jointes
 *      - destiné au commercial
 *      .
 *    .
 *  .
 */
/**
 * @addtogroup fiche_societe_enregistrement_definitif
 * @section envoi_mail L'envoi du mail
 *  - précise un from au nom du responsable teckos si le from est vide ( vincent.gerard si NE , sinon christophe.campuzan )
 *  - Défini les detinataires des copies
 *  - venant d'une demande d'enregistrement définitif de la fiche société (dans le cas ED+Mail)
 *  - met à jour la date de dérniére modification
 *  - pouvant basculer directement sur l'enregistrement définitif
 */
include_once "/home/dirind/www/" . Application::getSiteName() . "/scripts/utils.fun.php";
include_once "/home/dirind/www/" . Application::getSiteName() . "/restricted/EnvoiMail.class.php";
include_once "/home/dirind/www/" . Application::getSiteName() . "/private/statutcom.func.php";
include_once '/home/dirind/www/' . Application::getSiteName() . '/scripts/traitement_global/logActionAnnonceurs.inc.php';
include_once "/home/dirind/www/" . Application::getSiteName() . "/restricted/lib/PHPExec.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/lib/PHPExec.class.php";

$NoteDebug->DeplieTab($_GET, "GET");
$NoteDebug->DeplieTab($_POST, "post", !count($_POST));
$_TEST_ = ($CONTEXT == "DEV");
$lenLogSVG = 5000;

$objMail = new EnvoiMail("\n", $NoteDebug, $s);
if ($src_mail == "trad") {
    $message = nl2br($message);
}
$message = stripslashes($message);
$objMail->SetFrom($from);
$objMail->SetTo($destinataire);
$objMail->SetReplyTo($from);
$objMail->SetSubject($objet);
$objMail->SetFormat($format_mail);
$objMail->SetHTMLBody($message);
$objMail->Html2Txt = true;
// Si il y a bien un from on le rajoute en Bcc sauf si la source mail est erreur_divers
// ou que le type d'erreur est renvoi_demande
// @popmodif PBL 17/03/2009 #3502 Désormais on met en bcc l'envoyeur pour les emails aux outsourceurs
if (!isset($typeErreur)) {
    $typeErreur = 'no error';
}
if ($from && $src_mail != 'erreur_divers' && $typeErreur != "RenvoiDemande") {
    $objMail->AddBcc($from);
}
?>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
        <title>Envoi d'un mail mis en forme</title>
        <style type="text/css">
            body,
            table,
            span,
            div {
                margin: 0px;
                padding: 0px;
                font-family: Verdana, Arial, Helvetica, sans-serif;
            }

            body {
                background-color: <?php echo $SITE_BGCOLOR; ?>;
            }

            input {
                font-size: 11px;
            }

            select {
                font-size: 11px;
            }

            #title {
                text-align: center;
                padding: 8px;
                background-color: <?php echo $SITE_FGCOLOR; ?>;
                font-weight: bold;
                font-size: 12px;
                color: #E8E8E8;
            }

            #title a,
            #title a:visited {
                font-weight: 100;
                font-size: 12px;
                color: #E8E8E8;
                text-decoration: none;
            }

            #title a:hover {
                color: <?php echo $SITE_BGCOLOR; ?>;
            }

            #contenu {}

            #contenu caption {
                background-color:<?= $SITE_FGCOLOR; ?>;
                color:#343434;
                font-size:12px;
                letter_spacing:1px;
                font-weight:bold;
            }

            #contenu th {
                padding: 4px 2px 4px 2px;
                border-top-width: 2px;
                background-color: #DFDFDF;
                border: 1px solid <?php echo $SITE_FGCOLOR; ?>;
                font-size: 12px;
                color: #535353;
                text-transform: capitalize;
            }

            #contenu td {
                padding: 4px;
                border: 1px solid <?php echo $SITE_FGCOLOR; ?>;
                text-align:center;
                font-size: 11px;
            }
        </style>
    </head>
    <body>
        <?php
        echo $NoteDebug->Calque();

        if ($from == "" && !$_TEST_) {
            $fromVide = "fichesociete_errorfrom_" . Application::getSiteId() . "@" . make_fin_url();
            $objMail->AddBcc($fromVide);
        }

/////////////////////////
// particularités header (copies ou doublons) et format mail
// Dans certains cas, on préfère envoyer une exemplaire complet
// du message (doublon) plutôt qu'une copie cachées (pour pouvoir
// filtrer sur l'adresse from à la réception et modifier le sujet le cas échéant).
        $supp_mail = null;
        $copy_mail = null;
        $copy_sujet = null;
        switch ($src_mail) {
            case "trad" :
                $supp_mail = "trad-" . Application::getSiteId() . "@" . make_fin_url();
                break;
            case 'erreur_divers' :
                $supp_mail = "admin-mail.error@directindustry.com";
                $supp_mail.= ", technical@" . make_fin_url();
                break;
        }

        if ($type_mail != 'CommunicationOutsourceur' && !$_TEST_ && NULL !== $supp_mail) {
            $objMail->AddBcc($supp_mail);
        }

        if ($from_commercial && $type_mail != 'CommunicationOutsourceur' && !$_TEST_) {
            $objMail->AddBcc($from_commercial);
        }

        //Ajout du commercial en CC uniquement pour les mails de type "modif"
        if ($type_mail == 'modif') {
            $sql_commercial = "SELECT email FROM common.SignatureVE WHERE ID='" . $assoCom . "' LIMIT 1";
            $res_commercial = mysql_load_balanced_query($sql_commercial);
            list($from_commercial) = mysql_fetch_array($res_commercial);
            $from_commercial = str_replace("§?web-com?§", make_fin_url("En"), $from_commercial);
            $objMail->AddCc($from_commercial);
        } 



// on affiche une console des événements
        echo ('<br/><center><br/><div style="background-color:#EFEFEF;color:#545454;padding:6px;font-size:11px;text-align:left;width:80%;">');
//Send only one mail
if ($src_mail == "erreur_divers") {
    $sql = "
Select log , DATE_FORMAT( Date, '%Y-%m-%d')
From mailerror_divers
Where ID = " . $errDivers . "
Order By Date ASC
";
    $Dems = mysql_load_balanced_query($sql);
    while ($Dems && list( $log, $dateDem) = mysql_fetch_array($Dems)) {
        $PJ = array();
        $PJ['type'] = "message/rfc822";
        $PJ['name'] = "log_" . $s . "_" . $dateDem . ".eml";
        $PJ['data'] = urldecode($log);
        $NoteDebug->DeplieTab($PJ, " Pièces jointes ");
        $objMail->AddPieceJointe($PJ, "", true, '7 bit');

    }
}
$NoteDebug->DirectActif(1);
$retour_mail = $objMail->DoMailingMail($_TEST_);
$NoteDebug->DirectActif(0);
if (!empty($copy_mail)) {
    $objMail->SetTo($copy_mail);
    $objMail->_headers['Bcc'] = false;
    if (!is_null($copy_sujet)) {
        $objMail->SetSubject($copy_sujet);
    }
    $objMail->DoMailingMail($_TEST_);
}

/////////////////
// ENVOI REUSSI ==> Traitement et Action CO  +   REDIRECTION ou FERMETURE
if ($retour_mail) {
    // action a faire selon le mail
    switch ($src_mail) {
        case "FicheSociete" :
            //ajoute une ligne dans Action Co pour dire que le mail a été envoyé
            include_once "/home/dirind/www/" . Application::getSiteName() . "/restricted/FSProperty.php";
            if ($_POST['type_mail'] == "CommunicationOutsourceur") {
                insertActionCoOutsourcerMailSent($_POST['s'],
                                                 $_POST['assoTech'],
                                                 $_POST['message']);
            }
            $NoteDebug->Comment(" AssoTech = " . $assoTech . " " . " AssoCom = " . $assoCom);

            $depassement = 0;
            //ecrit une ligne dans action pour notifier l'envoi d'un mail dans le cas Doublon ou incomplet uniquement
            //ligne à +7jours et au non du technicien
            if ($type_mail == "Doublons" || $type_mail == "incomplet") {
                $commentaire = $assoTech . " le " . date("d/m/Y") . " : envoi email " . $type_mail;
                $commentaire .= " ... modif client en attente";
                $date_courante = date("Y-m-d",
                                      mktime(date("H"), date("i"),
                                                             date("s"),
                                                                  date("m"),
                                                                       date("d") + 7,
                                                                            date("Y")));
                if ((Application::getSiteId() == "di" && $s == '36706') || (Application::getSiteId() == "ne" && $s == '25881') || (Application::getSiteId() == "ae" && $s == '48441') || (Application::getSiteId() == "me" && $s == '40041')) {
                    $assoTech.= " - TEST " . date("H:i:s");
                }
                $sql = "
            Insert into "  . Application::getContextBean()->getPrefixDatabaseData() . ".`Action co`
            (DateActionCo, Comentaires, RefFiche , IdentifCom)
            VALUES
            ( '" . $date_courante . "' , '" . addslashes($commentaire) . "' , '" . $s . "' , '" . addslashes($assoTech) . "' )
        ";
                $r = mysql_load_balanced_query($sql);
            }
            flush();
            $droitChk = $_GET['droitChk'];


            $detail = "Mail envoyé de type : ";
            $typeMail = "";
            switch ($type_mail) {
                case "Doublons" :
                    $typeMail = "MAIL_DOUBLE";
                    $detail .= "doublon";
                    break;
                case "incomplet" :
                    $typeMail = "MAIL_INCOMPLETE";
                    $detail .= "incomplet";
                    break;
                case "modif" :
                    $typeMail = "MAIL_MODIFICATION_EXT";
                    $detail .= "modification externe";
                    break;
                case "MODIFinterne" :
                    $typeMail = "MAIL_MODIFICATION_INT";
                    $detail .= "modification interne";
                    break;
                case "CommunicationOutsourceur" :
                    $typeMail = "MAIL_OUTSOURCEUR";
                    $detail .= "Mail OutSourceur";
                    break;
                default :
                case "aucun" :
                    $typeMail = "MAIL_NONE";
                    $detail .= "sans format";
                    break;
            }
            $detail .= " - par " . Application::getCookieValue('VE_USER') . " de ". $_POST['from']." à " . $_POST['destinataire'] . " le " . date("d/m/Y");;
            logAction($_POST['s'], 'INTERNE', $typeMail, 0, 'MAIL', $detail, Application::getLanguage());

            echo '
    <script language="javascript" type="text/javascript">';
            //si mail crea ou modif => enregistrement definitif lancé automatiquement
            if (($type_mail == "crea") || ($type_mail == "modif") || ($type_mail == "MODIFinterne") || $type_mail == "CommunicationOutsourceur") {
                if ($envoyer_mail == 1) {
                    echo '
                document.location.href = "FicheSociete.php?s=' . $s . '&w=' . $w . '&droit=on";';
                } else {
                    if ($droitChk == 1) {
                        echo '
                document.location.href = "FicheSociete_ValideFSCache.php?s=' . $s . '&w=' . $w . '&droit=on&action=2&aspiration_idp=' . $aspiration_idp . '&majDate=' . $majDate . '&from_page=' . $from_page . '&MAJ2010=' . $MAJ2010 . '&droitChk=1";';
                    } else {
                        echo '
                document.location.href = "FicheSociete_ValideFSCache.php?s=' . $s . '&w=' . $w . '&droit=on&action=2&aspiration_idp=' . $aspiration_idp . '&majDate=' . $majDate . '&from_page=' . $from_page . '&MAJ2010=' . $MAJ2010 . '";';
                    }
                }
            } else { //ex: doublon (etc. ?)
                echo '
            window.opener = self;
            self.close();';
            }
            echo '
    </script>';
            break;
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        case "trad" :
            $decoupe = preg_split("/§§/", $info_supp_mail);
            $liste_id = $decoupe[0];
            $traducteur = $decoupe[1];
            //on met a jour la date d'envoi du mail
            $sql_date = "UPDATE LotTraduction SET DateMail = NOW(), Traducteur = '" . $traducteur . "' WHERE ID IN (" . preg_replace("/[A-Z]{2}\-/",
                                                                                                                                     "",
                                                                                                                                     $liste_id) . ")";
            $res_date = mysql_load_balanced_cache_query($sql_date);
            flush();
            sleep(2);
            ?>
            <script language="javascript">
                window.opener.document.location.reload();
            </script>
            <?php
            break;
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        case 'erreur_divers':
            $sql = "
        SELECT
            Log
        FROM
            mailerror_divers
        WHERE
            ID='" . $errDivers . "' ";
            $rr = mysql_load_balanced_query($sql);
            if ($rr === false) {
                throw new Exception("Mysql error: " . mysql_error() . " - erreur_divers SELECT mailerror_divers: " . $sql);
            }
            list( $logCplt ) = mysql_fetch_array($rr);
            $sql = "
        UPDATE
            mailerror_divers
        SET
            status='FAIT',
            Log='" . addslashes(mb_substr($logCplt, 0, $lenLogSVG, PROJECT_CHARSET)) . "'
        WHERE
             ID='" . $errDivers . "' ";
            $rrr = mysql_load_balanced_query($sql);
            if ($rrr === false) {
                throw new Exception("Mysql error: " . mysql_error() . " - erreur_divers UPDATE mailerror_divers: " . $sql);
            }
            if ($rrr) {
                ?>
                <script type="text/javascript" language="javascript">
                    window.opener.suppr_ligne(<?= $errDivers ?>);
                    window.open('', '_parent', ''); //pour compatibilité IE7
                    window.close();
                </script>
    <?php
            }
    break;
    } // fin switch src_mail
} else {
    $refFiche = strtoupper(Application::getSiteId()) . $s;
    echo "Une erreur est survenue lors de l'envoi du mail ! Contactez le support technique (fiche : $refFiche)!" ;
}
echo "</div></center>\n";
$NoteDebug->Affiche();
?>
    </body>
</html>
