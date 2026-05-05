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
include_once("/home/dirind/www/".$SITE_NAME."/restricted/SocieteRestricted.class.php");
include_once ("/home/dirind/www/".$SITE_NAME."/restricted/Contact.class.php");
include_once ("/home/dirind/www/".$SITE_NAME."/restricted/ContactList.inc.php");
header("Content-type: text/xml");
if(isset($_POST)){
	foreach($_POST as $key=>$value){
		if($key!="leszones"){
			$_POST[$key] = $value;
		}
		if($key=="Nom"){
			$_POST[$key] = stripslashes($_POST[$key]);
		}
	}

	if( !has_right($s,$w,5) ) {
		echo(errorXML("Erreur, identification mauvaise"));
	}
 	else{
 		$objSoc=new SocieteRestricted();
 		$objSoc->initFromBD($s);
 		if(!$objSoc->verifPassword($w)){
			echo(errorXML("Erreur, identification mauvaise"));
		}
 		$profil = isVeUser($w, true);
 		if($ContactN=new Contact($_POST,"Contact")){
 			$ContactN->setLangueTrad($l);
			// conservation d'un comportement naze à changer plus tard
			// exemple : inclure ds classe Societe et passer un objet contact
			$contactInfo = array(
				'IDContact'=>$ContactN->getID(),
				'NomContact'=>$ContactN->getIntitule(),
				'EmailContact'=>$ContactN->getEmail(),
				'LangueContact'=>$ContactN->getLangue(),
				'MailFormatContact'=>$ContactN->getFormatMail(),
				'TelContact'=>$ContactN->getTelephone(),
				'NomSociete'=>$objSoc->getNom(),
				'RefFiche'=>$ContactN->getRefSociete()
			);
 			// va falloir s'occuper du traitement particulier des pays contenu normalement dans $_POST[leszones]
 			$meszones=array();
 			if (isset($_POST["leszones"])){
 				if(is_array($_POST["leszones"])){
 					foreach($_POST["leszones"] as $unezone){
						list($idzone,$nomzone)=explode("§",$unezone);
 						$meszones[]=array("ID"=>$idzone,$l=>$nomzone);
 					}
 				}
 			}
 			$ContactN->setZoneGeo($meszones);
			// si ma société est dégradée, j'enregistre rien (on sait jamais y a peut être des gens qui veulent feinter)
			if($droit == 'commercial' || !$objSoc->isDegrade()){
	 			if(isset($_POST["action"])){
 					if($_POST["action"]=="delete"){
 						if($ContactN->delete()){
							logAction($s, $profil, 'CONTACT_DEM', $ContactN->getID(), 'SUPPRESSION', 'Suppression d\'un contact '.$ContactN->getID());
							// Il faut avertir le contact principal à l'ajout/modif/suppression d'un contact que si on est en mode Client
							// cf ticket #2290
							/*
							if(!$objSoc->getIsCommercialMode()){
								alertContactOnModif($contactInfo);
							}
							*/
 						}
 					}
 					if($_POST["action"]=="add"){
 						if($ContactN->create()){
 							logAction($s, $profil, 'CONTACT_DEM', $ContactN->getID(), 'AJOUT', 'Ajout d\'un contact '.$ContactN->getID().': <code>'.$ContactN->getIntitule().' ('.$ContactN->getEmail().')</code>');
							if(!$objSoc->getIsCommercialMode()){
								$contactInfo['IDContact']=$ContactN->getID();
								alertContactOnModif($contactInfo);
							}
 						}
 					}
 					if($_POST["action"]=="update"){
 						if($ContactN->update()){
 							logAction($s, $profil, 'CONTACT_DEM', $ContactN->getID(), 'MODIFICATION', 'Modification d\'un contact '.$ContactN->getID().': <code>'.$ContactN->getIntitule().' ('.$ContactN->getEmail().')</code>');
							if(!$objSoc->getIsCommercialMode()){
								alertContactOnModif($contactInfo);
							}
 						}
 					}
					echo($ContactN->getXMLView());
 				}
 				else{
					echo(errorXML("Erreur, manque un paramêtre essentiel"));
 				}
			}
 			else{
				echo(errorXML("Erreur, Société dégradée"));
 			}
 		}
 		else{
			echo(errorXML("Erreur, Contact non créé"));
 		}
 	}
}
else{
	echo(errorXML("Erreur, appel uniquement via post"));
}
/**
 * Renvoit le fichier XML attendu par le script qui a fait l'appel ajax
 */
 function errorXML($message){
 	$result="";
	$result.="<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
	$result.="<error>\n";
	$result.="<errormsg>" . $message . "</errormsg>";
	$result.="</error>\n";
	return $result;
 }
?>
