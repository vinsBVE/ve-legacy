<?php
/**
 * Interface de modification du mail envoyé à partir de l'interface video
 *
 * (cf /private/envoi_mail_aide_video.php )
 */
ini_set("max_execution_time","0");

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

if(!$SITE_ID && $argv[1] ) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

if( !$idSociete && $argv[3]) {
    $idSociete = $argv[3];
}

if($typeMail=="proposerAide"){
	$idDicoSujet = "1262";
	$idDicoCorps = "1264";
}
elseif($typeMail=="videoInvalide"){
    $idDicoSujet = "1262";
    if($_GET['typeVideo']=="corporate") {
        $idDicoCorps = "1650";
    } else {
        $idDicoCorps = "1257";
    }
}
else{
	die("Erreur \$typeMail non définit");
}
if($todo=="send") {
//////////////////////////
// ACTION DU FORMULAIRE

    mail_htmltxt($to_adr, stripslashes($subject), stripslashes($html), stripslashes($txt), stripslashes($headers), $format, "", "", false, $idSociete);
    echo "
		<script>
			alert('Mail envoyé !');
			window.close();
		</script>
	";
} else {
/////////////////////////
// DONNEES DU FORMULAIRE

    include_once("/home/dirind/www/" . $SITE_NAME . "/restricted/FSProperty.php");
	include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/Items/Announcer/ItemAnnouncer.class.php');
    $date = date("YmdHis");
    // @popmodif OCL 24.07.2007 On ne récupère plus que les infos de base dans la table
    // société. Les infos du contact fiche sont récupéré avec la fonction getDefaultContactInfo() de FSProperty.php. Le format de mail était forcé en HTML, j'ai laissé tel quel.
    $queryInfoSoc = "SELECT Societe.PWD, Societe.AssoTech FROM Societe WHERE Societe.ID=" . (int)$idSociete . " ";
    $resultInfoSoc = mysql_load_balanced_query($queryInfoSoc);
    if($resultInfoSoc===false) {
    	throw new Exception("Erreur MySQL: ".mysql_error()." - query SELECT Societe: ".$queryInfoSoc);
    }

	//récupération des infos société (mot de passe et technicien associé)
    if($resultInfoSoc) {
        list($socpwd, $socassotech) = mysql_fetch_row($resultInfoSoc);
        $mail_format = 'HTML';

        //20090401 PBL on prend le contact technique s'il existe, sinon on prend le contact par defaut
        $myAnnonceur = new ItemAnnouncer($idSociete);
        $mail = $myAnnonceur->getTechnicalContactEmail();

        if(empty($mail)) {
            //On prend le contact par defaut
        	$mail = $myAnnonceur->getMainContactEmail();
            $nom = $myAnnonceur->getMainContactGender()." ".$myAnnonceur->getMainContactFirstName()." ".$myAnnonceur->getMainContactLastName();
        } else {
            //On prend le contact technique
            $nom = $myAnnonceur->getTechnicalContactGender()." ".$myAnnonceur->getTechnicalContactFirstName()." ".$myAnnonceur->getTechnicalContactLastName();

        }
        $l = $myAnnonceur->getLanguage();
        //Il peut arriver que seul l'email du contact technique soit dispo, le reste à NULL, alors on prend juste MrMme du contact principal
        if(trim($nom)=="") {
        	$nom = $myAnnonceur->getMainContactGender();
        }

    }
	//récupération des infos produits (mot cle et marque dans la langue du mail)
	if(idProduit){
		$l = Application::getLanguage();
		$sql = "SELECT
                    DefinitionLight.content as KW" . $l . "Sing,
                    p.Marque
				FROM Produit p
                INNER JOIN DefinitionLight
                    ON DefinitionLight.scenarioId = p.scenarioId
				WHERE
                    p.ID = '" . $idProduit . "'
                    AND DefinitionLight.language = '" . $l . "'
                    AND DefinitionLight.numberType = 'S'
                ;";

		$res = mysql_load_balanced_query($sql) or die(mysql_error());
		$ligProduit = mysql_fetch_assoc($res);
		$defProduit = $ligProduit["KW".$l."Sing"];
		if ($ligProduit["Marque"]!='') $defProduit .= " - ".$ligProduit["Marque"];
	}
	//récupértation des différentes informations necessiares à la construction de la signautre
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
            $subject    = 'select_video / pas de mail /signature pour ' . $socassotech . ' en ' . $l . ' s=' . $idSociete;
            $html       = null;
            $text       = "\n--\n" . 'select_video@' . make_url_site($l, 'admin') . ' - ' . date('Y-m-d H:i:s');
            $moreheader = 'From: select_video@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:select_video@' . make_url_site($l, 'admin') . "\n" . 'Return-Path:select_video@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: AssoTechID=' . $socassotech;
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
	//si pas de signautre: signature par defaut
    else {
        $to         = _SUPPORT_MAIL_;
        $subject    = 'select_video / Pas de assotech pour ' . $idSociete;
        $html       = null;
        $text       = "\n--\n" . 'select_video@' . make_url_site($l, 'admin') . ' - ' . date('Y-m-d H:i:s');
        $moreheader = 'From: select_video@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:select_video@' . make_url_site($l, 'admin'). "\n" . 'Return-Path:select_video@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: idSociete=' . $idSociete;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

    }

    if( !$email_commercial) $email_commercial = "info@".make_fin_url();
    if( !$signature_commercial) $signature_commercial = "
		For any further information, feel free to contact us.
		<br><br>
		Best regards<br><br>
		Customer Department<br>
		<a href=\"mailto:info@".make_fin_url()."\">info@".make_fin_url()."</a>";

    $html = Translate($idDicoCorps,$l);

    $html = str_replace("%%DefProduit%%","<i>'$defProduit'</i>",$html);
    $html = str_replace("%%Contact%%",$nom,$html);
    $html = str_replace("%%RefFiche%%",$idSociete,$html);
    $html = str_replace("%%PWD%%",$socpwd,$html);
    $html = str_replace("%%SignatureTech%%",Translate(464,$l).$signature_commercial,$html);

    $txt = html2txt($html);
    $txt = str_replace("<i>", '"', $txt);
    $txt = str_replace("</i>", '"', $txt);
    $txt = str_replace('""', '"', $txt);
    $txt = str_replace("\r\n\r\n\r\n", "\r\n", $txt);

    $subject = Translate($idDicoSujet,$l);
    $format = $mail_format; //"HTML";
    $to_adr = $mail; //$email_commercial;

    $from_adr = $email_commercial;

    $headers = "Reply-To:".$from_adr."\nFrom:".$from_adr."\nReturn-Path:".$from_adr."\nContent-Description:SocID=".$idSociete."\r\n".$bcc;


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// hteumeuleu
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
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

	<style>
		body{
			color:#000000;
			font:Arial, Helvetica, sans-serif;
			font-size:12px;
		}
		a{color:#000000;text-decoration:none;}
		a:hover{color:#FF0000;}
	</style>
</head>

<body bgcolor="#DDDDDD">
	<h2 align="center">	Mail: video invalide </h2>
	<br><br>
	<form name="form_mail" method="post">
		<table>
			<col width='100px'>
			<col width='*'>
			<tr>
				<td valign="middle" align="right"><b>From</b></td>
				<td><input type="text" name="from" value="<?=$from_adr?>" style="width:300px" /></td>
			</tr>
			<tr>
				<td valign="middle" align="right"><b>To</b></td>
				<td><input type="text" name="to_adr" value="<?=$to_adr?>" style="width:300px" /></td>
			</tr>
			<tr>
				<td valign="middle" align="right"><b>Sujet</b></td>
				<td><input type="text" name="subject" value="<?=$subject?>" style="width:500px" /></td>
			</tr>
			<tr>
				<td valign="top" align="right"><b>Corps</b></td>
				<td><textarea style="width:800px" rows="15" name="html" onKeyUp="document.getElementById('appWeb').innerHTML = this.value;" onBlur="document.getElementById('appWeb').innerHTML = this.value;"><?=$html?></textarea></td>
			</tr>
			<tr>
				<td valign="top" align="right"><b>Appercu</b></td>
				<td>
					<div id="appWeb" style="border:1 solid #AAAAFF; width:800px; background:#FFFFFF">
						<?=$html?>
					</div>
				</td>
			</tr>
		</table>
		<input type="hidden" name="todo" value="" />
		<input type="hidden" name="txt" value="<?=$txt?>" />
		<input type="hidden" name="format" value="<?=$format?>" />
		<input type="hidden" name="headers" value="<?=$headers?>" />
		<br>
		<br>
		<div align="center">
			<input type="button" value="envoyer" onClick="envoyer()" />
			<input type="button" value="Annuler" onClick="window.close()" />
		</div>
	</form>
	<br>
</body>

</html>
<?php
}
?>
