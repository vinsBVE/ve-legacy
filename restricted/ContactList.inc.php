<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FSProperty.php");
define('BCC_TEST',"$SITE_NAME-di@pop-development.fr");
/**
 * Prévenir le contact secondaire qu'il a été inséré ou modifier.
 * @param array $info les infos sur le contact
 *
 * ticket 1786 envoyer au contact principal via la fonction getDefaultContactInfo() de /restricted/FSProperty.php
 */
function alertContactOnModif($info) {
    GLOBAL $SITE_ID,$CONTEXT;
    $defaultContactInfo = getDefaultContactInfo($info['RefFiche']);
    $l = $info['LangueContact'];
    $message = Translate(1202,$l);
    $from_adr = "request@".make_fin_url();
    $Destinatairepardefaut = $defaultContactInfo['MrMme']." ".$defaultContactInfo['Prenom']." ".$defaultContactInfo['Nom'];
    $query = "
        SELECT DISTINCT AssoContactPays.ID, C_$l, RefPays
        FROM common.Country, AssoContactPays
        WHERE Country.ID=RefPays AND RefContact = ".$info['IDContact']." ORDER BY C_$l asc";
    //Requete Pays contact
    $resultPaysContact = mysql_load_balanced_query($query);
    $ListePays = "";$sep = "";
    while(list($IDAssoCP,$PaysContact,$RefPays) = mysql_fetch_array($resultPaysContact)){
        $ListePays.= $sep.$PaysContact;
        $sep = ", ";
    }
    $sql_email = "	SELECT SignatureVE.email, SignatureVE.SignatureDetailHTM
                    FROM common.SignatureVE
                    INNER JOIN Societe ON Societe.AssoCom = SignatureVE.ID
                    WHERE Societe.ID='".$info['RefFiche']."'";
    $res_email = mysql_load_balanced_query($sql_email);
    if( $res_email ) {
        list($email_commercial, $signature_commercial) = mysql_fetch_array($res_email);
    }
    if( !$email_commercial) {
        $email_commercial = "info@".make_fin_url("En");
    }else {
        $email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$email_commercial);
    }
    $signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$signature_commercial);
    $signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
    $signature_commercial = str_replace("§?web?§",make_fin_url("En"),$signature_commercial);
    $signature_commercial = "<br />".Translate(908,$l)."<br /><br />".$signature_commercial;
    $message = str_replace('%%ContactPrincipal%%', $Destinatairepardefaut, $message);
    $message = str_replace('%%EmailContactPrincipal%%',$defaultContactInfo['Email'],$message);
    $message = str_replace('%%Société%%', $info['NomSociete'], $message);
    $message = str_replace('%%ZoneGeo%%', $ListePays, $message);
    $message = str_replace('%%RefFiche%%', $info['RefFiche'], $message);
    $message = str_replace('%%Signature%%',$signature_commercial , $message);
    $message = "<span style =\"font-family: arial; font-size:12px\">".$message."</span>";
    //$subject = Translate(33,$l);
    $subject = Translate(1276,$l);
    $subject = str_replace('%%ContactPrincipal%%',$Destinatairepardefaut,$subject);
    $subject = str_replace('%%Société%%',$info['NomSociete'],$subject);
	$headers = "From:$from_adr\nReply-To:$from_adr\n";
	if($CONTEXT == "DEV"){
	    $headers .= "Bcc:".BCC_TEST."\n";
	}
	$headers .= "Return-Path:$from_adr\nContent-Description:$subject\r\n";
    $txt = html2txt($message);
	$destinataires = $info['EmailContact'].";".$defaultContactInfo['Email'];
    @mail_htmltxt($destinataires,$subject,$message,$txt,$headers,"HTML", '', '', false, $info['RefFiche']);
}
/**
 * Prévenir le contact principal que l'on vient de passer un contact secondaire de sa societe
 * à invalide. (Valide = 0) en raison d'echec d'envoi de demande Cf correction_mail_demande.php
 * @param array $info les infos sur le contact
 */
