<?php
ini_set("max_execution_time","0");

if(!$SITE_ID && $argv[1] ) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

if( !$IDSociete && $argv[3]) {
    $IDSociete = $argv[3];
}

?>
<html>
	<head>
		<title>envoi mail</title>
		<script language="javascript" type="text/javascript">
		function envoyer(){
		    document.form_mail.todo.value="send";
		    document.form_mail.submit();
		}
		</script>
	</head>
	<body>
<?php

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

if($todo=="send") {
    mail_htmltxt($to_adr, stripslashes($subject), stripslashes($html), stripslashes($txt), stripslashes($headers), $format, "", "", false, $IDSociete);
    //echo "<!-- mail_htmltxt(\$to_adr = ".$to_adr."\n, \$subject = ".stripslashes($subject)."\n, \$html = ".stripslashes($html)."\n, \$txt = ".stripslashes($txt)."\n, \$headers = ".stripslashes($headers)."\n>, \$format = ".$format."\n) -->\n";
    echo "mail envoyé<br>";
}
else {
    include_once("/home/dirind/www/" . $SITE_NAME . "/restricted/FSProperty.php");
    $date = date("YmdHis");

    // @popmodif OCL 24.07.2007 On ne récupère plus que les infos de base dans la table
    // société. Les infos du contact fiche sont récupéré avec la fonction getDefaultContactInfo() de FSProperty.php. Le format de mail était forcé en HTML, j'ai laissé tel quel.
    $queryInfoSoc = "SELECT Societe.PWD, Societe.AssoTech FROM Societe WHERE Societe.ID=" . (int)$IDSociete . " ";
    $resultInfoSoc = mysql_load_balanced_query($queryInfoSoc);
    if($resultInfoSoc) {
        list($socpwd, $socassotech) = mysql_fetch_row($resultInfoSoc);
        $mail_format = 'HTML';
        $contactInfo = getDefaultContactInfo($IDSociete);
        $nom = getContactFullName($contactInfo);
        $mail = $contactInfo['Email'];
        $l = $contactInfo['Language'];
        unset($contactInfo);
    }

    if( $socassotech ) {
        $qqq = "select email, SignatureDetailHTM from common.SignatureVE where ID='".$socassotech."' limit 1";
        $rrr = mysql_load_balanced_query($qqq,"www");
        if( $rrr && mysql_num_rows($rrr)==1){
            $ddd = mysql_fetch_assoc($rrr);
            $email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$ddd["email"]);
            $signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$ddd["SignatureDetailHTM"]);
            $signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
            $signature_commercial = str_replace("§?web?§",make_fin_url($l),$signature_commercial);
        }
        else {

            $to         = _SUPPORT_MAIL_;
            $subject    = 'select_pdf / pas de mail /signature pour ' . $socassotech . ' en ' . $l . ' s=' . $IDSociete;
            $html       = null;
            $text       = "\n--\n" . 'select_pdf@' . make_url_site($l, 'admin') . ' - '.date("Y-m-d H:i:s");
            $moreheader = 'From: select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Return-Path:select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: AssoTechID=' . $socassotech;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            $qqq = "select email, SignatureDetailHTM from common.SignatureVE where ID='Default' limit 1";
            $rrr = mysql_load_balanced_query($qqq,"www");
            if( $rrr && mysql_num_rows($rrr)==1){
                $ddd = mysql_fetch_assoc($rrr);
                $email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$ddd["email"]);
                $signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$ddd["SignatureDetailHTM"]);
                $signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
                $signature_commercial = str_replace("§?web?§",make_fin_url($l),$signature_commercial);
            }
        }
    }
    else {
        $to         = _SUPPORT_MAIL_;
        $subject    = 'select_pdf / Pas de assotech pour ' . $IDSociete;
        $html       = null;
        $text       = "\n--\n" . 'select_pdf@' . make_url_site($l, 'admin') . ' - ' . date('Y-m-d H:i:s');
        $moreheader = 'From: select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Return-Path:select_pdf@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: IDSociete=' . $IDSociete;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

    }

    if( !$email_commercial) $email_commercial = "info@".make_fin_url();

    if( !$signature_commercial) $signature_commercial = "For any further information, feel free to contact us.<br><br>Best regards<br><br>Customer Department<br><a href=\"mailto:info@".make_fin_url()."\">info@".make_fin_url()."</a>";

    $html = Translate(1077,$l);
    $html = str_replace("%%Contact%%",$nom,$html);
    $html = str_replace("%%RefFiche%%",$IDSociete,$html);
    $html = str_replace("%%PWD%%",$socpwd,$html);
    $html = str_replace("%%SignatureTech%%",Translate(464,$l).$signature_commercial,$html);

    $txt = html2txt($html);
    $txt = str_replace("<i>", '"', $txt);
    $txt = str_replace("</i>", '"', $txt);
    $txt = str_replace('""', '"', $txt);
    $txt = str_replace("\r\n\r\n\r\n", "\r\n", $txt);

    $subject = Translate(1078,$l);
    $format = $mail_format; //"HTML";
    $to_adr = $mail; //$email_commercial;

    $from_adr = $email_commercial;

    $headers = "Reply-To:".$from_adr."\nFrom:".$from_adr."\nReturn-Path:".$from_adr."\nContent-Description:SocID=".$IDSociete."\r\n".$bcc;

?>
<form name="form_mail" method="post">
<table>
<tr><td valign="top">from</td><td><input type="text" name="from" value="<?=$from_adr?>" style="width:300px" /></td></tr>
<tr><td valign="top">to</td><td><input type="text" name="to_adr" value="<?=$to_adr?>" style="width:300px" /></td></tr>
<tr><td valign="top">sujet</td><td><input type="text" name="subject" value="<?=$subject?>" style="width:500px" /></td></tr>
<tr><td valign="top">corps</td><td><textarea cols="200" rows="20" name="html"><?=$html?></textarea></td></tr>
</table>
<input type="hidden" name="todo" value="" />
<input type="hidden" name="txt" value="<?=$txt?>" />
<input type="hidden" name="format" value="<?=$format?>" />
<input type="hidden" name="headers" value="<?=$headers?>" />
<input type="button" value="envoyer" onClick="envoyer()" />
</form>
<?
}
?>
<center>
	<a href='javascript:window.close()' style='text-decoration:none'>[ FERMER LA FENETRE ]</a>
</center>
<br>
</body>
</html>
