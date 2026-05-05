<?php
/**
 * @theme Traitement des actions ajax concernant le système d'aide'
 * On doit récuppérer un id sous la forme helpzone_[nom de l'ecran]_[id de la zone]
 * Les id sont créés par les développeurs et inclus directement dans les zones à marquer
 *
 */
 header('Content-type: text/html; charset=' . PROJECT_CHARSET);

 // permet d'éviter trop d'appel à la base
 header("Expires: ".gmdate("D, d M Y H:i:s",time()+40)." GMT");
 header("Cache-Control: max-age=20");
 include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZone.class.php");
 // Vérification que l'id de la zone est bien transmis
 if (isset($_GET["id"])&& !empty($_GET["id"])){
 	$id=$_GET["id"];
 }
 else if (isset($_POST["id"])&& !empty($_POST["id"])){
 	$id=$_POST["id"];
 }
 else{
 	exit("impossible de trouver l'id - erreur de transmission");
 }
 // Vérification que l'id est bien formé
 if(!preg_match("/^[0-9a-zA-Z_]+$/", $id)){
 	exit("Attention l'id de cette zone d'aide est invalide, caractères interdits");
 }
 $morceaux=explode("_",$id);
 if (sizeof($morceaux)<3){
 	exit("Attention l'id de cette zone d'aide est invalide, il manque des morceaux");
 }
 $ecranaide=$morceaux[1];
 $idaide=$morceaux[2];
 if (isset($_GET["action"])&& !empty($_GET["action"])){
 	$action=$_GET["action"];
 }
 else if (isset($_POST["action"])&& !empty($_POST["action"])){
 	$action=$_POST["action"];
 }
 else{
 	exit("Erreur : impossible de savoir quel traitement effectuer");
 }
 //Maintenant que tout est censé être clean, on peut commencer à traiter les action
 // 1°) Affichage simple : on veut récuppérer le texte d'aide correspondand à l'id
 if ($action=="afficher"){
 	$monhelpzone=new helpzone($ecranaide,$idaide);
 	$monhelpzone->calculerAide();
 	exit(stripslashes($monhelpzone->getTexteAide()));
 }
 if ($action=="enregistrer"){
 	// recupp du nouveau texte
 	if (isset($_POST["newtexte"])&& !empty($_POST["newtexte"])){
 		$newtexte=urldecode($_POST["newtexte"]);
 	}
 	else{
 		$newtexte="";
 	}
 	$monhelpzone=new helpzone($ecranaide,$idaide);
 	// test pour voir si on fait une création ou une modif
 	if($monhelpzone->existeAide()){
 		// si le texte est vide on ne fait rien
 		if (!empty($newtexte) && trim($newtexte)!="" && isset($newtexte)){
 			exit($monhelpzone->modifierAide($newtexte));
 		}
 	}
 	else{
 		if (!empty($newtexte) && trim($newtexte)!="" && isset($newtexte)){
 			exit($monhelpzone->creerAide($newtexte));
 		}
 	}
 }

?>
