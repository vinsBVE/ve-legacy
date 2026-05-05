<?php

/**
*
* @theme Fiche Societe
*
* Transfert de fichiers vers serveur marseille
*/

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

/**
* exporte un fichier vers le serveur de marseille
* @param : $fichier_dist : nom du fichier distant
* @param : $fichier_loc : nom du fichier local
*/

function export_img($fichier_dist,$fichier_loc,$type="logo")
{
	global $SITE_ID;

	/*
		changement de gestion => di0 ! local linux sur marseille donc plus copie ftp
	*/

	$ftp_rep = "logo-p_".$SITE_ID."/";
	if($type=="part"){
		$ftp_rep = "parution-p_".$SITE_ID."/";
	}
	elseif( $type == 'salon' ){
		$ftp_rep = 'salon-p_'.$SITE_ID.'/';
	}

	$ftp_marseille = ftp_connect("di0.directindustry.com");
	$user_marseille = "virexp";
	$pass_marseille = "PourTousLesBes0ins...";

	echo "<br>USER: $user_marseille";

	$result_marseille = ftp_login($ftp_marseille,$user_marseille,$pass_marseille);
    ftp_pasv($ftp_marseille, true);

	if($result_marseille)
	{
		echo "<br>ftp_put(".$ftp_marseille.",".$ftp_rep.$fichier_dist.",".$fichier_loc.",FTP_BINARY)";
		$res_put = ftp_put($ftp_marseille,$ftp_rep.$fichier_dist,$fichier_loc,FTP_BINARY);
		if($res_put)
		{
			echo "<font color='blue'>Transfert du logo-p vers marseille réussi!!!</FONT>";
		}
		else
		{
			echo "<font color='red'>Erreur lors du transfert du logo-p vers marseille !!!</FONT>";
            $to         = _SUPPORT_ . make_fin_url();
            $subject    = 'Pb transfert image vers marseille';
            $html       = null;
            $text       = 'Attention erreur lors du transfert de l\'image : ' . $ftp_rep . $fichier_dist . ' <==> ' . $fichier_loc . ' a marseille...!! Les path sont-ils valides ??';
            $moreheader = null;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
		}
		ftp_close($ftp_marseille);
	}
	else
	{
		echo "<font color='red'>Erreur à la connexion vers marseille !!!</FONT>";
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'Pb transfert image vers marseille (erreur connexion ftp)';
        $html       = null;
        $text       = 'Attention connexion au serveur di0.directindustry.com impossible lors du transfert de l\'image : ' . $ftp_rep . $fichier_dist . ' <==> ' . $fichier_loc . ' a marseille...!! Le serveur ftp est-il en route ??';
        $moreheader = null;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
}
