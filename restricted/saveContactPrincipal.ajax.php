<?php
/**
 * Créé le 10 mars 08 par jeff
 * Permet de gérer les interractions sur les contacts via l'interface de
 * gestion de reroutage des demandes
 * Instancie un objet contact et effectue les opérations sur le contact
 * Renvoit le résultat de l'opération en XML
 */
//error_reporting(E_ALL);
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once ("/home/dirind/www/".$SITE_NAME."/restricted/Contact.class.php");
include_once ("/home/dirind/www/".$SITE_NAME."/restricted/SocieteRestricted.class.php");
header("Content-type: text/xml");
if(isset($_POST)){
	foreach($_POST as $key=>$value){
		if($key!="leszones"){
			$_POST[$key] = $value;
		}
		if($key=="Nom"){
			$_POST[$key]=stripslashes($_POST[$key]);
		}
	}
	if( !has_right($s,$w,5) ) {
		echo(errorXML("Erreur, identification invalide"));
	}
 	else{
 	    $societe = new SocieteRestricted();
 	    if($societe->initFromBD($_POST['RefSociete'])){
 	    	$contactPrincipal = new Contact($_POST,"Principal");
 	    	$contactPrincipal->setLangueTrad($l);
        	$contactPrincipal->setFormatMail($_POST['FormatMail']);
	    	$contactPrincipal->setReroutCopie((bool)$_POST['ReroutCopie']);
        	// On passe la valeur de refPaysTel à null si vide ou 0
        	if (empty($_POST['Localisation']) OR $_POST['Localisation'] == 0) {
        		$contactPrincipal->setLocalisation(NULL);
        	}
 	        $result=$societe->updateContactPrincipalRerouting($contactPrincipal);
 	        $contactPrincipal->update($result);
 	        echo($contactPrincipal->getXMLView());
 	    }
 	    else{
			echo(errorXML("Erreur, société mal créée"));
 		}
 	}
}
else{
	echo(errorXML("Erreur, appel incorrect"));
}
/**
 * Renvoit le fichier XML attendu par le script qui a fait l'appel ajax
 */
 function errorXML($message){
 	$result="";
	$result.="<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
	$result.="<error>\n";
	$result.="";
	$result.="<errormsg>" . $message . "</errormsg>";
	$result.="</error>\n";
	return $result;
 }
?>
