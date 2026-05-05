<?php

/**
 * @addtogroup correction_mail_demande
 * @section modifie_mail Modification du mail (optionnel)
 * Si vous avez coché preview, vous avez le formulaire d'édition du mail qui se présente à vous
 * Les mails sont en dur dans ce script, cependant vous pouvez en éditer le message ou le destinataireavant l'envoi
 * Le message commence toujours par le nom et l'ID de la société concerné et l'email (ou les emails) concernés
 * venant de l'interface correction mail demandes : les mails demandes en erreurs ont plusieurs types (donc) :
 *  - SPAM :
 *    - l'envoi de la demande a démontré que l'annonceur utilise un antispam et que celui ci nous a trié en erreur SPAM.
 *    - "Demande(s) spammée(s)" + Le nom de la société et son statut font l'objet du mail
 *    - Un lien vers l'interface des demandes et leurs ouvertures ou non est délivré
 *    - Un lien qui mémorise l'état des boutons demandes (pro/part/inactif) à ce moment qui les réactivera automatiquement lorsde l'utilisation
 *    - le mail est destiné à l'assoTech de la société concerné
 *    .
 *  - Error Mail :
 *    - l'envoi de la demande a démontré que l'annonceur a donné un email non valide
 *    - "Destinataire invalide" + Le nom de la société et son statut font l'objet du mail
 *    - Un lien vers l'interface des demandes et leurs ouvertures ou non est délivré
 *    - Un lien qui mémorise l'état des boutons demandes (pro/part/inactif) à ce moment qui les réactivera automatiquement lorsde l'utilisation
 *    - le mail est destiné au commercial de la société concerné
 *    .
 *  - Annonceur repond au serveur :
 *    - l'envoi de la demande a démontré que l'annonceur répond à notre serveur et non au visiteur
 *    - "Réponse au serveur" + Le nom de la société et son statut font l'objet du mail
 *    - le mail est destiné au commercial de la société concerné
 *    .
 *  .
 * Tous ces mails ont les logs completes des demandes en piéce jointes.
 */
/**
 * @addtogroup fiche_societe_enregistrement_definitif
 * @section modifie_mail Modification du mail (optionnel)
 *  - affiche le corps du mail pris dans la base access
 *  - fourni des options pour la mise en forme de celui-ci
 * @param $mail : type de mail a envoyer (doublon, crea, incomplet, modif)
 */
//error_reporting(E_ALL);
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/ModifieMail.inc.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/private/statutcom.inc.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FSProperty.php";

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/1999/REC-html401-19991224/strict.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
	<title>Modification du mail</title>
	<script type="text/javascript" src="/restricted/fckeditor/fckeditor.js"></script>
	<script type="text/javascript">
	function verif_champs() {
		if ("" === document.getElementById("destinataire").value || !document.getElementById("destinataire").value || "-1" === document.getElementById("destinataire").value.indexOf('@')) {
			alert("Il faut obligatoirement spécifier l'adresse du destinataire");
			return false;
		} else {
			document.forms["vbform"].submit();
		}
	}
	function initFCKeditor() {
		//var widthfck=document.getElementById('message').offsetWidth;
		var heightfck=document.getElementById('message').offsetHeight;
		oFCKeditor = new FCKeditor('message') ;
        oFCKeditor.CheckBrowser = false; // because js packer remove /*@cc_on!@*/ pattern used to detect MSIE
		oFCKeditor.BasePath	= "/restricted/fckeditor/" ;
		// on taille le FCKeditor à la taille du textarea
		//oFCKeditor.Width=widthfck;
		oFCKeditor.Width='100%';
		oFCKeditor.Height=heightfck;
		//oFCKeditor.Height='100%';
		// une barre d\'outils personnalisée
		oFCKeditor.ToolbarSet = "ToolbarDI" ;
		oFCKeditor.ReplaceTextarea();
	}
	</script>
	<link href="FicheSociete_Style.css" type="text/css" rel="stylesheet" />
