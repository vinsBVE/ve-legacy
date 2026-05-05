<?php
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

	$amount=$fact->get('MontantTotal');
	$cur=$fact->get('EuroDolar');
	$caddie=null;
	$return_context=$fact->get('NdeFacture');
	$noTxt=1;
    // PAIEMENT EN LIGNE

    //	Affectation des paramètres obligatoires

    error_reporting(E_ALL);

	//$parm="merchant_id=043243970100033"; //ID ancien Boutique DI plus utilisé le depuis 20-10-2008 15h15
    //$parm = "merchant_id=038862749811111"; //ID Boutique de demo


    if ($__GLOB__->SITE_ID() == "ne") {
        $parm="merchant_id=050326622300018"; //ID Boutique NE
    }
    else if ($__GLOB__->SITE_ID() == "ae") {
        $parm="merchant_id=050326614000014"; //ID Boutique AE
    }
    else if ($__GLOB__->SITE_ID() == "me") {
        $parm="merchant_id=0500000000000014"; //ID Boutique ME
    }
    else {
        $parm="merchant_id=050326655300018"; //ID Boutique DI
    }

	$parm="$parm merchant_country=fr";
	$amount = str_replace(",",".",$amount);
	if (mb_strrpos($amount, " ", 0, PROJECT_CHARSET))
		$amount = mb_substr($amount, 0, mb_strrpos($amount, " ", 0, PROJECT_CHARSET), PROJECT_CHARSET) . "00";
	else
		$amount = 100 * $amount;
	$parm="$parm amount=" . $amount;

	if($cur)
		$currency = $cur;
	$currency = mb_substr(mb_strtolower($currency, PROJECT_CHARSET), 0, 3, PROJECT_CHARSET);
	if($currency == "usd" or $currency == "dol" or $currency == '$')
		$currency = "840";
	else
		$currency = "978";
	$parm="$parm currency_code=".$currency;
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
	$parm="$parm normal_return_url=https://admin.". make_fin_url() ."/restricted/fpOKBank.php";
	$parm="$parm cancel_return_url=https://admin.". make_fin_url() ."/restricted/fpOKBank.php";
	$parm="$parm automatic_response_url=https://admin.". make_fin_url() ."/restricted/fpOKAutoResponse.php";

	$parm="$parm pathfile=/home/dirind/www/".$SITE_NAME."/cyberplus_v600/param/pathfile";
	// Attention : Langue = fr, en , sp, ge ou it pour la banque populaire
	$langue = mb_strtolower($l, PROJECT_CHARSET);
	if($langue == "es")
		$langue = "sp";
	elseif($langue == "de")
		$langue = "ge";
	if(!$langue)
		$langue = "en";
	$parm="$parm language=".$langue;
	$parm="$parm caddie=".$caddie;
	$parm="$parm return_context=".$return_context;

	// $parm="$parm normal_return_logo=btn_retour.gif"; // RETOUR A LA BOUTIQUE
	// $parm="$parm cancel_return_logo=btn_annuler.gif"; // ANNULATION - RETOUR A LA BOUTIQUE
	// $parm="$parm submit_logo=btn_valider.gif"; // VALIDER 
	//$parm="$parm logo_id=vide.gif"; // LOGO A GAUCHE
	//$parm="$parm logo_id2=vide.gif"; // LOGO A DROITE
	$parm="$parm advert=logo_cb.gif"; // LOGO EN HAUT ... obligatoire ?
	$parm="$parm textcolor=" . mb_substr($SITE_BGCOLOR, -6, NULL, PROJECT_CHARSET);
	$parm="$parm bgcolor=FFFFFF";
	$parm="$parm data=CARD_NO_LOGO";

	//$path_bin = "LD_ASSUME_KERNEL=2.6 /home/dirind/www/".$SITE_NAME."/cyberplus_v600/bin/request";
	$path_bin = "/home/dirind/www/".$SITE_NAME."/cyberplus_v600/bin/request";
	//	Appel du binaire request

	//Save into PHPExec, then run command.  Send mail for errors.
	if(PHPExec::isValidAbsolutePath($path_bin)){
		$result=PHPExec::run("$path_bin $parm");
	}
	else{
		PHPExec::notifyValidationError();
	}
	$tableau = explode ("!", "$result");
	$code = $tableau[1];
	$error = $tableau[2];
	$message = $tableau[3];

	//  analyse du code retour
	if (( $code == "" ) && ( $error == "" ) ){

        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'fpOK.php::erreur appel request';
        $html       = null;
        $text       = 'executable request non trouve ' . $path_bin . '. ' . "\n--\n" . date('Y-m-d H:i:s');
        $moreheader = 'From:cyberplus@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
 	}

	//	Erreur, affiche le message d'erreur
	else if ($code != 0){
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'paiementCB.php::Erreur appel API de paiement.';
        $html       = null;
        $text       = 'message erreur : ' . $error . '. ' . "\n--\n" . date('Y-m-d H:i:s');
        $moreheader = 'From:cyberplus@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

		//mail("technical@".make_fin_url(),"paiementCB.php::Erreur appel API de paiement.","message erreur : $error ". "\n--\n".date("Y-m-d H:i:s"),"From:cyberplus@".make_fin_url());
	}

	//	OK, affiche le formulaire HTML
	else {
		echo "<br><p align='center'>";
		if(!$noTxt) {
			echo "<font face='Arial,helvetica,sans-serif' size=2>" . Translate(613) . "</font>";
			print ("<br><br>");
		}
		print ("  $message <br>");
		echo "</p>";
	}

?>
