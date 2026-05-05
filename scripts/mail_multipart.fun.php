<?php
include Application::getPathBeginning() . "/scripts/utils.fun.php";
include_once Application::getPathBeginning() . "/private/statutcom.func.php";

$mail_html_header = "<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.0 Transitional//EN\">\n<html>\n<head><title>".Application::getSiteLabel()."</title>\n<meta http-equiv=\"Content-Type\" content=\"text/html; charset=" . PROJECT_CHARSET . "\">\n</head>\n<body>";
$mail_html_footer = "</body></html>";

/**
 * Faire un envoi de mail
 * - Format HTML, HTM, XHTML, TXT ou HTMLTXT
 * - Définition des Piéces Jointes par défaut
 *
 * Mode test en ligne : TFE le 23/04/2007, les mails de technical et de pop utilise la class EnvoiMail
 *
 * @param string $to : email destinataire
 * @param string $sujet : objet du mail
 * @param string $html : corps de mail format HTML
 * @param string $txt : corps du mail format TXT
 * @param string $moreheader : entete du mail (From: ...\nReply-To: ...\nContent-Description: ...\n)
 * @param [option defaut=HTML] string $format : HTML, HTM, XHTML, TXT ou HTMLTXT ou TEXT
 * @param [option defaut=false] array $pjs : [] => nom_fichier , mime
 * @param [option defaut=false]string $pjs_basedir : repertoire (local) d'accés
 * @param boolean $cid permet de définir les cid dans le cas de l'envoi du bilan mensuel
 * @param $idSoc ???
 * @param $bypassCanSendMail ??
 * @param string $specifiedSmtpServer Permet de spécifier, le cas échéant, un serveur de mail particulier
 *                                    (en lieu et place du réglage de la machine hôte) pour l'envoi du mail.
 * 	                                  FALSE si pas de configuration spécifique (se bsae sur la fonction #mail()), sinon
 *                                    un tableau associatif des paramètres SMTP tels que défnis dans la documentation
 *                                    PEAR Mail_Mime {@link http://pear.php.net/manual/en/package.mail.mail.factory.php}
 * @param boolean $eraseLowerAndSpace = Conserver les espaces et majuscules dans le champ from
 *
 * @return booleen : envoi reussi ou false
 */
function mail_htmltxt($to, $sujet, $html, $txt, $moreheader="", $format="HTML", $pjs="", $pjs_basedir="",$cid=false, $idSoc=false, $bypassCanSendMail=false, $specifiedSmtpServer=FALSE, $eraseLowerAndSpace=true){
	global $CONTEXT, $SITE_ID, $NoteDebug, $_TEST_;
	//filtre sur le statutCom
	if( !$bypassCanSendMail && $idSoc && !Permissions::getPermission('CAN_SEND_MAIL', getIdStatut($idSoc))){
		//echo "Société dégradée, le mail n'est pas envoyé\n";
		return false;
	}
	include_once  Application::getPathBeginning() . "/restricted/EnvoiMail.class.php";
	$ctrlf="\n";
	$objMail = new EnvoiMail( $ctrlf, $NoteDebug);
	if($objMail->SetTo($to)){
		if($objMail->SetFormat( $format )) {
			// on récupère le From à partir du header
			$from = NULL;
			$headers = explode("\n",$moreheader);
			for($i=0;$i<count($headers);$i++){
				$headers[$i] = trim($headers[$i]);
				if(preg_match("/From:(.*)/",$headers[$i],$token)){
					$from = trim($token[1]);
					$objMail->SetFrom( $from, $eraseLowerAndSpace );
				}
				if(preg_match("/Reply-To:(.*)/",$headers[$i],$token)){
					$reply = trim($token[1]);
					$objMail->SetReplyTo( $reply );
				}
				if(preg_match("/Content-Description:(.*)/",$headers[$i],$token)){
					$desc = trim($token[1]);
					$objMail->SetContentDescription( $desc );
				}
				if(preg_match("/References:(.*)/",$headers[$i],$token)){
					$ref = trim($token[1]);
					$objMail->SetReferences( $ref );
				}
				if(preg_match("/InfosTestsUnitaires:(.*)/",$headers[$i],$token)){
					$ref = trim($token[1]);
					$objMail->SetInfosTestsUnitaires( $ref );
				}
				if(preg_match("/Return-Path:(.*)/",$headers[$i],$token)){
					$path = trim($token[1]);
					$objMail->SetReturnPath( $path );
				}
				if(preg_match("/Bcc:(.*)/",$headers[$i],$token)){
				    $bcc = trim($token[1]);
				    $objMail->AddBcc($bcc);
				}
				if(preg_match("/Cc:(.*)/",$headers[$i],$token)){
				    $cc = trim($token[1]);
				    $objMail->AddCc($cc);
				}
			}

            // Si le from n'a pas été renseigné, on en déduit que c'est mail technique.
            // On force l'emetteur à dev-error-prod@virtual-expo.com.
            if (NULL === $from) {
                $objMail->SetFrom('dev-error-prod@virtual-expo.com');
            }

			$objMail->SetSubject($sujet);

			// On cree le txt s'il n'existe pas, à partir de la version html
			if($objMail->GetFormat() == "TXT"){
				if($txt){
				    if($NoteDebug){
				        $NoteDebug->Comment( "Definition SetTXTBody ".$txt);
				    }
					$objMail->SetTXTBody( $txt );
				}
				elseif($html){
					$objMail->SetHTMLBody( $html );
					$objMail->Html2Txt = true;
				}
			}
			else {
				if($html){
					if($NoteDebug){
					    $NoteDebug->Comment( "Definition SetHTMLBody ".$html);
					}
					$objMail->SetHTMLBody( $html );
				}
				elseif($txt){
					$objMail->SetTXTBody( $txt );
					$objMail->Txt2Html = true;
				}
			}
			// Gestion des pjs
			if( $pjs && is_array($pjs) ) {
				if($cid) {
					$objMail->SetCid(true);
				}
				$objMail->AddPiecesJointes($pjs , $pjs_basedir );
			}

			// [SLA, le 19/07/201]
			// CHangemente de la variable 'SMTP' dans le PHP.ini inutile.
			// On transfert au composant de mail les infos SMTP, et on modifie le comportement
			$r = $objMail->DoMailingMail(FALSE, $specifiedSmtpServer);
			return $r;
		}
		else{
		    if($NoteDebug){
		        $NoteDebug->Comment('Le format de mail de mail est érroné : '.$objMail->GetFormat());
		    }
		}
	}
	else{
	    if($NoteDebug){
	        $NoteDebug->Comment('L\'adresse du destinataire du mail est érronée : '.$objMail->GetTo());
	    }
	}

	if($NoteDebug){
	    $NoteDebug->Comment('Erreur d\'envoi de mail');
	}

	return false;
}

?>