</head>
<body onLoad="initFCKeditor();" style="background-color:#F5F5F5; <?php if ("1" !== $voir_mail) { echo "display:none"; } ?>">
        <?php
    if ($mail) {
        ini_set("max_execution_time", "0");
        switch ($src_mail) {
            case "erreur_divers":
                echo '<!--' . $_SERVER['REQUEST_URI'] . '-->' . "\n";
                $dd = array();
                if ($s) {
                    $sqlSoc = "Select AssoCom, StatutCom, ID as sID, PWD From Societe Where ID='" . $s . "' ";
                    $rrr = mysql_load_balanced_query($sqlSoc);
                    if ($rrr && $s) {
                        $dd = mysql_fetch_assoc($rrr);
                    }
                } else {
                    $dd['MailCom'] = $toComm;
                }

                include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/EnvoiMailRedactionType.class.php";
                include_once "/home/dirind/www/" . $SITE_NAME . "/private/statutcom.inc.php";
                $objMail = new EnvoiMailRedactionType($NoteDebug, $StatutCom2Txt);
                $objMail->SetRedactionErreurDivers($dd, array('MAIL' => $contactEmail, 'LANG' => $langEmail), $s);
                list($destinataire, $from, $objet, $corps, $format) = $objMail->GetContenu();
                break;
            case "trad" :
                $format = "HTML";
                $corps = str_replace("§siteweb§", Application::getSiteLabel(), stripslashes($corps));
                $objet = stripslashes($objet);
                break;
            case "FicheSociete" :
                include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/MailIntranet.class.php";
                include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete.js.php";
                include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_Utils.func.php";
                // les infos sociétés destinataire et info abonnement
                $sql = "SELECT Langue,AssoCom,AssoTech FROM Societe WHERE ID = " . (int)$s;
                $res = mysql_load_balanced_query($sql);
                $nbProdAbo = 0;
                $dateFinAbo = "0000-00-00";

                list($lg, $assoCom, $assoTech) = mysql_fetch_array($res);

                //en commentaire pour version en local
                $sql = "SELECT email, " . $lg . " FROM common.SignatureVE WHERE ID='" . $assoTech . "' LIMIT 1";
                $res = mysql_load_balanced_query($sql);
                list($from, $useCurrentLanguage) = mysql_fetch_array($res);
                if ($from) {
                    $from = str_replace("§?web-com?§", make_fin_url("En"), $from);
                }
                //recuperation de l'email du commercial
                $sql_commercial = "SELECT email FROM common.SignatureVE WHERE ID='" . $assoCom . "' LIMIT 1";
                $res_commercial = mysql_load_balanced_query($sql_commercial);
                list($from_commercial) = mysql_fetch_array($res_commercial);
                if ($from_commercial) {
                    $from_commercial = str_replace("§?web-com?§", make_fin_url("En"), $from_commercial);
                }

                $nom_outsourceur = '';
                $remarque_outsourceur = '';
                if ('CommunicationOutsourceur' === $mail) {
                    //use AssoCat for sending email instead of AssoTech
                    //get Cat of the societe
                    // On récupère la catégorie principale définie par l'Outsourceur afin de récupèrer l'assotech associé
                    $sql = "SELECT CatDefSite FROM "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs WHERE RefFiche='" . $s . "'";
                    $res = mysql_load_balanced_query($sql);
                    list($cat) = mysql_fetch_array($res);
                    //get the assoCat(assoTech)
                    $sql = "SELECT AssoTech FROM " . $SITE_ID . ".Cat WHERE ID='" . $cat . "'";
                    $res = mysql_load_balanced_query($sql);
                    list($assoTech) = mysql_fetch_array($res);

                // On recupere dans une variable l'email de l'assotech
                $assotechEmail = $from;

                //en commentaire pour version en local
                    $sql = "SELECT email FROM common.SignatureVE WHERE ID='" . $assoTech . "' LIMIT 1";
                    $res = mysql_load_balanced_query($sql);
                    list($from_outsourceur) = mysql_fetch_array($res);
                    if ($from_outsourceur) {
                        $from_outsourceur = str_replace("§?web-com?§", make_fin_url("En"), $from_outsourceur);
                        $from = $from_outsourceur;
                    }

                    include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/societe.inc.php";
                    $etatSociete = getEtatSociete($s);
                    $tabEtat = explode('_', $etatSociete, 3);
                    if (count($tabEtat) >= 3) {
                        $nom_outsourceur = $tabEtat[2];
                        $sql_outsourceur = "SELECT email FROM common.`SignatureVE`
                                            WHERE ID = '" . $nom_outsourceur . "' LIMIT 1";

                        $res_outsourceur = mysql_load_balanced_query($sql_outsourceur);
                        list($to_outsourceur) = mysql_fetch_array($res_outsourceur);
                        if ($to_outsourceur) {
                            $to_outsourceur = str_replace("§?web-com?§", make_fin_url("En"), $to_outsourceur);
                        }
                    }

                $to_outsourceur = implode(";", [$to_outsourceur, $from_commercial, $assotechEmail]);

                require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/ComparModifStand.class.php";
                    $comp = new ComparModifStand($s, $w, 'stag');
                    $listModifSociete = $comp->getModifSociete($s);
                    $remarque_outsourceur = $listModifSociete->RemarqueSociete;
                }

                //infos sur le mail, l'annonceur et ses factures
                include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/recupMail.inc.php";

                // Par défaut, le mail est envoyé dans la langue de la fiche (cf. #19284)
                $langue_choisie = $lg;

                // Si c'est un mail outsourceur, on envoie le mail en Fr.
                if ('CommunicationOutsourceur' === $mail) {
                    $langue_choisie = 'Fr';
                }

                $tab_mail = getMail($mail, $langue_choisie);
                $tab_infos = getContacts($s);
                $tab_param = getParamMail($langue_choisie);
                $tab_facture = getDateFacture($s);
                $tab_annonceur = getAnnonceur($s);
                // @popmodif OCL 20.07.2007 Les infos sur le contact technique sont renvoyées par la fonction
                // getTechnicalContactInfo() de FSProperty maintenant que tous les contacts sont dans la table
                // Access Annonceurs. L'objet MailIntranet ci-dessous utilise cependant un vieux tableau
                // $tab_annonceurs créé plus haut. On remet les information dans ce
                // tableau pour ne pas perturber le fonctionnement d'autre scripts éventuellement...
                $modifContact = getTechnicalContactInfo($s);
                $tab_annonceur["MrMme4"] = "";
                $tab_annonceur["Prenom4"] = $modifContact['Prenom'];
                $tab_annonceur["Nom4"] = getContactFullName($modifContact);

                if ('CommunicationOutsourceur' === $mail) {
                    $tab_annonceur["Email"] = $to_outsourceur;
                    $tab_infos['contact4'] = 0;
                    $tab_infos['contact5'] = 0;
                    $tab_infos['contact6'] = 0;
                } else {
                    $tab_annonceur["Email"] = $modifContact['Email'];
                }

                $tab_param['NomSociete'] = $tab_infos['NomSociete'];

                $tab_annonceur["TutoieVousvoie"] = $modifContact['TutoieVousvoie'];
                $user = $assoTech;
                unset($modifContact);
                // Création de l'objet mailIntranet.
                $monMail = new MailIntranet($tab_mail["Objet"], $tab_mail["TexteHTM"], $tab_mail["PJ1"], $tab_mail["PJ2"], $tab_mail["PJ3"], $tab_mail["AR"], $tab_mail["SignTech"], $lg, $user, $tab_infos["contact4"], $tab_infos["contact5"], $tab_infos["contact6"], $tab_param, $nbProdAbo, $dateFinAbo, $tab_facture["DateDebAbon"], $tab_facture["DateButoir"], $tab_annonceur);

                // Traitement du message.
                $tab_mail_ok = $monMail->prepareMail();
                $objet = $monMail->getObjet();
                $corps = $monMail->getCorps();
                $destinataire = $monMail->getDestinataire();
                $pj1 = $monMail->getPJ1();
                $pj2 = $monMail->getPJ2();
                $pj3 = $monMail->getPJ3();
                $format = $monMail->getFormat();

                // Récupération des paramètres du template de mail HTML
                $selectTemplateParametersMail = 'SELECT Name, `mail%s-%s` as Value
                                             FROM common.`MessageMailParametres`';
                $selectTemplateParametersMail = sprintf($selectTemplateParametersMail,
                                                        strtoupper(Application::getSiteId()),
                                                        $langue_choisie);
                $resultSelectTemplateParametersMail = mysql_load_balanced_query($selectTemplateParametersMail);

                while ($rowSelectTemplateParametersMail = mysql_fetch_assoc($resultSelectTemplateParametersMail)) {
                    $templateParameters[$rowSelectTemplateParametersMail['Name']] = $rowSelectTemplateParametersMail['Value'];
                }

                // Signature.
                $selectSignatureMail = 'SELECT * FROM common.SignatureVE WHERE ID = \'%s\'';
                $selectSignatureMail = sprintf($selectSignatureMail, $assoTech);
                $resultSelectSignatureMail = mysql_load_balanced_query($selectSignatureMail);
                $rowSelectSignatureMail = mysql_fetch_assoc($resultSelectSignatureMail);

                // Regex.
                $regexMailDatas = '#§(.*)§#U';
                $regexSignUp = '#§-(.*)-§#U';
                $regexMailParameters = '#§\?(.*)\?§#U';

                // #BUG 31957 : On remplace à la main ce paramètre avant la liste venant de "MessageMailParametre".
                // Car le paramètre [web] n'est pas correcte et non maitrisable en base.
                $corps = str_replace('§?web?§', make_fin_url($langue_choisie), $corps);
                $corps = replaceTag($regexMailDatas, $rowSelectSignatureMail, $corps);
                $corps = replaceTag($regexSignUp, $rowSelectSignatureMail, $corps);
                $corps = replaceTag($regexMailParameters, $rowSelectSignatureMail, $corps);
                $corps = replaceTag($regexMailParameters, $templateParameters, $corps);
                $corps = str_replace('§-ID-§', $assoTech, $corps);

                // Ne pas afficher le numéro de fax ou de telephone si non renseigné.
                if ($rowSelectSignatureMail['Fax'] === null) {
                    $regexFax = '#\<!-- DEBUT EMPTY-FAX --\>(.*)\<!-- FIN EMPTY-FAX --\>#';
                    $corps = preg_replace($regexFax, '', $corps);
                }

                if ($rowSelectSignatureMail['AutreTel'] === null) {
                    $regexTel = '#\<!-- DEBUT EMPTY-TEL --\>(.*)\<!-- FIN EMPTY-TEL --\>#';
                    $corps = preg_replace($regexTel, '', $corps);
                }

                // Remplace §SignatureDetailHTM§ par la signature du commercial associé à la fiche.
                $signature = recup_signature($assoTech);
                $corps = preg_replace("/§SignatureDetailHTM§/", $signature, $corps);

                // Remplace §signatureMDI§ (MDI Marque, Doublons supprimées, Interface 1) par le texte correspondant.
                $signatureMDI = '';
                if ($signatures) {
                    foreach ($signatures as $signMDI) {
                        $signatureMDI .= Translate($signaturesMDI[$signMDI], $langue_choisie);
                    }
                }

                if ($signaturesEnBDD) {
                    foreach ($signaturesEnBDD as $signBDD) {
                        $sql = "SELECT `TexteHTM-$langue_choisie` as txt FROM common.MessageMail WHERE Nom = '$signBDD'";
                        $res = mysql_load_balanced_query($sql);
                        if ($res) {
                            $lig = mysql_fetch_assoc($res);
                            $signatureMDI .= '<br/><br/>' . $lig['txt'];
                        }
                    }
                }

                $corps = preg_replace("/§signatureMDI§/", $signatureMDI, $corps);

                // Remplace §modifications§ (des signatures Marque, Doublons supprimées, Interface 1)par le texte correspondant.
                $modification = '';
                if ($mod) {
                    if (count($mod) > 0) {
                        $modification .= Translate($modifications["debut"], $langue_choisie);
                    }

                    foreach ($mod as $modif) {
                        // Traite le cas des ajout et suppression produit (insère le nombre de produit ajouté ou supprimés dans la chaine).
                        if ("Xprod" === substr($modif, 0, 5)) {
                            $nbXprod = substr($modif, 9);
                            $modif = substr($modif, 0, 8);
                            $tmp = Translate($modifications[$modif], $langue_choisie);
                            $tmp = preg_replace("/§XnbProd§/", $nbXprod, $tmp);
                            $modification .= $tmp;
                        } else {
                            $modification .= Translate($modifications[$modif], $langue_choisie);
                        }
                    }
                    if (count($mod) > 0) {
                        $modification .= "<br>\n";
                    }
                }
                if (is_array($signatures) && in_array('propoMod', $signatures)) {
                    $modification .= $tab_param['TecosModifProp'] . "<br>\n";
                }
                $corps = preg_replace("/§modifications§/", $modification, $corps);
                //remplace les §!RefFiche!§ par $s
                $corps = preg_replace("/§!RefFiche!§/", $s, $corps);
                //remplace le §?SiteName?§ ajouté pour la signature sur les problèmes photos (cf §signatureMDI§ plus haut)
                $corps = preg_replace("/§\?SiteName\?§/", $SITE_LABEL, $corps);
                //remplace le §?ParaImage?§ ajouté pour la signature sur les problèmes photos (cf §signatureMDI§ plus haut)
                $corps = preg_replace("/§\?ParaImage\?§/", 'images_' . $SITE_ID, $corps);
                //remplace tous les mots-clefs entourés comme ci apres:  §?motClef?§  par l'enregistrement correcpondant dans la
                //table MessageMailParametre
                $corps = remplaceMotClefMessageMailParametres($corps, $langue_choisie);
                if ($mail === 'CommunicationOutsourceur' && $voir_mail === '1') {
                    $corps = str_replace("§?OutSourceur?§", $nom_outsourceur, $corps);
                }

                $corps = stripslashes($corps);
                $objet = stripslashes($objet);
                break;
        }
        $corps = str_replace(array('<font face="Arial" size="2">', '</font>'), '', $corps);
        $droitChk = $_GET['droitChk'];
        ?>
        <div id="conteneur">
            <?=$bufferNavigation;?>
            <div id="page">
                <form enctype="multipart/form-data" action="FicheSociete_EnvoiMail.php?droitChk=<?=$droitChk;?>" name="vbform" id="vbform" method="post">
                    <?=$bufferHidden;?>
                    <div id="titreForm"><b>Modification du mail</b></div>
                    <div id="corpForm">
                        <fieldset id="identifiant">
                            <?=$buffer_p_alert?></p>
                            <legend>Coordonnées</legend>
                            <table>
                                <tr>
                                    <td><label for="destinataire" title="Adresse du destinataire" >* Pour :</label></td>
                                    <td><input name="destinataire" title="Adresse du destinataire" class="oblig" id="destinataire" size="50" maxlength="255" value="<?=$destinataire;?>" type="text" /></td>
                                </tr>
                                <tr>
                                    <td><label for="from" title="Expéditeur" >De :</label></td>
                                    <td><input name="from" title="Expéditeur" id="from" size="50" maxlength="255" value="<?=$from?>" type="text" /></td>
                                </tr>
                            </table>
                        </fieldset>
                        <br />
                        <em>* Champs obligatoires</em>
                        <br />
                        <fieldset>
                            <legend>Texte du mail</legend>
								<p>
									<label for="objet" title="Objet du mail" >Objet :</label>
									<input name="objet" title="Objet du mail" id="objet" size="70" maxlength="255" value="<?php echo htmlentities($objet, ENT_COMPAT, PROJECT_CHARSET);?>" type="text" />
								</p>
                            <p>
                                <textarea id="message" name="message" cols="150" rows="45" <?php
                                if ("trad" === $src_mail) {
                                	echo 'style="height:440px"';
                                }?>>
                                    <?=$corps;?>
                                </textarea>
                            </p>
                        </fieldset>
                        <br />
                    </div>
                    <div id="piedForm" align="center">
                        <input value="Envoyer" name="Envoyer" type="button" onClick="verif_champs()">
                    </div>
                    <input type="hidden" name="s" value="<?=$s?>">
                    <input type="hidden" name="w" value="<?=$w?>">
                    <input type="hidden" name="type_mail" value="<?=$mail?>">
                    <input type="hidden" name="assoCom" value="<?=$assoCom?>">
                    <input type="hidden" name="majDate" value="<?=$majDate?>">
                    <input type="hidden" name="MAJ2010" value="<?=$MAJ2010?>">
                    <input type="hidden" name="from_page" value="<?=$from_page?>">
                    <input type="hidden" name="src_mail" value="<?=$src_mail?>">
                    <input type="hidden" name="assoTech" value="<?=$assoTech?>">
                    <input type="hidden" name="format_mail" value="<?=$format?>">
                    <input type="hidden" name="envoyer_mail" value="<?=$envoyer_mail?>">
                    <input type="hidden" name="aspiration_idp" value="<?=$aspiration_idp?>">
                    <input type="hidden" name="info_supp_mail" value="<?=$info_supp_mail?>">
                    <input type="hidden" name="from_commercial" value="<?=$from_commercial?>">
                    <?php if ($iddems) { ?>
                        <input type="hidden" name="iddems" value="<?=join(",", $iddems)?>">
                    <?php }
                        if ($suppContact) { ?>
                        <input type="hidden" name="suppContact" value="<?=$suppContact?>">
                    <?php }
                        if ($assoDems) { ?>
                        <input type="hidden" name="requestIDs" value="<?=$assoDems?>">
                    <?php }
                        if ($TypErr) { ?>
                        <input type="hidden" name="typeErreur" value="<?=$TypErr?>">
                    <?php }
                        if ($errDivers) { ?>
                        <input type="hidden" name="errDivers" value="<?=$errDivers?>">
                    <?php }	?>
                </form>
            </div>
        </div>
<?php
	if ('1' !== $voir_mail) {
?>
		<script type="text/javascript">
            verif_champs();
		</script>
<?php
	}
} else { //aucun mail n'a été choisi pour l'envoi... on fait l'enregistrement directement
?>
    <script type="text/javascript">
        document.location.href = "FicheSociete_ValideFSCache.php?s=<?=$s?>&amp;w=<?=$w?>&amp;droit=on&amp;action=2&amp;aspiration_idp=<?=$aspiration_idp?>&amp;MAJ2010=<?=$MAJ2010?>";
    </script>
<?php
}
$NoteDebug->Affiche();
?>
	</body>
</html>
<?php
/**
 * Remplace un tag dans une chaine par sa valeur.
 * @param string $regex
 * @param array  $datas
 * @param string $content
 * @return string
 */
function replaceTag($regex, $datas, $content) {

    if(preg_match_all($regex, $content, $matches))
    {
        foreach ($matches[0] as $key => $match) {
            if(key_exists($matches[1][$key], $datas)) {
                $content = str_replace($match, $datas[$matches[1][$key]], $content);
            }
        }
    }
    return $content;
}
?>
