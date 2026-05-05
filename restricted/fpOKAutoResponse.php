<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        
	// Récupération de la variable cryptée DATA

	$message="message=$DATA";

	// Initialisation du chemin du fichier pathfile (à modifier)
    //   ex :
    //    -> Windows : $pathfile="pathfile=c:\\repertoire\\pathfile";
    //    -> Unix    : $pathfile="pathfile=/home/repertoire/pathfile";
    //
    // Cette variable est facultative. Si elle n'est pas renseignée,
    // l'API positionne la valeur à "./pathfile".

	//	$pathfile="pathfile=/home/dirind/www/".$SITE_NAME."/cyberplus/param/pathfile";

	// Initialisation du chemin de l'executable response (à modifier)
	// ex :
	// -> Windows : $path_bin = "c:\\repertoire\\bin\\response";
	// -> Unix    : $path_bin = "/home/repertoire/bin/response";
	//

	$path_bin = "/home/dirind/www/".$SITE_NAME."/cyberplus_v600/bin/response";

	// Appel du binaire response

	if(PHPExec::isValidAbsolutePath($path_bin)){
		$result = PHPExec::run($path_bin." ".$message);
	}
	else{
		PHPExec::notifyValidationError();
	}

	//	Sortie de la fonction : !code!error!v1!v2!v3!...!v29
	//		- code=0	: la fonction retourne les données de la transaction dans les variables v1, v2, ...
	//				: Ces variables sont décrites dans le GUIDE DU PROGRAMMEUR
	//		- code=-1 	: La fonction retourne un message d'erreur dans la variable error


	//	on separe les differents champs et on les met dans une variable tableau

	$tableau = explode ("!", $result);

	//	Récupération des données de la réponse

	$code = $tableau[1];
	$error = $tableau[2];
	$merchant_id = $tableau[3];
	$merchant_country = $tableau[4];
	$amount = $tableau[5];
	$transaction_id = $tableau[6];
	$payment_means = $tableau[7];
	$transmission_date= $tableau[8];
	$payment_time = $tableau[9];
	$payment_date = $tableau[10];
	$response_code = $tableau[11];
	$payment_certificate = $tableau[12];
	$authorisation_id = $tableau[13];
	$currency_code = $tableau[14];
	$card_number = $tableau[15];
	$cvv_flag = $tableau[16];
	$cvv_response_code = $tableau[17];
	$bank_response_code = $tableau[18];
	$complementary_code = $tableau[19];
	$return_context = $tableau[20];
	$caddie = $tableau[21];
	$receipt_complement = $tableau[22];
	$merchant_language = $tableau[23];
	$language = $tableau[24];
	$customer_id = $tableau[25];
	$order_id = $tableau[26];
	$customer_email = $tableau[27];
	$customer_ip_address = $tableau[28];
	$capture_day = $tableau[29];
	$capture_mode = $tableau[30];
	$data = $tableau[31];
	
	$fp = new GestionLog();
	$fp->init('cyberplus_v600_'.date('Ym').'.log', 'Permanent', 'a+');
	
	//  analyse du code retour
	if (( $code == "" ) && ( $error == "" ) ){
		$fp->write("erreur appel response\n");
	  	$fp->write("executable response non trouve $path_bin\n");
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = "Erreur sur fpOKAutoResponse.php";
        $html       = null;
        $text       = "erreur appel response\nexecutable response non trouve $path_bin\n" . "\n--\n".date("Y-m-d H:i:s");
        $moreheader = "From:cyberplus@".make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}

	//	Erreur, affiche le message d'erreur
	else if ( $code != 0 ){
		$fp->write(" API call error.\n");
        $fp->write("Error message :  $error\n");
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = "Erreur sur fpOKAutoResponse.php";
        $html       = null;
        $text       = " API call error.\nError message :  $error\n" . "\n--\n".date("Y-m-d H:i:s");
        $moreheader = "From:cyberplus@".make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}

	// OK, affichage des champs de la réponse
	else {
		$fp->write("merchant_id : $merchant_id\n");
		$fp->write("merchant_country : $merchant_country\n");
		$fp->write("amount : $amount\n");
		$fp->write("transaction_id : $transaction_id\n");
		$fp->write("transmission_date: $transmission_date\n");
		$fp->write("payment_means: $payment_means\n");
		$fp->write("payment_time : $payment_time\n");
		$fp->write("payment_date : $payment_date\n");
		$fp->write("response_code : $response_code\n");
		$fp->write("payment_certificate : $payment_certificate\n");
		$fp->write("authorisation_id : $authorisation_id\n");
		$fp->write("currency_code : $currency_code\n");
		$fp->write("card_number : $card_number\n");
		$fp->write("cvv_flag: $cvv_flag\n");
		$fp->write("cvv_response_code: $cvv_response_code\n");
		$fp->write("bank_response_code: $bank_response_code\n");
		$fp->write("complementary_code: $complementary_code\n");
		$fp->write("return_context: $return_context\n");
		$fp->write("caddie : $caddie\n");
		$fp->write("receipt_complement: $receipt_complement\n");
		$fp->write("merchant_language: $merchant_language\n");
		$fp->write("language: $language\n");
		$fp->write("customer_id: $customer_id\n");
		$fp->write("order_id: $order_id\n");
		$fp->write("customer_email: $customer_email\n");
		$fp->write("customer_ip_address: $customer_ip_address\n");
		$fp->write("capture_day: $capture_day\n");
		$fp->write("capture_mode: $capture_mode\n");
		$fp->write("data: $data\n");
		$fp->write("-------------------------------------------\n");

		$log = array();
		$log["merchant_id"] = $merchant_id;

		$log["merchant_country"] = $merchant_country;
		$log["amount"] = $amount;
		$log["transaction_id"] = $transaction_id;
		$log["transmission_date"] = $transmission_date;
		$log["payment_means"] = $payment_means;
		$log["payment_time"] = $payment_time;
		$log["payment_date"] = $payment_date;
		$log["response_code"] = $response_code;
		$log["payment_certificate"] = $payment_certificate;
		$log["authorisation_id"] = $authorisation_id;
		$log["currency_code"] = $currency_code;
		$log["card_number"] = $card_number;
		$log["cvv_flag"] = $cvv_flag;
		$log["cvv_response_code"] = $cvv_response_code;
		$log["bank_response_code"] = $bank_response_code;
		$log["complementary_code"] = $complementary_code;
		$log["return_context"] = $return_context;
		$log["caddie "] = $caddie;
		$log["receipt_complement"] = $receipt_complement;
		$log["merchant_language"] = $merchant_language;
		$log["language"] = $language;
		$log["customer_id"] = $customer_id;
		$log["order_id"] = $order_id;
		$log["customer_email"] = $customer_email;
		$log["customer_ip_address"] = $customer_ip_address;
		$log["capture_day"] = $capture_day;
		$log["capture_mode"] = $capture_mode;
		$log["data"] = $data;

		ob_start();
		print_r($log);
		$log_str = ob_get_contents();
		ob_end_clean();

		$log_raw = rawurlencode(serialize($log));

		$q = "insert into Facturation(IDObjet , TypeObjet , Statut, Log) values  ('".$return_context."','".$caddie."','".$response_code."','".$log_raw."') ";
		$r = mysql_load_balanced_query($q);
		
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'fpOKAutoResponse.php '.($response_code=="00"?"OK":"ERROR !!")." -  response_code=".$response_code;
        $html       = null;
        $text       = $q . '=' . $r . "\n\n" . $log_str . "\n--\n".date('Y-m-d H:i:s');
        $moreheader = 'From:cyberplus@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
?>