function alertInvalidContact($idContact) {
    GLOBAL $SITE_ID, $SITE_NAME;
    $from_adr = "request@".make_fin_url();
    // recup contact
    $query = "
        SELECT *
        FROM Contact
        WHERE ID = ".$idContact;
    $result = mysql_load_balanced_query($query);
    $contact = mysql_fetch_array($result);
    $l = $contact['Langue'];
    $message = Translate(1203,$l);
    // Récup liste des des pays
    $query = "
        SELECT DISTINCT AssoContactPays.ID, C_$l, RefPays
        FROM common.Country, AssoContactPays
        WHERE Country.ID=RefPays AND RefContact = ".$idContact." ORDER BY C_$l asc";
    $resultPaysContact = mysql_load_balanced_query($query);
    $ListePays = "";$sep = "";
    while(list($IDAssoCP,$PaysContact,$RefPays) = mysql_fetch_array($resultPaysContact)){
        $ListePays.= "$sep$PaysContact";
        $sep = ", ";
    }
    // Recup PWD
    $query = "
        SELECT PWD
        FROM Societe
        WHERE ID = ".$contact["RefSociete"];
    $result = mysql_load_balanced_query($query);
    $pwd = mysql_fetch_object($result);
    $pwd = $pwd->PWD;
	//$contactPpal = getPrincipalReroutingContactInfo($contact["RefSociete"], false, true);
    // ticket 1786 envoyer au contact principal via la fonction getDefaultContactInfo() de /restricted/FSProperty.php
	$contactPpal = getDefaultContactInfo($contact["RefSociete"], false, true);
    $contactSecondaire = $contact['Nom']."( ".$contact['Email']." )";
    $sql_email = "	SELECT SignatureVE.email, SignatureVE.SignatureDetailHTM
                    FROM common.SignatureVE
                    INNER JOIN Societe ON Societe.AssoCom = SignatureVE.ID
                    WHERE Societe.ID='".$contact['RefSociete']."'";
    $res_email = mysql_load_balanced_query($sql_email);
    if( $res_email ) {
        list($email_commercial, $signature_commercial) = mysql_fetch_array($res_email);
    }
    if( !$email_commercial) {
        $email_commercial = "info@".make_fin_url("En");
    }else {
        $email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$email_commercial);
    }
    $signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$signature_commercial);
    $signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
    $signature_commercial = str_replace("§?web?§",make_fin_url("En"),$signature_commercial);
    $signature_commercial = "<br />".Translate(908,$l)."<br /><br />".$signature_commercial;
    $message = str_replace('%%Signature%%',$signature_commercial , $message);
    $message = str_replace('%%ContactSecondaire%%', $contactSecondaire, $message);
    $message = str_replace('%%RefFiche%%', $contact['RefSociete'], $message);
    $message = str_replace('%%PWD%%', $pwd, $message);
    $message = str_replace('%%ZoneGeo%%', $ListePays, $message);
    $email_contact = $contactPpal['Email'];
    //$subject = Translate(33,$l);
    $subject = Translate(1277,$l);
    $subject = str_replace('%%SiteName%%', $SITE_NAME, $subject);
	$headers = "From:$from_adr\nReply-To:$from_adr\nBcc:".BCC_TEST."\nReturn-Path:$from_adr\nContent-Description:$subject\r\n";
    $txt = html2txt($message);
    $contactPpal['MailFormat'] = empty($contactPpal['MailFormat']) ? 'HTML' : $contactPpal['MailFormat'];
    $message = "<span style =\"font-family: arial; font-size:12px\">".$message."</span>";
    @mail_htmltxt($email_contact,$subject,$message,$txt,$headers,$contactPpal['MailFormat'], '', '', false, $contact["RefSociete"]);
}
?>
