<?php

/*
 * This script acknowledges the fact that the request made by the customer will be taken into account.
 * It can have two sources:
 *  - the back-office: when called from there, this script is displayed in a popup; no logo or menu;
 *  - an email: when called from there, the script displays back-office logo, menus and society's logo
 *  @param $_GET["trackSoc"] society's id
 *  @param $_GET["popup"] when exists, indicates the script has been called to be displayed in a popup
 *  @param $_GET["w"] society's password
 *  @param $_GET["Source"] contains the URL of the source page, or the name of the source email
 *  @param $_GET["noac"] indicates that no action co will be sent
 *
 */

//error_reporting(E_ALL);

include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/See.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/commercial.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/SocieteMetier.class.php");

if( isset($_GET["trackSoc"]) || isset($_GET["s"]) ) {

	if(isset($_GET["trackSoc"])) {
        $s = $_GET["trackSoc"];
	}
	if(isset($_GET["s"])) {
		$s = $_GET["s"];
	}

	if(isset($_GET["popup"])) {
		$mailingOrigin=false;
	} else {
		$mailingOrigin=true;
	}

	if(isset($_GET['Source'])) {
	    $source=$_GET['Source'];
	} else {
	    $source="source non spécifiée";
	}
	//envoi d'une `Action co`
	if(!isset($_GET['noac'])) {
	   include("/home/dirind/www/".$SITE_NAME."/restricted/relanceDegradeActionCo.php");
	}


    if(!isset($_GET["popup"])) {
    	if(isset($_GET["w"])) {
    		$w = $_GET["w"];
    	} elseif(isset($_GET["wenc"])) {
            $mySoc = new SocieteMetier();
            $mySoc->chargeSociete($s);
            $mypwd = $mySoc->getPWD();
            if($_GET["wenc"] == md5($mypwd)) {
                $w = $mypwd;
            } else {
            	die("Err #50536");
            }
        } else {
        	die("Err #17802");
        }
        $page_id="acknowledge";
        include "/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.inc.php";
    }

?>

<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
</head>
<?php
if(isset($_GET["popup"])) {
	echo('<body bgcolor="#FFFFFF"><center>');
} else {
    echo('<body bgcolor="'.$SITE_BGCOLOR.'"><center>');
    $fs->getHtml_MenuInterfaces();

}
?>


<div style="width: 560px;height:380px;background-color: #FFFFFF;">
<br/><br/><br/>
<?php
    //Nous avons bien noté votre demande d'information. Je vous contacterai bientôt par téléphone.

//    echo($_GET["Source"]."<br/>");

    echo(Translate(1595,$l));

    echo("<br/>");

    //Affichage de la signature du commercial
    $mySignature = new commercial("idsoc",$s);
    echo($mySignature->genereSignature($SITE_ID,$l));
}
?>
</div>
</center>

</body>

</html>
