<?PHP
/*
 * 			Detecte les photos trop petites et les retaille
 *
 *
 *			php -q -f /home/dirind/www/www/private/patch/retaille_image_produit.php ne www [g] [adresseMail]
 */








//initialisations
////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$SITE_ID && !$SITE_NAME ) die("Aucun site spécifié ...");
if(isset($argv[1]) ) {
  include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}else{die();}

include_once ("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/patch/retaille_image.inc.php");

$repertoires_de_base = array();

if( $argv[3]=='vo' || $argv[3]=='g' || $argv[3]=='p' || $argv[3]=='pp') {
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-".$argv[3]."/";
}else{
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-g/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-m2/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-m/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-p/";
	$repertoires_de_base[] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-pp/";
}

if( $argv[4] ) {
	$adresseMail = $argv[4];
}else{
	$adresseMail = _SUPPORT_ . make_fin_url();
}


$infoTaille= array();
$infoTaille['g'] = 300;
$infoTaille['m'] = 300;
$infoTaille['m'] = 200;
$infoTaille['p'] = 150;
$infoTaille['pp'] = 80;





// code
////////////////////////////////////////////////////////////////////////////////////////////////////////////
$GLOBALS['CorpsMailImages'] = "";
$GLOBALS['CorpsMailCompteur'] = 0;

foreach($repertoires_de_base as $repertoire_de_base) {
	echo "\n Retaille ->$repertoire_de_base\n Retaille ->-------------------------------------------------\n Retaille ->Detection en cours...\n Retaille ->";
	$photos = chercheEtRetaille("$repertoire_de_base",'',"(.*)",'',false);
}

$corpsMail = $GLOBALS['CorpsMailCompteur']." images ont été retaillées:\n\n".$GLOBALS['CorpsMailImages'];

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
$to         = $adresseMail;
$subject    = 'Rapport de la retaille d\'images du ' . date('Y/m/d h:i:s');
$html       = null;
$text       = $corpsMail;
$moreheader = null;
$format     = 'TXT';
mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

function retaille($idP,$suffixe){

	global 	$SITE_NAME,$SITE_ID;

	$vog = choisi_VO_ou_G($idP,$suffixe);

	if ($vog!='-1'){

		$rep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-$vog";

		if ($vog == 'g') {
			$ext='jpg';
			$traitement = 'non'; //change la nettetée et la luminosité
			echo " (utilisation de la g) ";
		}else{
			$ext = getExtensionVo("$idP$suffixe");
			$traitement = 'oui'; //change la nettetée et la luminosité
		}
		if ($ext >= 0){

			//echo "DiPopImageNe($rep/$idP$suffixe.$ext);";
			$img = new DiPopImageNe("$rep/$idP$suffixe.$ext");
			echo " OK \n";
			$GLOBALS['CorpsMailImages'] .= " OK\n";

			// retaille

			$img->save_image_g_produit($idP,$suffixe,'non','gif');
			//echo "img->save_image_g_produit($idP,'$suffixe','$traitement');\nRetaille -> ";
			$img->save_image_p_produit($idP,$suffixe,$traitement);
			//echo "img->save_image_p_produit($idP,'$suffixe','$traitement');\nRetaille -> ";
			$img->save_image_pp_produit($idP,$suffixe,$traitement);
			//echo "img->save_image_pp_produit($idP,'$suffixe','$traitement');<br>\nRetaille -> ";

		}else{
			$GLOBALS['CorpsMailImages'] .= " PROBLEME : 0 ou plusieurs fichiers correspondant \n";
			if ($ext == -2) echo "\n Retaille -> ATTENTION ->produit $idP$suffixe:  Pas de fichier correspondant\n";
			if ($ext == -1) echo "\n Retaille -> ATTENTION ->produit $idP$suffixe:  Plusieurs fichiers correspondants\n";
		}
	}else{
		$GLOBALS['CorpsMailImages'] .= " PROBLEME : problème lors du choix vo/g \n";
		echo "\n Retaille -> ATTENTION -> produit $idP$suffixe:  problème lors du choix vo/g, l'image n'est pas modifiée";
	}
}



	/*
	note

	Escape sequences

	Characters may be specified using a escape sequences syntax much like that used in C and Perl: "\n'' matches a newline, "\t'' a tab, etc. More generally, \xnn, where nn is a string of hexadecimal digits, matches the character whose ASCII value is nn. If you need wide (Unicode) character code, you can use '\x{nnnn}', where 'nnnn' - one or more hexadecimal digits.

	\xnn char with hex code nn
	\x{nnnn} char with hex code nnnn (one byte for plain text and two bytes for Unicode)
	\t tab (HT/TAB), same as \x09
	\n newline (NL), same as \x0a
	\r car.return (CR), same as \x0d
	\f form feed (FF), same as \x0c
	\a alarm (bell) (BEL), same as \x07
	\e escape (ESC), same as \x1b
	*/


?>
